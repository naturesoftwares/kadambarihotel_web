<?php

class Room_Mdl extends CI_Model
{
    // database connection
    protected $table = "kh_room";

    public function getMenuCategory($select = "*")
    {
        # code...

        $sql = $this->db->select("$select")
            ->where("status", TRUE)
            ->get("kh_room_category");
        return $sql->result();
    }

    public function getAll($select = NULL, $where = NULL, $order = NULL, $where_in = NULL, $limit = NULL, $offset = NULL)
    {
        # code...

        if (!empty($select)) {
            $this->db->select($select);
        } else {
            $this->db->select("t1.*, t2.text as category");
        }

        $this->db->from("$this->table as t1");

        $this->db->join('kh_room_category as t2','t2.id=t1.cat_id','LEFT');

        if (!empty($where)) {
            $this->db->where($where);
        }

        if (!empty($where_in)) {
            $this->db->where_in('t1.id', $where_in);
        }

        if (!empty($order)) {
            $this->db->order_by($order);
        } else {
            $this->db->order_by('t1.id', 'desc');
        }

        if (!empty($limit)) {
            $this->db->limit($limit, $offset);
        }

        $sql = $this->db->get();
        return $sql->result();
    }

    public function getById($id)
    {
        # code...
        $sql = $this->db->select("t1.*, t2.text as category")
            ->join('kh_room_category as t2','t2.id=t1.cat_id','LEFT')
            ->where("t1.id", $id)
            ->get("$this->table as t1");

        return $sql->row();
    }

    public function store($data = null)
    {
        # code...
        if (empty($data["id"])) {
            // load common model for get token for new country
            $num_row = $this->db->get_where("$this->table", ["text" => trim($data["text"])]);

            if ($num_row->num_rows() == 0) {
                $this->db->insert("$this->table", $data);
            } else {
                return array(
                    "status" => FALSE,
                    "message" => "Record already exit's."
                );
            }
        } else {
            $record = $this->db->get_where("$this->table", ["text" => trim($data["text"])]);
            if (!empty($record->row()) && $record->row()->id == $data["id"]) {
                unset($data["text"]);
                $this->db->where("id", $data["id"])->update("$this->table", $data);
            } else {
                if ($record->num_rows() > 0) {
                    return array(
                        "status" => FALSE,
                        "message" => "Record already exit's."
                    );
                }
                $this->db->where("id", $data["id"])->update("$this->table", $data);
            }
        }

        if ($this->db->affected_rows() > 0) {
            return array(
                "status" => TRUE,
                "id" => empty($data["id"]) ? $this->db->insert_id() : $data["id"],
                "message" => "Record Save Successfully."
            );
        } else {
            return array(
                "status" => FALSE,
                "message" => "Something Went Wrong Please Try Again Later."
            );
        }
    }

    public function delete($id)
    {
        # code...
        $this->db->where("id", $id)->delete("$this->table");

        if ($this->db->affected_rows() > 0) {

            // check if user image available
            $sql = $this->db->where(["ref_id" => $id, "title" => "banner_img"])->get("ns_attachment");
            $data = $sql->row();
            if ($sql->num_rows() > 0) {
                $this->db->where(["ref_id" => $id, "title" => "banner_img"])->delete("ns_attachment");
                @unlink('assets/doc_file_img/banner_img/' . $data->file_name);
                @unlink('assets/doc_file_img/banner_img/thumbnail/' . $data->file_name);
            }

            return true;
        } else {
            return false;
        }
    }

    public function deleteMulti($id_arr)
    {
        # code...

        $this->db->where_in("id", $id_arr)->delete("$this->table");

        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
}
