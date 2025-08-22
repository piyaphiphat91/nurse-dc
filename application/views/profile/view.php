<?php $this->load->view("layouts/header_layout"); ?>

<div class="container mt-4">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata("success")): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata("success"); ?>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata("error")): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata("error"); ?>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Profile Card -->
            <div class="card profile-card shadow-lg">
                <div class="card-header bg-gradient-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-circle"></i> ข้อมูลส่วนตัว
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Profile Picture Section -->
                        <div class="col-md-4 text-center mb-4">
                            <div class="profile-picture-container">
                                <?php if (isset($user["profile_picture"]) && !empty($user["profile_picture"])): ?>
                                    <img src="<?php echo base_url("uploads/profile_pictures/" . $user["profile_picture"]); ?>" 
                                         alt="รูปโปรไฟล์" class="profile-picture">
                                <?php else: ?>
                                    <div class="profile-picture-placeholder">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- User Information Section -->
                        <div class="col-md-8">
                            <div class="user-info">
                                <div class="info-item">
                                    <label><i class="fas fa-user"></i> ชื่อ-นามสกุล:</label>
                                    <span><?php echo isset($user["fname_th"]) ? htmlspecialchars($user["fname_th"]) : ""; ?> <?php echo isset($user["lname_th"]) ? htmlspecialchars($user["lname_th"]) : ""; ?></span>
                                </div>

                                <div class="info-item">
                                    <label><i class="fas fa-envelope"></i> อีเมล:</label>
                                    <span><?php echo isset($user["email"]) ? htmlspecialchars($user["email"]) : "ไม่ระบุ"; ?></span>
                                </div>

                                <div class="info-item">
                                    <label><i class="fas fa-building"></i> หน่วยงาน:</label>
                                    <span><?php echo isset($user["department"]) ? htmlspecialchars($user["department"]) : "ไม่ระบุ"; ?></span>
                                </div>

                                <div class="info-item">
                                    <label><i class="fas fa-briefcase"></i> ตำแหน่ง:</label>
                                    <span><?php echo isset($user["position"]) ? htmlspecialchars($user["position"]) : "ไม่ระบุ"; ?></span>
                                </div>

                                <div class="info-item">
                                    <label><i class="fas fa-calendar-plus"></i> วันที่สร้างบัญชี:</label>
                                    <span><?php echo isset($user["created_at"]) ? date("d/m/Y H:i", strtotime($user["created_at"])) : "ไม่ระบุ"; ?></span>
                                </div>

                                <div class="info-item">
                                    <label><i class="fas fa-calendar-check"></i> อัปเดตล่าสุด:</label>
                                    <span><?php echo isset($user["updated_at"]) ? date("d/m/Y H:i", strtotime($user["updated_at"])) : "ไม่ระบุ"; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="action-buttons text-center">
                                <a href="<?php echo site_url("profile/edit"); ?>" class="btn btn-primary btn-lg mr-3">
                                    <i class="fas fa-edit"></i> แก้ไขข้อมูลส่วนตัว
                                </a>
                                <a href="<?php echo site_url("profile/reset_password"); ?>" class="btn btn-warning btn-lg">
                                    <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layouts/footer_layout"); ?>

