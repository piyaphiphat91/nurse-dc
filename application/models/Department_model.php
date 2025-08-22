<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Department_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all departments
     */
    public function get_all() {
        $query = $this->db->get('departments');
        return $query->result_array();
    }

    /**
     * Get department by ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('departments');
        return $query->row_array();
    }

    /**
     * Create new department
     */
    public function create($data) {
        $insert_data = array(
            'name' => $data['name'],
            'description' => isset($data['description']) ? $data['description'] : '',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('departments', $insert_data);
    }

    /**
     * Update department
     */
    public function update($id, $data) {
        $update_data = array(
            'name' => $data['name'],
            'description' => isset($data['description']) ? $data['description'] : '',
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('departments', $update_data);
    }

    /**
     * Delete department
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('departments');
    }

    /**
     * Count total departments
     */
    public function count_all() {
        return $this->db->count_all('departments');
    }

    /**
     * Get departments for dropdown
     */
    public function get_dropdown() {
        $this->db->select('id, name');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('departments');
        
        $dropdown = array();
        $dropdown[''] = 'เลือกหน่วยงาน';
        
        foreach ($query->result_array() as $row) {
            $dropdown[$row['id']] = $row['name'];
        }
        
        return $dropdown;
    }

    /**
     * Get departments with user count
     */
    public function get_with_user_count() {
        $this->db->select('d.id, d.name, COUNT(u.id) as user_count');
        $this->db->from('departments d');
        $this->db->join('users u', 'd.id = u.depart_id', 'left');
        $this->db->group_by('d.id, d.name');
        $this->db->order_by('d.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get department by name
     */
    public function get_by_name($name) {
        $this->db->where('name', $name);
        $query = $this->db->get('departments');
        return $query->row_array();
    }

    /**
     * Get departments with pagination
     */
    public function get_all_paginated($limit, $offset) {
        $this->db->limit($limit, $offset);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('departments');
        return $query->result_array();
    }

    /**
     * Search departments
     */
    public function search($search, $limit, $offset) {
        $this->db->like('name', $search);
        $this->db->or_like('description', $search);
        $this->db->limit($limit, $offset);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('departments');
        return $query->result_array();
    }

    /**
     * Count search results
     */
    public function count_search($search) {
        $this->db->like('name', $search);
        $this->db->or_like('description', $search);
        return $this->db->count_all_results('departments');
    }

    /**
     * Check if department name exists (excluding specific ID)
     */
    public function name_exists($name, $exclude_id = null) {
        $this->db->where('name', $name);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('departments');
        return $query->num_rows() > 0;
    }

    /**
     * Get departments with statistics
     */
    public function get_with_statistics() {
        $this->db->select('d.*, COUNT(u.id) as user_count');
        $this->db->from('departments d');
        $this->db->join('users u', 'd.id = u.depart_id', 'left');
        $this->db->group_by('d.id');
        $this->db->order_by('d.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get recent departments
     */
    public function get_recent($limit = 5) {
        $this->db->limit($limit);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('departments');
        return $query->result_array();
    }

    /**
     * Validate department data
     */
    public function validate($data, $id = null) {
        $errors = array();

        // Validate name
        if (empty($data['name'])) {
            $errors['name'] = 'ชื่อหน่วยงานจำเป็นต้องกรอก';
        } elseif (strlen($data['name']) > 255) {
            $errors['name'] = 'ชื่อหน่วยงานต้องไม่เกิน 255 ตัวอักษร';
        } elseif ($this->name_exists($data['name'], $id)) {
            $errors['name'] = 'ชื่อหน่วยงานนี้มีอยู่ในระบบแล้ว';
        }

        // Validate description (optional)
        if (!empty($data['description']) && strlen($data['description']) > 1000) {
            $errors['description'] = 'รายละเอียดต้องไม่เกิน 1000 ตัวอักษร';
        }

        return $errors;
    }

    /**
     * Get departments for export
     */
    public function get_for_export() {
        $this->db->select('d.id, d.name, d.description, d.created_at, d.updated_at, COUNT(u.id) as user_count');
        $this->db->from('departments d');
        $this->db->join('users u', 'd.id = u.depart_id', 'left');
        $this->db->group_by('d.id');
        $this->db->order_by('d.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Soft delete department (if needed in future)
     */
    public function soft_delete($id) {
        $update_data = array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('departments', $update_data);
    }

    /**
     * Restore soft deleted department
     */
    public function restore($id) {
        $update_data = array(
            'deleted_at' => null,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('departments', $update_data);
    }

    /**
     * Get departments by array of IDs
     */
    public function get_departments_by_ids($ids) {
        if (empty($ids) || !is_array($ids)) {
            return array();
        }
        
        $this->db->where_in('id', $ids);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('departments');
        return $query->result_array();
    }
}

