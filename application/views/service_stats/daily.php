<?php
// กำหนดตัวแปรสำหรับ content
$content_html = '
<!-- บันทึกข้อมูลสถิติการให้บริการรายวัน -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-bar mr-2"></i>
                        ' . $page_title . '
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำ -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle mr-2"></i>คำแนะนำในการบันทึกข้อมูล</h5>
                        <p class="mb-2">กรุณากรอกข้อมูลสถิติการให้บริการประจำวันให้ครบถ้วนและถูกต้อง</p>
                        <p class="mb-0">ระบบจะตรวจสอบการบันทึกซ้ำของหน่วยงานเดียวกันในวันเดียวกัน</p>
                    </div>

                    <!-- Flash Messages -->';

if ($this->session->flashdata('success_message')) {
    $content_html .= '
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-2"></i>
                        ' . $this->session->flashdata('success_message') . '
                    </div>';
}

if ($this->session->flashdata('error_message')) {
    $content_html .= '
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ' . $this->session->flashdata('error_message') . '
                    </div>';
}

// แสดง warning message ถ้ามี
if (isset($warning_message) && !empty($warning_message)) {
    $content_html .= '
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ' . $warning_message . '
                    </div>';
}

$content_html .= '
                    <!-- ฟอร์มบันทึกข้อมูล -->
                    ' . form_open('service_stats/daily', array('id' => 'dailyStatsForm', 'class' => 'needs-validation', 'novalidate' => '')) . '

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
                                        <option value="">เลือกหน่วยงาน</option>';

if (!empty($departments) && is_array($departments)) {
    foreach ($departments as $dept_id => $dept_name) {
        // ตรวจสอบว่าเป็น array หรือ string
        if (is_array($dept_name)) {
            $id = isset($dept_name['id']) ? $dept_name['id'] : $dept_id;
            $name = isset($dept_name['department_name']) ? $dept_name['department_name'] : 
                   (isset($dept_name['name']) ? $dept_name['name'] : $dept_id);
        } else {
            $id = $dept_id;
            $name = $dept_name;
        }
        
        // ข้าม option ที่เป็น default
        if ($id === '' || $name === 'เลือกหน่วยงาน') {
            continue;
        }
        
        // เลือก default ตาม user login
        $selected = '';
        if (isset($default_department) && $default_department == $id) {
            $selected = ' selected';
        }
        
        $content_html .= '
                                        <option value="' . htmlspecialchars($id) . '"' . $selected . '>
                                            ' . htmlspecialchars($name) . '
                                        </option>';
    }
}

$content_html .= '
                                    </select>
                                    <div class="invalid-feedback">กรุณาเลือกหน่วยงาน</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_from">วันที่บันทึก <span class="text-danger">*</span></label>
                                    <input type="date" name="date_from" id="date_from" class="form-control" 
                                           value="' . date('Y-m-d') . '" required>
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

                    <!-- จำแนกประเภทผู้ป่วย -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-users mr-2"></i>จำแนกประเภทผู้ป่วย
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_4a">4A</label>
                                    <input type="number" name="type_4a" id="type_4a" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_3a">3A</label>
                                    <input type="number" name="type_3a" id="type_3a" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_3b">3B</label>
                                    <input type="number" name="type_3b" id="type_3b" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_2a">2A</label>
                                    <input type="number" name="type_2a" id="type_2a" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_2b">2B</label>
                                    <input type="number" name="type_2b" id="type_2b" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_2c">2C</label>
                                    <input type="number" name="type_2c" id="type_2c" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_1a">1A</label>
                                    <input type="number" name="type_1a" id="type_1a" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_1b">1B</label>
                                    <input type="number" name="type_1b" id="type_1b" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_1c">1C</label>
                                    <input type="number" name="type_1c" id="type_1c" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type_1d">1D</label>
                                    <input type="number" name="type_1d" id="type_1d" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- การ Admit และ Discharge -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-hospital mr-2"></i>การ Admit และ Discharge
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="admit_first">Admit ครั้งแรก</label>
                                    <input type="number" name="admit_first" id="admit_first" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="admit_second">Admit ครั้งรอง</label>
                                    <input type="number" name="admit_second" id="admit_second" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discharge_missing">Discharge ขาด</label>
                                    <input type="number" name="discharge_missing" id="discharge_missing" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discharge_system">Discharge ตามระบบ</label>
                                    <input type="number" name="discharge_system" id="discharge_system" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discharge_prevention">Discharge ป้องกันสิทธิ์</label>
                                    <input type="number" name="discharge_prevention" id="discharge_prevention" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ส่งสหวิชาชีพ -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-user-md mr-2"></i>ส่งสหวิชาชีพ
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="physiotherapy">กายภาพบำบัด (คน)</label>
                                    <input type="number" name="physiotherapy" id="physiotherapy" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="occupational_therapy">กิจกรรมบำบัด (คน)</label>
                                    <input type="number" name="occupational_therapy" id="occupational_therapy" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="speech_therapy">แก้ไขการพูด (คน)</label>
                                    <input type="number" name="speech_therapy" id="speech_therapy" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="psychology">จิตวิทยา (คน)</label>
                                    <input type="number" name="psychology" id="psychology" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="social_work">สังคมสงเคราะห์ (คน)</label>
                                    <input type="number" name="social_work" id="social_work" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="special_education">การศึกษาพิเศษ (คน)</label>
                                    <input type="number" name="special_education" id="special_education" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="art_therapy">ศิลปะบำบัด (คน)</label>
                                    <input type="number" name="art_therapy" id="art_therapy" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dentistry">ทันตกรรม (คน)</label>
                                    <input type="number" name="dentistry" id="dentistry" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="other_services">อื่น ๆ</label>
                                    <input type="text" name="other_services" id="other_services" class="form-control" 
                                           placeholder="ระบุรายละเอียด">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- จำนวนบุคลากร -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-users-cog mr-2"></i>จำนวนบุคลากร
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rn_count">RN</label>
                                    <input type="number" name="rn_count" id="rn_count" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pn_count">PN</label>
                                    <input type="number" name="pn_count" id="pn_count" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- จำนวนผู้เข้าชม -->
                    <div class="form-section mb-4">
                        <div class="section-header">
                            <i class="fas fa-eye mr-2"></i>จำนวนผู้เข้าชม
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="visitors_count">จำนวนผู้ศึกษาดูงาน</label>
                                    <input type="number" name="visitors_count" id="visitors_count" class="form-control" 
                                           min="0" placeholder="จำนวน">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="students_count">จำนวนนักศึกษาฝึกปฏิบัติงาน</label>
                                    <input type="number" name="students_count" id="students_count" class="form-control" 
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

                    ' . form_close() . '

                    <!-- ลิงก์ประวัติการบันทึก -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="' . site_url('service_stats/history') . '" class="btn btn-outline-info">
                                    <i class="fas fa-history mr-2"></i>ดูประวัติการบันทึก
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="' . site_url('service_stats') . '" class="btn btn-outline-primary">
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
';

