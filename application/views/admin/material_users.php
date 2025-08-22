<!-- Header Actions -->
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">จัดการผู้ใช้งาน</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <!-- Action Buttons -->
                <div class="row px-3 mb-3">
                    <div class="col-md-6">
                        <a href="<?php echo base_url('admin/add_user'); ?>" class="btn bg-gradient-success">
                            <span class="material-icons-round me-1">person_add</span>
                            เพิ่มผู้ใช้งานใหม่
                        </a>
                        <a href="<?php echo base_url('admin/export_excel'); ?>" class="btn bg-gradient-info">
                            <span class="material-icons-round me-1">download</span>
                            Export Excel
                        </a>
                        <a href="<?php echo base_url('admin/export_csv'); ?>" class="btn bg-gradient-warning">
                            <span class="material-icons-round me-1">file_download</span>
                            Export CSV
                        </a>
                    </div>
                    <div class="col-md-6">
                        <form method="GET" action="<?php echo base_url('admin/users'); ?>" class="d-flex">
                            <div class="input-group input-group-outline me-2">
                                <label class="form-label">ค้นหาผู้ใช้งาน...</label>
                                <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <button type="submit" class="btn bg-gradient-primary mb-0">
                                <span class="material-icons-round">search</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ผู้ใช้งาน</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">หน่วยงาน</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">ตำแหน่ง</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">สถานะ</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">วันที่ลงทะเบียน</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">การจัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div>
                                                <div class="avatar avatar-sm me-3 bg-gradient-<?php echo ($user['role'] == 'admin') ? 'success' : 'info'; ?>">
                                                    <span class="material-icons-round opacity-10 text-white">
                                                        <?php echo ($user['role'] == 'admin') ? 'admin_panel_settings' : 'person'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($user['fname_th'] . ' ' . $user['lname_th']); ?></h6>
                                                <p class="text-xs text-secondary mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                                                <p class="text-xs text-secondary mb-0">@<?php echo htmlspecialchars($user['username']); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($user['department_name']); ?></p>
                                        <p class="text-xs text-secondary mb-0">รหัส: <?php echo htmlspecialchars($user['depart_id']); ?></p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars(isset($user['position_name']) ? $user['position_name'] : 'ไม่ระบุ'); ?></p>
                                        <p class="text-xs text-secondary mb-0">ระดับ: <?php echo htmlspecialchars(isset($user['position_level']) ? $user['position_level'] : '-'); ?></p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-<?php echo ($user['role'] == 'admin') ? 'success' : 'info'; ?>">
                                            <?php echo ($user['role'] == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            <?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <!-- Icon Action Buttons -->
                                        <div class="btn-group" role="group" aria-label="การจัดการผู้ใช้งาน">
                                            <!-- View Button -->
                                            <a href="<?php echo base_url('admin/view_user/' . $user['id']); ?>" 
                                               class="btn btn-sm btn-outline-info" 
                                               data-bs-toggle="tooltip" 
                                               data-bs-placement="top" 
                                               title="ดูรายละเอียด">
                                                <span class="material-icons-round" style="font-size: 16px;">visibility</span>
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <a href="<?php echo base_url('admin/edit_user/' . $user['id']); ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               data-bs-toggle="tooltip" 
                                               data-bs-placement="top" 
                                               title="แก้ไข">
                                                <span class="material-icons-round" style="font-size: 16px;">edit</span>
                                            </a>
                                            
                                            <!-- Delete Button (only if not current user) -->
                                            <?php if ($user['id'] != $current_user['id']): ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    data-bs-toggle="tooltip" 
                                                    data-bs-placement="top" 
                                                    title="ลบ"
                                                    onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['fname_th'] . ' ' . $user['lname_th']); ?>')">
                                                <span class="material-icons-round" style="font-size: 16px;">delete</span>
                                            </button>
                                            <?php else: ?>
                                            <!-- Disabled delete button for current user -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-secondary" 
                                                    disabled
                                                    data-bs-toggle="tooltip" 
                                                    data-bs-placement="top" 
                                                    title="ไม่สามารถลบตัวเองได้">
                                                <span class="material-icons-round" style="font-size: 16px;">block</span>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="material-icons-round text-secondary mb-2" style="font-size: 3rem;">person_off</span>
                                            <h6 class="text-secondary mb-0">ไม่พบข้อมูลผู้ใช้งาน</h6>
                                            <?php if (!empty($search)): ?>
                                                <p class="text-xs text-secondary mb-0">ไม่พบผลการค้นหา "<?php echo htmlspecialchars($search); ?>"</p>
                                                <a href="<?php echo base_url('admin/users'); ?>" class="btn btn-sm btn-outline-primary mt-2">
                                                    แสดงทั้งหมด
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo base_url('admin/add_user'); ?>" class="btn btn-sm btn-primary mt-2">
                                                    เพิ่มผู้ใช้งานแรก
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (!empty($pagination)): ?>
                <div class="d-flex justify-content-center mt-4">
                    <?php echo $pagination; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">people</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ผู้ใช้งานทั้งหมด</p>
                    <h4 class="mb-0"><?php echo count($users); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+<?php echo count(array_filter($users, function($u) { return $u['role'] == 'user'; })); ?> </span>ผู้ใช้ทั่วไป</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">admin_panel_settings</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ผู้ดูแลระบบ</p>
                    <h4 class="mb-0"><?php echo count(array_filter($users, function($u) { return $u['role'] == 'admin'; })); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder">สิทธิ์ </span>จัดการระบบ</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">business</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">หน่วยงาน</p>
                    <h4 class="mb-0"><?php echo count(array_unique(array_column($users, 'depart_id'))); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-warning text-sm font-weight-bolder">แผนก </span>ต่างๆ</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">today</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ลงทะเบียนวันนี้</p>
                    <h4 class="mb-0"><?php echo count(array_filter($users, function($u) { return date('Y-m-d', strtotime($u['created_at'])) == date('Y-m-d'); })); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder">ผู้ใช้ </span>ใหม่</p>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">ยืนยันการลบ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <span class="material-icons-round text-danger mb-3" style="font-size: 4rem;">warning</span>
                    <h6>คุณแน่ใจหรือไม่ที่จะลบผู้ใช้งาน</h6>
                    <p class="text-secondary" id="deleteUserName"></p>
                    <p class="text-danger text-sm">การดำเนินการนี้ไม่สามารถยกเลิกได้</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">ลบผู้ใช้งาน</a>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for Icon Buttons -->
<style>
.btn-group .btn {
    margin: 0 1px;
    border-radius: 6px !important;
    transition: all 0.3s ease;
}

.btn-group .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-outline-secondary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        margin: 1px 0;
        width: 100%;
    }
}

/* Tooltip styling */
.tooltip {
    font-size: 12px;
}

.tooltip-inner {
    background-color: #344767;
    color: white;
    border-radius: 6px;
    padding: 6px 10px;
}
</style>

<script>
function confirmDelete(userId, userName) {
    document.getElementById('deleteUserName').textContent = userName;
    document.getElementById('confirmDeleteBtn').href = '<?php echo base_url('admin/delete_user/'); ?>' + userId;
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
});
</script>

