<!-- รายละเอียดผลการประเมินความเครียด -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- ข้อมูลหลักของการประเมิน -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-line mr-2"></i>
                        ผลการประเมินความเครียด (PSS-10)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>ข้อมูลการประเมิน</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>วันที่ประเมิน:</strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($assessment['assessment_date'])); ?> น.</td>
                                </tr>
                                <tr>
                                    <td><strong>ผู้ประเมิน:</strong></td>
                                    <td><?php echo htmlspecialchars($assessment['fname_th'] . ' ' . $assessment['lname_th']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>รหัสการประเมิน:</strong></td>
                                    <td><code>STRESS-<?php echo str_pad($assessment['id'], 6, '0', STR_PAD_LEFT); ?></code></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4 text-center">
                            <?php
                            $level_class = '';
                            $level_icon = '';
                            switch($assessment['result_level']) {
                                case 'low':
                                    $level_class = 'success';
                                    $level_icon = 'fas fa-smile';
                                    break;
                                case 'moderate':
                                    $level_class = 'warning';
                                    $level_icon = 'fas fa-meh';
                                    break;
                                case 'high':
                                    $level_class = 'danger';
                                    $level_icon = 'fas fa-frown';
                                    break;
                                default:
                                    $level_class = 'secondary';
                                    $level_icon = 'fas fa-question';
                            }
                            ?>
                            <div class="display-4 text-<?php echo $level_class; ?> mb-3">
                                <i class="<?php echo $level_icon; ?>"></i>
                            </div>
                            <h3>คะแนนรวม</h3>
                            <h1 class="text-<?php echo $level_class; ?>"><?php echo $assessment['total_score']; ?></h1>
                            <h5 class="text-<?php echo $level_class; ?>"><?php echo $assessment['result_text']; ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- คำอธิบายผลการประเมิน -->
            <?php if (isset($result_detail) && !empty($result_detail['description'])): ?>
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        คำอธิบายผลการประเมิน
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-dark" style="font-size: 1.1rem; line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($result_detail['description'])); ?>
                    </div>
                    
                    <?php if (!empty($result_detail['general_recommendations'])): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6><i class="fas fa-lightbulb mr-2"></i>คำแนะนำทั่วไป</h6>
                        <div class="text-dark">
                            <?php echo nl2br(htmlspecialchars($result_detail['general_recommendations'])); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- คำแนะนำการจัดการความเครียด -->
            <?php if (!empty($recommendations)): ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-hands-helping mr-2"></i>
                        คำแนะนำการจัดการความเครียด
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($recommendations as $recommendation): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <?php if (!empty($recommendation['icon'])): ?>
                                        <i class="<?php echo $recommendation['icon']; ?> mr-2 text-primary"></i>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($recommendation['title']); ?>
                                    </h6>
                                    <p class="card-text"><?php echo htmlspecialchars($recommendation['description']); ?></p>
                                    <small class="text-muted">หมวดหมู่: <?php echo htmlspecialchars($recommendation['category']); ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- เทคนิคการจัดการความเครียด -->
            <?php if (!empty($techniques)): ?>
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools mr-2"></i>
                        เทคนิคการจัดการความเครียดที่แนะนำ
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach (array_slice($techniques, 0, 4) as $technique): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card border-success h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <?php if (!empty($technique['icon'])): ?>
                                        <i class="<?php echo $technique['icon']; ?> mr-2 text-success"></i>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($technique['technique_name']); ?>
                                    </h6>
                                    <p class="card-text"><?php echo htmlspecialchars($technique['short_description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>
                                            <?php echo htmlspecialchars($technique['duration'] ?? 'ไม่ระบุ'); ?>
                                        </small>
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
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?php echo site_url('assessment/stress/techniques'); ?>" class="btn btn-success">
                            <i class="fas fa-eye mr-2"></i>ดูเทคนิคทั้งหมด
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- วิเคราะห์แนวโน้ม -->
            <?php if (isset($trend_analysis) && $trend_analysis['trend'] !== 'insufficient_data'): ?>
            <div class="card mt-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line mr-2"></i>
                        การวิเคราะห์แนวโน้ม
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>แนวโน้มคะแนน</h6>
                            <p class="mb-2">
                                <span class="badge badge-<?php echo $trend_analysis['trend'] === 'increasing' ? 'danger' : ($trend_analysis['trend'] === 'decreasing' ? 'success' : 'warning'); ?> mr-2">
                                    <?php echo $trend_analysis['trend_text']; ?>
                                </span>
                            </p>
                            <?php if (isset($trend_analysis['trend_percentage'])): ?>
                            <p class="text-muted">
                                การเปลี่ยนแปลง: <?php echo $trend_analysis['trend_percentage']; ?>%
                            </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <?php if (isset($trend_analysis['variance'])): ?>
                            <h6>ความเสถียรของคะแนน</h6>
                            <p class="mb-2">
                                <span class="badge badge-<?php echo $trend_analysis['variance']['stability'] === 'stable' ? 'success' : ($trend_analysis['variance']['stability'] === 'moderate' ? 'warning' : 'danger'); ?> mr-2">
                                    <?php echo $trend_analysis['variance']['stability_text']; ?>
                                </span>
                            </p>
                            <p class="text-muted">
                                ค่าเฉลี่ย: <?php echo $trend_analysis['variance']['mean']; ?> คะแนน
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($trend_analysis['recommendation'])): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6><i class="fas fa-lightbulb mr-2"></i>คำแนะนำจากการวิเคราะห์แนวโน้ม</h6>
                        <ul class="mb-0">
                            <?php foreach ($trend_analysis['recommendation'] as $rec): ?>
                            <li><?php echo htmlspecialchars($rec); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- รายละเอียดคำตอบ -->
            <div class="card mt-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list mr-2"></i>
                        รายละเอียดคำตอบ
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="60%">คำถาม</th>
                                    <th width="20%" class="text-center">คำตอบ</th>
                                    <th width="15%" class="text-center">คะแนน</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($questions) && !empty($assessment['answers'])): ?>
                                    <?php 
                                    $answer_labels = ['ไม่เคย', 'เกือบไม่เคย', 'บางครั้ง', 'ค่อนข้างบ่อย', 'บ่อยมาก'];
                                    $reverse_questions = [4, 5, 7, 8]; // คำถามที่ต้องกลับคะแนน
                                    ?>
                                    <?php foreach ($questions as $question): ?>
                                        <?php 
                                        $answer_value = $assessment['answers'][$question['question_number'] - 1];
                                        $is_reverse = in_array($question['question_number'], $reverse_questions);
                                        $actual_score = $is_reverse ? (4 - $answer_value) : $answer_value;
                                        ?>
                                        <tr>
                                            <td class="text-center align-middle">
                                                <strong><?php echo $question['question_number']; ?>.</strong>
                                            </td>
                                            <td class="align-middle">
                                                <?php echo htmlspecialchars($question['question_text']); ?>
                                                <?php if ($is_reverse): ?>
                                                    <br><small class="text-muted">
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                        คำถามเชิงบวก (คะแนนถูกกลับ)
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <span class="badge badge-secondary">
                                                    <?php echo $answer_labels[$answer_value]; ?>
                                                </span>
                                            </td>
                                            <td class="text-center align-middle">
                                                <strong><?php echo $actual_score; ?></strong>
                                                <?php if ($is_reverse): ?>
                                                    <br><small class="text-muted">(<?php echo $answer_value; ?> → <?php echo $actual_score; ?>)</small>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="bg-light">
                                        <td colspan="3" class="text-right"><strong>คะแนนรวม:</strong></td>
                                        <td class="text-center">
                                            <strong class="text-<?php echo $level_class; ?>"><?php echo $assessment['total_score']; ?></strong>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            ไม่พบข้อมูลคำตอบ
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ปุ่มดำเนินการ -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="<?php echo site_url('assessment/stress'); ?>" class="btn btn-warning mr-2">
                                <i class="fas fa-plus mr-2"></i>ทำแบบประเมินใหม่
                            </a>
                            <a href="<?php echo site_url('assessment/stress/history'); ?>" class="btn btn-outline-warning">
                                <i class="fas fa-history mr-2"></i>ดูประวัติการประเมิน
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <button onclick="printResult()" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-print mr-2"></i>พิมพ์ผล
                            </button>
                            <button onclick="shareResult()" class="btn btn-outline-info">
                                <i class="fas fa-share mr-2"></i>แชร์ผล
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function printResult() {
    window.print();
}

