<?php
// กำหนดตัวแปรสำหรับ layout
$page_title = 'ดูรายละเอียดข้อมูลสถิติการให้บริการ';

// เริ่มต้น content buffer
ob_start();
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">หน้าหลัก</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('service_stats'); ?>">สถิติการให้บริการ</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('service_stats/history'); ?>">ประวัติการบันทึก</a></li>
        <li class="breadcrumb-item active">ดูรายละเอียด</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 mb-0 text-gray-800">
            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl me-3 d-inline-flex align-items-center justify-content-center">
                <span class="material-icons-round opacity-10">visibility</span>
            </div>
            <?php echo $page_title; ?>
        </h2>
        <p class="mb-0 text-muted">รายละเอียดข้อมูลสถิติการให้บริการประจำวัน</p>
    </div>
    <div>
        <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-outline-secondary">
            <span class="material-icons-round me-2">arrow_back</span>
            กลับรายการ
        </a>
    </div>
</div>

<?php if ($this->session->flashdata('success_message')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <span class="material-icons-round me-2">check_circle</span>
    <?php echo $this->session->flashdata('success_message'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (!empty($record)): ?>

<!-- ข้อมูลพื้นฐาน -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-info shadow-info text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">info</span>
                    </div>
                    <div>
                        <h6 class="mb-0">ข้อมูลพื้นฐาน</h6>
                        <p class="text-sm mb-0">รายละเอียดการบันทึกข้อมูล</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">หน่วยงาน</label>
                            <p class="text-sm mb-0"><?php echo isset($record['department_name']) ? $record['department_name'] : 'ไม่ระบุ'; ?></p>
                        </div>
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">วันที่บันทึก</label>
                            <p class="text-sm mb-0"><?php echo isset($record['record_date']) ? date('d/m/Y', strtotime($record['record_date'])) : 'ไม่ระบุ'; ?></p>
                        </div>
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">เป้าครองเตียง</label>
                            <p class="text-sm mb-0"><?php echo number_format(isset($record['target_beds']) ? $record['target_beds'] : 0); ?> เตียง</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">บันทึกโดย</label>
                            <p class="text-sm mb-0"><?php echo isset($record['created_by_name']) ? $record['created_by_name'] : 'ไม่ระบุ'; ?></p>
                        </div>
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">วันที่สร้าง</label>
                            <p class="text-sm mb-0"><?php echo isset($record['created_at']) ? date('d/m/Y H:i', strtotime($record['created_at'])) : 'ไม่ระบุ'; ?></p>
                        </div>
                        <div class="info-item mb-3">
                            <label class="text-sm font-weight-bold text-dark">สถานะ</label>
                            <span class="badge bg-gradient-success">บันทึกเรียบร้อย</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-success shadow-success text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">summarize</span>
                    </div>
                    <div>
                        <h6 class="mb-0">สรุปยอดรวม</h6>
                        <p class="text-sm mb-0">ข้อมูลภาพรวม</p>
                    </div>
                </div>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <h3 class="text-gradient text-primary mb-0">
                        <?php echo number_format(isset($record['current_total']) ? $record['current_total'] : 0); ?>
                    </h3>
                    <p class="text-sm mb-0">ยอดปัจจุบัน</p>
                </div>
                <div>
                    <h3 class="text-gradient text-success mb-0">
                        <?php echo number_format(
                            (isset($record['opd_online']) ? $record['opd_online'] : 0) + 
                            (isset($record['opd_onsite']) ? $record['opd_onsite'] : 0) + 
                            (isset($record['ipd_online']) ? $record['ipd_online'] : 0) + 
                            (isset($record['ipd_onsite']) ? $record['ipd_onsite'] : 0)
                        ); ?>
                    </h3>
                    <p class="text-sm mb-0">รวมทั้งหมด</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ยอดรายวัน - กราฟโดนัท -->
<div class="card mb-4">
    <div class="card-header pb-0">
        <div class="d-flex align-items-center">
            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl me-3">
                <span class="material-icons-round opacity-10">donut_large</span>
            </div>
            <div>
                <h6 class="mb-0">ยอดรายวัน</h6>
                <p class="text-sm mb-0">การแจกแจงยอดการให้บริการรายวัน</p>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-6">
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-center">
                        <h2 class="text-gradient text-primary mb-0">
                            <?php echo number_format(
                                (isset($record['opd_online']) ? $record['opd_online'] : 0) + 
                                (isset($record['opd_onsite']) ? $record['opd_onsite'] : 0) + 
                                (isset($record['ipd_online']) ? $record['ipd_online'] : 0) + 
                                (isset($record['ipd_onsite']) ? $record['ipd_onsite'] : 0)
                            ); ?>
                        </h2>
                        <p class="text-sm mb-3">รวมยอดรายวันทั้งหมด</p>
                        
                        <!-- สถิติย่อย -->
                        <div class="row text-center">
                            <div class="col-6 mb-2">
                                <div class="border-radius-xl bg-gradient-primary p-2">
                                    <h6 class="text-white mb-0"><?php echo number_format(isset($record['opd_online']) ? $record['opd_online'] : 0); ?></h6>
                                    <small class="text-white opacity-8">OPD-Online</small>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="border-radius-xl bg-gradient-info p-2">
                                    <h6 class="text-white mb-0"><?php echo number_format(isset($record['ipd_online']) ? $record['ipd_online'] : 0); ?></h6>
                                    <small class="text-white opacity-8">IPD-Online</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border-radius-xl bg-gradient-success p-2">
                                    <h6 class="text-white mb-0"><?php echo number_format(isset($record['opd_onsite']) ? $record['opd_onsite'] : 0); ?></h6>
                                    <small class="text-white opacity-8">OPD-Onsite</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border-radius-xl bg-gradient-warning p-2">
                                    <h6 class="text-white mb-0"><?php echo number_format(isset($record['ipd_onsite']) ? $record['ipd_onsite'] : 0); ?></h6>
                                    <small class="text-white opacity-8">IPD-Onsite</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- จำแนกประเภทผู้ป่วย - กราฟโดนัท -->
<div class="card mb-4">
    <div class="card-header pb-0">
        <div class="d-flex align-items-center">
            <div class="icon icon-shape bg-gradient-info shadow-info text-center border-radius-xl me-3">
                <span class="material-icons-round opacity-10">people</span>
            </div>
            <div>
                <h6 class="mb-0">จำแนกประเภทผู้ป่วย</h6>
                <p class="text-sm mb-0">การแจกแจงผู้ป่วยตามประเภท</p>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-6">
                <div class="chart-container" style="position: relative; height: 350px;">
                    <canvas id="patientTypesChart"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-center">
                        <h2 class="text-gradient text-info mb-0">
                            <?php echo number_format(
                                (isset($record['type_4a']) ? $record['type_4a'] : 0) + 
                                (isset($record['type_3a']) ? $record['type_3a'] : 0) + 
                                (isset($record['type_3b']) ? $record['type_3b'] : 0) + 
                                (isset($record['type_2a']) ? $record['type_2a'] : 0) + 
                                (isset($record['type_2b']) ? $record['type_2b'] : 0) + 
                                (isset($record['type_2c']) ? $record['type_2c'] : 0) + 
                                (isset($record['type_1a']) ? $record['type_1a'] : 0) + 
                                (isset($record['type_1b']) ? $record['type_1b'] : 0) + 
                                (isset($record['type_1c']) ? $record['type_1c'] : 0) + 
                                (isset($record['type_1d']) ? $record['type_1d'] : 0)
                            ); ?>
                        </h2>
                        <p class="text-sm mb-3">รวมผู้ป่วยทุกประเภท</p>
                        
                        <!-- สถิติย่อยประเภทผู้ป่วย -->
                        <div class="row text-center">
                            <?php 
                            $patient_types = [
                                ['name' => '4A', 'value' => isset($record['type_4a']) ? $record['type_4a'] : 0, 'color' => 'danger'],
                                ['name' => '3A', 'value' => isset($record['type_3a']) ? $record['type_3a'] : 0, 'color' => 'warning'],
                                ['name' => '3B', 'value' => isset($record['type_3b']) ? $record['type_3b'] : 0, 'color' => 'info'],
                                ['name' => '2A', 'value' => isset($record['type_2a']) ? $record['type_2a'] : 0, 'color' => 'success'],
                                ['name' => '2B', 'value' => isset($record['type_2b']) ? $record['type_2b'] : 0, 'color' => 'primary'],
                                ['name' => '2C', 'value' => isset($record['type_2c']) ? $record['type_2c'] : 0, 'color' => 'secondary']
                            ];
                            foreach (array_slice($patient_types, 0, 6) as $type): 
                            ?>
                            <div class="col-4 mb-2">
                                <div class="border-radius-xl bg-gradient-<?php echo $type['color']; ?> p-2">
                                    <h6 class="text-white mb-0"><?php echo number_format($type['value']); ?></h6>
                                    <small class="text-white opacity-8"><?php echo $type['name']; ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- การ Admit และ Discharge -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-success shadow-success text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">login</span>
                    </div>
                    <div>
                        <h6 class="mb-0">การ Admit</h6>
                        <p class="text-sm mb-0">สถิติการรับผู้ป่วย</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 250px;">
                    <canvas id="admitChart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <h4 class="text-gradient text-success mb-0">
                        <?php echo number_format(
                            (isset($record['admit_first']) ? $record['admit_first'] : 0) + 
                            (isset($record['admit_second']) ? $record['admit_second'] : 0)
                        ); ?>
                    </h4>
                    <p class="text-sm mb-0">รวมการ Admit</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">logout</span>
                    </div>
                    <div>
                        <h6 class="mb-0">การ Discharge</h6>
                        <p class="text-sm mb-0">สถิติการจำหน่ายผู้ป่วย</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 250px;">
                    <canvas id="dischargeChart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <h4 class="text-gradient text-warning mb-0">
                        <?php echo number_format(
                            (isset($record['discharge_missing']) ? $record['discharge_missing'] : 0) + 
                            (isset($record['discharge_system']) ? $record['discharge_system'] : 0) + 
                            (isset($record['discharge_prevention']) ? $record['discharge_prevention'] : 0)
                        ); ?>
                    </h4>
                    <p class="text-sm mb-0">รวมการ Discharge</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ส่งสหวิชาชีพ - กราฟโดนัท -->
<div class="card mb-4">
    <div class="card-header pb-0">
        <div class="d-flex align-items-center">
            <div class="icon icon-shape bg-gradient-danger shadow-danger text-center border-radius-xl me-3">
                <span class="material-icons-round opacity-10">medical_services</span>
            </div>
            <div>
                <h6 class="mb-0">ส่งสหวิชาชีพ</h6>
                <p class="text-sm mb-0">การส่งต่อไปยังสหวิชาชีพต่างๆ</p>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-8">
                <div class="chart-container" style="position: relative; height: 350px;">
                    <canvas id="therapyChart"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-center">
                        <h2 class="text-gradient text-danger mb-0">
                            <?php echo number_format(
                                (isset($record['physiotherapy']) ? $record['physiotherapy'] : 0) + 
                                (isset($record['occupational_therapy']) ? $record['occupational_therapy'] : 0) + 
                                (isset($record['speech_therapy']) ? $record['speech_therapy'] : 0) + 
                                (isset($record['psychology']) ? $record['psychology'] : 0) + 
                                (isset($record['social_work']) ? $record['social_work'] : 0) + 
                                (isset($record['special_education']) ? $record['special_education'] : 0) + 
                                (isset($record['art_therapy']) ? $record['art_therapy'] : 0) + 
                                (isset($record['dentistry']) ? $record['dentistry'] : 0)
                            ); ?>
                        </h2>
                        <p class="text-sm mb-3">รวมการส่งสหวิชาชีพ</p>
                        
                        <?php if (isset($record['other_services']) && !empty($record['other_services'])): ?>
                        <div class="alert alert-light border-radius-xl">
                            <h6 class="text-dark mb-1">บริการอื่นๆ</h6>
                            <p class="text-sm mb-0"><?php echo $record['other_services']; ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- บุคลากรและผู้เข้าชม -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-info shadow-info text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">badge</span>
                    </div>
                    <div>
                        <h6 class="mb-0">จำนวนบุคลากร</h6>
                        <p class="text-sm mb-0">พยาบาลและเจ้าหน้าที่</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 250px;">
                    <canvas id="staffChart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <h4 class="text-gradient text-info mb-0">
                        <?php echo number_format(
                            (isset($record['rn_count']) ? $record['rn_count'] : 0) + 
                            (isset($record['pn_count']) ? $record['pn_count'] : 0)
                        ); ?>
                    </h4>
                    <p class="text-sm mb-0">รวมบุคลากร</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <div class="icon icon-shape bg-gradient-success shadow-success text-center border-radius-xl me-3">
                        <span class="material-icons-round opacity-10">groups</span>
                    </div>
                    <div>
                        <h6 class="mb-0">จำนวนผู้เข้าชม</h6>
                        <p class="text-sm mb-0">ผู้ศึกษาดูงานและนักศึกษา</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 250px;">
                    <canvas id="visitorsChart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <h4 class="text-gradient text-success mb-0">
                        <?php echo number_format(
                            (isset($record['visitors_count']) ? $record['visitors_count'] : 0) + 
                            (isset($record['students_count']) ? $record['students_count'] : 0)
                        ); ?>
                    </h4>
                    <p class="text-sm mb-0">รวมผู้เข้าชม</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- การดำเนินการ -->
<div class="card">
    <div class="card-header pb-0">
        <div class="d-flex align-items-center">
            <div class="icon icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-xl me-3">
                <span class="material-icons-round opacity-10">settings</span>
            </div>
            <div>
                 
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-outline-secondary me-2 mb-2">
                    <span class="material-icons-round me-2">arrow_back</span>
                    กลับรายการ
                </a>
                 
            </div>
            <div class="col-md-6 text-md-end">
<!--
                <a href="<?php echo site_url('service_stats/export_single/' . (isset($record['id']) ? $record['id'] : '0')); ?>" class="btn btn-success me-2 mb-2">
                    <span class="material-icons-round me-2">download</span>
                    ส่งออก PDF
                </a>
                <a href="<?php echo site_url('service_stats/print/' . (isset($record['id']) ? $record['id'] : '0')); ?>" class="btn btn-info mb-2" target="_blank">
                    <span class="material-icons-round me-2">print</span>
                    พิมพ์
                </a>
-->
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<!-- ไม่พบข้อมูล -->
<div class="card">
    <div class="card-body text-center py-5">
        <div class="icon icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mx-auto mb-4" style="width: 80px; height: 80px;">
            <span class="material-icons-round opacity-10" style="font-size: 3rem;">warning</span>
        </div>
        <h5 class="text-muted">ไม่พบข้อมูล</h5>
        <p class="text-muted mb-4">ไม่พบข้อมูลที่ต้องการ หรือข้อมูลอาจถูกลบไปแล้ว</p>
        <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-primary">
            <span class="material-icons-round me-2">arrow_back</span>
            กลับรายการ
        </a>
    </div>
</div>

<?php endif; ?>

<script>
// ข้อมูลสำหรับกราฟ
const chartData = {
    daily: {
        labels: ["OPD-Online", "IPD-Online", "OPD-Onsite", "IPD-Onsite"],
        data: [
            <?php echo isset($record['opd_online']) ? $record['opd_online'] : 0; ?>,
            <?php echo isset($record['ipd_online']) ? $record['ipd_online'] : 0; ?>,
            <?php echo isset($record['opd_onsite']) ? $record['opd_onsite'] : 0; ?>,
            <?php echo isset($record['ipd_onsite']) ? $record['ipd_onsite'] : 0; ?>
        ],
        colors: ["#667eea", "#764ba2", "#4facfe", "#00f2fe"]
    },
    patientTypes: {
        labels: ["4A", "3A", "3B", "2A", "2B", "2C", "1A", "1B", "1C", "1D"],
        data: [
            <?php echo isset($record['type_4a']) ? $record['type_4a'] : 0; ?>,
            <?php echo isset($record['type_3a']) ? $record['type_3a'] : 0; ?>,
            <?php echo isset($record['type_3b']) ? $record['type_3b'] : 0; ?>,
            <?php echo isset($record['type_2a']) ? $record['type_2a'] : 0; ?>,
            <?php echo isset($record['type_2b']) ? $record['type_2b'] : 0; ?>,
            <?php echo isset($record['type_2c']) ? $record['type_2c'] : 0; ?>,
            <?php echo isset($record['type_1a']) ? $record['type_1a'] : 0; ?>,
            <?php echo isset($record['type_1b']) ? $record['type_1b'] : 0; ?>,
            <?php echo isset($record['type_1c']) ? $record['type_1c'] : 0; ?>,
            <?php echo isset($record['type_1d']) ? $record['type_1d'] : 0; ?>
        ],
        colors: ["#ff6b6b", "#ee5a24", "#ffc107", "#28a745", "#20c997", "#17a2b8", "#007bff", "#6610f2", "#e83e8c", "#6c757d"]
    },
    admit: {
        labels: ["Admit ครั้งแรก", "Admit ครั้งรอง"],
        data: [
            <?php echo isset($record['admit_first']) ? $record['admit_first'] : 0; ?>,
            <?php echo isset($record['admit_second']) ? $record['admit_second'] : 0; ?>
        ],
        colors: ["#4facfe", "#00f2fe"]
    },
    discharge: {
        labels: ["Discharge ขาด", "Discharge ตามระบบ", "Discharge ป้องกันสิทธิ์"],
        data: [
            <?php echo isset($record['discharge_missing']) ? $record['discharge_missing'] : 0; ?>,
            <?php echo isset($record['discharge_system']) ? $record['discharge_system'] : 0; ?>,
            <?php echo isset($record['discharge_prevention']) ? $record['discharge_prevention'] : 0; ?>
        ],
        colors: ["#fa709a", "#fee140", "#ff6b6b"]
    },
    therapy: {
        labels: ["กายภาพบำบัด", "กิจกรรมบำบัด", "แก้ไขการพูด", "จิตวิทยา", "สังคมสงเคราะห์", "การศึกษาพิเศษ", "ศิลปะบำบัด", "ทันตกรรม"],
        data: [
            <?php echo isset($record['physiotherapy']) ? $record['physiotherapy'] : 0; ?>,
            <?php echo isset($record['occupational_therapy']) ? $record['occupational_therapy'] : 0; ?>,
            <?php echo isset($record['speech_therapy']) ? $record['speech_therapy'] : 0; ?>,
            <?php echo isset($record['psychology']) ? $record['psychology'] : 0; ?>,
            <?php echo isset($record['social_work']) ? $record['social_work'] : 0; ?>,
            <?php echo isset($record['special_education']) ? $record['special_education'] : 0; ?>,
            <?php echo isset($record['art_therapy']) ? $record['art_therapy'] : 0; ?>,
            <?php echo isset($record['dentistry']) ? $record['dentistry'] : 0; ?>
        ],
        colors: ["#667eea", "#764ba2", "#4facfe", "#00f2fe", "#fa709a", "#fee140", "#ff6b6b", "#ee5a24"]
    },
    staff: {
        labels: ["RN (พยาบาลวิชาชีพ)", "PN (พยาบาลเทคนิค)"],
        data: [
            <?php echo isset($record['rn_count']) ? $record['rn_count'] : 0; ?>,
            <?php echo isset($record['pn_count']) ? $record['pn_count'] : 0; ?>
        ],
        colors: ["#74b9ff", "#0984e3"]
    },
    visitors: {
        labels: ["ผู้ศึกษาดูงาน", "นักศึกษาฝึกปฏิบัติงาน"],
        data: [
            <?php echo isset($record['visitors_count']) ? $record['visitors_count'] : 0; ?>,
            <?php echo isset($record['students_count']) ? $record['students_count'] : 0; ?>
        ],
        colors: ["#4facfe", "#00f2fe"]
    }
};

// ฟังก์ชันสร้างกราฟโดนัท
function createDonutChart(canvasId, data, options = {}) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    // ตรวจสอบว่ามีข้อมูลหรือไม่
    const hasData = data.data.some(value => value > 0);
    
    if (!hasData) {
        // แสดงข้อความเมื่อไม่มีข้อมูล
        const context = ctx.getContext("2d");
        context.font = "16px Sarabun";
        context.textAlign = "center";
        context.fillStyle = "#6c757d";
        context.fillText("ไม่มีข้อมูล", ctx.width/2, ctx.height/2);
        return;
    }
    
    new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: data.labels,
            datasets: [{
                data: data.data,
                backgroundColor: data.colors,
                borderWidth: 3,
                borderColor: "#fff",
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            family: 'Sarabun',
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleFont: {
                        family: 'Sarabun',
                        size: 14
                    },
                    bodyFont: {
                        family: 'Sarabun',
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            const label = context.label || "";
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return label + ": " + value.toLocaleString() + " (" + percentage + "%)";
                        }
                    }
                }
            },
            cutout: "65%",
            ...options
        }
    });
}

// สร้างกราฟทั้งหมด
document.addEventListener("DOMContentLoaded", function() {
    createDonutChart("dailyChart", chartData.daily);
    createDonutChart("patientTypesChart", chartData.patientTypes);
    createDonutChart("admitChart", chartData.admit);
    createDonutChart("dischargeChart", chartData.discharge);
    createDonutChart("therapyChart", chartData.therapy);
    createDonutChart("staffChart", chartData.staff);
    createDonutChart("visitorsChart", chartData.visitors);
});
</script>

<?php
// จบ content buffer
$content = ob_get_clean();

// โหลด layout
$this->load->view('layouts/top_nav_layout', array('content' => $content, 'page_title' => $page_title));
?>

