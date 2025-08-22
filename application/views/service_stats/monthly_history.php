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
                                <i class="material-icons-round me-2">event_note</i>
                                ประวัติการบันทึกข้อมูลรายเดือน
                            </h4>
                            <small class="opacity-75">Monthly Service Statistics History</small>
                        </div>
                        <div>
                            <a href="<?php echo base_url('index.php/service_stats/monthly'); ?>" class="btn btn-light btn-sm">
                                <i class="material-icons-round me-1">add</i>
                                บันทึกข้อมูลใหม่
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body">
                    <form method="get" id="filterForm">
                        <div class="row g-3">
                            <?php if ($user_role === 'admin'): ?>
                            <div class="col-md-3">
                                <label for="department_id" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">business</i>
                                    หน่วยงาน
                                </label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">-- ทุกหน่วยงาน --</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>" 
                                                <?php echo (isset($filters['department_id']) && $filters['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($dept['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>
                            
                            <div class="col-md-2">
                                <label for="year" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">calendar_today</i>
                                    ปี
                                </label>
                                <select class="form-select" id="year" name="year">
                                    <option value="">-- ทุกปี --</option>
                                    <?php foreach ($years as $year): ?>
                                        <option value="<?php echo $year; ?>" 
                                                <?php echo (isset($filters['record_year']) && $filters['record_year'] == $year) ? 'selected' : ''; ?>>
                                            <?php echo $year; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="month" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">event</i>
                                    เดือน
                                </label>
                                <select class="form-select" id="month" name="month">
                                    <option value="">-- ทุกเดือน --</option>
                                    <?php foreach ($months as $month_num => $month_name): ?>
                                        <option value="<?php echo $month_num; ?>" 
                                                <?php echo (isset($filters['record_month']) && $filters['record_month'] == $month_num) ? 'selected' : ''; ?>>
                                            <?php echo $month_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label for="status" class="form-label fw-bold">
                                    <i class="material-icons-round me-1">flag</i>
                                    สถานะ
                                </label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">-- ทุกสถานะ --</option>
                                    <?php foreach ($statuses as $status_key => $status_name): ?>
                                        <option value="<?php echo $status_key; ?>" 
                                                <?php echo (isset($filters['status']) && $filters['status'] == $status_key) ? 'selected' : ''; ?>>
                                            <?php echo $status_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="material-icons-round me-1">search</i>
                                        ค้นหา
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Results Section -->
            <div class="card shadow-lg border-0">
                <div class="card-body">
                    <?php if (empty($records)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="material-icons-round" style="font-size: 4rem; color: #6c757d;">inbox</i>
                            </div>
                            <h5 class="text-muted">ไม่พบข้อมูลการบันทึก</h5>
                            <p class="text-muted">ยังไม่มีการบันทึกข้อมูลรายเดือนในระบบ</p>
                            <a href="<?php echo base_url('index.php/service_stats/monthly'); ?>" class="btn btn-primary">
                                <i class="material-icons-round me-1">add</i>
                                เริ่มบันทึกข้อมูล
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Summary Stats -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="card-title mb-0">ทั้งหมด</h6>
                                                <h3 class="mb-0"><?php echo count($records); ?></h3>
                                            </div>
                                            <div class="ms-3">
                                                <i class="material-icons-round" style="font-size: 2.5rem;">description</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="card-title mb-0">อนุมัติแล้ว</h6>
                                                <h3 class="mb-0"><?php echo count(array_filter($records, function($r) { return $r['status'] == 'approved'; })); ?></h3>
                                            </div>
                                            <div class="ms-3">
                                                <i class="material-icons-round" style="font-size: 2.5rem;">check_circle</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="card-title mb-0">ส่งแล้ว</h6>
                                                <h3 class="mb-0"><?php echo count(array_filter($records, function($r) { return $r['status'] == 'submitted'; })); ?></h3>
                                            </div>
                                            <div class="ms-3">
                                                <i class="material-icons-round" style="font-size: 2.5rem;">send</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="card-title mb-0">ร่าง</h6>
                                                <h3 class="mb-0"><?php echo count(array_filter($records, function($r) { return $r['status'] == 'draft'; })); ?></h3>
                                            </div>
                                            <div class="ms-3">
                                                <i class="material-icons-round" style="font-size: 2.5rem;">draft</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Records Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">#</th>
                                        <?php if ($user_role === 'admin'): ?>
                                        <th width="20%">หน่วยงาน</th>
                                        <?php endif; ?>
                                        <th width="15%">เดือน/ปี</th>
                                        <th width="12%">สถานะ</th>
                                        <th width="15%">วันที่บันทึก</th>
                                        <th width="15%">วันที่ส่ง</th>
                                        <th width="18%">การดำเนินการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($records as $index => $record): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <?php if ($user_role === 'admin'): ?>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="material-icons-round me-2 text-primary">business</i>
                                                <?php echo htmlspecialchars($record['department_name']); ?>
                                            </div>
                                        </td>
                                        <?php endif; ?>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="material-icons-round me-2 text-info">calendar_month</i>
                                                <?php echo $record['month_name_th'] . ' ' . $record['record_year']; ?>
                                            </div>
                                        </td>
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
                                            <span class="badge bg-<?php echo $status_class; ?> d-flex align-items-center">
                                                <i class="material-icons-round me-1" style="font-size: 1rem;"><?php echo $status_icon; ?></i>
                                                <?php echo $record['status_name_th']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="material-icons-round me-1" style="font-size: 1rem;">schedule</i>
                                                <?php echo date('d/m/Y H:i', strtotime($record['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($record['submitted_at']): ?>
                                                <small class="text-muted">
                                                    <i class="material-icons-round me-1" style="font-size: 1rem;">send</i>
                                                    <?php echo date('d/m/Y H:i', strtotime($record['submitted_at'])); ?>
                                                </small>
                                            <?php else: ?>
                                                <small class="text-muted">-</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo base_url('index.php/service_stats/monthly_view/' . $record['id']); ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="ดูรายละเอียด">
                                                    <i class="material-icons-round">visibility</i>
                                                </a>
                                                
                                                <?php if ($record['status'] == 'draft' || $record['status'] == 'rejected'): ?>
                                                <a href="<?php echo base_url('index.php/service_stats/monthly?edit=' . $record['id']); ?>" 
                                                   class="btn btn-sm btn-outline-warning" title="แก้ไข">
                                                    <i class="material-icons-round">edit</i>
                                                </a>
                                                <?php endif; ?>
                                                
                                                <?php if ($record['status'] != 'approved'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteRecord(<?php echo $record['id']; ?>)" title="ลบ">
                                                    <i class="material-icons-round">delete</i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Styles for Monthly History */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.875rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    
    .btn-group .btn {
        margin-right: 0;
        margin-bottom: 2px;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
}
</style>

<script>
$(document).ready(function() {
    // Auto-submit form when filter changes
    $('#filterForm select').on('change', function() {
        $('#filterForm').submit();
    });
});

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
                            location.reload();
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
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php $this->load->view('layouts/footer'); ?>

