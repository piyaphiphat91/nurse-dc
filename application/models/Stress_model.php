<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Stress_model
 * จัดการข้อมูลระบบแบบประเมินความเครียด (SPST-20 - Suanprung Stress Test)
 */
class Stress_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงคำถามทั้งหมด SPST-20
     */
    public function get_all_questions() {
        $this->db->order_by('question_number', 'ASC');
        $query = $this->db->get('stress_questions');
        return $query->result_array();
    }

    /**
     * ดึงคำถามตาม ID
     */
    public function get_question_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('stress_questions');
        return $query->row_array();
    }

    /**
     * คำนวณคะแนนรวม SPST-20 (ไม่มีการกลับคะแนน)
     */
    public function calculate_score($answers) {
        if (!is_array($answers) || count($answers) != 20) {
            return false;
        }
        
        $total_score = 0;
        
        for ($i = 1; $i <= 20; $i++) {
            $answer = isset($answers[$i]) ? (int)$answers[$i] : 0;
            $total_score += $answer;
        }
        
        return $total_score;
    }

    /**
     * ดึงเกณฑ์การประเมินผลตามคะแนน
     */
    public function get_result_by_score($score) {
        $this->db->where('min_score <=', $score);
        $this->db->where('max_score >=', $score);
        $query = $this->db->get('stress_results');
        return $query->row_array();
    }

    /**
     * ดึงเกณฑ์การประเมินผลทั้งหมด
     */
    public function get_all_results() {
        $this->db->order_by('min_score', 'ASC');
        $query = $this->db->get('stress_results');
        return $query->result_array();
    }

    /**
     * บันทึกผลการประเมิน
     */
    public function save_assessment($data) {
        if ($this->db->insert('stress_assessments', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * ดึงประวัติการประเมินของผู้ใช้
     */
    public function get_user_assessments($user_id, $limit = null) {
        $this->db->select('sa.*, u.fname_th, u.lname_th');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->where('sa.user_id', $user_id);
        $this->db->order_by('sa.assessment_date', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        // แปลง JSON answers กลับเป็น array
        foreach ($results as &$result) {
            if ($result['answers']) {
                $result['answers'] = json_decode($result['answers'], true);
            }
        }
        
        return $results;
    }

    /**
     * ดึงการประเมินตาม ID / ดึงรายละเอียดการประเมิน
     */
    public function get_assessment_by_id($assessment_id, $user_id = null) {
        $this->db->select('sa.*, u.fname_th, u.lname_th, u.email');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->where('sa.id', $assessment_id);
        
        if ($user_id) {
            $this->db->where('sa.user_id', $user_id);
        }
        
        $query = $this->db->get();
        $result = $query->row_array();
        
        if ($result && $result['answers']) {
            $result['answers'] = json_decode($result['answers'], true);
        }
        
        return $result;
    }

    /**
     * ดึงรายละเอียดการประเมิน (alias สำหรับ get_assessment_by_id)
     */
    public function get_assessment_detail($assessment_id, $user_id = null) {
        return $this->get_assessment_by_id($assessment_id, $user_id);
    }

    /**
     * นับจำนวนการประเมินทั้งหมด
     */
    public function count_total_assessments() {
        return $this->db->count_all('stress_assessments');
    }

    /**
     * นับจำนวนการประเมินของผู้ใช้
     */
    public function count_user_assessments($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('stress_assessments');
    }

    /**
     * สถิติการประเมินตามระดับ
     */
    public function get_statistics_by_level() {
        $this->db->select('result_level, COUNT(*) as count, result_text');
        $this->db->from('stress_assessments sa');
        $this->db->join('stress_results sr', 'sa.result_level = sr.result_level', 'left');
        $this->db->group_by('result_level');
        $this->db->order_by('count', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * การประเมินล่าสุด
     */
    public function get_recent_assessments($limit = 10) {
        $this->db->select('sa.*, u.fname_th, u.lname_th, d.name as department_name');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('sa.assessment_date', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * สถิติรายเดือน
     */
    public function get_monthly_statistics($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select("DATE_FORMAT(assessment_date, '%Y-%m') as month, COUNT(*) as count, AVG(total_score) as avg_score");
        $this->db->from('stress_assessments');
        $this->db->where('YEAR(assessment_date)', $year);
        $this->db->where('assessment_date >=', date('Y-m-d', strtotime('-12 months')));
        $this->db->group_by("DATE_FORMAT(assessment_date, '%Y-%m')");
        $this->db->order_by('month', 'ASC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * สถิติตามหน่วยงาน
     */
    public function get_statistics_by_department() {
        $this->db->select('d.name as department_name, COUNT(*) as count, sa.result_level');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->group_by(array('d.id', 'sa.result_level'));
        $this->db->order_by('d.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ค่าเฉลี่ยคะแนนตามหน่วยงาน
     */
    public function get_average_score_by_department() {
        $this->db->select('d.name as department_name, AVG(sa.total_score) as avg_score, COUNT(*) as count');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->group_by('d.id');
        $this->db->order_by('avg_score', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ดึงการประเมินทั้งหมด (สำหรับ admin)
     */
    public function get_all_assessments($limit = null, $offset = 0) {
        $this->db->select('sa.*, u.fname_th, u.lname_th, u.email, d.name as department_name');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('sa.assessment_date', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ค้นหาการประเมิน
     */
    public function search_assessments($search_term, $limit = null, $offset = 0) {
        $this->db->select('sa.*, u.fname_th, u.lname_th, u.email, d.name as department_name');
        $this->db->from('stress_assessments sa');
        $this->db->join('users u', 'sa.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        
        $this->db->group_start();
        $this->db->like('u.fname_th', $search_term);
        $this->db->or_like('u.lname_th', $search_term);
        $this->db->or_like('u.email', $search_term);
        $this->db->or_like('d.name', $search_term);
        $this->db->or_like('sa.result_level', $search_term);
        $this->db->group_end();
        
        $this->db->order_by('sa.assessment_date', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ลบการประเมิน (สำหรับ admin)
     */
    public function delete_assessment($assessment_id) {
        $this->db->where('id', $assessment_id);
        return $this->db->delete('stress_assessments');
    }

    /**
     * อัปเดตคำถาม
     */
    public function update_question($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('stress_questions', $data);
    }

    /**
     * อัปเดตเกณฑ์การประเมิน
     */
    public function update_result($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('stress_results', $data);
    }

    /**
     * ดึงสถิติสำหรับ Dashboard
     */
    public function get_dashboard_statistics() {
        $stats = array();
        
        // จำนวนการประเมินทั้งหมด
        $stats['total_assessments'] = $this->count_total_assessments();
        
        // จำนวนการประเมินในเดือนนี้
        $this->db->where('MONTH(assessment_date)', date('m'));
        $this->db->where('YEAR(assessment_date)', date('Y'));
        $stats['monthly_assessments'] = $this->db->count_all_results('stress_assessments');
        
        // จำนวนผู้ใช้ที่มีความเสี่ยงสูง
        $this->db->where('result_level', 'high');
        $stats['high_risk_users'] = $this->db->count_all_results('stress_assessments');
        
        // ค่าเฉลี่ยคะแนนทั้งหมด
        $this->db->select('AVG(total_score) as avg_score');
        $query = $this->db->get('stress_assessments');
        $result = $query->row_array();
        $stats['average_score'] = round($result['avg_score'], 2);
        
        return $stats;
    }

    /**
     * วิเคราะห์แนวโน้มคะแนนของผู้ใช้
     */
    public function analyze_user_trend($user_id) {
        $assessments = $this->get_user_assessments($user_id);
        
        if (count($assessments) < 2) {
            return array(
                'trend' => 'insufficient_data',
                'trend_text' => 'ข้อมูลไม่เพียงพอสำหรับการวิเคราะห์แนวโน้ม',
                'recommendation' => 'ทำแบบประเมินอย่างสม่ำเสมอเพื่อติดตามแนวโน้ม'
            );
        }
        
        $scores = array_column($assessments, 'total_score');
        $scores = array_reverse($scores); // เรียงจากเก่าไปใหม่
        
        // คำนวณแนวโน้ม
        $trend_analysis = $this->calculate_trend($scores);
        
        // วิเคราะห์ความแปรปรวน
        $variance_analysis = $this->calculate_variance($scores);
        
        // คำแนะนำตามแนวโน้ม
        $recommendation = $this->get_trend_recommendation($trend_analysis, $variance_analysis, end($scores));
        
        return array(
            'trend' => $trend_analysis['trend'],
            'trend_text' => $trend_analysis['trend_text'],
            'trend_percentage' => $trend_analysis['percentage'],
            'variance' => $variance_analysis,
            'recommendation' => $recommendation,
            'latest_score' => end($scores),
            'previous_score' => $scores[count($scores) - 2],
            'score_change' => end($scores) - $scores[count($scores) - 2],
            'assessment_count' => count($assessments)
        );
    }

    /**
     * คำนวณแนวโน้มคะแนน
     */
    private function calculate_trend($scores) {
        $n = count($scores);
        if ($n < 2) return array('trend' => 'insufficient_data', 'trend_text' => 'ข้อมูลไม่เพียงพอ', 'percentage' => 0);
        
        // Linear regression สำหรับหาแนวโน้ม
        $x_sum = 0;
        $y_sum = 0;
        $xy_sum = 0;
        $x2_sum = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $x = $i + 1;
            $y = $scores[$i];
            $x_sum += $x;
            $y_sum += $y;
            $xy_sum += $x * $y;
            $x2_sum += $x * $x;
        }
        
        $slope = ($n * $xy_sum - $x_sum * $y_sum) / ($n * $x2_sum - $x_sum * $x_sum);
        
        // คำนวณเปอร์เซ็นต์การเปลี่ยนแปลง
        $first_score = $scores[0];
        $last_score = end($scores);
        $percentage = $first_score > 0 ? (($last_score - $first_score) / $first_score) * 100 : 0;
        
        // กำหนดแนวโน้ม
        if ($slope > 0.5) {
            $trend = 'increasing';
            $trend_text = 'แนวโน้มเพิ่มขึ้น (เสี่ยงมากขึ้น)';
        } elseif ($slope < -0.5) {
            $trend = 'decreasing';
            $trend_text = 'แนวโน้มลดลง (ดีขึ้น)';
        } else {
            $trend = 'stable';
            $trend_text = 'แนวโน้มคงที่';
        }
        
        return array(
            'trend' => $trend,
            'trend_text' => $trend_text,
            'slope' => $slope,
            'percentage' => round($percentage, 1)
        );
    }

    /**
     * คำนวณความแปรปรวนของคะแนน
     */
    private function calculate_variance($scores) {
        $n = count($scores);
        if ($n < 2) return array('variance' => 0, 'stability' => 'unknown');
        
        $mean = array_sum($scores) / $n;
        $variance = 0;
        
        foreach ($scores as $score) {
            $variance += pow($score - $mean, 2);
        }
        $variance = $variance / $n;
        $std_dev = sqrt($variance);
        
        // กำหนดระดับความเสถียร
        if ($std_dev < 2) {
            $stability = 'stable';
            $stability_text = 'คะแนนมีความเสถียร';
        } elseif ($std_dev < 4) {
            $stability = 'moderate';
            $stability_text = 'คะแนนมีความผันแปรปานกลาง';
        } else {
            $stability = 'unstable';
            $stability_text = 'คะแนนมีความผันแปรสูง';
        }
        
        return array(
            'variance' => round($variance, 2),
            'std_dev' => round($std_dev, 2),
            'stability' => $stability,
            'stability_text' => $stability_text,
            'mean' => round($mean, 1)
        );
    }

    /**
     * ให้คำแนะนำตามแนวโน้ม
     */
    private function get_trend_recommendation($trend_analysis, $variance_analysis, $latest_score) {
        $recommendations = array();
        
        // คำแนะนำตามแนวโน้ม
        switch ($trend_analysis['trend']) {
            case 'increasing':
                $recommendations[] = '⚠️ คะแนนมีแนวโน้มเพิ่มขึ้น แสดงว่าความเครียดกำลังรุนแรงขึ้น';
                $recommendations[] = '🔴 ควรปรึกษาผู้เชี่ยวชาญด้านสุขภาพจิตโดยเร็ว';
                $recommendations[] = '💡 ลองปรับเปลี่ยนวิธีการจัดการความเครียดและหาวิธีผ่อนคลาย';
                break;
                
            case 'decreasing':
                $recommendations[] = '✅ คะแนนมีแนวโน้มลดลง แสดงว่าการจัดการความเครียดมีผลดี';
                $recommendations[] = '👍 สิ่งที่คุณทำอยู่ให้ผลดี ควรทำต่อไป';
                $recommendations[] = '🎯 รักษาเทคนิคการจัดการความเครียดที่มีประสิทธิภาพ';
                break;
                
            case 'stable':
                if ($latest_score > 26) {
                    $recommendations[] = '⚡ คะแนนคงที่ในระดับสูง ต้องให้ความสำคัญ';
                    $recommendations[] = '🔍 ควรหาสาเหตุและแก้ไขปัจจัยที่ทำให้เกิดความเครียด';
                } else {
                    $recommendations[] = '😊 คะแนนคงที่ในระดับที่ดี';
                    $recommendations[] = '🌟 รักษาสภาพจิตใจที่ดีนี้ต่อไป';
                }
                break;
        }
        
        // คำแนะนำตามความเสถียร
        if ($variance_analysis['stability'] === 'unstable') {
            $recommendations[] = '📊 คะแนนมีความผันแปรสูง อาจมีปัจจัยภายนอกที่ส่งผลกระทบ';
            $recommendations[] = '🔄 ควรทำแบบประเมินสม่ำเสมอเพื่อติดตามอย่างใกล้ชิด';
        }
        
        // คำแนะนำตามระดับคะแนนปัจจุบัน
        if ($latest_score >= 27) {
            $recommendations[] = '🚨 คะแนนอยู่ในระดับสูง ต้องได้รับการดูแลเร่งด่วน';
        } elseif ($latest_score >= 14) {
            $recommendations[] = '💛 คะแนนอยู่ในระดับปานกลาง ควรเฝ้าระวังและดูแลตนเอง';
        }
        
        return $recommendations;
    }

    /**
     * ดึงข้อมูลสำหรับกราฟแนวโน้มขั้นสูง
     */
    public function get_advanced_trend_data($user_id) {
        $assessments = $this->get_user_assessments($user_id);
        
        if (empty($assessments)) {
            return null;
        }
        
        $data = array();
        $assessments = array_reverse($assessments); // เรียงจากเก่าไปใหม่
        
        foreach ($assessments as $assessment) {
            $data[] = array(
                'date' => date('Y-m-d', strtotime($assessment['assessment_date'])),
                'score' => (int)$assessment['total_score'],
                'level' => $assessment['result_level'],
                'formatted_date' => date('d/m/Y', strtotime($assessment['assessment_date']))
            );
        }
        
        return $data;
    }

    /**
     * ดึงคำแนะนำตามระดับความเครียด
     */
    public function get_recommendations_by_level($result_level) {
        $this->db->where('result_level', $result_level);
        $this->db->where('is_active', 1);
        $this->db->order_by('priority', 'ASC');
        $this->db->limit(4); // จำกัดแค่ 4 คำแนะนำ
        $query = $this->db->get('stress_recommendations');
        return $query->result_array();
    }

    /**
     * ดึงคำแนะนำการจัดการความเครียด
     */
    public function get_stress_recommendations($result_level, $total_score = null) {
        $this->db->where('result_level', $result_level);
        $this->db->where('is_active', 1);
        $this->db->order_by('priority', 'ASC');
        $query = $this->db->get('stress_recommendations');
        return $query->result_array();
    }

    /**
     * ดึงเทคนิคการจัดการความเครียด
     */
    public function get_stress_techniques($category = null, $suitable_for_level = null) {
        $this->db->where('is_active', 1);
        
        if ($category) {
            $this->db->where('category', $category);
        }
        
        if ($suitable_for_level) {
            $this->db->where("JSON_CONTAINS(suitable_for_levels, '\"$suitable_for_level\"')", null, false);
        }
        
        $this->db->order_by('category', 'ASC');
        $this->db->order_by('difficulty_level', 'ASC');
        $query = $this->db->get('stress_techniques');
        $results = $query->result_array();
        
        // แปลง JSON fields
        foreach ($results as &$result) {
            if ($result['steps']) {
                $result['steps'] = json_decode($result['steps'], true);
            }
            if ($result['suitable_for_levels']) {
                $result['suitable_for_levels'] = json_decode($result['suitable_for_levels'], true);
            }
        }
        
        return $results;
    }

    /**
     * ดึงเทคนิคตาม ID
     */
    public function get_technique_by_id($id) {
        $this->db->where('id', $id);
        $this->db->where('is_active', 1);
        $query = $this->db->get('stress_techniques');
        $result = $query->row_array();
        
        if ($result) {
            if ($result['steps']) {
                $result['steps'] = json_decode($result['steps'], true);
            }
            if ($result['suitable_for_levels']) {
                $result['suitable_for_levels'] = json_decode($result['suitable_for_levels'], true);
            }
        }
        
        return $result;
    }

    /**
     * ดึงหมวดหมู่เทคนิคทั้งหมด
     */
    public function get_technique_categories() {
        $this->db->select('category, COUNT(*) as count');
        $this->db->from('stress_techniques');
        $this->db->where('is_active', 1);
        $this->db->group_by('category');
        $this->db->order_by('category', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * วิเคราะห์รูปแบบความเครียด
     */
    public function analyze_stress_pattern($user_id) {
        $assessments = $this->get_user_assessments($user_id);
        
        if (count($assessments) < 3) {
            return array(
                'pattern' => 'insufficient_data',
                'description' => 'ข้อมูลไม่เพียงพอสำหรับการวิเคราะห์รูปแบบ'
            );
        }
        
        $scores = array_column($assessments, 'total_score');
        $scores = array_reverse($scores);
        
        // วิเคราะห์รูปแบบ
        $pattern = $this->detect_pattern($scores);
        
        return $pattern;
    }

    /**
     * ตรวจจับรูปแบบความเครียด
     */
    private function detect_pattern($scores) {
        $n = count($scores);
        $high_threshold = 27;
        $moderate_threshold = 14;
        
        $high_count = 0;
        $moderate_count = 0;
        $low_count = 0;
        
        foreach ($scores as $score) {
            if ($score >= $high_threshold) {
                $high_count++;
            } elseif ($score >= $moderate_threshold) {
                $moderate_count++;
            } else {
                $low_count++;
            }
        }
        
        // วิเคราะห์รูปแบบ
        if ($high_count >= $n * 0.7) {
            return array(
                'pattern' => 'chronic_high',
                'description' => 'รูปแบบความเครียดเรื้อรังในระดับสูง',
                'recommendation' => 'ต้องการการจัดการความเครียดอย่างเร่งด่วนและต่อเนื่อง'
            );
        } elseif ($this->is_increasing_pattern($scores)) {
            return array(
                'pattern' => 'increasing',
                'description' => 'รูปแบบความเครียดที่เพิ่มขึ้นอย่างต่อเนื่อง',
                'recommendation' => 'ควรหาสาเหตุและป้องกันไม่ให้ความเครียดเพิ่มขึ้นต่อไป'
            );
        } elseif ($this->is_cyclical_pattern($scores)) {
            return array(
                'pattern' => 'cyclical',
                'description' => 'รูปแบบความเครียดแบบวงจร',
                'recommendation' => 'ควรเตรียมตัวรับมือกับช่วงที่ความเครียดสูง'
            );
        } else {
            return array(
                'pattern' => 'stable',
                'description' => 'รูปแบบความเครียดที่ค่อนข้างเสถียร',
                'recommendation' => 'รักษาวิธีการจัดการความเครียดปัจจุบัน'
            );
        }
    }

    /**
     * ตรวจสอบรูปแบบเพิ่มขึ้น
     */
    private function is_increasing_pattern($scores) {
        $n = count($scores);
        $increasing_count = 0;
        
        for ($i = 1; $i < $n; $i++) {
            if ($scores[$i] > $scores[$i-1]) {
                $increasing_count++;
            }
        }
        
        return $increasing_count >= ($n - 1) * 0.6;
    }

    /**
     * ตรวจสอบรูปแบบวงจร
     */
    private function is_cyclical_pattern($scores) {
        $n = count($scores);
        if ($n < 6) return false;
        
        $peaks = 0;
        $valleys = 0;
        
        for ($i = 1; $i < $n - 1; $i++) {
            if ($scores[$i] > $scores[$i-1] && $scores[$i] > $scores[$i+1]) {
                $peaks++;
            } elseif ($scores[$i] < $scores[$i-1] && $scores[$i] < $scores[$i+1]) {
                $valleys++;
            }
        }
        
        return ($peaks >= 2 && $valleys >= 2);
    }

    /**
     * ดึงสถิติเปรียบเทียบกับ Burnout และ Depression
     */
    public function get_comparative_statistics($user_id) {
        $stats = array();
        
        // สถิติ Stress
        $stress_assessments = $this->get_user_assessments($user_id, 5);
        $stats['stress'] = array(
            'count' => count($stress_assessments),
            'latest_score' => !empty($stress_assessments) ? $stress_assessments[0]['total_score'] : 0,
            'latest_level' => !empty($stress_assessments) ? $stress_assessments[0]['result_level'] : 'unknown',
            'avg_score' => !empty($stress_assessments) ? round(array_sum(array_column($stress_assessments, 'total_score')) / count($stress_assessments), 1) : 0
        );
        
        // สถิติ Burnout (ถ้ามี)
        if ($this->db->table_exists('burnout_assessments')) {
            $this->load->model('Burnout_model');
            $burnout_assessments = $this->Burnout_model->get_user_assessments($user_id, 5);
            $stats['burnout'] = array(
                'count' => count($burnout_assessments),
                'latest_score' => !empty($burnout_assessments) ? $burnout_assessments[0]['total_score'] : 0,
                'latest_level' => !empty($burnout_assessments) ? $burnout_assessments[0]['result_level'] : 'unknown',
                'avg_score' => !empty($burnout_assessments) ? round(array_sum(array_column($burnout_assessments, 'total_score')) / count($burnout_assessments), 1) : 0
            );
        }
        
        // สถิติ Depression (ถ้ามี)
        if ($this->db->table_exists('depression_assessments')) {
            $this->load->model('Depression_model');
            $depression_assessments = $this->Depression_model->get_user_assessments($user_id, 5);
            $stats['depression'] = array(
                'count' => count($depression_assessments),
                'latest_score' => !empty($depression_assessments) ? $depression_assessments[0]['total_score'] : 0,
                'latest_level' => !empty($depression_assessments) ? $depression_assessments[0]['result_level'] : 'unknown',
                'avg_score' => !empty($depression_assessments) ? round(array_sum(array_column($depression_assessments, 'total_score')) / count($depression_assessments), 1) : 0
            );
        }
        
        return $stats;
    }

    /**
     * ประเมินความเสี่ยงรวม
     */
    public function assess_overall_risk($user_id) {
        $comparative_stats = $this->get_comparative_statistics($user_id);
        
        $risk_score = 0;
        $risk_factors = array();
        
        // ประเมินจาก Stress
        if (isset($comparative_stats['stress'])) {
            $stress_level = $comparative_stats['stress']['latest_level'];
            if ($stress_level === 'high') {
                $risk_score += 3;
                $risk_factors[] = 'ความเครียดระดับสูง';
            } elseif ($stress_level === 'moderate') {
                $risk_score += 2;
                $risk_factors[] = 'ความเครียดระดับปานกลาง';
            }
        }
        
        // ประเมินจาก Burnout
        if (isset($comparative_stats['burnout'])) {
            $burnout_level = $comparative_stats['burnout']['latest_level'];
            if (in_array($burnout_level, array('high', 'severe'))) {
                $risk_score += 3;
                $risk_factors[] = 'ภาวะหมดไฟระดับสูง';
            } elseif ($burnout_level === 'moderate') {
                $risk_score += 2;
                $risk_factors[] = 'ภาวะหมดไฟระดับปานกลาง';
            }
        }
        
        // ประเมินจาก Depression
        if (isset($comparative_stats['depression'])) {
            $depression_level = $comparative_stats['depression']['latest_level'];
            if (in_array($depression_level, array('moderately_severe', 'severe'))) {
                $risk_score += 3;
                $risk_factors[] = 'ภาวะซึมเศร้าระดับรุนแรง';
            } elseif (in_array($depression_level, array('mild', 'moderate'))) {
                $risk_score += 2;
                $risk_factors[] = 'ภาวะซึมเศร้าระดับเล็กน้อย-ปานกลาง';
            }
        }
        
        // กำหนดระดับความเสี่ยงรวม
        if ($risk_score >= 6) {
            $overall_risk = 'high';
            $risk_description = 'ความเสี่ยงสูง - ต้องการการดูแลเร่งด่วน';
        } elseif ($risk_score >= 3) {
            $overall_risk = 'moderate';
            $risk_description = 'ความเสี่ยงปานกลาง - ควรเฝ้าระวังและดูแล';
        } else {
            $overall_risk = 'low';
            $risk_description = 'ความเสี่ยงต่ำ - รักษาสภาพปัจจุบัน';
        }
        
        return array(
            'risk_level' => $overall_risk,
            'risk_score' => $risk_score,
            'risk_description' => $risk_description,
            'risk_factors' => $risk_factors,
            'recommendations' => $this->get_integrated_recommendations($overall_risk, $risk_factors)
        );
    }

    /**
     * คำแนะนำแบบบูรณาการ
     */
    private function get_integrated_recommendations($risk_level, $risk_factors) {
        $recommendations = array();
        
        switch ($risk_level) {
            case 'high':
                $recommendations[] = '🚨 ควรปรึกษาผู้เชี่ยวชาญด้านสุขภาพจิตโดยเร็วที่สุด';
                $recommendations[] = '📞 พิจารณาติดต่อสายด่วนสุขภาพจิต 1323';
                $recommendations[] = '🏥 อาจต้องการการรักษาแบบผู้ป่วยนอกหรือในบางกรณี';
                break;
                
            case 'moderate':
                $recommendations[] = '⚠️ ควรปรึกษาผู้เชี่ยวชาญด้านสุขภาพจิต';
                $recommendations[] = '🔄 ทบทวนและปรับเปลี่ยนวิธีการจัดการความเครียด';
                $recommendations[] = '👥 ขอความช่วยเหลือจากครอบครัวและเพื่อน';
                break;
                
            case 'low':
                $recommendations[] = '✅ รักษาวิธีการดูแลสุขภาพจิตปัจจุบัน';
                $recommendations[] = '🎯 ทำแบบประเมินเป็นประจำเพื่อติดตาม';
                $recommendations[] = '💪 เสริมสร้างทักษะการจัดการความเครียด';
                break;
        }
        
        return $recommendations;
    }
}

