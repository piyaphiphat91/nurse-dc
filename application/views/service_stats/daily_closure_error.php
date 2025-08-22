<?php
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => function() {
?>

<!-- บันทึกข้อมูลสถิติการให้บริการรายวัน -->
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
                        <h5><i class="fas fa-info-circle mr-2"></i>คำแนะนำในการบันทึกข้อมูล</h5>
                        <p class="mb-2">กรุณากรอกข้อมูลสถิติการให้บริการประจำวันให้ครบถ้วนและถูกต้อง</p>
                        <p class="mb-0">ระบบจะตรวจสอบการบันทึกซ้ำของหน่วยงานเดียวกันในวันเดียวกัน</p>
                    </div>

                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success_message')): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php echo $this->session->flashdata('success_message'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error_message')): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <?php echo $this->session->flashdata('error_message'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- ฟอร์มบันทึกข้อมูล -->
                    <?php echo form_open('service_stats/daily/save', array('id' => 'dailyStatsForm', 'class' => 'needs-validation', 'novalidate' => '')); ?>

                    <!-- ข้อมูลพื้นฐาน -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-building mr-2"></i>ข้อมูลพื้นฐาน
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="department_id">หน่วยงาน <span class="text-danger">*</span></label>
                                    <select name="department_id" id="department_id" class="form-control" required>
                                        <option value="">เลือกหน่วยงาน</option>
                                        <?php if (!empty($departments)): ?>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?php echo $dept['id']; ?>">
                                                    <?php echo htmlspecialchars($dept['department_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกหน่วยงาน</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="record_date">วันที่บันทึก <span class="text-danger">*</span></label>
                                    <input type="text" name="record_date" id="record_date" class="form-control" 
                                           placeholder="เลือกวันที่" required readonly>
                                    <div class="invalid-feedback">กรุณาเลือกวันที่</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="target_beds">เป้าครองเตียง</label>
                                    <input type="number" name="target_beds" id="target_beds" class="form-control" 
                                           min="0" placeholder="จำนวนเตียง">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ยอดรายวัน -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-chart-line mr-2"></i>ยอดรายวัน
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="current_total">ยอดปัจจุบัน</label>
                                    <input type="number" name="current_total" id="current_total" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="opd_online">OPD-Online</label>
                                    <input type="number" name="opd_online" id="opd_online" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ipd_online">IPD-Online</label>
                                    <input type="number" name="ipd_online" id="ipd_online" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="opd_onsite">OPD-Onsite</label>
                                    <input type="number" name="opd_onsite" id="opd_onsite" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ipd_onsite">IPD-Onsite</label>
                                    <input type="number" name="ipd_onsite" id="ipd_onsite" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- จำแนกตามสิทธิ์ -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-id-card mr-2"></i>จำแนกตามสิทธิ์
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="uc_rights">UC (บัตรทอง)</label>
                                    <input type="number" name="uc_rights" id="uc_rights" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="social_security">ประกันสังคม</label>
                                    <input type="number" name="social_security" id="social_security" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="government_welfare">สวัสดิการรักษาพยาบาล</label>
                                    <input type="number" name="government_welfare" id="government_welfare" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="self_pay">จ่ายเอง</label>
                                    <input type="number" name="self_pay" id="self_pay" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="other_rights">อื่นๆ</label>
                                    <input type="number" name="other_rights" id="other_rights" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ปุ่มบันทึก -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div id="duplicateWarning" class="alert alert-warning" style="display: none;">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <span id="duplicateMessage"></span>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="button" class="btn btn-secondary mr-2" onclick="resetForm()">
                                <i class="fas fa-undo mr-2"></i>รีเซ็ต
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save mr-2"></i>บันทึกข้อมูล
                            </button>
                        </div>
                    </div>

                    <?php echo form_close(); ?>

                    <!-- ลิงก์ประวัติการบันทึก -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-outline-info">
                                    <i class="fas fa-history mr-2"></i>ดูประวัติการบันทึก
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo site_url('service_stats'); ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar mr-2"></i>สถิติการให้บริการ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Flatpickr -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>

<style>
/* Custom CSS สำหรับฟอร์มบันทึกข้อมูล */
.form-section {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 0;
    overflow: hidden;
}

.section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    font-weight: bold;
    font-size: 1.1em;
    margin-bottom: 20px;
}

.form-section .card-body {
    padding: 20px;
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
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.alert {
    border-radius: 10px;
    border: none;
}

.card {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.text-danger {
    color: #dc3545 !important;
}

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.is-invalid {
    border-color: #dc3545;
}

.is-valid {
    border-color: #28a745;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .section-header {
        padding: 12px 15px;
        font-size: 1em;
    }
    
    .form-section .card-body {
        padding: 15px;
    }
    
    .btn-primary {
        width: 100%;
        margin-top: 10px;
    }
}
</style>

<script>
$(document).ready(function() {
    // Initialize Flatpickr for date picker
    flatpickr("#record_date", {
        dateFormat: "Y-m-d",
        locale: "th",
        maxDate: "today",
        defaultDate: "today"
    });
    
    // Check for duplicate records
    function checkDuplicate() {
        const departmentId = $('#department_id').val();
        const recordDate = $('#record_date').val();
        
        if (departmentId && recordDate) {
            $.ajax({
                url: '<?php echo site_url("service_stats/daily/check_duplicate"); ?>',
                type: 'POST',
                data: {
                    department_id: departmentId,
                    record_date: recordDate
                },
                dataType: 'json',
                success: function(response) {
                    if (response.exists) {
                        $('#duplicateWarning').show();
                        $('#duplicateMessage').text('พบข้อมูลของหน่วยงานนี้ในวันที่เลือกแล้ว การบันทึกจะเป็นการแก้ไขข้อมูลเดิม');
                        $('#submitBtn').html('<i class="fas fa-edit mr-2"></i>แก้ไขข้อมูล');
                    } else {
                        $('#duplicateWarning').hide();
                        $('#submitBtn').html('<i class="fas fa-save mr-2"></i>บันทึกข้อมูล');
                    }
                }
            });
        }
    }
    
    // Check duplicate when department or date changes
    $('#department_id, #record_date').on('change', function() {
        checkDuplicate();
    });
    
    // Form submission
    $('#dailyStatsForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate required fields
        if (!$('#department_id').val() || !$('#record_date').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'กรุณากรอกข้อมูลให้ครบ',
                text: 'กรุณาเลือกหน่วยงานและวันที่บันทึก',
                confirmButtonText: 'ตกลง'
            });
            return;
        }
        
        // Show loading
        Swal.fire({
            title: 'กำลังบันทึกข้อมูล...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Submit form
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'บันทึกข้อมูลสำเร็จ',
                        text: response.message,
                        confirmButtonText: 'ตกลง'
                    }).then(() => {
                        // Reset form or redirect
                        resetForm();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: response.message || 'ไม่สามารถบันทึกข้อมูลได้',
                        confirmButtonText: 'ตกลง'
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                    confirmButtonText: 'ตกลง'
                });
            }
        });
    });
    
    // Reset form function
    window.resetForm = function() {
        $('#dailyStatsForm')[0].reset();
        $('#duplicateWarning').hide();
        $('#submitBtn').html('<i class="fas fa-save mr-2"></i>บันทึกข้อมูล');
        
        // Reset flatpickr
        flatpickr("#record_date").setDate(new Date());
    };
    
    // Auto-calculate totals (optional)
    $('input[type="number"]').on('input', function() {
        // You can add auto-calculation logic here if needed
    });
});
</script>

<?php
    }
));
?>

