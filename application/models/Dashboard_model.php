<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงข้อมูลสถิติการให้บริการรายวันแยกตามหน่วยงาน (วันปัจจุบัน)
     */
    public function get_daily_service_stats_by_department() {
        $today = date('Y-m-d');
        
        $this->db->select('
            dss.department_id,
            d.name as department_name,
            dss.current_total,
            dss.opd_online,
            dss.ipd_online,
            dss.opd_onsite,
            dss.ipd_onsite,
            dss.target_beds,
            dss.record_date
        ');
        $this->db->from('daily_service_stats dss');
        $this->db->join('departments d', 'd.id = dss.department_id', 'left');
        $this->db->where('dss.record_date', $today);
        $this->db->order_by('d.name', 'ASC');
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->result_array();
        }
        
        // หากไม่มีข้อมูลวันปัจจุบัน ให้ส่งข้อมูลตัวอย่าง
        return $this->get_sample_data();
    }

    /**
     * ดึงข้อมูลหน่วยงาน
     */
    public function get_departments() {
        $this->db->select('id, name');
        $this->db->from('departments');
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->result_array();
        }
        
        return array();
    }

    /**
     * ข้อมูลตัวอย่างสำหรับกรณีไม่มีข้อมูลในวันปัจจุบัน
     */
    private function get_sample_data() {
        return array(
            array(
                'department_id' => 1,
                'department_name' => 'แผนกอายุรกรรม',
                'current_total' => 45,
                'opd_online' => 20,
                'ipd_online' => 15,
                'opd_onsite' => 8,
                'ipd_onsite' => 2,
                'target_beds' => 50,
                'record_date' => date('Y-m-d')
            ),
            array(
                'department_id' => 2,
                'department_name' => 'แผนกศัลยกรรม',
                'current_total' => 32,
                'opd_online' => 15,
                'ipd_online' => 10,
                'opd_onsite' => 5,
                'ipd_onsite' => 2,
                'target_beds' => 40,
                'record_date' => date('Y-m-d')
            ),
            array(
                'department_id' => 3,
                'department_name' => 'แผนกกุมารเวชกรรม',
                'current_total' => 28,
                'opd_online' => 18,
                'ipd_online' => 6,
                'opd_onsite' => 3,
                'ipd_onsite' => 1,
                'target_beds' => 30,
                'record_date' => date('Y-m-d')
            ),
            array(
                'department_id' => 4,
                'department_name' => 'แผนกสูติ-นรีเวชกรรม',
                'current_total' => 38,
                'opd_online' => 22,
                'ipd_online' => 12,
                'opd_onsite' => 3,
                'ipd_onsite' => 1,
                'target_beds' => 35,
                'record_date' => date('Y-m-d')
            ),
            array(
                'department_id' => 5,
                'department_name' => 'แผนกฉุกเฉิน',
                'current_total' => 52,
                'opd_online' => 30,
                'ipd_online' => 15,
                'opd_onsite' => 5,
                'ipd_onsite' => 2,
                'target_beds' => 60,
                'record_date' => date('Y-m-d')
            )
        );
    }
}

