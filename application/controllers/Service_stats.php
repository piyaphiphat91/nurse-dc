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
        $this->load->model('Monthly_stats_model');
        $this->load->model('Monthly_stats_30q_model');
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
        $user_department = $this->session->userdata('depart_id');
        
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
        $user_department = $this->session->userdata('depart_id');
        
        // ดึงข้อมูลหน่วยงาน
        $departments_dropdown = $this->Department_model->get_dropdown();
        
        if ($user_role === 'admin') {
            // Admin เลือกได้ทุกหน่วยงาน
            $data['departments'] = $departments_dropdown;
            $data['default_department'] = '';
        } else {
            // ผู้ใช้ทั่วไปใช้หน่วยงานของตนเอง
            if (!empty($user_department) && isset($departments_dropdown[$user_department])) {
                // สร้าง dropdown ที่มีเฉพาะหน่วยงานของ user
                $user_departments = array();
                $user_departments[''] = 'เลือกหน่วยงาน'; // เก็บ default option
                $user_departments[$user_department] = $departments_dropdown[$user_department];
                $data['departments'] = $user_departments;
                $data['default_department'] = $user_department;
            } else {
                // ถ้าไม่มีหน่วยงานหรือไม่พบในระบบ ให้แสดงทุกหน่วยงาน
                $data['departments'] = $departments_dropdown;
                $data['default_department'] = $user_department;
                
                // เพิ่ม warning message
                $data['warning_message'] = 'ไม่พบข้อมูลหน่วยงานของคุณในระบบ กรุณาติดต่อผู้ดูแลระบบ';
            }
        }
        
        $data['page_title'] = 'บันทึกข้อมูลรายวัน';
        $data['user_role'] = $user_role;
        $data['message'] = '';
        $data['message_type'] = '';
        
        // ตรวจสอบการส่งฟอร์ม
        if ($this->input->post()) {
            $this->_process_daily_form($data);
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
        $user_department = $this->session->userdata('depart_id');
        
        // ตั้งค่า validation rules
        $this->form_validation->set_rules('department_id', 'หน่วยงาน', 'required|numeric');
        $this->form_validation->set_rules('date_from', 'วันที่บันทึก', 'required|callback_validate_date');
        $this->form_validation->set_rules('target_beds', 'เป้าครองเตียง', 'numeric');
        
        // Validation rules สำหรับยอดรายวัน
        $this->form_validation->set_rules('current_total', 'ยอดปัจจุบัน', 'numeric');
        $this->form_validation->set_rules('opd_online', 'OPD-Online', 'numeric');
        $this->form_validation->set_rules('ipd_online', 'IPD-Online', 'numeric');
        $this->form_validation->set_rules('opd_onsite', 'OPD-Onsite', 'numeric');
        $this->form_validation->set_rules('ipd_onsite', 'IPD-Onsite', 'numeric');
        
        // จำแนกประเภทผู้ป่วย  // Validation rules สำหรับจำแนกประเภท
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
                'record_date' => $this->input->post('date_from'),
                'target_beds' => $this->input->post('target_beds'),
                
                // ยอดรายวัน
                'current_total' => $this->input->post('current_total'),
                'opd_online' => $this->input->post('opd_online'),
                'ipd_online' => $this->input->post('ipd_online'),
                'opd_onsite' => $this->input->post('opd_onsite'),
                'ipd_onsite' => $this->input->post('ipd_onsite'),
                
                // จำแนกประเภทผู้ป่วย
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
        $record_date = $this->input->post('date_from');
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
        $user_department = $this->session->userdata('depart_id');
        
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
        $user_department = $this->session->userdata('depart_id');
        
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

    // ===================================================================
    // Monthly Service Stats Methods
    // ===================================================================

    /**
     * หน้าฟอร์มบันทึกข้อมูลรายเดือน
     */
    public function monthly() {
        $data = array();
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('depart_id');
        
        // ตั้งค่าข้อมูลพื้นฐาน
        $data['page_title'] = 'บันทึกข้อมูลรายเดือน';
        $data['user_id'] = $user_id;
        $data['user_role'] = $user_role;
        $data['user_department'] = $user_department;
        
        // ดึงรายการหน่วยงาน
        if ($user_role === 'admin') {
            $data['departments'] = $this->Department_model->get_all();
        } else {
            $data['departments'] = $this->Department_model->get_departments_by_ids(array($user_department));
        }
        
        // ตั้งค่าเดือนและปีเริ่มต้น
        $data['current_month'] = date('n');
        $data['current_year'] = date('Y');
        $data['months'] = array(
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        );
        
        // ประมวลผลฟอร์มเมื่อมีการส่งข้อมูล
        if ($this->input->post()) {
            $this->_process_monthly_form($data);
        }
        
        $this->load->view('service_stats/monthly', $data);
    }

    /**
     * ประมวลผลฟอร์มรายเดือน
     */
    private function _process_monthly_form(&$data) {
        // ตรวจสอบ AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }
        
        // ตั้งค่า JSON header
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            // รับข้อมูลจากฟอร์ม
            $department_id = $this->input->post('department_id');
            $record_month = $this->input->post('record_month');
            $record_year = $this->input->post('record_year');
            $form_data = $this->input->post('form_data');
            $status = $this->input->post('status', true) ?: 'draft';
            
            // ตรวจสอบข้อมูลพื้นฐาน
            if (!$department_id || !$record_month || !$record_year) {
                echo json_encode([
                    'success' => false,
                    'message' => 'กรุณากรอกข้อมูลหน่วยงาน เดือน และปีให้ครบถ้วน'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // ตรวจสอบสิทธิ์การบันทึก
            $user_role = $this->session->userdata('role');
            $user_department = $this->session->userdata('depart_id');
            
            if ($user_role !== 'admin' && $department_id != $user_department) {
                echo json_encode([
                    'success' => false,
                    'message' => 'คุณไม่มีสิทธิ์บันทึกข้อมูลสำหรับหน่วยงานนี้'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // เตรียมข้อมูลสำหรับบันทึก
            $save_data = [
                'department_id' => $department_id,
                'record_month' => $record_month,
                'record_year' => $record_year,
                'form_data' => $form_data ? json_decode($form_data, true) : [],
                'status' => $status
            ];
            
            // บันทึกข้อมูล
            $result = $this->Monthly_stats_model->save_monthly_data($save_data);
            
            if ($result['success']) {
                echo json_encode([
                    'success' => true,
                    'message' => $result['message'],
                    'id' => $result['id']
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => $result['message']
                ], JSON_UNESCAPED_UNICODE);
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในระบบ: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        
        exit;
    }

    /**
     * ดึงโครงสร้างฟอร์มตามหน่วยงาน (AJAX)
     */
    public function get_form_structure() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }
        
        header('Content-Type: application/json; charset=utf-8');
        
        $department_id = $this->input->post('department_id');
        
        if (!$department_id) {
            echo json_encode([
                'success' => false,
                'message' => 'กรุณาระบุหน่วยงาน'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            $structure = $this->Monthly_stats_model->get_form_structure($department_id);
            
            echo json_encode([
                'success' => true,
                'data' => $structure
            ], JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูล: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        
        exit;
    }

    /**
     * หน้าประวัติการบันทึกรายเดือน
     */
    public function monthly_history() {
        $data = array();
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('depart_id');
        
        $data['page_title'] = 'ประวัติการบันทึกข้อมูลรายเดือน';
        $data['user_role'] = $user_role;
        
        // ดึงรายการหน่วยงาน
        if ($user_role === 'admin') {
            $data['departments'] = $this->Department_model->get_all();
        } else {
            $data['departments'] = $this->Department_model->get_departments_by_ids(array($user_department));
        }
        
        // ตั้งค่า filters
        $filters = [];
        if ($user_role !== 'admin') {
            $filters['department_id'] = $user_department;
        } else {
            $department_filter = $this->input->get('department_id');
            if ($department_filter) {
                $filters['department_id'] = $department_filter;
            }
        }
        
        $year_filter = $this->input->get('year');
        if ($year_filter) {
            $filters['record_year'] = $year_filter;
        }
        
        $month_filter = $this->input->get('month');
        if ($month_filter) {
            $filters['record_month'] = $month_filter;
        }
        
        $status_filter = $this->input->get('status');
        if ($status_filter) {
            $filters['status'] = $status_filter;
        }
        
        // ดึงข้อมูลประวัติ
        $data['records'] = $this->Monthly_stats_model->get_monthly_list($filters);
        $data['filters'] = $filters;
        
        // ตั้งค่าตัวเลือกสำหรับ filter
        $data['months'] = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        ];
        
        $data['years'] = range(date('Y'), date('Y') - 5);
        $data['statuses'] = [
            'draft' => 'ร่าง',
            'submitted' => 'ส่งแล้ว',
            'approved' => 'อนุมัติแล้ว',
            'rejected' => 'ไม่อนุมัติ'
        ];
        
        $this->load->view('service_stats/monthly_history', $data);
    }

    /**
     * หน้าดูรายละเอียดข้อมูลรายเดือน
     */
    public function monthly_view($id) {
        $data = array();
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('depart_id');
        
        // ดึงข้อมูลรายเดือน
        $record = $this->Monthly_stats_model->get_monthly_data($id);
        
        if (!$record) {
            show_404();
            return;
        }
        
        // ตรวจสอบสิทธิ์การดู
        if ($user_role !== 'admin' && $record['department_id'] != $user_department) {
            show_error('คุณไม่มีสิทธิ์ดูข้อมูลนี้', 403);
            return;
        }
        
        $data['record'] = $record;
        $data['page_title'] = 'รายละเอียดข้อมูลรายเดือน';
        
        // ดึงโครงสร้างฟอร์มเพื่อแสดงผล
        $data['form_structure'] = $this->Monthly_stats_model->get_form_structure($record['department_id']);
        
        $this->load->view('service_stats/monthly_view', $data);
    }

    /**
     * ลบข้อมูลรายเดือน (AJAX)
     */
    public function delete_monthly() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }
        
        header('Content-Type: application/json; charset=utf-8');
        
        $id = $this->input->post('id');
        
        if (!$id) {
            echo json_encode([
                'success' => false,
                'message' => 'ไม่พบรหัสข้อมูลที่ต้องการลบ'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        try {
            // ตรวจสอบสิทธิ์
            $record = $this->Monthly_stats_model->get_monthly_data($id);
            if (!$record) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ไม่พบข้อมูลที่ต้องการลบ'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $user_role = $this->session->userdata('role');
            $user_department = $this->session->userdata('depart_id');
            
            if ($user_role !== 'admin' && $record['department_id'] != $user_department) {
                echo json_encode([
                    'success' => false,
                    'message' => 'คุณไม่มีสิทธิ์ลบข้อมูลนี้'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // ลบข้อมูล
            $result = $this->Monthly_stats_model->delete_monthly_data($id);
            
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล: ' . $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
        
        exit;
    }

    /**
     * หน้าฟอร์มบันทึกข้อมูลรายเดือน 30 ข้อ
     */
    public function monthly_30q() {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('depart_id');
        
        // ตรวจสอบการส่งข้อมูล
        if ($this->input->method() === 'post') {
            $this->_process_monthly_30q_form();
            return;
        }
        
        $data = array();
        $data['page_title'] = 'บันทึกข้อมูลรายเดือน (30 ข้อ)';
        
        // ดึงข้อมูลหน่วยงาน
        if ($user_role === 'admin') {
            $data['departments'] = $this->Department_model->get_all();
        } else {
            $data['departments'] = $this->Department_model->get_departments_by_ids(array($user_department));
        }
        
        // ดึงข้อมูลเดือนและปี
        $data['months'] = array(
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        );
        
        $current_year = date('Y');
        $data['years'] = array();
        for ($i = $current_year - 2; $i <= $current_year + 1; $i++) {
            $data['years'][$i] = $i + 543; // แปลงเป็น พ.ศ.
        }
        
        // โหลดโครงสร้างคำถาม 30 ข้อ
        $data['form_structure'] = $this->_load_30q_form_structure();
        
        // ตั้งค่าเริ่มต้น
        $data['selected_department'] = $user_role === 'admin' ? '' : $user_department;
        $data['selected_month'] = date('n');
        $data['selected_year'] = $current_year;
        
        // ดึงข้อมูลเดิมถ้ามี
        if (!empty($data['selected_department']) && !empty($data['selected_month']) && !empty($data['selected_year'])) {
            $existing_data = $this->Monthly_stats_30q_model->get_by_department_month_year(
                $data['selected_department'], 
                $data['selected_month'], 
                $data['selected_year']
            );
            $data['existing_data'] = $existing_data ? $existing_data : array();
        } else {
            $data['existing_data'] = array();
        }
        
        $this->load->view('layouts/top_nav_layout', $data);
        $this->load->view('service_stats/monthly_30q', $data);
    }

    /**
     * ประมวลผลฟอร์มบันทึกข้อมูลรายเดือน 30 ข้อ
     */
    private function _process_monthly_30q_form() {
        try {
            $user_id = $this->session->userdata('user_id');
            $user_role = $this->session->userdata('role');
            
            // รับข้อมูลจากฟอร์ม
            $department_id = $this->input->post('department_id');
            $month = $this->input->post('month');
            $year = $this->input->post('year');
            $action = $this->input->post('action'); // 'save_draft' หรือ 'submit'
            
            // ตรวจสอบข้อมูลพื้นฐาน
            if (empty($department_id) || empty($month) || empty($year)) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'กรุณาเลือกหน่วยงาน เดือน และปี'
                ), JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // ตรวจสอบสิทธิ์
            if ($user_role !== 'admin' && $department_id != $this->session->userdata('depart_id')) {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'คุณไม่มีสิทธิ์บันทึกข้อมูลของหน่วยงานนี้'
                ), JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            // เตรียมข้อมูลสำหรับบันทึก
            $save_data = array(
                'department_id' => $department_id,
                'month' => $month,
                'year' => $year,
                'created_by' => $user_id,
                'status' => ($action === 'submit') ? 'submitted' : 'draft'
            );
            
            // รับข้อมูลคำถาม 30 ข้อ
            $form_structure = $this->_load_30q_form_structure();
            foreach ($form_structure['questions'] as $question) {
                $field_name = $question['field_name'];
                $value = $this->input->post($field_name);
                
                if ($value !== null && $value !== '') {
                    if ($question['data_type'] === 'INT') {
                        $save_data[$field_name] = (int)$value;
                    } elseif ($question['data_type'] === 'DECIMAL') {
                        $save_data[$field_name] = (float)$value;
                    } else {
                        $save_data[$field_name] = $value;
                    }
                }
            }
            
            // บันทึกข้อมูล
            $result = $this->Monthly_stats_30q_model->save_monthly_data($save_data);
            
            if ($result) {
                $status_text = ($action === 'submit') ? 'ส่งข้อมูล' : 'บันทึกร่าง';
                echo json_encode(array(
                    'success' => true,
                    'message' => $status_text . 'เรียบร้อยแล้ว',
                    'record_id' => $result
                ), JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'
                ), JSON_UNESCAPED_UNICODE);
            }
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
            ), JSON_UNESCAPED_UNICODE);
        }
        
        exit;
    }

    /**
     * หน้าประวัติการบันทึกข้อมูลรายเดือน 30 ข้อ
     */
    public function monthly_30q_history() {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        $user_department = $this->session->userdata('depart_id');
        
        $data = array();
        $data['page_title'] = 'ประวัติการบันทึกข้อมูลรายเดือน (30 ข้อ)';
        
        // ดึงข้อมูลหน่วยงาน
        if ($user_role === 'admin') {
            $data['departments'] = $this->Department_model->get_all();
        } else {
            $data['departments'] = $this->Department_model->get_departments_by_ids(array($user_department));
        }
        
        // ดึงข้อมูลเดือนและปี
        $data['months'] = array(
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        );
        
        $current_year = date('Y');
        $data['years'] = array();
        for ($i = $current_year - 5; $i <= $current_year + 1; $i++) {
            $data['years'][$i] = $i + 543; // แปลงเป็น พ.ศ.
        }
        
        // กรองข้อมูล
        $filters = array();
        if ($user_role !== 'admin') {
            $filters['department_id'] = $user_department;
        }
        
        // ดึงข้อมูลประวัติ
        $data['records'] = $this->Monthly_stats_30q_model->get_all($filters);
        
        // ดึงสถิติสรุป
        $data['summary'] = $this->Monthly_stats_30q_model->get_summary_stats($filters);
        
        $this->load->view('layouts/top_nav_layout', $data);
        $this->load->view('service_stats/monthly_30q_history', $data);
    }

    /**
     * หน้าดูรายละเอียดข้อมูลรายเดือน 30 ข้อ
     */
    public function monthly_30q_view($id) {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // ตรวจสอบสิทธิ์การเข้าถึง
        $record = $this->Monthly_stats_30q_model->check_access_permission($id, $user_id, $user_role);
        
        if (!$record) {
            show_404();
            return;
        }
        
        $data = array();
        $data['page_title'] = 'รายละเอียดข้อมูลรายเดือน (30 ข้อ)';
        $data['record'] = $record;
        
        // โหลดโครงสร้างคำถาม 30 ข้อ
        $data['form_structure'] = $this->_load_30q_form_structure();
        
        // ดึงข้อมูลเดือน
        $months = array(
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        );
        $data['month_name'] = $months[$record['month']];
        $data['year_thai'] = $record['year'] + 543;
        
        $this->load->view('layouts/top_nav_layout', $data);
        $this->load->view('service_stats/monthly_30q_view', $data);
    }

    /**
     * โหลดโครงสร้างฟอร์ม 30 ข้อ
     */
    private function _load_30q_form_structure() {
        $structure_file = FCPATH . '../monthly_form_30_questions_structure.json';
        
        if (file_exists($structure_file)) {
            $json_content = file_get_contents($structure_file);
            return json_decode($json_content, true);
        }
        
        // ถ้าไม่มีไฟล์ ให้ return โครงสร้างพื้นฐาน
        return array(
            'header_fields' => array(),
            'questions' => array(),
            'labels' => array()
        );
    }

    /**
     * API สำหรับดึงข้อมูลฟอร์ม 30 ข้อ
     */
    public function get_monthly_30q_data() {
        $department_id = $this->input->get('department_id');
        $month = $this->input->get('month');
        $year = $this->input->get('year');
        
        if (empty($department_id) || empty($month) || empty($year)) {
            echo json_encode(array(
                'success' => false,
                'message' => 'ข้อมูลไม่ครบถ้วน'
            ), JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        $data = $this->Monthly_stats_30q_model->get_by_department_month_year($department_id, $month, $year);
        
        echo json_encode(array(
            'success' => true,
            'data' => $data ? $data : array()
        ), JSON_UNESCAPED_UNICODE);
        
        exit;
    }
}

