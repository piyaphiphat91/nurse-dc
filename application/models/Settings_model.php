<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get setting value by key
     */
    public function get($key) {
        try {
            // Check if settings table exists
            if (!$this->table_exists('settings')) {
                $this->create_settings_table();
            }
            
            $this->db->where('setting_key', $key);
            $query = $this->db->get('settings');
            
            if ($query->num_rows() > 0) {
                $row = $query->row_array();
                return $row['setting_value'];
            }
            
            return null;
        } catch (Exception $e) {
            // Log error and return null
            log_message('error', 'Settings_model get() error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if table exists
     */
    private function table_exists($table_name) {
        try {
            $query = $this->db->query("SHOW TABLES LIKE '$table_name'");
            return $query->num_rows() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Create settings table if not exists
     */
    private function create_settings_table() {
        try {
            $sql = "CREATE TABLE IF NOT EXISTS `settings` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `setting_key` varchar(100) NOT NULL,
                `setting_value` text,
                `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `setting_key` (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $this->db->query($sql);
            
            // Insert default settings
            $this->insert_default_settings();
            
            return true;
        } catch (Exception $e) {
            log_message('error', 'Settings_model create_settings_table() error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Insert default settings
     */
    private function insert_default_settings() {
        try {
            $default_settings = array(
                array(
                    'setting_key' => 'footer_text',
                    'setting_value' => 'ระบบฐานข้อมูลพยาบาล © ' . date('Y') . ' สงวนลิขสิทธิ์',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ),
                array(
                    'setting_key' => 'system_name',
                    'setting_value' => 'ระบบฐานข้อมูลพยาบาล',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ),
                array(
                    'setting_key' => 'version',
                    'setting_value' => '1.0.0',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                )
            );
            
            foreach ($default_settings as $setting) {
                // Check if setting already exists
                $this->db->where('setting_key', $setting['setting_key']);
                $query = $this->db->get('settings');
                
                if ($query->num_rows() == 0) {
                    $this->db->insert('settings', $setting);
                }
            }
            
            return true;
        } catch (Exception $e) {
            log_message('error', 'Settings_model insert_default_settings() error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Set setting value
     */
    public function set($key, $value) {
        try {
            // Check if settings table exists
            if (!$this->table_exists('settings')) {
                $this->create_settings_table();
            }
            
            $this->db->where('setting_key', $key);
            $query = $this->db->get('settings');
            
            $data = array(
                'setting_key' => $key,
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            if ($query->num_rows() > 0) {
                // Update existing setting
                $this->db->where('setting_key', $key);
                return $this->db->update('settings', $data);
            } else {
                // Insert new setting
                $data['created_at'] = date('Y-m-d H:i:s');
                return $this->db->insert('settings', $data);
            }
        } catch (Exception $e) {
            log_message('error', 'Settings_model set() error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all settings
     */
    public function get_all() {
        try {
            // Check if settings table exists
            if (!$this->table_exists('settings')) {
                $this->create_settings_table();
            }
            
            $query = $this->db->get('settings');
            $settings = array();
            
            foreach ($query->result_array() as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            
            return $settings;
        } catch (Exception $e) {
            log_message('error', 'Settings_model get_all() error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get footer text
     */
    public function get_footer_text() {
        $footer_text = $this->get('footer_text');
        if ($footer_text === null) {
            // Default footer text
            $default_footer = 'ระบบฐานข้อมูลพยาบาล © ' . date('Y') . ' สงวนลิขสิทธิ์';
            $this->set('footer_text', $default_footer);
            return $default_footer;
        }
        return $footer_text;
    }

    /**
     * Update footer text
     */
    public function update_footer_text($text) {
        return $this->set('footer_text', $text);
    }

    /**
     * Get system name
     */
    public function get_system_name() {
        $system_name = $this->get('system_name');
        if ($system_name === null) {
            $default_name = 'ระบบฐานข้อมูลพยาบาล';
            $this->set('system_name', $default_name);
            return $default_name;
        }
        return $system_name;
    }

    /**
     * Update system name
     */
    public function update_system_name($name) {
        return $this->set('system_name', $name);
    }
}
