<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kdrest_Ctrl extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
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
        $this->load->view('menu');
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
        $this->load->view('rooms');
    }
}