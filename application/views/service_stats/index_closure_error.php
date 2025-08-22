<?php
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => function() {
?>

<!-- สถิติการให้บริการ -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-bar mr-2"></i>
                        <?php echo $page_title; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำ -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle mr-2"></i>ระบบสถิติการให้บริการ</h5>
                        <p class="mb-2">ระบบจัดการและติดตามสถิติการให้บริการของหน่วยงานต่างๆ</p>
                        <p class="mb-0">สามารถบันทึกข้อมูลรายวัน ดูประวัติ และสร้างรายงานได้</p>
                    </div>

                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success_message')): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php echo $this->session->flashdata('success_message'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- เมนูหลัก -->
                    <div class="row">
                        <!-- บันทึกข้อมูลรายวัน -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-edit text-primary" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">บันทึกข้อมูลรายวัน</h5>
                                    <p class="card-text text-muted">
                                        บันทึกสถิติการให้บริการประจำวัน
                                        ครอบคลุมข้อมูลผู้ป่วยทุกประเภท
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-info">35+ ฟิลด์ข้อมูล</span>
                                        <span class="badge badge-success">5-10 นาที</span>
                                    </div>
                                    <a href="<?php echo site_url('service_stats/daily'); ?>" class="btn btn-primary btn-lg">
                                        <i class="fas fa-plus mr-2"></i>บันทึกข้อมูล
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- ประวัติการบันทึก -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-history text-info" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">ประวัติการบันทึก</h5>
                                    <p class="card-text text-muted">
                                        ดูประวัติการบันทึกข้อมูลทั้งหมด
                                        สามารถค้นหาและกรองข้อมูลได้
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-info">ค้นหาได้</span>
                                        <span class="badge badge-warning">กรองข้อมูล</span>
                                    </div>
                                    <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-info btn-lg">
                                        <i class="fas fa-list mr-2"></i>ดูประวัติ
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- รายงานและสถิติ -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-chart-line text-success" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">รายงานและสถิติ</h5>
                                    <p class="card-text text-muted">
                                        สร้างรายงานสถิติการให้บริการ
                                        แสดงกราฟและแนวโน้มข้อมูล
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-success">กราฟ</span>
                                        <span class="badge badge-primary">ส่งออก Excel</span>
                                    </div>
                                    <a href="<?php echo site_url('service_stats/reports'); ?>" class="btn btn-success btn-lg">
                                        <i class="fas fa-chart-bar mr-2"></i>ดูรายงาน
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- สถิติล่าสุด -->
                    <?php if (!empty($recent_stats)): ?>
                    <div class="mt-5">
                        <h5 class="mb-3">
                            <i class="fas fa-clock mr-2"></i>ข้อมูลล่าสุด
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="15%">วันที่</th>
                                        <th width="25%">หน่วยงาน</th>
                                        <th width="15%" class="text-center">ยอดปัจจุบัน</th>
                                        <th width="15%" class="text-center">OPD</th>
                                        <th width="15%" class="text-center">IPD</th>
                                        <th width="15%" class="text-center">การดำเนินการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_stats as $stat): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($stat['record_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($stat['department_name']); ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-primary"><?php echo number_format($stat['current_total']); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info"><?php echo number_format($stat['opd_online'] + $stat['opd_onsite']); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-success"><?php echo number_format($stat['ipd_online'] + $stat['ipd_onsite']); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?php echo site_url('service_stats/view/' . $stat['id']); ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> ดู
                                                </a>
                                                <a href="<?php echo site_url('service_stats/edit/' . $stat['id']); ?>" 
                                                   class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i> แก้ไข
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-outline-primary">
                                <i class="fas fa-list mr-2"></i>ดูข้อมูลทั้งหมด
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- สถิติสรุป -->
                    <?php if (!empty($summary_stats)): ?>
                    <div class="mt-5">
                        <h5 class="mb-3">
                            <i class="fas fa-chart-pie mr-2"></i>สถิติสรุป (7 วันล่าสุด)
                        </h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h3><?php echo number_format($summary_stats['total_records']); ?></h3>
                                        <p class="mb-0">รายการบันทึก</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h3><?php echo number_format($summary_stats['total_opd']); ?></h3>
                                        <p class="mb-0">ผู้ป่วยนอก</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3><?php echo number_format($summary_stats['total_ipd']); ?></h3>
                                        <p class="mb-0">ผู้ป่วยใน</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h3><?php echo $summary_stats['active_departments']; ?></h3>
                                        <p class="mb-0">หน่วยงานที่ใช้งาน</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- ลิงก์เพิ่มเติม -->
                    <div class="mt-5 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>เครื่องมือเพิ่มเติม</h6>
                                <div class="list-group list-group-flush">
                                    <a href="<?php echo site_url('service_stats/export'); ?>" class="list-group-item list-group-item-action">
                                        <i class="fas fa-download mr-2"></i>ส่งออกข้อมูล Excel
                                    </a>
                                    <a href="<?php echo site_url('service_stats/import'); ?>" class="list-group-item list-group-item-action">
                                        <i class="fas fa-upload mr-2"></i>นำเข้าข้อมูล Excel
                                    </a>
                                    <a href="<?php echo site_url('service_stats/backup'); ?>" class="list-group-item list-group-item-action">
                                        <i class="fas fa-database mr-2"></i>สำรองข้อมูล
                                    </a>
                                </div>
                            </div>
                            <?php if ($this->session->userdata('role') === 'admin'): ?>
                                <div class="col-md-6">
                                    <h6>การจัดการระบบ</h6>
                                    <div class="list-group list-group-flush">
                                        <a href="<?php echo site_url('admin/service_stats/settings'); ?>" class="list-group-item list-group-item-action">
                                            <i class="fas fa-cog mr-2"></i>ตั้งค่าระบบ
                                        </a>
                                        <a href="<?php echo site_url('admin/service_stats/users'); ?>" class="list-group-item list-group-item-action">
                                            <i class="fas fa-users mr-2"></i>จัดการผู้ใช้งาน
                                        </a>
                                        <a href="<?php echo site_url('admin/service_stats/logs'); ?>" class="list-group-item list-group-item-action">
                                            <i class="fas fa-file-alt mr-2"></i>ดู Log การใช้งาน
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
/* Custom CSS สำหรับหน้าแรก Service Stats */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.btn-lg {
    padding: 12px 30px;
    font-weight: 600;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
    border-radius: 10px;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.list-group-item {
    border: none;
    padding: 0.75rem 0;
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background-color: rgba(102, 126, 234, 0.05);
    color: #667eea;
    transform: translateX(5px);
}

.alert {
    border-radius: 10px;
    border: none;
}

/* Stats cards */
.card.bg-primary,
.card.bg-info,
.card.bg-success,
.card.bg-warning {
    background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-primary-dark, #0056b3) 100%) !important;
}

.card.bg-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
}

.card.bg-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
}

.card.bg-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .btn-lg {
        width: 100%;
        margin-top: 10px;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
}

/* Animation for cards */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.5s ease-out;
}

.card:nth-child(2) {
    animation-delay: 0.1s;
}

.card:nth-child(3) {
    animation-delay: 0.2s;
}
</style>

<script>
$(document).ready(function() {
    // Add smooth scrolling to anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
    
    // Add loading state to buttons
    $('.btn').on('click', function() {
        var $btn = $(this);
        if (!$btn.hasClass('btn-outline-primary') && !$btn.hasClass('btn-outline-warning')) {
            $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>กำลังโหลด...');
        }
    });
    
    // Auto-refresh stats every 5 minutes (optional)
    // setInterval(function() {
    //     location.reload();
    // }, 300000);
});
</script>

<?php
    }
));
?>

