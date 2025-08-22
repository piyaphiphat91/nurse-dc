<?php $this->load->view('layouts/top_nav_layout'); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">
                                <i class="material-icons-round me-2">calendar_month</i>
                                บันทึกข้อมูลรายเดือน
                            </h4>
                            <small class="opacity-75">Monthly Service Statistics Form</small>
                        </div>
                        <div>
                            <a href="<?php echo base_url('index.php/service_stats/monthly_history'); ?>" class="btn btn-light btn-sm">
                                <i class="material-icons-round me-1">history</i>
                                ประวัติการบันทึก
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <form id="monthlyStatsForm" method="post">
                        <!-- Basic Information Section -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="department_id" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">business</i>
                                    หน่วยงาน <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                    <option value="">-- เลือกหน่วยงาน --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>" 
                                                <?php echo ($user_role !== 'admin' && $dept['id'] == $user_department) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($dept['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="record_month" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">event</i>
                                    เดือน <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="record_month" name="record_month" required>
                                    <option value="">-- เลือกเดือน --</option>
                                    <?php foreach ($months as $month_num => $month_name): ?>
                                        <option value="<?php echo $month_num; ?>" 
                                                <?php echo ($month_num == $current_month) ? 'selected' : ''; ?>>
                                            <?php echo $month_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="record_year" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">calendar_today</i>
                                    ปี <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="record_year" name="record_year" 
                                       value="<?php echo $current_year; ?>" min="2020" max="2030" required>
                            </div>
                        </div>

                        <!-- Load Form Button -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <button type="button" id="loadFormBtn" class="btn btn-info btn-lg">
                                    <i class="material-icons-round me-2">download</i>
                                    โหลดแบบฟอร์มตามหน่วยงาน
                                </button>
                                <small class="text-muted ms-3">กรุณาเลือกหน่วยงานก่อนโหลดแบบฟอร์ม</small>
                            </div>
                        </div>

                        <!-- Dynamic Form Container -->
                        <div id="dynamicFormContainer" style="display: none;">
                            <hr class="my-4">
                            <h5 class="mb-3">
                                <i class="material-icons-round me-2">assignment</i>
                                แบบฟอร์มตัวชี้วัด
                            </h5>
                            <div id="formContent">
                                <!-- Dynamic form content will be loaded here -->
                            </div>

                            <!-- Submit Buttons -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" name="status" value="draft" class="btn btn-secondary btn-lg">
                                            <i class="material-icons-round me-2">save</i>
                                            บันทึกร่าง
                                        </button>
                                        <button type="submit" name="status" value="submitted" class="btn btn-success btn-lg">
                                            <i class="material-icons-round me-2">send</i>
                                            ส่งข้อมูล
                                        </button>
                                        <button type="button" id="resetFormBtn" class="btn btn-outline-danger btn-lg">
                                            <i class="material-icons-round me-2">refresh</i>
                                            รีเซ็ตฟอร์ม
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h6 class="mb-0">กำลังโหลดข้อมูล...</h6>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Styles for Monthly Form */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.form-section {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    border-left: 4px solid #667eea;
}

.indicator-title {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 600;
}

.field-group {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.field-group:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.field-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 8px;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    border: none;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    border: none;
}

.progress-indicator {
    background: #e9ecef;
    height: 4px;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 20px;
}

.progress-bar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    height: 100%;
    transition: width 0.3s ease;
}

.help-text {
    font-size: 0.875rem;
    color: #6c757d;
    font-style: italic;
}

.required-field {
    color: #dc3545;
}

/* Animation for form loading */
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

.fade-in-up {
    animation: fadeInUp 0.5s ease-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem !important;
    }
    
    .btn-lg {
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }
    
    .indicator-title {
        padding: 10px 15px;
        font-size: 1rem;
    }
}
</style>