function shareResult() {
    if (navigator.share) {
        navigator.share({
            title: 'ผลการประเมินความเครียด',
            text: 'ผลการประเมินความเครียด PSS-10: <?php echo $assessment["result_text"]; ?> (<?php echo $assessment["total_score"]; ?> คะแนน)',
            url: window.location.href
        });
    } else {
        // Fallback สำหรับเบราว์เซอร์ที่ไม่รองรับ Web Share API
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'คัดลอกลิงก์แล้ว',
                text: 'ลิงก์ผลการประเมินถูกคัดลอกไปยังคลิปบอร์ดแล้ว',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }
}

// เพิ่ม CSS สำหรับการพิมพ์
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        @media print {
            .btn, .card-header, nav, .navbar, .sidebar {
                display: none !important;
            }
            .card {
                border: 1px solid #000 !important;
                box-shadow: none !important;
                margin-bottom: 20px !important;
            }
            .card-body {
                padding: 15px !important;
            }
            body {
                background: white !important;
            }
        }
    `;
    document.head.appendChild(style);
});
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    margin-bottom: 1.5rem;
}

.card-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    font-weight: 600;
}

.table th {
    border-top: none;
    font-weight: 600;
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.875rem;
}

.display-4 {
    font-size: 3.5rem;
}

.text-dark {
    color: #343a40 !important;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2.5rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>

