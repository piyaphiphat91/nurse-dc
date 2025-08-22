<!-- เทคนิคการจัดการความเครียด -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-tools mr-2"></i>
                        เทคนิคการจัดการความเครียด
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-2">
                                <i class="fas fa-lightbulb mr-2"></i>
                                เรียนรู้เทคนิคและวิธีการจัดการความเครียดที่มีประสิทธิภาพ
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-heart mr-2"></i>
                                เลือกเทคนิคที่เหมาะสมกับตัวคุณและสถานการณ์ที่เผชิญ
                            </p>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="<?php echo site_url('assessment/stress'); ?>" class="btn btn-warning">
                                <i class="fas fa-clipboard-check mr-2"></i>ทำแบบประเมิน
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ฟิลเตอร์และการค้นหา -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="categoryFilter" class="form-label">หมวดหมู่:</label>
                            <select id="categoryFilter" class="form-control">
                                <option value="">ทั้งหมด</option>
                                <option value="breathing">การหายใจ</option>
                                <option value="relaxation">การผ่อนคลาย</option>
                                <option value="mindfulness">สติ/การทำสมาธิ</option>
                                <option value="physical">กิจกรรมทางกาย</option>
                                <option value="cognitive">การปรับความคิด</option>
                                <option value="lifestyle">การปรับวิถีชีวิต</option>
                                <option value="social">การสื่อสารและสังคม</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="difficultyFilter" class="form-label">ระดับความยาก:</label>
                            <select id="difficultyFilter" class="form-control">
                                <option value="">ทั้งหมด</option>
                                <option value="easy">ง่าย</option>
                                <option value="medium">ปานกลาง</option>
                                <option value="hard">ยาก</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="searchInput" class="form-label">ค้นหา:</label>
                            <input type="text" id="searchInput" class="form-control" placeholder="ค้นหาเทคนิค...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- รายการเทคนิค -->
            <div class="row mt-4" id="techniquesContainer">
                <?php if (!empty($techniques)): ?>
                    <?php foreach ($techniques as $technique): ?>
                        <div class="col-lg-6 col-md-12 mb-4 technique-card" 
                             data-category="<?php echo $technique['category']; ?>" 
                             data-difficulty="<?php echo $technique['difficulty_level']; ?>">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-light border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">
                                            <?php if (!empty($technique['icon'])): ?>
                                            <i class="<?php echo $technique['icon']; ?> mr-2 text-success"></i>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($technique['technique_name']); ?>
                                        </h5>
                                        <span class="badge badge-<?php echo $technique['difficulty_level'] === 'easy' ? 'success' : ($technique['difficulty_level'] === 'medium' ? 'warning' : 'danger'); ?>">
                                            <?php 
                                            $difficulty_text = [
                                                'easy' => 'ง่าย',
                                                'medium' => 'ปานกลาง', 
                                                'hard' => 'ยาก'
                                            ];
                                            echo $difficulty_text[$technique['difficulty_level']] ?? $technique['difficulty_level'];
                                            ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text text-muted mb-3">
                                        <?php echo htmlspecialchars($technique['short_description']); ?>
                                    </p>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-tag mr-1"></i>
                                            หมวดหมู่: <?php echo htmlspecialchars($technique['category_name'] ?? $technique['category']); ?>
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>
                                            ระยะเวลา: <?php echo htmlspecialchars($technique['duration'] ?? 'ไม่ระบุ'); ?>
                                        </small>
                                    </div>

                                    <!-- ขั้นตอนย่อ -->
                                    <?php if (!empty($technique['steps'])): ?>
                                    <div class="mb-3">
                                        <h6 class="text-dark">ขั้นตอนการปฏิบัติ:</h6>
                                        <ol class="small">
                                            <?php 
                                            $steps = json_decode($technique['steps'], true);
                                            if (is_array($steps)):
                                                foreach (array_slice($steps, 0, 3) as $step): 
                                            ?>
                                                <li><?php echo htmlspecialchars($step); ?></li>
                                            <?php 
                                                endforeach;
                                                if (count($steps) > 3):
                                            ?>
                                                <li class="text-muted">... และอีก <?php echo count($steps) - 3; ?> ขั้นตอน</li>
                                            <?php endif; ?>
                                            <?php endif; ?>
                                        </ol>
                                    </div>
                                    <?php endif; ?>

                                    <!-- ประโยชน์ -->
                                    <?php if (!empty($technique['benefits'])): ?>
                                    <div class="mb-3">
                                        <h6 class="text-dark">ประโยชน์:</h6>
                                        <ul class="small">
                                            <?php 
                                            $benefits = json_decode($technique['benefits'], true);
                                            if (is_array($benefits)):
                                                foreach (array_slice($benefits, 0, 2) as $benefit): 
                                            ?>
                                                <li><?php echo htmlspecialchars($benefit); ?></li>
                                            <?php 
                                                endforeach;
                                                if (count($benefits) > 2):
                                            ?>
                                                <li class="text-muted">... และอีก <?php echo count($benefits) - 2; ?> ประโยชน์</li>
                                            <?php endif; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-outline-success btn-sm" onclick="toggleFavorite(<?php echo $technique['id']; ?>)">
                                            <i class="fas fa-heart mr-1"></i>
                                            <span id="favorite-text-<?php echo $technique['id']; ?>">เพิ่มในรายการโปรด</span>
                                        </button>
                                        <button class="btn btn-success btn-sm" onclick="viewTechniqueDetail(<?php echo $technique['id']; ?>)">
                                            <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="display-4 text-muted mb-3">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h5 class="text-muted">ไม่พบเทคนิคการจัดการความเครียด</h5>
                            <p class="text-muted">กำลังเตรียมเนื้อหาเทคนิคต่างๆ สำหรับคุณ</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- เทคนิคยอดนิยม -->
            <?php if (!empty($popular_techniques)): ?>
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star mr-2"></i>
                        เทคนิคยอดนิยม
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach (array_slice($popular_techniques, 0, 4) as $technique): ?>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <div class="card border-info h-100">
                                <div class="card-body text-center">
                                    <?php if (!empty($technique['icon'])): ?>
                                    <div class="mb-2">
                                        <i class="<?php echo $technique['icon']; ?> text-info" style="font-size: 2rem;"></i>
                                    </div>
                                    <?php endif; ?>
                                    <h6 class="card-title"><?php echo htmlspecialchars($technique['technique_name']); ?></h6>
                                    <p class="card-text small text-muted">
                                        <?php echo htmlspecialchars(mb_substr($technique['short_description'], 0, 60)) . '...'; ?>
                                    </p>
                                    <button class="btn btn-info btn-sm" onclick="viewTechniqueDetail(<?php echo $technique['id']; ?>)">
                                        <i class="fas fa-eye mr-1"></i>ดู
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- คำแนะนำเพิ่มเติม -->
            <div class="card mt-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-lightbulb mr-2"></i>
                        คำแนะนำในการใช้เทคนิค
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-check-circle mr-2 text-success"></i>ข้อควรทำ</h6>
                            <ul class="text-dark">
                                <li>เริ่มต้นด้วยเทคนิคง่ายๆ ก่อน</li>
                                <li>ฝึกฝนอย่างสม่ำเสมอ</li>
                                <li>เลือกเทคนิคที่เหมาะกับสถานการณ์</li>
                                <li>ใจเย็นและอดทน กับตัวเอง</li>
                                <li>ปรับเทคนิคให้เข้ากับตัวคุณ</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-times-circle mr-2 text-danger"></i>ข้อควรหลีกเลี่ยง</h6>
                            <ul class="text-dark">
                                <li>อย่าคาดหวังผลลัพธ์ทันที</li>
                                <li>อย่าบังคับตัวเองเมื่อไม่พร้อม</li>
                                <li>อย่าใช้เทคนิคเดียวตลอด</li>
                                <li>อย่าละเลยการพักผ่อน</li>
                                <li>อย่าเก็บความเครียดไว้คนเดียว</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ลิงก์กลับ -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="<?php echo site_url('assessment'); ?>" class="btn btn-outline-primary mr-2">
                                <i class="fas fa-arrow-left mr-2"></i>กลับหน้าแรก
                            </a>
                            <a href="<?php echo site_url('assessment/stress/history'); ?>" class="btn btn-outline-warning">
                                <i class="fas fa-history mr-2"></i>ประวัติการประเมิน
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <button onclick="printTechniques()" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-print mr-2"></i>พิมพ์
                            </button>
                            <button onclick="shareTechniques()" class="btn btn-outline-info">
                                <i class="fas fa-share mr-2"></i>แชร์
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal รายละเอียดเทคนิค -->
<div class="modal fade" id="techniqueDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle mr-2"></i>รายละเอียดเทคนิค
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="techniqueDetailContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิด</button>
                <button type="button" class="btn btn-success" id="tryTechniqueBtn">
                    <i class="fas fa-play mr-2"></i>ลองทำ
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // ฟิลเตอร์และค้นหา
    $('#categoryFilter, #difficultyFilter, #searchInput').on('change keyup', function() {
        filterTechniques();
    });

    function filterTechniques() {
        const category = $('#categoryFilter').val();
        const difficulty = $('#difficultyFilter').val();
        const search = $('#searchInput').val().toLowerCase();

        $('.technique-card').each(function() {
            const $card = $(this);
            const cardCategory = $card.data('category');
            const cardDifficulty = $card.data('difficulty');
            const cardText = $card.text().toLowerCase();

            let show = true;

            if (category && cardCategory !== category) show = false;
            if (difficulty && cardDifficulty !== difficulty) show = false;
            if (search && !cardText.includes(search)) show = false;

            if (show) {
                $card.show();
            } else {
                $card.hide();
            }
        });

        // แสดงข้อความเมื่อไม่พบผลลัพธ์
        const visibleCards = $('.technique-card:visible').length;
        if (visibleCards === 0) {
            if ($('#noResultsMessage').length === 0) {
                $('#techniquesContainer').append(`
                    <div class="col-12" id="noResultsMessage">
                        <div class="text-center py-5">
                            <div class="display-4 text-muted mb-3">
                                <i class="fas fa-search"></i>
                            </div>
                            <h5 class="text-muted">ไม่พบเทคนิคที่ตรงกับเงื่อนไข</h5>
                            <p class="text-muted">ลองปรับเปลี่ยนตัวกรองหรือคำค้นหา</p>
                        </div>
                    </div>
                `);
            }
        } else {
            $('#noResultsMessage').remove();
        }
    }
});

