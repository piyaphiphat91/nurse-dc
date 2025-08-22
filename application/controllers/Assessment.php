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
        $this->load->model('Depression_model');
        $this->load->model('Stress_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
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
        
        // ดึงข้อมูลการประเมินสำหรับแสดงในตาราง
        $user_id = $this->session->userdata('user_id');
        
        // ดึงประวัติการประเมิน Burnout
        $burnout_assessments = $this->Burnout_model->get_user_assessments($user_id, 3);
        
        // ดึงประวัติการประเมิน Depression (ตรวจสอบว่าตารางมีอยู่หรือไม่)
        $depression_assessments = array();
        if ($this->db->table_exists('depression_assessments')) {
            $this->load->model('Depression_model');
            $depression_assessments = $this->Depression_model->get_user_assessments($user_id, 3);
        }
        
        // ดึงข้อมูล Stress Assessment
        $stress_assessments = array();
        if ($this->db->table_exists('stress_assessments')) {
            $this->load->model('Stress_model');
            $stress_assessments = $this->Stress_model->get_user_assessments($user_id, 3);
        }
        
        // รวมข้อมูลทั้งหมด
        $all_assessments = array();
        
        foreach ($burnout_assessments as $assessment) {
            $assessment['assessment_type'] = 'burnout';
            $all_assessments[] = $assessment;
        }
        
        foreach ($depression_assessments as $assessment) {
            $assessment['assessment_type'] = 'depression';
            $all_assessments[] = $assessment;
        }
        
        foreach ($stress_assessments as $assessment) {
            $assessment['assessment_type'] = 'stress';
            $all_assessments[] = $assessment;
        }
        
        // เรียงลำดับตามวันที่ล่าสุด
        usort($all_assessments, function($a, $b) {
            return strtotime($b['assessment_date']) - strtotime($a['assessment_date']);
        });
        
        // เอาเฉพาะ 5 รายการล่าสุด
        $data['recent_assessments'] = array_slice($all_assessments, 0, 5);
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/index', $data, TRUE)
        ));
    }

    /**
     * แบบประเมินภาวะหมดไฟ (Burnout)
     */
    public function burnout() {
        $data['page_title'] = 'แบบประเมินภาวะหมดไฟ (Burnout) ในการทำงาน';
        $data['user'] = $this->session->userdata();
        
        // ดึงคำถามทั้งหมด
        $data['questions'] = $this->Burnout_model->get_all_questions();
        
        // ตัวเลือกคำตอบ
        $data['answer_options'] = array(
            1 => 'ไม่เคยเกิดขึ้น',
            2 => 'ปีละ 2-3 ครั้ง',
            3 => 'เดือนละ 2-3 ครั้ง', 
            4 => 'สัปดาห์ละ 2-3 ครั้ง',
            5 => 'เป็นประจำทุกวัน'
        );
        
        // Breadcrumbs
        $data['breadcrumbs'] = array(
            'แบบประเมิน' => 'assessment',
            'ภาวะหมดไฟ' => 'assessment/burnout'
        );
        
        $data['content_view'] = 'assessment/burnout';
        $this->load->view('layouts/top_nav_layout', $data);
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
        $assessment_data = array(
            'user_id' => $user_id,
            'total_score' => $total_score,
            'result_level' => $result['result_level'],
            'result_text' => $result['result_text'],
            'answers' => json_encode($answers),
            'assessment_date' => date('Y-m-d H:i:s')
        );

        $assessment_id = $this->Burnout_model->save_assessment($assessment_data);
        
        if ($assessment_id) {
            // ส่งผลการประเมินกลับเป็น JSON สำหรับ pop-up
            $response = array(
                'success' => true,
                'assessment_id' => $assessment_id,
                'total_score' => $total_score,
                'result_level' => $result['result_level'],
                'result_text' => $result['result_text'],
                'color_code' => $result['color_code'],
                'assessment_date' => date('d/m/Y H:i')
            );
            
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json');
                echo json_encode($response);
            } else {
                $this->session->set_flashdata('assessment_result', $response);
                redirect('assessment/burnout');
            }
        } else {
            $error_response = array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'
            );
            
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
     * ประวัติการประเมิน Burnout ของผู้ใช้
     */
    public function burnout_history() {
        // ตรวจสอบการ login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        $user_id = $this->session->userdata('user_id');
        
        // ดึงประวัติการประเมินของผู้ใช้
        $data['assessments'] = $this->Burnout_model->get_user_assessments($user_id);
        
        // วิเคราะห์แนวโน้ม
        $data['trend_analysis'] = $this->Burnout_model->analyze_user_trend($user_id);
        
        // ดึงข้อมูลสำหรับกราฟขั้นสูง
        $data['trend_data'] = $this->Burnout_model->get_advanced_trend_data($user_id);
        
        // ดึงคำแนะนำการฟื้นฟู
        if (!empty($data['assessments'])) {
            $latest_assessment = $data['assessments'][0];
            $data['recovery_recommendations'] = $this->Burnout_model->get_recovery_recommendations(
                $latest_assessment['result_level'], 
                $latest_assessment['total_score']
            );
        }
        
        // ดึงเทคนิคการฟื้นฟู
        $data['recovery_techniques'] = $this->Burnout_model->get_recovery_techniques();
        
        $data['page_title'] = 'ประวัติการประเมินภาวะหมดไฟ';
        $data['user'] = $this->session->userdata();
        
        // Breadcrumbs
        $data['breadcrumbs'] = array(
            'แบบประเมิน' => 'assessment',
            'ประวัติการประเมิน' => 'assessment/burnout_history'
        );
        
        $data['content_view'] = 'assessment/burnout_history';
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * ดูรายละเอียดการประเมิน
     */
    public function view_assessment($assessment_id = null) {
        // ตรวจสอบการ login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        if (!$assessment_id) {
            show_404();
        }
        
        $user_id = $this->session->userdata('user_id');
        
        // โหลด Encryption library
        $this->load->library('Encryption_lib');
        
        // ตรวจสอบประเภทการประเมินก่อน
        $assessment_type = $this->get_assessment_type($assessment_id);
        
        if ($assessment_type === 'depression') {
            // ดึงข้อมูลการประเมิน Depression
            $this->load->model('Depression_model');
            $data['assessment'] = $this->Depression_model->get_assessment_detail($assessment_id, $user_id);
            
            if (!$data['assessment']) {
                show_404();
            }
            
            // ดึงคำถามและคำตอบ Depression
            $data['questions'] = $this->Depression_model->get_all_questions();
            $data['answer_options'] = array(
                0 => 'ไม่เลย',
                1 => 'หลายวัน',
                2 => 'มากกว่าครึ่งของจำนวนวัน',
                3 => 'เกือบทุกวัน'
            );
            
            $data['title'] = 'รายละเอียดการประเมินโรคซึมเศร้า';
            $data['assessment_type'] = 'depression';
            
        } else {
            // ดึงข้อมูลการประเมิน Burnout (เดิม)
            $data['assessment'] = $this->Burnout_model->get_assessment_detail($assessment_id, $user_id);
            
            if (!$data['assessment']) {
                show_404();
            }
            
            // ดึงคำถามและคำตอบ Burnout
            $data['questions'] = $this->Burnout_model->get_all_questions();
            $data['answer_options'] = array(
                1 => 'ไม่เคยเกิดขึ้น',
                2 => 'ปีละ 2-3 ครั้ง',
                3 => 'เดือนละ 2-3 ครั้ง', 
                4 => 'สัปดาห์ละ 2-3 ครั้ง',
                5 => 'เป็นประจำทุกวัน'
            );
            
            $data['title'] = 'รายละเอียดการประเมินภาวะหมดไฟ';
            $data['assessment_type'] = 'burnout';
        }
        
        // ถอดรหัสข้อมูลผู้ใช้
        if (!empty($data['assessment']['fname_th'])) {
            $data['assessment']['fname_th'] = $this->encryption_lib->decrypt($data['assessment']['fname_th']);
        }
        if (!empty($data['assessment']['lname_th'])) {
            $data['assessment']['lname_th'] = $this->encryption_lib->decrypt($data['assessment']['lname_th']);
        }
        if (!empty($data['assessment']['fname_en'])) {
            $data['assessment']['fname_en'] = $this->encryption_lib->decrypt($data['assessment']['fname_en']);
        }
        if (!empty($data['assessment']['lname_en'])) {
            $data['assessment']['lname_en'] = $this->encryption_lib->decrypt($data['assessment']['lname_en']);
        }
        if (!empty($data['assessment']['email'])) {
            $data['assessment']['email'] = $this->encryption_lib->decrypt($data['assessment']['email']);
        }
        if (!empty($data['assessment']['username'])) {
            $data['assessment']['username'] = $this->encryption_lib->decrypt($data['assessment']['username']);
        }
        
        $data['user'] = $this->session->userdata();
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/view_assessment', $data, true)
        ));
    }

    /**
     * ตรวจสอบประเภทการประเมิน
     */
    private function get_assessment_type($assessment_id) {
        // ตรวจสอบจากตาราง depression_assessments ก่อน
        $this->load->model('Depression_model');
        $depression_assessment = $this->Depression_model->get_assessment_by_id($assessment_id);
        
        if ($depression_assessment) {
            return 'depression';
        }
        
        // ถ้าไม่พบใน depression ให้ถือว่าเป็น burnout
        return 'burnout';
    }

    /**
     * แบบคัดกรองโรคซึมเศร้า (PHQ-9)
     */
    public function depression() {
        $this->load->model('Depression_model');
        
        $data['page_title'] = 'แบบคัดกรองโรคซึมเศร้า (PHQ-9)';
        $data['user'] = $this->session->userdata();
        
        // ดึงคำถามทั้งหมด
        $data['questions'] = $this->Depression_model->get_all_questions();
        
        // ตัวเลือกคำตอบ PHQ-9
        $data['answer_options'] = array(
            0 => 'ไม่เลย',
            1 => 'หลายวัน',
            2 => 'มากกว่าครึ่งของจำนวนวัน',
            3 => 'เกือบทุกวัน'
        );
        
        $data['breadcrumbs'] = array(
            'ระบบแบบประเมิน' => 'assessment',
            'แบบคัดกรองโรคซึมเศร้า' => ''
        );
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['page_title'],
            'content' => $this->load->view('assessment/depression', $data, true)
        ));
    }

    /**
     * บันทึกผลการประเมินโรคซึมเศร้า
     */
    public function depression_save() {
        $this->load->model('Depression_model');
        
        if ($this->input->method() !== 'post') {
            redirect('assessment/depression');
        }

        $user_id = $this->session->userdata('user_id');
        $answers = $this->input->post('answers');
        
        if (empty($answers) || !is_array($answers)) {
            echo json_encode(['success' => false, 'message' => 'กรุณาตอบคำถามให้ครบทุกข้อ']);
            return;
        }

        // คำนวณคะแนนรวม
        $total_score = array_sum($answers);
        
        // กำหนดระดับความรุนแรง
        $result_level = $this->Depression_model->calculate_depression_level($total_score);
        $result_text = $this->Depression_model->get_depression_level_text($result_level);
        
        // บันทึกผลการประเมิน
        $assessment_data = array(
            'user_id' => $user_id,
            'assessment_type' => 'depression',
            'total_score' => $total_score,
            'result_level' => $result_level,
            'result_text' => $result_text,
            'assessment_date' => date('Y-m-d H:i:s')
        );
        
        $assessment_id = $this->Depression_model->save_assessment($assessment_data);
        
        if ($assessment_id) {
            // บันทึกคำตอบแต่ละข้อ
            foreach ($answers as $question_id => $answer_value) {
                $answer_data = array(
                    'assessment_id' => $assessment_id,
                    'question_id' => $question_id,
                    'answer_value' => $answer_value
                );
                $this->Depression_model->save_answer($answer_data);
            }
            
            echo json_encode(array(
                'success' => true, 
                'message' => 'บันทึกผลการประเมินเรียบร้อยแล้ว',
                'assessment_id' => $assessment_id,
                'total_score' => $total_score,
                'result_text' => $result_text,
                'result_level' => $result_level,
                'recommendations' => $this->Depression_model->get_recommendations($result_level)
            ));
        } else {
            echo json_encode(array('success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล'));
        }
    }

    /**
     * ประวัติการประเมินโรคซึมเศร้า
     */
    public function depression_history() {
        $this->load->model('Depression_model');
        
        $user_id = $this->session->userdata('user_id');
        $data['assessments'] = $this->Depression_model->get_user_assessments($user_id);
        $data['title'] = 'ประวัติการประเมินโรคซึมเศร้า';
        $data['user'] = $this->session->userdata();
        
        // วิเคราะห์ข้อมูลภาพรวม
        if (!empty($data['assessments'])) {
            $data['analysis'] = $this->analyze_depression_data($data['assessments']);
            $latest_assessment = $data['assessments'][0];
            $data['recommendations'] = $this->Depression_model->get_recommendations($latest_assessment['result_level']);
        } else {
            $data['analysis'] = null;
            $data['recommendations'] = array();
        }
        
        $data['breadcrumbs'] = array(
            'ระบบแบบประเมิน' => 'assessment',
            'ประวัติการประเมินโรคซึมเศร้า' => ''
        );
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/depression_history', $data, true)
        ));
    }
    
    /**
     * วิเคราะห์ข้อมูลการประเมินโรคซึมเศร้า
     */
    private function analyze_depression_data($assessments) {
        if (empty($assessments)) {
            return null;
        }
        
        $total_assessments = count($assessments);
        $scores = array_column($assessments, 'total_score');
        $levels = array_column($assessments, 'result_level');
        
        // คำนวณค่าเฉลี่ย
        $average_score = round(array_sum($scores) / count($scores), 1);
        
        // หาคะแนนสูงสุดและต่ำสุด
        $max_score = max($scores);
        $min_score = min($scores);
        
        // วิเคราะห์แนวโน้ม (เปรียบเทียบ 3 ครั้งล่าสุด)
        $trend = 'stable';
        if ($total_assessments >= 3) {
            $recent_scores = array_slice($scores, 0, 3);
            if ($recent_scores[0] > $recent_scores[2]) {
                $trend = 'increasing'; // แย่ลง
            } elseif ($recent_scores[0] < $recent_scores[2]) {
                $trend = 'decreasing'; // ดีขึ้น
            }
        }
        
        // นับระดับความรุนแรง
        $level_counts = array_count_values($levels);
        $most_common_level = array_keys($level_counts, max($level_counts))[0];
        
        // ระยะเวลาการประเมิน
        $first_date = end($assessments)['assessment_date'];
        $last_date = $assessments[0]['assessment_date'];
        $days_span = (strtotime($last_date) - strtotime($first_date)) / (60 * 60 * 24);
        
        return array(
            'total_assessments' => $total_assessments,
            'average_score' => $average_score,
            'max_score' => $max_score,
            'min_score' => $min_score,
            'trend' => $trend,
            'level_counts' => $level_counts,
            'most_common_level' => $most_common_level,
            'days_span' => round($days_span),
            'improvement_rate' => $this->calculate_improvement_rate($scores)
        );
    }
    
    /**
     * คำนวณอัตราการปรับปรุง
     */
    private function calculate_improvement_rate($scores) {
        if (count($scores) < 2) {
            return 0;
        }
        
        $latest_score = $scores[0];
        $oldest_score = end($scores);
        
        if ($oldest_score == 0) {
            return 0;
        }
        
        // คำนวณเปอร์เซ็นต์การเปลี่ยนแปลง (คะแนนลดลง = ดีขึ้น)
        $change_rate = (($oldest_score - $latest_score) / $oldest_score) * 100;
        return round($change_rate, 1);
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
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/statistics', $data, TRUE)
        ));
    }

    // ===================================================
    // STRESS ASSESSMENT METHODS
    // ===================================================

    /**
     * แบบประเมินความเครียด (SPST-20 - Suanprung Stress Test)
     */
    public function stress() {
        $data['page_title'] = 'แบบประเมินความเครียด (SPST-20)';
        $data['user'] = $this->session->userdata();
        
        // ดึงคำถามทั้งหมด SPST-20
        $data['questions'] = $this->Stress_model->get_all_questions();
        
        // ตัวเลือกคำตอบ SPST-20 (1-5)
        $data['answer_options'] = array(
            1 => 'ไม่เคยเกิดขึ้น',
            2 => 'นาน 2-3 ครั้ง', 
            3 => 'เดือนละ 2-3 ครั้ง',
            4 => 'สัปดาห์ละ 2-3 ครั้ง',
            5 => 'เป็นประจำทุกวัน'
        );
        
        // ดึงข้อมูลการประเมินล่าสุด (ถ้ามี)
        $user_id = $this->session->userdata('user_id');
        $recent_assessments = $this->Stress_model->get_user_assessments($user_id, 1);
        $data['last_assessment'] = !empty($recent_assessments) ? $recent_assessments[0] : null;
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['page_title'],
            'content' => $this->load->view('assessment/stress', $data, TRUE)
        ));
    }

    /**
     * บันทึกผลการประเมินความเครียด
     */
    public function save_stress() {
        // ตรวจสอบ HTTP method
        if ($this->input->method() !== 'post') {
            show_404();
        }

        // ตั้งค่า validation rules
        $this->form_validation->set_rules('answers[]', 'คำตอบ', 'required|in_list[1,2,3,4,5]');
        
        if (!$this->form_validation->run()) {
            $response = array(
                'success' => false,
                'message' => 'กรุณาตอบคำถามให้ครบทุกข้อ',
                'errors' => validation_errors()
            );
            echo json_encode($response);
            return;
        }

        $answers = $this->input->post('answers');
        $user_id = $this->session->userdata('user_id');

        // ตรวจสอบจำนวนคำตอบ (ต้องมี 20 ข้อ)
        if (!is_array($answers) || count($answers) != 20) {
            $response = array(
                'success' => false,
                'message' => 'จำนวนคำตอบไม่ถูกต้อง กรุณาตอบให้ครบทุกข้อ (20 ข้อ)'
            );
            echo json_encode($response);
            return;
        }

        try {
            // คำนวณคะแนนรวม
            $total_score = $this->Stress_model->calculate_score($answers);
            
            if ($total_score === false) {
                throw new Exception('ไม่สามารถคำนวณคะแนนได้');
            }

            // ดึงผลการประเมิน
            $result = $this->Stress_model->get_result_by_score($total_score);
            
            if (!$result) {
                throw new Exception('ไม่พบเกณฑ์การประเมินผล');
            }

            // เตรียมข้อมูลสำหรับบันทึก
            $assessment_data = array(
                'user_id' => $user_id,
                'total_score' => $total_score,
                'result_level' => $result['result_level'],
                'result_text' => $result['result_text'],
                'answers' => json_encode(array_values($answers)), // แปลงเป็น JSON
                'assessment_date' => date('Y-m-d H:i:s')
            );

            // บันทึกลงฐานข้อมูล
            $assessment_id = $this->Stress_model->save_assessment($assessment_data);
            
            if (!$assessment_id) {
                throw new Exception('ไม่สามารถบันทึกผลการประเมินได้');
            }

            // ดึงคำแนะนำสำหรับระดับนี้
            $recommendations = $this->Stress_model->get_recommendations_by_level($result['result_level']);
            
            // สร้าง HTML สำหรับแสดงผล
            $result_html = $this->generate_stress_result_html($total_score, $result, $recommendations);

            // ส่งผลลัพธ์กลับ
            $response = array(
                'success' => true,
                'message' => 'บันทึกผลการประเมินเรียบร้อยแล้ว',
                'result_html' => $result_html,
                'data' => array(
                    'assessment_id' => $assessment_id,
                    'total_score' => $total_score,
                    'result_level' => $result['result_level'],
                    'result_text' => $result['result_text'],
                    'color_code' => isset($result['color_code']) ? $result['color_code'] : '#6c757d'
                ),
                'redirect_url' => site_url('assessment/view_stress_assessment/' . $assessment_id)
            );

        } catch (Exception $e) {
            $response = array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
            );
        }

        echo json_encode($response);
    }

    /**
     * ดูรายละเอียดผลการประเมินความเครียด
     */
    public function view_stress_assessment($assessment_id) {
        $user_id = $this->session->userdata('user_id');
        
        // ดึงข้อมูลการประเมิน
        $assessment = $this->Stress_model->get_assessment_detail($assessment_id, $user_id);
        
        if (!$assessment) {
            show_404();
        }

        $data['title'] = 'ผลการประเมินความเครียด';
        $data['user'] = $this->session->userdata();
        $data['assessment'] = $assessment;
        
        // ดึงคำถามทั้งหมดเพื่อแสดงคำตอบ
        $data['questions'] = $this->Stress_model->get_all_questions();
        
        // ดึงผลการประเมินเพื่อแสดงคำอธิบาย
        $result = $this->Stress_model->get_result_by_score($assessment['total_score']);
        $data['result_detail'] = $result;
        
        // ดึงคำแนะนำการจัดการความเครียด
        $data['recommendations'] = $this->Stress_model->get_stress_recommendations($assessment['result_level']);
        
        // ดึงเทคนิคการจัดการความเครียด
        $data['techniques'] = $this->Stress_model->get_stress_techniques(null, $assessment['result_level']);
        
        // วิเคราะห์แนวโน้ม (ถ้ามีการประเมินมากกว่า 1 ครั้ง)
        $data['trend_analysis'] = $this->Stress_model->analyze_user_trend($user_id);
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/view_stress_assessment', $data, TRUE)
        ));
    }

    /**
     * ประวัติการประเมินความเครียด
     */
    public function stress_history() {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = 'ประวัติการประเมินความเครียด';
        $data['user'] = $this->session->userdata();
        
        // ดึงประวัติการประเมินทั้งหมด
        $data['assessments'] = $this->Stress_model->get_user_assessments($user_id);
        
        // นับจำนวนการประเมิน
        $data['total_assessments'] = $this->Stress_model->count_user_assessments($user_id);
        
        // วิเคราะห์แนวโน้มและรูปแบบ
        $data['trend_analysis'] = $this->Stress_model->analyze_user_trend($user_id);
        $data['stress_pattern'] = $this->Stress_model->analyze_stress_pattern($user_id);
        
        // สถิติส่วนตัว
        if (!empty($data['assessments'])) {
            $scores = array_column($data['assessments'], 'total_score');
            $data['personal_stats'] = array(
                'latest_score' => $scores[0],
                'highest_score' => max($scores),
                'lowest_score' => min($scores),
                'average_score' => round(array_sum($scores) / count($scores), 1),
                'improvement_rate' => $this->calculate_stress_improvement_rate($scores)
            );
            
            // ข้อมูลสำหรับกราฟ
            $data['chart_data'] = $this->Stress_model->get_advanced_trend_data($user_id);
        } else {
            $data['personal_stats'] = null;
            $data['chart_data'] = null;
        }
        
        // ประเมินความเสี่ยงรวม (เปรียบเทียบกับ Burnout และ Depression)
        $data['overall_risk'] = $this->Stress_model->assess_overall_risk($user_id);
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/stress_history', $data, TRUE)
        ));
    }

    /**
     * คำนวณอัตราการปรับปรุงสำหรับความเครียด
     */
    private function calculate_stress_improvement_rate($scores) {
        if (count($scores) < 2) {
            return 0;
        }
        
        $latest_score = $scores[0];
        $oldest_score = end($scores);
        
        if ($oldest_score == 0) {
            return 0;
        }
        
        // คำนวณเปอร์เซ็นต์การเปลี่ยนแปลง (คะแนนลดลง = ดีขึ้น)
        $change_rate = (($oldest_score - $latest_score) / $oldest_score) * 100;
        return round($change_rate, 1);
    }

    /**
     * API: ดึงข้อมูลกราฟแนวโน้มความเครียด
     */
    public function api_stress_trend_data($user_id = null) {
        if (!$user_id) {
            $user_id = $this->session->userdata('user_id');
        }
        
        // ตรวจสอบสิทธิ์ (ถ้าไม่ใช่ตัวเองต้องเป็น admin)
        if ($user_id != $this->session->userdata('user_id') && $this->session->userdata('role') !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Access denied']);
            return;
        }
        
        $data = $this->Stress_model->get_advanced_trend_data($user_id);
        
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    /**
     * เทคนิคการจัดการความเครียด
     */
    public function stress_techniques($category = null) {
        $data['title'] = 'เทคนิคการจัดการความเครียด';
        $data['user'] = $this->session->userdata();
        
        // ดึงหมวดหมู่ทั้งหมด
        $data['categories'] = $this->Stress_model->get_technique_categories();
        
        // ดึงเทคนิคตามหมวดหมู่
        $data['techniques'] = $this->Stress_model->get_stress_techniques($category);
        $data['selected_category'] = $category;
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/stress_techniques', $data, TRUE)
        ));
    }

    /**
     * รายละเอียดเทคนิคการจัดการความเครียด
     */
    public function stress_technique_detail($technique_id) {
        $technique = $this->Stress_model->get_technique_by_id($technique_id);
        
        if (!$technique) {
            show_404();
        }
        
        $data['title'] = $technique['technique_name'];
        $data['user'] = $this->session->userdata();
        $data['technique'] = $technique;
        
        // ดึงเทคนิคที่เกี่ยวข้อง
        $data['related_techniques'] = $this->Stress_model->get_stress_techniques($technique['category']);
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/stress_technique_detail', $data, TRUE)
        ));
    }

    /**
     * สถิติการประเมินความเครียด (สำหรับ admin)
     */
    public function stress_statistics() {
        // ตรวจสอบสิทธิ์ admin
        if ($this->session->userdata('role') !== 'admin') {
            show_404();
        }

        $data['title'] = 'สถิติการประเมินความเครียด';
        $data['user'] = $this->session->userdata();
        
        // ดึงสถิติต่างๆ
        $data['dashboard_stats'] = $this->Stress_model->get_dashboard_statistics();
        $data['statistics_by_level'] = $this->Stress_model->get_statistics_by_level();
        $data['recent_assessments'] = $this->Stress_model->get_recent_assessments(10);
        $data['monthly_stats'] = $this->Stress_model->get_monthly_statistics();
        $data['department_stats'] = $this->Stress_model->get_statistics_by_department();
        
        $this->load->view('layouts/top_nav_layout', array(
            'title' => $data['title'],
            'content' => $this->load->view('assessment/stress_statistics', $data, TRUE)
        ));
    }

    /**
     * สร้าง HTML สำหรับแสดงผลการประเมินความเครียด
     */
    private function generate_stress_result_html($total_score, $result, $recommendations) {
        $color_class = '';
        $icon = '';
        
        switch($result['result_level']) {
            case 'low':
                $color_class = 'success';
                $icon = 'fas fa-smile';
                break;
            case 'moderate':
                $color_class = 'info';
                $icon = 'fas fa-meh';
                break;
            case 'high':
                $color_class = 'warning';
                $icon = 'fas fa-frown';
                break;
            case 'severe':
                $color_class = 'danger';
                $icon = 'fas fa-sad-tear';
                break;
            default:
                $color_class = 'secondary';
                $icon = 'fas fa-question';
        }

        $html = '<div class="text-center mb-4">';
        $html .= '<div class="mb-3">';
        $html .= '<i class="' . $icon . ' fa-4x text-' . $color_class . '"></i>';
        $html .= '</div>';
        $html .= '<h4 class="text-' . $color_class . '">' . $result['result_text'] . '</h4>';
        $html .= '<h2 class="text-' . $color_class . '">' . $total_score . ' คะแนน</h2>';
        $html .= '<p class="text-muted">จากคะแนนเต็ม 80 คะแนน</p>';
        $html .= '</div>';

        if (!empty($result['description'])) {
            $html .= '<div class="alert alert-' . $color_class . '">';
            $html .= '<h6><i class="fas fa-info-circle mr-2"></i>คำอธิบายผลการประเมิน</h6>';
            $html .= '<p class="mb-0">' . $result['description'] . '</p>';
            $html .= '</div>';
        }

        if (!empty($result['general_recommendations'])) {
            $html .= '<div class="alert alert-light">';
            $html .= '<h6><i class="fas fa-lightbulb mr-2"></i>คำแนะนำทั่วไป</h6>';
            $html .= '<p class="mb-0">' . $result['general_recommendations'] . '</p>';
            $html .= '</div>';
        }

        if (!empty($recommendations)) {
            $html .= '<div class="mt-3">';
            $html .= '<h6><i class="fas fa-list-ul mr-2"></i>คำแนะนำเฉพาะ</h6>';
            $html .= '<div class="row">';
            
            foreach ($recommendations as $rec) {
                $html .= '<div class="col-md-6 mb-2">';
                $html .= '<div class="card border-' . $color_class . ' h-100">';
                $html .= '<div class="card-body p-3">';
                if (!empty($rec['icon'])) {
                    $html .= '<i class="' . $rec['icon'] . ' text-' . $color_class . ' mr-2"></i>';
                }
                $html .= '<strong>' . $rec['title'] . '</strong>';
                $html .= '<p class="small mb-0 mt-1">' . $rec['description'] . '</p>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
            }
            
            $html .= '</div>';
            $html .= '</div>';
        }

        return $html;
    }
}

