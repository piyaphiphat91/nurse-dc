<!-- ประวัติการประเมินภาวะหมดไฟ พร้อมการวิเคราะห์แนวโน้ม -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-line mr-2"></i>
                        ประวัติการประเมินภาวะหมดไฟ (Burnout) พร้อมการวิเคราะห์แนวโน้ม
                    </h4>
                </div>
                <div class="card-body">
                    <!-- ปุ่มกลับและทำแบบประเมินใหม่ -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <a href="<?php echo site_url('assessment'); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>กลับหน้าแบบประเมิน
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-danger">
                                <i class="fas fa-plus mr-2"></i>ทำแบบประเมินใหม่
                            </a>
                        </div>
                    </div>

                    <?php if (!empty($assessments)): ?>
                        <!-- การวิเคราะห์แนวโน้ม -->
                        <?php if (isset($trend_analysis) && $trend_analysis['trend'] !== 'insufficient_data'): ?>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="mb-0">
                                                <i class="fas fa-analytics mr-2"></i>
                                                การวิเคราะห์แนวโน้มคะแนน
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="trend-icon mb-2">
                                                            <?php
                                                            $trend_icons = [
                                                                'increasing' => '📈',
                                                                'decreasing' => '📉',
                                                                'stable' => '➡️'
                                                            ];
                                                            echo isset($trend_icons[$trend_analysis['trend']]) ? $trend_icons[$trend_analysis['trend']] : '📊';
                                                            ?>
                                                        </div>
                                                        <h6 class="text-primary"><?php echo $trend_analysis['trend_text']; ?></h6>
                                                        <p class="text-muted mb-0">
                                                            เปลี่ยนแปลง <?php echo $trend_analysis['trend_percentage']; ?>%
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="score-change mb-2">
                                                            <?php
                                                            $change = $trend_analysis['score_change'];
                                                            $change_color = $change > 0 ? 'danger' : ($change < 0 ? 'success' : 'secondary');
                                                            $change_icon = $change > 0 ? '⬆️' : ($change < 0 ? '⬇️' : '➡️');
                                                            ?>
                                                            <span class="text-<?php echo $change_color; ?>">
                                                                <?php echo $change_icon; ?> <?php echo abs($change); ?> คะแนน
                                                            </span>
                                                        </div>
                                                        <h6>การเปลี่ยนแปลงล่าสุด</h6>
                                                        <p class="text-muted mb-0">
                                                            จาก <?php echo $trend_analysis['previous_score']; ?> 
                                                            เป็น <?php echo $trend_analysis['latest_score']; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="stability-icon mb-2">
                                                            <?php
                                                            $stability_icons = [
                                                                'stable' => '🟢',
                                                                'moderate' => '🟡',
                                                                'unstable' => '🔴'
                                                            ];
                                                            echo isset($stability_icons[$trend_analysis['variance']['stability']]) ? $stability_icons[$trend_analysis['variance']['stability']] : '⚪';
                                                            ?>
                                                        </div>
                                                        <h6><?php echo $trend_analysis['variance']['stability_text']; ?></h6>
                                                        <p class="text-muted mb-0">
                                                            ค่าเฉลี่ย <?php echo $trend_analysis['variance']['mean']; ?> คะแนน
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="assessment-count mb-2">
                                                            <span class="badge badge-info badge-pill" style="font-size: 1.2rem;">
                                                                <?php echo $trend_analysis['assessment_count']; ?>
                                                            </span>
                                                        </div>
                                                        <h6>จำนวนครั้งที่ประเมิน</h6>
                                                        <p class="text-muted mb-0">ข้อมูลเพียงพอสำหรับวิเคราะห์</p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- คำแนะนำจากการวิเคราะห์แนวโน้ม -->
                                            <?php if (!empty($trend_analysis['recommendation'])): ?>
                                                <div class="mt-3 p-3 bg-light rounded">
                                                    <h6 class="text-primary mb-2">
                                                        <i class="fas fa-lightbulb mr-2"></i>คำแนะนำจากการวิเคราะห์แนวโน้ม
                                                    </h6>
                                                    <ul class="mb-0">
                                                        <?php foreach ($trend_analysis['recommendation'] as $recommendation): ?>
                                                            <li><?php echo $recommendation; ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- สถิติส่วนตัว -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h3 style="color: #1565c0; font-weight: 700;"><?php echo count($assessments); ?></h3>
                                        <p class="mb-0" style="color: #424242; font-weight: 600;">ครั้งที่ประเมิน</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <?php 
                                        $latest_score = !empty($assessments) ? $assessments[0]['total_score'] : 0;
                                        ?>
                                        <h3 class="text-success"><?php echo $latest_score; ?></h3>
                                        <p class="mb-0">คะแนนล่าสุด</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <?php 
                                        $total_scores = array_column($assessments, 'total_score');
                                        $avg_score = !empty($total_scores) ? round(array_sum($total_scores) / count($total_scores), 1) : 0;
                                        ?>
                                        <h3 class="text-warning"><?php echo $avg_score; ?></h3>
                                        <p class="mb-0">คะแนนเฉลี่ย</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <?php 
                                        $latest_date = !empty($assessments) ? date('d/m/Y', strtotime($assessments[0]['assessment_date'])) : '-';
                                        ?>
                                        <h3 class="text-info"><?php echo $latest_date; ?></h3>
                                        <p class="mb-0">ประเมินล่าสุด</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ตารางประวัติการประเมิน -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-table mr-2"></i>
                                            ประวัติการประเมินทั้งหมด
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="20%">วันที่ประเมิน</th>
                                                        <th width="15%">คะแนนรวม</th>
                                                        <th width="30%">ผลการประเมิน</th>
                                                        <th width="15%">ระดับความเสี่ยง</th>
                                                   <!--      <th width="15%">การดำเนินการ</th>    -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($assessments as $index => $assessment): ?>
                                                        <tr>
                                                            <td class="align-middle">
                                                                <strong><?php echo $index + 1; ?></strong>
                                                            </td>
                                                            <td class="align-middle">
                                                                <div>
                                                                    <strong><?php echo date('d/m/Y', strtotime($assessment['assessment_date'])); ?></strong>
                                                                </div>
                                                                <small class="text-muted">
                                                                    <?php echo date('H:i น.', strtotime($assessment['assessment_date'])); ?>
                                                                </small>
                                                            </td>
                                                            <td class="align-middle">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="score-display p-2 rounded" style="
                                                                        background-color: #e8f5e8; 
                                                                        border: 1px solid #c3e6c3;
                                                                        min-width: 80px;
                                                                        text-align: center;
                                                                    ">
                                                                        <div class="score-circle d-inline-flex align-items-center justify-content-center mr-2" style="
                                                                            width: 35px; 
                                                                            height: 35px; 
                                                                            border-radius: 50%; 
                                                                            background: <?php 
                                                                            $score = $assessment['total_score'];
                                                                            if ($score <= 25) echo '#28a745';
                                                                            elseif ($score <= 35) echo '#ffc107';
                                                                            elseif ($score <= 50) echo '#fd7e14';
                                                                            elseif ($score <= 60) echo '#dc3545';
                                                                            else echo '#6f42c1';
                                                                            ?>; 
                                                                            color: white; 
                                                                            font-weight: bold;
                                                                            font-size: 0.9rem;
                                                                        ">
                                                                            <?php echo $assessment['total_score']; ?>
                                                                        </div>
                                                                        <span style="color: #2d5a2d; font-weight: 600;">/ 75</span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="align-middle">
                                                                <?php echo htmlspecialchars($assessment['result_text']); ?>
                                                            </td>
                                                            <td class="align-middle">
                                                                <?php
                                                                $level_colors = [
                                                                    'normal' => ['bg' => '#28a745', 'text' => '#ffffff'],
                                                                    'mild' => ['bg' => '#ffc107', 'text' => '#212529'],
                                                                    'moderate' => ['bg' => '#17a2b8', 'text' => '#ffffff'],
                                                                    'high' => ['bg' => '#dc3545', 'text' => '#ffffff'],
                                                                    'severe' => ['bg' => '#343a40', 'text' => '#ffffff']
                                                                ];
                                                                $color_config = isset($level_colors[$assessment['result_level']]) ? 
                                                                        $level_colors[$assessment['result_level']] : ['bg' => '#6c757d', 'text' => '#ffffff'];
                                                                
                                                                $level_text = [
                                                                    'normal' => 'ปกติ',
                                                                    'mild' => 'เล็กน้อย',
                                                                    'moderate' => 'ปานกลาง',
                                                                    'high' => 'สูง',
                                                                    'severe' => 'รุนแรง'
                                                                ];
                                                                $text = isset($level_text[$assessment['result_level']]) ? 
                                                                       $level_text[$assessment['result_level']] : 'ไม่ระบุ';
                                                                ?>
                                                                <div class="risk-level-display p-2 rounded" style="
                                                                    background-color: #e3f2fd; 
                                                                    border: 1px solid #bbdefb;
                                                                    min-width: 100px;
                                                                    text-align: center;
                                                                ">
                                                                    <span class="badge" style="
                                                                        background-color: <?php echo $color_config['bg']; ?>; 
                                                                        color: <?php echo $color_config['text']; ?>; 
                                                                        font-weight: 600; 
                                                                        font-size: 0.85rem; 
                                                                        padding: 0.5rem 1rem;
                                                                        border-radius: 20px;
                                                                    ">
                                                                        <?php echo $text; ?>
                                                                    </span>
                                                                </div>
                                                            </td>
 <!-- 
                                                            <td class="align-middle text-center">
                                                                <a href="<?php echo site_url('assessment/view_assessment/' . $assessment['id']); ?>" 
                                                                   class="btn btn-sm btn-outline-primary rounded-circle" 
                                                                   title="ดูรายละเอียดการประเมิน"
                                                                   style="width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </td>
