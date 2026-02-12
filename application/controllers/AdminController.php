<?php

class AdminController extends CI_Controller {

    public function index(){
        $this->load->view('admin/login/login');
    }

    public function login_act(){
        $username = $_POST['username'];
        $password = $_POST['password'];

        if (!empty($username) && !empty($password)){
            $data = [
                'admin_username' => $username,
                'admin_password' => md5($password),
            ];

            $result = $this->db->where($data)->get('admin')->row_array();

            if ($result){

                if ($result['admin_status'] !== 'Active'){
                    $this->session->set_flashdata('ERROR','Your account not active!');
                    redirect($_SERVER['HTTP_REFERER']);
                }

                $_SESSION['admin_data'] = $result;
                redirect(base_url('admin_dashboard'));
            }else{
                $this->session->set_flashdata('ERROR','User not found!');
                redirect($_SERVER['HTTP_REFERER']);
            }

        }else{
            $this->session->set_flashdata('ERROR','Please fill out all fields!');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function log_out(){
        unset($_SESSION['admin_data']);
        redirect(base_url('admin_login'));
    }

    public function dashboard(){
        $this->load->view('admin/includes/header');
        $this->load->view('admin/includes/sidebar');
        $this->load->view('admin/index');
        $this->load->view('admin/includes/footer');
    }

///////////////////////////
//    PORTFOLIO_ITEM     //
//////////////////////////


    public function portfolio_item_list(){

        $data['all_items'] = $this->db->order_by('item_id','DESC')->get('portfolio')->result_array();
        $this->load->view('admin/portfolio_item/list', $data);
    }

    public function portfolio_item_add(){
        $this->load->view('admin/portfolio_item/add');
    }

    public function portfolio_item_add_act(){

        $title          = $_POST['item_title'];
        $client         = $_POST['item_client'];
        $website        = $_POST['item_website'];
        $details        = $_POST['item_details'];
        $description    = $_POST['item_description'];
        $date           = $_POST['item_date'];
        $status         = $_POST['item_status'];

        if (!empty($title) && !empty($description) && !empty($client) && !empty($website) && !empty($status)){

            $config['upload_path']          = './uploads/portfolio/';
            $config['allowed_types']        = 'gif|jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('item_file')){

                $file_name = $this->upload->data("file_name");

                $data = [
                    'item_title'        => $title,
                    'item_client'       => $client,
                    'item_website'      => $website,
                    'item_details'      => $details,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_status'       => $status,
                    'item_file'         => $file_name,
                ];


            }else{
                $data = [
                    'item_title'        => $title,
                    'item_client'       => $client,
                    'item_website'      => $website,
                    'item_details'      => $details,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_status'       => $status,
                ];

            }
            $this->db->insert('portfolio', $data);
            redirect(base_url('admin_portfolio_list'));


        }else{
            redirect(base_url($_SERVER['HTTP_REFERER']));
        }

        redirect(base_url('item_list'));

    }

    public function portfolio_item_view($id){
        $data['single_item'] = $this->db->where('item_id', $id)->get('portfolio')->row_array();
        $this->load->view('admin/portfolio_item/single', $data);
    }

    public function portfolio_item_edit($id){
        $data['single_item'] = $this->db->where('item_id', $id)->get('portfolio')->row_array();
        $this->load->view('admin/portfolio_item/edit', $data);
    }

    public function portfolio_item_edit_act($id){
        $title          = $_POST['item_title'];
        $client         = $_POST['item_client'];
        $website        = $_POST['item_website'];
        $details        = $_POST['item_details'];
        $description    = $_POST['item_description'];
        $date           = $_POST['item_date'];
        $status         = $_POST['item_status'];

        if (!empty($title) && !empty($description) && !empty($client) && !empty($website) && !empty($status)){

            $config['upload_path']          = './uploads/portfolio/';
            $config['allowed_types']        = 'gif|jpg|png|jpeg';
            $config['max_size']             = 10000;
            $config['encrypt_name']         = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('item_file')){

                $file_name = $this->upload->data("file_name");

                $data = [
                    'item_title'        => $title,
                    'item_client'       => $client,
                    'item_website'      => $website,
                    'item_details'      => $details,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_status'       => $status,
                    'item_file'         => $file_name,
                ];


            }else{
                $data = [
                    'item_title'        => $title,
                    'item_client'       => $client,
                    'item_website'      => $website,
                    'item_details'      => $details,
                    'item_description'  => $description,
                    'item_date'         => $date,
                    'item_status'       => $status,
                ];

            }
            $this->db->where('item_id', $id)->update('portfolio', $data);
            redirect(base_url('admin_portfolio_list'));


        }else{
            redirect(base_url($_SERVER['HTTP_REFERER']));
        }

        redirect(base_url('item_list'));
    }

    public function portfolio_item_delete($id){
        $this->db->where('item_id', $id)->delete('portfolio');
        redirect(base_url('admin_portfolio_list'));
    }


///////////////////////////
//    PORTFOLIO_ITEM     //
//////////////////////////


///////////////////////////
//        CONTACT        //
//////////////////////////


    public function admin_contact(){

        $contact['allcontact'] = $this->db->order_by('c_id','DESC')->get('contact')->result_array();

        $this->load->view('admin/contact/contact',$contact);
    }

    public function contact_single($id){
        $contact['contact_data'] = $this->db->where('c_id', $id)->get('contact')->row_array();
        $this->load->view('admin/contact/contact_single',$contact);
    }


///////////////////////////
//        CONTACT        //
//////////////////////////


}
