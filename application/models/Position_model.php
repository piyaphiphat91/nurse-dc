<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Position Model
 * 
 * Model สำหรับจัดการข้อมูลตำแหน่งในระบบ
 * 
 * @package    CodeIgniter
 * @subpackage Models
 * @category   Position Management
 * @author     Manus AI Assistant
 * @version    1.0
 */
class Position_model extends CI_Model {
    
    private $table = 'positions';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * ดึงข้อมูลตำแหน่งทั้งหมดที่ใช้งานได้
     * 
     * @return array รายการตำแหน่งทั้งหมด
     */
    public function get_all() {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('is_active', 1);
        $this->db->order_by('level', 'ASC');
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
     * ดึงข้อมูลตำแหน่งทั้งหมด (รวมที่ไม่ใช้งาน)
     * 
     * @return array รายการตำแหน่งทั้งหมด
     */
    public function get_all_positions() {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->order_by('level', 'ASC');
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
     * ดึงข้อมูลตำแหน่งตาม ID
     * 
     * @param int $id รหัสตำแหน่ง
     * @return array|null ข้อมูลตำแหน่ง
     */
    public function get_by_id($id) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('id', $id);
        
        $query = $this->db->get();
        return $query->row_array();
    }
    
    /**
     * ดึงข้อมูลตำแหน่งตามชื่อ
     * 
     * @param string $name ชื่อตำแหน่ง
     * @return array|null ข้อมูลตำแหน่ง
     */
    public function get_by_name($name) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('name', $name);
        
        $query = $this->db->get();
        return $query->row_array();
    }
    