-->
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- คำแนะนำการฟื้นฟูสภาพจิตใจ -->
                        <?php if (isset($recovery_recommendations) && !empty($recovery_recommendations)): ?>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card border-<?php echo $recovery_recommendations['color']; ?>">
                                        <div class="card-header bg-<?php echo $recovery_recommendations['color']; ?> text-white">
                                            <h5 class="mb-0">
                                                <?php echo $recovery_recommendations['icon']; ?>
                                                <?php echo $recovery_recommendations['title']; ?>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-muted mb-3">
                                                ตามผลการประเมินล่าสุดของคุณ เราขอแนะนำแนวทางการดูแลสุขภาพจิตดังนี้:
                                            </p>
                                            <div class="row">
                                                <div class="col-12">
                                                    <ul class="list-group list-group-flush">
                                                        <?php foreach ($recovery_recommendations['items'] as $item): ?>
                                                            <li class="list-group-item border-0 px-0">
                                                                <i class="fas fa-check-circle text-<?php echo $recovery_recommendations['color']; ?> mr-2"></i>
                                                                <?php echo $item; ?>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- เทคนิคการฟื้นฟูสภาพจิตใจ -->
                        <?php if (isset($recovery_techniques) && !empty($recovery_techniques)): ?>
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="mb-0">
                                                <i class="fas fa-heart mr-2"></i>
                                                เทคนิคการฟื้นฟูสภาพจิตใจ
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-muted mb-4">
                                                เลือกเทคนิคที่เหมาะสมกับตัวคุณเพื่อช่วยฟื้นฟูสภาพจิตใจและลดภาวะหมดไฟ
                                            </p>
                                            <div class="row">
                                                <?php foreach ($recovery_techniques as $category => $technique): ?>
                                                    <div class="col-md-6 col-lg-3 mb-3">
                                                        <div class="card h-100 border-success">
                                                            <div class="card-body text-center">
                                                                <div class="technique-icon mb-3">
                                                                    <span style="font-size: 3rem;"><?php echo $technique['icon']; ?></span>
                                                                </div>
                                                                <h6 class="card-title text-success">
                                                                    <?php echo $technique['title']; ?>
                                                                </h6>
                                                                <button class="btn btn-outline-success btn-sm" 
                                                                        data-bs-toggle="modal" 
                                                                        data-bs-target="#techniqueModal<?php echo ucfirst($category); ?>">
                                                                    <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <!-- ไม่มีประวัติการประเมิน -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-clipboard-list text-muted" style="font-size: 5rem;"></i>
                            </div>
                            <h4 class="text-muted">ยังไม่มีประวัติการประเมิน</h4>
                            <p class="text-muted mb-4">
                                เริ่มทำแบบประเมินภาวะหมดไฟเพื่อติดตามสุขภาพจิตของคุณ
                            </p>
                            <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-danger btn-lg">
                                <i class="fas fa-play mr-2"></i>เริ่มทำแบบประเมิน
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal สำหรับแสดงรายละเอียดเทคนิคการฟื้นฟู -->
<?php if (isset($recovery_techniques) && !empty($recovery_techniques)): ?>
    <?php foreach ($recovery_techniques as $category => $technique): ?>
        <div class="modal fade" id="techniqueModal<?php echo ucfirst($category); ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <?php echo $technique['icon']; ?> <?php echo $technique['title']; ?>
                        </h5>
