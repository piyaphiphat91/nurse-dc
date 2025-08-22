<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Service Stats Model
 * 
 * Model สำหรับจัดการข้อมูลสถิติการให้บริการรายวัน
 * 
 * @package    CodeIgniter
 * @subpackage Models
 * @category   Service Statistics
 * @author     Manus AI Assistant
 * @version    1.0
 */
class Service_stats_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ตรวจสอบว่ามีข้อมูลของหน่วยงานในวันที่กำหนดแล้วหรือไม่
     * 
     * @param int $department_id ID หน่วยงาน
     * @param string $record_date วันที่บันทึก (YYYY-MM-DD)
     * @return bool true หากมีข้อมูลแล้ว
     */
    public function check_existing_record($department_id, $record_date) {
        $this->db->where('department_id', $department_id);
        $this->db->where('record_date', $record_date);
        $query = $this->db->get('daily_service_stats');
        
        return $query->num_rows() > 0;
    }

    /**
     * บันทึกข้อมูลสถิติรายวัน
     * 
     * @param array $data ข้อมูลที่จะบันทึก
     * @return array ผลการบันทึก
     */
    public function create_daily_record($data) {
        // ตรวจสอบข้อมูลซ้ำก่อนบันทึก
        if ($this->check_existing_record($data['department_id'], $data['record_date'])) {
            return array(
                'success' => false,
                'message' => 'ข้อมูลของหน่วยงานนี้ในวันที่ ' . $this->format_thai_date($data['record_date']) . ' มีอยู่แล้ว',
                'error_code' => 'DUPLICATE_RECORD'
            );
        }

        // เตรียมข้อมูลสำหรับบันทึก
        $insert_data = array(
            'department_id' => $data['department_id'],
            'record_date' => $data['record_date'],
            'target_beds' => isset($data['target_beds']) ? (int)$data['target_beds'] : 0,
            
            // ยอดรายวัน
            'current_total' => isset($data['current_total']) ? (int)$data['current_total'] : 0,
            'opd_online' => isset($data['opd_online']) ? (int)$data['opd_online'] : 0,
            'ipd_online' => isset($data['ipd_online']) ? (int)$data['ipd_online'] : 0,
            'opd_onsite' => isset($data['opd_onsite']) ? (int)$data['opd_onsite'] : 0,
            'ipd_onsite' => isset($data['ipd_onsite']) ? (int)$data['ipd_onsite'] : 0,
            
            // จำแนกประเภทผู้ป่วย
            'type_4a' => isset($data['type_4a']) ? (int)$data['type_4a'] : 0,
            'type_3a' => isset($data['type_3a']) ? (int)$data['type_3a'] : 0,
            'type_3b' => isset($data['type_3b']) ? (int)$data['type_3b'] : 0,
            'type_2a' => isset($data['type_2a']) ? (int)$data['type_2a'] : 0,
            'type_2b' => isset($data['type_2b']) ? (int)$data['type_2b'] : 0,
            'type_2c' => isset($data['type_2c']) ? (int)$data['type_2c'] : 0,
            'type_1a' => isset($data['type_1a']) ? (int)$data['type_1a'] : 0,
            'type_1b' => isset($data['type_1b']) ? (int)$data['type_1b'] : 0,
            'type_1c' => isset($data['type_1c']) ? (int)$data['type_1c'] : 0,
            'type_1d' => isset($data['type_1d']) ? (int)$data['type_1d'] : 0,
            'admit_first' => isset($data['admit_first']) ? (int)$data['admit_first'] : 0,
            'admit_second' => isset($data['admit_second']) ? (int)$data['admit_second'] : 0,
            'discharge_missing' => isset($data['discharge_missing']) ? (int)$data['discharge_missing'] : 0,
            'discharge_system' => isset($data['discharge_system']) ? (int)$data['discharge_system'] : 0,
            'discharge_prevention' => isset($data['discharge_prevention']) ? (int)$data['discharge_prevention'] : 0,
            
            // ส่งสหวิชาชีพ
            'physiotherapy' => isset($data['physiotherapy']) ? (int)$data['physiotherapy'] : 0,
            'occupational_therapy' => isset($data['occupational_therapy']) ? (int)$data['occupational_therapy'] : 0,
            'speech_therapy' => isset($data['speech_therapy']) ? (int)$data['speech_therapy'] : 0,
            'psychology' => isset($data['psychology']) ? (int)$data['psychology'] : 0,
            'social_work' => isset($data['social_work']) ? (int)$data['social_work'] : 0,
            'special_education' => isset($data['special_education']) ? (int)$data['special_education'] : 0,
            'art_therapy' => isset($data['art_therapy']) ? (int)$data['art_therapy'] : 0,
            'dentistry' => isset($data['dentistry']) ? (int)$data['dentistry'] : 0,
            'other_services' => isset($data['other_services']) ? trim($data['other_services']) : '',
            
            // จำนวนบุคลากร
            'rn_count' => isset($data['rn_count']) ? (int)$data['rn_count'] : 0,
            'pn_count' => isset($data['pn_count']) ? (int)$data['pn_count'] : 0,
            'visitors_count' => isset($data['visitors_count']) ? (int)$data['visitors_count'] : 0,
            'students_count' => isset($data['students_count']) ? (int)$data['students_count'] : 0,
            
            'created_by' => $data['created_by'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        // บันทึกข้อมูล
        if ($this->db->insert('daily_service_stats', $insert_data)) {
            $insert_id = $this->db->insert_id();
            
            return array(
                'success' => true,
                'message' => 'บันทึกข้อมูลสำเร็จ',
                'id' => $insert_id,
                'record_date' => $this->format_thai_date($data['record_date'])
            );
        } else {
            // ใช้วิธีที่รองรับ CodeIgniter เวอร์ชันเก่า
            $error_message = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
            if (method_exists($this->db, '_error_message') && $this->db->_error_message()) {
                $error_message .= ': ' . $this->db->_error_message();
            } elseif (method_exists($this->db, 'error') && $this->db->error()) {
                $db_error = $this->db->error();
                if (is_array($db_error) && isset($db_error['message'])) {
                    $error_message .= ': ' . $db_error['message'];
                }
            }
            
            return array(
                'success' => false,
                'message' => $error_message,
                'error_code' => 'DATABASE_ERROR'
            );
        }
    }

    /**
     * ดึงข้อมูลสถิติรายวันตาม ID
     * 
     * @param int $id ID ของข้อมูล
     * @return array|null ข้อมูลสถิติ
     */
    public function get_daily_record_by_id($id) {
        $this->db->select('dss.*, d.name as department_name, u.fname_th, u.lname_th');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        $this->db->join('users u', 'dss.created_by = u.id', 'left');
        $this->db->where('dss.id', $id);
        
        $query = $this->db->get();
        $result = $query->row_array();
        
        if ($result) {
            // โหลด Encryption library
            $this->load->library('Encryption_lib');
            
            // ถอดรหัสข้อมูลผู้ใช้
            if (!empty($result['fname_th'])) {
                $result['fname_th'] = $this->encryption_lib->decrypt($result['fname_th']);
            }
            if (!empty($result['lname_th'])) {
                $result['lname_th'] = $this->encryption_lib->decrypt($result['lname_th']);
            }
            
            // สร้าง created_by_name จากชื่อที่ถอดรหัสแล้ว
            $fname = !empty($result['fname_th']) ? $result['fname_th'] : '';
            $lname = !empty($result['lname_th']) ? $result['lname_th'] : '';
            $result['created_by_name'] = trim($fname . ' ' . $lname);
            
            // ถ้าไม่มีชื่อ ให้แสดง "ไม่ระบุ"
            if (empty($result['created_by_name'])) {
                $result['created_by_name'] = 'ไม่ระบุ';
            }
        }
        
        return $result;
    }

    /**
     * ดึงข้อมูลสถิติรายวันของหน่วยงาน
     * 
     * @param int $department_id ID หน่วยงาน
     * @param int $limit จำนวนข้อมูลที่ต้องการ
     * @param int $offset ตำแหน่งเริ่มต้น
     * @return array ข้อมูลสถิติ
     */
    public function get_department_records($department_id, $limit = 20, $offset = 0) {
        $this->db->select('dss.*, d.name as department_name');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        $this->db->where('dss.department_id', $department_id);
        $this->db->order_by('dss.record_date', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ดึงข้อมูลสถิติรายวันตามช่วงวันที่
     * 
     * @param int $department_id ID หน่วยงาน
     * @param string $start_date วันที่เริ่มต้น
     * @param string $end_date วันที่สิ้นสุด
     * @return array ข้อมูลสถิติ
     */
    public function get_records_by_date_range($department_id, $start_date, $end_date) {
        $this->db->select('dss.*, d.name as department_name');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        $this->db->where('dss.department_id', $department_id);
        $this->db->where('dss.record_date >=', $start_date);
        $this->db->where('dss.record_date <=', $end_date);
        $this->db->order_by('dss.record_date', 'DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * อัปเดตข้อมูลสถิติรายวัน
     * 
     * @param int $id ID ของข้อมูล
     * @param array $data ข้อมูลที่จะอัปเดต
     * @return array ผลการอัปเดต
     */
    public function update_daily_record($id, $data) {
        // ตรวจสอบว่าข้อมูลมีอยู่จริง
        $existing = $this->get_daily_record_by_id($id);
        if (!$existing) {
            return array(
                'success' => false,
                'message' => 'ไม่พบข้อมูลที่ต้องการแก้ไข',
                'error_code' => 'RECORD_NOT_FOUND'
            );
        }

        // เตรียมข้อมูลสำหรับอัปเดต
        $update_data = array(
            'target_beds' => isset($data['target_beds']) ? (int)$data['target_beds'] : $existing['target_beds'],
            
            // ยอดรายวัน
            'current_total' => isset($data['current_total']) ? (int)$data['current_total'] : $existing['current_total'],
            'opd_online' => isset($data['opd_online']) ? (int)$data['opd_online'] : $existing['opd_online'],
            'ipd_online' => isset($data['ipd_online']) ? (int)$data['ipd_online'] : $existing['ipd_online'],
            'opd_onsite' => isset($data['opd_onsite']) ? (int)$data['opd_onsite'] : $existing['opd_onsite'],
            'ipd_onsite' => isset($data['ipd_onsite']) ? (int)$data['ipd_onsite'] : $existing['ipd_onsite'],
            
            // จำแนกประเภท
            'type_4a' => isset($data['type_4a']) ? (int)$data['type_4a'] : $existing['type_4a'],
            'type_3a' => isset($data['type_3a']) ? (int)$data['type_3a'] : $existing['type_3a'],
            'type_3b' => isset($data['type_3b']) ? (int)$data['type_3b'] : $existing['type_3b'],
            'type_2a' => isset($data['type_2a']) ? (int)$data['type_2a'] : $existing['type_2a'],
            'type_2b' => isset($data['type_2b']) ? (int)$data['type_2b'] : $existing['type_2b'],
            'type_2c' => isset($data['type_2c']) ? (int)$data['type_2c'] : $existing['type_2c'],
            'type_1a' => isset($data['type_1a']) ? (int)$data['type_1a'] : $existing['type_1a'],
            'type_1b' => isset($data['type_1b']) ? (int)$data['type_1b'] : $existing['type_1b'],
            'type_1c' => isset($data['type_1c']) ? (int)$data['type_1c'] : $existing['type_1c'],
            'type_1d' => isset($data['type_1d']) ? (int)$data['type_1d'] : $existing['type_1d'],
            'admit_first' => isset($data['admit_first']) ? (int)$data['admit_first'] : $existing['admit_first'],
            'admit_second' => isset($data['admit_second']) ? (int)$data['admit_second'] : $existing['admit_second'],
            'discharge_missing' => isset($data['discharge_missing']) ? (int)$data['discharge_missing'] : $existing['discharge_missing'],
            'discharge_system' => isset($data['discharge_system']) ? (int)$data['discharge_system'] : $existing['discharge_system'],
            'discharge_prevention' => isset($data['discharge_prevention']) ? (int)$data['discharge_prevention'] : $existing['discharge_prevention'],
            
            // ส่งสหวิชาชีพ
            'physiotherapy' => isset($data['physiotherapy']) ? (int)$data['physiotherapy'] : $existing['physiotherapy'],
            'occupational_therapy' => isset($data['occupational_therapy']) ? (int)$data['occupational_therapy'] : $existing['occupational_therapy'],
            'speech_therapy' => isset($data['speech_therapy']) ? (int)$data['speech_therapy'] : $existing['speech_therapy'],
            'psychology' => isset($data['psychology']) ? (int)$data['psychology'] : $existing['psychology'],
            'social_work' => isset($data['social_work']) ? (int)$data['social_work'] : $existing['social_work'],
            'special_education' => isset($data['special_education']) ? (int)$data['special_education'] : $existing['special_education'],
            'art_therapy' => isset($data['art_therapy']) ? (int)$data['art_therapy'] : $existing['art_therapy'],
            'dentistry' => isset($data['dentistry']) ? (int)$data['dentistry'] : $existing['dentistry'],
            'other_services' => isset($data['other_services']) ? trim($data['other_services']) : $existing['other_services'],
            
            // จำนวนบุคลากร
            'rn_count' => isset($data['rn_count']) ? (int)$data['rn_count'] : $existing['rn_count'],
            'pn_count' => isset($data['pn_count']) ? (int)$data['pn_count'] : $existing['pn_count'],
            'visitors_count' => isset($data['visitors_count']) ? (int)$data['visitors_count'] : $existing['visitors_count'],
            'students_count' => isset($data['students_count']) ? (int)$data['students_count'] : $existing['students_count'],
            
            'updated_at' => date('Y-m-d H:i:s')
        );

        // อัปเดตข้อมูล
        $this->db->where('id', $id);
        if ($this->db->update('daily_service_stats', $update_data)) {
            return array(
                'success' => true,
                'message' => 'อัปเดตข้อมูลสำเร็จ',
                'id' => $id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล: ' . $this->db->error()['message'],
                'error_code' => 'DATABASE_ERROR'
            );
        }
    }

    /**
     * ลบข้อมูลสถิติรายวัน
     * 
     * @param int $id ID ของข้อมูล
     * @return array ผลการลบ
     */
    public function delete_daily_record($id) {
        // ตรวจสอบว่าข้อมูลมีอยู่จริง
        $existing = $this->get_daily_record_by_id($id);
        if (!$existing) {
            return array(
                'success' => false,
                'message' => 'ไม่พบข้อมูลที่ต้องการลบ',
                'error_code' => 'RECORD_NOT_FOUND'
            );
        }

        $this->db->where('id', $id);
        if ($this->db->delete('daily_service_stats')) {
            return array(
                'success' => true,
                'message' => 'ลบข้อมูลสำเร็จ',
                'id' => $id
            );
        } else {
            return array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล: ' . $this->db->error()['message'],
                'error_code' => 'DATABASE_ERROR'
            );
        }
    }

    /**
     * นับจำนวนข้อมูลของหน่วยงาน
     * 
     * @param int $department_id ID หน่วยงาน
     * @return int จำนวนข้อมูล
     */
    public function count_department_records($department_id) {
        $this->db->where('department_id', $department_id);
        return $this->db->count_all_results('daily_service_stats');
    }

    /**
     * ดึงข้อมูลสรุปรายเดือน
     * 
     * @param int $department_id ID หน่วยงาน
     * @param int $year ปี
     * @param int $month เดือน
     * @return array ข้อมูลสรุป
     */
    public function get_monthly_summary($department_id, $year, $month) {
        $this->db->select('
            COUNT(*) as total_records,
            AVG(target_beds) as avg_target_beds,
            AVG(current_total) as avg_current_total,
            SUM(opd_online + opd_onsite) as total_opd,
            SUM(ipd_online + ipd_onsite) as total_ipd,
            SUM(admit_first + admit_second) as total_admits,
            SUM(discharge_missing + discharge_system + discharge_prevention) as total_discharges,
            AVG(rn_count + pn_count) as avg_staff_count
        ');
        $this->db->from('daily_service_stats');
        $this->db->where('department_id', $department_id);
        $this->db->where('YEAR(record_date)', $year);
        $this->db->where('MONTH(record_date)', $month);
        
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * ตรวจสอบสิทธิ์การเข้าถึงข้อมูล
     * 
     * @param int $user_id ID ผู้ใช้
     * @param int $department_id ID หน่วยงาน
     * @return bool true หากมีสิทธิ์
     */
    public function check_access_permission($user_id, $department_id) {
        // โหลด User model เพื่อตรวจสอบข้อมูลผู้ใช้
        $this->load->model('User_model');
        $user = $this->User_model->get_by_id($user_id);
        
        if (!$user) {
            return false;
        }
        
        // Admin สามารถเข้าถึงได้ทุกหน่วยงาน
        if ($user['role'] === 'admin') {
            return true;
        }
        
        // ผู้ใช้ทั่วไปสามารถเข้าถึงได้เฉพาะหน่วยงานของตนเอง
        return ($user['depart_id'] == $department_id);
    }

    /**
     * ดึงข้อมูลทั้งหมดสำหรับหน้า history
     * 
     * @param int $department_id ID หน่วยงาน (null สำหรับ admin ดูทุกหน่วยงาน)
     * @param int $limit จำนวนข้อมูลต่อหน้า
     * @param int $offset ตำแหน่งเริ่มต้น
     * @param array $filters ตัวกรองข้อมูล
     * @return array ข้อมูลสถิติ
     */
    public function get_all_records($department_id = null, $limit = 20, $offset = 0, $filters = array()) {
        $this->db->select('dss.*, d.name as department_name, 
                          u.fname_th, u.lname_th');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        $this->db->join('users u', 'dss.created_by = u.id', 'left');
        
        // กรองตามหน่วยงาน
        if ($department_id !== null) {
            $this->db->where('dss.department_id', $department_id);
        }
        
        // กรองตามวันที่
        if (!empty($filters['date_from'])) {
            $this->db->where('dss.record_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('dss.record_date <=', $filters['date_to']);
        }
        
        // กรองตามหน่วยงาน (สำหรับ admin)
        if (!empty($filters['department_id'])) {
            $this->db->where('dss.department_id', $filters['department_id']);
        }
        
        $this->db->order_by('dss.record_date', 'DESC');
        $this->db->order_by('dss.id', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        // โหลด Encryption library
        $this->load->library('Encryption_lib');
        
        // ถอดรหัสข้อมูลผู้ใช้
        foreach ($results as &$record) {
            if (!empty($record['fname_th'])) {
                $record['fname_th'] = $this->encryption_lib->decrypt($record['fname_th']);
            }
            if (!empty($record['lname_th'])) {
                $record['lname_th'] = $this->encryption_lib->decrypt($record['lname_th']);
            }
            
            // สร้าง created_by_name จากชื่อที่ถอดรหัสแล้ว
            $fname = !empty($record['fname_th']) ? $record['fname_th'] : '';
            $lname = !empty($record['lname_th']) ? $record['lname_th'] : '';
            $record['created_by_name'] = trim($fname . ' ' . $lname);
            
            // ถ้าไม่มีชื่อ ให้แสดง "ไม่ระบุ"
            if (empty($record['created_by_name'])) {
                $record['created_by_name'] = 'ไม่ระบุ';
            }
        }
        
        return $results;
    }

    /**
     * นับจำนวนข้อมูลทั้งหมดสำหรับ pagination
     * 
     * @param int $department_id ID หน่วยงาน (null สำหรับ admin ดูทุกหน่วยงาน)
     * @param array $filters ตัวกรองข้อมูล
     * @return int จำนวนข้อมูล
     */
    public function count_all_records($department_id = null, $filters = array()) {
        $this->db->from('daily_service_stats dss');
        
        // กรองตามหน่วยงาน
        if ($department_id !== null) {
            $this->db->where('dss.department_id', $department_id);
        }
        
        // กรองตามวันที่
        if (!empty($filters['date_from'])) {
            $this->db->where('dss.record_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('dss.record_date <=', $filters['date_to']);
        }
        
        // กรองตามหน่วยงาน (สำหรับ admin)
        if (!empty($filters['department_id'])) {
            $this->db->where('dss.department_id', $filters['department_id']);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * ดึงข้อมูลสรุปสำหรับหน้า history
     * 
     * @param int $department_id ID หน่วยงาน (null สำหรับ admin ดูทุกหน่วยงาน)
     * @param array $filters ตัวกรองข้อมูล
     * @return array ข้อมูลสรุป
     */
    public function get_summary_stats($department_id = null, $filters = array()) {
        $this->db->select('
            COUNT(*) as total_records,
            COUNT(DISTINCT dss.department_id) as departments_count,
            SUM(dss.opd_online + dss.opd_onsite) as total_opd,
            SUM(dss.ipd_online + dss.ipd_onsite) as total_ipd,
            AVG(dss.current_total) as avg_current_total,
            SUM(dss.admit_first + dss.admit_second) as total_admits
        ');
        $this->db->from('daily_service_stats dss');
        
        // กรองตามหน่วยงาน
        if ($department_id !== null) {
            $this->db->where('dss.department_id', $department_id);
        }
        
        // กรองตามวันที่
        if (!empty($filters['date_from'])) {
            $this->db->where('dss.record_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('dss.record_date <=', $filters['date_to']);
        }
        
        // กรองตามหน่วยงาน (สำหรับ admin)
        if (!empty($filters['department_id'])) {
            $this->db->where('dss.department_id', $filters['department_id']);
        }
        
        $query = $this->db->get();
        $result = $query->row_array();
        
        // แปลงค่า null เป็น 0
        foreach ($result as $key => $value) {
            if ($value === null) {
                $result[$key] = 0;
            }
        }
        
        return $result;
    }

    /**
     * ดึงข้อมูลสำหรับกราฟเปรียบเทียบ
     * 
     * @param array $filters ตัวกรองข้อมูล
     * @return array ข้อมูลสำหรับกราฟ
     */
    public function get_chart_data($filters = array()) {
        $this->db->select('
            dss.department_id,
            d.name as department_name,
            dss.record_date,
            dss.current_total,
            (dss.opd_online + dss.opd_onsite) as total_opd,
            (dss.ipd_online + dss.ipd_onsite) as total_ipd
        ');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        
        // กรองตามวันที่
        if (!empty($filters['date_from'])) {
            $this->db->where('dss.record_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('dss.record_date <=', $filters['date_to']);
        }
        
        // กรองตามหน่วยงาน
        if (!empty($filters['department_id'])) {
            $this->db->where('dss.department_id', $filters['department_id']);
        }
        
        $this->db->order_by('dss.record_date', 'ASC');
        $this->db->order_by('d.name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * แปลงวันที่เป็นรูปแบบภาษาไทย
     * 
     * @param string $date วันที่ในรูปแบบ YYYY-MM-DD
     * @return string วันที่ในรูปแบบภาษาไทย
     */
    private function format_thai_date($date) {
        $thai_months = array(
            '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม',
            '04' => 'เมษายน', '05' => 'พฤษภาคม', '06' => 'มิถุนายน',
            '07' => 'กรกฎาคม', '08' => 'สิงหาคม', '09' => 'กันยายน',
            '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม'
        );
        
        $date_parts = explode('-', $date);
        if (count($date_parts) === 3) {
            $year = (int)$date_parts[0] + 543; // แปลงเป็น พ.ศ.
            $month = $thai_months[$date_parts[1]];
            $day = (int)$date_parts[2];
            
            return "{$day} {$month} {$year}";
        }
        
        return $date;
    }

    /**
     * ดึงข้อมูลสถิติล่าสุดของหน่วยงาน
     * 
     * @param int $department_id ID หน่วยงาน
     * @param int $limit จำนวนข้อมูล
     * @return array ข้อมูลสถิติ
     */
    public function get_latest_records($department_id, $limit = 5) {
        $this->db->select('*');
        $this->db->from('daily_service_stats');
        $this->db->where('department_id', $department_id);
        $this->db->order_by('record_date', 'DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ตรวจสอบว่าวันที่ที่เลือกถูกต้องหรือไม่
     * 
     * @param string $date วันที่ในรูปแบบ YYYY-MM-DD
     * @return bool true หากวันที่ถูกต้อง
     */
    public function validate_record_date($date) {
        // ตรวจสอบรูปแบบวันที่
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        
        // ตรวจสอบว่าวันที่ไม่เกินวันปัจจุบัน
        $today = date('Y-m-d');
        if ($date > $today) {
            return false;
        }
        
        // ตรวจสอบว่าเป็นวันที่ที่มีอยู่จริง
        $date_parts = explode('-', $date);
        return checkdate($date_parts[1], $date_parts[2], $date_parts[0]);
    }

    /**
     * ดึงข้อมูลสถิติรายวันตามวันที่ พร้อมชื่อหน่วยงาน
     * 
     * @param string $date วันที่ในรูปแบบ YYYY-MM-DD
     * @return array ข้อมูลสถิติรายวัน
     */
    public function get_daily_stats_by_date($date) {
        $this->db->select('dss.*, d.name as department_name');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'dss.department_id = d.id', 'left');
        $this->db->where('dss.record_date', $date);
        $this->db->order_by('d.name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}

