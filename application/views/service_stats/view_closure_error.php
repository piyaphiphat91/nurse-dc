<?php
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => function() {
?>

<!-- ดูรายละเอียดข้อมูลสถิติการให้บริการ -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-eye mr-2"></i>
                        <?php echo $page_title; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success_message')): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php echo $this->session->flashdata('success_message'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($record)): ?>
                        <!-- ข้อมูลพื้นฐาน -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-building mr-2"></i>ข้อมูลพื้นฐาน
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="40%"><strong>หน่วยงาน:</strong></td>
                                                <td><?php echo htmlspecialchars($record['department_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>วันที่บันทึก:</strong></td>
                                                <td><?php echo date('d/m/Y', strtotime($record['record_date'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>เป้าครองเตียง:</strong></td>
                                                <td><?php echo number_format($record['target_beds']); ?> เตียง</td>
                                            </tr>
                                            <tr>
                                                <td><strong>บันทึกโดย:</strong></td>
                                                <td><?php echo htmlspecialchars($record['created_by_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>วันที่บันทึก:</strong></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($record['created_at'])); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-chart-line mr-2"></i>ยอดรวมรายวัน
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <div class="card bg-primary text-white">
                                                    <div class="card-body py-3">
                                                        <h4><?php echo number_format($record['current_total']); ?></h4>
                                                        <p class="mb-0">ยอดปัจจุบัน</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="card bg-success text-white">
                                                    <div class="card-body py-3">
                                                        <h4><?php echo number_format($record['opd_online'] + $record['opd_onsite'] + $record['ipd_online'] + $record['ipd_onsite']); ?></h4>
                                                        <p class="mb-0">รวมทั้งหมด</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ยอดรายวัน -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-bar mr-2"></i>ยอดรายวัน
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card border-primary">
                                            <div class="card-body text-center">
                                                <h5 class="text-primary"><?php echo number_format($record['opd_online']); ?></h5>
                                                <p class="mb-0">OPD-Online</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-info">
                                            <div class="card-body text-center">
                                                <h5 class="text-info"><?php echo number_format($record['ipd_online']); ?></h5>
                                                <p class="mb-0">IPD-Online</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <h5 class="text-success"><?php echo number_format($record['opd_onsite']); ?></h5>
                                                <p class="mb-0">OPD-Onsite</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-warning">
                                            <div class="card-body text-center">
                                                <h5 class="text-warning"><?php echo number_format($record['ipd_onsite']); ?></h5>
                                                <p class="mb-0">IPD-Onsite</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- จำแนกตามสิทธิ์ -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-id-card mr-2"></i>จำแนกตามสิทธิ์
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>ประเภทสิทธิ์</th>
                                                <th class="text-center">จำนวน</th>
                                                <th class="text-center">เปอร์เซ็นต์</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $total_rights = $record['uc_rights'] + $record['social_security'] + $record['government_welfare'] + $record['self_pay'] + $record['other_rights'];
                                            $rights_data = [
                                                ['name' => 'UC (บัตรทอง)', 'value' => $record['uc_rights'], 'color' => 'primary'],
                                                ['name' => 'ประกันสังคม', 'value' => $record['social_security'], 'color' => 'info'],
                                                ['name' => 'สวัสดิการรักษาพยาบาล', 'value' => $record['government_welfare'], 'color' => 'success'],
                                                ['name' => 'จ่ายเอง', 'value' => $record['self_pay'], 'color' => 'warning'],
                                                ['name' => 'อื่นๆ', 'value' => $record['other_rights'], 'color' => 'secondary']
                                            ];
                                            ?>
                                            <?php foreach ($rights_data as $right): ?>
                                                <tr>
                                                    <td><?php echo $right['name']; ?></td>
                                                    <td class="text-center">
                                                        <span class="badge badge-<?php echo $right['color']; ?>">
                                                            <?php echo number_format($right['value']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php 
                                                        $percentage = $total_rights > 0 ? ($right['value'] / $total_rights) * 100 : 0;
                                                        echo number_format($percentage, 1) . '%';
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <th>รวมทั้งหมด</th>
                                                <th class="text-center">
                                                    <span class="badge badge-dark"><?php echo number_format($total_rights); ?></span>
                                                </th>
                                                <th class="text-center">100.0%</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- กราฟแสดงข้อมูล -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-pie mr-2"></i>กราฟแสดงข้อมูล
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <canvas id="serviceChart" width="400" height="200"></canvas>
                                        <p class="text-center mt-2"><strong>การแจกแจงตามประเภทบริการ</strong></p>
                                    </div>
                                    <div class="col-md-6">
                                        <canvas id="rightsChart" width="400" height="200"></canvas>
                                        <p class="text-center mt-2"><strong>การแจกแจงตามสิทธิ์</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- การดำเนินการ -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-cogs mr-2"></i>การดำเนินการ
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left mr-2"></i>กลับรายการ
                                        </a>
                                        <a href="<?php echo site_url('service_stats/edit/' . $record['id']); ?>" class="btn btn-warning">
                                            <i class="fas fa-edit mr-2"></i>แก้ไข
                                        </a>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <a href="<?php echo site_url('service_stats/export_single/' . $record['id']); ?>" class="btn btn-success">
                                            <i class="fas fa-download mr-2"></i>ส่งออก PDF
                                        </a>
                                        <a href="<?php echo site_url('service_stats/print/' . $record['id']); ?>" class="btn btn-info" target="_blank">
                                            <i class="fas fa-print mr-2"></i>พิมพ์
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                            <h5 class="text-muted mt-3">ไม่พบข้อมูล</h5>
                            <p class="text-muted">ไม่พบข้อมูลที่ต้องการ หรือข้อมูลอาจถูกลบไปแล้ว</p>
                            <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-primary">
                                <i class="fas fa-arrow-left mr-2"></i>กลับรายการ
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Custom CSS สำหรับหน้าดูรายละเอียด */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
    border-radius: 10px;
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
    transition: transform 0.3s ease;
}

.card.bg-primary:hover,
.card.bg-info:hover,
.card.bg-success:hover,
.card.bg-warning:hover {
    transform: translateY(-2px);
}

/* Border cards */
.card.border-primary,
.card.border-info,
.card.border-success,
.card.border-warning {
    border-width: 2px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .btn {
        margin-bottom: 0.5rem;
    }
}

/* Chart container */
canvas {
    max-height: 300px;
}

/* Print styles */
@media print {
    .btn, .card-header {
        display: none !important;
    }
    
    .card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<script>
$(document).ready(function() {
    <?php if (!empty($record)): ?>
    // Service Type Chart
    const serviceCtx = document.getElementById('serviceChart').getContext('2d');
    const serviceChart = new Chart(serviceCtx, {
        type: 'doughnut',
        data: {
            labels: ['OPD Online', 'IPD Online', 'OPD Onsite', 'IPD Onsite'],
            datasets: [{
                data: [
                    <?php echo $record['opd_online']; ?>,
                    <?php echo $record['ipd_online']; ?>,
                    <?php echo $record['opd_onsite']; ?>,
                    <?php echo $record['ipd_onsite']; ?>
                ],
                backgroundColor: [
                    '#007bff',
                    '#17a2b8',
                    '#28a745',
                    '#ffc107'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Rights Chart
    const rightsCtx = document.getElementById('rightsChart').getContext('2d');
    const rightsChart = new Chart(rightsCtx, {
        type: 'pie',
        data: {
            labels: ['UC (บัตรทอง)', 'ประกันสังคม', 'สวัสดิการรักษาพยาบาล', 'จ่ายเอง', 'อื่นๆ'],
            datasets: [{
                data: [
                    <?php echo $record['uc_rights']; ?>,
                    <?php echo $record['social_security']; ?>,
                    <?php echo $record['government_welfare']; ?>,
                    <?php echo $record['self_pay']; ?>,
                    <?php echo $record['other_rights']; ?>
                ],
                backgroundColor: [
                    '#007bff',
                    '#17a2b8',
                    '#28a745',
                    '#ffc107',
                    '#6c757d'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    <?php endif; ?>

    // Print function
    window.print = function() {
        window.print();
    };
});
</script>

<?php
    }
));
?>

