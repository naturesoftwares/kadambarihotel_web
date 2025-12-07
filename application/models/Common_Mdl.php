<?php
class Common_Mdl extends CI_Model
{

    /**
     * This Function Return Past Date Count In Current Date
     * --------------------------------------------------
     * @param: mixed $date
     * @return: number
     */
    public function getDateLesft($date)
    {
        $datetime1 = new DateTime($date);
        $datetime2 = new DateTime();
        $interval = $datetime1->diff($datetime2);
        return $interval->format("%a");
    }


    /**
     * This is can upload single file
     * -------------------------------- 
     * @param: file data
     * @param: mixed $path where file store
     * @param: mixed $val detail for file store in af_attachment
     */
    public function uploadSingleAttachment($path, $val, $tag_name = "file")
    {
        # code...        

        if (!empty($_FILES["$tag_name"]['name'])) {
            $sql = $this->db->where($val)->get("af_attachment");
            $data = $sql->row();
            if ($sql->num_rows() > 0) {
                $this->db->where($val)->delete("af_attachment");
                @unlink('assets/doc_file_img/' . $path . '/' . $data->file_name);
                @unlink('assets/doc_file_img/' . $path . '/thumbnail/' . $data->file_name);
            }
            $config['upload_path'] = 'assets/doc_file_img/' . $path;
            $config['allowed_types'] = 'jpg|jpeg|png|mp4|GIF';
            $config['file_name'] =  "af-" . str_replace("_", "-", $val['title']) . "-" . $this->getToken() . "-" . date("Y-m-d-H-i-s", time());
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload("$tag_name")) {
                $uploadData = $this->upload->data();
                $attachDetail = array(
                    'ref_id' =>    $val['ref_id'],
                    'file_name' =>  $uploadData['file_name'],
                    'title' => $val['title'],
                    'add_on' => date("Y-m-d H:i:s")
                );
                $this->db->insert("af_attachment", $attachDetail);

                return $attachDetail;
            }
        }
    }

    /**
     * Manage uploadImage
     *
     * @return Response
     */
    public function resizeImage($filename, $path)
    {
        $source_path = 'assets/doc_file_img/' . $path . '/' . $filename;
        $target_path = 'assets/doc_file_img/' . $path . '/thumbnail/';
        $config_manip = array(
            'image_library' => 'gd2',
            'source_image' => $source_path,
            'new_image' => $target_path,
            'maintain_ratio' => TRUE,
            'create_thumb' => TRUE,
            'thumb_marker' => '',
            'width' => 150,
            'height' => 150
        );
        $this->load->library('image_lib', $config_manip);
        if (!$this->image_lib->resize()) {
            echo $this->image_lib->display_errors();
        }
        $this->image_lib->clear();
    }

    /**
     * This is can upload multiple file
     * --------------------------------
     * @param: file {array} data
     * @param: mixed $path where file store
     * @param: mixed $val detail for file store in af_attachment
     */
    public function uploadMultipleAttachment($path, $val)
    {
        # code...
        if (!empty($_FILES['files']['name'])) {
            $filesCount = count($_FILES['files']['name']);
            for ($i = 0; $i < $filesCount; $i++) { #echo '<pre>'; print_r($path); die;
                $_FILES['file']['name']     = $_FILES['files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['files']['size'][$i];

                $config['upload_path'] = 'assets/doc_file_img/' . $path;
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['file_name'] =  "af-" . str_replace("_", "-", $val['title']) . "-" . $this->getToken() . "-" . date("Y-m-d-H-i-s", time());
                // Load upload library and initialize configuration
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();
                    $attachDetail = array(
                        'ref_id' =>    $val['ref_id'],
                        'file_name' =>  $uploadData['file_name'],
                        'title' => $val['title'],
                        'add_on' => date("Y-m-d H:i:s")
                    );
                    $this->db->insert("af_attachment", $attachDetail);
                }
            }
        }
    }

    public function getUploadedFiles($ref_id, $title)
    {
        # code...
        if ($ref_id) {
            $sql = $this->db->order_by("id DESC")->where(["ref_id" => $ref_id, "title" => $title])->get("af_attachment");
        } else {
            $sql = $this->db->order_by("id DESC")->where(["title" => $title])->get("af_attachment");
        }
        return $sql->result();
    }

    public function deleteFiles($condition)
    {
        # code...
        @unlink('assets/doc_file_img/' . $condition['title'] . '/' . $condition['file_name']);

        $this->db->where($condition)->delete("af_attachment");

        if ($this->db->affected_rows() > 0) {
            return array(
                "status" => TRUE,
                "message" => "File Deleted Successfully."
            );
        } else {
            return array(
                "status" => FALSE,
                "message" => "Some Thing Went Wrong. Please Try Again Later."
            );
        }
    }
    public function deleteUploadedFile($path, $condition)
    {
        # code...

        $sql = $this->db->where($condition)->get("af_attachment");
        $data = $sql->row();
        if ($sql->num_rows() > 0) {
            $this->db->where($condition)->delete("af_attachment");
            @unlink('assets/doc_file_img/' . $path . '/' . $data->file_name);
        }

        if ($this->db->affected_rows() > 0) {
            return array(
                "status" => TRUE,
                "message" => "File Deleted Successfully."
            );
        } else {
            return array(
                "status" => FALSE,
                "message" => "Some Thing Went Wrong. Please Try Again Later."
            );
        }
    }

    public function isAvailable($field, $logic, $table)
    {
        # code...
        $sql = $this->db->select($field)->from($table)->where($logic)->get();
        return $sql->num_rows();
    }

    public function getCountSameObject($arr)
    {
        # code...
        $data = array();
        $doecoded_arr = json_encode($arr);
        $doecoded_arr = json_decode($doecoded_arr, TRUE);
        foreach ($arr as $key) {
            $id = $key->id;
            $b = new stdClass;
            $b->apply_count = array_count_values(array_column($doecoded_arr, 'id'))[$id];
            $key = (object) array_merge((array) $key, (array) $b);
            array_push($data, $key);
        }
        return $data;
    }

    public function margeSameObject($arr)
    {
        # code...
        $record_id = 0;
        $data = array();
        foreach ($arr as $key) {
            # code...
            if ($record_id != $key->id) {
                $record_id = $key->id;
                array_push($data, $key);
            }
        }
        return $data;
    }

    public function msort($array, $key, $sort_flags = SORT_REGULAR)
    {
        if (is_array($array) && count($array) > 0) {
            if (!empty($key)) {
                $mapping = array();
                foreach ($array as $k => $v) {
                    $sort_key = '';
                    if (!is_array($key)) {
                        $sort_key = $v[$key];
                    } else {
                        // @TODO This should be fixed, now it will be sorted as string
                        foreach ($key as $key_key) {
                            $sort_key .= $v[$key_key];
                        }
                        $sort_flags = SORT_STRING;
                    }
                    $mapping[$k] = $sort_key;
                }
                asort($mapping, $sort_flags);
                $sorted = array();
                foreach ($mapping as $k => $v) {
                    $sorted[] = $array[$k];
                }
                return $sorted;
            }
        }
        return $array;
    }

    /*
    * function is return youtube video id from any type or youtube video url
    */
    public function getVideoID($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) return;

        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
        return $match[1];
    }

    public function getToken()
    {
        return sprintf('%04x%04x%02x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xff));
    }

    /**
     * Return date format like this 09 May 2019
     * ----------------------------------------
     * @param: mixed $date
     * @param: int $num_of_day
     * @return: string
     */
    public function dateFormat($date, $num_of_day = 0) // this fun.. is return date formate "19 Jan 2019" also user need add or less date return !!
    {
        if ($date) {
            $date = new DateTime($date);
            $date->modify("$num_of_day day");
            return $date->format('M d, Y h:i A');
        }
    }

    /**
     * Return Date format like this 0000-00-00
     * ---------------------------------------
     * @param: mixed|null $date
     * @return: string
     */
    public function databaseDateFormat($date, $num_of_day = 0)
    {
        # code...
        $date = new DateTime($date);
        $date->modify("$num_of_day day");
        return $date->format('Y-m-d');
    }

    public function random_string($length)
    {
        // if you want extended ascii, then add the characters to the array
        $characters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        $random_str = "";
        for ($i = 0; $i < $length; $i++) {
            srand((float) microtime() * 1000000);
            $random_chr = round(rand(0, count($characters) - 1));
            $random_str .= $characters[$random_chr];
        }
        return ($random_str);
    }

    function facebook_time_ago($timestamp)
    {
        $time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;
        $minutes      = round($seconds / 60);           // value 60 is seconds  
        $hours           = round($seconds / 3600);           //value 3600 is 60 minutes * 60 sec  
        $days          = round($seconds / 86400);          //86400 = 24 * 60 * 60;  
        $weeks          = round($seconds / 604800);          // 7*24*60*60;  
        $months          = round($seconds / 2629440);     //((365+365+365+365+366)/5/12)*24*60*60  
        $years          = round($seconds / 31553280);     //(365+365+365+365+366)/5 * 24 * 60 * 60  
        if ($seconds <= 60) {
            return "Just Now";
        } else if ($minutes <= 60) {
            if ($minutes == 1) {
                return "One minute ago";
            } else {
                return "$minutes Minutes ago";
            }
        } else if ($hours <= 24) {
            if ($hours == 1) {
                return "An hour ago";
            } else {
                return "$hours Hrs ago";
            }
        } else if ($days <= 7) {
            if ($days == 1) {
                return "Yesterday";
            } else {
                return "$days Days ago";
            }
        } else if ($weeks <= 4.3) //4.3 == 52/12  
        {
            if ($weeks == 1) {
                return "A week ago";
            } else {
                return "$weeks Weeks ago";
            }
        } else if ($months <= 12) {
            if ($months == 1) {
                return "A month ago";
            } else {
                return "$months Months ago";
            }
        } else {
            if ($years == 1) {
                return "One year ago";
            } else {
                return "$years Years ago";
            }
        }
    }

    /**
     * function is return any string to seo url string
     * @param: mix:$string
     * @param: mix:$wordLimit:null
     * @retirn: string
     */
    public  function generateSeoURL($string, $wordLimit = 0)
    {
        $separator = "-";

        if ($wordLimit != 0) {
            $wordArr = explode(" ", $string);
            $string = implode(" ", array_slice($wordArr, 0, $wordLimit));
        }

        $quoteSeparator = preg_quote($separator, "#");

        $trans = array(
            "&.+?;"                    => "",
            "[^\w\d _-]"            => "",
            "\s+"                    => $separator,
            "(" . $quoteSeparator . ")+" => $separator
        );

        $string = strip_tags($string);
        foreach ($trans as $key => $val) {
            $string = preg_replace("#" . $key . "#i" . (UTF8_ENABLED ? "u" : ""), $val, $string);
        }

        $string = strtolower($string);

        return trim(trim($string, $separator));
    }

    public function getPresentAmount($amount, $present)
    {
        # code...
        return ($amount * $present) / 100;
    }
}
