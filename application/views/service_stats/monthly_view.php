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
                                <i class="material-icons-round me-2">visibility</i>
                                รายละเอียดข้อมูลรายเดือน
                            </h4>
                            <small class="opacity-75">Monthly Service Statistics Details</small>
                        </div>
                        <div>
                            <a href="<?php echo base_url('index.php/service_stats/monthly_history'); ?>" class="btn btn-light btn-sm">
                                <i class="material-icons-round me-1">arrow_back</i>
                                กลับไปประวัติ
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Record Information -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">
                                <i class="material-icons-round me-2">info</i>
                                ข้อมูลทั่วไป
                            </h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%" class="fw-bold">หน่วยงาน:</td>
                                    <td><?php echo htmlspecialchars($record['department_name']); ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">เดือน/ปี:</td>
                                    <td><?php echo $record['month_name_th'] . ' ' . $record['record_year']; ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">สถานะ:</td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        $status_icon = '';
                                        switch ($record['status']) {
                                            case 'approved':
                                                $status_class = 'success';
                                                $status_icon = 'check_circle';
                                                break;
                                            case 'submitted':
                                                $status_class = 'warning';
                                                $status_icon = 'send';
                                                break;
                                            case 'rejected':
                                                $status_class = 'danger';
                                                $status_icon = 'cancel';
                                                break;
                                            default:
                                                $status_class = 'secondary';
                                                $status_icon = 'draft';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $status_class; ?> d-flex align-items-center" style="width: fit-content;">
                                            <i class="material-icons-round me-1" style="font-size: 1rem;"><?php echo $status_icon; ?></i>
                                            <?php echo $record['status_name_th']; ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">
                                <i class="material-icons-round me-2">schedule</i>
                                ข้อมูลการบันทึก
                            </h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%" class="fw-bold">วันที่บันทึก:</td>
                                    <td><?php echo date('d/m/Y H:i:s', strtotime($record['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">วันที่แก้ไขล่าสุด:</td>
                                    <td><?php echo date('d/m/Y H:i:s', strtotime($record['updated_at'])); ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">วันที่ส่ง:</td>
                                    <td>
                                        <?php if ($record['submitted_at']): ?>
                                            <?php echo date('d/m/Y H:i:s', strtotime($record['submitted_at'])); ?>
                                        <?php else: ?>
                                            <span class="text-muted">ยังไม่ได้ส่ง</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Data Display -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="material-icons-round me-2">assignment</i>
                        ข้อมูลตัวชี้วัด
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($form_structure) || empty($record['form_data'])): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="material-icons-round" style="font-size: 4rem; color: #6c757d;">assignment_late</i>
                            </div>
                            <h5 class="text-muted">ไม่พบข้อมูลตัวชี้วัด</h5>
                            <p class="text-muted">ยังไม่มีการกรอกข้อมูลตัวชี้วัดสำหรับการบันทึกนี้</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($form_structure as $indicator): ?>
                            <div class="indicator-section mb-4">
                                <div class="indicator-header">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="material-icons-round me-2">assignment_turned_in</i>
                                        <?php echo htmlspecialchars($indicator['indicator_title']); ?>
                                    </h6>
                                </div>
                                
                                <div class="row">
                                    <?php foreach ($indicator['fields'] as $field): ?>
                                        <?php 
                                        $field_value = isset($record['form_data'][$field['field_code']]) ? $record['form_data'][$field['field_code']] : '';
                                        ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="field-display">
                                                <label class="form-label fw-bold text-dark">
                                                    <?php echo $field['field_code']; ?>: <?php echo htmlspecialchars($field['field_label']); ?>
                                                    <?php if ($field['is_required']): ?>
                                                        <span class="text-danger">*</span>
                                                    <?php endif; ?>
                                                </label>
                                                <div class="field-value">
                                                    <?php if ($field_value !== ''): ?>
                                                        <?php if ($field['field_type'] === 'select' && isset($field['field_options'])): ?>
                                                            <?php
                                                            $option_label = $field_value;
                                                            foreach ($field['field_options'] as $option) {
                                                                if ($option['value'] == $field_value) {
                                                                    $option_label = $option['label'];
                                                                    break;
                                                                }
                                                            }
                                                            ?>
                                                            <div class="value-display bg-light p-2 rounded">
                                                                <?php echo htmlspecialchars($option_label); ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="value-display bg-light p-2 rounded">
                                                                <?php echo htmlspecialchars($field_value); ?>
                                                                <?php if ($field['field_type'] === 'number'): ?>
                                                                    <small class="text-muted ms-2">(ตัวเลข)</small>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <div class="value-display bg-light p-2 rounded text-muted">
                                                            <i>ไม่ได้กรอกข้อมูล</i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <?php if (!empty($field['help_text'])): ?>
                                                    <small class="text-muted">
                                                        <i class="material-icons-round me-1" style="font-size: 1rem;">help_outline</i>
                                                        <?php echo htmlspecialchars($field['help_text']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <?php if ($indicator !== end($form_structure)): ?>
                                <hr class="my-4">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <?php if ($record['status'] == 'draft' || $record['status'] == 'rejected'): ?>
            <div class="card shadow-lg border-0 mt-4">
                <div class="card-body text-center">
                    <h6 class="mb-3">การดำเนินการ</h6>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="<?php echo base_url('index.php/service_stats/monthly?edit=' . $record['id']); ?>" 
                           class="btn btn-warning">
                            <i class="material-icons-round me-2">edit</i>
                            แก้ไขข้อมูล
                        </a>
                        
                        <button type="button" class="btn btn-danger" 
                                onclick="deleteRecord(<?php echo $record['id']; ?>)">
                            <i class="material-icons-round me-2">delete</i>
                            ลบข้อมูล
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Custom Styles for Monthly View */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.indicator-section {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    border-left: 4px solid #667eea;
}

.indicator-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin: -20px -20px 20px -20px;
}

.field-display {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    height: 100%;
    transition: all 0.3s ease;
}

.field-display:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.form-label {
    color: #495057;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.value-display {
    min-height: 40px;
    display: flex;
    align-items: center;
    font-weight: 500;
    color: #495057;
}

.badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.table-borderless td {
    padding: 0.5rem 0;
    border: none;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .indicator-section {
        padding: 15px;
    }
    
    .indicator-header {
        margin: -15px -15px 15px -15px;
        padding: 10px 15px;
    }
    
    .field-display {
        padding: 10px;
        margin-bottom: 15px;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 10px !important;
    }
}

/* Print styles */
@media print {
    .card-header,
    .btn,
    .navbar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .indicator-section {
        break-inside: avoid;
    }
}
</style>

<script>
function deleteRecord(id) {
    Swal.fire({
        title: 'ยืนยันการลบ',
        text: 'คุณต้องการลบข้อมูลการบันทึกนี้ใช่หรือไม่?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ลบ',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'กำลังลบข้อมูล...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '<?php echo base_url("index.php/service_stats/delete_monthly"); ?>',
                type: 'POST',
                data: {
                    id: id,
                    csrf_token: $('input[name="csrf_token"]').val()
                },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'ลบข้อมูลสำเร็จ',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '<?php echo base_url("index.php/service_stats/monthly_history"); ?>';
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
                        text: 'ไม่สามารถลบข้อมูลได้ กรุณาลองใหม่อีกครั้ง'
                    });
                }
            });
        }
    });
}

// Print function
function printRecord() {
    window.print();
}
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php $this->load->view('layouts/footer'); ?>

