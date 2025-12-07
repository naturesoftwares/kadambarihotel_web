<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Website_Ctrl extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->load->view('home');
    }

    public function about()
    {
        $this->load->view('about');
    }

    public function menu()
    {
        // load model
        $this->load->model("Menu_Mdl");
        $category = $this->Menu_Mdl->getMenuCategory("id, text");

        foreach ($category as $index => $row) {
            # code...
            $row->product = $this->Menu_Mdl->getAll(NULL, ["t1.cat_id" => $row->id]);
        }

        #echo "<pre>"; print_r($category); die;

        if (isset($_GET["menu_item"])) {

            $item_id = base64_decode($_GET["menu_item"]);

            $menu_item = $this->Menu_Mdl->getById($item_id);

            $id = $menu_item->id;
            $qty = 1;
            $price = $menu_item->price;
            $name = $menu_item->text;
            $image = $menu_item->image1;

            $cart_item = array(
                'id'        => "$id",
                'qty'       => $qty,
                'price'     => $price,
                'name'      => "$name",
                'image'     => $image,
                'type'      => 'menu'
            );

            $this->cart->insert($cart_item);

            $cart_item = $this->cart->contents();

            return redirect($_SERVER["HTTP_REFERER"]);
        }

        $this->load->view('menu', ["category_list" => $category]);
    }

    public function contact()
    {
        $this->load->view('contact');
    }

    public function terms()
    {
        $this->load->view('terms');
    }

    public function privacy()
    {
        $this->load->view('privacy');
    }

    public function rooms()
    {

        // load model
        $this->load->model("Room_Mdl");

        $room_list = $this->Room_Mdl->getAll();


        if (isset($_GET["single_room"])) {

            $room_id = base64_decode($_GET["single_room"]);

            $single_room = $this->Room_Mdl->getById($room_id);

            $id = $single_room->id;
            $qty = 1;
            $price = $single_room->price;
            $name = $single_room->text;
            $image = $single_room->image1;
            
            // print_r($name); die;

            $cart_item = array(
                'id'        => "$id",
                'qty'       => $qty,
                'price'     => $price,
                'name'      => "$name",
                'image'     => $image,
                'type'      => 'room',
            );

            $res = $this->cart->insert($cart_item);
            
            // print_r($res); die;

            $cart_item = $this->cart->contents();

            return redirect($_SERVER["HTTP_REFERER"]);
        }

        #echo "<pre>"; print_r($room_list); die;

        $this->load->view('rooms', [
            'room_list' => $room_list
        ]);
    }

    public function cart()
    {
        $cart_item = $this->cart->contents();

        // load model
        $this->load->model("Common_Mdl");
        $merchant_order_id = $this->Common_Mdl->random_string(6);

        $this->load->view('cart', [
            "cart_list" => $cart_item,
            "merchant_order_id" => $merchant_order_id
        ]);
    }

    public function removeCartItem()
    {
        # XSS Filtering (https://www.codeigniter.com/user_guide/libraries/security.html)
        $rowid = $this->security->xss_clean($this->input->get("rowid"));
        $this->cart->remove($rowid);
        return redirect($_SERVER["HTTP_REFERER"]);
    }

    public function deleteAllCartItem()
    {
        $this->cart->destroy();
        return redirect($_SERVER["HTTP_REFERER"]);
    }

    public function updateCart()
    {
        # XSS Filtering (https://www.codeigniter.com/user_guide/libraries/security.html)
        $data = $this->security->xss_clean($this->input->post("qty"));

        $cart_item = [];
        foreach ($data as $rowid => $qty) {
            # code...
            array_push($cart_item, [
                "rowid" => $rowid,
                "qty" => $qty
            ]);
        }

        $this->cart->update($cart_item);
        return redirect($_SERVER["HTTP_REFERER"]);
    }

    // initialized cURL Request
    private function get_curl_handle($payment_id, $amount)
    {
        $url = 'https://api.razorpay.com/v1/payments/' . $payment_id . '/capture';

        $params = http_build_query(array(
            'amount' => "$amount",
            'currency' => "INR",
        ));

        //cURL Request
        $ch = curl_init();
        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, KEY_ID . ':' . KEY_SECRET);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        return $ch;
    }

    public function store()
    {
        # XSS Filtering (https://www.codeigniter.com/user_guide/libraries/security.html)
        $data = $this->security->xss_clean($this->input->post());

        $cart_item = $this->cart->contents();

        $customer = [
            "text" => $data["name"],
            "mobile" => $data["mobile"],
            "email" => $data["email"],
            "add_on" => date("Y-m-d H:i:s")
        ];
        $this->db->insert("kh_customer", $customer);
        $customer_id = $this->db->insert_id();
        $order = [
            "customer_id" => $customer_id,
            "payment_id" => $data["razorpay_payment_id"],
            "merchant_total" => $data["merchant_total"],
            "merchant_order_id" => $data["merchant_order_id"],
            "add_on" => date("Y-m-d H:i:s")
        ];
        $this->db->insert("kh_order", $order);
        $order_id = $this->db->insert_id();

        $msg = '<h5>Hello, Kadambari Hotel, you have a new order.</h5><p><strong>Name: </strong>Saif Khan</p><p><strong>Mobile: </strong>7869908169</p><p><strong>E-Mail: </strong><a href="mailto:ksaif253@gmail.com">ksaif253@gmail.com</a></p><figure class="table"><table><tbody><tr><td><strong>Type</strong></td><td><strong>Name</strong></td><td><strong>Price</strong></td><td><strong>Quantity</strong></td><td><strong>Total</strong></td></tr><tr>';

        $items = [];
        $total_amount = 0;
        foreach ($cart_item as $obj) {
            # code...
            array_push($items, [
                "order_id" => $order_id,
                "menu_id" => $obj['type'] == 'menu' ? $obj['id'] : NULL,
                "room_id" => $obj['type'] == 'room' ? $obj['id'] : NULL,
                "price" => $obj['price'],
                "qty" => $obj['qty'],
                "subtotal" => $obj['subtotal'],
                "name" => $obj['name'],
                "add_on" => date("Y-m-d H:i:s")
            ]);
            $msg .= '<td>' . $obj['type'] . '</td><td>' . $obj['name'] . '</td><td>' . $obj['price'] . '</td><td>' . $obj['qty'] . '</td><td>' . $obj['subtotal'] . '</td>';
            $total_amount += $obj["subtotal"];
        }

        $this->db->insert_batch("kh_order_detail", $items);
        $this->cart->destroy();

        $msg .= '</tr></tbody></table></figure><p><strong>Total Amount: ₹' . $total_amount . '</strong></p><p>&nbsp;</p><p>&nbsp;</p>';

        $this->load->model("Mail_Mdl", "MAIL");
        $date = new DateTime(date("Y-m-d H:i:s"));
        $date = $date->format('d M Y h:i:s');

        $this->MAIL->sendMail("kadambarihotel@gmail.com", "KHR New Order (" . $date . ")", $msg); // kadambarihotel@gmail.com






        // if (!empty($data['razorpay_payment_id']) && !empty($data['merchant_order_id'])) {

        //     $razorpay_payment_id = $data['razorpay_payment_id'];

        //     $amount = $data['merchant_total'];

        //     $success = false;

        //     $error = '';

        //     try {
        //         $ch = $this->get_curl_handle($razorpay_payment_id, $amount);

        //         // execute post
        //         $result = curl_exec($ch);

        //         $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        //         // echo "<pre>";
        //         // print_r($result);
        //         // die;

        //         if ($result === false) {
        //             $success = false;
        //             $error = 'Curl error: ' . curl_error($ch);
        //         } else {
        //             $response_array = json_decode($result, true);

        //             // echo "<pre>"; // print_r($response_array); // exit;

        //             //Check success response
        //             if ($http_status === 200 and isset($response_array['error']) === false) {
        //                 $success = true;
        //             } else {
        //                 $success = false;
        //                 if (!empty($response_array['error']['code'])) {
        //                     $error = $response_array['error']['code'] . ':' . $response_array['error']['description'];
        //                 } else {
        //                     $error = 'RAZORPAY_ERROR:Invalid Response <br/>' . $result;
        //                 }
        //             }
        //         }
        //         #close connection
        //         curl_close($ch);
        //     } catch (Exception $e) {
        //         $success = false;
        //         $error = 'OPENCART_ERROR:Request to Razorpay Failed';
        //     }

        //     if ($success === true) {

        //         $customer = [
        //             "text" => $data["name"],
        //             "mobile" => $data["mobile"],
        //             "email" => $data["email"],
        //             "add_on" => date("Y-m-d H:i:s")
        //         ];
        //         $this->db->insert("kh_customer", $customer);
        //         $customer_id = $this->db->insert_id();
        //         $order = [
        //             "customer_id" => $customer_id,
        //             "payment_id" => $data["razorpay_payment_id"],
        //             "merchant_total" => $data["merchant_total"],
        //             "merchant_order_id" => $data["merchant_order_id"],
        //             "add_on" => date("Y-m-d H:i:s")
        //         ];
        //         $this->db->insert("kh_order", $order);
        //         $order_id = $this->db->insert_id();

        //         $msg = '<h5>Hello, Kadambari Hotel, you have a new order.</h5><p><strong>Name: </strong>Saif Khan</p><p><strong>Mobile: </strong>7869908169</p><p><strong>E-Mail: </strong><a href="mailto:ksaif253@gmail.com">ksaif253@gmail.com</a></p><figure class="table"><table><tbody><tr><td><strong>Image</strong></td><td><strong>Name</strong></td><td><strong>Price</strong></td><td><strong>Quantity</strong></td><td><strong>Total</strong></td></tr><tr>';

        //         $items = [];
        //         foreach ($cart_item as $obj) {
        //             # code...
        //             array_push($items, [
        //                 "order_id" => $order_id,
        //                 "menu_id" => $obj['type'] == 'menu' ? $obj['id'] : NULL,
        //                 "room_id" => $obj['type'] == 'room' ? $obj['id'] : NULL,
        //                 "price" => $obj['price'],
        //                 "qty" => $obj['qty'],
        //                 "subtotal" => $obj['subtotal'],
        //                 "name" => $obj['name'],
        //                 "add_on" => date("Y-m-d H:i:s")
        //             ]);
        //             $msg .= '<td><img style="height:100px; width:100px; object-fit:cover;" src=' . base_url('public/assets/img/' . $obj->image) . ' /></td><td>' . $obj['name'] . '</td><td>' . $obj['price'] . '</td><td>' . $obj['qty'] . '</td><td>' . $obj['subtotal'] . '</td>';
        //         }

        //         $this->db->insert_batch("kh_order_detail", $items);
        //         // $this->cart->destroy();

        //         $msg .= '</tr></tbody></table></figure><p><strong>Total Amount: ₹1080</strong></p><p>&nbsp;</p><p>&nbsp;</p>';

        //         $this->load->model("Mail_Mdl", "MAIL");
        //         $date = new DateTime(date("Y-m-d H:i:s"));
        //         $date = $date->format('d M Y h:i:s');

        //         $this->MAIL->sendMail("rajankhan10000@gmail.com", "KHR New Order (" . $date . ")", $msg);

        //     } else {
        //         $this->session->set_flashdata("error", "Order failed. Contact site administrator, please!");
        //     }
        //     return redirect($_SERVER["HTTP_REFERER"]);
        // } else {
        //     return redirect($_SERVER["HTTP_REFERER"]);
        // }

        return redirect($_SERVER["HTTP_REFERER"]);
    }
}
