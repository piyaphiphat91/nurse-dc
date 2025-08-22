<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Content Media Model
 * สำหรับจัดการไฟล์สื่อที่เกี่ยวข้องกับเนื้อหาเว็บ
 */
class Content_media_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงไฟล์สื่อทั้งหมด
     */
    public function get_all($limit = null, $offset = 0) {
        $this->db->select('cm.*, u.fname_th, u.lname_th, wc.title as content_title');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->join('web_contents wc', 'cm.content_id = wc.id', 'left');
        $this->db->order_by('cm.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงไฟล์สื่อตาม ID
     */
    public function get_by_id($id) {
        $this->db->select('cm.*, u.fname_th, u.lname_th, wc.title as content_title');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->join('web_contents wc', 'cm.content_id = wc.id', 'left');
        $this->db->where('cm.id', $id);
        
        return $this->db->get()->row_array();
    }

    /**
     * ดึงไฟล์สื่อของเนื้อหาหนึ่ง
     */
    public function get_by_content($content_id) {
        $this->db->select('cm.*, u.fname_th, u.lname_th');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->where('cm.content_id', $content_id);
        $this->db->order_by('cm.created_at', 'ASC');
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงไฟล์สื่อที่ไม่ได้เชื่อมโยงกับเนื้อหา
     */
    public function get_unlinked($limit = null, $offset = 0) {
        $this->db->select('cm.*, u.fname_th, u.lname_th');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->where('cm.content_id IS NULL');
        $this->db->order_by('cm.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * บันทึกไฟล์สื่อใหม่
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        
        if ($this->db->insert('content_media', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * อัปเดตข้อมูลไฟล์สื่อ
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('content_media', $data);
    }

    /**
     * ลบไฟล์สื่อ
     */
    public function delete($id) {
        // ดึงข้อมูลไฟล์ก่อนลบ
        $media = $this->get_by_id($id);
        if (!$media) {
            return false;
        }
        
        // ลบไฟล์จากระบบ
        if (file_exists($media['file_path'])) {
            unlink($media['file_path']);
        }
        
        // ลบข้อมูลจากฐานข้อมูล
        $this->db->where('id', $id);
        return $this->db->delete('content_media');
    }

    /**
     * เชื่อมโยงไฟล์สื่อกับเนื้อหา
     */
    public function link_to_content($media_id, $content_id) {
        $data = array('content_id' => $content_id);
        $this->db->where('id', $media_id);
        return $this->db->update('content_media', $data);
    }

    /**
     * ยกเลิกการเชื่อมโยงไฟล์สื่อกับเนื้อหา
     */
    public function unlink_from_content($media_id) {
        $data = array('content_id' => null);
        $this->db->where('id', $media_id);
        return $this->db->update('content_media', $data);
    }

    /**
     * ค้นหาไฟล์สื่อ
     */
    public function search($keyword, $limit = null, $offset = 0) {
        $this->db->select('cm.*, u.fname_th, u.lname_th, wc.title as content_title');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->join('web_contents wc', 'cm.content_id = wc.id', 'left');
        
        $this->db->group_start();
        $this->db->like('cm.file_name', $keyword);
        $this->db->or_like('cm.alt_text', $keyword);
        $this->db->or_like('cm.caption', $keyword);
        $this->db->group_end();
        
        $this->db->order_by('cm.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * นับจำนวนไฟล์สื่อทั้งหมด
     */
    public function count_all() {
        return $this->db->count_all('content_media');
    }

    /**
     * นับจำนวนผลการค้นหา
     */
    public function count_search($keyword) {
        $this->db->group_start();
        $this->db->like('file_name', $keyword);
        $this->db->or_like('alt_text', $keyword);
        $this->db->or_like('caption', $keyword);
        $this->db->group_end();
        
        return $this->db->count_all_results('content_media');
    }

    /**
     * ดึงสถิติไฟล์สื่อ
     */
    public function get_media_stats() {
        $stats = array();
        
        // นับจำนวนไฟล์ทั้งหมด
        $stats['total_files'] = $this->db->count_all('content_media');
        
        // นับตามประเภทไฟล์
        $this->db->select('file_type, COUNT(*) as count');
        $this->db->group_by('file_type');
        $type_counts = $this->db->get('content_media')->result_array();
        
        $stats['by_type'] = array();
        foreach ($type_counts as $type) {
            $stats['by_type'][$type['file_type']] = $type['count'];
        }
        
        // คำนวณขนาดไฟล์รวม
        $this->db->select_sum('file_size');
        $size_result = $this->db->get('content_media')->row_array();
        $stats['total_size'] = $size_result['file_size'] ? $size_result['file_size'] : 0;
        
        // นับไฟล์ที่ไม่ได้เชื่อมโยง
        $this->db->where('content_id IS NULL');
        $stats['unlinked_files'] = $this->db->count_all_results('content_media');
        
        return $stats;
    }

    /**
     * ดึงไฟล์สื่อล่าสุด
     */
    public function get_recent($limit = 10) {
        $this->db->select('cm.*, u.fname_th, u.lname_th');
        $this->db->from('content_media cm');
        $this->db->join('users u', 'cm.uploaded_by = u.id', 'left');
        $this->db->order_by('cm.created_at', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }

    /**
     * ตรวจสอบว่าไฟล์เป็นรูปภาพหรือไม่
     */
    public function is_image($file_type) {
        $image_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
        return in_array(strtolower($file_type), $image_types);
    }

    /**
     * สร้าง URL สำหรับไฟล์
     */
    public function generate_file_url($file_path) {
        // แปลง path เป็น URL
        $base_url = base_url();
        $file_url = str_replace(FCPATH, $base_url, $file_path);
        return $file_url;
    }

    /**
     * สร้างชื่อไฟล์ที่ไม่ซ้ำ
     */
    public function generate_unique_filename($original_name, $upload_path) {
        $file_info = pathinfo($original_name);
        $name = $file_info['filename'];
        $extension = isset($file_info['extension']) ? '.' . $file_info['extension'] : '';
        
        $counter = 1;
        $new_name = $name . $extension;
        
        while (file_exists($upload_path . $new_name)) {
            $new_name = $name . '_' . $counter . $extension;
            $counter++;
        }
        
        return $new_name;
    }

    /**
     * ตรวจสอบขนาดไฟล์
     */
    public function validate_file_size($file_size, $max_size = null) {
        if ($max_size === null) {
            // ดึงจากการตั้งค่า (5MB default)
            $max_size = 5 * 1024 * 1024; // 5MB
        }
        
        return $file_size <= $max_size;
    }

    /**
     * ตรวจสอบประเภทไฟล์
     */
    public function validate_file_type($file_type, $allowed_types = null) {
        if ($allowed_types === null) {
            // ประเภทไฟล์ที่อนุญาตเริ่มต้น
            $allowed_types = array(
                'image/jpeg', 'image/jpg', 'image/png', 
                'image/gif', 'image/webp'
            );
        }
        
        return in_array(strtolower($file_type), $allowed_types);
    }

    /**
     * ลบไฟล์ที่ไม่ได้ใช้งาน (orphaned files)
     */
    public function cleanup_orphaned_files() {
        // ดึงไฟล์ที่ไม่ได้เชื่อมโยงและเก่ากว่า 7 วัน
        $this->db->where('content_id IS NULL');
        $this->db->where('created_at <', date('Y-m-d H:i:s', strtotime('-7 days')));
        $orphaned_files = $this->db->get('content_media')->result_array();
        
        $deleted_count = 0;
        foreach ($orphaned_files as $file) {
            if ($this->delete($file['id'])) {
                $deleted_count++;
            }
        }
        
        return $deleted_count;
    }

    /**
     * ดึงไฟล์สื่อของผู้ใช้คนหนึ่ง
     */
    public function get_by_user($user_id, $limit = null, $offset = 0) {
        $this->db->select('cm.*, wc.title as content_title');
        $this->db->from('content_media cm');
        $this->db->join('web_contents wc', 'cm.content_id = wc.id', 'left');
        $this->db->where('cm.uploaded_by', $user_id);
        $this->db->order_by('cm.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * อัปเดต alt text และ caption
     */
    public function update_metadata($id, $alt_text, $caption) {
        $data = array(
            'alt_text' => $alt_text,
            'caption' => $caption
        );
        
        $this->db->where('id', $id);
        return $this->db->update('content_media', $data);
    }
}

