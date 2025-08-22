<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // โหลด password compatibility functions สำหรับ PHP 5.6
        require_once(APPPATH . 'libraries/Password_compat.php');
        
        $this->load->model('User_model');
        $this->load->model('Department_model');
        $this->load->model('Position_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        $this->load->library('form_validation');
        $this->load->library('Encryption_lib');
    }

    /**
     * Registration page
     */
    public function register() {
        // If user is already logged in, redirect to dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $data = array();
        $data['departments'] = $this->Department_model->get_dropdown();
        $data['positions'] = $this->Position_model->get_dropdown_options();
        $data['message'] = '';
        $data['message_type'] = '';

        if ($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]|max_length[50]|is_unique[users.username]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|callback_password_check');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
            $this->form_validation->set_rules('fname_th', 'ชื่อ (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('lname_th', 'นามสกุล (ไทย)', 'required|max_length[100]');
            $this->form_validation->set_rules('depart_id', 'หน่วยงาน', 'required|numeric');
            $this->form_validation->set_rules('position_id', 'ตำแหน่งปัจจุบัน', 'required|numeric');

            if ($this->form_validation->run() == TRUE) {
                $user_data = array(
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'password' => $this->input->post('password'),
                    'fname_th' => $this->input->post('fname_th'),
                    'lname_th' => $this->input->post('lname_th'),
                    'fname_en' => $this->input->post('fname_en'),
                    'lname_en' => $this->input->post('lname_en'),
                    'depart_id' => $this->input->post('depart_id'),
                    'position_id' => $this->input->post('position_id')
                );

                // เข้ารหัสข้อมูลผู้ใช้งาน
                $user_data = $this->encryption_lib->encrypt_user_data($user_data);

                if ($this->User_model->create($user_data)) {
                    $data['message'] = 'ลงทะเบียนสำเร็จ! กรุณาเข้าสู่ระบบ';
                    $data['message_type'] = 'success';
                } else {
                    $data['message'] = 'เกิดข้อผิดพลาดในการลงทะเบียน';
                    $data['message_type'] = 'error';
                }
            } else {
                $data['message'] = validation_errors();
                $data['message_type'] = 'error';
            }
        }

        $this->load->view('auth/register', $data);
    }

    /**
     * Login page
     */
    public function login() {
        // If user is already logged in, redirect to dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $data = array();
        $data['message'] = '';
        $data['message_type'] = '';

        if ($this->input->post()) {
            $login = $this->input->post('login');
            $password = $this->input->post('password');

            if (empty($login) || empty($password)) {
                $data['message'] = 'กรุณากรอก Username/Email และรหัสผ่าน';
                $data['message_type'] = 'error';
            } else {
                $user = $this->User_model->verify_login($login, $password);

                if ($user) {
                    if ($user['status'] == 'active') {
                        // Set session data
                        $session_data = array(
                            'user_id' => $user['id'],
                            'username' => $user['username'],
                            'role' => $user['role'],
                            'fname_th' => $user['fname_th'],
                            'lname_th' => $user['lname_th'],
                            'department_name' => $user['department_name'],
                            'position_name' => isset($user['position_name']) ? $user['position_name'] : '',
                            'position_level' => isset($user['position_level']) ? $user['position_level'] : '',
                            'logged_in' => TRUE
                        );
                        $this->session->set_userdata($session_data);

                        redirect('dashboard');
                    } else {
                        $data['message'] = 'บัญชีของคุณถูกระงับ กรุณาติดต่อผู้ดูแลระบบ';
                        $data['message_type'] = 'error';
                    }
                } else {
                    $data['message'] = 'Username/Email หรือรหัสผ่านไม่ถูกต้อง';
                    $data['message_type'] = 'error';
                }
            }
        }

        $this->load->view('auth/login', $data);
    }

    /**
     * Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    /**
     * Password validation callback
     */
    public function password_check($password) {
        if (strlen($password) < 8) {
            $this->form_validation->set_message('password_check', 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร');
            return FALSE;
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $this->form_validation->set_message('password_check', 'รหัสผ่านต้องมีตัวอักษรพิมพ์เล็ก');
            return FALSE;
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $this->form_validation->set_message('password_check', 'รหัสผ่านต้องมีตัวอักษรพิมพ์ใหญ่');
            return FALSE;
        }
        
        if (!preg_match('/[!@#$%^&*]/', $password)) {
            $this->form_validation->set_message('password_check', 'รหัสผ่านต้องมีอักขระพิเศษ (!@#$%^&*)');
            return FALSE;
        }
        
        return TRUE;
    }

    /**
     * Forgot password
     */
    public function forgot_password() {
        $data = array();
        $data['message'] = '';
        $data['message_type'] = '';

        if ($this->input->post()) {
            $email = $this->input->post('email');
            $user = $this->User_model->get_by_email($email);

            if ($user) {
                // Generate new password
                $new_password = $this->generate_password();
                
                if ($this->User_model->update_password($user['id'], $new_password)) {
                    // In real application, send email here
                    $data['message'] = 'รหัสผ่านใหม่: ' . $new_password . ' (ในระบบจริงจะส่งทาง Email)';
                    $data['message_type'] = 'success';
                } else {
                    $data['message'] = 'เกิดข้อผิดพลาดในการรีเซ็ตรหัสผ่าน';
                    $data['message_type'] = 'error';
                }
            } else {
                $data['message'] = 'ไม่พบอีเมลนี้ในระบบ';
                $data['message_type'] = 'error';
            }
        }

        $this->load->view('auth/forgot_password', $data);
    }

    /**
     * Check if username is available (AJAX endpoint)
     */
    public function check_username() {
        // Only allow AJAX requests
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }
        
        $username = $this->input->post('username');
        $response = array();
        
        if (empty($username)) {
            $response['available'] = false;
            $response['message'] = 'กรุณากรอก Username';
        } else if (strlen($username) < 3) {
            $response['available'] = false;
            $response['message'] = 'Username ต้องมีอย่างน้อย 3 ตัวอักษร';
        } else if (strlen($username) > 50) {
            $response['available'] = false;
            $response['message'] = 'Username ต้องไม่เกิน 50 ตัวอักษร';
        } else {
            // Load encryption library
            $this->load->library('Encryption_lib');
            
            // Get all users and check encrypted usernames
            $this->db->select('username');
            $query = $this->db->get('users');
            $users = $query->result_array();
            
            $username_exists = false;
            foreach ($users as $user) {
                $decrypted_username = $this->encryption_lib->decrypt_field($user['username']);
                if ($decrypted_username === $username) {
                    $username_exists = true;
                    break;
                }
            }
            
            if ($username_exists) {
                $response['available'] = false;
                $response['message'] = 'Username นี้ถูกใช้งานแล้ว';
            } else {
                $response['available'] = true;
                $response['message'] = 'Username นี้สามารถใช้งานได้';
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    /**
     * Check if email is available (AJAX endpoint)
     */
    public function check_email() {
        // Only allow AJAX requests
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }
        
        $email = $this->input->post('email');
        $response = array();
        
        if (empty($email)) {
            $response['available'] = false;
            $response['message'] = 'กรุณากรอกอีเมล';
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['available'] = false;
            $response['message'] = 'รูปแบบอีเมลไม่ถูกต้อง';
        } else {
            // Load encryption library
            $this->load->library('Encryption_lib');
            
            // Get all users and check encrypted emails
            $this->db->select('email');
            $query = $this->db->get('users');
            $users = $query->result_array();
            
            $email_exists = false;
            foreach ($users as $user) {
                $decrypted_email = $this->encryption_lib->decrypt_field($user['email']);
                if ($decrypted_email === $email) {
                    $email_exists = true;
                    break;
                }
            }
            
            if ($email_exists) {
                $response['available'] = false;
                $response['message'] = 'อีเมลนี้ถูกใช้งานแล้ว';
            } else {
                $response['available'] = true;
                $response['message'] = 'อีเมลนี้สามารถใช้งานได้';
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    /**
     * Generate random password
     */
    private function generate_password($length = 10) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[rand(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
}
?>
