<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?> | ระบบประเมินพยาบาล</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Dashboard CSS -->
    <link href="https://demos.creative-tim.com/material-dashboard/assets/css/material-dashboard.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .stats-card .icon {
            font-size: 3rem;
            opacity: 0.8;
            margin-bottom: 15px;
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stats-card p {
            font-size: 1.1rem;
            margin-bottom: 0;
            opacity: 0.9;
        }
        
        .action-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .action-card .icon {
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .action-card h4 {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #495057;
        }
        
        .action-card p {
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .btn-action {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .recent-records {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .recent-records h5 {
            color: #495057;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .record-item {
            padding: 15px;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            margin-bottom: 15px;
            border-radius: 0 8px 8px 0;
            transition: all 0.3s ease;
        }
        
        .record-item:hover {
            background: #e9ecef;
            border-left-color: #764ba2;
        }
        
        .record-date {
            font-weight: bold;
            color: #667eea;
            font-size: 0.9rem;
        }
        
        .record-department {
            color: #495057;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .record-stats {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .no-records {
            text-align: center;
            color: #6c757d;
            padding: 40px;
            font-style: italic;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        @media (max-width: 768px) {
            .stats-card, .action-card {
                margin-bottom: 15px;
                padding: 20px;
            }
            
            .stats-card h3 {
                font-size: 2rem;
            }
            
            .action-card .icon {
                font-size: 3rem;
            }
            
            .page-header {
                padding: 30px 0;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body class="g-sidenav-show bg-gray-200">
<div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('https://images.unsplash.com/photo-1497294815431-9365093b7331?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80'); background-position-y: 50%; background-size: cover;">
    <span class="mask bg-primary opacity-6"></span>
</div>

    <!-- Main Content -->
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <!-- Navbar -->
        <?php $this->load->view('templates/navbar'); ?>

        <!-- Content -->
        <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1><i class="fas fa-chart-bar mr-3"></i><?php echo $page_title; ?></h1>
                        <p>ระบบบันทึกและติดตามสถิติการให้บริการรายวัน</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                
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

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <h3><?php echo count($recent_records); ?></h3>
                            <p>บันทึกล่าสุด</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3><?php echo date('d'); ?></h3>
                            <p>วันที่ปัจจุบัน</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-hospital"></i>
                            </div>
                            <h3><?php echo ($user_role === 'admin') ? 'ทุก' : '1'; ?></h3>
                            <p>หน่วยงาน</p>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card">
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3><?php echo date('H:i'); ?></h3>
                            <p>เวลาปัจจุบัน</p>
                        </div>
                    </div>
                </div>

                <!-- Action Cards -->
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="action-card">
                            <div class="icon">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <h4>บันทึกข้อมูลรายวัน</h4>
                            <p>บันทึกข้อมูลสถิติการให้บริการประจำวัน</p>
                            <a href="<?php echo site_url('service_stats/daily'); ?>" class="btn btn-action">
                                <i class="fas fa-edit mr-2"></i>เริ่มบันทึก
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="action-card">
                            <div class="icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <h4>ประวัติการบันทึก</h4>
                            <p>ดูประวัติและจัดการข้อมูลที่บันทึกไว้</p>
                            <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-action">
                                <i class="fas fa-list mr-2"></i>ดูประวัติ
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="action-card">
                            <div class="icon">
                                <i class="fas fa-download"></i>
                            </div>
                            <h4>ส่งออกข้อมูล</h4>
                            <p>ส่งออกข้อมูลเป็นไฟล์ Excel สำหรับการวิเคราะห์</p>
                            <a href="<?php echo site_url('service_stats/export'); ?>" class="btn btn-action">
                                <i class="fas fa-file-excel mr-2"></i>ส่งออก
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Records -->
                <div class="row">
                    <div class="col-12">
                        <div class="recent-records">
                            <h5><i class="fas fa-clock mr-2"></i>บันทึกล่าสุด</h5>
                            
                            <?php if (!empty($recent_records)): ?>
                                <?php foreach ($recent_records as $record): ?>
                                    <div class="record-item">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="record-date">
                                                    <i class="fas fa-calendar mr-1"></i>
                                                    <?php 
                                                    $date = new DateTime($record['record_date']);
                                                    echo $date->format('d/m/Y'); 
                                                    ?>
                                                </div>
                                                <div class="record-department">
                                                    <?php echo isset($record['department_name']) ? $record['department_name'] : 'ไม่ระบุหน่วยงาน'; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="record-stats">
                                                    <span class="mr-3">
                                                        <i class="fas fa-bed mr-1"></i>
                                                        เป้าครองเตียง: <?php echo number_format($record['target_beds']); ?>
                                                    </span>
                                                    <span class="mr-3">
                                                        <i class="fas fa-users mr-1"></i>
                                                        ยอดปัจจุบัน: <?php echo number_format($record['current_total']); ?>
                                                    </span>
                                                    <span>
                                                        <i class="fas fa-user-md mr-1"></i>
                                                        บุคลากร: <?php echo number_format($record['rn_count'] + $record['pn_count']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-right">
                                                <a href="<?php echo site_url('service_stats/view/' . $record['id']); ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <div class="text-center mt-3">
                                    <a href="<?php echo site_url('service_stats/history'); ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-list mr-2"></i>ดูประวัติทั้งหมด
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="no-records">
                                    <i class="fas fa-inbox fa-3x mb-3" style="color: #dee2e6;"></i>
                                    <p>ยังไม่มีข้อมูลการบันทึก</p>
                                    <a href="<?php echo site_url('service_stats/daily'); ?>" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plus mr-2"></i>เริ่มบันทึกข้อมูลแรก
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-info-circle mr-2"></i>ข้อมูลสำคัญ
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-exclamation-triangle text-warning mr-2"></i>ข้อควรระวัง</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success mr-2"></i>ห้ามบันทึกข้อมูลของหน่วยงานเดียวกันซ้ำในวันเดียวกัน</li>
                                            <li><i class="fas fa-check text-success mr-2"></i>วันที่บันทึกต้องไม่เกินวันปัจจุบัน</li>
                                            <li><i class="fas fa-check text-success mr-2"></i>ข้อมูลตัวเลขต้องเป็นจำนวนเต็มบวก</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-lightbulb text-info mr-2"></i>คำแนะนำ</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success mr-2"></i>บันทึกข้อมูลทุกวันเพื่อความต่อเนื่อง</li>
                                            <li><i class="fas fa-check text-success mr-2"></i>ตรวจสอบความถูกต้องก่อนบันทึก</li>
                                            <li><i class="fas fa-check text-success mr-2"></i>สำรองข้อมูลเป็นไฟล์ Excel เป็นระยะ</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        </div>
        
        <!-- Footer -->
        <?php $this->load->view('templates/footer'); ?>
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

<script>
$(document).ready(function() {
    // Auto-refresh recent records every 5 minutes
    setInterval(function() {
        // You can implement AJAX refresh here if needed
        console.log('Auto-refresh triggered');
    }, 300000); // 5 minutes
    
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
    
    // Add loading state to action buttons
    $('.btn-action').on('click', function() {
        var $btn = $(this);
        var originalText = $btn.html();
        
        $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>กำลังโหลด...');
        $btn.prop('disabled', true);
        
        // Re-enable after 3 seconds (in case of slow navigation)
        setTimeout(function() {
            $btn.html(originalText);
            $btn.prop('disabled', false);
        }, 3000);
    });
    
    // Animate statistics cards on page load
    $('.stats-card').each(function(index) {
        $(this).delay(index * 100).animate({
            opacity: 1,
            transform: 'translateY(0)'
        }, 500);
    });
    
    // Add hover effects to record items
    $('.record-item').hover(
        function() {
            $(this).addClass('shadow-sm');
        },
        function() {
            $(this).removeClass('shadow-sm');
        }
    );
});
</script>

</body>
</html>

