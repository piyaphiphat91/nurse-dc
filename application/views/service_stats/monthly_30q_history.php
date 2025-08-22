<!-- Content Wrapper -->
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">
                            <i class="material-icons opacity-10">history</i>
                            ประวัติการบันทึกข้อมูลรายเดือน (30 ข้อ)
                        </h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    
                    <!-- Summary Cards -->
                    <?php if (!empty($summary)): ?>
                    <div class="row px-4 mb-4">
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-icons opacity-10">assignment</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize">รายการทั้งหมด</p>
                                        <h4 class="mb-0"><?php echo number_format($summary['total_records']); ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0">จำนวนการบันทึกทั้งหมด</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-icons opacity-10">check_circle</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize">อนุมัติแล้ว</p>
                                        <h4 class="mb-0"><?php echo number_format($summary['approved_count']); ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0">รายการที่ได้รับการอนุมัติ</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-icons opacity-10">send</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize">ส่งแล้ว</p>
                                        <h4 class="mb-0"><?php echo number_format($summary['submitted_count']); ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0">รอการอนุมัติ</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                                        <i class="material-icons opacity-10">edit</i>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize">ร่าง</p>
                                        <h4 class="mb-0"><?php echo number_format($summary['draft_count']); ?></h4>
                                    </div>
                                </div>
                                <hr class="dark horizontal my-0">
                                <div class="card-footer p-3">
                                    <p class="mb-0">ยังไม่ได้ส่ง</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <a href="<?php echo base_url('service_stats/monthly_30q'); ?>" class="btn bg-gradient-primary">
                                <i class="material-icons">add</i>
                                บันทึกข้อมูลใหม่
                            </a>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="historyTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">หน่วยงาน</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">ช่วงเวลา</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">สถานะ</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">วันที่บันทึก</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">การดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($records)): ?>
                                    <?php foreach ($records as $record): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($record['department_name']); ?></h6>
                                                        <p class="text-xs text-secondary mb-0">ID: <?php echo $record['department_id']; ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">
                                                    <?php 
                                                    $months = array(
                                                        1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
                                                        5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
                                                        9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
                                                    );
                                                    echo $months[$record['month']] . ' ' . ($record['year'] + 543);
                                                    ?>
                                                </p>
                                                <p class="text-xs text-secondary mb-0"><?php echo $record['month'] . '/' . $record['year']; ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <?php
                                                $status_class = '';
                                                $status_text = '';
                                                switch ($record['status']) {
                                                    case 'draft':
                                                        $status_class = 'bg-gradient-warning';
                                                        $status_text = 'ร่าง';
                                                        break;
                                                    case 'submitted':
                                                        $status_class = 'bg-gradient-info';
                                                        $status_text = 'ส่งแล้ว';
                                                        break;
                                                    case 'approved':
                                                        $status_class = 'bg-gradient-success';
                                                        $status_text = 'อนุมัติ';
                                                        break;
                                                    case 'rejected':
                                                        $status_class = 'bg-gradient-danger';
                                                        $status_text = 'ไม่อนุมัติ';
                                                        break;
                                                    default:
                                                        $status_class = 'bg-gradient-secondary';
                                                        $status_text = 'ไม่ระบุ';
                                                }
                                                ?>
                                                <span class="badge badge-sm <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-secondary text-xs font-weight-bold">
                                                    <?php echo date('d/m/Y H:i', strtotime($record['created_at'])); ?>
                                                </span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo base_url('service_stats/monthly_30q_view/' . $record['id']); ?>" 
                                                       class="btn btn-sm bg-gradient-info" title="ดูรายละเอียด">
                                                        <i class="material-icons text-sm">visibility</i>
                                                    </a>
                                                    <?php if ($record['status'] === 'draft'): ?>
                                                        <a href="<?php echo base_url('service_stats/monthly_30q?edit=' . $record['id']); ?>" 
                                                           class="btn btn-sm bg-gradient-warning" title="แก้ไข">
                                                            <i class="material-icons text-sm">edit</i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="material-icons text-muted mb-2" style="font-size: 48px;">assignment</i>
                                                <h6 class="text-muted">ยังไม่มีข้อมูลการบันทึก</h6>
                                                <p class="text-sm text-muted mb-0">เริ่มต้นโดยการ
                                                    <a href="<?php echo base_url('service_stats/monthly_30q'); ?>" class="text-primary">บันทึกข้อมูลใหม่</a>
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize DataTable if there are records
    <?php if (!empty($records)): ?>
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        $('#historyTable').DataTable({
            "pageLength": 25,
            "order": [[ 3, "desc" ]], // Sort by date descending
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Thai.json"
            },
            "columnDefs": [
                { "orderable": false, "targets": 4 } // Disable sorting for action column
            ]
        });
    }
    <?php endif; ?>
});
</script>

<style>
.btn-group .btn {
    margin-right: 0.25rem;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-right: 0;
        margin-bottom: 0.25rem;
    }
    
    .btn-group .btn:last-child {
        margin-bottom: 0;
    }
}
</style>

