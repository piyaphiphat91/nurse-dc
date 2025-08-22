<?php
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => function() {
?>
    
    <style>
        .form-section {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        
        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            margin: -20px -20px 20px -20px;
            border-radius: 10px 10px 0 0;
            font-weight: bold;
            font-size: 1.1em;
        }
        
        .form-group label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            color: #721c24;
        }
        
        .duplicate-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        
        .input-group {
            margin-bottom: 15px;
        }
        
        .row {
            margin-bottom: 15px;
        }
        
        .col-md-3, .col-md-4, .col-md-6 {
            padding-left: 10px;
            padding-right: 10px;
        }
        
        .required {
            color: #dc3545;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
        }
        
        .form-control.is-valid {
            border-color: #28a745;
        }
        
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
        
        @media (max-width: 768px) {
            .form-section {
                margin: 10px;
                padding: 15px;
            }
            
            .section-header {
                margin: -15px -15px 15px -15px;
                padding: 12px 15px;
                font-size: 1em;
            }
            
            .col-md-3, .col-md-4, .col-md-6 {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body class="g-sidenav-show bg-gray-200">
<div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80'); background-position-y: 50%; background-size: cover;">
    <span class="mask bg-primary opacity-6"></span>
</div>

    <!-- Navbar -->
    <?php $this->load->view('templates/navbar'); ?>

    <!-- Main Sidebar Container -->
    <?php $this->load->view('templates/sidebar'); ?>

    <!-- Main Content -->
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <!-- Navbar -->
        <?php $this->load->view('templates/navbar'); ?>

        <!-- Content -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                                <h6 class="text-white text-capitalize ps-3"><?php echo $page_title; ?></h6>
                            </div>
                        </div>
                        <div class="card-body px-0 pb-2">
                            <div class="container-fluid px-4">
                
                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success_message')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?php echo $this->session->flashdata('success_message'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error_message')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?php echo $this->session->flashdata('error_message'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Display Messages -->
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo ($message_type == 'success') ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <i class="fas fa-<?php echo ($message_type == 'success') ? 'check-circle' : 'exclamation-triangle'; ?> mr-2"></i>
                        <?php echo $message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <?php echo form_open('service_stats/daily', array('id' => 'dailyStatsForm', 'class' => 'needs-validation', 'novalidate' => '')); ?>
                
                <!-- ข้อมูลพื้นฐาน -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-info-circle mr-2"></i>ข้อมูลพื้นฐาน
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department_id">หน่วยงาน <span class="required">*</span></label>
                                <?php 
                                $dept_options = array('' => '-- เลือกหน่วยงาน --') + $departments;
                                echo form_dropdown('department_id', $dept_options, $default_department, array(
                                    'class' => 'form-control',
                                    'id' => 'department_id',
                                    'required' => 'required'
                                )); 
                                ?>
                                <div class="invalid-feedback">กรุณาเลือกหน่วยงาน</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="record_date">วันที่บันทึกข้อมูล <span class="required">*</span></label>
                                <?php echo form_input(array(
                                    'name' => 'record_date',
                                    'id' => 'record_date',
                                    'class' => 'form-control flatpickr',
                                    'placeholder' => 'เลือกวันที่',
                                    'required' => 'required',
                                    'value' => set_value('record_date', date('Y-m-d'))
                                )); ?>
                                <div class="invalid-feedback">กรุณาเลือกวันที่บันทึก</div>
                                <div id="duplicateWarning" class="duplicate-warning">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <span id="duplicateMessage"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="target_beds">เป้าครองเตียง</label>
                                <?php echo form_input(array(
                                    'name' => 'target_beds',
                                    'id' => 'target_beds',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('target_beds')
                                )); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ยอดรายวัน -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-chart-line mr-2"></i>ยอดรายวัน
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="current_total">ยอดปัจจุบัน</label>
                                <?php echo form_input(array(
                                    'name' => 'current_total',
                                    'id' => 'current_total',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('current_total')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="opd_online">OPD-Online</label>
                                <?php echo form_input(array(
                                    'name' => 'opd_online',
                                    'id' => 'opd_online',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('opd_online')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="ipd_online">IPD-Online</label>
                                <?php echo form_input(array(
                                    'name' => 'ipd_online',
                                    'id' => 'ipd_online',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('ipd_online')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="opd_onsite">OPD-Onsite</label>
                                <?php echo form_input(array(
                                    'name' => 'opd_onsite',
                                    'id' => 'opd_onsite',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('opd_onsite')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="ipd_onsite">IPD-Onsite</label>
                                <?php echo form_input(array(
                                    'name' => 'ipd_onsite',
                                    'id' => 'ipd_onsite',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('ipd_onsite')
                                )); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- จำแนกประเภท -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-tags mr-2"></i>จำแนกประเภท
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_4a">4A</label>
                                <?php echo form_input(array(
                                    'name' => 'type_4a',
                                    'id' => 'type_4a',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_4a')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_3a">3A</label>
                                <?php echo form_input(array(
                                    'name' => 'type_3a',
                                    'id' => 'type_3a',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_3a')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_3b">3B</label>
                                <?php echo form_input(array(
                                    'name' => 'type_3b',
                                    'id' => 'type_3b',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_3b')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_2a">2A</label>
                                <?php echo form_input(array(
                                    'name' => 'type_2a',
                                    'id' => 'type_2a',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_2a')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_2b">2B</label>
                                <?php echo form_input(array(
                                    'name' => 'type_2b',
                                    'id' => 'type_2b',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_2b')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_2c">2C</label>
                                <?php echo form_input(array(
                                    'name' => 'type_2c',
                                    'id' => 'type_2c',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_2c')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_1a">1A</label>
                                <?php echo form_input(array(
                                    'name' => 'type_1a',
                                    'id' => 'type_1a',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_1a')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_1b">1B</label>
                                <?php echo form_input(array(
                                    'name' => 'type_1b',
                                    'id' => 'type_1b',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_1b')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_1c">1C</label>
                                <?php echo form_input(array(
                                    'name' => 'type_1c',
                                    'id' => 'type_1c',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_1c')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="type_1d">1D</label>
                                <?php echo form_input(array(
                                    'name' => 'type_1d',
                                    'id' => 'type_1d',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('type_1d')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="admit_first">Admit ครั้งแรก</label>
                                <?php echo form_input(array(
                                    'name' => 'admit_first',
                                    'id' => 'admit_first',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('admit_first')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="admit_second">Admit ครั้งรอง</label>
                                <?php echo form_input(array(
                                    'name' => 'admit_second',
                                    'id' => 'admit_second',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('admit_second')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="discharge_missing">Discharge ขาด</label>
                                <?php echo form_input(array(
                                    'name' => 'discharge_missing',
                                    'id' => 'discharge_missing',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('discharge_missing')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="discharge_system">Discharge ตามระบบ</label>
                                <?php echo form_input(array(
                                    'name' => 'discharge_system',
                                    'id' => 'discharge_system',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('discharge_system')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="discharge_prevention">Discharge ป้องกันสิทธิ์</label>
                                <?php echo form_input(array(
                                    'name' => 'discharge_prevention',
                                    'id' => 'discharge_prevention',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('discharge_prevention')
                                )); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ส่งสหวิชาชีพ -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-users mr-2"></i>ส่งสหวิชาชีพ
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="physiotherapy">กายภาพบำบัด / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'physiotherapy',
                                    'id' => 'physiotherapy',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('physiotherapy')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="occupational_therapy">กิจกรรมบำบัด / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'occupational_therapy',
                                    'id' => 'occupational_therapy',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('occupational_therapy')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="speech_therapy">แก้ไขการพูด / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'speech_therapy',
                                    'id' => 'speech_therapy',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('speech_therapy')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="psychology">จิตวิทยา / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'psychology',
                                    'id' => 'psychology',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('psychology')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="social_work">สังคมสงเคราะห์ / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'social_work',
                                    'id' => 'social_work',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('social_work')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="special_education">การศึกษาพิเศษ / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'special_education',
                                    'id' => 'special_education',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('special_education')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="art_therapy">ศิลปะบำบัด / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'art_therapy',
                                    'id' => 'art_therapy',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('art_therapy')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="dentistry">ทันตกรรม / คน</label>
                                <?php echo form_input(array(
                                    'name' => 'dentistry',
                                    'id' => 'dentistry',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('dentistry')
                                )); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="other_services">อื่น ๆ</label>
                                <?php echo form_input(array(
                                    'name' => 'other_services',
                                    'id' => 'other_services',
                                    'class' => 'form-control',
                                    'placeholder' => 'ระบุรายละเอียดอื่น ๆ',
                                    'maxlength' => '100',
                                    'value' => set_value('other_services')
                                )); ?>
                                <small class="form-text text-muted">สูงสุด 100 ตัวอักษร</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- จำนวนบุคลากร -->
                <div class="form-section">
                    <div class="section-header">
                        <i class="fas fa-user-md mr-2"></i>จำนวนบุคลากร
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="rn_count">RN</label>
                                <?php echo form_input(array(
                                    'name' => 'rn_count',
                                    'id' => 'rn_count',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('rn_count')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pn_count">PN</label>
                                <?php echo form_input(array(
                                    'name' => 'pn_count',
                                    'id' => 'pn_count',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('pn_count')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="visitors_count">จำนวนผู้ศึกษาดูงาน</label>
                                <?php echo form_input(array(
                                    'name' => 'visitors_count',
                                    'id' => 'visitors_count',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('visitors_count')
                                )); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="students_count">จำนวนนักศึกษาฝึกปฏิบัติงาน</label>
                                <?php echo form_input(array(
                                    'name' => 'students_count',
                                    'id' => 'students_count',
                                    'type' => 'number',
                                    'class' => 'form-control',
                                    'placeholder' => '0',
                                    'min' => '0',
                                    'max' => '999',
                                    'value' => set_value('students_count')
                                )); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ปุ่มบันทึก -->
                <div class="form-section">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary btn-lg mr-3" id="submitBtn">
                                <i class="fas fa-save mr-2"></i>บันทึกข้อมูล
                            </button>
                            <a href="<?php echo site_url('service_stats'); ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>ยกเลิก
                            </a>
                        </div>
                    </div>
                    
                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">กำลังบันทึก...</span>
                        </div>
                        <p class="mt-2">กำลังบันทึกข้อมูล กรุณารอสักครู่...</p>
                    </div>
                </div>

                <?php echo form_close(); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <?php $this->load->view('templates/footer'); ?>
        </div>
    </main>

    <!-- Sidebar -->
    <?php $this->load->view('templates/sidebar'); ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Material Dashboard JS -->
<script src="https://demos.creative-tim.com/material-dashboard/assets/js/material-dashboard.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>

<script>
$(document).ready(function() {
    // Initialize Flatpickr for date picker
    flatpickr("#record_date", {
        dateFormat: "Y-m-d",
        maxDate: "today",
        locale: "th",
        allowInput: true,
        placeholder: "เลือกวันที่"
    });
    
    // Variables for duplicate checking
    let duplicateCheckTimeout;
    let isDuplicateChecking = false;
    let hasDuplicate = false;
    
    // Function to check for duplicate records
    function checkDuplicate() {
        const departmentId = $('#department_id').val();
        const recordDate = $('#record_date').val();
        
        if (!departmentId || !recordDate) {
            $('#duplicateWarning').hide();
            hasDuplicate = false;
            return;
        }
        
        isDuplicateChecking = true;
        $('#duplicateMessage').html('<i class="fas fa-spinner fa-spin mr-2"></i>กำลังตรวจสอบ...');
        $('#duplicateWarning').show();
        
        $.ajax({
            url: '<?php echo site_url("service_stats/check_duplicate"); ?>',
            type: 'POST',
            data: {
                department_id: departmentId,
                record_date: recordDate
            },
            dataType: 'json',
            success: function(response) {
                isDuplicateChecking = false;
                
                if (response.exists) {
                    hasDuplicate = true;
                    $('#duplicateMessage').html('<i class="fas fa-exclamation-triangle mr-2"></i>' + response.message);
                    $('#duplicateWarning').show();
                    $('#submitBtn').prop('disabled', true);
                } else {
                    hasDuplicate = false;
                    $('#duplicateWarning').hide();
                    $('#submitBtn').prop('disabled', false);
                }
            },
            error: function() {
                isDuplicateChecking = false;
                $('#duplicateMessage').html('<i class="fas fa-exclamation-triangle mr-2"></i>เกิดข้อผิดพลาดในการตรวจสอบ');
                $('#duplicateWarning').show();
            }
        });
    }
    
    // Event handlers for duplicate checking
    $('#department_id, #record_date').on('change', function() {
        clearTimeout(duplicateCheckTimeout);
        duplicateCheckTimeout = setTimeout(checkDuplicate, 500);
    });
    
    // Form validation
    $('#dailyStatsForm').on('submit', function(e) {
        // Check if duplicate checking is in progress
        if (isDuplicateChecking) {
            e.preventDefault();
            alert('กรุณารอให้การตรวจสอบข้อมูลซ้ำเสร็จสิ้น');
            return false;
        }
        
        // Check if there's a duplicate
        if (hasDuplicate) {
            e.preventDefault();
            alert('ไม่สามารถบันทึกข้อมูลได้ เนื่องจากมีข้อมูลของหน่วยงานนี้ในวันที่ดังกล่าวอยู่แล้ว');
            return false;
        }
        
        // Validate required fields
        const departmentId = $('#department_id').val();
        const recordDate = $('#record_date').val();
        
        if (!departmentId) {
            e.preventDefault();
            alert('กรุณาเลือกหน่วยงาน');
            $('#department_id').focus();
            return false;
        }
        
        if (!recordDate) {
            e.preventDefault();
            alert('กรุณาเลือกวันที่บันทึก');
            $('#record_date').focus();
            return false;
        }
        
        // Show loading spinner
        $('#submitBtn').prop('disabled', true);
        $('#loadingSpinner').show();
        
        // Allow form submission
        return true;
    });
    
    // Auto-save functionality (optional)
    let autoSaveTimeout;
    $('input, select, textarea').on('change', function() {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(function() {
            // Auto-save logic can be implemented here
            console.log('Auto-save triggered');
        }, 5000);
    });
    
    // Number input validation
    $('input[type="number"]').on('input', function() {
        const value = parseInt($(this).val());
        const min = parseInt($(this).attr('min')) || 0;
        const max = parseInt($(this).attr('max')) || 999;
        
        if (value < min) {
            $(this).val(min);
        } else if (value > max) {
            $(this).val(max);
        }
    });
    
    // Character count for text inputs
    $('#other_services').on('input', function() {
        const maxLength = 100;
        const currentLength = $(this).val().length;
        const remaining = maxLength - currentLength;
        
        if (remaining < 0) {
            $(this).val($(this).val().substring(0, maxLength));
        }
    });
    
    // Initial duplicate check if values are pre-filled
    if ($('#department_id').val() && $('#record_date').val()) {
        checkDuplicate();
    }
});
</script>

</body>
</html>

