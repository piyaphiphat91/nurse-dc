<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Departments extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Department_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->helper('form');
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Check if user is admin
        if ($this->session->userdata('role') !== 'admin') {
            show_error('คุณไม่มีสิทธิ์เข้าใช้งานหน้านี้', 403, 'ไม่มีสิทธิ์เข้าใช้งาน');
        }
    }

    /**
     * Department list page
     */
    public function index() {
        $data = array();
        
        // Page info
        $data['page_title'] = 'จัดการหน่วยงาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => base_url()),
            array('title' => 'จัดการหน่วยงาน')
        );
        
        // Get search parameters
        $search = $this->input->get('search');
        $per_page = 10;
        $page = ($this->input->get('page')) ? $this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        // Get departments with pagination
        if ($search) {
            $departments = $this->Department_model->search($search, $per_page, $offset);
            $total_rows = $this->Department_model->count_search($search);
        } else {
            $departments = $this->Department_model->get_all_paginated($per_page, $offset);
            $total_rows = $this->Department_model->count_all();
        }
        
        // Add user count to each department
        foreach ($departments as &$dept) {
            $dept['user_count'] = $this->User_model->count_by_department($dept['id']);
        }
        
        $data['departments'] = $departments;
        $data['total_rows'] = $total_rows;
        $data['per_page'] = $per_page;
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($total_rows / $per_page);
        $data['search'] = $search;
        
        // Load view
        $data['content'] = $this->load->view('departments/index', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Create new department page
     */
    public function create() {
        $data = array();
        
        // Page info
        $data['page_title'] = 'เพิ่มหน่วยงานใหม่';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => base_url()),
            array('title' => 'จัดการหน่วยงาน', 'url' => base_url('admin/departments')),
            array('title' => 'เพิ่มหน่วยงานใหม่')
        );
        
        // Load view
        $data['content'] = $this->load->view('departments/create', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Store new department
     */
    public function store() {
        // Set validation rules
        $this->form_validation->set_rules('name', 'ชื่อหน่วยงาน', 'required|trim|max_length[255]|is_unique[departments.name]');
        $this->form_validation->set_rules('description', 'รายละเอียด', 'trim');
        
        // Set custom error messages
        $this->form_validation->set_message('required', '{field} จำเป็นต้องกรอก');
        $this->form_validation->set_message('max_length', '{field} ต้องไม่เกิน {param} ตัวอักษร');
        $this->form_validation->set_message('is_unique', '{field} นี้มีอยู่ในระบบแล้ว');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, reload create page
            $this->create();
        } else {
            // Validation passed, create department
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            );
            
            if ($this->Department_model->create($data)) {
                $this->session->set_flashdata('success', 'เพิ่มหน่วยงานเรียบร้อยแล้ว');
                redirect('admin/departments');
            } else {
                $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการเพิ่มหน่วยงาน');
                $this->create();
            }
        }
    }

    /**
     * View department details
     */
    public function view($id) {
        $department = $this->Department_model->get_by_id($id);
        
        if (!$department) {
            show_404();
        }
        
        $data = array();
        
        // Page info
        $data['page_title'] = 'รายละเอียดหน่วยงาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => base_url()),
            array('title' => 'จัดการหน่วยงาน', 'url' => base_url('admin/departments')),
            array('title' => 'รายละเอียดหน่วยงาน')
        );
        
        // Get department users
        $department['users'] = $this->User_model->get_by_department($id);
        $department['user_count'] = count($department['users']);
        
        $data['department'] = $department;
        
        // Load view
        $data['content'] = $this->load->view('departments/view', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Edit department page
     */
    public function edit($id) {
        $department = $this->Department_model->get_by_id($id);
        
        if (!$department) {
            show_404();
        }
        
        $data = array();
        
        // Page info
        $data['page_title'] = 'แก้ไขหน่วยงาน';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => base_url()),
            array('title' => 'จัดการหน่วยงาน', 'url' => base_url('admin/departments')),
            array('title' => 'แก้ไขหน่วยงาน')
        );
        
        $data['department'] = $department;
        
        // Load view
        $data['content'] = $this->load->view('departments/edit', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Update department
     */
    public function update($id) {
        $department = $this->Department_model->get_by_id($id);
        
        if (!$department) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'ชื่อหน่วยงาน', 'required|trim|max_length[255]|callback_check_unique_name[' . $id . ']');
        $this->form_validation->set_rules('description', 'รายละเอียด', 'trim');
        
        // Set custom error messages
        $this->form_validation->set_message('required', '{field} จำเป็นต้องกรอก');
        $this->form_validation->set_message('max_length', '{field} ต้องไม่เกิน {param} ตัวอักษร');
        $this->form_validation->set_message('check_unique_name', '{field} นี้มีอยู่ในระบบแล้ว');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, reload edit page
            $this->edit($id);
        } else {
            // Validation passed, update department
            $data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description')
            );
            
            if ($this->Department_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'แก้ไขหน่วยงานเรียบร้อยแล้ว');
                redirect('admin/departments');
            } else {
                $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการแก้ไขหน่วยงาน');
                $this->edit($id);
            }
        }
    }

    /**
     * Delete department
     */
    public function delete($id) {
        $department = $this->Department_model->get_by_id($id);
        
        if (!$department) {
            show_404();
        }
        
        // Check if department has users
        $user_count = $this->User_model->count_by_department($id);
        if ($user_count > 0) {
            $this->session->set_flashdata('error', 'ไม่สามารถลบหน่วยงานที่มีผู้ใช้งานอยู่ได้');
            redirect('admin/departments');
        }
        
        if ($this->Department_model->delete($id)) {
            $this->session->set_flashdata('success', 'ลบหน่วยงานเรียบร้อยแล้ว');
        } else {
            $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการลบหน่วยงาน');
        }
        
        redirect('admin/departments');
    }

    /**
     * Export departments to Excel
     */
    public function export() {
        $this->load->library('Excel_export');
        
        $departments = $this->Department_model->get_all();
        
        // Add user count to each department
        foreach ($departments as &$dept) {
            $dept['user_count'] = $this->User_model->count_by_department($dept['id']);
        }
        
        $filename = 'departments_' . date('Y-m-d_H-i-s') . '.csv';
        
        $this->excel_export->export_departments($departments, $filename);
    }

    /**
     * Custom validation callback for unique name (excluding current record)
     */
    public function check_unique_name($name, $id) {
        $existing = $this->Department_model->get_by_name($name);
        
        if ($existing && $existing['id'] != $id) {
            return FALSE;
        }
        
        return TRUE;
    }
}
?>
