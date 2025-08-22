<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Service Stats Controller
 * 
 * Controller สำหรับจัดการข้อมูลสถิติการให้บริการรายวัน
 * 
 * @package    CodeIgniter
 * @subpackage Controllers
 * @category   Service Statistics
 * @author     Manus AI Assistant
 * @version    1.0
 */
class Service_stats extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // โหลด libraries และ models ที่จำเป็น
        $this->load->model('Service_stats_model');
        $this->load->model('Department_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        $this->load->library('form_validation');
        
        // ตรวจสอบการเข้าสู่ระบบ
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    /**
     * หน้าแรกของ Service Stats
     */
    public function index() {
        $data = array();
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('department_id');
        
        // ดึงข้อมูลสถิติล่าสุด
        if ($user_role === 'admin') {
            // Admin ดูได้ทุกหน่วยงาน
            $data['recent_records'] = $this->Service_stats_model->get_latest_records(null, 10);
        } else {
            // ผู้ใช้ทั่วไปดูได้เฉพาะหน่วยงานของตนเอง
            $data['recent_records'] = $this->Service_stats_model->get_latest_records($user_department, 10);
        }
        
        $data['page_title'] = 'สถิติการให้บริการรายวัน';
        $data['user_role'] = $user_role;
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        $this->load->view('service_stats/index', $data);
    }

    /**
     * หน้าฟอร์มบันทึกข้อมูลรายวัน
     */
    public function daily() {
        $data = array();
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('department_id');
        
        // ดึงข้อมูลหน่วยงาน
        if ($user_role === 'admin') {
            // Admin เลือกได้ทุกหน่วยงาน
            $departments_dropdown = $this->Department_model->get_dropdown();
            $data['departments'] = $departments_dropdown;
            $data['default_department'] = '';
        } else {
            // ผู้ใช้ทั่วไปใช้หน่วยงานของตนเอง
            $departments_dropdown = $this->Department_model->get_dropdown();
            if (isset($departments_dropdown[$user_department])) {
                $data['departments'] = array($user_department => $departments_dropdown[$user_department]);
            } else {
                $data['departments'] = array();
            }
            $data['default_department'] = $user_department;
        }
        
        $data['page_title'] = 'บันทึกข้อมูลรายวัน';
        $data['user_role'] = $user_role;
        $data['message'] = '';
        $data['message_type'] = '';
        
        // ตรวจสอบการส่งฟอร์ม
        if ($this->input->post()) {
            $this->_process_daily_form($data);
            // หยุดการทำงานหลังจากประมวลผล AJAX request
            if ($this->input->is_ajax_request()) {
                return;
            }
        }
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        $this->load->view('service_stats/daily', $data);
    }

    /**
     * ประมวลผลฟอร์มบันทึกข้อมูลรายวัน
     * 
     * @param array &$data ข้อมูลที่จะส่งไปยัง view
     */
    private function _process_daily_form(&$data) {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('department_id');
        
        // ตั้งค่า validation rules
        $this->form_validation->set_rules('department_id', 'หน่วยงาน', 'required|numeric');
        $this->form_validation->set_rules('record_date', 'วันที่บันทึก', 'required|callback_validate_date');
        $this->form_validation->set_rules('target_beds', 'เป้าครองเตียง', 'numeric');
        
        // Validation rules สำหรับยอดรายวัน
        $this->form_validation->set_rules('current_total', 'ยอดปัจจุบัน', 'numeric');
        $this->form_validation->set_rules('opd_online', 'OPD-Online', 'numeric');
        $this->form_validation->set_rules('ipd_online', 'IPD-Online', 'numeric');
        $this->form_validation->set_rules('opd_onsite', 'OPD-Onsite', 'numeric');
        $this->form_validation->set_rules('ipd_onsite', 'IPD-Onsite', 'numeric');
        
        // Validation rules สำหรับสิทธิ์การรักษา
        $this->form_validation->set_rules('uc_rights', 'UC (บัตรทอง)', 'numeric');
        $this->form_validation->set_rules('social_security', 'ประกันสังคม', 'numeric');
        $this->form_validation->set_rules('government_welfare', 'สวัสดิการรักษาพยาบาล', 'numeric');
        $this->form_validation->set_rules('self_pay', 'จ่ายเอง', 'numeric');
        $this->form_validation->set_rules('other_rights', 'อื่นๆ', 'numeric');
        
        // Validation rules สำหรับจำแนกประเภท
        $types = array('4a', '3a', '3b', '2a', '2b', '2c', '1a', '1b', '1c', '1d');
        foreach ($types as $type) {
            $this->form_validation->set_rules("type_{$type}", "ประเภท {$type}", 'numeric');
        }
        
        $this->form_validation->set_rules('admit_first', 'Admit ครั้งแรก', 'numeric');
        $this->form_validation->set_rules('admit_second', 'Admit ครั้งรอง', 'numeric');
        $this->form_validation->set_rules('discharge_missing', 'Discharge ขาด', 'numeric');
        $this->form_validation->set_rules('discharge_system', 'Discharge ตามระบบ', 'numeric');
        $this->form_validation->set_rules('discharge_prevention', 'Discharge ป้องกันสิทธิ์', 'numeric');
        
        // Validation rules สำหรับส่งสหวิชาชีพ
        $therapies = array('physiotherapy', 'occupational_therapy', 'speech_therapy', 'psychology', 
                          'social_work', 'special_education', 'art_therapy', 'dentistry');
        foreach ($therapies as $therapy) {
            $this->form_validation->set_rules($therapy, ucfirst(str_replace('_', ' ', $therapy)), 'numeric');
        }
        
        $this->form_validation->set_rules('other_services', 'อื่น ๆ', 'max_length[100]');
        
        // Validation rules สำหรับจำนวนบุคลากร
        $this->form_validation->set_rules('rn_count', 'RN', 'numeric');
        $this->form_validation->set_rules('pn_count', 'PN', 'numeric');
        $this->form_validation->set_rules('visitors_count', 'จำนวนผู้ศึกษาดูงาน', 'numeric');
        $this->form_validation->set_rules('students_count', 'จำนวนนักศึกษาฝึกปฏิบัติงาน', 'numeric');
        
        if ($this->form_validation->run() == TRUE) {
            $department_id = $this->input->post('department_id');
            
            // ตรวจสอบสิทธิ์การเข้าถึง
            if (!$this->Service_stats_model->check_access_permission($user_id, $department_id)) {
                $data['message'] = 'คุณไม่มีสิทธิ์บันทึกข้อมูลของหน่วยงานนี้';
                $data['message_type'] = 'error';
                return;
            }
            
            // เตรียมข้อมูลสำหรับบันทึก
            $form_data = array(
                'department_id' => $department_id,
                'record_date' => $this->input->post('record_date'),
                'target_beds' => $this->input->post('target_beds'),
                
                // ยอดรายวัน
                'current_total' => $this->input->post('current_total'),
                'opd_online' => $this->input->post('opd_online'),
                'ipd_online' => $this->input->post('ipd_online'),
                'opd_onsite' => $this->input->post('opd_onsite'),
                'ipd_onsite' => $this->input->post('ipd_onsite'),
                
                // สิทธิ์การรักษา
                'uc_rights' => $this->input->post('uc_rights'),
                'social_security' => $this->input->post('social_security'),
                'government_welfare' => $this->input->post('government_welfare'),
                'self_pay' => $this->input->post('self_pay'),
                'other_rights' => $this->input->post('other_rights'),
                
                // จำแนกประเภท
                'type_4a' => $this->input->post('type_4a'),
                'type_3a' => $this->input->post('type_3a'),
                'type_3b' => $this->input->post('type_3b'),
                'type_2a' => $this->input->post('type_2a'),
                'type_2b' => $this->input->post('type_2b'),
                'type_2c' => $this->input->post('type_2c'),
                'type_1a' => $this->input->post('type_1a'),
                'type_1b' => $this->input->post('type_1b'),
                'type_1c' => $this->input->post('type_1c'),
                'type_1d' => $this->input->post('type_1d'),
                'admit_first' => $this->input->post('admit_first'),
                'admit_second' => $this->input->post('admit_second'),
                'discharge_missing' => $this->input->post('discharge_missing'),
                'discharge_system' => $this->input->post('discharge_system'),
                'discharge_prevention' => $this->input->post('discharge_prevention'),
                
                // ส่งสหวิชาชีพ
                'physiotherapy' => $this->input->post('physiotherapy'),
                'occupational_therapy' => $this->input->post('occupational_therapy'),
                'speech_therapy' => $this->input->post('speech_therapy'),
                'psychology' => $this->input->post('psychology'),
                'social_work' => $this->input->post('social_work'),
                'special_education' => $this->input->post('special_education'),
                'art_therapy' => $this->input->post('art_therapy'),
                'dentistry' => $this->input->post('dentistry'),
                'other_services' => $this->input->post('other_services'),
                
                // จำนวนบุคลากร
                'rn_count' => $this->input->post('rn_count'),
                'pn_count' => $this->input->post('pn_count'),
                'visitors_count' => $this->input->post('visitors_count'),
                'students_count' => $this->input->post('students_count'),
                
                'created_by' => $user_id
            );
            
            // บันทึกข้อมูล
            $result = $this->Service_stats_model->create_daily_record($form_data);
            
            if ($result['success']) {
                $data['message'] = $result['message'];
                $data['message_type'] = 'success';
                
                // เคลียร์ฟอร์มหลังจากบันทึกสำเร็จ
                $_POST = array();
                
                // Redirect เพื่อป้องกันการส่งซ้ำ
                if ($this->input->is_ajax_request()) {
                    // AJAX response
                    $response = array(
                        'success' => true,
                        'message' => $result['message']
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                } else {
                    // Normal form submission
                    $this->session->set_flashdata('success_message', $result['message']);
                    redirect('service_stats/daily');
                }
                
            } else {
                if ($this->input->is_ajax_request()) {
                    // AJAX response
                    $response = array(
                        'success' => false,
                        'message' => $result['message']
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                } else {
                    $data['message'] = $result['message'];
                    $data['message_type'] = 'error';
                }
            }
        } else {
            if ($this->input->is_ajax_request()) {
                // AJAX response
                $response = array(
                    'success' => false,
                    'message' => validation_errors()
                );
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                $data['message'] = validation_errors();
                $data['message_type'] = 'error';
            }
        }
    }

    /**
     * ตรวจสอบการบันทึกซ้ำ (AJAX endpoint)
     */
    public function check_duplicate() {
        // ตรวจสอบว่าเป็น AJAX request
        if (!$this->input->is_ajax_request()) {
            $response = array('exists' => false, 'message' => 'Invalid request');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
        
        $department_id = $this->input->post('department_id');
        $record_date = $this->input->post('record_date');
        $user_id = $this->session->userdata('user_id');
        
        $response = array();
        
        // ตรวจสอบข้อมูลที่ส่งมา
        if (empty($department_id) || empty($record_date)) {
            $response['exists'] = false;
            $response['message'] = 'ข้อมูลไม่ครบถ้วน';
        } else {
            // ตรวจสอบสิทธิ์การเข้าถึง
            if (!$this->Service_stats_model->check_access_permission($user_id, $department_id)) {
                $response['exists'] = true;
                $response['message'] = 'คุณไม่มีสิทธิ์เข้าถึงข้อมูลของหน่วยงานนี้';
            } else {
                // ตรวจสอบการบันทึกซ้ำ
                $exists = $this->Service_stats_model->check_existing_record($department_id, $record_date);
                
                if ($exists) {
                    $response['exists'] = true;
                    $response['message'] = 'ข้อมูลของหน่วยงานนี้ในวันที่ดังกล่าวมีอยู่แล้ว';
                } else {
                    $response['exists'] = false;
                    $response['message'] = 'สามารถบันทึกข้อมูลได้';
                }
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    /**
     * ดูประวัติการบันทึกข้อมูล
     */
    public function history() {
        $data = array();
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('department_id');
        
        // ตั้งค่า pagination
        $this->load->library('pagination');
        $config['base_url'] = site_url('service_stats/history');
        $config['per_page'] = 20;
        $config['uri_segment'] = 3;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // ดึงตัวกรองจาก GET parameters
        $filters = array(
            'date_from' => $this->input->get('date_from'),
            'date_to' => $this->input->get('date_to'),
            'department_id' => $this->input->get('department_id')
        );
        
        // กำหนดหน่วยงานตามสิทธิ์
        $department_filter = null;
        if ($user_role === 'admin') {
            // Admin ดูได้ทุกหน่วยงาน
            $department_filter = null;
            
            // ดึงรายการหน่วยงานสำหรับ dropdown
            $data['departments'] = $this->Department_model->get_all();
        } else {
            // User ทั่วไปดูได้เฉพาะหน่วยงานตนเอง
            $department_filter = $user_department;
            $data['departments'] = array();
        }
        
        // นับจำนวนข้อมูลทั้งหมด
        $config['total_rows'] = $this->Service_stats_model->count_all_records($department_filter, $filters);
        
        // ดึงข้อมูลสำหรับหน้าปัจจุบัน
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        $data['records'] = $this->Service_stats_model->get_all_records(
            $department_filter, 
            $config['per_page'], 
            $page,
            $filters
        );
        
        // ดึงข้อมูลสรุป
        $data['summary'] = $this->Service_stats_model->get_summary_stats($department_filter, $filters);
        
        // ดึงข้อมูลสำหรับกราฟ
        $data['chart_data'] = $this->Service_stats_model->get_chart_data($filters);
        
        // ตั้งค่า pagination
        $this->pagination->initialize($config);
        $data['pagination'] = array(
            'links' => $this->pagination->create_links(),
            'total' => $config['total_rows'],
            'start' => $page + 1,
            'end' => min($page + $config['per_page'], $config['total_rows'])
        );
        
        $data['page_title'] = 'ประวัติการบันทึกข้อมูล';
        $data['user_role'] = $user_role;
        $data['filters'] = $filters;
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        $this->load->view('service_stats/history', $data);
    }

    /**
     * ดูรายละเอียดข้อมูลสถิติ
     * 
     * @param int $id ID ของข้อมูล
     */
    public function view($id) {
        $user_id = $this->session->userdata('user_id');
        
        // ดึงข้อมูล
        $record = $this->Service_stats_model->get_daily_record_by_id($id);
        
        if (!$record) {
            show_404();
            return;
        }
        
        // ตรวจสอบสิทธิ์การเข้าถึง
        if (!$this->Service_stats_model->check_access_permission($user_id, $record['department_id'])) {
            show_error('คุณไม่มีสิทธิ์เข้าถึงข้อมูลนี้', 403);
            return;
        }
        
        $data = array();
        $data['record'] = $record;
        $data['page_title'] = 'รายละเอียดข้อมูลสถิติรายวัน';
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        $this->load->view('service_stats/view', $data);
    }

    /**
     * แก้ไขข้อมูลสถิติ
     * 
     * @param int $id ID ของข้อมูล
     */
    public function edit($id) {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // ดึงข้อมูล
        $record = $this->Service_stats_model->get_daily_record_by_id($id);
        
        if (!$record) {
            show_404();
            return;
        }
        
        // ตรวจสอบสิทธิ์การเข้าถึง
        if (!$this->Service_stats_model->check_access_permission($user_id, $record['department_id'])) {
            show_error('คุณไม่มีสิทธิ์แก้ไขข้อมูลนี้', 403);
            return;
        }
        
        $data = array();
        $data['record'] = $record;
        $data['page_title'] = 'แก้ไขข้อมูลสถิติรายวัน';
        $data['message'] = '';
        $data['message_type'] = '';
        
        // ตรวจสอบการส่งฟอร์ม
        if ($this->input->post()) {
            $this->_process_edit_form($id, $data);
        }
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        $this->load->view('service_stats/edit', $data);
    }

    /**
     * ประมวลผลฟอร์มแก้ไขข้อมูล
     * 
     * @param int $id ID ของข้อมูล
     * @param array &$data ข้อมูลที่จะส่งไปยัง view
     */
    private function _process_edit_form($id, &$data) {
        // ตั้งค่า validation rules (เหมือนกับการสร้างใหม่)
        $this->form_validation->set_rules('target_beds', 'เป้าครองเตียง', 'numeric');
        // ... (validation rules อื่นๆ)
        
        if ($this->form_validation->run() == TRUE) {
            // เตรียมข้อมูลสำหรับอัปเดต
            $form_data = array(
                'target_beds' => $this->input->post('target_beds'),
                // ... (ข้อมูลอื่นๆ)
            );
            
            // อัปเดตข้อมูล
            $result = $this->Service_stats_model->update_daily_record($id, $form_data);
            
            if ($result['success']) {
                $data['message'] = $result['message'];
                $data['message_type'] = 'success';
                
                // อัปเดตข้อมูลใน $data['record']
                $data['record'] = $this->Service_stats_model->get_daily_record_by_id($id);
            } else {
                $data['message'] = $result['message'];
                $data['message_type'] = 'error';
            }
        }
        
        // สร้าง CSRF token
        $data['csrf_token'] = $this->generate_csrf_token();
        
        // โหลด view
        $this->load->view('service_stats/edit', $data);
    }
    
    /**
     * ลบข้อมูลสถิติรายวัน
     * 
     * @param int $id ID ของข้อมูล
     */
    public function delete($id) {
        // ตรวจสอบ CSRF token
        if (!$this->input->post('csrf_token') || $this->input->post('csrf_token') !== $this->session->userdata('csrf_token')) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invalid CSRF token'
                ));
                exit;
            } else {
                show_404();
                return;
            }
        }
        
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // ดึงข้อมูล
        $record = $this->Service_stats_model->get_daily_record_by_id($id);
        
        if (!$record) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'success' => false,
                    'message' => 'ไม่พบข้อมูลที่ต้องการลบ'
                ));
                exit;
            } else {
                $this->session->set_flashdata('error_message', 'ไม่พบข้อมูลที่ต้องการลบ');
                redirect('service_stats/history');
                return;
            }
        }
        
        // ตรวจสอบสิทธิ์การเข้าถึง
        if (!$this->Service_stats_model->check_access_permission($user_id, $record['department_id'])) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'success' => false,
                    'message' => 'คุณไม่มีสิทธิ์ลบข้อมูลนี้'
                ));
                exit;
            } else {
                $this->session->set_flashdata('error_message', 'คุณไม่มีสิทธิ์ลบข้อมูลนี้');
                redirect('service_stats/history');
                return;
            }
        }
        
        // ลบข้อมูล
        $result = $this->Service_stats_model->delete_daily_record($id);
        
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        } else {
            if ($result['success']) {
                $this->session->set_flashdata('success_message', $result['message']);
            } else {
                $this->session->set_flashdata('error_message', $result['message']);
            }
            redirect('service_stats/history');
        }
    }

    /**
     * สร้าง CSRF token ใหม่
     * 
     * @return string CSRF token
     */
    private function generate_csrf_token() {
        // สร้าง CSRF token (รองรับ PHP 5.6)
        if (function_exists('random_bytes')) {
            $csrf_token = bin2hex(random_bytes(32));
        } else {
            // Fallback สำหรับ PHP 5.6
            $csrf_token = bin2hex(openssl_random_pseudo_bytes(32));
        }
        $this->session->set_userdata('csrf_token', $csrf_token);
        return $csrf_token;
    }

    /**
     * Callback function สำหรับตรวจสอบวันที่
     * 
     * @param string $date วันที่ที่ต้องการตรวจสอบ
     * @return bool true หากวันที่ถูกต้อง
     */
    public function validate_date($date) {
        if (!$this->Service_stats_model->validate_record_date($date)) {
            $this->form_validation->set_message('validate_date', 'วันที่ไม่ถูกต้องหรือเกินวันปัจจุบัน');
            return FALSE;
        }
        return TRUE;
    }

    /**
     * ส่งออกข้อมูลเป็น Excel
     */
    public function export() {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('department_id');
        
        // ดึงข้อมูลตามสิทธิ์
        if ($user_role === 'admin') {
            $department_id = $this->input->get('department_id');
            if (!$department_id) {
                $this->session->set_flashdata('error_message', 'กรุณาเลือกหน่วยงาน');
                redirect('service_stats/history');
                return;
            }
        } else {
            $department_id = $user_department;
        }
        
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        
        if ($start_date && $end_date) {
            $records = $this->Service_stats_model->get_records_by_date_range($department_id, $start_date, $end_date);
        } else {
            $records = $this->Service_stats_model->get_department_records($department_id, 1000, 0);
        }
        
        // สร้างไฟล์ Excel (ต้องใช้ library เพิ่มเติม)
        $this->load->library('Excel_export');
        $this->excel_export->export_service_stats($records);
    }
}

