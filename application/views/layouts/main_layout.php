<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'ระบบฐานข้อมูลพยาบาล'; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Dashboard CSS -->
    <link href="https://demos.creative-tim.com/material-dashboard/assets/css/material-dashboard.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { 
            font-family: 'Sarabun', sans-serif; 
            background-color: #f8f9fa;
        }
        
        /* Material Dashboard Customization */
        .navbar-brand .material-icons {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }
        
        .sidenav .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .sidenav .nav-link {
            font-weight: 400;
            border-radius: 0.5rem;
            margin: 0 1rem;
        }
        
        .sidenav .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(103, 126, 234, 0.4);
        }
        
        .card {
            border-radius: 1rem;
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            border-radius: 1rem 1rem 0 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(103, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 25px 0 rgba(0, 0, 0, 0.2), 0 10px 15px -5px rgba(103, 126, 234, 0.5);
        }
        
        .info-box, .small-box {
            border-radius: 1rem;
            box-shadow: 0 20px 27px 0 rgba(0, 0, 0, 0.05);
            border: none;
        }
        
        .navbar-main {
            backdrop-filter: saturate(200%) blur(30px);
            background-color: rgba(255, 255, 255, 0.8);
        }
        
        /* Thai Font Optimization */
        .navbar-brand, .nav-link, .card-title, .btn {
            font-family: 'Sarabun', sans-serif;
        }
        
        /* Custom Material Colors for Medical Theme */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
        }
        
        .bg-gradient-success {
            background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
        }
        
        .bg-gradient-warning {
            background: linear-gradient(135deg, #f57c00 0%, #ef6c00 100%);
        }
        
        .bg-gradient-danger {
            background: linear-gradient(135deg, #d32f2f 0%, #c62828 100%);
        }
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .info-box {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .info-box-icon {
            border-radius: 10px 0 0 10px;
        }
        .small-box {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .small-box .icon {
            top: 10px;
            right: 15px;
        }
        .user-panel .image {
            padding-left: 0;
        }
        .brand-text {
            margin-left: 0.5rem;
        }
    </style>
    
    <?php if (isset($additional_css)): ?>
        <?php echo $additional_css; ?>
    <?php endif; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="<?php echo site_url('dashboard'); ?>" class="nav-link">หน้าหลัก</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">3 การแจ้งเตือน</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> แบบประเมินใหม่
                            <span class="float-right text-muted text-sm">3 นาที</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">ดูการแจ้งเตือนทั้งหมด</a>
                    </div>
                </li>
                
                <!-- User Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="d-none d-md-inline"><?php echo $this->session->userdata('username'); ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo site_url('auth/profile'); ?>" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> โปรไฟล์
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo site_url('auth/logout'); ?>" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> ออกจากระบบ
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="<?php echo site_url('dashboard'); ?>" class="brand-link">
                <i class="fas fa-user-nurse brand-image"></i>
                <span class="brand-text font-weight-light">ระบบฐานข้อมูลพยาบาล</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- User panel -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <i class="fas fa-user-circle fa-2x text-white"></i>
                    </div>
                    <div class="info">
                        <a href="#" class="d-block text-white">
                            <?php echo $this->session->userdata('fname_th') . ' ' . $this->session->userdata('lname_th'); ?>
                        </a>
                        <small class="text-muted"><?php echo $this->session->userdata('role'); ?></small>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="<?php echo site_url('dashboard'); ?>" class="nav-link <?php echo $this->uri->segment(1) == 'dashboard' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>แดชบอร์ด</p>
                            </a>
                        </li>

                        <!-- Assessment Menu -->
                        <li class="nav-item <?php echo $this->uri->segment(1) == 'assessment' ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo $this->uri->segment(1) == 'assessment' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>
                                    แบบประเมินสุขภาพ
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?php echo site_url('assessment/spst20'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'spst20' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>แบบวัดความเครียด (SPST-20)</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo site_url('assessment/burnout'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'burnout' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>ประเมินภาวะหมดไฟ (Burnout)</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo site_url('assessment/depression'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'depression' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>แบบคัดกรองโรคซึมเศร้า</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- Service Statistics Menu -->
                        <li class="nav-item <?php echo $this->uri->segment(1) == 'service_stats' ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo $this->uri->segment(1) == 'service_stats' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    สถิติการให้บริการ
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?php echo site_url('service_stats/daily'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'daily' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>รายงานประจำวัน</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo site_url('service_stats/monthly'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'monthly' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>รายงานประจำเดือน</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <?php if ($this->session->userdata('role') == 'admin'): ?>
                        <!-- Admin Menu -->
                        <li class="nav-item <?php echo $this->uri->segment(1) == 'admin' ? 'menu-open' : ''; ?>">
                            <a href="#" class="nav-link <?php echo $this->uri->segment(1) == 'admin' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>
                                    จัดการระบบ
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?php echo site_url('admin/users'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'users' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>จัดการผู้ใช้งาน</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo site_url('admin/departments'); ?>" class="nav-link <?php echo $this->uri->segment(2) == 'departments' ? 'active' : ''; ?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>จัดการหน่วยงาน</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <!-- Logout -->
                        <li class="nav-item">
                            <a href="<?php echo site_url('auth/logout'); ?>" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>ออกจากระบบ</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><?php echo isset($page_title) ? $page_title : 'หน้าหลัก'; ?></h1>
                        </div>
                        <div class="col-sm-6">
<!--
                            <ol class="breadcrumb float-sm-right">
                                <?php if (isset($breadcrumbs)): ?>
                                    <?php foreach ($breadcrumbs as $breadcrumb): ?>
                                        <?php if (isset($breadcrumb['url'])): ?>
                                            <li class="breadcrumb-item">
                                                <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['title']; ?></a>
                                            </li>
                                        <?php else: ?>
                                            <li class="breadcrumb-item active"><?php echo $breadcrumb['title']; ?></li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="breadcrumb-item active">หน้าหลัก</li>
                                <?php endif; ?>
                            </ol>
-->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <?php if (isset($content)): ?>
                        <?php echo $content; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2025 <a href="#">ระบบฐานข้อมูลพยาบาล</a>.</strong>
            สงวนลิขสิทธิ์.
            <div class="float-right d-none d-sm-inline-block">
                <b>เวอร์ชัน</b> 1.0.0
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
    
    <?php if (isset($additional_js)): ?>
        <?php echo $additional_js; ?>
    <?php endif; ?>
</body>
</html>

