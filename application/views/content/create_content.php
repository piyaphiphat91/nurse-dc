<!-- CKEditor CSS -->
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/40.0.0/ckeditor5.css">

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
    
    .ck-editor__editable {
        min-height: 400px;
    }
</style>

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

<!-- CKEditor Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/ckeditor5.umd.js"></script>

<script>
$(document).ready(function() {
    // Initialize CKEditor
    const {
        ClassicEditor,
        Essentials,
        Bold,
        Italic,
        Font,
        Paragraph,
        Heading,
        List,
        Link,
        Image,
        ImageCaption,
        ImageStyle,
        ImageToolbar,
        ImageUpload,
        SimpleUploadAdapter,
        Table,
        TableToolbar,
        MediaEmbed,
        BlockQuote,
        Alignment,
        Indent,
        IndentBlock,
        HorizontalLine,
        SpecialCharacters,
        SpecialCharactersEssentials,
        RemoveFormat,
        Undo,
        SourceEditing,
        GeneralHtmlSupport
    } = CKEDITOR;

    ClassicEditor
        .create(document.querySelector('#content'), {
            plugins: [
                Essentials, Bold, Italic, Font, Paragraph, Heading, List, Link,
                Image, ImageCaption, ImageStyle, ImageToolbar, ImageUpload, SimpleUploadAdapter,
                Table, TableToolbar, MediaEmbed, BlockQuote, Alignment, Indent, IndentBlock,
                HorizontalLine, SpecialCharacters, SpecialCharactersEssentials, RemoveFormat,
                Undo, SourceEditing, GeneralHtmlSupport
            ],
            toolbar: {
                items: [
                    'undo', 'redo', '|',
                    'heading', '|',
                    'bold', 'italic', 'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                    'link', 'uploadImage', 'insertTable', 'mediaEmbed', 'blockQuote', '|',
                    'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                    'alignment', 'horizontalLine', 'specialCharacters', '|',
                    'removeFormat', 'sourceEditing'
                ]
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }
                ]
            },
            image: {
                toolbar: [
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'toggleImageCaption',
                    'imageTextAlternative'
                ]
            },
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells'
                ]
            },
            simpleUpload: {
                uploadUrl: '<?php echo base_url("admin/content/upload_image"); ?>',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            language: 'th',
            htmlSupport: {
                allow: [
                    {
                        name: /.*/,
                        attributes: true,
                        classes: true,
                        styles: true
                    }
                ]
            }
        })
        .then(editor => {
            window.contentEditor = editor;
            
            // Auto-save functionality
            editor.model.document.on('change:data', () => {
                autoSave();
            });
        })
        .catch(error => {
            console.error('Error initializing CKEditor:', error);
        });
    
    // Auto-generate slug from title
    $('#title').on('input', function() {
        var title = $(this).val();
        var slug = generateSlug(title);
        $('#slug').val(slug);
        updateSlugPreview(slug);
    });
    
    // Update slug preview
    $('#slug').on('input', function() {
        updateSlugPreview($(this).val());
    });
    
    // Featured image upload
    $('#featuredImageUpload').on('click', function() {
        $('#featuredImageFile').click();
    });
    
    $('#featuredImageFile').on('change', function() {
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
    $('#removeFeaturedImage').on('click', function() {
        $('#featuredImagePreview').hide();
        $('#featuredImageUpload').show();
        $('#featured_image').val('');
    });
    
    // Save draft
    $('#saveDraft').on('click', function() {
        $('#status').val('draft');
        $('#contentForm').submit();
    });
    
    // Form submission
    $('#contentForm').on('submit', function(e) {
        // Update content from CKEditor
        if (window.contentEditor) {
            $('#content').val(window.contentEditor.getData());
        }
    });
});

// Helper functions
function generateSlug(text) {
    return text
        .toLowerCase()
        .replace(/[^\u0E00-\u0E7Fa-z0-9\s-]/g, '') // Keep Thai, English, numbers, spaces, hyphens
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
}

function updateSlugPreview(slug) {
    $('#slugPreview').text(slug || 'example-slug');
}

function uploadFeaturedImage(file) {
    if (!file.type.match('image.*')) {
        alert('กรุณาเลือกไฟล์รูปภาพ');
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        alert('ไฟล์รูปภาพต้องมีขนาดไม่เกิน 5MB');
        return;
    }
    
    var formData = new FormData();
    formData.append('image', file);
    
    $.ajax({
        url: '<?php echo base_url("admin/content/upload_featured_image"); ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                $('#featuredImageImg').attr('src', response.url);
                $('#featured_image').val(response.filename);
                $('#featuredImagePreview').show();
                $('#featuredImageUpload').hide();
            } else {
                alert('เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ: ' + response.message);
            }
        },
        error: function() {
            alert('เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ');
        }
    });
}

var autoSaveTimeout;
function autoSave() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(function() {
        $('#autoSaveIndicator').show();
        
        // Simulate auto-save (you can implement actual auto-save here)
        setTimeout(function() {
            $('#autoSaveIndicator').hide();
        }, 2000);
    }, 3000);
}
</script>

