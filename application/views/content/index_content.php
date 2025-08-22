<style>
    .content-status {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
    }
    .status-draft { background-color: #ffc107; color: #000; }
    .status-published { background-color: #28a745; color: #fff; }
    .status-archived { background-color: #6c757d; color: #fff; }
    
    .content-actions {
        white-space: nowrap;
    }
    
    .stats-card {
        border-left: 4px solid;
        transition: transform 0.2s;
    }
    .stats-card:hover {
        transform: translateY(-2px);
    }
    
    .search-box {
        max-width: 400px;
    }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-0">
                <i class="fas fa-file-alt text-primary me-2"></i>
                จัดการเนื้อหาเว็บ
            </h2>
            <p class="text-muted mb-0">จัดการเนื้อหาและบทความของเว็บไซต์</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo base_url('admin/content/create'); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> สร้างเนื้อหาใหม่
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

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted">เนื้อหาทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo isset($stats['total']) ? $stats['total'] : 0; ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-file-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted">เผยแพร่แล้ว</h6>
                            <h3 class="mb-0 text-success"><?php echo isset($stats['published']) ? $stats['published'] : 0; ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-eye fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted">ร่าง</h6>
                            <h3 class="mb-0 text-warning"><?php echo isset($stats['draft']) ? $stats['draft'] : 0; ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-edit fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-secondary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted">เก็บถาวร</h6>
                            <h3 class="mb-0 text-secondary"><?php echo isset($stats['archived']) ? $stats['archived'] : 0; ?></h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-archive fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo base_url('admin/content'); ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label">ค้นหา</label>
                        <div class="input-group search-box">
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?php echo $this->input->get('search'); ?>" 
                                   placeholder="ค้นหาหัวข้อ, เนื้อหา...">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="status_filter" class="form-label">สถานะ</label>
                        <select class="form-select" id="status_filter" name="status">
                            <option value="">ทั้งหมด</option>
                            <option value="draft" <?php echo ($this->input->get('status') == 'draft') ? 'selected' : ''; ?>>ร่าง</option>
                            <option value="published" <?php echo ($this->input->get('status') == 'published') ? 'selected' : ''; ?>>เผยแพร่</option>
                            <option value="archived" <?php echo ($this->input->get('status') == 'archived') ? 'selected' : ''; ?>>เก็บถาวร</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="category_filter" class="form-label">หมวดหมู่</label>
                        <select class="form-select" id="category_filter" name="category">
                            <option value="">ทั้งหมด</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo ($this->input->get('category') == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="sort" class="form-label">เรียงตาม</label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="created_at_desc" <?php echo ($this->input->get('sort') == 'created_at_desc') ? 'selected' : ''; ?>>วันที่สร้าง (ใหม่-เก่า)</option>
                            <option value="created_at_asc" <?php echo ($this->input->get('sort') == 'created_at_asc') ? 'selected' : ''; ?>>วันที่สร้าง (เก่า-ใหม่)</option>
                            <option value="title_asc" <?php echo ($this->input->get('sort') == 'title_asc') ? 'selected' : ''; ?>>หัวข้อ (A-Z)</option>
                            <option value="title_desc" <?php echo ($this->input->get('sort') == 'title_desc') ? 'selected' : ''; ?>>หัวข้อ (Z-A)</option>
                            <option value="display_order" <?php echo ($this->input->get('sort') == 'display_order') ? 'selected' : ''; ?>>ลำดับการแสดงผล</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> กรอง
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Content List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">รายการเนื้อหา</h5>
            <div class="btn-group" role="group">
                <a href="<?php echo base_url('admin/content/categories'); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-tags me-1"></i> จัดการหมวดหมู่
                </a>
                <a href="<?php echo base_url('admin/content/media'); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-images me-1"></i> จัดการสื่อ
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($contents)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>หัวข้อ</th>
                                <th style="width: 120px;">สถานะ</th>
                                <th style="width: 150px;">หมวดหมู่</th>
                                <th style="width: 120px;">ผู้เขียน</th>
                                <th style="width: 120px;">วันที่สร้าง</th>
                                <th style="width: 80px;">ลำดับ</th>
                                <th style="width: 150px;" class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contents as $index => $content): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($content['featured_image'])): ?>
                                                <img src="<?php echo base_url('uploads/content/' . $content['featured_image']); ?>" 
                                                     alt="Featured" class="me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($content['title']); ?></h6>
                                                <?php if (!empty($content['excerpt'])): ?>
                                                    <small class="text-muted"><?php echo htmlspecialchars(substr($content['excerpt'], 0, 100)); ?>...</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="content-status status-<?php echo $content['status']; ?>">
                                            <?php 
                                            switch($content['status']) {
                                                case 'draft': echo 'ร่าง'; break;
                                                case 'published': echo 'เผยแพร่'; break;
                                                case 'archived': echo 'เก็บถาวร'; break;
                                                default: echo $content['status'];
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($content['categories'])): ?>
                                            <?php foreach ($content['categories'] as $category): ?>
                                                <span class="badge bg-secondary me-1"><?php echo htmlspecialchars($category['name']); ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small><?php echo htmlspecialchars($content['author_name']); ?></small>
                                    </td>
                                    <td>
                                        <small><?php echo date('d/m/Y H:i', strtotime($content['created_at'])); ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php echo $content['display_order']; ?>
                                    </td>
                                    <td class="text-center content-actions">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo base_url('page/' . $content['slug']); ?>" 
                                               class="btn btn-outline-info" target="_blank" title="ดูหน้าเว็บ">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo base_url('admin/content/edit/' . $content['id']); ?>" 
                                               class="btn btn-outline-primary" title="แก้ไข">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="confirmDelete(<?php echo $content['id']; ?>, '<?php echo htmlspecialchars($content['title']); ?>')" 
                                                    title="ลบ">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">ยังไม่มีเนื้อหา</h5>
                    <p class="text-muted">เริ่มต้นสร้างเนื้อหาแรกของคุณ</p>
                    <a href="<?php echo base_url('admin/content/create'); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> สร้างเนื้อหาใหม่
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (!empty($pagination)): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo $pagination; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ยืนยันการลบ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>คุณต้องการลบเนื้อหา "<span id="deleteContentTitle"></span>" หรือไม่?</p>
                <p class="text-danger"><small>การดำเนินการนี้ไม่สามารถยกเลิกได้</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">ลบ</button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(contentId, contentTitle) {
    document.getElementById('deleteContentTitle').textContent = contentTitle;
    document.getElementById('confirmDeleteBtn').onclick = function() {
        window.location.href = '<?php echo base_url("admin/content/delete/"); ?>' + contentId;
    };
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Auto-submit form on filter change
document.getElementById('status_filter').addEventListener('change', function() {
    this.form.submit();
});

document.getElementById('category_filter').addEventListener('change', function() {
    this.form.submit();
});

document.getElementById('sort').addEventListener('change', function() {
    this.form.submit();
});
</script>

