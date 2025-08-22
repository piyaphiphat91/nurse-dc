<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Monthly Stats Model
 * จัดการข้อมูลสถิติรายเดือน
 */
class Monthly_stats_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงโครงสร้างฟอร์มตามหน่วยงาน
     */
    public function get_form_structure($department_id) {
        $this->db->select('
            mfi.id as indicator_id,
            mfi.indicator_number,
            mfi.title as indicator_title,
            mfi.description as indicator_description,
            mfi.sort_order as indicator_sort_order,
            mff.id as field_id,
            mff.field_code,
            mff.field_label,
            mff.field_type,
            mff.field_options,
            mff.is_required,
            mff.validation_rules,
            mff.help_text,
            mff.sort_order as field_sort_order
        ');
        $this->db->from('monthly_form_indicators mfi');
        $this->db->join('monthly_form_fields mff', 'mfi.id = mff.indicator_id', 'inner');
        $this->db->join('monthly_form_field_departments mffd', 'mff.id = mffd.field_id', 'inner');
        $this->db->where('mfi.is_active', 1);
        $this->db->where('mff.is_active', 1);
        $this->db->where('mffd.is_active', 1);
        $this->db->where('mffd.department_id', $department_id);
        $this->db->order_by('mfi.sort_order, mff.sort_order');
        
        $query = $this->db->get();
        $results = $query->result_array();
        
        // จัดกลุ่มข้อมูลตามตัวชี้วัด
        $structure = [];
        foreach ($results as $row) {
            $indicator_id = $row['indicator_id'];
            
            if (!isset($structure[$indicator_id])) {
                $structure[$indicator_id] = [
                    'indicator_id' => $row['indicator_id'],
                    'indicator_number' => $row['indicator_number'],
                    'indicator_title' => $row['indicator_title'],
                    'indicator_description' => $row['indicator_description'],
                    'indicator_sort_order' => $row['indicator_sort_order'],
                    'fields' => []
                ];
            }
            
            if ($row['field_id']) {
                $structure[$indicator_id]['fields'][] = [
                    'field_id' => $row['field_id'],
                    'field_code' => $row['field_code'],
                    'field_label' => $row['field_label'],
                    'field_type' => $row['field_type'],
                    'field_options' => $row['field_options'] ? json_decode($row['field_options'], true) : null,
                    'is_required' => $row['is_required'],
                    'validation_rules' => $row['validation_rules'] ? json_decode($row['validation_rules'], true) : null,
                    'help_text' => $row['help_text'],
                    'field_sort_order' => $row['field_sort_order']
                ];
            }
        }
        
        return array_values($structure);
    }

    /**
     * ตรวจสอบข้อมูลซ้ำ
     */
    public function check_duplicate($department_id, $record_month, $record_year, $exclude_id = null) {
        $this->db->where('department_id', $department_id);
        $this->db->where('record_month', $record_month);
        $this->db->where('record_year', $record_year);
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        $query = $this->db->get('monthly_service_stats');
        return $query->row_array();
    }

    /**
     * บันทึกข้อมูลรายเดือน
     */
    public function save_monthly_data($data) {
        // ตรวจสอบข้อมูลซ้ำ
        $existing = $this->check_duplicate(
            $data['department_id'], 
            $data['record_month'], 
            $data['record_year'],
            isset($data['id']) ? $data['id'] : null
        );
        
        if ($existing && !isset($data['id'])) {
            return [
                'success' => false,
                'message' => 'มีข้อมูลสำหรับหน่วยงานและเดือนนี้แล้ว',
                'existing_id' => $existing['id']
            ];
        }
        
        // เตรียมข้อมูลสำหรับบันทึก
        $save_data = [
            'department_id' => $data['department_id'],
            'record_month' => $data['record_month'],
            'record_year' => $data['record_year'],
            'form_data' => json_encode($data['form_data'], JSON_UNESCAPED_UNICODE),
            'status' => isset($data['status']) ? $data['status'] : 'draft',
            'notes' => isset($data['notes']) ? $data['notes'] : null
        ];
        
        if (isset($data['id']) && $data['id']) {
            // อัปเดตข้อมูล
            $this->db->where('id', $data['id']);
            $result = $this->db->update('monthly_service_stats', $save_data);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'อัปเดตข้อมูลสำเร็จ',
                    'id' => $data['id']
                ];
            }
        } else {
            // เพิ่มข้อมูลใหม่
            $save_data['created_by'] = $this->session->userdata('user_id');
            $result = $this->db->insert('monthly_service_stats', $save_data);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'บันทึกข้อมูลสำเร็จ',
                    'id' => $this->db->insert_id()
                ];
            }
        }
        
        return [
            'success' => false,
            'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $this->db->error()['message']
        ];
    }

    /**
     * ดึงข้อมูลรายเดือนตาม ID
     */
    public function get_monthly_data($id) {
        $this->db->select('
            mss.*,
            d.name as department_name,
            CASE mss.record_month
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
            END as month_name_th,
            CASE mss.status
                WHEN "draft" THEN "ร่าง"
                WHEN "submitted" THEN "ส่งแล้ว"
                WHEN "approved" THEN "อนุมัติแล้ว"
                WHEN "rejected" THEN "ไม่อนุมัติ"
            END as status_name_th
        ');
        $this->db->from('monthly_service_stats mss');
        $this->db->join('departments d', 'mss.department_id = d.id', 'left');
        $this->db->where('mss.id', $id);
        
        $query = $this->db->get();
        $result = $query->row_array();
        
        if ($result && $result['form_data']) {
            $result['form_data'] = json_decode($result['form_data'], true);
        }
        
        return $result;
    }

    /**
     * ดึงรายการข้อมูลรายเดือน
     */
    public function get_monthly_list($filters = []) {
        $this->db->select('
            mss.*,
            d.name as department_name,
            CASE mss.record_month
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
            END as month_name_th,
            CASE mss.status
                WHEN "draft" THEN "ร่าง"
                WHEN "submitted" THEN "ส่งแล้ว"
                WHEN "approved" THEN "อนุมัติแล้ว"
                WHEN "rejected" THEN "ไม่อนุมัติ"
            END as status_name_th
        ');
        $this->db->from('monthly_service_stats mss');
        $this->db->join('departments d', 'mss.department_id = d.id', 'left');
        
        // ใช้ filters
        if (isset($filters['department_id']) && $filters['department_id']) {
            $this->db->where('mss.department_id', $filters['department_id']);
        }
        
        if (isset($filters['record_year']) && $filters['record_year']) {
            $this->db->where('mss.record_year', $filters['record_year']);
        }
        
        if (isset($filters['record_month']) && $filters['record_month']) {
            $this->db->where('mss.record_month', $filters['record_month']);
        }
        
        if (isset($filters['status']) && $filters['status']) {
            $this->db->where('mss.status', $filters['status']);
        }
        
        if (isset($filters['created_by']) && $filters['created_by']) {
            $this->db->where('mss.created_by', $filters['created_by']);
        }
        
        $this->db->order_by('mss.record_year DESC, mss.record_month DESC, mss.created_at DESC');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ลบข้อมูลรายเดือน
     */
    public function delete_monthly_data($id) {
        // ตรวจสอบสิทธิ์การลบ
        $data = $this->get_monthly_data($id);
        if (!$data) {
            return [
                'success' => false,
                'message' => 'ไม่พบข้อมูลที่ต้องการลบ'
            ];
        }
        
        // ตรวจสอบสถานะ - ไม่สามารถลบข้อมูลที่อนุมัติแล้ว
        if ($data['status'] == 'approved') {
            return [
                'success' => false,
                'message' => 'ไม่สามารถลบข้อมูลที่อนุมัติแล้วได้'
            ];
        }
        
        $this->db->where('id', $id);
        $result = $this->db->delete('monthly_service_stats');
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'ลบข้อมูลสำเร็จ'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล'
            ];
        }
    }

    /**
     * อัปเดตสถานะข้อมูล
     */
    public function update_status($id, $status, $notes = null) {
        $update_data = [
            'status' => $status,
            'notes' => $notes
        ];
        
        if ($status == 'approved') {
            $update_data['approved_by'] = $this->session->userdata('user_id');
            $update_data['approved_at'] = date('Y-m-d H:i:s');
        }
        
        $this->db->where('id', $id);
        $result = $this->db->update('monthly_service_stats', $update_data);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'อัปเดตสถานะสำเร็จ'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัปเดตสถานะ'
            ];
        }
    }

    /**
     * ดึงสถิติข้อมูลรายเดือน
     */
    public function get_monthly_statistics($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select('
            d.name as department_name,
            mss.record_month,
            mss.status,
            COUNT(*) as count
        ');
        $this->db->from('monthly_service_stats mss');
        $this->db->join('departments d', 'mss.department_id = d.id', 'left');
        $this->db->where('mss.record_year', $year);
        $this->db->group_by('mss.department_id, mss.record_month, mss.status');
        $this->db->order_by('d.name, mss.record_month');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ดึงรายการตัวชี้วัดทั้งหมด
     */
    public function get_all_indicators() {
        $this->db->select('*');
        $this->db->from('monthly_form_indicators');
        $this->db->where('is_active', 1);
        $this->db->order_by('sort_order');
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * ดึงรายการฟิลด์ตามตัวชี้วัด
     */
    public function get_fields_by_indicator($indicator_id) {
        $this->db->select('*');
        $this->db->from('monthly_form_fields');
        $this->db->where('indicator_id', $indicator_id);
        $this->db->where('is_active', 1);
        $this->db->order_by('sort_order');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}

