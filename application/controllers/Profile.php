<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load necessary helpers and libraries
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('Profile_model');

        // Security: Authentication check (placeholder)
        // if (!$this->session->userdata('logged_in')) {
        //     redirect('login'); // Redirect to login page if not authenticated
        // }

        // Security: CSRF protection (CodeIgniter handles this by default with form_open)
    }

    public function view() {
        $data['user'] = $this->Profile_model->get_user_data($this->session->userdata('user_id'));
        $this->load->view('profile/view', $data);
    }

    public function edit() {
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            // Form validation rules            $this->form_validation->set_rules('fname_th', 'ชื่อ', 'required');
            $this->form_validation->set_rules('lname_th', 'นามสกุล', 'required');
            $this->form_validation->set_rules('email', 'อีเมล', 'required|valid_email');

            if ($this->form_validation->run() == FALSE) {
                // Validation failed
                $this->load->view('profile/edit');
            } else {
                // Validation passed, process update
                $user_id = $this->session->userdata('user_id');
                $data = array(
                    'fname_th' => $this->input->post('fname_th'),
                    'lname_th' => $this->input->post('lname_th'),
                    'email' => $this->input->post('email'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                // Handle profile picture upload
                $config['upload_path'] = './uploads/profile_pictures/';
                $config['allowed_types'] = 'gif|jpg|png';
                $config['max_size'] = 2048; // 2MB
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('profile_picture')) {
                    $upload_data = $this->upload->data();
                    $data['profile_picture'] = $upload_data['file_name'];
                } else {
                    // Handle upload error (optional)
                    $error = array('error' => $this->upload->display_errors());
                    // You might want to log this error or display it to the user
                }

                if ($this->Profile_model->update_user_data($user_id, $data)) {
                    // Success
                    $this->session->set_flashdata('success', 'ข้อมูลส่วนตัวได้รับการอัปเดตแล้ว');
                    redirect('profile/view');
                } else {
                    // Error
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล');
                    redirect('profile/edit');
                }
            }
        } else {
            $data['user'] = $this->Profile_model->get_user_data($this->session->userdata('user_id'));
            $this->load->view('profile/edit', $data);
        }
    }

    public function reset_password() {
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $this->form_validation->set_rules('current_password', 'รหัสผ่านปัจจุบัน', 'required');
            $this->form_validation->set_rules('new_password', 'รหัสผ่านใหม่', 'required|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]');
            $this->form_validation->set_rules('confirm_password', 'ยืนยันรหัสผ่านใหม่', 'required|matches[new_password]');

            if ($this->form_validation->run() == FALSE) {
                // Validation failed
                $this->load->view('profile/reset_password');
            } else {
                $user_id = $this->session->userdata('user_id');
                $current_password = $this->input->post('current_password');
                $new_password = $this->input->post('new_password');

                // Verify current password
                if ($this->Profile_model->verify_password($user_id, $current_password)) {
                    // Hash new password (using password_hash for PHP 5.5+, if not available, use custom bcrypt implementation)
                    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                    // For PHP 5.3/5.4, you might need a polyfill or a custom bcrypt library

                    if ($this->Profile_model->update_password($user_id, $hashed_password)) {
                        $this->session->set_flashdata('success', 'รหัสผ่านได้รับการเปลี่ยนแปลงแล้ว');
                        redirect('profile/view');
                    } else {
                        $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการเปลี่ยนรหัสผ่าน');
                        redirect('profile/reset_password');
                    }
                } else {
                    $this->session->set_flashdata('error', 'รหัสผ่านปัจจุบันไม่ถูกต้อง');
                    $this->load->view('profile/reset_password');
                }
            }
        } else {
            $this->load->view('profile/reset_password');
        }
    }
}
?>

