<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Content Model
 * สำหรับจัดการเนื้อหาเว็บแบบ text editor (page builder)
 */
class Content_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงเนื้อหาทั้งหมด
     */
    public function get_all($limit = null, $offset = 0, $status = null) {
        $this->db->select('wc.*, u.fname_th, u.lname_th, u.email as author_email');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        
        if ($status) {
            $this->db->where('wc.status', $status);
        }
        
        $this->db->order_by('wc.display_order', 'ASC');
        $this->db->order_by('wc.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงเนื้อหาตาม ID
     */
    public function get_by_id($id) {
        $this->db->select('wc.*, u.fname_th, u.lname_th, u.email as author_email');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        $this->db->where('wc.id', $id);
        
        return $this->db->get()->row_array();
    }

    /**
     * ดึงเนื้อหาตาม slug
     */
    public function get_by_slug($slug) {
        $this->db->select('wc.*, u.fname_th, u.lname_th, u.email as author_email');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        $this->db->where('wc.slug', $slug);
        $this->db->where('wc.status', 'published');
        
        return $this->db->get()->row_array();
    }

    /**
     * ดึงเนื้อหาที่เผยแพร่แล้ว
     */
    public function get_published($limit = null, $offset = 0) {
        return $this->get_all($limit, $offset, 'published');
    }

    /**
     * สร้างเนื้อหาใหม่
     */
    public function create($data) {
        // สร้าง slug อัตโนมัติถ้าไม่มี
        if (empty($data['slug'])) {
            $data['slug'] = $this->generate_slug($data['title']);
        } else {
            $data['slug'] = $this->generate_slug($data['slug']);
        }
        
        // ตรวจสอบ slug ซ้ำ
        $data['slug'] = $this->ensure_unique_slug($data['slug']);
        
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if ($this->db->insert('web_contents', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * อัปเดตเนื้อหา
     */
    public function update($id, $data) {
        // อัปเดต slug ถ้ามีการเปลี่ยนแปลง
        if (isset($data['title']) || isset($data['slug'])) {
            $current = $this->get_by_id($id);
            if ($current) {
                if (isset($data['slug']) && !empty($data['slug'])) {
                    $new_slug = $this->generate_slug($data['slug']);
                } else {
                    $new_slug = $this->generate_slug($data['title']);
                }
                
                // ตรวจสอบ slug ซ้ำ (ยกเว้นตัวเอง)
                if ($new_slug !== $current['slug']) {
                    $data['slug'] = $this->ensure_unique_slug($new_slug, $id);
                }
            }
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id);
        return $this->db->update('web_contents', $data);
    }

    /**
     * ลบเนื้อหา
     */
    public function delete($id) {
        // ลบไฟล์สื่อที่เกี่ยวข้อง
        $this->delete_content_media($id);
        
        $this->db->where('id', $id);
        return $this->db->delete('web_contents');
    }

    /**
     * ค้นหาเนื้อหา
     */
    public function search($keyword, $limit = null, $offset = 0, $status = null) {
        $this->db->select('wc.*, u.fname_th, u.lname_th, u.email as author_email');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        
        $this->db->group_start();
        $this->db->like('wc.title', $keyword);
        $this->db->or_like('wc.content', $keyword);
        $this->db->or_like('wc.excerpt', $keyword);
        $this->db->group_end();
        
        if ($status) {
            $this->db->where('wc.status', $status);
        }
        
        $this->db->order_by('wc.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * นับจำนวนเนื้อหาทั้งหมด
     */
    public function count_all($status = null) {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('web_contents');
    }

    /**
     * นับจำนวนผลการค้นหา
     */
    public function count_search($keyword, $status = null) {
        $this->db->group_start();
        $this->db->like('title', $keyword);
        $this->db->or_like('content', $keyword);
        $this->db->or_like('excerpt', $keyword);
        $this->db->group_end();
        
        if ($status) {
            $this->db->where('status', $status);
        }
        
        return $this->db->count_all_results('web_contents');
    }

    /**
     * เปลี่ยนสถานะเนื้อหา
     */
    public function change_status($id, $status) {
        $allowed_status = array('draft', 'published', 'archived');
        if (!in_array($status, $allowed_status)) {
            return false;
        }
        
        $data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('web_contents', $data);
    }

    /**
     * อัปเดตลำดับการแสดงผล
     */
    public function update_display_order($id, $order) {
        $data = array(
            'display_order' => (int)$order,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('web_contents', $data);
    }

    /**
     * ดึงเนื้อหาตามหมวดหมู่
     */
    public function get_by_category($category_id, $limit = null, $offset = 0, $status = 'published') {
        $this->db->select('wc.*, u.fname_th, u.lname_th, u.email as author_email');
        $this->db->from('web_contents wc');
        $this->db->join('content_category_relations ccr', 'wc.id = ccr.content_id');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        $this->db->where('ccr.category_id', $category_id);
        $this->db->where('wc.status', $status);
        $this->db->order_by('wc.display_order', 'ASC');
        $this->db->order_by('wc.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * สร้าง slug จากข้อความ
     */
    private function generate_slug($text) {
        // แปลงเป็นตัวพิมพ์เล็ก
        $slug = strtolower($text);
        
        // แทนที่ช่องว่างด้วย -
        $slug = preg_replace('/\s+/', '-', $slug);
        
        // ลบอักขระพิเศษ
        $slug = preg_replace('/[^a-z0-9\-_]/', '', $slug);
        
        // ลบ - ที่ซ้ำกัน
        $slug = preg_replace('/-+/', '-', $slug);
        
        // ลบ - ที่อยู่หน้าและหลัง
        $slug = trim($slug, '-');
        
        return $slug;
    }

    /**
     * ตรวจสอบและสร้าง slug ที่ไม่ซ้ำ
     */
    private function ensure_unique_slug($slug, $exclude_id = null) {
        $original_slug = $slug;
        $counter = 1;
        
        while ($this->slug_exists($slug, $exclude_id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * ตรวจสอบว่า slug มีอยู่แล้วหรือไม่
     */
    private function slug_exists($slug, $exclude_id = null) {
        $this->db->where('slug', $slug);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->count_all_results('web_contents') > 0;
    }

    /**
     * ลบไฟล์สื่อที่เกี่ยวข้องกับเนื้อหา
     */
    private function delete_content_media($content_id) {
        // ดึงรายการไฟล์
        $this->db->where('content_id', $content_id);
        $media_files = $this->db->get('content_media')->result_array();
        
        // ลบไฟล์จากระบบ
        foreach ($media_files as $media) {
            if (file_exists($media['file_path'])) {
                unlink($media['file_path']);
            }
        }
        
        // ลบข้อมูลจากฐานข้อมูล
        $this->db->where('content_id', $content_id);
        return $this->db->delete('content_media');
    }

    /**
     * ดึงสถิติเนื้อหา
     */
    public function get_content_stats() {
        $stats = array();
        
        // นับตามสถานะ
        $this->db->select('status, COUNT(*) as count');
        $this->db->group_by('status');
        $status_counts = $this->db->get('web_contents')->result_array();
        
        foreach ($status_counts as $status) {
            $stats[$status['status']] = $status['count'];
        }
        
        // เพิ่มค่าเริ่มต้นถ้าไม่มี
        $default_stats = array('draft' => 0, 'published' => 0, 'archived' => 0);
        $stats = array_merge($default_stats, $stats);
        
        // นับทั้งหมด
        $stats['total'] = array_sum($stats);
        
        return $stats;
    }

    /**
     * ดึงเนื้อหาล่าสุด
     */
    public function get_recent($limit = 5) {
        $this->db->select('wc.*, u.fname_th, u.lname_th');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        $this->db->order_by('wc.created_at', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }

    /**
     * ตรวจสอบสิทธิ์ในการแก้ไขเนื้อหา
     */
    public function can_edit($content_id, $user_id, $user_role) {
        // Admin สามารถแก้ไขได้ทั้งหมด
        if ($user_role === 'admin') {
            return true;
        }
        
        // ผู้เขียนสามารถแก้ไขเนื้อหาของตัวเองได้
        $this->db->where('id', $content_id);
        $this->db->where('author_id', $user_id);
        return $this->db->count_all_results('web_contents') > 0;
    }

    /**
     * ดึงเนื้อหาของผู้เขียนคนหนึ่ง
     */
    public function get_by_author($author_id, $limit = null, $offset = 0) {
        $this->db->select('wc.*, u.fname_th, u.lname_th');
        $this->db->from('web_contents wc');
        $this->db->join('users u', 'wc.author_id = u.id', 'left');
        $this->db->where('wc.author_id', $author_id);
        $this->db->order_by('wc.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result_array();
    }
}

