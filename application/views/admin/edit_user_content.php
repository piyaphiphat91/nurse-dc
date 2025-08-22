<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-warning shadow-warning border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">
                        <span class="material-icons-round me-2">edit</span>
                        แก้ไขข้อมูลผู้ใช้งาน: <?php echo $user['username']; ?>
                    </h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                
                <!-- Form Validation Errors -->
                <?php if (validation_errors()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <span class="material-icons-round me-2">error</span>
                    <?php echo validation_errors(); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <!-- Edit User Form -->
                <form action="<?php echo base_url('admin/edit_user/' . $user['id']); ?>" method="POST">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">ชื่อผู้ใช้ *</label>
                                <input type="text" class="form-control" name="username" 
                                       value="<?php echo set_value('username', $user['username']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">อีเมล *</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo set_value('email', $user['email']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">รหัสผ่านใหม่</label>
                                <input type="password" class="form-control" name="password">
                            </div>
                            <small class="text-muted">เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน</small>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                                <input type="password" class="form-control" name="confirm_password">
                            </div>
                        </div>
                    </div>

                    <hr class="horizontal dark">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">ชื่อ (ไทย) *</label>
                                <input type="text" class="form-control" name="fname_th" 
                                       value="<?php echo set_value('fname_th', $user['fname_th']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">นามสกุล (ไทย) *</label>
                                <input type="text" class="form-control" name="lname_th" 
                                       value="<?php echo set_value('lname_th', $user['lname_th']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">ชื่อ (อังกฤษ)</label>
                                <input type="text" class="form-control" name="fname_en" 
                                       value="<?php echo set_value('fname_en', $user['fname_en']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-outline mb-3">
                                <label class="form-label">นามสกุล (อังกฤษ)</label>
                                <input type="text" class="form-control" name="lname_en" 
                                       value="<?php echo set_value('lname_en', $user['lname_en']); ?>">
                            </div>
                        </div>
                    </div>

                    <hr class="horizontal dark">

                    <div class="row">
                        <div class="col-md-3">
                            <div class="input-group input-group-static mb-3">
                                <label for="depart_id" class="ms-0">หน่วยงาน *</label>
                                <select class="form-control" name="depart_id" required>
                                    <option value="">-- เลือกหน่วยงาน --</option>
                                    <?php foreach ($departments as $department): ?>
                                    <option value="<?php echo $department['id']; ?>" 
                                        <?php echo set_select('depart_id', $department['id'], ($department['id'] == $user['depart_id'])); ?>>
                                        <?php echo $department['name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-static mb-3">
                                <label for="position_id" class="ms-0">ตำแหน่งปัจจุบัน *</label>
                                <select class="form-control" name="position_id" required>
                                    <option value="">-- เลือกตำแหน่ง --</option>
                                    <?php foreach ($positions as $position): ?>
                                    <option value="<?php echo $position['id']; ?>" 
                                        <?php echo set_select('position_id', $position['id'], ($position['id'] == $user['position_id'])); ?>>
                                        <?php echo $position['name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-static mb-3">
                                <label for="role" class="ms-0">ระดับผู้ใช้งาน *</label>
                                <select class="form-control" name="role" required>
                                    <option value="user" <?php echo set_select('role', 'user', ($user['role'] == 'user')); ?>>ผู้ใช้งานทั่วไป</option>
                                    <option value="admin" <?php echo set_select('role', 'admin', ($user['role'] == 'admin')); ?>>ผู้ดูแลระบบ</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-static mb-3">
                                <label for="status" class="ms-0">สถานะ *</label>
                                <select class="form-control" name="status" required>
                                    <option value="active" <?php echo set_select('status', 'active', ($user['status'] == 'active')); ?>>ใช้งาน</option>
                                    <option value="inactive" <?php echo set_select('status', 'inactive', ($user['status'] == 'inactive')); ?>>ระงับ</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <span class="material-icons-round me-2">info</span>
                        <strong>ข้อมูลเพิ่มเติม:</strong><br>
                        สร้างเมื่อ: <?php echo date('d/m/Y H:i:s', strtotime($user['created_at'])); ?><br>
                        แก้ไขล่าสุด: <?php echo date('d/m/Y H:i:s', strtotime($user['updated_at'])); ?>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="<?php echo base_url('admin/users'); ?>" class="btn btn-light me-2">
                            <span class="material-icons-round me-1">close</span>
                            ยกเลิก
                        </a>
                        <button type="submit" class="btn bg-gradient-warning">
                            <span class="material-icons-round me-1">save</span>
                            บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

