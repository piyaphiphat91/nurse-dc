<?php
$this->load->view('layouts/top_nav_layout', array(
    'page_title' => $page_title,
    'content' => function() {
?>

<!-- ประวัติการบันทึกข้อมูลสถิติการให้บริการ -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-history mr-2"></i>
                        <?php echo $page_title; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำ -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle mr-2"></i>ประวัติการบันทึกข้อมูล</h5>
                        <p class="mb-2">แสดงประวัติการบันทึกข้อมูลสถิติการให้บริการทั้งหมด</p>
                        <p class="mb-0">สามารถค้นหา กรอง และส่งออกข้อมูลได้</p>
                    </div>

                    <!-- Flash Messages -->
                    <?php if ($this->session->flashdata('success_message')): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?php echo $this->session->flashdata('success_message'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- ฟิลเตอร์และค้นหา -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-filter mr-2"></i>ค้นหาและกรองข้อมูล
                            </h6>
                        </div>
                        <div class="card-body">
                            <form id="filterForm" method="get">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="department_filter">หน่วยงาน</label>
                                            <select name="department_id" id="department_filter" class="form-control">
                                                <option value="">ทุกหน่วยงาน</option>
                                                <?php if (!empty($departments)): ?>
                                                    <?php foreach ($departments as $dept): ?>
                                                        <option value="<?php echo $dept['id']; ?>" 
                                                                <?php echo ($this->input->get('department_id') == $dept['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($dept['department_name']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_from">วันที่เริ่มต้น</label>
                                            <input type="date" name="date_from" id="date_from" class="form-control" 
                                                   value="<?php echo $this->input->get('date_from'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_to">วันที่สิ้นสุด</label>
                                            <input type="date" name="date_to" id="date_to" class="form-control" 
                                                   value="<?php echo $this->input->get('date_to'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div class="d-block">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-search mr-2"></i>ค้นหา
                                                </button>
                                                <a href="<?php echo site_url('service_stats/history'); ?>" class="btn btn-secondary">
                                                    <i class="fas fa-undo mr-2"></i>รีเซ็ต
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- สรุปข้อมูล -->
                    <?php if (!empty($summary)): ?>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4><?php echo number_format($summary['total_records']); ?></h4>
                                    <p class="mb-0">รายการทั้งหมด</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4><?php echo number_format($summary['total_opd']); ?></h4>
                                    <p class="mb-0">ผู้ป่วยนอกรวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4><?php echo number_format($summary['total_ipd']); ?></h4>
                                    <p class="mb-0">ผู้ป่วยในรวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4><?php echo $summary['departments_count']; ?></h4>
                                    <p class="mb-0">หน่วยงาน</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- ตารางข้อมูล -->
                    <div class="card">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-table mr-2"></i>รายการข้อมูล
                                <?php if (!empty($records)): ?>
                                    <span class="badge badge-primary"><?php echo count($records); ?> รายการ</span>
                                <?php endif; ?>
                            </h6>
                            <div>
                                <a href="<?php echo site_url('service_stats/export?' . $_SERVER['QUERY_STRING']); ?>" 
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-download mr-2"></i>ส่งออก Excel
                                </a>
                                <a href="<?php echo site_url('service_stats/daily'); ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-2"></i>บันทึกใหม่
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($records)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th width="8%">วันที่</th>
                                                <th width="20%">หน่วยงาน</th>
                                                <th width="10%" class="text-center">ยอดปัจจุบัน</th>
                                                <th width="10%" class="text-center">OPD Online</th>
                                                <th width="10%" class="text-center">IPD Online</th>
                                                <th width="10%" class="text-center">OPD Onsite</th>
                                                <th width="10%" class="text-center">IPD Onsite</th>
                                                <th width="12%" class="text-center">บันทึกโดย</th>
                                                <th width="10%" class="text-center">การดำเนินการ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($records as $record): ?>
                                                <tr>
                                                    <td><?php echo date('d/m/Y', strtotime($record['record_date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($record['department_name']); ?></td>
                                                    <td class="text-center">
                                                        <span class="badge badge-primary"><?php echo number_format($record['current_total']); ?></span>
                                                    </td>
                                                    <td class="text-center"><?php echo number_format($record['opd_online']); ?></td>
                                                    <td class="text-center"><?php echo number_format($record['ipd_online']); ?></td>
                                                    <td class="text-center"><?php echo number_format($record['opd_onsite']); ?></td>
                                                    <td class="text-center"><?php echo number_format($record['ipd_onsite']); ?></td>
                                                    <td class="text-center">
                                                        <small><?php echo htmlspecialchars($record['created_by_name']); ?></small>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group" role="group">
                                                            <a href="<?php echo site_url('service_stats/view/' . $record['id']); ?>" 
                                                               class="btn btn-sm btn-outline-primary" title="ดูรายละเอียด">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?php echo site_url('service_stats/edit/' . $record['id']); ?>" 
                                                               class="btn btn-sm btn-outline-warning" title="แก้ไข">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <?php if ($this->session->userdata('role') === 'admin' || $record['created_by'] == $this->session->userdata('user_id')): ?>
                                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                        onclick="deleteRecord(<?php echo $record['id']; ?>)" title="ลบ">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <?php if (!empty($pagination)): ?>
                                    <div class="card-footer">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                แสดง <?php echo $pagination['start']; ?> - <?php echo $pagination['end']; ?> 
                                                จาก <?php echo $pagination['total']; ?> รายการ
                                            </div>
                                            <div>
                                                <?php echo $pagination['links']; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-inbox text-muted" style="font-size: 4rem;"></i>
                                    <h5 class="text-muted mt-3">ไม่พบข้อมูล</h5>
                                    <p class="text-muted">ไม่มีข้อมูลการบันทึกตามเงื่อนไขที่เลือก</p>
                                    <a href="<?php echo site_url('service_stats/daily'); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus mr-2"></i>บันทึกข้อมูลใหม่
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ลิงก์กลับ -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="<?php echo site_url('service_stats'); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i>กลับหน้าแรก
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo site_url('service_stats/reports'); ?>" class="btn btn-outline-success">
                                    <i class="fas fa-chart-bar mr-2"></i>ดูรายงาน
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

<style>
/* Custom CSS สำหรับหน้าประวัติ */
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
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.btn-group .btn {
    border-radius: 4px;
    margin: 0 1px;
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
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}

/* Loading state */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Pagination styling */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border-radius: 0.5rem;
    margin: 0 2px;
    border: none;
    color: #667eea;
}

.page-link:hover {
    background-color: #667eea;
    color: white;
}

.page-item.active .page-link {
    background-color: #667eea;
    border-color: #667eea;
}
</style>

<script>
$(document).ready(function() {
    // Auto-submit form when filter changes
    $('#department_filter, #date_from, #date_to').on('change', function() {
        // Optional: Auto-submit on change
        // $('#filterForm').submit();
    });
    
    // Delete record function
    window.deleteRecord = function(recordId) {
        Swal.fire({
            title: 'ยืนยันการลบ',
            text: 'คุณต้องการลบข้อมูลนี้หรือไม่?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'ลบ',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'กำลังลบข้อมูล...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Delete record
                $.ajax({
                    url: '<?php echo site_url("service_stats/delete"); ?>',
                    type: 'POST',
                    data: { id: recordId },
                    dataType: 'json',
                    success: function(response) {
                        Swal.close();
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'ลบข้อมูลสำเร็จ',
                                text: response.message,
                                confirmButtonText: 'ตกลง'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: response.message || 'ไม่สามารถลบข้อมูลได้',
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
            }
        });
    };
    
    // Export function
    $('.btn-success').on('click', function(e) {
        var $btn = $(this);
        if ($btn.text().includes('ส่งออก')) {
            $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>กำลังส่งออก...');
        }
    });
    
    // Add tooltips
    $('[title]').tooltip();
});
</script>

<?php
    }
));
?>

