<?php $this->load->view("layouts/header_layout"); ?>

<div class="container mt-4">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata("error")): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata("error"); ?>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-6 mx-auto">
            <!-- Reset Password Card -->
            <div class="card profile-card shadow-lg">
                <div class="card-header bg-gradient-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Security Notice -->
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i>
                        <strong>ข้อกำหนดรหัสผ่าน:</strong>
                        <ul class="mb-0 mt-2">
                            <li>ความยาวอย่างน้อย 8 ตัวอักษร</li>
                            <li>ต้องมีตัวอักษรและตัวเลข</li>
                            <li>ควรมีตัวอักษรพิมพ์ใหญ่และพิมพ์เล็ก</li>
                        </ul>
                    </div>

                    <?php echo form_open("profile/reset_password", array("id" => "resetPasswordForm", "class" => "needs-validation", "novalidate" => "")); ?>
                        
                        <!-- Current Password -->
                        <div class="form-group">
                            <label for="current_password" class="form-label">
                                <i class="fas fa-lock"></i> รหัสผ่านปัจจุบัน <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                                        <i class="fas fa-eye" id="currentPasswordIcon"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    กรุณากรอกรหัสผ่านปัจจุบัน
                                </div>
                            </div>
                            <?php echo form_error("current_password", "<div class=\"text-danger\">", "</div>"); ?>
                        </div>

                        <!-- New Password -->
                        <div class="form-group">
                            <label for="new_password" class="form-label">
                                <i class="fas fa-key"></i> รหัสผ่านใหม่ <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password" 
                                       pattern="^(?=.*[A-Za-z])(?=.*\\d).{8,}$" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                        <i class="fas fa-eye" id="newPasswordIcon"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    รหัสผ่านใหม่ต้องมีความยาวอย่างน้อย 8 ตัวอักษร และมีทั้งตัวอักษรและตัวเลข
                                </div>
                            </div>
                            <?php echo form_error("new_password", "<div class=\"text-danger\">", "</div>"); ?>
                            
                            <!-- Password Strength Indicator -->
                            <div class="password-strength mt-2" id="passwordStrength" style="display: none;">
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar" id="strengthBar" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="form-text" id="strengthText"></small>
                            </div>
                        </div>

                        <!-- Confirm New Password -->
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">
                                <i class="fas fa-check-circle"></i> ยืนยันรหัสผ่านใหม่ <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">
                                    กรุณายืนยันรหัสผ่านใหม่
                                </div>
                            </div>
                            <?php echo form_error("confirm_password", "<div class=\"text-danger\">", "</div>"); ?>
                            <div id="passwordMatchError" class="text-danger" style="display: none;">
                                รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-group mt-4">
                            <div class="action-buttons text-center">
                                <button type="submit" class="btn btn-warning btn-lg mr-3" id="changePasswordButton">
                                    <i class="fas fa-key"></i> เปลี่ยนรหัสผ่าน
                                </button>
                                <a href="<?php echo site_url("profile/view"); ?>" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> ยกเลิก
                                </a>
                            </div>
                        </div>

                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ES5 JavaScript for IE11 compatibility
    $(document).ready(function() {
        // Password visibility toggle
        $("#toggleCurrentPassword").click(function() {
            var passwordField = $("#current_password");
            var icon = $("#currentPasswordIcon");
            if (passwordField.attr("type") === "password") {
                passwordField.attr("type", "text");
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                passwordField.attr("type", "password");
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });

        $("#toggleNewPassword").click(function() {
            var passwordField = $("#new_password");
            var icon = $("#newPasswordIcon");
            if (passwordField.attr("type") === "password") {
                passwordField.attr("type", "text");
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                passwordField.attr("type", "password");
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });

        $("#toggleConfirmPassword").click(function() {
            var passwordField = $("#confirm_password");
            var icon = $("#confirmPasswordIcon");
            if (passwordField.attr("type") === "password") {
                passwordField.attr("type", "text");
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                passwordField.attr("type", "password");
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });

        // Password strength checker
        $("#new_password").on("input", function() {
            var password = $(this).val();
            var strength = checkPasswordStrength(password);
            updatePasswordStrength(strength);
        });

        // Password match validation
        $("#confirm_password").on("input", function() {
            var newPassword = $("#new_password").val();
            var confirmPassword = $(this).val();
            
            if (confirmPassword.length > 0) {
                if (newPassword !== confirmPassword) {
                    $("#passwordMatchError").show();
                    $(this).addClass("is-invalid");
                } else {
                    $("#passwordMatchError").hide();
                    $(this).removeClass("is-invalid");
                }
            }
        });

        // Form validation
        $("#resetPasswordForm").submit(function(e) {
            var newPassword = $("#new_password").val();
            var confirmPassword = $("#confirm_password").val();
            
            // Check password match
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                $("#passwordMatchError").show();
                $("#confirm_password").addClass("is-invalid");
                return false;
            }

            var form = this;
            if (form.checkValidity() === false) {
                e.preventDefault();
                e.stopPropagation();
            }
            $(form).addClass("was-validated");
        });

        // Change password button loading state
        $("#resetPasswordForm").submit(function() {
            $("#changePasswordButton").prop("disabled", true).html("<i class=\"fas fa-spinner fa-spin\"></i> กำลังเปลี่ยนรหัสผ่าน...");
        });

        // Password strength checker function
        function checkPasswordStrength(password) {
            var strength = 0;
            var feedback = "";

            if (password.length >= 8) strength += 1;
            if (password.match(/[a-z]/)) strength += 1;
            if (password.match(/[A-Z]/)) strength += 1;
            if (password.match(/[0-9]/)) strength += 1;
            if (password.match(/[^a-zA-Z0-9]/)) strength += 1;

            switch (strength) {
                case 0:
                case 1:
                    feedback = "อ่อนแอมาก";
                    break;
                case 2:
                    feedback = "อ่อนแอ";
                    break;
                case 3:
                    feedback = "ปานกลาง";
                    break;
                case 4:
                    feedback = "แข็งแกร่ง";
                    break;
                case 5:
                    feedback = "แข็งแกร่งมาก";
                    break;
            }

            return {
                score: strength,
                feedback: feedback
            };
        }

        // Update password strength indicator
        function updatePasswordStrength(strength) {
            var strengthBar = $("#strengthBar");
            var strengthText = $("#strengthText");
            var strengthContainer = $("#passwordStrength");

            if ($("#new_password").val().length > 0) {
                strengthContainer.show();
                
                var percentage = (strength.score / 5) * 100;
                strengthBar.css("width", percentage + "%");
                strengthText.text("ความแข็งแกร่ง: " + strength.feedback);

                // Color coding
                strengthBar.removeClass("bg-danger bg-warning bg-info bg-success");
                if (strength.score <= 1) {
                    strengthBar.addClass("bg-danger");
                } else if (strength.score <= 2) {
                    strengthBar.addClass("bg-warning");
                } else if (strength.score <= 3) {
                    strengthBar.addClass("bg-info");
                } else {
                    strengthBar.addClass("bg-success");
                }
            } else {
                strengthContainer.hide();
            }
        }
    });
</script>

<?php $this->load->view("layouts/footer_layout"); ?>