    /**
     * ดึงตำแหน่งตามระดับ
     * 
     * @param int $level ระดับตำแหน่ง
     * @return array รายการตำแหน่งในระดับนั้น
     */
    public function get_by_level($level) {
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('level', $level);
        $this->db->where('is_active', 1);
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
     * เพิ่มตำแหน่งใหม่
     * 
     * @param array $data ข้อมูลตำแหน่ง
     * @return int|bool ID ของตำแหน่งที่เพิ่ม หรือ false หากเกิดข้อผิดพลาด
     */
    public function create($data) {
        // ตรวจสอบข้อมูลที่จำเป็น
        if (empty($data['name'])) {
            return false;
        }
        
        // ตรวจสอบว่าชื่อตำแหน่งซ้ำหรือไม่
        if ($this->is_name_exists($data['name'])) {
            return false;
        }
        
        // เตรียมข้อมูลสำหรับบันทึก
        $insert_data = array(
            'name' => trim($data['name']),
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'level' => isset($data['level']) ? (int)$data['level'] : 1,
            'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        if ($this->db->insert($this->table, $insert_data)) {
            return $this->db->insert_id();
        }
        
        return false;
    }
    
    /**
     * อัปเดตข้อมูลตำแหน่ง
     * 
     * @param int $id รหัสตำแหน่ง
     * @param array $data ข้อมูลที่ต้องการอัปเดต
     * @return bool สำเร็จหรือไม่
     */
    public function update($id, $data) {
        if (empty($id) || empty($data['name'])) {
            return false;
        }
        
        // ตรวจสอบว่าชื่อตำแหน่งซ้ำหรือไม่ (ยกเว้นตัวเอง)
        if ($this->is_name_exists($data['name'], $id)) {
            return false;
        }
        
        // เตรียมข้อมูลสำหรับอัปเดต
        $update_data = array(
            'name' => trim($data['name']),
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'level' => isset($data['level']) ? (int)$data['level'] : 1,
            'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update($this->table, $update_data);
    }
    
    /**
     * ลบตำแหน่ง (soft delete)
     * 
     * @param int $id รหัสตำแหน่ง
     * @return bool สำเร็จหรือไม่
     */
    public function delete($id) {
        if (empty($id)) {
            return false;
        }
        
        // ตรวจสอบว่ามีผู้ใช้งานในตำแหน่งนี้หรือไม่
        if ($this->has_users($id)) {
            return false;
        }
        
        // ทำ soft delete
        $update_data = array(
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update($this->table, $update_data);
    }
    
    /**
     * ลบตำแหน่งถาวร
     * 
     * @param int $id รหัสตำแหน่ง
     * @return bool สำเร็จหรือไม่
     */
    public function hard_delete($id) {
        if (empty($id)) {
            return false;
        }
        
        // ตรวจสอบว่ามีผู้ใช้งานในตำแหน่งนี้หรือไม่
        if ($this->has_users($id)) {
            return false;
        }
        
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    /**
     * ตรวจสอบว่าชื่อตำแหน่งมีอยู่แล้วหรือไม่
     * 
     * @param string $name ชื่อตำแหน่ง
     * @param int $exclude_id ID ที่ต้องการยกเว้น (สำหรับการอัปเดต)
     * @return bool มีอยู่แล้วหรือไม่
     */
    public function is_name_exists($name, $exclude_id = null) {
        $this->db->select('id');
        $this->db->from($this->table);
        $this->db->where('name', trim($name));
        
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        
        $query = $this->db->get();
        return $query->num_rows() > 0;
    }
    
    /**
     * ตรวจสอบว่ามีผู้ใช้งานในตำแหน่งนี้หรือไม่
     * 
     * @param int $position_id รหัสตำแหน่ง
     * @return bool มีผู้ใช้งานหรือไม่
     */
    public function has_users($position_id) {
        $this->db->select('id');
        $this->db->from('users');
        $this->db->where('position_id', $position_id);
        
        $query = $this->db->get();
        return $query->num_rows() > 0;
    }
    
    /**
     * นับจำนวนผู้ใช้งานในแต่ละตำแหน่ง
     * 
     * @return array จำนวนผู้ใช้งานแต่ละตำแหน่ง
     */
    public function get_user_count_by_position() {
        $this->db->select('p.id, p.name, p.level, COUNT(u.id) as user_count');
        $this->db->from($this->table . ' p');
        $this->db->join('users u', 'p.id = u.position_id', 'left');
        $this->db->where('p.is_active', 1);
        $this->db->group_by('p.id, p.name, p.level');
        $this->db->order_by('p.level', 'ASC');
        $this->db->order_by('p.name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
     * ดึงตำแหน่งพร้อมจำนวนผู้ใช้งาน
     * 
     * @param int $position_id รหัสตำแหน่ง (optional)
     * @return array ข้อมูลตำแหน่งพร้อมจำนวนผู้ใช้งาน
     */
    public function get_with_user_count($position_id = null) {
        $this->db->select('p.*, COUNT(u.id) as user_count');
        $this->db->from($this->table . ' p');
        $this->db->join('users u', 'p.id = u.position_id', 'left');
        
        if ($position_id !== null) {
            $this->db->where('p.id', $position_id);
        }
        
        $this->db->group_by('p.id');
        $this->db->order_by('p.level', 'ASC');
        $this->db->order_by('p.name', 'ASC');
        
        $query = $this->db->get();
        
        if ($position_id !== null) {
            return $query->row_array();
        }
        
        return $query->result_array();
    }
    
    /**
     * ดึงตำแหน่งสำหรับ dropdown
     * 
     * @return array ตำแหน่งในรูปแบบ key-value สำหรับ dropdown
     */
    public function get_dropdown_options() {
        $positions = $this->get_all();
        $options = array();
        
        foreach ($positions as $position) {
            $options[$position['id']] = $position['name'];
        }
        
        return $options;
    }
    
    /**
     * ดึงสถิติตำแหน่ง
     * 
     * @return array สถิติต่างๆ
     */
    public function get_statistics() {
        $stats = array();
        
        // จำนวนตำแหน่งทั้งหมด
        $this->db->select('COUNT(*) as total');
        $this->db->from($this->table);
        $this->db->where('is_active', 1);
        $query = $this->db->get();
        $stats['total_positions'] = $query->row()->total;
        
        // จำนวนตำแหน่งแต่ละระดับ
        $this->db->select('level, COUNT(*) as count');
        $this->db->from($this->table);
        $this->db->where('is_active', 1);
        $this->db->group_by('level');
        $this->db->order_by('level', 'ASC');
        $query = $this->db->get();
        $stats['by_level'] = $query->result_array();
        
        // ตำแหน่งที่มีผู้ใช้งานมากที่สุด
        $this->db->select('p.name, COUNT(u.id) as user_count');
        $this->db->from($this->table . ' p');
        $this->db->join('users u', 'p.id = u.position_id', 'left');
        $this->db->where('p.is_active', 1);
        $this->db->group_by('p.id, p.name');
        $this->db->order_by('user_count', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        $stats['most_used'] = $query->row_array();
        
        return $stats;
    }
    
    /**
     * ค้นหาตำแหน่ง
     * 
     * @param string $keyword คำค้นหา
     * @return array ผลการค้นหา
     */
    public function search($keyword) {
        if (empty($keyword)) {
            return $this->get_all();
        }
        
        $this->db->select('*');
        $this->db->from($this->table);
        $this->db->where('is_active', 1);
        $this->db->group_start();
        $this->db->like('name', $keyword);
        $this->db->or_like('description', $keyword);
        $this->db->group_end();
        $this->db->order_by('level', 'ASC');
        $this->db->order_by('name', 'ASC');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}