<!--
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
-->
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p class="text-muted mb-4">
                                    เทคนิคเหล่านี้สามารถช่วยลดความเครียดและฟื้นฟูสภาพจิตใจได้อย่างมีประสิทธิภาพ
                                </p>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($technique['techniques'] as $item): ?>
                                        <li class="list-group-item border-0 px-0">
                                            <i class="fas fa-leaf text-success mr-2"></i>
                                            <?php echo $item; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- คำแนะนำเพิ่มเติมตามประเภท -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <?php
                            $additional_tips = [
                                'relaxation' => [
                                    'title' => '💡 เคล็ดลับการผ่อนคลาย',
                                    'tips' => [
                                        'ฝึกทำสม่ำเสมอวันละ 10-15 นาที',
                                        'หาสถานที่เงียบและสบาย',
                                        'ปิดโทรศัพท์และอุปกรณ์อิเล็กทรอนิกส์',
                                        'เริ่มจากเทคนิคง่ายๆ ก่อน'
                                    ]
                                ],
                                'physical' => [
                                    'title' => '🏃‍♀️ เคล็ดลับการออกกำลังกาย',
                                    'tips' => [
                                        'เริ่มจากกิจกรรมเบาๆ และเพิ่มความหนักค่อยๆ',
                                        'เลือกกิจกรรมที่ชื่นชอบ',
                                        'ออกกำลังกายกับเพื่อนเพื่อสร้างแรงจูงใจ',
                                        'ตั้งเป้าหมายที่สามารถทำได้จริง'
                                    ]
                                ],
                                'social' => [
                                    'title' => '👥 เคล็ดลับการสร้างความสัมพันธ์',
                                    'tips' => [
                                        'เริ่มจากการพูดคุยกับคนใกล้ชิด',
                                        'เข้าร่วมกิจกรรมที่สนใจ',
                                        'เป็นผู้ฟังที่ดีและให้กำลังใจผู้อื่น',
                                        'สร้างเครือข่ายสนับสนุนที่เข้มแข็ง'
                                    ]
                                ],
                                'lifestyle' => [
                                    'title' => '🌱 เคล็ดลับการปรับเปลี่ยนวิถีชีวิต',
                                    'tips' => [
                                        'เปลี่ยนแปลงทีละเล็กทีละน้อย',
                                        'สร้างกิจวัตรประจำวันที่ดี',
                                        'จดบันทึกความคืบหน้า',
                                        'ให้รางวัลตัวเองเมื่อทำได้ตามเป้าหมาย'
                                    ]
                                ]
                            ];
                            
                            if (isset($additional_tips[$category])):
                            ?>
                                <h6 class="text-success mb-3"><?php echo $additional_tips[$category]['title']; ?></h6>
                                <ul class="mb-0">
                                    <?php foreach ($additional_tips[$category]['tips'] as $tip): ?>
                                        <li class="mb-1"><?php echo $tip; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
