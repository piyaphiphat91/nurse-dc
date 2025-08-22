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
                            <i class="fas fa-user-edit"></i> <?php echo $title; ?>
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-edit"></i> แก้ไขข้อมูลผู้ใช้งาน: <?php echo $user['username']; ?>
                        </h3>
                    </div>
                    
                    <div class="card-body">
                        <!-- Edit User Form -->
                        <form action="<?php echo base_url('admin/edit_user/' . $user['id']); ?>" method="POST">
                            
                            <!-- Form Validation Errors -->
                            <?php if (validation_errors()): ?>
                            <div class="alert alert-danger">
                                <?php echo validation_errors(); ?>
                            </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">ชื่อผู้ใช้ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo set_value('username', $user['username']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo set_value('email', $user['email']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">รหัสผ่านใหม่</label>
                                        <input type="password" class="form-control" id="password" name="password">
                                        <small class="form-text text-muted">เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fname_th" class="form-label">ชื่อ (ไทย) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="fname_th" name="fname_th" 
                                               value="<?php echo set_value('fname_th', $user['fname_th']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lname_th" class="form-label">นามสกุล (ไทย) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lname_th" name="lname_th" 
                                               value="<?php echo set_value('lname_th', $user['lname_th']); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fname_en" class="form-label">ชื่อ (อังกฤษ)</label>
                                        <input type="text" class="form-control" id="fname_en" name="fname_en" 
                                               value="<?php echo set_value('fname_en', $user['fname_en']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lname_en" class="form-label">นามสกุล (อังกฤษ)</label>
                                        <input type="text" class="form-control" id="lname_en" name="lname_en" 
                                               value="<?php echo set_value('lname_en', $user['lname_en']); ?>">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="depart_id" class="form-label">หน่วยงาน <span class="text-danger">*</span></label>
                                        <select class="form-select" id="depart_id" name="depart_id" required>
                                            <option value="">-- เลือกหน่วยงาน --</option>
                                            <?php foreach ($departments as $department): ?>
                                            <option value="<?php echo $department['id']; ?>" 
                                                <?php echo set_select('depart_id', $department['id'], ($department['id'] == $user['depart_id'])); ?>>
                                                <?php echo $department['name']; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="role" class="form-label">ระดับผู้ใช้งาน <span class="text-danger">*</span></label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="user" <?php echo set_select('role', 'user', ($user['role'] == 'user')); ?>>ผู้ใช้งานทั่วไป</option>
                                            <option value="admin" <?php echo set_select('role', 'admin', ($user['role'] == 'admin')); ?>>ผู้ดูแลระบบ</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">สถานะ <span class="text-danger">*</span></label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" <?php echo set_select('status', 'active', ($user['status'] == 'active')); ?>>ใช้งาน</option>
                                            <option value="inactive" <?php echo set_select('status', 'inactive', ($user['status'] == 'inactive')); ?>>ระงับ</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>ข้อมูลเพิ่มเติม:</strong><br>
                                สร้างเมื่อ: <?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?><br>
                                แก้ไขล่าสุด: <?php echo date('d/m/Y H:i:s', strtotime($user['updated_at'])); ?>
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="<?php echo base_url('admin/users'); ?>" class="btn btn-secondary me-2">
                                    <i class="fas fa-times"></i> ยกเลิก
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> บันทึกการแก้ไข
                                </button>
                            </div>
                        </form>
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

