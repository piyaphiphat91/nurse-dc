<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ระบบฐานข้อมูลพยาบาล</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Sarabun', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-box {
            width: 400px;
            margin: 7% auto;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-logo a {
            color: #fff;
            font-size: 35px;
            font-weight: 600;
            text-decoration: none;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            text-align: center;
            padding: 20px;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        .form-control {
            border-left: none;
            padding-left: 0;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .social-auth-links {
            margin: 20px 0;
        }
        .btn-facebook {
            background-color: #3b5998;
            border-color: #3b5998;
            border-radius: 25px;
        }
        .btn-google {
            background-color: #dd4b39;
            border-color: #dd4b39;
            border-radius: 25px;
        }
        .demo-info {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="login-box">
        <!-- Logo -->
        <div class="login-logo">
            <a href="<?php echo site_url(); ?>">
<center>
                <i class="fas fa-user-nurse"></i> <b>ระบบฐานข้อมูลพยาบาล</b> </BR>
		<b>สถานับราชานุกูล-[DEMO]</b>
</center>
            </a>
        </div>

        <!-- Login Card -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ
                </h4>
                <p class="mb-0 mt-2">กรุณาเข้าสู่ระบบเพื่อเริ่มใช้งาน</p>
            </div>
            
            <div class="card-body">
                <?php if (!empty($message)): ?>
                    <div class="alert <?php echo $message_type == 'success' ? 'alert-success' : 'alert-danger'; ?> alert-dismissible">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('auth/login'); ?>
                    <!-- Username/Email -->
                    <div class="input-group mb-3">
                        <div class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <?php echo form_input(array(
                            'name' => 'login',
                            'class' => 'form-control',
                            'placeholder' => 'Username',
                            'value' => set_value('login'),
                            'required' => 'required'
                        )); ?>
                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">
                        <div class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </div>
                        <?php echo form_password(array(
                            'name' => 'password',
                            'class' => 'form-control',
                            'placeholder' => 'รหัสผ่าน',
                            'required' => 'required'
                        )); ?>
                    </div>

                    <!-- Remember Me 
                    <div class="row mb-3">
                        <div class="col-8">
                            <div class="form-check">
                                <?php echo form_checkbox(array(
                                    'name' => 'remember_me',
                                    'id' => 'remember_me',
                                    'value' => '1',
                                    'class' => 'form-check-input'
                                )); ?>
                                 
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-end">
                                 
                            </div>
                        </div>
                    </div>
-->
                    <!-- Submit Button -->
                    <div class="row">
                        <div class="col-12">
                            <?php echo form_submit('submit', 'เข้าสู่ระบบ', 
                                'class="btn btn-primary btn-block w-100"'); ?>
                        </div>
                    </div>
                <?php echo form_close(); ?>

                 

                <!-- Register Link -->
                <div class="text-center mt-4">
                    <p class="mb-0">
                        ยังไม่มีบัญชี? 
                        <a href="<?php echo site_url('auth/register'); ?>" class="text-decoration-none fw-bold">
                            ลงทะเบียนที่นี่
                        </a>
                    </p>
                </div>
            </div>
        </div>

         

    <!-- AdminLTE JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

