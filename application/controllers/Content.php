<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Content Controller
 * สำหรับจัดการเนื้อหาเว็บแบบ text editor (page builder)
 * เฉพาะผู้ดูแลระบบ (admin) เท่านั้น
 */
class Content extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // โหลด libraries และ models ที่จำเป็น
        $this->load->library('session');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(array('url', 'form', 'file'));
        
        // โหลด models
        $this->load->model('Content_model');
        $this->load->model('Content_media_model');
        $this->load->model('Content_category_model');
        $this->load->model('User_model');
        
        // ตรวจสอบการเข้าสู่ระบบและสิทธิ์ admin
        $this->check_admin_access();
    }

    /**
     * ตรวจสอบสิทธิ์ admin
     */
    private function check_admin_access() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        if ($this->session->userdata('role') !== 'admin') {
            show_error('คุณไม่มีสิทธิ์เข้าถึงหน้านี้', 403, 'ไม่มีสิทธิ์เข้าถึง');
        }
    }

    /**
     * หน้าแสดงรายการเนื้อหาทั้งหมด
     */
    public function index() {
        $data = array();
        
        // การค้นหา
        $search = $this->input->get('search');
        $status = $this->input->get('status');
        
        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('content/index');
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // นับจำนวนทั้งหมด
        if ($search) {
            $total_rows = $this->Content_model->count_search($search, $status);
        } else {
            $total_rows = $this->Content_model->count_all($status);
        }
        
        $config['total_rows'] = $total_rows;
        $this->pagination->initialize($config);
        
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        
        // ดึงข้อมูลเนื้อหา
        if ($search) {
            $contents = $this->Content_model->search($search, $config['per_page'], $page, $status);
        } else {
            $contents = $this->Content_model->get_all($config['per_page'], $page, $status);
        }
        
        // ดึงสถิติ
        $stats = $this->Content_model->get_content_stats();
        
        $data['contents'] = $contents;
        $data['stats'] = $stats;
        $data['search'] = $search;
        $data['status'] = $status;
        $data['pagination'] = $this->pagination->create_links();
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/index', $data);
    }

    /**
     * หน้าสร้างเนื้อหาใหม่
     */
    public function create() {
        $data = array();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'หัวข้อ', 'required|max_length[255]');
            $this->form_validation->set_rules('content', 'เนื้อหา', 'required');
            $this->form_validation->set_rules('status', 'สถานะ', 'required|in_list[draft,published,archived]');
            
            if ($this->form_validation->run() === TRUE) {
                $content_data = array(
                    'title' => $this->input->post('title'),
                    'slug' => $this->input->post('slug'),
                    'content' => $this->input->post('content'),
                    'excerpt' => $this->input->post('excerpt'),
                    'featured_image' => $this->input->post('featured_image'),
                    'status' => $this->input->post('status'),
                    'display_order' => $this->input->post('display_order') ? $this->input->post('display_order') : 0,
                    'meta_title' => $this->input->post('meta_title'),
                    'meta_description' => $this->input->post('meta_description'),
                    'meta_keywords' => $this->input->post('meta_keywords'),
                    'author_id' => $this->session->userdata('user_id')
                );
                
                $content_id = $this->Content_model->create($content_data);
                
                if ($content_id) {
                    // อัปเดตหมวดหมู่
                    $categories = $this->input->post('categories');
                    if ($categories) {
                        $this->Content_category_model->update_content_categories($content_id, $categories);
                    }
                    
                    $this->session->set_flashdata('success', 'สร้างเนื้อหาเรียบร้อยแล้ว');
                    redirect('content/edit/' . $content_id);
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการสร้างเนื้อหา');
                }
            }
        }
        
        // ดึงหมวดหมู่
        $data['categories'] = $this->Content_category_model->get_all();
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/create', $data);
    }

    /**
     * หน้าแก้ไขเนื้อหา
     */
    public function edit($id) {
        $content = $this->Content_model->get_by_id($id);
        if (!$content) {
            show_404();
        }
        
        $data = array();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'หัวข้อ', 'required|max_length[255]');
            $this->form_validation->set_rules('content', 'เนื้อหา', 'required');
            $this->form_validation->set_rules('status', 'สถานะ', 'required|in_list[draft,published,archived]');
            
            if ($this->form_validation->run() === TRUE) {
                $content_data = array(
                    'title' => $this->input->post('title'),
                    'slug' => $this->input->post('slug'),
                    'content' => $this->input->post('content'),
                    'excerpt' => $this->input->post('excerpt'),
                    'featured_image' => $this->input->post('featured_image'),
                    'status' => $this->input->post('status'),
                    'display_order' => $this->input->post('display_order') ? $this->input->post('display_order') : 0,
                    'meta_title' => $this->input->post('meta_title'),
                    'meta_description' => $this->input->post('meta_description'),
                    'meta_keywords' => $this->input->post('meta_keywords')
                );
                
                if ($this->Content_model->update($id, $content_data)) {
                    // อัปเดตหมวดหมู่
                    $categories = $this->input->post('categories');
                    $this->Content_category_model->update_content_categories($id, $categories);
                    
                    $this->session->set_flashdata('success', 'อัปเดตเนื้อหาเรียบร้อยแล้ว');
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการอัปเดตเนื้อหา');
                }
                
                redirect('content/edit/' . $id);
            }
        }
        
        // ดึงข้อมูลเนื้อหา
        $data['content'] = $content;
        
        // ดึงหมวดหมู่ทั้งหมด
        $data['categories'] = $this->Content_category_model->get_all();
        
        // ดึงหมวดหมู่ของเนื้อหานี้
        $content_categories = $this->Content_category_model->get_by_content($id);
        $data['content_category_ids'] = array_column($content_categories, 'id');
        
        // ดึงไฟล์สื่อของเนื้อหานี้
        $data['media_files'] = $this->Content_media_model->get_by_content($id);
        
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/edit', $data);
    }

    /**
     * หน้าดูเนื้อหา
     */
    public function view($id) {
        $content = $this->Content_model->get_by_id($id);
        if (!$content) {
            show_404();
        }
        
        $data = array();
        $data['content'] = $content;
        
        // ดึงหมวดหมู่ของเนื้อหานี้
        $data['content_categories'] = $this->Content_category_model->get_by_content($id);
        
        // ดึงไฟล์สื่อของเนื้อหานี้
        $data['media_files'] = $this->Content_media_model->get_by_content($id);
        
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/view', $data);
    }

    /**
     * ลบเนื้อหา
     */
    public function delete($id) {
        $content = $this->Content_model->get_by_id($id);
        if (!$content) {
            show_404();
        }
        
        if ($this->Content_model->delete($id)) {
            $this->session->set_flashdata('success', 'ลบเนื้อหาเรียบร้อยแล้ว');
        } else {
            $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการลบเนื้อหา');
        }
        
        redirect('content');
    }

    /**
     * เปลี่ยนสถานะเนื้อหา (AJAX)
     */
    public function change_status() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        $result = $this->Content_model->change_status($id, $status);
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => $result));
    }

    /**
     * อัปเดตลำดับการแสดงผล (AJAX)
     */
    public function update_order() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $id = $this->input->post('id');
        $order = $this->input->post('order');
        
        $result = $this->Content_model->update_display_order($id, $order);
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => $result));
    }

    /**
     * อัปโหลดไฟล์ (AJAX)
     */
    public function upload_file() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $response = array('success' => false, 'message' => '', 'file_url' => '');
        
        // ตั้งค่าการอัปโหลด
        $upload_path = './uploads/content/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }
        
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['max_size'] = 5120; // 5MB
        $config['encrypt_name'] = TRUE;
        
        $this->upload->initialize($config);
        
        if ($this->upload->do_upload('file')) {
            $upload_data = $this->upload->data();
            
            // บันทึกข้อมูลไฟล์ลงฐานข้อมูล
            $media_data = array(
                'content_id' => $this->input->post('content_id') ? $this->input->post('content_id') : null,
                'file_name' => $upload_data['orig_name'],
                'file_path' => $upload_data['full_path'],
                'file_url' => base_url('uploads/content/' . $upload_data['file_name']),
                'file_type' => $upload_data['file_type'],
                'file_size' => $upload_data['file_size'] * 1024, // แปลงเป็น bytes
                'uploaded_by' => $this->session->userdata('user_id')
            );
            
            $media_id = $this->Content_media_model->create($media_data);
            
            if ($media_id) {
                $response['success'] = true;
                $response['message'] = 'อัปโหลดไฟล์เรียบร้อยแล้ว';
                $response['file_url'] = $media_data['file_url'];
                $response['media_id'] = $media_id;
            } else {
                $response['message'] = 'เกิดข้อผิดพลาดในการบันทึกข้อมูลไฟล์';
            }
        } else {
            $response['message'] = $this->upload->display_errors('', '');
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    /**
     * ลบไฟล์ (AJAX)
     */
    public function delete_file() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $media_id = $this->input->post('media_id');
        $result = $this->Content_media_model->delete($media_id);
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => $result));
    }

    /**
     * หน้าจัดการไฟล์สื่อ
     */
    public function media() {
        $data = array();
        
        // การค้นหา
        $search = $this->input->get('search');
        
        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('content/media');
        $config['per_page'] = 20;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // นับจำนวนทั้งหมด
        if ($search) {
            $total_rows = $this->Content_media_model->count_search($search);
        } else {
            $total_rows = $this->Content_media_model->count_all();
        }
        
        $config['total_rows'] = $total_rows;
        $this->pagination->initialize($config);
        
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        
        // ดึงข้อมูลไฟล์สื่อ
        if ($search) {
            $media_files = $this->Content_media_model->search($search, $config['per_page'], $page);
        } else {
            $media_files = $this->Content_media_model->get_all($config['per_page'], $page);
        }
        
        // ดึงสถิติ
        $stats = $this->Content_media_model->get_media_stats();
        
        $data['media_files'] = $media_files;
        $data['stats'] = $stats;
        $data['search'] = $search;
        $data['pagination'] = $this->pagination->create_links();
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/media', $data);
    }

    /**
     * หน้าจัดการหมวดหมู่
     */
    public function categories() {
        $data = array();
        
        if ($this->input->post('action') === 'create') {
            $this->form_validation->set_rules('name', 'ชื่อหมวดหมู่', 'required|max_length[255]');
            
            if ($this->form_validation->run() === TRUE) {
                $category_data = array(
                    'name' => $this->input->post('name'),
                    'slug' => $this->input->post('slug'),
                    'description' => $this->input->post('description'),
                    'display_order' => $this->input->post('display_order') ? $this->input->post('display_order') : 0,
                    'status' => $this->input->post('status') ? $this->input->post('status') : 'active'
                );
                
                if ($this->Content_category_model->create($category_data)) {
                    $this->session->set_flashdata('success', 'สร้างหมวดหมู่เรียบร้อยแล้ว');
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการสร้างหมวดหมู่');
                }
                
                redirect('content/categories');
            }
        }
        
        // ดึงหมวดหมู่พร้อมจำนวนเนื้อหา
        $data['categories'] = $this->Content_category_model->get_with_content_count();
        $data['stats'] = $this->Content_category_model->get_category_stats();
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/categories', $data);
    }

    /**
     * แก้ไขหมวดหมู่
     */
    public function edit_category($id) {
        $category = $this->Content_category_model->get_by_id($id);
        if (!$category) {
            show_404();
        }
        
        $data = array();
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'ชื่อหมวดหมู่', 'required|max_length[255]');
            
            if ($this->form_validation->run() === TRUE) {
                $category_data = array(
                    'name' => $this->input->post('name'),
                    'slug' => $this->input->post('slug'),
                    'description' => $this->input->post('description'),
                    'display_order' => $this->input->post('display_order') ? $this->input->post('display_order') : 0,
                    'status' => $this->input->post('status')
                );
                
                if ($this->Content_category_model->update($id, $category_data)) {
                    $this->session->set_flashdata('success', 'อัปเดตหมวดหมู่เรียบร้อยแล้ว');
                } else {
                    $this->session->set_flashdata('error', 'เกิดข้อผิดพลาดในการอัปเดตหมวดหมู่');
                }
                
                redirect('content/categories');
            }
        }
        
        $data['category'] = $category;
        $data['current_user'] = $this->session->userdata();
        
        $this->load->view('content/edit_category', $data);
    }

    /**
     * ลบหมวดหมู่
     */
    public function delete_category($id) {
        $category = $this->Content_category_model->get_by_id($id);
        if (!$category) {
            show_404();
        }
        
        if ($this->Content_category_model->delete($id)) {
            $this->session->set_flashdata('success', 'ลบหมวดหมู่เรียบร้อยแล้ว');
        } else {
            $this->session->set_flashdata('error', 'ไม่สามารถลบหมวดหมู่ได้ เนื่องจากมีเนื้อหาในหมวดหมู่นี้');
        }
        
        redirect('content/categories');
    }

    /**
     * บันทึกอัตโนมัติ (AJAX)
     */
    public function auto_save() {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $content_id = $this->input->post('content_id');
        $content_data = array(
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'excerpt' => $this->input->post('excerpt')
        );
        
        if ($content_id) {
            $result = $this->Content_model->update($content_id, $content_data);
        } else {
            $content_data['author_id'] = $this->session->userdata('user_id');
            $content_data['status'] = 'draft';
            $result = $this->Content_model->create($content_data);
        }
        
        header('Content-Type: application/json');
        echo json_encode(array('success' => $result, 'content_id' => $result));
    }

    /**
     * ดูตัวอย่างเนื้อหา
     */
    public function preview($id) {
        $content = $this->Content_model->get_by_id($id);
        if (!$content) {
            show_404();
        }
        
        $data = array();
        $data['content'] = $content;
        $data['content_categories'] = $this->Content_category_model->get_by_content($id);
        
        $this->load->view('content/preview', $data);
    }
}

