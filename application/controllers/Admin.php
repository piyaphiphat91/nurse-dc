<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // โหลด password compatibility functions สำหรับ PHP 5.6
        require_once(APPPATH . 'libraries/Password_compat.php');
        
        $this->load->model('User_model');
        $this->load->model('Department_model');
        $this->load->model('Position_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('Excel_export');
        $this->load->library('Encryption_lib');
        $this->load->helper('url');
        
        // Check if user is logged in and is admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
    }

    /**
     * User management index page
     */
    public function users() {
        // Debug session data
        log_message('debug', 'Admin users() called');
        log_message('debug', 'Session user_id: ' . $this->session->userdata('user_id'));
        log_message('debug', 'Session role: ' . $this->session->userdata('role'));
        
        $data = array();
        $data['title'] = 'จัดการผู้ใช้งาน';
        
        // Pagination configuration
        $this->load->library('pagination');
        $config['base_url'] = base_url('admin/users');
        $config['total_rows'] = $this->User_model->count_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        
        // Pagination styling for AdminLTE
        $config['full_tag_open'] = '<nav aria-label="Page navigation"><ul class="pagination pagination-sm m-0 float-right">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = 'Next';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = 'Previous';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        // Search functionality
        $search = $this->input->get('search');
        if (!empty($search)) {
            $data['users'] = $this->User_model->search($search, $config['per_page'], $page);
            $config['total_rows'] = $this->User_model->count_search($search);
            $this->pagination->initialize($config);
        } else {
            $data['users'] = $this->User_model->get_all($config['per_page'], $page);
        }
        
        // ถอดรหัสข้อมูลผู้ใช้งานสำหรับการแสดงผล
        if (!empty($data['users'])) {
            foreach ($data['users'] as &$user) {
                $user = $this->encryption_lib->decrypt_user_data($user);
            }
        }
        
        $data['pagination'] = $this->pagination->create_links();
        $data['search'] = $search;
        $current_user = $this->User_model->get_by_id($this->session->userdata('user_id'));
        $data['current_user'] = $this->encryption_lib->decrypt_user_data($current_user);
        
        // Material Dashboard layout data
        $data['page_title'] = 'จัดการผู้ใช้งาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => site_url('dashboard')),
            array('title' => 'จัดการผู้ใช้งาน')
        );
        
        $data['content'] = $this->load->view('admin/material_users', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Add new user
     */
    public function add_user() {
        $data = array();
        $data['title'] = 'เพิ่มผู้ใช้งานใหม่';
        $data['departments'] = $this->Department_model->get_all();
        $data['positions'] = $this->Position_model->get_all();
        $current_user = $this->User_model->get_by_id($this->session->userdata('user_id'));
        $data['current_user'] = $this->encryption_lib->decrypt_user_data($current_user);
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'ชื่อผู้ใช้', 'required|min_length[3]|max_length[50]|is_unique[users.username]');
            $this->form_validation->set_rules('email', 'อีเมล', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'รหัสผ่าน', 'required|min_length[8]');
            $this->form_validation->set_rules('confirm_password', 'ยืนยันรหัสผ่าน', 'required|matches[password]');
            $this->form_validation->set_rules('fname_th', 'ชื่อ (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('lname_th', 'นามสกุล (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('depart_id', 'หน่วยงาน', 'required|numeric');
            $this->form_validation->set_rules('position_id', 'ตำแหน่งปัจจุบัน', 'required|numeric');
            $this->form_validation->set_rules('role', 'ระดับผู้ใช้งาน', 'required|in_list[user,admin]');
            
            if ($this->form_validation->run() === TRUE) {
                $user_data = array(
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'password' => $this->input->post('password'),
                    'fname_th' => $this->input->post('fname_th'),
                    'lname_th' => $this->input->post('lname_th'),
                    'fname_en' => $this->input->post('fname_en'),
                    'lname_en' => $this->input->post('lname_en'),
                    'depart_id' => $this->input->post('depart_id'),
                    'position_id' => $this->input->post('position_id'),
                    'role' => $this->input->post('role'),
                    'status' => 'active'
                );
                
                // เข้ารหัสข้อมูลผู้ใช้งาน
                $user_data = $this->encryption_lib->encrypt_user_data($user_data);
                
                if ($this->User_model->create($user_data)) {
                    $this->session->set_flashdata('success', 'เพิ่มผู้ใช้งานใหม่เรียบร้อยแล้ว');
                    redirect('admin/users');
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการเพิ่มผู้ใช้งาน');
                }
            }
        }
        
        // Material Dashboard layout data
        $data['page_title'] = 'เพิ่มผู้ใช้งานใหม่';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => site_url('dashboard')),
            array('title' => 'จัดการผู้ใช้งาน', 'url' => site_url('admin/users')),
            array('title' => 'เพิ่มผู้ใช้งานใหม่')
        );
        
        $data['content'] = $this->load->view('admin/add_user_content', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Edit user
     */
    public function edit_user($id) {
        $data = array();
        $data['title'] = 'แก้ไขข้อมูลผู้ใช้งาน';
        $user = $this->User_model->get_by_id($id);
        $data['departments'] = $this->Department_model->get_all();
        $data['positions'] = $this->Position_model->get_all();
        $current_user = $this->User_model->get_by_id($this->session->userdata('user_id'));
        
        if (!$user) {
            show_404();
        }
        
        // ถอดรหัสข้อมูลผู้ใช้งานเพื่อแสดงผล
        $data['user'] = $this->encryption_lib->decrypt_user_data($user);
        $data['current_user'] = $this->encryption_lib->decrypt_user_data($current_user);
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'ชื่อผู้ใช้', 'required|min_length[3]|max_length[50]');
            $this->form_validation->set_rules('email', 'อีเมล', 'required|valid_email');
            $this->form_validation->set_rules('fname_th', 'ชื่อ (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('lname_th', 'นามสกุล (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('depart_id', 'หน่วยงาน', 'required|numeric');
            $this->form_validation->set_rules('position_id', 'ตำแหน่งปัจจุบัน', 'required|numeric');
            $this->form_validation->set_rules('role', 'ระดับผู้ใช้งาน', 'required|in_list[user,admin]');
            
            // Check if password is being changed
            if (!empty($this->input->post('password'))) {
                $this->form_validation->set_rules('password', 'รหัสผ่าน', 'min_length[8]');
                $this->form_validation->set_rules('confirm_password', 'ยืนยันรหัสผ่าน', 'matches[password]');
            }
            
            // Check username uniqueness (excluding current user)
            if ($this->User_model->username_exists($this->input->post('username'), $id)) {
                $this->form_validation->set_rules('username', 'ชื่อผู้ใช้', 'callback_username_check');
            }
            
            // Check email uniqueness (excluding current user)
            if ($this->User_model->email_exists($this->input->post('email'), $id)) {
                $this->form_validation->set_rules('email', 'อีเมล', 'callback_email_check');
            }
            
            if ($this->form_validation->run() === TRUE) {
                $user_data = array(
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'fname_th' => $this->input->post('fname_th'),
                    'lname_th' => $this->input->post('lname_th'),
                    'fname_en' => $this->input->post('fname_en'),
                    'lname_en' => $this->input->post('lname_en'),
                    'depart_id' => $this->input->post('depart_id'),
                    'position_id' => $this->input->post('position_id'),
                    'role' => $this->input->post('role'),
                    'status' => $this->input->post('status')
                );
                
                // เข้ารหัสข้อมูลผู้ใช้งาน
                $user_data = $this->encryption_lib->encrypt_user_data($user_data);
                
                // Add password if provided
                if (!empty($this->input->post('password'))) {
                    $user_data['password'] = $this->input->post('password');
                }
                
                if ($this->User_model->update($id, $user_data)) {
                    $this->session->set_flashdata('success', 'แก้ไขข้อมูลผู้ใช้งานเรียบร้อยแล้ว');
                    redirect('admin/users');
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการแก้ไขข้อมูล');
                }
            }
        }
        
        // Material Dashboard layout data
        $data['page_title'] = 'แก้ไขข้อมูลผู้ใช้งาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => site_url('dashboard')),
            array('title' => 'จัดการผู้ใช้งาน', 'url' => site_url('admin/users')),
            array('title' => 'แก้ไขข้อมูลผู้ใช้งาน')
        );
        
        $data['content'] = $this->load->view('admin/edit_user_content', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Delete user
     */
    public function delete_user($id) {
        $user = $this->User_model->get_by_id($id);
        
        if (!$user) {
            $this->session->set_flashdata('error', 'ไม่พบผู้ใช้งานที่ต้องการลบ');
            redirect('admin/users');
        }
        
        // Prevent deleting current user
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'ไม่สามารถลบบัญชีของตนเองได้');
            redirect('admin/users');
        }
        
        if ($this->User_model->delete($id)) {
            $this->session->set_flashdata('success', 'ลบผู้ใช้งานเรียบร้อยแล้ว');
        } else {
            $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการลบผู้ใช้งาน');
        }
        
        redirect('admin/users');
    }

    /**
     * View user details
     */
    public function view_user($id) {
        $data = array();
        $data['title'] = 'รายละเอียดผู้ใช้งาน';
        $user = $this->User_model->get_by_id($id);
        $current_user = $this->User_model->get_by_id($this->session->userdata('user_id'));
        
        if (!$user) {
            show_404();
        }
        
        // ถอดรหัสข้อมูลผู้ใช้งานสำหรับการแสดงผล
        $data['user'] = $this->encryption_lib->decrypt_user_data($user);
        $data['current_user'] = $this->encryption_lib->decrypt_user_data($current_user);
        
        // Material Dashboard layout data
        $data['page_title'] = 'รายละเอียดผู้ใช้งาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => site_url('dashboard')),
            array('title' => 'จัดการผู้ใช้งาน', 'url' => site_url('admin/users')),
            array('title' => 'รายละเอียดผู้ใช้งาน')
        );
        
        $data['content'] = $this->load->view('admin/view_user_content', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Export users to Excel
     */
    public function export_excel() {
        $users = $this->User_model->get_for_export();
        
        // ถอดรหัสข้อมูลผู้ใช้งานสำหรับการ export
        if (!empty($users)) {
            foreach ($users as &$user) {
                $user = $this->encryption_lib->decrypt_user_data($user);
            }
        }
        
        $this->excel_export->export_users($users);
    }

    /**
     * Export users to CSV
     */
    public function export_csv() {
        $users = $this->User_model->get_for_export();
        
        // ถอดรหัสข้อมูลผู้ใช้งานสำหรับการ export
        if (!empty($users)) {
            foreach ($users as &$user) {
                $user = $this->encryption_lib->decrypt_user_data($user);
            }
        }
        
        $this->excel_export->export_users_csv($users);
    }

    /**
     * User statistics
     */
    public function statistics() {
        $data = array();
        $data['title'] = 'สถิติผู้ใช้งาน';
        $data['stats'] = $this->User_model->get_statistics();
        $data['current_user'] = $this->User_model->get_by_id($this->session->userdata('user_id'));
        
        $this->load->view('admin/user_statistics', $data);
    }

    /**
     * Custom validation callbacks
     */
    public function username_check($username) {
        $this->form_validation->set_message('username_check', 'ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว');
        return FALSE;
    }

    public function email_check($email) {
        $this->form_validation->set_message('email_check', 'อีเมลนี้มีอยู่ในระบบแล้ว');
        return FALSE;
    }
}
