<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Burnout_model
 * จัดการข้อมูลระบบแบบประเมินภาวะหมดไฟ
 */
class Burnout_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงคำถามทั้งหมด
     */
    public function get_all_questions() {
        $this->db->order_by('question_number', 'ASC');
        $query = $this->db->get('burnout_questions');
        return $query->result_array();
    }

    /**
     * ดึงคำถามตาม ID
     */
    public function get_question_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('burnout_questions');
        return $query->row_array();
    }

    /**
     * ดึงเกณฑ์การประเมินผลตามคะแนน
     */
    public function get_result_by_score($score) {
        $this->db->where('min_score <=', $score);
        $this->db->where('max_score >=', $score);
        $query = $this->db->get('burnout_results');
        return $query->row_array();
    }

    /**
     * ดึงเกณฑ์การประเมินผลทั้งหมด
     */
    public function get_all_results() {
        $this->db->order_by('min_score', 'ASC');
        $query = $this->db->get('burnout_results');
        return $query->result_array();
    }

    /**
     * บันทึกผลการประเมิน
     */
    public function save_assessment($data) {
        if ($this->db->insert('burnout_assessments', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * ดึงประวัติการประเมินของผู้ใช้
     */
    public function get_user_assessments($user_id, $limit = null) {
        $this->db->select('ba.*, u.fname_th, u.lname_th');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->where('ba.user_id', $user_id);
        $this->db->order_by('ba.assessment_date', 'DESC');
        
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
        $this->db->select('ba.*, u.fname_th, u.lname_th, u.email');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->where('ba.id', $assessment_id);
        
        if ($user_id) {
            $this->db->where('ba.user_id', $user_id);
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
        return $this->db->count_all('burnout_assessments');
    }

    /**
     * นับจำนวนการประเมินของผู้ใช้
     */
    public function count_user_assessments($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('burnout_assessments');
    }

    /**
     * สถิติการประเมินตามระดับ
     */
    public function get_statistics_by_level() {
        $this->db->select('result_level, COUNT(*) as count, result_text');
        $this->db->from('burnout_assessments ba');
        $this->db->join('burnout_results br', 'ba.result_level = br.result_level', 'left');
        $this->db->group_by('result_level');
        $this->db->order_by('count', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * การประเมินล่าสุด
     */
    public function get_recent_assessments($limit = 10) {
        $this->db->select('ba.*, u.fname_th, u.lname_th, d.name as department_name');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('ba.assessment_date', 'DESC');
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
        $this->db->from('burnout_assessments');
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
        $this->db->select('d.name as department_name, COUNT(*) as count, ba.result_level');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->group_by(['d.id', 'ba.result_level']);
        $this->db->order_by('d.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ค่าเฉลี่ยคะแนนตามหน่วยงาน
     */
    public function get_average_score_by_department() {
        $this->db->select('d.name as department_name, AVG(ba.total_score) as avg_score, COUNT(*) as count');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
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
        $this->db->select('ba.*, u.fname_th, u.lname_th, u.email, d.name as department_name');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('ba.assessment_date', 'DESC');
        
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
        $this->db->select('ba.*, u.fname_th, u.lname_th, u.email, d.name as department_name');
        $this->db->from('burnout_assessments ba');
        $this->db->join('users u', 'ba.user_id = u.id', 'left');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        
        $this->db->group_start();
        $this->db->like('u.fname_th', $search_term);
        $this->db->or_like('u.lname_th', $search_term);
        $this->db->or_like('u.email', $search_term);
        $this->db->or_like('d.name', $search_term);
        $this->db->or_like('ba.result_level', $search_term);
        $this->db->group_end();
        
        $this->db->order_by('ba.assessment_date', 'DESC');
        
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
        return $this->db->delete('burnout_assessments');
    }

    /**
     * อัปเดตคำถาม
     */
    public function update_question($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('burnout_questions', $data);
    }

    /**
     * อัปเดตเกณฑ์การประเมิน
     */
    public function update_result($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('burnout_results', $data);
    }

    /**
     * ดึงสถิติสำหรับ Dashboard
     */
    public function get_dashboard_statistics() {
        $stats = [];
        
        // จำนวนการประเมินทั้งหมด
        $stats['total_assessments'] = $this->count_total_assessments();
        
        // จำนวนการประเมินในเดือนนี้
        $this->db->where('MONTH(assessment_date)', date('m'));
        $this->db->where('YEAR(assessment_date)', date('Y'));
        $stats['monthly_assessments'] = $this->db->count_all_results('burnout_assessments');
        
        // จำนวนผู้ใช้ที่มีความเสี่ยงสูง
        $this->db->where_in('result_level', ['high', 'severe']);
        $stats['high_risk_users'] = $this->db->count_all_results('burnout_assessments');
        
        // ค่าเฉลี่ยคะแนนทั้งหมด
        $this->db->select('AVG(total_score) as avg_score');
        $query = $this->db->get('burnout_assessments');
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
            return [
                'trend' => 'insufficient_data',
                'trend_text' => 'ข้อมูลไม่เพียงพอสำหรับการวิเคราะห์แนวโน้ม',
                'recommendation' => 'ทำแบบประเมินอย่างสม่ำเสมอเพื่อติดตามแนวโน้ม'
            ];
        }
        
        $scores = array_column($assessments, 'total_score');
        $scores = array_reverse($scores); // เรียงจากเก่าไปใหม่
        
        // คำนวณแนวโน้ม
        $trend_analysis = $this->calculate_trend($scores);
        
        // วิเคราะห์ความแปรปรวน
        $variance_analysis = $this->calculate_variance($scores);
        
        // คำแนะนำตามแนวโน้ม
        $recommendation = $this->get_trend_recommendation($trend_analysis, $variance_analysis, end($scores));
        
        return [
            'trend' => $trend_analysis['trend'],
            'trend_text' => $trend_analysis['trend_text'],
            'trend_percentage' => $trend_analysis['percentage'],
            'variance' => $variance_analysis,
            'recommendation' => $recommendation,
            'latest_score' => end($scores),
            'previous_score' => $scores[count($scores) - 2],
            'score_change' => end($scores) - $scores[count($scores) - 2],
            'assessment_count' => count($assessments)
        ];
    }

    /**
     * คำนวณแนวโน้มคะแนน
     */
    private function calculate_trend($scores) {
        $n = count($scores);
        if ($n < 2) return ['trend' => 'insufficient_data', 'trend_text' => 'ข้อมูลไม่เพียงพอ', 'percentage' => 0];
        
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
        if ($slope > 1) {
            $trend = 'increasing';
            $trend_text = 'แนวโน้มเพิ่มขึ้น (เสี่ยงมากขึ้น)';
        } elseif ($slope < -1) {
            $trend = 'decreasing';
            $trend_text = 'แนวโน้มลดลง (ดีขึ้น)';
        } else {
            $trend = 'stable';
            $trend_text = 'แนวโน้มคงที่';
        }
        
        return [
            'trend' => $trend,
            'trend_text' => $trend_text,
            'slope' => $slope,
            'percentage' => round($percentage, 1)
        ];
    }

    /**
     * คำนวณความแปรปรวนของคะแนน
     */
    private function calculate_variance($scores) {
        $n = count($scores);
        if ($n < 2) return ['variance' => 0, 'stability' => 'unknown'];
        
        $mean = array_sum($scores) / $n;
        $variance = 0;
        
        foreach ($scores as $score) {
            $variance += pow($score - $mean, 2);
        }
        $variance = $variance / $n;
        $std_dev = sqrt($variance);
        
        // กำหนดระดับความเสถียร
        if ($std_dev < 3) {
            $stability = 'stable';
            $stability_text = 'คะแนนมีความเสถียร';
        } elseif ($std_dev < 6) {
            $stability = 'moderate';
            $stability_text = 'คะแนนมีความผันแปรปานกลาง';
        } else {
            $stability = 'unstable';
            $stability_text = 'คะแนนมีความผันแปรสูง';
        }
        
        return [
            'variance' => round($variance, 2),
            'std_dev' => round($std_dev, 2),
            'stability' => $stability,
            'stability_text' => $stability_text,
            'mean' => round($mean, 1)
        ];
    }

    /**
     * ให้คำแนะนำตามแนวโน้ม
     */
    private function get_trend_recommendation($trend_analysis, $variance_analysis, $latest_score) {
        $recommendations = [];
        
        // คำแนะนำตามแนวโน้ม
        switch ($trend_analysis['trend']) {
            case 'increasing':
                $recommendations[] = '⚠️ คะแนนมีแนวโน้มเพิ่มขึ้น แสดงว่าภาวะหมดไฟกำลังรุนแรงขึ้น';
                $recommendations[] = '🔴 ควรปรึกษาผู้เชี่ยวชาญด้านสุขภาพจิตโดยเร็ว';
                $recommendations[] = '💡 ลองปรับเปลี่ยนวิธีการทำงานและหาวิธีจัดการความเครียด';
                break;
                
            case 'decreasing':
                $recommendations[] = '✅ คะแนนมีแนวโน้มลดลง แสดงว่าสภาพจิตใจดีขึ้น';
                $recommendations[] = '👍 สิ่งที่คุณทำอยู่ให้ผลดี ควรทำต่อไป';
                $recommendations[] = '🎯 รักษาสมดุลชีวิตและการทำงานให้คงอยู่';
                break;
                
            case 'stable':
                if ($latest_score > 50) {
                    $recommendations[] = '⚡ คะแนนคงที่ในระดับสูง ต้องให้ความสำคัญ';
                    $recommendations[] = '🔍 ควรหาสาเหตุและแก้ไขปัญหาที่ทำให้เกิดภาวะหมดไฟ';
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
        if ($latest_score >= 61) {
            $recommendations[] = '🚨 คะแนนอยู่ในระดับรุนแรง ต้องได้รับการดูแลเร่งด่วน';
        } elseif ($latest_score >= 51) {
            $recommendations[] = '⚠️ คะแนนอยู่ในระดับสูง ควรปรึกษาผู้เชี่ยวชาญ';
        } elseif ($latest_score >= 36) {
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
        
        $data = [];
        $assessments = array_reverse($assessments); // เรียงจากเก่าไปใหม่
        
        foreach ($assessments as $index => $assessment) {
            $data[] = [
                'date' => $assessment['assessment_date'],
                'score' => $assessment['total_score'],
                'level' => $assessment['result_level'],
                'assessment_number' => $index + 1
            ];
        }
        
        return $data;
    }

    /**
     * ดึงคำแนะนำการฟื้นฟูตามระดับความเสี่ยง
     */
    public function get_recovery_recommendations($result_level, $score) {
        $recommendations = [];
        
        switch ($result_level) {
            case 'normal':
                $recommendations = [
                    'title' => 'การดูแลเพื่อป้องกัน',
                    'icon' => '🌟',
                    'color' => 'success',
                    'items' => [
                        'รักษาสมดุลระหว่างการทำงานและชีวิตส่วนตัว',
                        'ออกกำลังกายสม่ำเสมออย่างน้อยสัปดาห์ละ 3 ครั้ง',
                        'นอนหลับให้เพียงพอ 7-8 ชั่วโมงต่อวัน',
                        'ทำกิจกรรมที่ชื่นชอบเพื่อผ่อนคลาย',
                        'สร้างความสัมพันธ์ที่ดีกับเพื่อนร่วมงาน'
                    ]
                ];
                break;
                
            case 'mild':
                $recommendations = [
                    'title' => 'การดูแลเบื้องต้น',
                    'icon' => '💛',
                    'color' => 'warning',
                    'items' => [
                        'ทบทวนภาระงานและจัดลำดับความสำคัญ',
                        'เรียนรู้เทคนิคการจัดการความเครียด',
                        'หาเวลาพักผ่อนระหว่างการทำงาน',
                        'พูดคุยกับผู้บังคับบัญชาเกี่ยวกับภาระงาน',
                        'ฝึกสมาธิหรือการหายใจลึกๆ'
                    ]
                ];
                break;
                
            case 'moderate':
                $recommendations = [
                    'title' => 'การดูแลระดับกลาง',
                    'icon' => '🧡',
                    'color' => 'info',
                    'items' => [
                        'ปรึกษาผู้เชี่ยวชาญด้านสุขภาพจิต',
                        'พิจารณาการปรับเปลี่ยนสภาพแวดล้อมการทำงาน',
                        'เข้าร่วมกิจกรรมกลุมสนับสนุน',
                        'ลาพักผ่อนเมื่อจำเป็น',
                        'ฝึกเทคนิคการผ่อนคลายกล้ามเนื้อ'
                    ]
                ];
                break;
                
            case 'high':
                $recommendations = [
                    'title' => 'การดูแลเร่งด่วน',
                    'icon' => '🔴',
                    'color' => 'danger',
                    'items' => [
                        'ปรึกษาแพทย์หรือนักจิตวิทยาโดยเร็ว',
                        'พิจารณาการลาพักรักษา',
                        'หลีกเลี่ยงการทำงานล่วงเวลา',
                        'ขอความช่วยเหลือจากครอบครัวและเพื่อน',
                        'เข้าร่วมโปรแกรมการฟื้นฟูสุขภาพจิต'
                    ]
                ];
                break;
                
            case 'severe':
                $recommendations = [
                    'title' => 'การดูแลเร่งด่วนมาก',
                    'icon' => '🚨',
                    'color' => 'dark',
                    'items' => [
                        'ติดต่อแพทย์ผู้เชี่ยวชาญทันที',
                        'พิจารณาการหยุดงานชั่วคราว',
                        'ขอความช่วยเหลือจากระบบสนับสนุนทันที',
                        'เข้ารับการรักษาแบบเข้มข้น',
                        'มีผู้ดูแลใกล้ชิดตลอดเวลา'
                    ]
                ];
                break;
        }
        
        return $recommendations;
    }

    /**
     * ดึงเทคนิคการฟื้นฟูตามประเภท
     */
    public function get_recovery_techniques() {
        return [
            'relaxation' => [
                'title' => 'เทคนิคการผ่อนคลาย',
                'icon' => '🧘‍♀️',
                'techniques' => [
                    'การหายใจลึก (Deep Breathing)',
                    'การผ่อนคลายกล้ามเนื้อ (Progressive Muscle Relaxation)',
                    'การทำสมาธิ (Meditation)',
                    'การฟังเพลงเบาๆ',
                    'การอ่านหนังสือ'
                ]
            ],
            'physical' => [
                'title' => 'กิจกรรมทางกาย',
                'icon' => '🏃‍♀️',
                'techniques' => [
                    'การเดินเร็ว 30 นาทีต่อวัน',
                    'การยืดเหยียดกล้ามเนื้อ',
                    'การว่ายน้ำ',
                    'การเล่นโยคะ',
                    'การปั่นจักรยาน'
                ]
            ],
            'social' => [
                'title' => 'กิจกรรมทางสังคม',
                'icon' => '👥',
                'techniques' => [
                    'การพูดคุยกับเพื่อนสนิท',
                    'การเข้าร่วมกิจกรรมกลุ่ม',
                    'การทำงานอาสาสมัคร',
                    'การเข้าร่วมชุมชน',
                    'การสร้างเครือข่ายสนับสนุน'
                ]
            ],
            'lifestyle' => [
                'title' => 'การปรับเปลี่ยนวิถีชีวิต',
                'icon' => '🌱',
                'techniques' => [
                    'การจัดตารางเวลาที่สมดุล',
                    'การกินอาหารที่มีประโยชน์',
                    'การนอนหลับให้เพียงพอ',
                    'การลดการใช้สื่อสังคมออนไลน์',
                    'การหาเวลาทำกิจกรรมที่ชื่นชอบ'
                ]
            ]
        ];
    }
}

