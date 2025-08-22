<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_user_data($user_id) {
        error_log('Profile_model: Attempting to get user data for user_id: ' . $user_id);
        $this->db->select('id, fname_th, lname_th, email, created_at, updated_at');
        $query = $this->db->get_where('users', array('id' => $user_id));
        $user = $query->row_array();
        
        if ($user) {
            error_log('Profile_model: Raw user data retrieved: ' . print_r($user, true));
            // Decode encrypted data if needed
            $user['fullname'] = trim($user['fname_th'] . ' ' . $user['lname_th']);
            $user['email'] = $this->decode_email($user['email']);
            $user['fname_th'] = $this->decode_data($user['fname_th']);
            $user['lname_th'] = $this->decode_data($user['lname_th']);
            
            // Set default values for missing columns
            $user['department'] = isset($user['department']) ? $user['department'] : 'ไม่ระบุ';
            $user['position'] = isset($user['position']) ? $user['position'] : 'ไม่ระบุ';
            $user['profile_picture'] = isset($user['profile_picture']) ? $user['profile_picture'] : null;
            error_log('Profile_model: Decoded user data: ' . print_r($user, true));
        } else {
            error_log('Profile_model: No user data found for user_id: ' . $user_id);
        }
        
        return $user;
    }
    
    private $encryption_key = null;
    private $encryption_iv = null;
    
    private function get_encryption_key() {
        if ($this->encryption_key === null) {
            error_log('Profile_model: Attempting to get encryption key.');
            // ดึง encryption key จากตาราง encryption_keys
            $query = $this->db->get('encryption_keys');
            $result = $query->row_array();
            
            if ($result) {
                error_log('Profile_model: Raw encryption_keys data: ' . print_r($result, true));
                if (isset($result['key_value'])) {
                    $this->encryption_key = $result['key_value'];
                    $this->encryption_iv = isset($result['encryption_iv']) ? $result['encryption_iv'] : substr($this->encryption_key, 0, 16);
                    error_log('Profile_model: Using key_value from encryption_keys table.');
                } else if (isset($result['encryption_key'])) {
                    // Fallback: ลองหาคอลัมน์ encryption_key
                    $this->encryption_key = $result['encryption_key'];
                    $this->encryption_iv = isset($result['encryption_iv']) ? $result['encryption_iv'] : substr($this->encryption_key, 0, 16);
                    error_log('Profile_model: Using encryption_key from encryption_keys table.');
                } else {
                    // หากไม่มี key ในฐานข้อมูล หรือไม่มีคอลัมน์ key_value
                    // ลองหาคอลัมน์อื่นที่อาจเก็บ key ไว้
                    $columns = array_keys($result);
                    
                    // ลองหาคอลัมน์ที่อาจเป็น key
                    $possible_key_columns = array('key', 'secret_key', 'aes_key', 'cipher_key', 'encrypt_key');
                    foreach ($possible_key_columns as $col) {
                        if (in_array($col, $columns)) {
                            $this->encryption_key = $result[$col];
                            error_log('Profile_model: Found key in column: ' . $col);
                            break;
                        }
                    }
                    
                    // ลองหาคอลัมน์ที่อาจเป็น IV
                    $possible_iv_columns = array('iv', 'initialization_vector', 'aes_iv', 'cipher_iv');
                    foreach ($possible_iv_columns as $col) {
                        if (in_array($col, $columns)) {
                            $this->encryption_iv = $result[$col];
                            error_log('Profile_model: Found IV in column: ' . $col);
                            break;
                        }
                    }
                }
                
                // หากยังไม่มี key ให้ใช้ค่าเริ่มต้น (ไม่แนะนำในการใช้งานจริง)
                if ($this->encryption_key === null) {
                    $this->encryption_key = 'default-key-32-characters-long!';
                    error_log('Profile_model: Using default encryption key.');
                }
                
                // หากยังไม่มี IV ให้สร้างจาก key
                if ($this->encryption_iv === null) {
                    $this->encryption_iv = substr($this->encryption_key, 0, 16);
                    error_log('Profile_model: Using default encryption IV from key.');
                }
            } else {
                error_log('Profile_model: No data found in encryption_keys table. Using default key.');
                // หากไม่มี key ในฐานข้อมูล ให้ใช้ค่าเริ่มต้น (ไม่แนะนำในการใช้งานจริง)
                $this->encryption_key = 'default-key-32-characters-long!';
                $this->encryption_iv = substr($this->encryption_key, 0, 16);
            }
        }
        
        error_log('Profile_model: Final encryption key: ' . $this->encryption_key . ' IV: ' . $this->encryption_iv);
        return array(
            'key' => $this->encryption_key,
            'iv' => $this->encryption_iv
        );
    }
    
    private function decode_data($data) {
        if (empty($data)) {
            return $data;
        }
        
        try {
            $encryption = $this->get_encryption_key();
            
            // ถอดรหัส AES-256-CBC
            $decoded = openssl_decrypt($data, 'AES-256-CBC', $encryption['key'], 0, $encryption['iv']);
            
            // ตรวจสอบว่าถอดรหัสสำเร็จหรือไม่
            if ($decoded === false) {
                error_log('Profile_model: Failed to decrypt data directly. Trying base64 decode first.');
                // หากถอดรหัสไม่สำเร็จ ลองถอดรหัสแบบ base64 ก่อน
                $base64_decoded = base64_decode($data);
                if ($base64_decoded !== false) {
                    $decoded = openssl_decrypt($base64_decoded, 'AES-256-CBC', $encryption['key'], 0, $encryption['iv']);
                    if ($decoded !== false) {
                        error_log('Profile_model: Successfully decrypted data after base64 decode.');
                        return $decoded;
                    }
                }
                
                // หากยังไม่สำเร็จ คืนค่าเดิม
                error_log('Profile_model: Failed to decrypt data. Returning original data.');
                return $data;
            }
            
            error_log('Profile_model: Successfully decrypted data.');
            return $decoded;
            
        } catch (Exception $e) {
            error_log('Profile_model: Exception during data decryption: ' . $e->getMessage());
            // หากเกิด error ให้คืนค่าเดิม
            return $data;
        }
    }
    
    private function decode_email($email) {
        if (empty($email)) {
            return $email;
        }
        
        try {
            $encryption = $this->get_encryption_key();
            
            // ถอดรหัส AES-256-CBC
            $decoded = openssl_decrypt($email, 'AES-256-CBC', $encryption['key'], 0, $encryption['iv']);
            
            // ตรวจสอบว่าถอดรหัสสำเร็จหรือไม่
            if ($decoded === false) {
                error_log('Profile_model: Failed to decrypt email directly. Trying base64 decode first.');
                // หากถอดรหัสไม่สำเร็จ ลองถอดรหัสแบบ base64 ก่อน
                $base64_decoded = base64_decode($email);
                if ($base64_decoded !== false) {
                    $decoded = openssl_decrypt($base64_decoded, 'AES-256-CBC', $encryption['key'], 0, $encryption['iv']);
                    if ($decoded !== false) {
                        error_log('Profile_model: Successfully decrypted email after base64 decode.');
                        return $decoded;
                    }
                }
                
                // หากยังไม่สำเร็จ คืนค่าเดิม
                error_log('Profile_model: Failed to decrypt email. Returning original email.');
                return $email;
            }
            
            error_log('Profile_model: Successfully decrypted email.');
            return $decoded;
            
        } catch (Exception $e) {
            error_log('Profile_model: Exception during email decryption: ' . $e->getMessage());
            // หากเกิด error ให้คืนค่าเดิม
            return $email;
        }
    }

    public function update_user_data($user_id, $data) {
        // Placeholder: Replace with actual database query to update user data
        $this->db->where('id', $user_id);
        return $this->db->update('users', $data);
    }

    public function verify_password($user_id, $current_password) {
        // Placeholder: Replace with actual database query to verify password
        $query = $this->db->get_where('users', array('id' => $user_id));
        $user = $query->row_array();

        if ($user) {
            // Use password_verify for PHP 5.5+ or a custom bcrypt implementation
            return password_verify($current_password, $user['password']);
        }
        return FALSE;
    }

    public function update_password($user_id, $hashed_password) {
        // Placeholder: Replace with actual database query to update password
        $this->db->where('id', $user_id);
        return $this->db->update('users', array('password' => $hashed_password, 'updated_at' => date('Y-m-d H:i:s')));
    }
}
?>

