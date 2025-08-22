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
    </style>
    
    <?php if (isset($additional_css)): ?>
        <?php echo $additional_css; ?>
    <?php endif; ?>
</head>
<body class="g-sidenav-show bg-gray-200">
    <!-- Sidebar -->
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="<?php echo site_url('dashboard'); ?>">
                <span class="material-icons-round navbar-brand-img h-100 text-white">local_hospital</span>
                <span class="ms-1 font-weight-bold text-white">ระบบพยาบาล</span>
            </a>
        </div>
        <hr class="horizontal light mt-0 mb-2">
        <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo (uri_string() == 'dashboard' || uri_string() == '') ? 'active bg-gradient-primary' : ''; ?>" href="<?php echo site_url('dashboard'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">dashboard</span>
                        </div>
                        <span class="nav-link-text ms-1">แดชบอร์ด</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">แบบประเมิน</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo site_url('assessment/spst20'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">psychology</span>
                        </div>
                        <span class="nav-link-text ms-1">แบบวัดความเครียด (SPST-20)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo site_url('assessment/burnout'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">local_fire_department</span>
                        </div>
                        <span class="nav-link-text ms-1">ประเมินภาวะหมดไฟ (Burnout)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo site_url('assessment/depression'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">sentiment_very_dissatisfied</span>
                        </div>
                        <span class="nav-link-text ms-1">แบบคัดกรองโรคซึมเศร้า</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">สถิติการให้บริการ</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo site_url('service_stats/daily'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">today</span>
                        </div>
                        <span class="nav-link-text ms-1">สถิติประจำวัน</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo site_url('service_stats/monthly'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">calendar_month</span>
                        </div>
                        <span class="nav-link-text ms-1">สถิติประจำเดือน</span>
                    </a>
                </li>
                
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">จัดการระบบ</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo (strpos(uri_string(), 'admin') !== false) ? 'active bg-gradient-primary' : ''; ?>" href="<?php echo site_url('admin/users'); ?>">
                        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                            <span class="material-icons-round opacity-10">people</span>
                        </div>
                        <span class="nav-link-text ms-1">จัดการผู้ใช้งาน</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
                            <?php foreach ($breadcrumbs as $breadcrumb): ?>
                                <?php if (isset($breadcrumb['url'])): ?>
                                    <li class="breadcrumb-item text-sm">
                                        <a class="opacity-5 text-dark" href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['title']; ?></a>
                                    </li>
                                <?php else: ?>
                                    <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><?php echo $breadcrumb['title']; ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">หน้าหลัก</li>
                        <?php endif; ?>
                    </ol>
                    <h6 class="font-weight-bolder mb-0"><?php echo isset($page_title) ? $page_title : 'แดชบอร์ด'; ?></h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        <div class="input-group input-group-outline">
                            <label class="form-label">ค้นหา...</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <ul class="navbar-nav justify-content-end">
                        <li class="nav-item d-flex align-items-center">
                            <a class="btn btn-outline-primary btn-sm mb-0 me-3" href="<?php echo site_url('auth/logout'); ?>">
                                <span class="material-icons-round me-1">logout</span>
                                ออกจากระบบ
                            </a>
                        </li>
                        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Content -->
        <div class="container-fluid py-4">
            <?php if (isset($content)): ?>
                <?php echo $content; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Material Dashboard JS -->
    <script src="https://demos.creative-tim.com/material-dashboard/assets/js/material-dashboard.min.js"></script>
    
    <?php if (isset($additional_js)): ?>
        <?php echo $additional_js; ?>
    <?php endif; ?>
</body>
</html>

