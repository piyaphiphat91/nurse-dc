<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สร้างเนื้อหาใหม่ - ระบบจัดการ</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    <!-- TinyMCE Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    <style>
        .form-section {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .section-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 1.5rem;
            border-radius: 8px 8px 0 0;
        }
        
        .section-body {
            padding: 1.5rem;
        }
        
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        
        .upload-area.dragover {
            border-color: #007bff;
            background-color: #e3f2fd;
        }
        
        .media-preview {
            max-width: 200px;
            max-height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .category-checkbox {
            margin-bottom: 0.5rem;
        }
        
        .auto-save-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        .slug-preview {
            font-family: monospace;
            background: #f8f9fa;
            padding: 0.5rem;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-0">
                <i class="fas fa-plus text-primary me-2"></i>
                สร้างเนื้อหาใหม่
            </h2>
            <p class="text-muted mb-0">สร้างเนื้อหาเว็บด้วย Text Editor</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo base_url('admin/content'); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> กลับ
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Validation Errors -->
    <?php if (validation_errors()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?php echo validation_errors(); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Auto Save Indicator -->
    <div id="autoSaveIndicator" class="auto-save-indicator" style="display: none;">
        <div class="alert alert-info mb-0">
            <i class="fas fa-save me-1"></i> บันทึกอัตโนมัติ...
        </div>
    </div>

    <form id="contentForm" method="POST" action="<?php echo base_url('admin/content/create'); ?>" enctype="multipart/form-data">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            ข้อมูลพื้นฐาน
                        </h5>
                    </div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">หัวข้อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo set_value('title'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="slug" class="form-label">URL Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" 
                                   value="<?php echo set_value('slug'); ?>"
                                   placeholder="จะสร้างอัตโนมัติจากหัวข้อ">
                            <div class="form-text">
                                URL: <span class="slug-preview"><?php echo base_url('page/'); ?><span id="slugPreview">example-slug</span></span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">สรุปเนื้อหา</label>
                            <textarea class="form-control" id="excerpt" name="excerpt" rows="3" 
                                      placeholder="สรุปสั้นๆ ของเนื้อหา"><?php echo set_value('excerpt'); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Content Editor -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            เนื้อหา
                        </h5>
                    </div>
                    <div class="section-body">
                        <textarea id="content" name="content" class="form-control"><?php echo set_value('content'); ?></textarea>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-image me-2"></i>
                            รูปภาพหลัก
                        </h5>
                    </div>
                    <div class="section-body">
                        <div class="upload-area" id="featuredImageUpload">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <h6>คลิกหรือลากไฟล์มาวางที่นี่</h6>
                            <p class="text-muted mb-0">รองรับไฟล์: JPG, PNG, GIF, WebP (สูงสุด 5MB)</p>
                            <input type="file" id="featuredImageFile" accept="image/*" style="display: none;">
                            <input type="hidden" id="featured_image" name="featured_image" value="<?php echo set_value('featured_image'); ?>">
                        </div>
                        <div id="featuredImagePreview" style="display: none;" class="mt-3">
                            <img id="featuredImageImg" src="" alt="Featured Image" class="media-preview">
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeFeaturedImage">
                                <i class="fas fa-trash"></i> ลบ
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-search me-2"></i>
                            การตั้งค่า SEO
                        </h5>
                    </div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                   value="<?php echo set_value('meta_title'); ?>"
                                   placeholder="จะใช้หัวข้อหลักถ้าไม่ระบุ">
                        </div>
                        
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="2" 
                                      placeholder="คำอธิบายสำหรับ Search Engine"><?php echo set_value('meta_description'); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                   value="<?php echo set_value('meta_keywords'); ?>"
                                   placeholder="คำสำคัญ, คั่นด้วยเครื่องหมายจุลภาค">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Publish Settings -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-cog me-2"></i>
                            การเผยแพร่
                        </h5>
                    </div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">สถานะ <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="draft" <?php echo set_select('status', 'draft', true); ?>>ร่าง</option>
                                <option value="published" <?php echo set_select('status', 'published'); ?>>เผยแพร่</option>
                                <option value="archived" <?php echo set_select('status', 'archived'); ?>>เก็บถาวร</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="display_order" class="form-label">ลำดับการแสดงผล</label>
                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                   value="<?php echo set_value('display_order', 0); ?>" min="0">
                            <div class="form-text">ตัวเลขน้อยจะแสดงก่อน</div>
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="form-section">
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tags me-2"></i>
                            หมวดหมู่
                        </h5>
                    </div>
                    <div class="section-body">
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <div class="form-check category-checkbox">
                                    <input class="form-check-input" type="checkbox" 
                                           id="category_<?php echo $category['id']; ?>" 
                                           name="categories[]" 
                                           value="<?php echo $category['id']; ?>"
                                           <?php echo set_checkbox('categories[]', $category['id']); ?>>
                                    <label class="form-check-label" for="category_<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">ยังไม่มีหมวดหมู่</p>
                            <a href="<?php echo base_url('admin/content/categories'); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-plus me-1"></i> สร้างหมวดหมู่
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-section">
                    <div class="section-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> บันทึกเนื้อหา
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="saveDraft">
                                <i class="fas fa-edit me-1"></i> บันทึกร่าง
                            </button>
                            <a href="<?php echo base_url('admin/content'); ?>" class="btn btn-outline-danger">
                                <i class="fas fa-times me-1"></i> ยกเลิก
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize TinyMCE
    tinymce.init({
        selector: '#content',
        height: 500,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image media link | code preview fullscreen | help',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; }',
        language: 'th',
        branding: false,
        menubar: false,
        statusbar: true,
        resize: true,
        images_upload_handler: function (blobInfo, success, failure) {
            uploadImage(blobInfo.blob(), success, failure);
        },
        setup: function (editor) {
            editor.on('change', function () {
                autoSave();
            });
        }
    });
    
    // Auto-generate slug from title
    $('#title').on('input', function() {
        var title = $(this).val();
        var slug = generateSlug(title);
        $('#slug').val(slug);
        updateSlugPreview(slug);
    });
    
    $('#slug').on('input', function() {
        var slug = $(this).val();
        updateSlugPreview(slug);
    });
    
    // Featured image upload
    $('#featuredImageUpload').click(function() {
        $('#featuredImageFile').click();
    });
    
    $('#featuredImageFile').change(function() {
        var file = this.files[0];
        if (file) {
            uploadFeaturedImage(file);
        }
    });
    
    // Drag and drop for featured image
    $('#featuredImageUpload').on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });
    
    $('#featuredImageUpload').on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });
    
    $('#featuredImageUpload').on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
        
        var files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            uploadFeaturedImage(files[0]);
        }
    });
    
    // Remove featured image
    $('#removeFeaturedImage').click(function() {
        $('#featured_image').val('');
        $('#featuredImagePreview').hide();
        $('#featuredImageUpload').show();
    });
    
    // Save draft
    $('#saveDraft').click(function() {
        $('#status').val('draft');
        $('#contentForm').submit();
    });
    
    // Auto save (every 30 seconds)
    var autoSaveTimer;
    function autoSave() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            if ($('#title').val().trim() !== '') {
                $('#autoSaveIndicator').show();
                
                var formData = {
                    title: $('#title').val(),
                    content: tinymce.get('content').getContent(),
                    excerpt: $('#excerpt').val()
                };
                
                $.post('<?php echo base_url("admin/content/auto-save"); ?>', formData, function(response) {
                    $('#autoSaveIndicator').hide();
                    if (response.success && response.content_id) {
                        // Update form action for editing
                        $('#contentForm').attr('action', '<?php echo base_url("admin/content/edit/"); ?>' + response.content_id);
                    }
                }, 'json');
            }
        }, 30000); // 30 seconds
    }
    
    // Generate slug function
    function generateSlug(text) {
        return text.toLowerCase()
                   .replace(/[^\w\s-]/g, '') // Remove special characters
                   .replace(/\s+/g, '-')     // Replace spaces with hyphens
                   .replace(/-+/g, '-')      // Replace multiple hyphens with single
                   .trim('-');               // Remove leading/trailing hyphens
    }
    
    // Update slug preview
    function updateSlugPreview(slug) {
        $('#slugPreview').text(slug || 'example-slug');
    }
    
    // Upload featured image
    function uploadFeaturedImage(file) {
        if (!file.type.startsWith('image/')) {
            alert('กรุณาเลือกไฟล์รูปภาพ');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) { // 5MB
            alert('ไฟล์ใหญ่เกินไป (สูงสุด 5MB)');
            return;
        }
        
        var formData = new FormData();
        formData.append('file', file);
        
        $.ajax({
            url: '<?php echo base_url("admin/content/upload-file"); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#featured_image').val(response.file_url);
                    $('#featuredImageImg').attr('src', response.file_url);
                    $('#featuredImagePreview').show();
                    $('#featuredImageUpload').hide();
                } else {
                    alert('เกิดข้อผิดพลาด: ' + response.message);
                }
            },
            error: function() {
                alert('เกิดข้อผิดพลาดในการอัปโหลดไฟล์');
            }
        });
    }
    
    // Upload image for editor
    function uploadImage(blob, success, failure) {
        var formData = new FormData();
        formData.append('file', blob);
        
        $.ajax({
            url: '<?php echo base_url("admin/content/upload-file"); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    success(response.file_url);
                } else {
                    failure('เกิดข้อผิดพลาด: ' + response.message);
                }
            },
            error: function() {
                failure('เกิดข้อผิดพลาดในการอัปโหลดไฟล์');
            }
        });
    }
    
    // Initialize slug preview
    updateSlugPreview($('#slug').val());
});
</script>

</body>
</html>

