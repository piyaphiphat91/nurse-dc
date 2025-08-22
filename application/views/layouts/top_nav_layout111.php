<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ระบบฐานข้อมูลพยาบาล' : 'ระบบฐานข้อมูลพยาบาล'; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: 'Sarabun', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding-top: 80px; /* Space for fixed navbar */
        }
        
        /* Top Navigation Styles */
        .top-navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            padding: 0.5rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand .material-icons-round {
            font-size: 2rem;
            margin-right: 0.5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem;
            border-radius: 50%;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.75rem 1rem;
            margin: 0 0.25rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateY(-2px);
        }
        
        .navbar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-nav .nav-link .material-icons-round {
            font-size: 1.2rem;
            margin-right: 0.5rem;
        }
        
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-top: 0.5rem;
        }
        
        .dropdown-item {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }
        
        .dropdown-item .material-icons-round {
            font-size: 1.1rem;
            margin-right: 0.75rem;
        }
        
        /* Main Content */
        .main-content {
            background: #f8f9fa;
            min-height: calc(100vh - 80px);
            border-radius: 2rem 2rem 0 0;
            margin-top: 1rem;
            padding: 2rem;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }
        
        .breadcrumb-item {
            color: #6c757d;
            font-weight: 500;
        }
        
        .breadcrumb-item.active {
            color: #495057;
            font-weight: 600;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: #6c757d;
            font-weight: 600;
        }
        
        /* Cards */
        .card {
            border-radius: 1rem;
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
            border: none;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 40px 0 rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            border-radius: 1rem 1rem 0 0;
            border-bottom: none;
            background: transparent;
        }
        
        /* Gradient Backgrounds */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .bg-gradient-success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .bg-gradient-warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .bg-gradient-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }
        
        .bg-gradient-info {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
        }
        
        /* Icon Shapes */
        .icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            color: white;
        }
        
        .icon-lg {
            width: 56px;
            height: 56px;
        }
        
        .icon-shape {
            border-radius: 0.75rem;
        }
        
        .border-radius-xl {
            border-radius: 1rem;
        }
        
        .shadow-primary {
            box-shadow: 0 4px 20px 0 rgba(102, 126, 234, 0.15);
        }
        
        .shadow-success {
            box-shadow: 0 4px 20px 0 rgba(79, 172, 254, 0.15);
        }
        
        .shadow-warning {
            box-shadow: 0 4px 20px 0 rgba(250, 112, 154, 0.15);
        }
        
        .shadow-danger {
            box-shadow: 0 4px 20px 0 rgba(255, 107, 107, 0.15);
        }
        
        .shadow-info {
            box-shadow: 0 4px 20px 0 rgba(116, 185, 255, 0.15);
        }
        
        /* Responsive */
        @media (max-width: 991.98px) {
            .navbar-nav {
                background: rgba(255, 255, 255, 0.1);
                border-radius: 1rem;
                margin-top: 1rem;
                padding: 1rem;
            }
            
            .main-content {
                padding: 1rem;
                margin-top: 0.5rem;
            }
        }
        
        /* User Profile Dropdown */
        .user-profile {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .user-profile:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            text-decoration: none;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
        }
        
        .user-info h6 {
            margin: 0;
            font-weight: 600;
            font-size: 0.9rem;
            line-height: 1.2;
        }
        
        .user-info small {
            opacity: 0.9;
            font-size: 0.75rem;
            line-height: 1.3;
            display: block;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg top-navbar">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand" href="<?php echo base_url('dashboard'); ?>">
                <span class="material-icons-round">local_hospital</span>
                ระบบฐานข้อมูลพยาบาล
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: none; color: white;">
                <span class="material-icons-round">menu</span>
            </button>
            
            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : ''; ?>" href="<?php echo base_url('dashboard'); ?>">
                            <span class="material-icons-round">dashboard</span>
                            แดชบอร์ด
                        </a>
                    </li>
                    
                    <!-- Assessment Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (strpos(uri_string(), 'assessment') !== false) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="material-icons-round">psychology</span>
                            แบบประเมิน
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo base_url('assessment/spst20'); ?>">
                                <span class="material-icons-round">quiz</span>
                                แบบวัดความเครียด (SPST-20)
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('assessment/burnout'); ?>">
                                <span class="material-icons-round">local_fire_department</span>
                                ประเมินภาวะหมดไฟ (Burnout)
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('assessment/depression'); ?>">
                                <span class="material-icons-round">sentiment_very_dissatisfied</span>
                                แบบคัดกรองโรคซึมเศร้า
                            </a></li>
                        </ul>
                    </li>
                    
                    <!-- Service Statistics Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (strpos(uri_string(), 'service') !== false) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="material-icons-round">bar_chart</span>
                            สถิติการให้บริการ
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/daily'); ?>">
                                <span class="material-icons-round">today</span>
                                บันทึกข้อมูลรายวัน
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/history'); ?>">
                                <span class="material-icons-round">history</span>
                                ประวัติข้อมูลรายวัน
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/monthly'); ?>">
                                <span class="material-icons-round">calendar_month</span>
                                บันทึกข้อมูลรายเดือน
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/monthly_history'); ?>">
                                <span class="material-icons-round">event_note</span>
                                ประวัติข้อมูลรายเดือน
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/monthly_30q'); ?>">
                                <span class="material-icons-round">assignment</span>
                                บันทึกข้อมูลรายเดือน (30 ข้อ)
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('service_stats/monthly_30q_history'); ?>">
                                <span class="material-icons-round">assignment_turned_in</span>
                                ประวัติข้อมูลรายเดือน (30 ข้อ)
                            </a></li>
                        </ul>
                    </li>
                    
                    <!-- Admin Menu (Only for Admin) -->
                    <?php if ($this->session->userdata('role') == 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo (strpos(uri_string(), 'admin') !== false) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="material-icons-round">admin_panel_settings</span>
                            จัดการระบบ
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/users'); ?>">
                                <span class="material-icons-round">people</span>
                                จัดการผู้ใช้งาน
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/departments'); ?>">
                                <span class="material-icons-round">business</span>
                                จัดการหน่วยงาน
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/content'); ?>">
                                <span class="material-icons-round">article</span>
                                จัดการเนื้อหาเว็บ
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/content/media'); ?>">
                                <span class="material-icons-round">perm_media</span>
                                จัดการไฟล์สื่อ
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/content/categories'); ?>">
                                <span class="material-icons-round">category</span>
                                จัดการหมวดหมู่
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('admin/reports'); ?>">
                                <span class="material-icons-round">assessment</span>
                                รายงานระบบ
                            </a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <!-- User Profile -->
                <div class="navbar-nav">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-profile" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <span class="material-icons-round">person</span>
                            </div>
                            <div class="user-info">
                                <h6><?php echo $this->session->userdata('fname_th') . ' ' . $this->session->userdata('lname_th'); ?></h6>
                                <small>
                                    <?php 
                                    // Debug: แสดงข้อมูล session
                                    // ใช้ depart_id ตามโครงสร้างฐานข้อมูลจริง
                                    $user_depart_id = $this->session->userdata('depart_id');
                                    $user_role = $this->session->userdata('role');
                                    
                                    // ปรับปรุงการตรวจสอบ depart_id
                                    $user_depart_id = trim($user_depart_id);
                                    $user_depart_id_int = (int)$user_depart_id;
                                    
                                    // Debug output (แสดงเฉพาะใน development)
                                    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                                        $debug_info = array(
                                            'depart_id_raw' => $this->session->userdata('depart_id'),
                                            'depart_id_processed' => $user_depart_id_int,
                                            'role' => $user_role,
                                            'empty_check' => empty($user_depart_id),
                                            'int_check' => $user_depart_id_int > 0,
                                            'session_all' => array(
                                                'depart_id' => $this->session->userdata('depart_id'),
                                                'department_id' => $this->session->userdata('depart_id')
                                            )
                                        );
                                        echo "<!-- Debug: " . json_encode($debug_info) . " -->";
                                    }
                                    
                                    // แสดงชื่อหน่วยงาน
                                    $department_info = '';
                                    
                                    // ใช้การตรวจสอบที่ปรับปรุงแล้ว
                                    if ($user_depart_id_int > 0) {
                                        try {
                                            // โหลด Department_model ถ้ายังไม่ได้โหลด
                                            if (!isset($this->Department_model)) {
                                                $this->load->model('Department_model');
                                            }
                                            
                                            $department = $this->Department_model->get_by_id($user_depart_id_int);
                                            
                                            if ($department && isset($department['name']) && !empty($department['name'])) {
                                                // แสดง ID และชื่อหน่วยงาน
                                                $department_info = "รหัส: {$user_depart_id_int} - {$department['name']}";
                                            } else {
                                                // กรณีไม่พบข้อมูลหน่วยงาน
                                                $department_info = "รหัส: {$user_depart_id_int} - ไม่พบข้อมูลหน่วยงาน";
                                            }
                                        } catch (Exception $e) {
                                            // กรณี error ในการโหลด model หรือ query
                                            $department_info = "รหัส: {$user_depart_id_int} - เกิดข้อผิดพลาด";
                                            if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                                                echo "<!-- Error: " . $e->getMessage() . " -->";
                                            }
                                        }
                                    }
                                    
                                    // แสดงข้อมูล
                                    if (!empty($department_info)) {
                                        echo $department_info;
                                        echo '<br><span style="font-size: 0.65rem; opacity: 0.7;">';
                                        echo ($user_role == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน';
                                        echo '</span>';
                                    } else {
                                        // กรณีไม่มี depart_id หรือ depart_id = 0
                                        echo 'ไม่ระบุหน่วยงาน';
                                        echo '<br><span style="font-size: 0.65rem; opacity: 0.7;">';
                                        echo ($user_role == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน';
                                        echo '</span>';
                                    }
                                    ?>
                                </small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo base_url('profile'); ?>">
                                <span class="material-icons-round">person</span>
                                โปรไฟล์
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('settings'); ?>">
                                <span class="material-icons-round">settings</span>
                                ตั้งค่า
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo base_url('auth/logout'); ?>">
                                <span class="material-icons-round">logout</span>
                                ออกจากระบบ
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <?php if (isset($breadcrumbs) && !empty($breadcrumbs)): ?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <?php $breadcrumb_count = 0; ?>
                    <?php foreach ($breadcrumbs as $title => $url): ?>
                        <?php $breadcrumb_count++; ?>
                        <?php if ($breadcrumb_count == count($breadcrumbs)): ?>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($title); ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item">
                                <?php if (!empty($url) && $url != '#'): ?>
                                    <a href="<?php echo base_url($url); ?>"><?php echo htmlspecialchars($title); ?></a>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($title); ?>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
            <?php endif; ?>
            
            <!-- Page Title -->
            <?php if (isset($page_title)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="h3 mb-0 text-gray-800"><?php echo $page_title; ?></h1>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Page Content -->
            <?php 
            if (isset($content_view)) {
                $this->load->view($content_view);
            } elseif (isset($content)) {
                echo $content;
            }
            ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
            
            // Active menu highlighting
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            
            navLinks.forEach(function(link) {
                if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    
    <!-- Footer -->
    <footer class="footer py-4 mt-5">
        <div class="container-fluid">
            <div class="row align-items-center justify-content-lg-between">
                <div class="col-lg-6 mb-lg-0 mb-4">
                    <div class="copyright text-center text-sm text-muted text-lg-start">
                        <?php echo isset($footer_text) ? htmlspecialchars($footer_text) : 'ระบบฐานข้อมูลพยาบาล © ' . date('Y') . ' สงวนลิขสิทธิ์'; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                        <li class="nav-item">
                            <a href="<?php echo base_url('dashboard'); ?>" class="nav-link text-muted">หน้าหลัก</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-muted">เกี่ยวกับเรา</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link text-muted">ติดต่อเรา</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link pe-0 text-muted">ความช่วยเหลือ</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

