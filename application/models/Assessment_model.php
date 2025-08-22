<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assessment_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create new assessment
     */
    public function create($data) {
        $insert_data = array(
            'user_id' => $data['user_id'],
            'type' => $data['type'],
            'answers' => json_encode($data['answers']),
            'total_score' => $data['total_score'],
            'result_level' => isset($data['result_level']) ? $data['result_level'] : '',
            'assessment_date' => isset($data['assessment_date']) ? $data['assessment_date'] : date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('assessments', $insert_data);
    }

    /**
     * Get assessment by ID
     */
    public function get_by_id($id) {
        $this->db->select('a.*, u.fname_th, u.lname_th, u.username');
        $this->db->from('assessments a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->where('a.id', $id);
        $query = $this->db->get();
        
        $result = $query->row_array();
        if ($result && $result['answers']) {
            $result['answers'] = json_decode($result['answers'], true);
        }
        
        return $result;
    }

    /**
     * Get assessments by user ID
     */
    public function get_by_user_id($user_id) {
        $this->db->select('a.*, u.fname_th, u.lname_th, u.username');
        $this->db->from('assessments a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->where('a.user_id', $user_id);
        $this->db->order_by('a.assessment_date', 'DESC');
        $query = $this->db->get();
        
        $results = $query->result_array();
        foreach ($results as &$result) {
            if ($result['answers']) {
                $result['answers'] = json_decode($result['answers'], true);
            }
        }
        
        return $results;
    }

    /**
     * Get assessments by type
     */
    public function get_by_type($type) {
        $this->db->select('a.*, u.fname_th, u.lname_th, u.username');
        $this->db->from('assessments a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->where('a.type', $type);
        $this->db->order_by('a.assessment_date', 'DESC');
        $query = $this->db->get();
        
        $results = $query->result_array();
        foreach ($results as &$result) {
            if ($result['answers']) {
                $result['answers'] = json_decode($result['answers'], true);
            }
        }
        
        return $results;
    }

    /**
     * Get all assessments
     */
    public function get_all() {
        $this->db->select('a.*, u.fname_th, u.lname_th, u.username');
        $this->db->from('assessments a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->order_by('a.assessment_date', 'DESC');
        $query = $this->db->get();
        
        $results = $query->result_array();
        foreach ($results as &$result) {
            if ($result['answers']) {
                $result['answers'] = json_decode($result['answers'], true);
            }
        }
        
        return $results;
    }

    /**
     * Update assessment
     */
    public function update($id, $data) {
        $update_data = array();
        
        if (isset($data['answers'])) $update_data['answers'] = json_encode($data['answers']);
        if (isset($data['total_score'])) $update_data['total_score'] = $data['total_score'];
        if (isset($data['result_level'])) $update_data['result_level'] = $data['result_level'];
        
        $this->db->where('id', $id);
        return $this->db->update('assessments', $update_data);
    }

    /**
     * Delete assessment
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('assessments');
    }

    /**
     * Count total assessments
     */
    public function count_all() {
        return $this->db->count_all('assessments');
    }

    /**
     * Count assessments by type
     */
    public function count_by_type($type) {
        $this->db->where('type', $type);
        return $this->db->count_all_results('assessments');
    }

    /**
     * Get recent assessments
     */
    public function get_recent($limit = 10) {
        $this->db->select('a.*, u.fname_th, u.lname_th, u.username');
        $this->db->from('assessments a');
        $this->db->join('users u', 'a.user_id = u.id', 'left');
        $this->db->order_by('a.assessment_date', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        
        $results = $query->result_array();
        foreach ($results as &$result) {
            if ($result['answers']) {
                $result['answers'] = json_decode($result['answers'], true);
            }
        }
        
        return $results;
    }

    /**
     * Get assessment statistics
     */
    public function get_statistics() {
        $stats = array();
        
        // Count by type
        $types = array('spst20', 'burnout', 'depression');
        foreach ($types as $type) {
            $stats[$type] = $this->count_by_type($type);
        }
        
        // Total assessments
        $stats['total'] = $this->count_all();
        
        return $stats;
    }
}
?>
