<!-- หน้าแรกระบบแบบประเมิน -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        ระบบแบบประเมิน
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- แบบประเมินภาวะหมดไฟ -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-fire text-danger" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">แบบประเมินภาวะหมดไฟ (Burnout)</h5>
                                    <p class="card-text text-muted">
                                        ประเมินระดับความเหนื่อยล้าและความเครียดจากการทำงาน
                                        เพื่อป้องกันภาวะหมดไฟในการทำงาน
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-info">15 ข้อคำถาม</span>
                                        <span class="badge badge-success">5-10 นาที</span>
                                    </div>
                                    <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-danger btn-lg">
                                        <i class="fas fa-play mr-2"></i>เริ่มทำแบบประเมิน
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- แบบคัดกรองโรคซึมเศร้า -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-brain text-primary" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">แบบคัดกรองโรคซึมเศร้า (PHQ-9)</h5>
                                    <p class="card-text text-muted">
                                        แบบประเมินสำหรับคัดกรองภาวะซึมเศร้า
                                        ตามมาตรฐาน Patient Health Questionnaire-9
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-info">9 ข้อคำถาม</span>
                                        <span class="badge badge-success">3-5 นาที</span>
                                    </div>
                                    <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-primary btn-lg">
                                        <i class="fas fa-play mr-2"></i>เริ่มทำแบบประเมิน
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- แบบประเมินความเครียด -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-brain text-warning" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="card-title">แบบประเมินความเครียด (SPST-20)</h5>
                                    <p class="card-text text-muted">
                                        ประเมินระดับความเครียดที่รับรู้ในช่วง 1 เดือนที่ผ่านมา
                                        พร้อมคำแนะนำการจัดการความเครียด
                                    </p>
                                    <div class="mb-3">
                                        <span class="badge badge-info">20 ข้อคำถาม</span>
                                        <span class="badge badge-success">5-8 นาที</span>
                                    </div>
                                    <a href="<?php echo site_url('assessment/stress'); ?>" class="btn btn-warning btn-lg">
                                        <i class="fas fa-play mr-2"></i>เริ่มทำแบบประเมิน
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- สถิติการประเมิน -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-bar mr-2"></i>
                                ประวัติการประเมินของคุณ
                            </h5>
                            
                            <?php if (!empty($recent_assessments)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>วันที่ประเมิน</th>
                                                <th>ประเภทการประเมิน</th>
                                                <th>คะแนน</th>
                                                <th>ผลการประเมิน</th>
                                               <!--  <th>การดำเนินการ</th>  -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_assessments as $assessment): ?>
                                                <tr>
                                                    <td style="color: #2c3e50; font-weight: 500;">
                                                        <?php echo date('d/m/Y H:i', strtotime($assessment['assessment_date'])); ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($assessment['assessment_type'] === 'burnout'): ?>
                                                            <span class="badge badge-danger"  style="color: #ffffff; font-weight: 600; font-size: 0.85rem;">
                                                                <i class="fas fa-fire mr-1"></i>
                                                                Burnout Assessment
                                                            </span>
                                                        <?php elseif ($assessment['assessment_type'] === 'stress'): ?>
                                                            <span class="badge badge-warning" style="color: #ffffff; font-weight: 600; font-size: 0.85rem;">
                                                                <i class="fas fa-brain mr-1"></i>
                                                                Stress Assessment (SPST-20)
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge badge-primary" style="color: #ffffff; font-weight: 600; font-size: 0.85rem;">
                                                                <i class="fas fa-brain mr-1"></i>
                                                                Depression Screening
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td style="color: #2c3e50; font-weight: 600;">
                                                        <strong><?php echo $assessment['total_score']; ?></strong> คะแนน
                                                    </td>

                                                    <td>
                                                        <?php
                                                        if ($assessment['assessment_type'] === 'burnout') {
                                                            $level_colors = [
                                                                'normal' => 'success',
                                                                'mild' => 'warning',
                                                                'moderate' => 'info',
                                                                'high' => 'danger',
                                                                'severe' => 'dark'
                                                            ];
                                                        } elseif ($assessment['assessment_type'] === 'stress') {
                                                            $level_colors = [
                                                                'low' => 'success',
                                                                'moderate' => 'warning',
                                                                'high' => 'danger'
                                                            ];
                                                        } else {
                                                            $level_colors = [
                                                                'minimal' => 'success',
                                                                'mild' => 'warning',
                                                                'moderate' => 'info',
                                                                'moderately_severe' => 'danger',
                                                                'severe' => 'dark'
                                                            ];
                                                        }
                                                        $color = isset($level_colors[$assessment['result_level']]) ? 
                                                                $level_colors[$assessment['result_level']] : 'secondary';
                                                        ?>
                                                        <span class="badge badge-<?php echo $color; ?>" style="color: #ffffff; font-weight: 600; font-size: 0.85rem;">
                                                            <?php echo htmlspecialchars($assessment['result_text']); ?>
                                                        </span>
                                                    </td>
<!--
                                                    <td>
                                                        <?php if ($assessment['assessment_type'] === 'burnout'): ?>
                                                            <a href="<?php echo site_url('assessment/view_assessment/' . $assessment['id']); ?>" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                                            </a>
                                                        <?php elseif ($assessment['assessment_type'] === 'stress'): ?>
                                                            <a href="<?php echo site_url('assessment/view_stress_assessment/' . $assessment['id']); ?>" 
                                                               class="btn btn-sm btn-outline-warning">
                                                                <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                                            </a>
                                                        <?php else: ?>

                                                            <a href="<?php echo site_url('assessment/depression_history'); ?>" 
                                                               class="btn btn-sm btn-outline-info">
                                                                <i class="fas fa-eye mr-1"></i>ดูรายละเอียด
                                                            </a>

                                                        <?php endif; ?>
                                                    </td>
-->
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <a href="<?php echo site_url('assessment/burnout/history'); ?>" class="btn btn-outline-danger mr-2">
                                        <i class="fas fa-fire mr-2"></i>ประวัติ Burnout
                                    </a>
                                    <a href="<?php echo site_url('assessment/depression_history'); ?>" class="btn btn-outline-primary mr-2">
                                        <i class="fas fa-brain mr-2"></i>ประวัติ Depression
                                    </a>
                                    <a href="<?php echo site_url('assessment/stress_history'); ?>" class="btn btn-outline-warning">
                                        <i class="fas fa-brain mr-2"></i>ประวัติ Stress
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    ยังไม่มีประวัติการประเมิน เริ่มทำแบบประเมินเพื่อติดตามสุขภาพจิตของคุณ
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- คำแนะนำและข้อมูลเพิ่มเติม -->

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.badge {
    font-size: 0.8rem;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.list-unstyled li {
    padding: 0.25rem 0;
}

@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .btn-lg {
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }
}
</style>

