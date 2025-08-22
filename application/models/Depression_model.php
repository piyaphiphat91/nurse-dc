<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Depression Model
 * จัดการข้อมูลแบบคัดกรองโรคซึมเศร้า (PHQ-9)
 */
class Depression_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงคำถามทั้งหมดสำหรับแบบคัดกรองโรคซึมเศร้า
     */
    public function get_all_questions() {
        $questions = [
            1 => 'รู้สึกเศร้า หดหู่ หรือท้อแท้',
            2 => 'รู้สึกไม่สนใจหรือไม่มีความสุขในการทำกิจกรรมต่างๆ',
            3 => 'หลับยาก หลับไม่หลับ หรือหลับมากเกินไป',
            4 => 'รู้สึกเหนื่อยหรือไม่มีแรง',
            5 => 'เบื่ออาหารหรือกินมากเกินไป',
            6 => 'รู้สึกไม่ดีกับตัวเอง หรือรู้สึกว่าตัวเองล้มเหลว หรือทำให้ตัวเองหรือครอบครัวผิดหวัง',
            7 => 'มีปัญหาในการมีสมาธิในการทำสิ่งต่างๆ เช่น การอ่านหนังสือหรือดูโทรทัศน์',
            8 => 'เคลื่อนไหวหรือพูดช้าจนคนอื่นสังเกตเห็น หรือกระสับกระส่าย ไม่สามารถนั่งนิ่งได้เหมือนเดิม',
            9 => 'คิดทำร้ายตัวเองหรือคิดว่าถ้าตายไปจะดีกว่า'
        ];
        
        return $questions;
    }

    /**
     * บันทึกผลการประเมิน
     */
    public function save_assessment($data) {
        $this->db->insert('depression_assessments', $data);
        return $this->db->insert_id();
    }

    /**
     * บันทึกคำตอบแต่ละข้อ
     */
    public function save_answer($data) {
        return $this->db->insert('depression_answers', $data);
    }

    /**
     * คำนวณระดับความรุนแรงของภาวะซึมเศร้า
     */
    public function calculate_depression_level($total_score) {
        if ($total_score >= 0 && $total_score <= 4) {
            return 'minimal';
        } elseif ($total_score >= 5 && $total_score <= 9) {
            return 'mild';
        } elseif ($total_score >= 10 && $total_score <= 14) {
            return 'moderate';
        } elseif ($total_score >= 15 && $total_score <= 19) {
            return 'moderately_severe';
        } elseif ($total_score >= 20 && $total_score <= 27) {
            return 'severe';
        }
        
        return 'unknown';
    }

    /**
     * ดึงข้อความอธิบายระดับความรุนแรง
     */
    public function get_depression_level_text($level) {
        $level_texts = [
            'minimal' => 'ไม่มีภาวะซึมเศร้า',
            'mild' => 'ภาวะซึมเศร้าระดับเล็กน้อย',
            'moderate' => 'ภาวะซึมเศร้าระดับปานกลาง',
            'moderately_severe' => 'ภาวะซึมเศร้าระดับค่อนข้างรุนแรง',
            'severe' => 'ภาวะซึมเศร้าระดับรุนแรง'
        ];
        
        return isset($level_texts[$level]) ? $level_texts[$level] : 'ไม่สามารถระบุได้';
    }

    /**
     * ดึงประวัติการประเมินของผู้ใช้
     */
    public function get_user_assessments($user_id, $limit = null) {
        $this->db->select('*');
        $this->db->from('depression_assessments');
        $this->db->where('user_id', $user_id);
        $this->db->order_by('assessment_date', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงข้อมูลการประเมินโดย ID (สำหรับตรวจสอบประเภท)
     */
    public function get_assessment_by_id($assessment_id) {
        $this->db->where('id', $assessment_id);
        $query = $this->db->get('depression_assessments');
        return $query->row_array();
    }

    /**
     * ดึงรายละเอียดการประเมิน
     */
    public function get_assessment_detail($assessment_id, $user_id = null) {
        $this->db->select('da.*, u.username, u.fname_th, u.lname_th, u.fname_en, u.lname_en, u.email');
        $this->db->from('depression_assessments da');
        $this->db->join('users u', 'da.user_id = u.id', 'left');
        $this->db->where('da.id', $assessment_id);
        
        if ($user_id) {
            $this->db->where('da.user_id', $user_id);
        }
        
        return $this->db->get()->row_array();
    }

    /**
     * ดึงคำตอบของการประเมิน
     */
    public function get_assessment_answers($assessment_id) {
        $this->db->select('*');
        $this->db->from('depression_answers');
        $this->db->where('assessment_id', $assessment_id);
        $this->db->order_by('question_id', 'ASC');
        
        return $this->db->get()->result_array();
    }

    /**
     * นับจำนวนการประเมินทั้งหมด
     */
    public function count_total_assessments() {
        return $this->db->count_all('depression_assessments');
    }

    /**
     * สถิติตามระดับความรุนแรง
     */
    public function get_statistics_by_level() {
        $this->db->select('result_level, COUNT(*) as count');
        $this->db->from('depression_assessments');
        $this->db->group_by('result_level');
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงการประเมินล่าสุด
     */
    public function get_recent_assessments($limit = 10) {
        $this->db->select('da.*, u.username, u.fname_th, u.lname_th');
        $this->db->from('depression_assessments da');
        $this->db->join('users u', 'da.user_id = u.id', 'left');
        $this->db->order_by('da.assessment_date', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }

    /**
     * สถิติรายเดือน
     */
    public function get_monthly_statistics() {
        $this->db->select('DATE_FORMAT(assessment_date, "%Y-%m") as month, COUNT(*) as count');
        $this->db->from('depression_assessments');
        $this->db->where('assessment_date >=', date('Y-m-d', strtotime('-12 months')));
        $this->db->group_by('month');
        $this->db->order_by('month', 'ASC');
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงคำแนะนำตามระดับความรุนแรง
     */
    public function get_recommendations($level) {
        $recommendations = [
            'minimal' => [
                'สุขภาพจิตของคุณอยู่ในเกณฑ์ปกติ',
                'ควรรักษาสุขภาพจิตให้ดีต่อไป',
                'ออกกำลังกายสม่ำเสมอ',
                'พักผ่อนให้เพียงพอ',
                'ทำกิจกรรมที่ชื่นชอบ'
            ],
            'mild' => [
                'มีอาการซึมเศร้าเล็กน้อย ควรติดตามอาการ',
                'หาเวลาพักผ่อนและผ่อนคลาย',
                'ออกกำลังกายเบาๆ เช่น เดิน โยคะ',
                'พูดคุยกับคนใกล้ชิด',
                'หลีกเลี่ยงสิ่งที่ทำให้เครียด'
            ],
            'moderate' => [
                'มีอาการซึมเศร้าระดับปานกลาง ควรปรึกษาผู้เชี่ยวชาญ',
                'พิจารณาพบจิตแพทย์หรือนักจิตวิทยา',
                'ทำกิจกรรมที่ทำให้รู้สึกดีขึ้น',
                'รักษาสัมพันธภาพที่ดีกับคนรอบข้าง',
                'หลีกเลี่ยงการดื่มแอลกอฮอล์'
            ],
            'moderately_severe' => [
                'มีอาการซึมเศร้าค่อนข้างรุนแรง ควรรับการรักษา',
                'ควรพบแพทย์หรือจิตแพทย์โดยเร็ว',
                'อาจต้องได้รับการรักษาด้วยยาหรือการบำบัด',
                'ขอความช่วยเหลือจากครอบครัวและเพื่อน',
                'หลีกเลี่ยงการตัดสินใจสำคัญในช่วงนี้'
            ],
            'severe' => [
                'มีอาการซึมเศร้าระดับรุนแรง ต้องรับการรักษาทันที',
                'ควรพบแพทย์หรือจิตแพทย์ทันที',
                'อาจต้องเข้ารับการรักษาในโรงพยาบาล',
                'ต้องมีคนดูแลใกล้ชิด',
                'หากมีความคิดทำร้ายตัวเอง ควรขอความช่วยเหลือทันที'
            ]
        ];
        
        return isset($recommendations[$level]) ? $recommendations[$level] : [];
    }
}