// ดูรายละเอียดเทคนิค
function viewTechniqueDetail(techniqueId) {
    // แสดง loading
    $('#techniqueDetailContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-success" role="status">
                <span class="sr-only">กำลังโหลด...</span>
            </div>
            <p class="mt-3 mb-0">กำลังโหลดรายละเอียด...</p>
        </div>
    `);
    
    $('#techniqueDetailModal').modal('show');
    
    // โหลดข้อมูลจาก API
    $.ajax({
        url: '<?php echo site_url("assessment/stress/technique/"); ?>' + techniqueId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                displayTechniqueDetail(response.data);
            } else {
                $('#techniqueDetailContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ไม่สามารถโหลดรายละเอียดได้: ${response.message}
                    </div>
                `);
            }
        },
        error: function() {
            $('#techniqueDetailContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    เกิดข้อผิดพลาดในการโหลดข้อมูล
                </div>
            `);
        }
    });
}

function displayTechniqueDetail(technique) {
    let stepsHtml = '';
    if (technique.steps) {
        const steps = JSON.parse(technique.steps);
        stepsHtml = '<ol>';
        steps.forEach(step => {
            stepsHtml += `<li class="mb-2">${step}</li>`;
        });
        stepsHtml += '</ol>';
    }

    let benefitsHtml = '';
    if (technique.benefits) {
        const benefits = JSON.parse(technique.benefits);
        benefitsHtml = '<ul>';
        benefits.forEach(benefit => {
            benefitsHtml += `<li class="mb-1">${benefit}</li>`;
        });
        benefitsHtml += '</ul>';
    }

    const html = `
        <div class="row">
            <div class="col-md-8">
                <h4>${technique.technique_name}</h4>
                <p class="text-muted">${technique.short_description}</p>
                
                ${technique.description ? `
                <div class="mb-4">
                    <h6>รายละเอียด:</h6>
                    <p>${technique.description}</p>
                </div>
                ` : ''}
                
                ${stepsHtml ? `
                <div class="mb-4">
                    <h6>ขั้นตอนการปฏิบัติ:</h6>
                    ${stepsHtml}
                </div>
                ` : ''}
                
                ${benefitsHtml ? `
                <div class="mb-4">
                    <h6>ประโยชน์:</h6>
                    ${benefitsHtml}
                </div>
                ` : ''}
                
                ${technique.precautions ? `
                <div class="mb-4">
                    <h6>ข้อควรระวัง:</h6>
                    <p>${technique.precautions}</p>
                </div>
                ` : ''}
            </div>
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="card-title">ข้อมูลเทคนิค</h6>
                        <p class="mb-2">
                            <small class="text-muted">หมวดหมู่:</small><br>
                            <span class="badge badge-info">${technique.category_name || technique.category}</span>
                        </p>
                        <p class="mb-2">
                            <small class="text-muted">ระดับความยาก:</small><br>
                            <span class="badge badge-${technique.difficulty_level === 'easy' ? 'success' : (technique.difficulty_level === 'medium' ? 'warning' : 'danger')}">${technique.difficulty_level === 'easy' ? 'ง่าย' : (technique.difficulty_level === 'medium' ? 'ปานกลาง' : 'ยาก')}</span>
                        </p>
                        <p class="mb-2">
                            <small class="text-muted">ระยะเวลา:</small><br>
                            ${technique.duration || 'ไม่ระบุ'}
                        </p>
                        ${technique.frequency ? `
                        <p class="mb-2">
                            <small class="text-muted">ความถี่:</small><br>
                            ${technique.frequency}
                        </p>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;

    $('#techniqueDetailContent').html(html);
}

// เพิ่มในรายการโปรด
function toggleFavorite(techniqueId) {
    // Implementation for favorite functionality
    const $btn = $(`#favorite-text-${techniqueId}`);
    const currentText = $btn.text();
    
    if (currentText === 'เพิ่มในรายการโปรด') {
        $btn.text('ลบจากรายการโปรด');
        $btn.parent().removeClass('btn-outline-success').addClass('btn-success');
    } else {
        $btn.text('เพิ่มในรายการโปรด');
        $btn.parent().removeClass('btn-success').addClass('btn-outline-success');
    }
}

// พิมพ์เทคนิค
function printTechniques() {
    window.print();
}

// แชร์เทคนิค
function shareTechniques() {
    if (navigator.share) {
        navigator.share({
            title: 'เทคนิคการจัดการความเครียด',
            text: 'เรียนรู้เทคนิคการจัดการความเครียดที่มีประสิทธิภาพ',
            url: window.location.href
        });
    } else {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'คัดลอกลิงก์แล้ว',
                text: 'ลิงก์หน้าเทคนิคถูกคัดลอกไปยังคลิปบอร์ดแล้ว',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }
}
</script>

<style>
.technique-card {
    transition: transform 0.2s ease;
}

.technique-card:hover {
    transform: translateY(-2px);
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    font-weight: 600;
}

.badge {
    font-size: 0.875rem;
}

.text-dark {
    color: #343a40 !important;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .btn {
        margin-bottom: 0.5rem;
    }
    
    .technique-card {
        margin-bottom: 1rem;
    }
}

@media print {
    .btn, .card-header, nav, .navbar, .sidebar, #categoryFilter, #difficultyFilter, #searchInput {
        display: none !important;
    }
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
        margin-bottom: 20px !important;
        page-break-inside: avoid;
    }
    .card-body {
        padding: 15px !important;
    }
    body {
        background: white !important;
    }
}
</style>

