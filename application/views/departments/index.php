<div class="container-fluid py-4">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <span class="material-icons-round opacity-10">check_circle</span>
        <strong>สำเร็จ!</strong> <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <span class="material-icons-round opacity-10">error</span>
        <strong>ข้อผิดพลาด!</strong> <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">จัดการหน่วยงาน</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Action Bar -->
                    <div class="row px-3 mb-3">
                        <div class="col-md-6">
                            <a href="<?php echo base_url('admin/departments/create'); ?>" class="btn btn-primary">
                                <span class="material-icons-round">add</span>
                                เพิ่มหน่วยงานใหม่
                            </a>
                            <a href="<?php echo base_url('admin/departments/export'); ?>" class="btn btn-success">
                                <span class="material-icons-round">download</span>
                                Export CSV
                            </a>
                        </div>
                        <div class="col-md-6">
                            <!-- Search Form -->
                            <form method="GET" action="<?php echo base_url('admin/departments'); ?>" class="d-flex">
                                <div class="input-group input-group-outline">
                                    <label class="form-label">ค้นหาหน่วยงาน...</label>
                                    <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <button type="submit" class="btn btn-outline-primary ms-2">
                                    <span class="material-icons-round">search</span>
                                </button>
                                <?php if ($search): ?>
                                <a href="<?php echo base_url('admin/departments'); ?>" class="btn btn-outline-secondary ms-2">
                                    <span class="material-icons-round">clear</span>
                                </a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row px-3 mb-3">
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-header p-3 pt-2">
                                    <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                                        <span class="material-icons-round opacity-10">business</span>
                                    </div>
                                    <div class="text-end pt-1">
                                        <p class="text-sm mb-0 text-capitalize">หน่วยงานทั้งหมด</p>
                                        <h4 class="mb-0"><?php echo number_format($total_rows); ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departments Table -->
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">หน่วยงาน</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">รายละเอียด</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">จำนวนผู้ใช้</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">วันที่สร้าง</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">การจัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $dept): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($dept['name']); ?></h6>
                                                <p class="text-xs text-secondary mb-0">รหัส: <?php echo $dept['id']; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs text-secondary mb-0">
                                            <?php echo $dept['description'] ? htmlspecialchars(substr($dept['description'], 0, 100)) . (strlen($dept['description']) > 100 ? '...' : '') : '-'; ?>
                                        </p>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-sm bg-gradient-success"><?php echo number_format($dept['user_count']); ?> คน</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            <?php echo date('d/m/Y H:i', strtotime($dept['created_at'])); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="<?php echo base_url('admin/departments/view/' . $dept['id']); ?>" 
                                           class="btn btn-link text-info text-gradient px-3 mb-0" 
                                           data-bs-toggle="tooltip" data-bs-placement="top" title="ดูรายละเอียด">
                                            <span class="material-icons-round">visibility</span>
                                        </a>
                                        <a href="<?php echo base_url('admin/departments/edit/' . $dept['id']); ?>" 
                                           class="btn btn-link text-warning text-gradient px-3 mb-0" 
                                           data-bs-toggle="tooltip" data-bs-placement="top" title="แก้ไข">
                                            <span class="material-icons-round">edit</span>
                                        </a>
                                        <a href="javascript:void(0)" 
                                           class="btn btn-link text-danger text-gradient px-3 mb-0" 
                                           data-bs-toggle="tooltip" data-bs-placement="top" title="ลบ"
                                           onclick="confirmDelete(<?php echo $dept['id']; ?>, '<?php echo htmlspecialchars($dept['name']); ?>', <?php echo $dept['user_count']; ?>)">
                                            <span class="material-icons-round">delete</span>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="material-icons-round text-secondary mb-2" style="font-size: 48px;">business_center</span>
                                            <h6 class="text-secondary mb-0">ไม่พบข้อมูลหน่วยงาน</h6>
                                            <p class="text-xs text-secondary mb-0">
                                                <?php if ($search): ?>
                                                    ไม่พบหน่วยงานที่ตรงกับคำค้นหา "<?php echo htmlspecialchars($search); ?>"
                                                <?php else: ?>
                                                    ยังไม่มีหน่วยงานในระบบ
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="d-flex justify-content-between align-items-center px-3 mt-3">
                        <div>
                            <p class="text-sm text-secondary mb-0">
                                แสดง <?php echo (($current_page - 1) * $per_page) + 1; ?> - <?php echo min($current_page * $per_page, $total_rows); ?> 
                                จาก <?php echo number_format($total_rows); ?> รายการ
                            </p>
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">
                                <?php if ($current_page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo base_url('admin/departments?page=' . ($current_page - 1) . ($search ? '&search=' . urlencode($search) : '')); ?>">
                                        <span class="material-icons-round">chevron_left</span>
                                    </a>
                                </li>
                                <?php endif; ?>

                                <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                                <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo base_url('admin/departments?page=' . $i . ($search ? '&search=' . urlencode($search) : '')); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                                <?php endfor; ?>

                                <?php if ($current_page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo base_url('admin/departments?page=' . ($current_page + 1) . ($search ? '&search=' . urlencode($search) : '')); ?>">
                                        <span class="material-icons-round">chevron_right</span>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">ยืนยันการลบหน่วยงาน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <span class="material-icons-round text-danger mb-3" style="font-size: 48px;">warning</span>
                    <h6 class="mb-3">คุณต้องการลบหน่วยงาน "<span id="deleteDeptName"></span>" หรือไม่?</h6>
                    <p class="text-sm text-secondary mb-0" id="deleteWarning"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">ลบหน่วยงาน</a>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name, userCount) {
    document.getElementById('deleteDeptName').textContent = name;
    
    if (userCount > 0) {
        document.getElementById('deleteWarning').innerHTML = 
            '<span class="text-danger">ไม่สามารถลบได้เนื่องจากมีผู้ใช้งาน ' + userCount + ' คนในหน่วยงานนี้</span>';
        document.getElementById('confirmDeleteBtn').style.display = 'none';
    } else {
        document.getElementById('deleteWarning').innerHTML = 
            'การดำเนินการนี้ไม่สามารถย้อนกลับได้';
        document.getElementById('confirmDeleteBtn').style.display = 'inline-block';
        document.getElementById('confirmDeleteBtn').href = '<?php echo base_url("admin/departments/delete/"); ?>' + id;
    }
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

