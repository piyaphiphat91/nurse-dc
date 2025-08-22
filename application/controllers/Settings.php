<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Settings_model');
        $this->load->library('session');
        $this->load->helper('url');
        
        // Check if user is logged in and is admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    /**
     * Settings index page
     */
    public function index() {
        $data = array();
        
        // Page info
        $data['page_title'] = 'ตั้งค่าระบบ';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก', 'url' => site_url('dashboard')),
            array('title' => 'ตั้งค่าระบบ')
        );
        
        // Get current settings
        $data['footer_text'] = $this->Settings_model->get_footer_text();
        $data['system_name'] = $this->Settings_model->get_system_name();
        
        // Handle form submission
        if ($this->input->post()) {
            $this->update_settings();
        }
        
        $data['content'] = $this->load->view('settings/index', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Update settings
     */
    private function update_settings() {
        $footer_text = $this->input->post('footer_text');
        $system_name = $this->input->post('system_name');
        
        if ($footer_text) {
            $this->Settings_model->update_footer_text($footer_text);
        }
        
        if ($system_name) {
            $this->Settings_model->update_system_name($system_name);
        }
        
        $this->session->set_flashdata('success', 'บันทึกการตั้งค่าเรียบร้อยแล้ว');
        redirect('settings');
    }

    /**
     * AJAX update footer text
     */
    public function update_footer() {
        if ($this->input->is_ajax_request() && $this->input->post()) {
            $footer_text = $this->input->post('footer_text');
            
            if ($this->Settings_model->update_footer_text($footer_text)) {
                echo json_encode(array('status' => 'success', 'message' => 'อัปเดต Footer เรียบร้อยแล้ว'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการอัปเดต'));
            }
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid request'));
        }
    }
}
