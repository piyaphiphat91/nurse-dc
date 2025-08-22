<div class="row">
    <div class="col-md-8">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        <span class="material-icons-round me-2">person</span>
                        ข้อมูลผู้ใช้งาน
                    </h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ID:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-gradient-secondary"><?php echo $user['id']; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ชื่อผู้ใช้:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="text-dark font-weight-bold"><?php echo $user['username']; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">อีเมล:</strong>
                    </div>
                    <div class="col-md-9">
                        <a href="mailto:<?php echo $user['email']; ?>" class="text-primary">
                            <?php echo $user['email']; ?>
                        </a>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ชื่อ-นามสกุล (ไทย):</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="text-dark font-weight-bold">
                            <?php echo $user['fname_th'] . ' ' . $user['lname_th']; ?>
                        </span>
                    </div>
                </div>

                <?php if (!empty($user['fname_en']) || !empty($user['lname_en'])): ?>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ชื่อ-นามสกุล (อังกฤษ):</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="text-dark">
                            <?php echo $user['fname_en'] . ' ' . $user['lname_en']; ?>
                        </span>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">หน่วยงาน:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-gradient-info"><?php echo $user['department_name']; ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ตำแหน่งปัจจุบัน:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge bg-gradient-secondary">
                            <?php echo isset($user['position_name']) ? $user['position_name'] : 'ไม่ระบุ'; ?>
                            <?php if (!empty($user['position_level'])): ?>
                                <small>(ระดับ <?php echo $user['position_level']; ?>)</small>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">ระดับผู้ใช้งาน:</strong>
                    </div>
                    <div class="col-md-9">
                        <?php if ($user['role'] == 'admin'): ?>
                        <span class="badge bg-gradient-danger">
                            <span class="material-icons-round me-1" style="font-size: 14px;">admin_panel_settings</span>
                            ผู้ดูแลระบบ
                        </span>
                        <?php else: ?>
                        <span class="badge bg-gradient-primary">
                            <span class="material-icons-round me-1" style="font-size: 14px;">person</span>
                            ผู้ใช้งานทั่วไป
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">สถานะ:</strong>
                    </div>
                    <div class="col-md-9">
                        <?php if ($user['status'] == 'active'): ?>
                        <span class="badge bg-gradient-success">
                            <span class="material-icons-round me-1" style="font-size: 14px;">check_circle</span>
                            ใช้งาน
                        </span>
                        <?php else: ?>
                        <span class="badge bg-gradient-secondary">
                            <span class="material-icons-round me-1" style="font-size: 14px;">block</span>
                            ระงับ
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">วันที่สร้าง:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="text-dark">
                            <?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?>
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong class="text-dark">แก้ไขล่าสุด:</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="text-dark">
                            <?php echo date('d/m/Y H:i:s', strtotime($user['updated_at'])); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- User Avatar Card -->
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        <span class="material-icons-round me-2">account_circle</span>
                        รูปโปรไฟล์
                    </h6>
                </div>
            </div>
            <div class="card-body text-center px-4 pb-2">
                <span class="material-icons-round text-muted" style="font-size: 80px;">account_circle</span>
                <h5 class="mt-3 mb-1"><?php echo $user['fname_th'] . ' ' . $user['lname_th']; ?></h5>
                <p class="text-muted mb-1">@<?php echo $user['username']; ?></p>
                <p class="text-muted mb-3"><?php echo $user['department_name']; ?></p>
            </div>
        </div>

        <!-- Action Card -->
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-warning shadow-warning border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        <span class="material-icons-round me-2">settings</span>
                        การจัดการ
                    </h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                <div class="d-grid gap-2">
                    <a href="<?php echo base_url('admin/edit_user/' . $user['id']); ?>" class="btn bg-gradient-warning">
                        <span class="material-icons-round me-1">edit</span>
                        แก้ไขข้อมูล
                    </a>
                    
                    <?php if ($user['id'] != $current_user['id']): ?>
                    <a href="<?php echo base_url('admin/delete_user/' . $user['id']); ?>" 
                       class="btn bg-gradient-danger"
                       onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบผู้ใช้งานนี้?')">
                        <span class="material-icons-round me-1">delete</span>
                        ลบผู้ใช้งาน
                    </a>
                    <?php endif; ?>
                    
                    <a href="<?php echo base_url('admin/users'); ?>" class="btn btn-light">
                        <span class="material-icons-round me-1">arrow_back</span>
                        กลับไปรายการ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

