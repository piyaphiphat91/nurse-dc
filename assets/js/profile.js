/**
 * Profile System JavaScript - Hospital Management System
 * Compatible with ES5 and Internet Explorer 11
 * Uses jQuery for DOM manipulation and AJAX
 */

// Ensure DOM is ready before executing scripts
$(document).ready(function() {
    'use strict';

    // Initialize profile system
    ProfileSystem.init();
});

/**
 * Main Profile System Object
 */
var ProfileSystem = {
    
    // Configuration
    config: {
        maxFileSize: 2 * 1024 * 1024, // 2MB
        allowedImageTypes: ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'],
        passwordMinLength: 8,
        ajaxTimeout: 30000 // 30 seconds
    },

    // Initialize the system
    init: function() {
        this.bindEvents();
        this.initializeComponents();
        this.setupCSRFProtection();
    },

    // Bind all event handlers
    bindEvents: function() {
        // Profile picture upload
        $(document).on('click', '#uploadButton', this.handleUploadButtonClick);
        $(document).on('change', '#profilePictureInput', this.handleProfilePictureChange);
        
        // Password visibility toggles
        $(document).on('click', '#toggleCurrentPassword', function() {
            ProfileSystem.togglePasswordVisibility('current_password', 'currentPasswordIcon');
        });
        $(document).on('click', '#toggleNewPassword', function() {
            ProfileSystem.togglePasswordVisibility('new_password', 'newPasswordIcon');
        });
        $(document).on('click', '#toggleConfirmPassword', function() {
            ProfileSystem.togglePasswordVisibility('confirm_password', 'confirmPasswordIcon');
        });

        // Password strength checker
        $(document).on('input', '#new_password', this.handlePasswordStrengthCheck);
        
        // Password match validation
        $(document).on('input', '#confirm_password', this.handlePasswordMatchValidation);
        
        // Form submissions
        $(document).on('submit', '#editProfileForm', this.handleEditProfileSubmit);
        $(document).on('submit', '#resetPasswordForm', this.handleResetPasswordSubmit);
        
        // Auto-dismiss alerts
        this.setupAlertAutoDismiss();
    },

    // Initialize components
    initializeComponents: function() {
        // Add fade-in animation to cards
        $('.profile-card').addClass('fade-in');
        
        // Add slide-in animation to info items
        $('.info-item').each(function(index) {
            var $this = $(this);
            setTimeout(function() {
                $this.addClass('slide-in-left');
            }, index * 100);
        });

        // Initialize tooltips if Bootstrap tooltip is available
        if (typeof $().tooltip === 'function') {
            $('[data-toggle="tooltip"]').tooltip();
        }
    },

    // Setup CSRF protection for AJAX requests
    setupCSRFProtection: function() {
        // Get CSRF token from meta tag or form
        var csrfToken = $('meta[name="csrf-token"]').attr('content') || 
                       $('input[name="csrf_token"]').val();
        
        if (csrfToken) {
            // Setup AJAX to include CSRF token
            $.ajaxSetup({
                beforeSend: function(xhr, settings) {
                    if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type) && !this.crossDomain) {
                        xhr.setRequestHeader('X-CSRF-Token', csrfToken);
                    }
                }
            });
        }
    },

    // Handle upload button click
    handleUploadButtonClick: function(e) {
        e.preventDefault();
        $('#profilePictureInput').click();
    },

    // Handle profile picture file selection
    handleProfilePictureChange: function(e) {
        var file = e.target.files[0];
        if (!file) return;

        // Validate file type
        if (ProfileSystem.config.allowedImageTypes.indexOf(file.type) === -1) {
            ProfileSystem.showAlert('error', 'ไฟล์ไม่ถูกต้อง', 'กรุณาเลือกไฟล์รูปภาพ (JPG, PNG, GIF) เท่านั้น');
            e.target.value = '';
            return;
        }

        // Validate file size
        if (file.size > ProfileSystem.config.maxFileSize) {
            ProfileSystem.showAlert('error', 'ไฟล์ใหญ่เกินไป', 'กรุณาเลือกไฟล์ที่มีขนาดไม่เกิน 2MB');
            e.target.value = '';
            return;
        }

        // Preview image
        ProfileSystem.previewImage(file);
    },

    // Preview selected image
    previewImage: function(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var imageHtml = '<img src="' + e.target.result + '" alt="รูปโปรไฟล์ใหม่" class="profile-picture-preview">';
            $('#profilePicturePreview').html(imageHtml);
        };
        reader.onerror = function() {
            ProfileSystem.showAlert('error', 'เกิดข้อผิดพลาด', 'ไม่สามารถแสดงตัวอย่างรูปภาพได้');
        };
        reader.readAsDataURL(file);
    },

    // Toggle password visibility
    togglePasswordVisibility: function(fieldId, iconId) {
        var $passwordField = $('#' + fieldId);
        var $icon = $('#' + iconId);
        
        if ($passwordField.attr('type') === 'password') {
            $passwordField.attr('type', 'text');
            $icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            $passwordField.attr('type', 'password');
            $icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    },

    // Handle password strength checking
    handlePasswordStrengthCheck: function(e) {
        var password = $(e.target).val();
        var strength = ProfileSystem.checkPasswordStrength(password);
        ProfileSystem.updatePasswordStrength(strength);
    },

    // Check password strength
    checkPasswordStrength: function(password) {
        var strength = 0;
        var feedback = '';

        // Length check
        if (password.length >= 8) strength += 1;
        
        // Character type checks
        if (password.match(/[a-z]/)) strength += 1;
        if (password.match(/[A-Z]/)) strength += 1;
        if (password.match(/[0-9]/)) strength += 1;
        if (password.match(/[^a-zA-Z0-9]/)) strength += 1;

        // Determine feedback
        switch (strength) {
            case 0:
            case 1:
                feedback = 'อ่อนแอมาก';
                break;
            case 2:
                feedback = 'อ่อนแอ';
                break;
            case 3:
                feedback = 'ปานกลาง';
                break;
            case 4:
                feedback = 'แข็งแกร่ง';
                break;
            case 5:
                feedback = 'แข็งแกร่งมาก';
                break;
        }

        return {
            score: strength,
            feedback: feedback
        };
    },

    // Update password strength indicator
    updatePasswordStrength: function(strength) {
        var $strengthBar = $('#strengthBar');
        var $strengthText = $('#strengthText');
        var $strengthContainer = $('#passwordStrength');

        if ($('#new_password').val().length > 0) {
            $strengthContainer.show();
            
            var percentage = (strength.score / 5) * 100;
            $strengthBar.css('width', percentage + '%');
            $strengthText.text('ความแข็งแกร่ง: ' + strength.feedback);

            // Color coding
            $strengthBar.removeClass('bg-danger bg-warning bg-info bg-success');
            if (strength.score <= 1) {
                $strengthBar.addClass('bg-danger');
            } else if (strength.score <= 2) {
                $strengthBar.addClass('bg-warning');
            } else if (strength.score <= 3) {
                $strengthBar.addClass('bg-info');
            } else {
                $strengthBar.addClass('bg-success');
            }
        } else {
            $strengthContainer.hide();
        }
    },

    // Handle password match validation
    handlePasswordMatchValidation: function(e) {
        var newPassword = $('#new_password').val();
        var confirmPassword = $(e.target).val();
        var $confirmField = $(e.target);
        var $errorDiv = $('#passwordMatchError');
        
        if (confirmPassword.length > 0) {
            if (newPassword !== confirmPassword) {
                $errorDiv.show();
                $confirmField.addClass('is-invalid');
            } else {
                $errorDiv.hide();
                $confirmField.removeClass('is-invalid');
            }
        }
    },

    // Handle edit profile form submission
    handleEditProfileSubmit: function(e) {
        var $form = $(e.target);
        var $submitButton = $('#saveButton');
        
        // Show loading state
        ProfileSystem.setButtonLoading($submitButton, 'กำลังบันทึก...');
        
        // Validate form
        if (!ProfileSystem.validateForm($form[0])) {
            e.preventDefault();
            ProfileSystem.resetButtonLoading($submitButton, 'บันทึกข้อมูล');
            return false;
        }

        // Form is valid, allow submission
        return true;
    },

    // Handle reset password form submission
    handleResetPasswordSubmit: function(e) {
        var $form = $(e.target);
        var $submitButton = $('#changePasswordButton');
        var newPassword = $('#new_password').val();
        var confirmPassword = $('#confirm_password').val();
        
        // Show loading state
        ProfileSystem.setButtonLoading($submitButton, 'กำลังเปลี่ยนรหัสผ่าน...');
        
        // Check password match
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            $('#passwordMatchError').show();
            $('#confirm_password').addClass('is-invalid');
            ProfileSystem.resetButtonLoading($submitButton, 'เปลี่ยนรหัสผ่าน');
            return false;
        }

        // Validate form
        if (!ProfileSystem.validateForm($form[0])) {
            e.preventDefault();
            ProfileSystem.resetButtonLoading($submitButton, 'เปลี่ยนรหัสผ่าน');
            return false;
        }

        // Form is valid, allow submission
        return true;
    },

    // Validate form using HTML5 validation
    validateForm: function(form) {
        if (form.checkValidity && form.checkValidity() === false) {
            $(form).addClass('was-validated');
            return false;
        }
        $(form).addClass('was-validated');
        return true;
    },

    // Set button loading state
    setButtonLoading: function($button, loadingText) {
        $button.prop('disabled', true);
        $button.data('original-text', $button.html());
        $button.html('<i class="fas fa-spinner fa-spin"></i> ' + loadingText);
    },

    // Reset button loading state
    resetButtonLoading: function($button, originalText) {
        $button.prop('disabled', false);
        var text = originalText || $button.data('original-text') || 'บันทึก';
        $button.html('<i class="fas fa-save"></i> ' + text);
    },

    // Show alert using SweetAlert2
    showAlert: function(type, title, text, callback) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type,
                title: title,
                text: text,
                confirmButtonText: 'ตกลง',
                confirmButtonColor: '#007bff'
            }).then(function(result) {
                if (callback && typeof callback === 'function') {
                    callback(result);
                }
            });
        } else {
            // Fallback to browser alert
            alert(title + ': ' + text);
            if (callback && typeof callback === 'function') {
                callback();
            }
        }
    },

    // Setup auto-dismiss for Bootstrap alerts
    setupAlertAutoDismiss: function() {
        $('.alert').each(function() {
            var $alert = $(this);
            if (!$alert.hasClass('alert-permanent')) {
                setTimeout(function() {
                    $alert.fadeOut('slow');
                }, 5000);
            }
        });
    },

    // Utility function to format file size
    formatFileSize: function(bytes) {
        if (bytes === 0) return '0 Bytes';
        var k = 1024;
        var sizes = ['Bytes', 'KB', 'MB', 'GB'];
        var i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    },

    // Utility function to debounce function calls
    debounce: function(func, wait, immediate) {
        var timeout;
        return function() {
            var context = this;
            var args = arguments;
            var later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            var callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    },

    // AJAX helper function
    ajaxRequest: function(options) {
        var defaults = {
            timeout: this.config.ajaxTimeout,
            dataType: 'json',
            beforeSend: function() {
                // Show loading indicator if needed
            },
            complete: function() {
                // Hide loading indicator if needed
            },
            error: function(xhr, status, error) {
                var message = 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                ProfileSystem.showAlert('error', 'เกิดข้อผิดพลาด', message);
            }
        };

        var settings = $.extend({}, defaults, options);
        return $.ajax(settings);
    }
};

// Additional utility functions for IE11 compatibility

// Polyfill for Array.indexOf (if needed)
if (!Array.prototype.indexOf) {
    Array.prototype.indexOf = function(searchElement, fromIndex) {
        var k;
        if (this == null) {
            throw new TypeError('"this" is null or not defined');
        }
        var o = Object(this);
        var len = parseInt(o.length) || 0;
        if (len === 0) {
            return -1;
        }
        var n = parseInt(fromIndex) || 0;
        var k;
        if (n >= len) {
            return -1;
        }
        k = Math.max(n >= 0 ? n : len - Math.abs(n), 0);
        for (; k < len; k++) {
            if (k in o && o[k] === searchElement) {
                return k;
            }
        }
        return -1;
    };
}

// Polyfill for String.trim (if needed)
if (!String.prototype.trim) {
    String.prototype.trim = function() {
        return this.replace(/^[\s\uFEFF\xA0]+|[\s\uFEFF\xA0]+$/g, '');
    };
}

// Export ProfileSystem for global access
window.ProfileSystem = ProfileSystem;

