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

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-user-edit"></i> แก้ไขข้อมูลส่วนตัว</h5>
            <a href="<?php echo base_url("profile/view"); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> กลับ
            </a>
        </div>
        <div class="card-body">
            <?php echo form_open_multipart("profile/edit", array("id" => "editProfileForm")); ?>
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="profile-picture-container mb-3">
                            <img src="<?php echo isset($user["profile_picture"]) && $user["profile_picture"] ? base_url("uploads/profile_pictures/" . $user["profile_picture"]) : "https://via.placeholder.com/150?text=No+Image"; ?>" 
                                 alt="รูปโปรไฟล์" class="img-fluid rounded-circle profile-picture" id="profilePicturePreview">
                            <input type="file" id="profilePictureInput" name="profile_picture" accept="image/*" class="d-none">
                            <label for="profilePictureInput" class="btn btn-sm btn-light-primary change-picture-btn">
                                <i class="fas fa-camera"></i> เปลี่ยนรูป
                            </label>
                        </div>
                        <small class="text-muted">ขนาดไฟล์ไม่เกิน 2MB, รูปแบบ JPG, PNG</small>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="fname_th" class="form-label">
                                <i class="fas fa-user"></i> ชื่อ (ภาษาไทย) <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="fname_th" name="fname_th" 
                                   value="<?php echo isset($user["fname_th"]) ? htmlspecialchars($user["fname_th"]) : ""; ?>" 
                                   placeholder="ชื่อจริง" required>
                            <?php echo form_error("fname_th", "<div class=\"text-danger\">", "</div>"); ?>
                        </div>
                        <div class="form-group">
                            <label for="lname_th" class="form-label">
                                <i class="fas fa-user"></i> นามสกุล (ภาษาไทย) <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="lname_th" name="lname_th" 
                                   value="<?php echo isset($user["lname_th"]) ? htmlspecialchars($user["lname_th"]) : ""; ?>" 
                                   placeholder="นามสกุล" required>
                            <?php echo form_error("lname_th", "<div class=\"text-danger\">", "</div>"); ?>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> อีเมล <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($user["email"]) ? htmlspecialchars($user["email"]) : ""; ?>" 
                                   placeholder="อีเมล" required>
                            <?php echo form_error("email", "<div class=\"text-danger\">", "</div>"); ?>
                        </div>

                        <!-- Read-only Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-building"></i> หน่วยงาน
                                    </label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo isset($user["department"]) ? htmlspecialchars($user["department"]) : "ไม่ระบุ"; ?>" 
                                           readonly>
                                    <small class="form-text text-muted">ข้อมูลนี้ไม่สามารถแก้ไขได้</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-briefcase"></i> ตำแหน่ง
                                    </label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo isset($user["position"]) ? htmlspecialchars($user["position"]) : "ไม่ระบุ"; ?>" 
                                           readonly>
                                    <small class="form-text text-muted">ข้อมูลนี้ไม่สามารถแก้ไขได้</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group text-right mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> บันทึกการเปลี่ยนแปลง
                            </button>
                            <a href="<?php echo base_url("profile/reset_password"); ?>" class="btn btn-info ml-2">
                                <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
                            </a>
                        </div>
                    </div>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    // JavaScript ES5 for profile picture preview
    document.addEventListener("DOMContentLoaded", function() {
        var profilePictureInput = document.getElementById("profilePictureInput");
        var profilePicturePreview = document.getElementById("profilePicturePreview");

        if (profilePictureInput && profilePicturePreview) {
            profilePictureInput.onchange = function(event) {
                var reader = new FileReader();
                reader.onload = function() {
                    profilePicturePreview.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            };
        }

        // Handle form submission with SweetAlert2 for confirmation
        var editProfileForm = document.getElementById("editProfileForm");
        if (editProfileForm) {
            editProfileForm.onsubmit = function(e) {
                e.preventDefault(); // Prevent default form submission

                Swal.fire({
                    title: "ยืนยันการบันทึก?",
                    text: "คุณต้องการบันทึกการเปลี่ยนแปลงข้อมูลส่วนตัวหรือไม่?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "บันทึก",
                    cancelButtonText: "ยกเลิก"
                }).then(function(result) {
                    if (result.isConfirmed) {
                        // If confirmed, submit the form programmatically
                        editProfileForm.submit();
                    }
                });
            };
        }
    });
</script>

<?php $this->load->view("layouts/footer_layout"); ?>

