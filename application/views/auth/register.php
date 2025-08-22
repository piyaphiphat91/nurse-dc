<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนพยาบาล - ระบบฐานข้อมูลพยาบาล</title>
    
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
        .register-box {
            width: 500px;
            margin: 3% auto;
        }
        .register-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .register-logo a {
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
        .form-control, .form-select {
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
        .password-requirements {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 10px;
            margin-top: 5px;
            font-size: 12px;
            color: #1976d2;
        }
        .requirement {
            margin: 2px 0;
        }
        .requirement.valid {
            color: #4caf50;
        }
        .requirement.invalid {
            color: #f44336;
        }
        .feedback-message {
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 10px;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .feedback-message.available {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .feedback-message.unavailable {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .feedback-message.checking {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .form-control.valid {
            border-color: #28a745;
        }
        .form-control.invalid {
            border-color: #dc3545;
        }
    </style>
</head>
<body class="hold-transition register-page">
    <div class="register-box">
        <!-- Logo -->
        <div class="register-logo">
            <a href="<?php echo site_url(); ?>">
<center>
                <i class="fas fa-user-nurse"></i> <b>ระบบฐานข้อมูลพยาบาล</b><br>
		<b>สถานับราชานุกูล</b>
</center>
            </a>
        </div>

        <!-- Register Card -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-user-plus"></i> ลงทะเบียนพยาบาล
                </h4>
                <p class="mb-0 mt-2">สร้างบัญชีใหม่เพื่อเข้าใช้งานระบบ</p>
            </div>
            
            <div class="card-body">
                <?php if (!empty($message)): ?>
                    <div class="alert <?php echo $message_type == 'success' ? 'alert-success' : 'alert-danger'; ?> alert-dismissible">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('auth/register'); ?>
                    <div class="row">
                        <!-- Username -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'username',
                                    'id' => 'username',
                                    'class' => 'form-control',
                                    'placeholder' => 'Username',
                                    'value' => set_value('username'),
                                    'required' => 'required'
                                )); ?>
                            </div>
                            <div id="username-feedback" class="feedback-message"></div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'email',
                                    'id' => 'email',
                                    'type' => 'email',
                                    'class' => 'form-control',
                                    'placeholder' => 'อีเมล',
                                    'value' => set_value('email'),
                                    'required' => 'required'
                                )); ?>
                            </div>
                            <div id="email-feedback" class="feedback-message"></div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Password -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <?php echo form_password(array(
                                    'name' => 'password',
                                    'id' => 'password',
                                    'class' => 'form-control',
                                    'placeholder' => 'รหัสผ่าน',
                                    'required' => 'required'
                                )); ?>
                            </div>
                            <div class="password-requirements" id="password-requirements">
                                <div class="requirement" id="length">
                                    <i class="fas fa-times"></i> อย่างน้อย 8 ตัวอักษร
                                </div>
                                <div class="requirement" id="lowercase">
                                    <i class="fas fa-times"></i> ตัวอักษรพิมพ์เล็ก (a-z)
                                </div>
                                <div class="requirement" id="uppercase">
                                    <i class="fas fa-times"></i> ตัวอักษรพิมพ์ใหญ่ (A-Z)
                                </div>
                                <div class="requirement" id="special">
                                    <i class="fas fa-times"></i> อักขระพิเศษ (!@#$%^&*)
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <?php echo form_password(array(
                                    'name' => 'confirm_password',
                                    'class' => 'form-control',
                                    'placeholder' => 'ยืนยันรหัสผ่าน',
                                    'required' => 'required'
                                )); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Thai First Name -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'fname_th',
                                    'class' => 'form-control',
                                    'placeholder' => 'ชื่อ (ไทย)',
                                    'value' => set_value('fname_th'),
                                    'required' => 'required'
                                )); ?>
                            </div>
                        </div>

                        <!-- Thai Last Name -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'lname_th',
                                    'class' => 'form-control',
                                    'placeholder' => 'นามสกุล (ไทย)',
                                    'value' => set_value('lname_th'),
                                    'required' => 'required'
                                )); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- English First Name -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'fname_en',
                                    'class' => 'form-control',
                                    'placeholder' => 'ชื่อ (อังกฤษ)',
                                    'value' => set_value('fname_en')
                                )); ?>
                            </div>
                        </div>

                        <!-- English Last Name -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <?php echo form_input(array(
                                    'name' => 'lname_en',
                                    'class' => 'form-control',
                                    'placeholder' => 'นามสกุล (อังกฤษ)',
                                    'value' => set_value('lname_en')
                                )); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Department -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-hospital"></i>
                                </div>
                                <?php echo form_dropdown('depart_id', $departments, set_value('depart_id'), 
                                    'class="form-select" required'); ?>
                            </div>
                        </div>

                        <!-- Position -->
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="input-group-text">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <?php echo form_dropdown('position_id', $positions, set_value('position_id'), 
                                    'class="form-select" required'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="row">
                        <div class="col-12">
                            <?php echo form_submit('submit', 'ลงทะเบียน', 
                                'class="btn btn-primary btn-block w-100"'); ?>
                        </div>
                    </div>
                <?php echo form_close(); ?>

                 

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <p class="mb-0">
                        มีบัญชีอยู่แล้ว? 
                        <a href="<?php echo site_url('auth/login'); ?>" class="text-decoration-none fw-bold">
                            เข้าสู่ระบบที่นี่
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- AdminLTE JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Password strength validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const requirements = {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                special: /[!@#$%^&*]/.test(password)
            };
            
            Object.keys(requirements).forEach(req => {
                const element = document.getElementById(req);
                const icon = element.querySelector('i');
                
                if (requirements[req]) {
                    element.classList.add('valid');
                    element.classList.remove('invalid');
                    icon.className = 'fas fa-check';
                } else {
                    element.classList.add('invalid');
                    element.classList.remove('valid');
                    icon.className = 'fas fa-times';
                }
            });
        });

        // Username availability checking
        let usernameTimeout;
        $('#username').on('input', function() {
            const username = $(this).val();
            const feedback = $('#username-feedback');
            
            // Clear previous timeout
            clearTimeout(usernameTimeout);
            
            if (username.length === 0) {
                feedback.removeClass('available unavailable checking').text('');
                $(this).removeClass('valid invalid');
                return;
            }
            
            if (username.length < 3) {
                feedback.removeClass('available checking').addClass('unavailable')
                    .text('Username ต้องมีอย่างน้อย 3 ตัวอักษร');
                $(this).removeClass('valid').addClass('invalid');
                return;
            }
            
            // Show checking status
            feedback.removeClass('available unavailable').addClass('checking')
                .text('กำลังตรวจสอบ...');
            $(this).removeClass('valid invalid');
            
            // Delay AJAX request to avoid too many requests
            usernameTimeout = setTimeout(function() {
                $.ajax({
                    url: '<?php echo site_url("auth/check_username"); ?>',
                    type: 'POST',
                    data: { username: username },
                    dataType: 'json',
                    success: function(response) {
                        if (response.available) {
                            feedback.removeClass('unavailable checking').addClass('available')
                                .text(response.message);
                            $('#username').removeClass('invalid').addClass('valid');
                        } else {
                            feedback.removeClass('available checking').addClass('unavailable')
                                .text(response.message);
                            $('#username').removeClass('valid').addClass('invalid');
                        }
                    },
                    error: function() {
                        feedback.removeClass('available checking').addClass('unavailable')
                            .text('เกิดข้อผิดพลาดในการตรวจสอบ');
                        $('#username').removeClass('valid').addClass('invalid');
                    }
                });
            }, 500); // Wait 500ms after user stops typing
        });

        // Email availability checking
        let emailTimeout;
        $('#email').on('input', function() {
            const email = $(this).val();
            const feedback = $('#email-feedback');
            
            // Clear previous timeout
            clearTimeout(emailTimeout);
            
            if (email.length === 0) {
                feedback.removeClass('available unavailable checking').text('');
                $(this).removeClass('valid invalid');
                return;
            }
            
            // Basic email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                feedback.removeClass('available checking').addClass('unavailable')
                    .text('รูปแบบอีเมลไม่ถูกต้อง');
                $(this).removeClass('valid').addClass('invalid');
                return;
            }
            
            // Show checking status
            feedback.removeClass('available unavailable').addClass('checking')
                .text('กำลังตรวจสอบ...');
            $(this).removeClass('valid invalid');
            
            // Delay AJAX request to avoid too many requests
            emailTimeout = setTimeout(function() {
                $.ajax({
                    url: '<?php echo site_url("auth/check_email"); ?>',
                    type: 'POST',
                    data: { email: email },
                    dataType: 'json',
                    success: function(response) {
                        if (response.available) {
                            feedback.removeClass('unavailable checking').addClass('available')
                                .text(response.message);
                            $('#email').removeClass('invalid').addClass('valid');
                        } else {
                            feedback.removeClass('available checking').addClass('unavailable')
                                .text(response.message);
                            $('#email').removeClass('valid').addClass('invalid');
                        }
                    },
                    error: function() {
                        feedback.removeClass('available checking').addClass('unavailable')
                            .text('เกิดข้อผิดพลาดในการตรวจสอบ');
                        $('#email').removeClass('valid').addClass('invalid');
                    }
                });
            }, 500); // Wait 500ms after user stops typing
        });

        // Form submission validation
        $('form').on('submit', function(e) {
            const usernameValid = $('#username').hasClass('valid');
            const emailValid = $('#email').hasClass('valid');
            
            if (!usernameValid) {
                e.preventDefault();
                alert('กรุณาตรวจสอบ Username ให้ถูกต้อง');
                $('#username').focus();
                return false;
            }
            
            if (!emailValid) {
                e.preventDefault();
                alert('กรุณาตรวจสอบอีเมลให้ถูกต้อง');
                $('#email').focus();
                return false;
            }
        });
    </script>
</body>
</html>

