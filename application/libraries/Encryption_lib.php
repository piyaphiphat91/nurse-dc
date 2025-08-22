<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Encryption Library for CodeIgniter
 * 
 * ไลบรารีสำหรับการเข้ารหัสและถอดรหัสข้อมูลผู้ใช้งาน
 * ใช้ AES-256-CBC encryption algorithm
 * 
 * @package    CodeIgniter
 * @subpackage Libraries
 * @category   Encryption
 * @author     Manus AI Assistant
 * @version    1.0
 */
class Encryption_lib {
    
    private $CI;
    private $encryption_key;
    private $cipher_method;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->CI =& get_instance();
        
        // กำหนด encryption key และ cipher method
        $this->encryption_key = $this->get_encryption_key();
        $this->cipher_method = 'AES-256-CBC';
        
        // ตรวจสอบว่า OpenSSL extension ถูกโหลดแล้ว
        if (!extension_loaded('openssl')) {
            show_error('OpenSSL extension is required for encryption functionality.');
        }
        
        // ใช้ error_log แทน log_message
        error_log('Encryption_lib: Library Initialized');
    }
    
    /**
     * เข้ารหัสข้อมูล
     * 
     * @param string $data ข้อมูลที่ต้องการเข้ารหัส
     * @return string|false ข้อมูลที่เข้ารหัสแล้ว หรือ false หากเกิดข้อผิดพลาด
     */
    public function encrypt($data) {
        if (empty($data)) {
            return $data;
        }
        
        try {
            // สร้าง initialization vector (IV)
            $iv_length = openssl_cipher_iv_length($this->cipher_method);
            $iv = $this->generate_random_bytes($iv_length);
            
            // เข้ารหัสข้อมูล
            $encrypted = openssl_encrypt($data, $this->cipher_method, $this->encryption_key, OPENSSL_RAW_DATA, $iv);
            
            if ($encrypted === false) {
                error_log('Encryption_lib: Encryption failed - ' . openssl_error_string());
                return false;
            }
            
            // รวม IV กับข้อมูลที่เข้ารหัส
            $result = $iv . $encrypted;
            
            // encode เป็น base64 เพื่อเก็บในฐานข้อมูล
            return base64_encode($result);
            
        } catch (Exception $e) {
            error_log('Encryption_lib: Encryption error - ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * สร้าง random bytes สำหรับ IV
     * รองรับ PHP 5.6
     */
    private function generate_random_bytes($length) {
        // ลองใช้ openssl_random_pseudo_bytes ก่อน (PHP 5.3+)
        if (function_exists('openssl_random_pseudo_bytes')) {
            $bytes = openssl_random_pseudo_bytes($length, $strong);
            if ($bytes !== false && $strong === true) {
                return $bytes;
            }
        }
        
        // ลองใช้ mcrypt_create_iv (PHP 5.3+)
        if (function_exists('mcrypt_create_iv')) {
            $bytes = mcrypt_create_iv($length, MCRYPT_DEV_URANDOM);
            if ($bytes !== false) {
                return $bytes;
            }
        }
        
        // ใช้ /dev/urandom หากมี
        if (@is_readable('/dev/urandom')) {
            $file = fopen('/dev/urandom', 'rb');
            if ($file !== false) {
                $bytes = fread($file, $length);
                fclose($file);
                if (strlen($bytes) === $length) {
                    return $bytes;
                }
            }
        }
        
        // fallback ใช้ mt_rand (ไม่ปลอดภัยมาก แต่ใช้ได้)
        $bytes = '';
        for ($i = 0; $i < $length; $i++) {
            $bytes .= chr(mt_rand(0, 255));
        }
        return $bytes;
    }
    
    /**
     * ถอดรหัสข้อมูล
     * 
     * @param string $encrypted_data ข้อมูลที่เข้ารหัสแล้ว
     * @return string|false ข้อมูลที่ถอดรหัสแล้ว หรือ false หากเกิดข้อผิดพลาด
     */
    public function decrypt($encrypted_data) {
        if (empty($encrypted_data)) {
            return $encrypted_data;
        }
        
        // ตรวจสอบว่าข้อมูลเป็น base64 หรือไม่
        if (!$this->is_base64($encrypted_data)) {
            // ถ้าไม่ใช่ base64 แสดงว่าเป็นข้อมูลที่ไม่ได้เข้ารหัส
            return $encrypted_data;
        }
        
        try {
            // decode จาก base64
            $data = base64_decode($encrypted_data);
            
            if ($data === false) {
                error_log('Encryption_lib: Base64 decode failed');
                return $encrypted_data; // คืนค่าเดิมแทน false
            }
            
            // ตรวจสอบความยาวของข้อมูล
            $iv_length = openssl_cipher_iv_length($this->cipher_method);
            if (strlen($data) < $iv_length) {
                // ข้อมูลสั้นเกินไป ไม่ใช่ข้อมูลที่เข้ารหัส
                return $encrypted_data;
            }
            
            // แยก IV และข้อมูลที่เข้ารหัส
            $iv = substr($data, 0, $iv_length);
            $encrypted = substr($data, $iv_length);
            
            // ตรวจสอบความยาวของ IV
            if (strlen($iv) !== $iv_length) {
                // IV ไม่ถูกต้อง ไม่ใช่ข้อมูลที่เข้ารหัส
                return $encrypted_data;
            }
            
            // ถอดรหัสข้อมูล
            $decrypted = openssl_decrypt($encrypted, $this->cipher_method, $this->encryption_key, OPENSSL_RAW_DATA, $iv);
            
            if ($decrypted === false) {
                error_log('Encryption_lib: Decryption failed - ' . openssl_error_string());
                return $encrypted_data; // คืนค่าเดิมแทน false
            }
            
            return $decrypted;
            
        } catch (Exception $e) {
            error_log('Encryption_lib: Decryption error - ' . $e->getMessage());
            return $encrypted_data; // คืนค่าเดิมแทน false
        }
    }
    
    /**
     * เข้ารหัสข้อมูลผู้ใช้งานหลายฟิลด์
     * 
     * @param array $user_data ข้อมูลผู้ใช้งาน
     * @return array ข้อมูลที่เข้ารหัสแล้ว
     */
    public function encrypt_user_data($user_data) {
        $encrypted_fields = ['username', 'fname_th', 'lname_th', 'fname_en', 'lname_en', 'email'];
        
        foreach ($encrypted_fields as $field) {
            if (isset($user_data[$field]) && !empty($user_data[$field])) {
                $encrypted_value = $this->encrypt($user_data[$field]);
                if ($encrypted_value !== false) {
                    $user_data[$field] = $encrypted_value;
                } else {
                    error_log("Encryption_lib: Failed to encrypt field - {$field}");
                }
            }
        }
        
        return $user_data;
    }
    
    /**
     * ถอดรหัสข้อมูลผู้ใช้งานหลายฟิลด์
     * 
     * @param array $user_data ข้อมูลผู้ใช้งานที่เข้ารหัสแล้ว
     * @return array ข้อมูลที่ถอดรหัสแล้ว
     */
    public function decrypt_user_data($user_data) {
        $encrypted_fields = ['username', 'fname_th', 'lname_th', 'fname_en', 'lname_en', 'email'];
        
        foreach ($encrypted_fields as $field) {
            if (isset($user_data[$field]) && !empty($user_data[$field])) {
                $decrypted_value = $this->decrypt($user_data[$field]);
                // decrypt method จะคืนค่าเดิมหากไม่สามารถถอดรหัสได้
                $user_data[$field] = $decrypted_value;
            }
        }
        
        return $user_data;
    }
    
    /**
     * ถอดรหัสข้อมูลผู้ใช้งานหลายคน
     * 
     * @param array $users_data array ของข้อมูลผู้ใช้งานหลายคน
     * @return array ข้อมูลที่ถอดรหัสแล้ว
     */
    public function decrypt_users_data($users_data) {
        if (!is_array($users_data)) {
            return $users_data;
        }
        
        foreach ($users_data as $key => $user_data) {
            $users_data[$key] = $this->decrypt_user_data($user_data);
        }
        
        return $users_data;
    }
    
    /**
     * ตรวจสอบว่าข้อมูลถูกเข้ารหัสแล้วหรือไม่
     * 
     * @param string $data ข้อมูลที่ต้องการตรวจสอบ
     * @return bool true หากเป็นข้อมูลที่เข้ารหัสแล้ว
     */
    public function is_encrypted($data) {
        if (empty($data)) {
            return false;
        }
        
        // ตรวจสอบว่าเป็น base64 หรือไม่
        if (!preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $data)) {
            return false;
        }
        
        // ลองถอดรหัส หากถอดรหัสได้แสดงว่าเป็นข้อมูลที่เข้ารหัสแล้ว
        $decrypted = $this->decrypt($data);
        return $decrypted !== false;
    }
    
    /**
     * สร้าง hash สำหรับการค้นหาข้อมูลที่เข้ารหัส
     * 
     * @param string $data ข้อมูลต้นฉบับ
     * @return string hash value
     */
    public function create_search_hash($data) {
        if (empty($data)) {
            return '';
        }
        
        // ใช้ SHA-256 สำหรับสร้าง hash ที่สามารถใช้ค้นหาได้
        return hash('sha256', strtolower(trim($data)) . $this->encryption_key);
    }
    
    /**
     * เข้ารหัสข้อมูลสำหรับการค้นหา
     * 
     * @param array $user_data ข้อมูลผู้ใช้งาน
     * @return array ข้อมูลที่เพิ่ม search hash
     */
    public function add_search_hashes($user_data) {
        $searchable_fields = ['username', 'email'];
        
        foreach ($searchable_fields as $field) {
            if (isset($user_data[$field]) && !empty($user_data[$field])) {
                $hash_field = $field . '_hash';
                $user_data[$hash_field] = $this->create_search_hash($user_data[$field]);
            }
        }
        
        return $user_data;
    }
    
    /**
     * ดึง encryption key จาก config หรือ environment
     * 
     * @return string encryption key
     */
    private function get_encryption_key() {
        // ลองดึงจาก environment variable ก่อน
        $key = getenv('NURSE_ENCRYPTION_KEY');
        
        if (!$key) {
            // ถ้าไม่มีใน environment ให้ใช้ค่าจาก config
            $this->CI->config->load('encryption', TRUE);
            $encryption_config = $this->CI->config->item('encryption');
            $key = isset($encryption_config['key']) ? $encryption_config['key'] : null;
        }
        
        if (!$key) {
            // ถ้ายังไม่มี ให้ใช้ค่า default (ไม่แนะนำสำหรับ production)
            $key = 'NurseSystem2024SecretKey!@#$%^&*()1234567890ABCDEF';
            // เขียน error ลง error log แทนการใช้ log_message
            error_log('Encryption_lib: Using default encryption key. Please set NURSE_ENCRYPTION_KEY environment variable.');
        }
        
        // ตรวจสอบความยาวของ key
        if (strlen($key) < 32) {
            show_error('Encryption key must be at least 32 characters long.');
        }
        
        return $key;
    }
    
    /**
     * สร้าง encryption key แบบสุ่ม
     * รองรับ PHP 5.6
     */
    public function generate_key($length = 64) {
        $bytes = $this->generate_random_bytes($length / 2);
        return bin2hex($bytes);
    }
    
    /**
     * ตรวจสอบว่าข้อมูลเป็น base64 หรือไม่
     * 
     * @param string $data ข้อมูลที่ต้องการตรวจสอบ
     * @return bool true หากเป็น base64
     */
    private function is_base64($data) {
        if (empty($data)) {
            return false;
        }
        
        // ตรวจสอบ pattern ของ base64
        if (!preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $data)) {
            return false;
        }
        
        // ตรวจสอบว่า decode ได้หรือไม่
        $decoded = base64_decode($data, true);
        if ($decoded === false) {
            return false;
        }
        
        // ตรวจสอบว่า encode กลับได้เหมือนเดิมหรือไม่
        return base64_encode($decoded) === $data;
    }
    
    /**
     * เข้ารหัสข้อมูลฟิลด์เดียว
     * 
     * @param string $data ข้อมูลที่ต้องการเข้ารหัส
     * @return string ข้อมูลที่เข้ารหัสแล้ว
     */
    public function encrypt_field($data) {
        return $this->encrypt($data);
    }
    
    /**
     * ถอดรหัสข้อมูลฟิลด์เดียว
     * 
     * @param string $encrypted_data ข้อมูลที่เข้ารหัสแล้ว
     * @return string ข้อมูลที่ถอดรหัสแล้ว
     */
    public function decrypt_field($encrypted_data) {
        return $this->decrypt($encrypted_data);
    }

    /**
     * ทดสอบการทำงานของ encryption/decryption
     * 
     * @return array ผลการทดสอบ
     */
    public function test_encryption() {
        $test_data = [
            'username' => 'test_user',
            'fname_th' => 'ทดสอบ',
            'lname_th' => 'ระบบ',
            'fname_en' => 'Test',
            'lname_en' => 'System',
            'email' => 'test@example.com'
        ];
        
        $results = [];
        
        foreach ($test_data as $field => $value) {
            $encrypted = $this->encrypt($value);
            $decrypted = $this->decrypt($encrypted);
            
            $results[$field] = [
                'original' => $value,
                'encrypted' => $encrypted,
                'decrypted' => $decrypted,
                'success' => ($value === $decrypted)
            ];
        }
        
        return $results;
    }
}

