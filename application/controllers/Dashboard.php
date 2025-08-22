<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Department_model');
        $this->load->model('Assessment_model');
        $this->load->model('Settings_model');
        $this->load->model('Service_stats_model');
        $this->load->library('session');
        $this->load->helper('url');
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    /**
     * Dashboard index page
     */
    public function index() {
        $data = array();
        
        // Page info
        $data['page_title'] = 'แดชบอร์ด';
        $data['breadcrumbs'] = array(
            array('title' => 'หน้าหลัก')
        );
        
        // Get statistics
        $data['total_users'] = $this->User_model->count_all();
        $data['total_departments'] = $this->Department_model->count_all();
        $data['total_assessments'] = $this->Assessment_model->count_all();
        
        // Get assessment statistics
        $data['assessment_stats'] = $this->Assessment_model->get_statistics();
        
        // Get recent assessments
        $data['recent_assessments'] = $this->Assessment_model->get_recent(5);
        
        // Get current user info
        $data['current_user'] = $this->User_model->get_by_id($this->session->userdata('user_id'));
        
        // Additional stats for Material Dashboard
        $data['admin_count'] = $this->User_model->count_by_role('admin');
        $data['user_count'] = $this->User_model->count_by_role('user');
        $data['recent_users'] = $this->User_model->get_recent_users(5);
        
        // Get department statistics for table
        $data['department_stats'] = $this->Department_model->get_with_user_count();
        
        // Get footer text from settings
        $data['footer_text'] = $this->Settings_model->get_footer_text();
        
        $data['content'] = $this->load->view('dashboard/dashboard_no_login', $data, TRUE);
        $this->load->view('layouts/top_nav_layout', $data);
    }

    /**
     * Get daily service stats for dashboard
     */
    public function get_daily_stats_for_dashboard() {
        // Set JSON header
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            $today = date('Y-m-d');
            
            // Get today's daily service stats
            $daily_stats = $this->Service_stats_model->get_daily_stats_by_date($today);
            
            if (empty($daily_stats)) {
                echo json_encode(array(
                    'success' => true,
                    'message' => 'ไม่มีข้อมูลการให้บริการวันนี้',
                    'summary' => array(
                        'total_opd' => 0,
                        'total_ipd' => 0,
                        'opd_online' => 0,
                        'opd_onsite' => 0,
                        'ipd_online' => 0,
                        'ipd_onsite' => 0,
                        'reporting_departments' => 0,
                        'bed_utilization' => 0,
                        'current_total' => 0,
                        'target_beds' => 0
                    )
                ));
                return;
            }
            
            // Calculate summary data
            $summary = array(
                'total_opd' => 0,
                'total_ipd' => 0,
                'opd_online' => 0,
                'opd_onsite' => 0,
                'ipd_online' => 0,
                'ipd_onsite' => 0,
                'reporting_departments' => count($daily_stats),
                'current_total' => 0,
                'target_beds' => 0
            );
            
            foreach ($daily_stats as $stat) {
                // Calculate totals for summary only
                $summary['opd_online'] += (int)$stat['opd_online'];
                $summary['opd_onsite'] += (int)$stat['opd_onsite'];
                $summary['ipd_online'] += (int)$stat['ipd_online'];
                $summary['ipd_onsite'] += (int)$stat['ipd_onsite'];
                $summary['current_total'] += (int)$stat['current_total'];
                $summary['target_beds'] += (int)$stat['target_beds'];
            }
            
            // Calculate final summary
            // Calculate final summary (OPD = Online + Onsite, IPD = Online + Onsite)
            $summary['total_opd'] = $summary['opd_online'] + $summary['opd_onsite'];
            $summary['total_ipd'] = $summary['ipd_online'] + $summary['ipd_onsite'];
            $summary['bed_utilization'] = $summary['target_beds'] > 0 ? 
                round(($summary['current_total'] / $summary['target_beds']) * 100, 1) : 0;
            
            echo json_encode(array(
                'success' => true,
                'message' => 'ดึงข้อมูลสำเร็จ',
                'summary' => $summary
            ));
            
        } catch (Exception $e) {
            echo json_encode(array(
                'success' => false,
                'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
            ));
        }
    }
}
?>
