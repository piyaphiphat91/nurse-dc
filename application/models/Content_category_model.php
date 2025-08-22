<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Content Category Model
 * สำหรับจัดการหมวดหมู่เนื้อหาเว็บ
 */
class Content_category_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * ดึงหมวดหมู่ทั้งหมด
     */
    public function get_all($status = 'active') {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('display_order', 'ASC');
        $this->db->order_by('name', 'ASC');
        
        return $this->db->get('content_categories')->result_array();
    }

    /**
     * ดึงหมวดหมู่ตาม ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('content_categories')->row_array();
    }

    /**
     * ดึงหมวดหมู่ตาม slug
     */
    public function get_by_slug($slug) {
        $this->db->where('slug', $slug);
        $this->db->where('status', 'active');
        return $this->db->get('content_categories')->row_array();
    }

    /**
     * สร้างหมวดหมู่ใหม่
     */
    public function create($data) {
        // สร้าง slug อัตโนมัติถ้าไม่มี
        if (empty($data['slug'])) {
            $data['slug'] = $this->generate_slug($data['name']);
        } else {
            $data['slug'] = $this->generate_slug($data['slug']);
        }
        
        // ตรวจสอบ slug ซ้ำ
        $data['slug'] = $this->ensure_unique_slug($data['slug']);
        
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if ($this->db->insert('content_categories', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    /**
     * อัปเดตหมวดหมู่
     */
    public function update($id, $data) {
        // อัปเดต slug ถ้ามีการเปลี่ยนแปลง
        if (isset($data['name']) || isset($data['slug'])) {
            $current = $this->get_by_id($id);
            if ($current) {
                if (isset($data['slug']) && !empty($data['slug'])) {
                    $new_slug = $this->generate_slug($data['slug']);
                } else {
                    $new_slug = $this->generate_slug($data['name']);
                }
                
                // ตรวจสอบ slug ซ้ำ (ยกเว้นตัวเอง)
                if ($new_slug !== $current['slug']) {
                    $data['slug'] = $this->ensure_unique_slug($new_slug, $id);
                }
            }
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id);
        return $this->db->update('content_categories', $data);
    }

    /**
     * ลบหมวดหมู่
     */
    public function delete($id) {
        // ตรวจสอบว่ามีเนื้อหาในหมวดหมู่นี้หรือไม่
        $this->db->where('category_id', $id);
        $content_count = $this->db->count_all_results('content_category_relations');
        
        if ($content_count > 0) {
            return false; // ไม่สามารถลบได้เพราะมีเนื้อหาอยู่
        }
        
        $this->db->where('id', $id);
        return $this->db->delete('content_categories');
    }

    /**
     * เปลี่ยนสถานะหมวดหมู่
     */
    public function change_status($id, $status) {
        $allowed_status = array('active', 'inactive');
        if (!in_array($status, $allowed_status)) {
            return false;
        }
        
        $data = array(
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id);
        return $this->db->update('content_categories', $data);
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
        return $this->db->update('content_categories', $data);
    }

    /**
     * ดึงหมวดหมู่พร้อมจำนวนเนื้อหา
     */
    public function get_with_content_count($status = 'active') {
        $this->db->select('cc.*, COUNT(ccr.content_id) as content_count');
        $this->db->from('content_categories cc');
        $this->db->join('content_category_relations ccr', 'cc.id = ccr.category_id', 'left');
        
        if ($status) {
            $this->db->where('cc.status', $status);
        }
        
        $this->db->group_by('cc.id');
        $this->db->order_by('cc.display_order', 'ASC');
        $this->db->order_by('cc.name', 'ASC');
        
        return $this->db->get()->result_array();
    }

    /**
     * ดึงหมวดหมู่ของเนื้อหาหนึ่ง
     */
    public function get_by_content($content_id) {
        $this->db->select('cc.*');
        $this->db->from('content_categories cc');
        $this->db->join('content_category_relations ccr', 'cc.id = ccr.category_id');
        $this->db->where('ccr.content_id', $content_id);
        $this->db->where('cc.status', 'active');
        $this->db->order_by('cc.name', 'ASC');
        
        return $this->db->get()->result_array();
    }

    /**
     * เพิ่มเนื้อหาเข้าหมวดหมู่
     */
    public function add_content($category_id, $content_id) {
        // ตรวจสอบว่ามีการเชื่อมโยงอยู่แล้วหรือไม่
        $this->db->where('category_id', $category_id);
        $this->db->where('content_id', $content_id);
        if ($this->db->count_all_results('content_category_relations') > 0) {
            return true; // มีอยู่แล้ว
        }
        
        $data = array(
            'category_id' => $category_id,
            'content_id' => $content_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        return $this->db->insert('content_category_relations', $data);
    }

    /**
     * ลบเนื้อหาออกจากหมวดหมู่
     */
    public function remove_content($category_id, $content_id) {
        $this->db->where('category_id', $category_id);
        $this->db->where('content_id', $content_id);
        return $this->db->delete('content_category_relations');
    }

    /**
     * อัปเดตหมวดหมู่ของเนื้อหา
     */
    public function update_content_categories($content_id, $category_ids) {
        // ลบการเชื่อมโยงเดิมทั้งหมด
        $this->db->where('content_id', $content_id);
        $this->db->delete('content_category_relations');
        
        // เพิ่มการเชื่อมโยงใหม่
        if (!empty($category_ids)) {
            foreach ($category_ids as $category_id) {
                $this->add_content($category_id, $content_id);
            }
        }
        
        return true;
    }

    /**
     * ค้นหาหมวดหมู่
     */
    public function search($keyword, $status = null) {
        $this->db->group_start();
        $this->db->like('name', $keyword);
        $this->db->or_like('description', $keyword);
        $this->db->group_end();
        
        if ($status) {
            $this->db->where('status', $status);
        }
        
        $this->db->order_by('name', 'ASC');
        
        return $this->db->get('content_categories')->result_array();
    }

    /**
     * นับจำนวนหมวดหมู่
     */
    public function count_all($status = null) {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('content_categories');
    }

    /**
     * ดึงสถิติหมวดหมู่
     */
    public function get_category_stats() {
        $stats = array();
        
        // นับตามสถานะ
        $this->db->select('status, COUNT(*) as count');
        $this->db->group_by('status');
        $status_counts = $this->db->get('content_categories')->result_array();
        
        foreach ($status_counts as $status) {
            $stats[$status['status']] = $status['count'];
        }
        
        // เพิ่มค่าเริ่มต้นถ้าไม่มี
        $default_stats = array('active' => 0, 'inactive' => 0);
        $stats = array_merge($default_stats, $stats);
        
        // นับทั้งหมด
        $stats['total'] = array_sum($stats);
        
        return $stats;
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
        return $this->db->count_all_results('content_categories') > 0;
    }
}

