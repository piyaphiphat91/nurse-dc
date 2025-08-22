<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?> | ระบบฐานข้อมูลพยาบาล</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .content-wrapper {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
        }
        .info-item {
            border-bottom: 1px solid #e9ecef;
            padding: 15px 0;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #212529;
        }
        .badge {
            border-radius: 20px;
            padding: 8px 15px;
            font-size: 0.9em;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url('auth/logout'); ?>">
                    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?php echo base_url('dashboard'); ?>" class="brand-link">
            <i class="fas fa-heartbeat brand-image"></i>
            <span class="brand-text font-weight-light">ระบบพยาบาล</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">
                        <?php echo $current_user['fname_th'] . ' ' . $current_user['lname_th']; ?>
                        <br><small><?php echo $current_user['role'] == 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?></small>
                    </a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="<?php echo base_url('dashboard'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>หน้าหลัก</p>
                        </a>
                    </li>
                    <?php if ($current_user['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a href="<?php echo base_url('admin/users'); ?>" class="nav-link active">
                            <i class="nav-icon fas fa-users"></i>
                            <p>จัดการผู้ใช้งาน</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a href="<?php echo base_url('auth/logout'); ?>" class="nav-link">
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
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-white">
                            <i class="fas fa-user"></i> <?php echo $title; ?>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user"></i> ข้อมูลผู้ใช้งาน
                                </h3>
                            </div>
                            
                            <div class="card-body">
                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">ID:</div>
                                        <div class="col-md-9 info-value"><?php echo $user['id']; ?></div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">ชื่อผู้ใช้:</div>
                                        <div class="col-md-9 info-value">
                                            <strong><?php echo $user['username']; ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">อีเมล:</div>
                                        <div class="col-md-9 info-value">
                                            <a href="mailto:<?php echo $user['email']; ?>"><?php echo $user['email']; ?></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">ชื่อ-นามสกุล (ไทย):</div>
                                        <div class="col-md-9 info-value">
                                            <?php echo $user['fname_th'] . ' ' . $user['lname_th']; ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if (!empty($user['fname_en']) || !empty($user['lname_en'])): ?>
                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">ชื่อ-นามสกุล (อังกฤษ):</div>
                                        <div class="col-md-9 info-value">
                                            <?php echo $user['fname_en'] . ' ' . $user['lname_en']; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">หน่วยงาน:</div>
                                        <div class="col-md-9 info-value">
                                            <span class="badge bg-info"><?php echo $user['department_name']; ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">ระดับผู้ใช้งาน:</div>
                                        <div class="col-md-9 info-value">
                                            <?php if ($user['role'] == 'admin'): ?>
                                            <span class="badge bg-danger">ผู้ดูแลระบบ</span>
                                            <?php else: ?>
                                            <span class="badge bg-primary">ผู้ใช้งานทั่วไป</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">สถานะ:</div>
                                        <div class="col-md-9 info-value">
                                            <?php if ($user['status'] == 'active'): ?>
                                            <span class="badge bg-success">ใช้งาน</span>
                                            <?php else: ?>
                                            <span class="badge bg-secondary">ระงับ</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">วันที่สร้าง:</div>
                                        <div class="col-md-9 info-value">
                                            <?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-md-3 info-label">แก้ไขล่าสุด:</div>
                                        <div class="col-md-9 info-value">
                                            <?php echo date('d/m/Y H:i:s', strtotime($user['updated_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cogs"></i> การจัดการ
                                </h3>
                            </div>
                            
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="<?php echo base_url('admin/edit_user/' . $user['id']); ?>" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> แก้ไขข้อมูล
                                    </a>
                                    
                                    <?php if ($user['id'] != $current_user['id']): ?>
                                    <a href="<?php echo base_url('admin/delete_user/' . $user['id']); ?>" 
                                       class="btn btn-danger"
                                       onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบผู้ใช้งานนี้?')">
                                        <i class="fas fa-trash"></i> ลบผู้ใช้งาน
                                    </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo base_url('admin/users'); ?>" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> กลับไปรายการ
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User Avatar -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user-circle"></i> รูปโปรไฟล์
                                </h3>
                            </div>
                            
                            <div class="card-body text-center">
                                <i class="fas fa-user-circle fa-5x text-muted mb-3"></i>
                                <h5><?php echo $user['fname_th'] . ' ' . $user['lname_th']; ?></h5>
                                <p class="text-muted"><?php echo $user['username']; ?></p>
                                <p class="text-muted"><?php echo $user['department_name']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-block">
            <b>Version</b> 1.0.0
        </div>
        <strong>&copy; 2024 ระบบฐานข้อมูลพยาบาล</strong> All rights reserved.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>

</body>
</html>