<script>
$(document).ready(function() {
    var formStructure = null;
    var formData = {};

    // Load form structure when department changes or load button clicked
    $('#loadFormBtn').on('click', function() {
        loadFormStructure();
    });

    $('#department_id').on('change', function() {
        if ($(this).val()) {
            $('#loadFormBtn').prop('disabled', false);
        } else {
            $('#loadFormBtn').prop('disabled', true);
            $('#dynamicFormContainer').hide();
        }
    });

    // Form submission
    $('#monthlyStatsForm').on('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm()) {
            return false;
        }
        
        submitForm();
    });

    // Reset form
    $('#resetFormBtn').on('click', function() {
        if (confirm('คุณต้องการรีเซ็ตฟอร์มใช่หรือไม่? ข้อมูลที่กรอกจะหายทั้งหมด')) {
            resetForm();
        }
    });

    function loadFormStructure() {
        var departmentId = $('#department_id').val();
        
        if (!departmentId) {
            Swal.fire({
                icon: 'warning',
                title: 'กรุณาเลือกหน่วยงาน',
                text: 'กรุณาเลือกหน่วยงานก่อนโหลดแบบฟอร์ม'
            });
            return;
        }

        // Show loading
        $('#loadingModal').modal('show');

        $.ajax({
            url: '<?php echo base_url("index.php/service_stats/get_form_structure"); ?>',
            type: 'POST',
            data: {
                department_id: departmentId,
                csrf_token: $('input[name="csrf_token"]').val()
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingModal').modal('hide');
                
                if (response.success) {
                    formStructure = response.data;
                    renderForm();
                    $('#dynamicFormContainer').show().addClass('fade-in-up');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: response.message
                    });
                }
            },
            error: function(xhr, status, error) {
                $('#loadingModal').modal('hide');
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาดในการเชื่อมต่อ',
                    text: 'ไม่สามารถโหลดแบบฟอร์มได้ กรุณาลองใหม่อีกครั้ง'
                });
            }
        });
    }

    function renderForm() {
        if (!formStructure || formStructure.length === 0) {
            $('#formContent').html('<div class="alert alert-info">ไม่พบแบบฟอร์มสำหรับหน่วยงานนี้</div>');
            return;
        }

        var html = '';
        var totalFields = 0;
        
        // Count total fields for progress
        formStructure.forEach(indicator => {
            totalFields += indicator.fields.length;
        });

        // Progress indicator
        html += `
            <div class="progress-indicator mb-4">
                <div class="progress-bar" style="width: 0%" id="formProgress"></div>
            </div>
        `;

        formStructure.forEach((indicator, indicatorIndex) => {
            html += `
                <div class="form-section" data-indicator="${indicator.indicator_id}">
                    <div class="indicator-title">
                        <h6 class="mb-0">
                            <i class="material-icons-round me-2">assignment_turned_in</i>
                            ${indicator.indicator_title}
                        </h6>
                    </div>
            `;

            indicator.fields.forEach((field, fieldIndex) => {
                html += `
                    <div class="field-group" data-field="${field.field_id}">
                        <label for="field_${field.field_id}" class="field-label">
                            ${field.field_code}: ${field.field_label}
                            ${field.is_required ? '<span class="required-field">*</span>' : ''}
                        </label>
                `;

                // Render field based on type
                switch (field.field_type) {
                    case 'number':
                        html += `
                            <input type="number" 
                                   class="form-control" 
                                   id="field_${field.field_id}" 
                                   name="field_${field.field_id}"
                                   data-field-code="${field.field_code}"
                                   ${field.is_required ? 'required' : ''}
                                   min="0"
                                   placeholder="กรอกตัวเลข">
                        `;
                        break;
                    case 'text':
                        html += `
                            <input type="text" 
                                   class="form-control" 
                                   id="field_${field.field_id}" 
                                   name="field_${field.field_id}"
                                   data-field-code="${field.field_code}"
                                   ${field.is_required ? 'required' : ''}
                                   placeholder="กรอกข้อความ">
                        `;
                        break;
                    case 'select':
                        html += `<select class="form-select" id="field_${field.field_id}" name="field_${field.field_id}" data-field-code="${field.field_code}" ${field.is_required ? 'required' : ''}>`;
                        html += `<option value="">-- เลือก --</option>`;
                        if (field.field_options) {
                            field.field_options.forEach(option => {
                                html += `<option value="${option.value}">${option.label}</option>`;
                            });
                        }
                        html += `</select>`;
                        break;
                }

                if (field.help_text) {
                    html += `<small class="help-text">${field.help_text}</small>`;
                }

                html += `</div>`;
            });

            html += `</div>`;
        });

        $('#formContent').html(html);

        // Add event listeners for progress tracking
        $('#formContent input, #formContent select').on('input change', function() {
            updateProgress();
        });

        updateProgress();
    }

    function updateProgress() {
        var totalFields = $('#formContent input, #formContent select').length;
        var filledFields = $('#formContent input, #formContent select').filter(function() {
            return $(this).val() !== '';
        }).length;
        
        var progress = totalFields > 0 ? (filledFields / totalFields) * 100 : 0;
        $('#formProgress').css('width', progress + '%');
    }

    function validateForm() {
        var departmentId = $('#department_id').val();
        var recordMonth = $('#record_month').val();
        var recordYear = $('#record_year').val();

        if (!departmentId || !recordMonth || !recordYear) {
            Swal.fire({
                icon: 'warning',
                title: 'ข้อมูลไม่ครบถ้วน',
                text: 'กรุณากรอกข้อมูลหน่วยงาน เดือน และปีให้ครบถ้วน'
            });
            return false;
        }

        // Check required fields
        var missingFields = [];
        $('#formContent input[required], #formContent select[required]').each(function() {
            if (!$(this).val()) {
                var fieldCode = $(this).data('field-code');
                missingFields.push(fieldCode);
            }
        });

        if (missingFields.length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'กรุณากรอกข้อมูลให้ครบถ้วน',
                text: 'ฟิลด์ที่จำเป็นต้องกรอก: ' + missingFields.join(', ')
            });
            return false;
        }

        return true;
    }

    function submitForm() {
        // Collect form data
        var formData = {};
        $('#formContent input, #formContent select').each(function() {
            var fieldCode = $(this).data('field-code');
            var value = $(this).val();
            if (fieldCode && value !== '') {
                formData[fieldCode] = value;
            }
        });

        // Show loading
        Swal.fire({
            title: 'กำลังบันทึกข้อมูล...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Get submit button value (status)
        var status = $('button[type="submit"]:focus').val() || 'draft';

        $.ajax({
            url: '<?php echo base_url("index.php/service_stats/monthly"); ?>',
            type: 'POST',
            data: {
                department_id: $('#department_id').val(),
                record_month: $('#record_month').val(),
                record_year: $('#record_year').val(),
                form_data: JSON.stringify(formData),
                status: status,
                csrf_token: $('input[name="csrf_token"]').val()
            },
            dataType: 'json',
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'บันทึกข้อมูลสำเร็จ!',
                        text: response.message,
                        confirmButtonText: 'ไปดูประวัติการบันทึก',
                        cancelButtonText: 'อยู่หน้านี้ต่อ',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?php echo base_url("index.php/service_stats/monthly_history"); ?>';
                        } else {
                            resetForm();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: response.message
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาดในการเชื่อมต่อ',
                    text: 'ไม่สามารถบันทึกข้อมูลได้ กรุณาลองใหม่อีกครั้ง'
                });
            }
        });
    }

    function resetForm() {
        $('#monthlyStatsForm')[0].reset();
        $('#dynamicFormContainer').hide();
        $('#formContent').empty();
        formData = {};
        formStructure = null;
        
        // Reset to default values
        $('#record_month').val('<?php echo $current_month; ?>');
        $('#record_year').val('<?php echo $current_year; ?>');
        
        <?php if ($user_role !== 'admin'): ?>
        $('#department_id').val('<?php echo $user_department; ?>');
        <?php endif; ?>
    }

    // Initialize form
    <?php if ($user_role !== 'admin'): ?>
    $('#department_id').val('<?php echo $user_department; ?>').trigger('change');
    <?php endif; ?>
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php $this->load->view('layouts/footer'); ?>

