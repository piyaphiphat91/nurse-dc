<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pages Controller
 * สำหรับแสดงเนื้อหาเว็บสาธารณะ
 */
class Pages extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // โหลด libraries และ models ที่จำเป็น
        $this->load->library('session');
        $this->load->helper(array('url', 'text'));
        
        // โหลด models
        $this->load->model('Content_model');
        $this->load->model('Content_category_model');
    }

    /**
     * แสดงเนื้อหาตาม slug
     */
    public function view($slug) {
        $content = $this->Content_model->get_by_slug($slug);
        
        if (!$content) {
            show_404();
        }
        
        $data = array();
        $data['content'] = $content;
        
        // ดึงหมวดหมู่ของเนื้อหานี้
        $data['content_categories'] = $this->Content_category_model->get_by_content($content['id']);
        
        // ดึงเนื้อหาที่เกี่ยวข้อง (ในหมวดหมู่เดียวกัน)
        if (!empty($data['content_categories'])) {
            $related_contents = array();
            foreach ($data['content_categories'] as $category) {
                $category_contents = $this->Content_model->get_by_category($category['id'], 5);
                foreach ($category_contents as $related_content) {
                    if ($related_content['id'] != $content['id']) {
                        $related_contents[] = $related_content;
                    }
                }
            }
            $data['related_contents'] = array_slice($related_contents, 0, 5);
        } else {
            $data['related_contents'] = array();
        }
        
        // ตั้งค่า meta tags สำหรับ SEO
        $data['page_title'] = $content['meta_title'] ? $content['meta_title'] : $content['title'];
        $data['meta_description'] = $content['meta_description'] ? $content['meta_description'] : $content['excerpt'];
        $data['meta_keywords'] = $content['meta_keywords'];
        
        $this->load->view('pages/content', $data);
    }

    /**
     * แสดงเนื้อหาในหมวดหมู่
     */
    public function category($slug) {
        $category = $this->Content_category_model->get_by_slug($slug);
        
        if (!$category) {
            show_404();
        }
        
        $data = array();
        
        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('category/' . $slug);
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // นับจำนวนเนื้อหาในหมวดหมู่
        $total_rows = $this->Content_model->count_by_category($category['id']);
        $config['total_rows'] = $total_rows;
        $this->pagination->initialize($config);
        
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        
        // ดึงเนื้อหาในหมวดหมู่
        $contents = $this->Content_model->get_by_category($category['id'], $config['per_page'], $page);
        
        $data['category'] = $category;
        $data['contents'] = $contents;
        $data['pagination'] = $this->pagination->create_links();
        
        // ตั้งค่า meta tags
        $data['page_title'] = 'หมวดหมู่: ' . $category['name'];
        $data['meta_description'] = $category['description'];
        
        $this->load->view('pages/category', $data);
    }

    /**
     * หน้าแสดงเนื้อหาทั้งหมด
     */
    public function index() {
        $data = array();
        
        // การค้นหา
        $search = $this->input->get('search');
        
        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('pages');
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // นับจำนวนทั้งหมด
        if ($search) {
            $total_rows = $this->Content_model->count_search($search, 'published');
        } else {
            $total_rows = $this->Content_model->count_all('published');
        }
        
        $config['total_rows'] = $total_rows;
        $this->pagination->initialize($config);
        
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        
        // ดึงเนื้อหาที่เผยแพร่แล้ว
        if ($search) {
            $contents = $this->Content_model->search($search, $config['per_page'], $page, 'published');
        } else {
            $contents = $this->Content_model->get_published($config['per_page'], $page);
        }
        
        $data['contents'] = $contents;
        $data['search'] = $search;
        $data['pagination'] = $this->pagination->create_links();
        
        // ดึงหมวดหมู่ทั้งหมด
        $data['categories'] = $this->Content_category_model->get_all();
        
        // ตั้งค่า meta tags
        $data['page_title'] = 'เนื้อหาทั้งหมด';
        $data['meta_description'] = 'รวมเนื้อหาและบทความต่างๆ';
        
        $this->load->view('pages/index', $data);
    }

    /**
     * ค้นหาเนื้อหา
     */
    public function search() {
        $keyword = $this->input->get('q');
        
        if (empty($keyword)) {
            redirect('pages');
        }
        
        $data = array();
        
        // Pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('pages/search');
        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        
        // นับจำนวนผลการค้นหา
        $total_rows = $this->Content_model->count_search($keyword, 'published');
        $config['total_rows'] = $total_rows;
        $this->pagination->initialize($config);
        
        $page = $this->input->get('page') ? $this->input->get('page') : 0;
        
        // ค้นหาเนื้อหา
        $contents = $this->Content_model->search($keyword, $config['per_page'], $page, 'published');
        
        $data['contents'] = $contents;
        $data['keyword'] = $keyword;
        $data['total_results'] = $total_rows;
        $data['pagination'] = $this->pagination->create_links();
        
        // ตั้งค่า meta tags
        $data['page_title'] = 'ผลการค้นหา: ' . $keyword;
        $data['meta_description'] = 'ผลการค้นหาสำหรับ "' . $keyword . '"';
        
        $this->load->view('pages/search', $data);
    }

    /**
     * RSS Feed
     */
    public function rss() {
        // ดึงเนื้อหาล่าสุด 20 รายการ
        $contents = $this->Content_model->get_published(20);
        
        $data = array();
        $data['contents'] = $contents;
        $data['site_title'] = 'ระบบจัดการเนื้อหา';
        $data['site_description'] = 'เนื้อหาและบทความล่าสุด';
        $data['site_url'] = base_url();
        
        header('Content-Type: application/rss+xml; charset=utf-8');
        $this->load->view('pages/rss', $data);
    }

    /**
     * Sitemap XML
     */
    public function sitemap() {
        // ดึงเนื้อหาที่เผยแพร่แล้วทั้งหมด
        $contents = $this->Content_model->get_published();
        
        // ดึงหมวดหมู่ทั้งหมด
        $categories = $this->Content_category_model->get_all();
        
        $data = array();
        $data['contents'] = $contents;
        $data['categories'] = $categories;
        $data['site_url'] = base_url();
        
        header('Content-Type: application/xml; charset=utf-8');
        $this->load->view('pages/sitemap', $data);
    }
}

