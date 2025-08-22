<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monthly_stats_30q_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * บันทึกข้อมูลฟอร์มรายเดือน 30 ข้อ
     */
    public function save_monthly_data($data) {
        try {
            // ตรวจสอบว่ามีข้อมูลอยู่แล้วหรือไม่
            $existing = $this->get_by_department_month_year(
                $data['department_id'], 
                $data['month'], 
                $data['year']
            );
            
            if ($existing) {
                // อัปเดตข้อมูลเดิม
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->db->where('id', $existing['id']);
                $result = $this->db->update('monthly_service_stats_30q', $data);
                return $result ? $existing['id'] : false;
            } else {
                // เพิ่มข้อมูลใหม่
                $data['created_at'] = date('Y-m-d H:i:s');
                $result = $this->db->insert('monthly_service_stats_30q', $data);
                return $result ? $this->db->insert_id() : false;
            }
        } catch (Exception $e) {
            log_message('error', 'Monthly_stats_30q_model::save_monthly_data - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ดึงข้อมูลตาม department, month, year
     */
    public function get_by_department_month_year($department_id, $month, $year) {
        $this->db->where('department_id', $department_id);
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        $query = $this->db->get('monthly_service_stats_30q');
        return $query->row_array();
    }

    /**
     * ดึงข้อมูลตาม ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('monthly_service_stats_30q');
        return $query->row_array();
    }

    /**
     * ดึงรายการข้อมูลทั้งหมด (สำหรับหน้า history)
     */
    public function get_all($filters = array()) {
        $this->db->select('ms.*, d.name as department_name');
        $this->db->from('monthly_service_stats_30q ms');
        $this->db->join('departments d', 'ms.department_id = d.id', 'left');
        
        // กรองตามเงื่อนไข
        if (!empty($filters['department_id'])) {
            $this->db->where('ms.department_id', $filters['department_id']);
        }
        
        if (!empty($filters['month'])) {
            $this->db->where('ms.month', $filters['month']);
        }
        
        if (!empty($filters['year'])) {
            $this->db->where('ms.year', $filters['year']);
        }
        
        if (!empty($filters['status'])) {
            $this->db->where('ms.status', $filters['status']);
        }
        
        if (!empty($filters['created_by'])) {
            $this->db->where('ms.created_by', $filters['created_by']);
        }
        
        $this->db->order_by('ms.year', 'DESC');
        $this->db->order_by('ms.month', 'DESC');
        $this->db->order_by('ms.created_at', 'DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * อัปเดตสถานะ
     */
    public function update_status($id, $status, $updated_by = null) {
        $data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        if ($updated_by) {
            $data['updated_by'] = $updated_by;
        }
        
        $this->db->where('id', $id);
        return $this->db->update('monthly_service_stats_30q', $data);
    }

    /**
     * ลบข้อมูล
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('monthly_service_stats_30q');
    }

    /**
     * ดึงสถิติสรุป
     */
    public function get_summary_stats($filters = array()) {
        $this->db->select('
            COUNT(*) as total_records,
            COUNT(CASE WHEN status = "draft" THEN 1 END) as draft_count,
            COUNT(CASE WHEN status = "submitted" THEN 1 END) as submitted_count,
            COUNT(CASE WHEN status = "approved" THEN 1 END) as approved_count,
            COUNT(CASE WHEN status = "rejected" THEN 1 END) as rejected_count,
            COUNT(DISTINCT department_id) as departments_count,
            COUNT(DISTINCT CONCAT(month, "-", year)) as periods_count
        ');
        
        $this->db->from('monthly_service_stats_30q');
        
        // กรองตามเงื่อนไข
        if (!empty($filters['department_id'])) {
            $this->db->where('department_id', $filters['department_id']);
        }
        
        if (!empty($filters['year'])) {
            $this->db->where('year', $filters['year']);
        }
        
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * ดึงข้อมูลสำหรับกราฟ
     */
    public function get_chart_data($department_id = null, $year = null) {
        $this->db->select('
            month,
            year,
            department_id,
            d.name as department_name,
            status,
            COUNT(*) as count
        ');
        $this->db->from('monthly_service_stats_30q ms');
        $this->db->join('departments d', 'ms.department_id = d.id', 'left');
        
        if ($department_id) {
            $this->db->where('ms.department_id', $department_id);
        }
        
        if ($year) {
            $this->db->where('ms.year', $year);
        }
        
        $this->db->group_by(array('month', 'year', 'department_id', 'status'));
        $this->db->order_by('year', 'ASC');
        $this->db->order_by('month', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ตรวจสอบสิทธิ์การเข้าถึงข้อมูล
     */
    public function check_access_permission($id, $user_id, $user_role) {
        $this->db->select('ms.*, d.name as department_name');
        $this->db->from('monthly_service_stats_30q ms');
        $this->db->join('departments d', 'ms.department_id = d.id', 'left');
        $this->db->where('ms.id', $id);
        
        $record = $this->db->get()->row_array();
        
        if (!$record) {
            return false;
        }
        
        // Admin สามารถเข้าถึงได้ทั้งหมด
        if ($user_role === 'admin') {
            return $record;
        }
        
        // User ทั่วไปเข้าถึงได้เฉพาะข้อมูลที่ตนเองสร้าง
        if ($record['created_by'] === $user_id) {
            return $record;
        }
        
        return false;
    }

    /**
     * ดึงรายการเดือนที่มีข้อมูล
     */
    public function get_available_periods($department_id = null) {
        $this->db->select('DISTINCT month, year');
        $this->db->from('monthly_service_stats_30q');
        
        if ($department_id) {
            $this->db->where('department_id', $department_id);
        }
        
        $this->db->order_by('year', 'DESC');
        $this->db->order_by('month', 'DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ตรวจสอบว่าข้อมูลซ้ำหรือไม่
     */
    public function check_duplicate($department_id, $month, $year, $exclude_id = null) {
        $this->db->where('department_id', $department_id);
        $this->db->where('month', $month);
        $this->db->where('year', $year);
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        $query = $this->db->get('monthly_service_stats_30q');
        return $query->num_rows() > 0;
    }

    /**
     * ดึงข้อมูลสำหรับ export
     */
    public function get_export_data($filters = array()) {
        $this->db->select('
            ms.*,
            d.name as department_name,
            CASE ms.month
                WHEN 1 THEN "มกราคม"
                WHEN 2 THEN "กุมภาพันธ์"
                WHEN 3 THEN "มีนาคม"
                WHEN 4 THEN "เมษายน"
                WHEN 5 THEN "พฤษภาคม"
                WHEN 6 THEN "มิถุนายน"
                WHEN 7 THEN "กรกฎาคม"
                WHEN 8 THEN "สิงหาคม"
                WHEN 9 THEN "กันยายน"
                WHEN 10 THEN "ตุลาคม"
                WHEN 11 THEN "พฤศจิกายน"
                WHEN 12 THEN "ธันวาคม"
            END as month_name,
            CASE ms.status
                WHEN "draft" THEN "ร่าง"
                WHEN "submitted" THEN "ส่งแล้ว"
                WHEN "approved" THEN "อนุมัติ"
                WHEN "rejected" THEN "ไม่อนุมัติ"
            END as status_name
        ');
        $this->db->from('monthly_service_stats_30q ms');
        $this->db->join('departments d', 'ms.department_id = d.id', 'left');
        
        // กรองตามเงื่อนไข
        if (!empty($filters['department_id'])) {
            $this->db->where('ms.department_id', $filters['department_id']);
        }
        
        if (!empty($filters['month'])) {
            $this->db->where('ms.month', $filters['month']);
        }
        
        if (!empty($filters['year'])) {
            $this->db->where('ms.year', $filters['year']);
        }
        
        if (!empty($filters['status'])) {
            $this->db->where('ms.status', $filters['status']);
        }
        
        $this->db->order_by('ms.year', 'DESC');
        $this->db->order_by('ms.month', 'DESC');
        $this->db->order_by('d.name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}
?>

