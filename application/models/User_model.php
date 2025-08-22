<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create new user
     */
    public function create($data) {
        $insert_data = array(
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'fname_th' => $data['fname_th'],
            'lname_th' => $data['lname_th'],
            'fname_en' => isset($data['fname_en']) ? $data['fname_en'] : '',
            'lname_en' => isset($data['lname_en']) ? $data['lname_en'] : '',
            'depart_id' => $data['depart_id'],
            'position_id' => isset($data['position_id']) ? $data['position_id'] : 1,
            'role' => isset($data['role']) ? $data['role'] : 'user',
            'status' => isset($data['status']) ? $data['status'] : 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('users', $insert_data);
    }

    /**
     * Get user by username
     */
    public function get_by_username($username) {
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $this->db->where('u.username', $username);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get user by email
     */
    public function get_by_email($email) {
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $this->db->where('u.email', $email);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get user by ID
     */
    public function get_by_id($id) {
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $this->db->where('u.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get all users with pagination
     */
    public function get_all($limit = null, $offset = null) {
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $this->db->order_by('u.created_at', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get users count
     */
    public function count_all() {
        return $this->db->count_all('users');
    }

    /**
     * Search users
     */
    public function search($keyword, $limit = null, $offset = null) {
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $this->db->group_start();
        $this->db->like('u.username', $keyword);
        $this->db->or_like('u.email', $keyword);
        $this->db->or_like('u.fname_th', $keyword);
        $this->db->or_like('u.lname_th', $keyword);
        $this->db->or_like('d.name', $keyword);
        $this->db->group_end();
        $this->db->order_by('u.created_at', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Count search results
     */
    public function count_search($keyword) {
        $this->db->select('u.*');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->group_start();
        $this->db->like('u.username', $keyword);
        $this->db->or_like('u.email', $keyword);
        $this->db->or_like('u.fname_th', $keyword);
        $this->db->or_like('u.lname_th', $keyword);
        $this->db->or_like('d.name', $keyword);
        $this->db->group_end();
        
        return $this->db->count_all_results();
    }

    /**
     * Update user
     */
    public function update($id, $data) {
        $update_data = array();
        
        if (isset($data['username'])) $update_data['username'] = $data['username'];
        if (isset($data['email'])) $update_data['email'] = $data['email'];
        if (isset($data['fname_th'])) $update_data['fname_th'] = $data['fname_th'];
        if (isset($data['lname_th'])) $update_data['lname_th'] = $data['lname_th'];
        if (isset($data['fname_en'])) $update_data['fname_en'] = $data['fname_en'];
        if (isset($data['lname_en'])) $update_data['lname_en'] = $data['lname_en'];
        if (isset($data['depart_id'])) $update_data['depart_id'] = $data['depart_id'];
        if (isset($data['position_id'])) $update_data['position_id'] = $data['position_id'];
        if (isset($data['role'])) $update_data['role'] = $data['role'];
        if (isset($data['status'])) $update_data['status'] = $data['status'];
        if (isset($data['password'])) $update_data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $update_data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id);
        return $this->db->update('users', $update_data);
    }

    /**
     * Delete user
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    /**
     * Check if username exists (for validation)
     */
    public function username_exists($username, $exclude_id = null) {
        $this->db->where('username', $username);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('users');
        return $query->num_rows() > 0;
    }

    /**
     * Check if email exists (for validation)
     */
    public function email_exists($email, $exclude_id = null) {
        $this->db->where('email', $email);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $query = $this->db->get('users');
        return $query->num_rows() > 0;
    }

    /**
     * Get users by role
     */
    public function get_by_role($role) {
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->where('u.role', $role);
        $this->db->order_by('u.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get users by department
     */
    public function get_by_department($depart_id) {
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->where('u.depart_id', $depart_id);
        $this->db->order_by('u.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get user statistics
     */
    public function get_statistics() {
        $stats = array();
        
        // Total users
        $stats['total'] = $this->db->count_all('users');
        
        // Users by role
        $this->db->select('role, COUNT(*) as count');
        $this->db->from('users');
        $this->db->group_by('role');
        $query = $this->db->get();
        $role_stats = $query->result_array();
        
        $stats['by_role'] = array();
        foreach ($role_stats as $role) {
            $stats['by_role'][$role['role']] = $role['count'];
        }
        
        // Users by status
        $this->db->select('status, COUNT(*) as count');
        $this->db->from('users');
        $this->db->group_by('status');
        $query = $this->db->get();
        $status_stats = $query->result_array();
        
        $stats['by_status'] = array();
        foreach ($status_stats as $status) {
            $stats['by_status'][$status['status']] = $status['count'];
        }
        
        // Recent registrations (last 30 days)
        $this->db->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')));
        $stats['recent'] = $this->db->count_all_results('users');
        
        return $stats;
    }

    /**
     * Get users for export
     */
    public function get_for_export() {
        $this->db->select('u.id, u.username, u.email, u.fname_th, u.lname_th, u.fname_en, u.lname_en, d.name as department_name, u.role, u.status, u.created_at, u.updated_at');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('u.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Verify user login credentials
     */
    public function verify_login($login, $password) {
        // Load encryption library
        $this->load->library('Encryption_lib');
        
        // Check if login is username or email
        $this->db->select('u.*, d.name as department_name, p.name as position_name, p.level as position_level');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->join('positions p', 'u.position_id = p.id', 'left');
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $users = $query->result_array();
            
            // Decrypt user data and check for matching login
            foreach ($users as $user) {
                $decrypted_user = $this->encryption_lib->decrypt_user_data($user);
                
                // Check if login matches username or email
                if (($decrypted_user['username'] == $login || $decrypted_user['email'] == $login)) {
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        // Return decrypted user data
                        return $decrypted_user;
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * Count users by role
     */
    public function count_by_role($role) {
        $this->db->where('role', $role);
        return $this->db->count_all_results('users');
    }

    /**
     * Get recent users
     */
    public function get_recent_users($limit = 5) {
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u');
        $this->db->join('departments d', 'u.depart_id = d.id', 'left');
        $this->db->order_by('u.created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Count users by department
     */
    public function count_by_department($depart_id) {
        $this->db->where('depart_id', $depart_id);
        return $this->db->count_all_results('users');
    }
}
