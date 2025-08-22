<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">เพิ่มหน่วยงานใหม่</h6>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Form -->
                    <form action="<?php echo base_url('admin/departments/store'); ?>" method="POST" id="departmentForm">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="input-group input-group-outline mb-3 <?php echo form_error('name') ? 'is-invalid' : ''; ?>">
                                    <label class="form-label">ชื่อหน่วยงาน *</label>
                                    <input type="text" class="form-control" name="name" value="<?php echo set_value('name'); ?>" required>
                                </div>
                                <?php if (form_error('name')): ?>
                                <div class="text-danger text-sm mb-3">
                                    <span class="material-icons-round text-sm">error</span>
                                    <?php echo form_error('name'); ?>
                                </div>
                                <?php endif; ?>

                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">รายละเอียด</label>
                                    <textarea class="form-control" name="description" rows="4"><?php echo set_value('description'); ?></textarea>
                                </div>
                                <?php if (form_error('description')): ?>
                                <div class="text-danger text-sm mb-3">
                                    <span class="material-icons-round text-sm">error</span>
                                    <?php echo form_error('description'); ?>
                                </div>
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <span class="material-icons-round">save</span>
                                            บันทึกหน่วยงาน
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="<?php echo base_url('admin/departments'); ?>" class="btn btn-secondary w-100">
                                            <span class="material-icons-round">arrow_back</span>
                                            กลับไปรายการ
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Help Card -->
                                <div class="card">
                                    <div class="card-header pb-0">
                                        <div class="d-flex align-items-center">
                                            <span class="material-icons-round text-info">info</span>
                                            <h6 class="mb-0 ms-2">คำแนะนำ</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2">
                                        <ul class="list-unstyled text-sm">
                                            <li class="mb-2">
                                                <span class="material-icons-round text-sm text-success">check_circle</span>
                                                <strong>ชื่อหน่วยงาน:</strong> ต้องไม่ซ้ำกับที่มีอยู่
                                            </li>
                                            <li class="mb-2">
                                                <span class="material-icons-round text-sm text-success">check_circle</span>
                                                <strong>รายละเอียด:</strong> ไม่บังคับ แต่แนะนำให้กรอก
                                            </li>
                                            <li class="mb-2">
                                                <span class="material-icons-round text-sm text-warning">warning</span>
                                                <strong>หมายเหตุ:</strong> ข้อมูลที่มี * จำเป็นต้องกรอก
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Preview Card -->
                                <div class="card mt-3">
                                    <div class="card-header pb-0">
                                        <div class="d-flex align-items-center">
                                            <span class="material-icons-round text-primary">preview</span>
                                            <h6 class="mb-0 ms-2">ตัวอย่าง</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2">
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm" id="previewName">ชื่อหน่วยงาน</h6>
                                                <p class="text-xs text-secondary mb-0" id="previewDesc">รายละเอียดหน่วยงาน</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live preview
    const nameInput = document.querySelector('input[name="name"]');
    const descInput = document.querySelector('textarea[name="description"]');
    const previewName = document.getElementById('previewName');
    const previewDesc = document.getElementById('previewDesc');

    function updatePreview() {
        previewName.textContent = nameInput.value || 'ชื่อหน่วยงาน';
        previewDesc.textContent = descInput.value || 'รายละเอียดหน่วยงาน';
    }

    nameInput.addEventListener('input', updatePreview);
    descInput.addEventListener('input', updatePreview);

    // Form validation
    document.getElementById('departmentForm').addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        
        if (!name) {
            e.preventDefault();
            alert('กรุณากรอกชื่อหน่วยงาน');
            nameInput.focus();
            return false;
        }

        if (name.length > 255) {
            e.preventDefault();
            alert('ชื่อหน่วยงานต้องไม่เกิน 255 ตัวอักษร');
            nameInput.focus();
            return false;
        }
    });

    // Auto-focus first input
    nameInput.focus();
});
</script>

