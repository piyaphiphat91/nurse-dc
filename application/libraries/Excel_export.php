<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Excel_export {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
    }
    
    /**
     * Export data to Excel format (HTML table with Excel headers)
     */
    public function export_users($users, $filename = null) {
        if ($filename === null) {
            $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.xls';
        }
        
        // Set headers for Excel download
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');
        
        // Start Excel content
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">' . "\n";
        echo '<head>' . "\n";
        echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">' . "\n";
        echo '<meta name="ProgId" content="Excel.Sheet">' . "\n";
        echo '<meta name="Generator" content="Microsoft Excel 11">' . "\n";
        echo '<style>' . "\n";
        echo 'table { border-collapse: collapse; }' . "\n";
        echo 'th, td { border: 1px solid #000; padding: 5px; text-align: left; }' . "\n";
        echo 'th { background-color: #f0f0f0; font-weight: bold; }' . "\n";
        echo '</style>' . "\n";
        echo '</head>' . "\n";
        echo '<body>' . "\n";
        
        // Title
        echo '<h2>รายงานข้อมูลผู้ใช้งานระบบ</h2>' . "\n";
        echo '<p>วันที่ออกรายงาน: ' . date('d/m/Y H:i:s') . '</p>' . "\n";
        echo '<br>' . "\n";
        
        // Table
        echo '<table>' . "\n";
        echo '<tr>' . "\n";
        echo '<th>ลำดับ</th>' . "\n";
        echo '<th>ID</th>' . "\n";
        echo '<th>ชื่อผู้ใช้</th>' . "\n";
        echo '<th>อีเมล</th>' . "\n";
        echo '<th>ชื่อ (ไทย)</th>' . "\n";
        echo '<th>นามสกุล (ไทย)</th>' . "\n";
        echo '<th>ชื่อ (อังกฤษ)</th>' . "\n";
        echo '<th>นามสกุล (อังกฤษ)</th>' . "\n";
        echo '<th>หน่วยงาน</th>' . "\n";
        echo '<th>ระดับผู้ใช้งาน</th>' . "\n";
        echo '<th>สถานะ</th>' . "\n";
        echo '<th>วันที่สร้าง</th>' . "\n";
        echo '<th>วันที่แก้ไข</th>' . "\n";
        echo '</tr>' . "\n";
        
        $no = 1;
        foreach ($users as $user) {
            echo '<tr>' . "\n";
            echo '<td>' . $no . '</td>' . "\n";
            echo '<td>' . $user['id'] . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['username']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['email']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['fname_th']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['lname_th']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['fname_en']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['lname_en']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($user['department_name']) . '</td>' . "\n";
            echo '<td>' . ($user['role'] == 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งานทั่วไป') . '</td>' . "\n";
            echo '<td>' . ($user['status'] == 'active' ? 'ใช้งาน' : 'ระงับ') . '</td>' . "\n";
            echo '<td>' . date('d/m/Y H:i:s', strtotime($user['created_at'])) . '</td>' . "\n";
            echo '<td>' . date('d/m/Y H:i:s', strtotime($user['updated_at'])) . '</td>' . "\n";
            echo '</tr>' . "\n";
            $no++;
        }
        
        echo '</table>' . "\n";
        
        // Summary
        echo '<br>' . "\n";
        echo '<p><strong>สรุป:</strong></p>' . "\n";
        echo '<ul>' . "\n";
        echo '<li>จำนวนผู้ใช้งานทั้งหมด: ' . count($users) . ' คน</li>' . "\n";
        
        // Count by role
        $admin_count = 0;
        $user_count = 0;
        $active_count = 0;
        $inactive_count = 0;
        
        foreach ($users as $user) {
            if ($user['role'] == 'admin') {
                $admin_count++;
            } else {
                $user_count++;
            }
            
            if ($user['status'] == 'active') {
                $active_count++;
            } else {
                $inactive_count++;
            }
        }
        
        echo '<li>ผู้ดูแลระบบ: ' . $admin_count . ' คน</li>' . "\n";
        echo '<li>ผู้ใช้งานทั่วไป: ' . $user_count . ' คน</li>' . "\n";
        echo '<li>สถานะใช้งาน: ' . $active_count . ' คน</li>' . "\n";
        echo '<li>สถานะระงับ: ' . $inactive_count . ' คน</li>' . "\n";
        echo '</ul>' . "\n";
        
        echo '</body>' . "\n";
        echo '</html>' . "\n";
        
        exit;
    }
    
    /**
     * Export data to CSV format
     */
    public function export_users_csv($users, $filename = null) {
        if ($filename === null) {
            $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';
        }
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Add BOM for UTF-8
        echo "\xEF\xBB\xBF";
        
        // Open output stream
        $output = fopen('php://output', 'w');
        
        // CSV headers
        $headers = array(
            'ลำดับ',
            'ID',
            'ชื่อผู้ใช้',
            'อีเมล',
            'ชื่อ (ไทย)',
            'นามสกุล (ไทย)',
            'ชื่อ (อังกฤษ)',
            'นามสกุล (อังกฤษ)',
            'หน่วยงาน',
            'ระดับผู้ใช้งาน',
            'สถานะ',
            'วันที่สร้าง',
            'วันที่แก้ไข'
        );
        
        fputcsv($output, $headers);
        
        // Data rows
        $no = 1;
        foreach ($users as $user) {
            $row = array(
                $no,
                $user['id'],
                $user['username'],
                $user['email'],
                $user['fname_th'],
                $user['lname_th'],
                $user['fname_en'],
                $user['lname_en'],
                $user['department_name'],
                ($user['role'] == 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งานทั่วไป'),
                ($user['status'] == 'active' ? 'ใช้งาน' : 'ระงับ'),
                date('d/m/Y H:i:s', strtotime($user['created_at'])),
                date('d/m/Y H:i:s', strtotime($user['updated_at']))
            );
            
            fputcsv($output, $row);
            $no++;
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Generate statistics report
     */
    public function export_statistics($stats, $filename = null) {
        if ($filename === null) {
            $filename = 'user_statistics_' . date('Y-m-d_H-i-s') . '.xls';
        }
        
        // Set headers for Excel download
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Start Excel content
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">' . "\n";
        echo '<head>' . "\n";
        echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">' . "\n";
        echo '<style>' . "\n";
        echo 'table { border-collapse: collapse; margin: 10px 0; }' . "\n";
        echo 'th, td { border: 1px solid #000; padding: 8px; text-align: left; }' . "\n";
        echo 'th { background-color: #f0f0f0; font-weight: bold; }' . "\n";
        echo 'h2 { color: #333; }' . "\n";
        echo '</style>' . "\n";
        echo '</head>' . "\n";
        echo '<body>' . "\n";
        
        // Title
        echo '<h2>รายงานสถิติผู้ใช้งานระบบ</h2>' . "\n";
        echo '<p>วันที่ออกรายงาน: ' . date('d/m/Y H:i:s') . '</p>' . "\n";
        echo '<br>' . "\n";
        
        // Total users
        echo '<h3>สรุปผู้ใช้งานทั้งหมด</h3>' . "\n";
        echo '<table>' . "\n";
        echo '<tr><th>รายการ</th><th>จำนวน</th></tr>' . "\n";
        echo '<tr><td>ผู้ใช้งานทั้งหมด</td><td>' . $stats['total'] . ' คน</td></tr>' . "\n";
        echo '</table>' . "\n";
        echo '<br>' . "\n";
        
        // By role
        if (isset($stats['by_role'])) {
            echo '<h3>จำแนกตามระดับผู้ใช้งาน</h3>' . "\n";
            echo '<table>' . "\n";
            echo '<tr><th>ระดับผู้ใช้งาน</th><th>จำนวน</th></tr>' . "\n";
            foreach ($stats['by_role'] as $role => $count) {
                $role_name = ($role == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งานทั่วไป';
                echo '<tr><td>' . $role_name . '</td><td>' . $count . ' คน</td></tr>' . "\n";
            }
            echo '</table>' . "\n";
            echo '<br>' . "\n";
        }
        
        // By status
        if (isset($stats['by_status'])) {
            echo '<h3>จำแนกตามสถานะ</h3>' . "\n";
            echo '<table>' . "\n";
            echo '<tr><th>สถานะ</th><th>จำนวน</th></tr>' . "\n";
            foreach ($stats['by_status'] as $status => $count) {
                $status_name = ($status == 'active') ? 'ใช้งาน' : 'ระงับ';
                echo '<tr><td>' . $status_name . '</td><td>' . $count . ' คน</td></tr>' . "\n";
            }
            echo '</table>' . "\n";
            echo '<br>' . "\n";
        }
        
        // Recent registrations
        if (isset($stats['recent'])) {
            echo '<h3>การลงทะเบียนล่าสุด</h3>' . "\n";
            echo '<table>' . "\n";
            echo '<tr><th>รายการ</th><th>จำนวน</th></tr>' . "\n";
            echo '<tr><td>ลงทะเบียนใน 30 วันที่ผ่านมา</td><td>' . $stats['recent'] . ' คน</td></tr>' . "\n";
            echo '</table>' . "\n";
        }
        
        echo '</body>' . "\n";
        echo '</html>' . "\n";
        
        exit;
    }

    /**
     * Export departments to CSV format
     */
    public function export_departments($departments, $filename = null) {
        if ($filename === null) {
            $filename = 'departments_export_' . date('Y-m-d_H-i-s') . '.csv';
        }
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');
        
        // Add BOM for UTF-8
        echo "\xEF\xBB\xBF";
        
        // Open output stream
        $output = fopen('php://output', 'w');
        
        // CSV Headers
        $headers = array(
            'รหัสหน่วยงาน',
            'ชื่อหน่วยงาน',
            'รายละเอียด',
            'จำนวนผู้ใช้งาน',
            'วันที่สร้าง',
            'อัปเดตล่าสุด'
        );
        
        fputcsv($output, $headers);
        
        // CSV Data
        foreach ($departments as $dept) {
            $row = array(
                $dept['id'],
                $dept['name'],
                $dept['description'] ?: '-',
                isset($dept['user_count']) ? $dept['user_count'] : 0,
                date('d/m/Y H:i', strtotime($dept['created_at'])),
                date('d/m/Y H:i', strtotime($dept['updated_at']))
            );
            
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit();
    }

    /**
     * Export departments to Excel format (HTML table with Excel headers)
     */
    public function export_departments_excel($departments, $filename = null) {
        if ($filename === null) {
            $filename = 'departments_export_' . date('Y-m-d_H-i-s') . '.xls';
        }
        
        // Set headers for Excel download
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');
        
        // Start Excel content
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">' . "\n";
        echo '<head>' . "\n";
        echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">' . "\n";
        echo '<meta name="ProgId" content="Excel.Sheet">' . "\n";
        echo '<meta name="Generator" content="Microsoft Excel 11">' . "\n";
        echo '<style>' . "\n";
        echo 'table { border-collapse: collapse; }' . "\n";
        echo 'th, td { border: 1px solid #000; padding: 5px; text-align: left; }' . "\n";
        echo 'th { background-color: #f0f0f0; font-weight: bold; }' . "\n";
        echo '</style>' . "\n";
        echo '</head>' . "\n";
        echo '<body>' . "\n";
        
        // Title
        echo '<h2>รายงานข้อมูลหน่วยงาน</h2>' . "\n";
        echo '<p>วันที่ออกรายงาน: ' . date('d/m/Y H:i:s') . '</p>' . "\n";
        echo '<br>' . "\n";
        
        // Table
        echo '<table>' . "\n";
        echo '<thead>' . "\n";
        echo '<tr>' . "\n";
        echo '<th>รหัสหน่วยงาน</th>' . "\n";
        echo '<th>ชื่อหน่วยงาน</th>' . "\n";
        echo '<th>รายละเอียด</th>' . "\n";
        echo '<th>จำนวนผู้ใช้งาน</th>' . "\n";
        echo '<th>วันที่สร้าง</th>' . "\n";
        echo '<th>อัปเดตล่าสุด</th>' . "\n";
        echo '</tr>' . "\n";
        echo '</thead>' . "\n";
        echo '<tbody>' . "\n";
        
        foreach ($departments as $dept) {
            echo '<tr>' . "\n";
            echo '<td>' . htmlspecialchars($dept['id']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($dept['name']) . '</td>' . "\n";
            echo '<td>' . htmlspecialchars($dept['description'] ?: '-') . '</td>' . "\n";
            echo '<td>' . (isset($dept['user_count']) ? $dept['user_count'] : 0) . '</td>' . "\n";
            echo '<td>' . date('d/m/Y H:i', strtotime($dept['created_at'])) . '</td>' . "\n";
            echo '<td>' . date('d/m/Y H:i', strtotime($dept['updated_at'])) . '</td>' . "\n";
            echo '</tr>' . "\n";
        }
        
        echo '</tbody>' . "\n";
        echo '</table>' . "\n";
        
        // Summary
        echo '<br>' . "\n";
        echo '<p><strong>จำนวนหน่วยงานทั้งหมด: ' . count($departments) . ' หน่วยงาน</strong></p>' . "\n";
        
        echo '</body>' . "\n";
        echo '</html>' . "\n";
        
        exit();
    }
}
?>
