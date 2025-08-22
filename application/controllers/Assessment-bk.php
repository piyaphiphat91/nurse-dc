<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Assessment Controller
 * จัดการระบบแบบประเมินต่างๆ
 */
class Assessment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Burnout_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
        
        // ตรวจสอบการ login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    /**
     * หน้าแรกของระบบแบบประเมิน
     */
    public function index() {
        $data['title'] = 'ระบบแบบประเมิน';
        $data['user'] = $this->session->userdata();
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/index', $data, TRUE)
        ]);
    }

    /**
     * แบบประเมินภาวะหมดไฟ (Burnout)
     */
    public function burnout() {
        $data['title'] = 'แบบประเมินภาวะหมดไฟ (Burnout) ในการทำงาน';
        $data['user'] = $this->session->userdata();
        
        // ดึงคำถามทั้งหมด
        $data['questions'] = $this->Burnout_model->get_all_questions();
        
        // ตัวเลือกคำตอบ
        $data['answer_options'] = [
            1 => 'ไม่เคยเกิดขึ้น',
            2 => 'ปีละ 2-3 ครั้ง',
            3 => 'เดือนละ 2-3 ครั้ง', 
            4 => 'สัปดาห์ละ 2-3 ครั้ง',
            5 => 'เป็นประจำทุกวัน'
        ];
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/burnout', $data, TRUE)
        ]);
    }

    /**
     * บันทึกผลการประเมิน Burnout
     */
    public function save_burnout() {
        // ตรวจสอบ CSRF
        if (!$this->input->post()) {
            show_404();
        }

        $user_id = $this->session->userdata('user_id');
        $answers = $this->input->post('answers');
        
        // ตรวจสอบว่าตอบครบทุกข้อ
        if (!$answers || count($answers) != 15) {
            $this->session->set_flashdata('error', 'กรุณาตอบคำถามให้ครบทุกข้อ');
            redirect('assessment/burnout');
        }

        // คำนวณคะแนนรวม
        $total_score = array_sum($answers);
        
        // หาผลการประเมิน
        $result = $this->Burnout_model->get_result_by_score($total_score);
        
        if (!$result) {
            $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการประเมินผล');
            redirect('assessment/burnout');
        }

        // บันทึกผลการประเมิน
        $assessment_data = [
            'user_id' => $user_id,
            'total_score' => $total_score,
            'result_level' => $result['result_level'],
            'result_text' => $result['result_text'],
            'answers' => json_encode($answers),
            'assessment_date' => date('Y-m-d H:i:s')
        ];

        $assessment_id = $this->Burnout_model->save_assessment($assessment_data);
        
        if ($assessment_id) {
            // ส่งผลการประเมินกลับเป็น JSON สำหรับ pop-up
            $response = [
                'success' => true,
                'assessment_id' => $assessment_id,
                'total_score' => $total_score,
                'result_level' => $result['result_level'],
                'result_text' => $result['result_text'],
                'color_code' => $result['color_code'],
                'assessment_date' => date('d/m/Y H:i')
            ];
            
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode($response);
            } else {
                $this->session->set_flashdata('assessment_result', $response);
                redirect('assessment/burnout');
            }
        } else {
            $error_response = [
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'
            ];
            
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode($error_response);
            } else {
                $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล');
                redirect('assessment/burnout');
            }
        }
    }

    /**
     * ประวัติการประเมิน Burnout
     */
    public function burnout_history() {
        $data['title'] = 'ประวัติการประเมินภาวะหมดไฟ';
        $data['user'] = $this->session->userdata();
        
        $user_id = $this->session->userdata('user_id');
        $data['assessments'] = $this->Burnout_model->get_user_assessments($user_id);
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/burnout_history', $data, TRUE)
        ]);
    }

    /**
     * ดูรายละเอียดการประเมิน
     */
    public function view_assessment($assessment_id) {
        $user_id = $this->session->userdata('user_id');
        $assessment = $this->Burnout_model->get_assessment_by_id($assessment_id, $user_id);
        
        if (!$assessment) {
            show_404();
        }

        $data['title'] = 'รายละเอียดการประเมินภาวะหมดไฟ';
        $data['user'] = $this->session->userdata();
        $data['assessment'] = $assessment;
        $data['questions'] = $this->Burnout_model->get_all_questions();
        
        // ตัวเลือกคำตอบ
        $data['answer_options'] = [
            1 => 'ไม่เคยเกิดขึ้น',
            2 => 'ปีละ 2-3 ครั้ง',
            3 => 'เดือนละ 2-3 ครั้ง', 
            4 => 'สัปดาห์ละ 2-3 ครั้ง',
            5 => 'เป็นประจำทุกวัน'
        ];
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/view_assessment', $data, TRUE)
        ]);
    }

    /**
     * สถิติการประเมิน (สำหรับ admin)
     */
    public function statistics() {
        // ตรวจสอบสิทธิ์ admin
        if ($this->session->userdata('role') !== 'admin') {
            show_404();
        }

        $data['title'] = 'สถิติการประเมินภาวะหมดไฟ';
        $data['user'] = $this->session->userdata();
        
        // ดึงสถิติต่างๆ
        $data['total_assessments'] = $this->Burnout_model->count_total_assessments();
        $data['statistics_by_level'] = $this->Burnout_model->get_statistics_by_level();
        $data['recent_assessments'] = $this->Burnout_model->get_recent_assessments(10);
        $data['monthly_stats'] = $this->Burnout_model->get_monthly_statistics();
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/statistics', $data, TRUE)
        ]);
    }
    
    /**
     * แสดงประวัติการประเมิน Burnout ของผู้ใช้
     */
    public function burnout_history()
    {
        // ตรวจสอบการ login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        
        $user_id = $this->session->userdata('user_id');
        
        // ดึงประวัติการประเมินของผู้ใช้
        $data['assessments'] = $this->Burnout_model->get_user_assessments($user_id);
        $data['title'] = 'ประวัติการประเมินภาวะหมดไฟ';
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/burnout_history', $data, true)
        ]);
    }
    
    /**
     * แสดงรายละเอียดการประเมิน
     */
    public function view_assessment($assessment_id = null)
    {
        // ตรวจสอบการ login
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        
        if (!$assessment_id) {
            show_404();
        }
        
        $user_id = $this->session->userdata('user_id');
        
        // ดึงข้อมูลการประเมิน (เฉพาะของผู้ใช้เท่านั้น)
        $data['assessment'] = $this->Burnout_model->get_assessment_detail($assessment_id, $user_id);
        
        if (!$data['assessment']) {
            show_404();
        }
        
        // ดึงคำถามทั้งหมด
        $data['questions'] = $this->Burnout_model->get_all_questions();
        
        // ตัวเลือกคำตอบ
        $data['answer_options'] = [
            1 => 'ไม่เคยเกิดขึ้น',
            2 => 'ปีละ 2-3 ครั้ง',
            3 => 'เดือนละ 2-3 ครั้ง', 
            4 => 'สัปดาห์ละ 2-3 ครั้ง',
            5 => 'เป็นประจำทุกวัน'
        ];
        
        $data['title'] = 'รายละเอียดการประเมินภาวะหมดไฟ';
        
        $this->load->view('layouts/top_nav_layout', [
            'title' => $data['title'],
            'content' => $this->load->view('assessment/view_assessment', $data, true)
        ]);
    }
}

