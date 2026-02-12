<?php

class UserController extends CI_Controller {

    public function index()
    {
        $data['all_items'] = $this->db->order_by('item_id','DESC')->get('portfolio')->result_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/index', $data);
        $this->load->view('user/includes/clients');
        $this->load->view('user/includes/footer');
    }

    public function about()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/about');
        $this->load->view('user/includes/clients');
        $this->load->view('user/includes/footer');
    }

    public function portfolio()
    {
        $data['all_items'] = $this->db->order_by('item_id','DESC')->get('portfolio')->result_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/portfolio', $data);
        $this->load->view('user/includes/footer');
    }

    public function portfolio_details($id)
    {
        $data['portfolio_data'] = $this->db->where('item_id', $id)->get('portfolio')->row_array();

        $this->load->view('user/includes/header');
        $this->load->view('user/portfolio_details',$data);
        $this->load->view('user/includes/footer');
    }

    public function services()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/services');
        $this->load->view('user/includes/clients');
        $this->load->view('user/includes/footer');
    }

    public function blog()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/blog');
        $this->load->view('user/includes/footer');
    }

    public function single_blog()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/single_blog');
        $this->load->view('user/includes/footer');
    }

    public function contact()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/contact');
        $this->load->view('user/includes/footer');
    }

    public function contact_process()
    {
        $name          = $_POST['name'];
        $email         = $_POST['email'];
        $subject        = $_POST['subject'];
        $message        = $_POST['message'];
        $date = date("F j, Y");

        if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)){

            $data = [
                'c_name'       => $name,
                'c_email'      => $email,
                'c_subject'    => $subject,
                'c_date'       => $date,
                'c_message'    => $message

            ];

            $this->db->insert('contact', $data);
            $this->session->set_flashdata('SUCCS','Message successfully sent!');
            redirect(base_url('contact'));


        }else{
            $this->session->set_flashdata('ERROR','Message not sent! Please try again!');
            redirect(base_url('contact'));
        }

        redirect(base_url('contact'));
    }

    public function elements()
    {
        $this->load->view('user/includes/header');
        $this->load->view('user/elements');
        $this->load->view('user/includes/footer');
    }
}