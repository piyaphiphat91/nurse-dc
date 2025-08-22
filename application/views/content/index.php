<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการเนื้อหาเว็บ - ระบบจัดการ</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet">
    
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
</head>
<body class="bg-light">

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-0">
                <i class="fas fa-file-alt text-primary me-2"></i>
                จัดการเนื้อหาเว็บ
            </h2>
            <p class="text-muted mb-0">ระบบจัดการเนื้อหาแบบ Text Editor</p>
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
            <div class="card stats-card border-0 shadow-sm" style="border-left-color: #007bff !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted mb-1">ทั้งหมด</h6>
                            <h3 class="mb-0"><?php echo isset($stats['total']) ? $stats['total'] : 0; ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="border-left-color: #28a745 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted mb-1">เผยแพร่แล้ว</h6>
                            <h3 class="mb-0"><?php echo isset($stats['published']) ? $stats['published'] : 0; ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-eye fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="border-left-color: #ffc107 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted mb-1">ร่าง</h6>
                            <h3 class="mb-0"><?php echo isset($stats['draft']) ? $stats['draft'] : 0; ?></h3>
                        </div>
                        <div class="text-warning">
                            <i class="fas fa-edit fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card border-0 shadow-sm" style="border-left-color: #6c757d !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title text-muted mb-1">เก็บถาวร</h6>
                            <h3 class="mb-0"><?php echo isset($stats['archived']) ? $stats['archived'] : 0; ?></h3>
                        </div>
                        <div class="text-secondary">
                            <i class="fas fa-archive fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo base_url('admin/content'); ?>" class="row g-3">
                <div class="col-md-6">
                    <div class="search-box">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" name="search" 
                                   placeholder="ค้นหาเนื้อหา..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">ทุกสถานะ</option>
                        <option value="draft" <?php echo ($status === 'draft') ? 'selected' : ''; ?>>ร่าง</option>
                        <option value="published" <?php echo ($status === 'published') ? 'selected' : ''; ?>>เผยแพร่แล้ว</option>
                        <option value="archived" <?php echo ($status === 'archived') ? 'selected' : ''; ?>>เก็บถาวร</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search me-1"></i> ค้นหา
                    </button>
                    <a href="<?php echo base_url('admin/content'); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> ล้าง
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="btn-group" role="group">
                <a href="<?php echo base_url('admin/content/media'); ?>" class="btn btn-outline-info">
                    <i class="fas fa-images me-1"></i> จัดการไฟล์สื่อ
                </a>
                <a href="<?php echo base_url('admin/content/categories'); ?>" class="btn btn-outline-success">
                    <i class="fas fa-tags me-1"></i> จัดการหมวดหมู่
                </a>
            </div>
        </div>
    </div>

    <!-- Content List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0">รายการเนื้อหา</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($contents)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="35%">หัวข้อ</th>
                                <th width="15%">ผู้เขียน</th>
                                <th width="10%">สถานะ</th>
                                <th width="10%">ลำดับ</th>
                                <th width="15%">วันที่สร้าง</th>
                                <th width="10%">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contents as $index => $content): ?>
                                <tr>
                                    <td><?php echo $content['id']; ?></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <strong><?php echo htmlspecialchars($content['title']); ?></strong>
                                            <?php if ($content['excerpt']): ?>
                                                <small class="text-muted">
                                                    <?php echo character_limiter(strip_tags($content['excerpt']), 80); ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><?php echo htmlspecialchars($content['fname_th'] . ' ' . $content['lname_th']); ?></span>
                                            <small class="text-muted"><?php echo htmlspecialchars($content['author_email']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="content-status status-<?php echo $content['status']; ?>">
                                            <?php 
                                            $status_text = array(
                                                'draft' => 'ร่าง',
                                                'published' => 'เผยแพร่',
                                                'archived' => 'เก็บถาวร'
                                            );
                                            echo isset($status_text[$content['status']]) ? $status_text[$content['status']] : $content['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm order-input" 
                                               value="<?php echo $content['display_order']; ?>" 
                                               data-id="<?php echo $content['id']; ?>" 
                                               style="width: 80px;">
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><?php echo date('d/m/Y', strtotime($content['created_at'])); ?></span>
                                            <small class="text-muted"><?php echo date('H:i', strtotime($content['created_at'])); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="content-actions">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo base_url('admin/content/view/' . $content['id']); ?>" 
                                                   class="btn btn-outline-info" title="ดู">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo base_url('admin/content/edit/' . $content['id']); ?>" 
                                                   class="btn btn-outline-primary" title="แก้ไข">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if ($content['status'] === 'published'): ?>
                                                    <a href="<?php echo base_url('page/' . $content['slug']); ?>" 
                                                       class="btn btn-outline-success" title="ดูหน้าเว็บ" target="_blank">
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-outline-danger delete-btn" 
                                                        data-id="<?php echo $content['id']; ?>" 
                                                        data-title="<?php echo htmlspecialchars($content['title']); ?>" 
                                                        title="ลบ">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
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
                    <h5 class="text-muted">ไม่พบเนื้อหา</h5>
                    <p class="text-muted">
                        <?php if ($search): ?>
                            ไม่พบเนื้อหาที่ตรงกับคำค้นหา "<?php echo htmlspecialchars($search); ?>"
                        <?php else: ?>
                            ยังไม่มีเนื้อหาในระบบ
                        <?php endif; ?>
                    </p>
                    <a href="<?php echo base_url('admin/content/create'); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> สร้างเนื้อหาแรก
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if (!empty($pagination)): ?>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-center">
                    <?php echo $pagination; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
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
                <p>คุณต้องการลบเนื้อหา "<span id="deleteTitle"></span>" หรือไม่?</p>
                <p class="text-danger"><small>การลบจะไม่สามารถกู้คืนได้</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <a href="#" id="confirmDelete" class="btn btn-danger">ลบ</a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Delete confirmation
    $('.delete-btn').click(function() {
        var id = $(this).data('id');
        var title = $(this).data('title');
        
        $('#deleteTitle').text(title);
        $('#confirmDelete').attr('href', '<?php echo base_url("admin/content/delete/"); ?>' + id);
        $('#deleteModal').modal('show');
    });
    
    // Update display order
    $('.order-input').change(function() {
        var id = $(this).data('id');
        var order = $(this).val();
        
        $.post('<?php echo base_url("admin/content/update-order"); ?>', {
            id: id,
            order: order
        }, function(response) {
            if (response.success) {
                // Show success message
                showAlert('success', 'อัปเดตลำดับเรียบร้อยแล้ว');
            } else {
                showAlert('danger', 'เกิดข้อผิดพลาดในการอัปเดตลำดับ');
            }
        }, 'json');
    });
    
    // Show alert function
    function showAlert(type, message) {
        var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
                       '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + ' me-2"></i>' +
                       message +
                       '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                       '</div>';
        
        $('.container-fluid').prepend(alertHtml);
        
        // Auto hide after 3 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 3000);
    }
});
</script>

</body>
</html>