<!--
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                        <button type="button" class="btn btn-success" onclick="window.print()">
                            <i class="fas fa-print mr-1"></i>พิมพ์
                        </button>
-->
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<style>
.score-circle {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.badge-pill {
    font-size: 0.8rem;
    padding: 0.5rem 1rem;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.trend-icon {
    font-size: 2rem;
}

.score-change {
    font-size: 1.5rem;
}

.stability-icon {
    font-size: 2rem;
}

.assessment-count {
    font-size: 1.5rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .score-circle {
        width: 30px !important;
        height: 30px !important;
        font-size: 0.8rem;
    }
    
    .trend-icon, .score-change, .stability-icon, .assessment-count {
        font-size: 1.2rem;
    }
}
</style>

<!-- FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
// เพิ่ม JavaScript สำหรับ Modal events
document.addEventListener('DOMContentLoaded', function() {
    // ตรวจสอบว่า Bootstrap Modal พร้อมใช้งาน
    if (typeof bootstrap !== 'undefined') {
        console.log('Bootstrap 5 Modal is ready');
        
        // เพิ่ม event listeners สำหรับ Modal
        var modalElements = document.querySelectorAll('.modal');
        modalElements.forEach(function(modalElement) {
            modalElement.addEventListener('shown.bs.modal', function (event) {
                console.log('Modal opened:', event.target.id);
            });
            
            modalElement.addEventListener('hidden.bs.modal', function (event) {
                console.log('Modal closed:', event.target.id);
            });
        });
        
        // เพิ่ม event listeners สำหรับปุ่ม "ดูรายละเอียด"
        var detailButtons = document.querySelectorAll('[data-bs-toggle="modal"]');
        detailButtons.forEach(function(button) {
            button.addEventListener('click', function(event) {
                var target = this.getAttribute('data-bs-target');
                console.log('Opening modal:', target);
                
                // ตรวจสอบว่า Modal element มีอยู่จริง
                var modalElement = document.querySelector(target);
                if (modalElement) {
                    var modal = new bootstrap.Modal(modalElement);
                    modal.show();
                } else {
                    console.error('Modal element not found:', target);
                }
            });
        });
    } else {
        console.error('Bootstrap is not loaded');
    }
});
</script>

