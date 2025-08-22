<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">รายละเอียดหน่วยงาน</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Department Details -->
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <div class="d-flex align-items-center">
                                        <span class="material-icons-round text-info">business</span>
                                        <h6 class="mb-0 ms-2"><?php echo htmlspecialchars($department['name']); ?></h6>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-item mb-3">
                                                <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">รหัสหน่วยงาน</small>
                                                <h6 class="mb-0"><?php echo $department['id']; ?></h6>
                                            </div>
                                            <div class="info-item mb-3">
                                                <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ชื่อหน่วยงาน</small>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($department['name']); ?></h6>
                                            </div>
                                            <div class="info-item mb-3">
                                                <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">จำนวนผู้ใช้งาน</small>
                                                <h6 class="mb-0">
                                                    <span class="badge badge-lg bg-gradient-success"><?php echo number_format($department['user_count']); ?> คน</span>
                                                </h6>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-item mb-3">
                                                <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">วันที่สร้าง</small>
                                                <p class="text-sm mb-0"><?php echo date('d/m/Y H:i', strtotime($department['created_at'])); ?></p>
                                            </div>
                                            <div class="info-item mb-3">
                                                <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">อัปเดตล่าสุด</small>
                                                <p class="text-sm mb-0"><?php echo date('d/m/Y H:i', strtotime($department['updated_at'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="info-item mb-3">
                                        <small class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">รายละเอียด</small>
                                        <p class="text-sm mb-0">
                                            <?php echo $department['description'] ? nl2br(htmlspecialchars($department['description'])) : '<em class="text-secondary">ไม่มีรายละเอียด</em>'; ?>
                                        </p>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="row mt-4">
                                        <div class="col-md-4">
                                            <a href="<?php echo base_url('admin/departments/edit/' . $department['id']); ?>" class="btn btn-warning w-100">
                                                <span class="material-icons-round">edit</span>
                                                แก้ไขหน่วยงาน
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="<?php echo base_url('admin/departments'); ?>" class="btn btn-secondary w-100">
                                                <span class="material-icons-round">arrow_back</span>
                                                กลับไปรายการ
                                            </a>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-danger w-100" onclick="confirmDelete(<?php echo $department['id']; ?>, '<?php echo htmlspecialchars($department['name']); ?>', <?php echo $department['user_count']; ?>)">
                                                <span class="material-icons-round">delete</span>
                                                ลบหน่วยงาน
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics and Users -->
                        <div class="col-md-4">
                            <!-- Statistics Card -->
                            <div class="card">
                                <div class="card-header pb-0">
                                    <div class="d-flex align-items-center">
                                        <span class="material-icons-round text-success">analytics</span>
                                        <h6 class="mb-0 ms-2">สถิติ</h6>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="info-horizontal">
                                                <div class="icon icon-shape icon-sm shadow border-radius-md bg-gradient-success">
                                                    <span class="material-icons-round opacity-10">people</span>
                                                </div>
                                                <div class="description ps-3">
                                                    <p class="text-sm mb-0">ผู้ใช้งานทั้งหมด</p>
                                                    <h5 class="mb-0"><?php echo number_format($department['user_count']); ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Users List Card -->
                            <div class="card mt-3">
                                <div class="card-header pb-0">
                                    <div class="d-flex align-items-center">
                                        <span class="material-icons-round text-primary">group</span>
                                        <h6 class="mb-0 ms-2">ผู้ใช้งานในหน่วยงาน</h6>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($department['users'])): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach (array_slice($department['users'], 0, 5) as $user): ?>
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-3">
                                                    <div class="avatar-initial bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center">
                                                        <span class="material-icons-round text-white text-sm">person</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($user['fname_th'] . ' ' . $user['lname_th']); ?></h6>
                                                    <p class="text-xs text-secondary mb-0">
                                                        <span class="badge badge-sm bg-gradient-<?php echo ($user['role'] == 'admin') ? 'warning' : 'info'; ?>">
                                                            <?php echo ($user['role'] == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?>
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        
                                        <?php if (count($department['users']) > 5): ?>
                                        <div class="list-group-item border-0 px-0 text-center">
                                            <p class="text-sm text-secondary mb-0">
                                                และอีก <?php echo number_format(count($department['users']) - 5); ?> คน
                                            </p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-3">
                                        <span class="material-icons-round text-secondary mb-2" style="font-size: 48px;">person_off</span>
                                        <p class="text-sm text-secondary mb-0">ยังไม่มีผู้ใช้งานในหน่วยงานนี้</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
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
</script>