// โหลด layout พร้อมส่ง content เป็น string
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => $content_html
));
?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script><!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    
    /* Footer Fixes */
    .footer {
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
        margin-top: 50px;
        padding: 20px 0;
    }
    
    .footer .copyright {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .footer .nav-footer .nav-link {
        color: #6c757d;
        font-size: 0.875rem;
        padding: 0.25rem 0.75rem;
    }
    
    .footer .nav-footer .nav-link:hover {
        color: #495057;
    }
    
    /* Ensure footer stays at bottom */
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    .container-fluid {
        flex: 1;
    }
}
</style>

<script>
$(document).ready(function() {
    // Check for duplicate records
    function checkDuplicate() {
        var departmentId = $('#department_id').val();
        var recordDate = $('#date_from').val();
        
        if (departmentId && recordDate) {
            $.ajax({
                url: '<?php echo base_url("index.php/service_stats/check_duplicate"); ?>',
                type: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    department_id: departmentId,
                    date_from: recordDate
                },
                dataType: 'json',
                timeout: 10000,
                success: function(response) {
                    if (response.exists) {
                        $('#duplicateWarning').show();
                        $('#duplicateMessage').text('พบข้อมูลของหน่วยงานนี้ในวันที่เลือกแล้ว การบันทึกจะเป็นการแก้ไขข้อมูลเดิม');
                        $('#submitBtn').html('<i class="fas fa-edit mr-2"></i>แก้ไขข้อมูล');
                    } else {
                        $('#duplicateWarning').hide();
                        $('#submitBtn').html('<i class="fas fa-save mr-2"></i>บันทึกข้อมูล');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Duplicate Check Error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText,
                        statusCode: xhr.status
                    });
                    // ไม่แสดง error สำหรับ duplicate check เพื่อไม่รบกวนผู้ใช้
                }
            });
        }
    }
    
    // Check duplicate when department or date changes
    $('#department_id, #date_from').on('change', function() {
        checkDuplicate();
    });

    // Form validation
    $('#dailyStatsForm').on('submit', function(e) {
        e.preventDefault(); // ป้องกันการ submit แบบปกติ
        
        // Check required fields
        if (!$('#department_id').val() || !$('#date_from').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'กรุณากรอกข้อมูลให้ครบ',
                text: 'กรุณาเลือกหน่วยงานและวันที่บันทึก',
                confirmButtonText: 'ตกลง',
                allowOutsideClick: false,
                allowEscapeKey: false
            });
            return false;
        }
        
        // Show loading
        Swal.fire({
            title: 'กำลังบันทึกข้อมูล...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            didOpen: function() {
                Swal.showLoading();
            }
        });
        
        // Submit form
        $.ajax({
            url: '<?php echo base_url("index.php/service_stats/daily"); ?>',
            type: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            data: $(this).serialize(),
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                console.log('AJAX Success Response:', response);
                console.log('Response type:', typeof response);
                console.log('Response length:', response ? response.length || 'N/A' : 'null/undefined');
                Swal.close();
                
                // ตรวจสอบว่า response เป็น empty หรือไม่
                if (!response) {
                    console.error('Empty response received');
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: 'ไม่ได้รับการตอบกลับจากเซิร์ฟเวอร์',
                        confirmButtonText: 'ตกลง',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });
                    return;
                }
                
                // เพิ่มการตรวจสอบ response type
                if (typeof response === 'string') {
                    console.log('Response is string, attempting to parse JSON...');
                    try {
                        response = JSON.parse(response);
                        console.log('Successfully parsed JSON:', response);
                    } catch (e) {
                        console.error('Failed to parse response as JSON:', response);
                        console.error('Parse error:', e);
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถประมวลผลข้อมูลจากเซิร์ฟเวอร์ได้',
                            footer: 'Response: ' + response.substring(0, 100) + (response.length > 100 ? '...' : ''),
                            confirmButtonText: 'ตกลง',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });
                        return;
                    }
                }
                
                if (response && response.success) {
                    console.log('Success response detected, showing success alert...');
                    // แสดง SweetAlert สำเร็จ
                    Swal.fire({
                        icon: 'success',
                        title: 'บันทึกข้อมูลสำเร็จ!',
                        text: response.message || 'ข้อมูลได้รับการบันทึกเรียบร้อยแล้ว',
                        confirmButtonText: 'ไปดูประวัติการบันทึก',
                        cancelButtonText: 'อยู่หน้านี้ต่อ',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        timer: null,
                        timerProgressBar: false,
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    }).then(function(result) {
                        console.log('SweetAlert result:', result);
                        console.log('isConfirmed:', result.isConfirmed);
                        console.log('isDismissed:', result.isDismissed);
                        console.log('isDenied:', result.isDenied);
                        
                        if (result.isConfirmed) {
                            // ไปหน้า history
                            console.log('Redirecting to history page...');
                            window.location.href = '<?php echo base_url("index.php/service_stats/history"); ?>';
                        } else if (result.isDismissed || result.isDenied) {
                            // อยู่หน้าเดิมและ reset form
                            console.log('Staying on current page, resetting form...');
                            if (typeof resetForm === 'function') {
                                resetForm();
                            } else {
                                console.error('resetForm function not found');
                                $('#dailyStatsForm')[0].reset();
                            }
                        }
                    });
                } else {
                    console.log('Error response or no success flag:', response);
                    // แสดง error
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: (response && response.message) ? response.message : 'ไม่สามารถบันทึกข้อมูลได้',
                        footer: response ? 'Response: ' + JSON.stringify(response) : 'No response data',
                        confirmButtonText: 'ตกลง',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                
                var errorMessage = 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้';
                var errorDetails = {
                    status: status,
                    error: error,
                    statusCode: xhr.status,
                    responseText: xhr.responseText
                };
                
                console.log('Form Submission Error:', errorDetails);
                
                // แสดงข้อความ error ที่ละเอียดขึ้นสำหรับ debugging
                if (xhr.status === 404) {
                    errorMessage = 'ไม่พบหน้าที่ต้องการ (404)';
                } else if (xhr.status === 500) {
                    errorMessage = 'เกิดข้อผิดพลาดภายในเซิร์ฟเวอร์ (500)';
                } else if (xhr.status === 0) {
                    errorMessage = 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ กรุณาตรวจสอบการเชื่อมต่ออินเทอร์เน็ต';
                } else if (status === 'timeout') {
                    errorMessage = 'การเชื่อมต่อหมดเวลา กรุณาลองใหม่อีกครั้ง';
                } else if (status === 'parsererror') {
                    errorMessage = 'เกิดข้อผิดพลาดในการประมวลผลข้อมูล';
                    console.log('Parse Error - Response Text:', xhr.responseText);
                    
                    // พยายาม parse JSON จาก response text
                    try {
                        var jsonStart = xhr.responseText.indexOf('{');
                        if (jsonStart !== -1) {
                            var jsonPart = xhr.responseText.substring(jsonStart);
                            var jsonEnd = jsonPart.lastIndexOf('}') + 1;
                            if (jsonEnd > 0) {
                                var cleanJson = jsonPart.substring(0, jsonEnd);
                                var parsedResponse = JSON.parse(cleanJson);
                                if (parsedResponse.message) {
                                    errorMessage = parsedResponse.message;
                                }
                            }
                        }
                    } catch (e) {
                        console.log('Failed to extract JSON from response:', e);
                    }
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: errorMessage,
                    footer: 'รหัสข้อผิดพลาด: ' + xhr.status + ' (' + status + ')',
                    confirmButtonText: 'ตกลง',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                });
            }
        });
    });
    
    // Reset form function
    window.resetForm = function() {
        $('#dailyStatsForm')[0].reset();
        $('#duplicateWarning').hide();
        $('#submitBtn').html('<i class="fas fa-save mr-2"></i>บันทึกข้อมูล');
        
        // Reset date field
        $('#date_from').val(new Date().toISOString().split('T')[0]);
    };
    
    // Auto-calculate totals (optional)
    $('input[type="number"]').on('input', function() {
        // You can add auto-calculation logic here if needed
    });
});
</script>

