<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">ตั้งค่าระบบ</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="container-fluid py-4">
                    <form method="post" action="<?php echo site_url('settings'); ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">ชื่อระบบ</label>
                                    <input type="text" name="system_name" class="form-control" value="<?php echo htmlspecialchars($system_name); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">ข้อความ Footer</label>
                                    <textarea name="footer_text" class="form-control" rows="3" required><?php echo htmlspecialchars($footer_text); ?></textarea>
                                </div>
                                <small class="text-muted">ข้อความนี้จะแสดงที่ด้านล่างของทุกหน้า</small>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    <span class="material-icons-round">save</span>
                                    บันทึกการตั้งค่า
                                </button>
                                <a href="<?php echo site_url('dashboard'); ?>" class="btn btn-secondary ms-2">
                                    <span class="material-icons-round">arrow_back</span>
                                    กลับ
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Preview -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">ตัวอย่าง Footer</h6>
                </div>
            </div>
            <div class="card-body">
                <div class="footer-preview p-3 bg-light border-radius-lg">
                    <div class="row align-items-center">
                        <div class="col-lg-6 mb-lg-0 mb-4">
                            <div class="copyright text-center text-sm text-muted text-lg-start">
                                <span id="footer-preview-text"><?php echo htmlspecialchars($footer_text); ?></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                                <li class="nav-item">
                                    <a href="#" class="nav-link text-muted">หน้าหลัก</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link text-muted">เกี่ยวกับเรา</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link text-muted">ติดต่อเรา</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link pe-0 text-muted">ความช่วยเหลือ</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live preview for footer text
    const footerTextarea = document.querySelector('textarea[name="footer_text"]');
    const footerPreview = document.getElementById('footer-preview-text');
    
    if (footerTextarea && footerPreview) {
        footerTextarea.addEventListener('input', function() {
            footerPreview.textContent = this.value || 'ระบบฐานข้อมูลพยาบาล © <?php echo date('Y'); ?> สงวนลิขสิทธิ์';
        });
    }
});
</script>

