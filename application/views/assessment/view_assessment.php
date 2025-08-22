<!-- รายละเอียดการประเมินภาวะหมดไฟ -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-file-alt mr-2"></i>
                        <?php if (isset($assessment_type) && $assessment_type === 'depression'): ?>
                            รายละเอียดการประเมินโรคซึมเศร้า
                        <?php else: ?>
                            รายละเอียดการประเมินภาวะหมดไฟ
                        <?php endif; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- ปุ่มกลับ -->
                    <div class="mb-4">
                        <?php if (isset($assessment_type) && $assessment_type === 'depression'): ?>
                            <a href="<?php echo site_url('assessment/depression_history'); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>กลับประวัติการประเมิน
                            </a>
                        <?php else: ?>
                            <a href="<?php echo site_url('assessment/burnout_history'); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>กลับประวัติการประเมิน
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if ($assessment): ?>
                        <!-- ข้อมูลการประเมิน -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            ข้อมูลการประเมิน
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>ผู้ประเมิน:</strong></td>
                                                <td><?php echo htmlspecialchars($assessment['fname_th'] . ' ' . $assessment['lname_th']); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>วันที่ประเมิน:</strong></td>
                                                <td><?php echo date('d/m/Y H:i น.', strtotime($assessment['assessment_date'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>รหัสการประเมิน:</strong></td>
                                                <td>#<?php echo str_pad($assessment['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-chart-pie mr-2"></i>
                                            ผลการประเมิน
                                        </h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="score-display mb-3" style="
                                            font-size: 3rem; 
                                            font-weight: bold; 
                                            color: <?php 
                                            $score = $assessment['total_score'];
                                            if ($score <= 25) echo '#28a745';
                                            elseif ($score <= 35) echo '#ffc107';
                                            elseif ($score <= 50) echo '#fd7e14';
                                            elseif ($score <= 60) echo '#dc3545';
                                            else echo '#6f42c1';
                                            ?>;
                                        ">
                                            <?php echo $assessment['total_score']; ?>/75
                                        </div>
                                        <div class="result-text">
                                            <?php
                                            $level_colors = [
                                                'normal' => ['bg' => '#e8f5e8', 'text' => '#2d5a2d', 'border' => '#c3e6c3'],
                                                'mild' => ['bg' => '#fff3cd', 'text' => '#856404', 'border' => '#ffeaa7'],
                                                'moderate' => ['bg' => '#d1ecf1', 'text' => '#0c5460', 'border' => '#bee5eb'],
                                                'high' => ['bg' => '#f8d7da', 'text' => '#721c24', 'border' => '#f5c6cb'],
                                                'severe' => ['bg' => '#d6d8db', 'text' => '#383d41', 'border' => '#c6c8ca']
                                            ];
                                            $color_config = isset($level_colors[$assessment['result_level']]) ? 
                                                    $level_colors[$assessment['result_level']] : ['bg' => '#e2e3e5', 'text' => '#383d41', 'border' => '#d6d8db'];
                                            ?>
                                            <div class="result-description p-3 rounded" style="
                                                background-color: <?php echo $color_config['bg']; ?>; 
                                                border: 1px solid <?php echo $color_config['border']; ?>;
                                                color: <?php echo $color_config['text']; ?>;
                                                font-weight: 600;
                                                font-size: 1rem;
                                                text-align: center;
                                                max-width: 300px;
                                                margin: 0 auto;
                                            ">
                                                <?php echo htmlspecialchars($assessment['result_text']); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- คำตอบทั้งหมด -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-list-alt mr-2"></i>
                                    คำตอบทั้งหมด
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%" class="text-center">#</th>
                                                <th width="55%">ข้อคำถาม</th>
                                                <th width="25%" class="text-center">คำตอบ</th>
                                                <th width="15%" class="text-center">คะแนน</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($questions) && !empty($assessment['answers'])): ?>
                                                <?php foreach ($questions as $question): ?>
                                                    <?php 
                                                    $answer_value = isset($assessment['answers'][$question['question_number']]) ? 
                                                                   $assessment['answers'][$question['question_number']] : 0;
                                                    $answer_text = isset($answer_options[$answer_value]) ? 
                                                                  $answer_options[$answer_value] : 'ไม่ได้ตอบ';
                                                    ?>
                                                    <tr>
                                                        <td class="text-center align-middle">
                                                            <strong><?php echo $question['question_number']; ?>.</strong>
                                                        </td>
                                                        <td class="align-middle">
                                                            <?php echo htmlspecialchars($question['question_text']); ?>
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <span class="badge p-2" style="
                                                                <?php 
                                                                if ($answer_value == 1) echo 'background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;';
                                                                elseif ($answer_value == 2) echo 'background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb;';
                                                                elseif ($answer_value == 3) echo 'background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7;';
                                                                elseif ($answer_value == 4) echo 'background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;';
                                                                elseif ($answer_value == 5) echo 'background-color: #d6d8db; color: #383d41; border: 1px solid #c6c8ca;';
                                                                else echo 'background-color: #e2e3e5; color: #383d41; border: 1px solid #d6d8db;';
                                                                ?>
                                                                font-weight: 600;
                                                                font-size: 0.85rem;
                                                                min-width: 120px;
                                                                display: inline-block;
                                                            ">
                                                                <?php echo htmlspecialchars($answer_text); ?>
                                                            </span>
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <strong class="text-<?php 
                                                            if ($answer_value <= 2) echo 'success';
                                                            elseif ($answer_value == 3) echo 'warning';
                                                            else echo 'danger';
                                                            ?>">
                                                                <?php echo $answer_value; ?>
                                                            </strong>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">
                                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                                        ไม่พบข้อมูลคำตอบ
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <tfoot class="thead-dark">
                                            <tr>
                                                <th colspan="3" class="text-right">คะแนนรวม:</th>
                                                <th class="text-center">
                                                    <strong style="font-size: 1.2rem;">
                                                        <?php echo $assessment['total_score']; ?>
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- คำแนะนำ -->
                        <div class="mt-4">
                            <?php
                            // กำหนดสีตาม result_level
                            $alert_color = 'info'; // default
                            switch($assessment['result_level']) {
                                case 'normal':
                                    $alert_color = 'success';
                                    break;
                                case 'mild':
                                    $alert_color = 'warning';
                                    break;
                                case 'moderate':
                                    $alert_color = 'info';
                                    break;
                                case 'high':
                                    $alert_color = 'danger';
                                    break;
                                case 'severe':
                                    $alert_color = 'dark';
                                    break;
                                // สำหรับ Depression levels
                                case 'none':
                                    $alert_color = 'success';
                                    break;
                                case 'minimal':
                                    $alert_color = 'warning';
                                    break;
                                case 'moderately_severe':
                                    $alert_color = 'warning';
                                    break;
                                default:
                                    $alert_color = 'info';
                            }
                            ?>
                            <div class="alert alert-<?php echo $alert_color; ?>">
                                <h5>
                                    <i class="fas fa-lightbulb mr-2"></i>
                                    คำแนะนำตามผลการประเมิน
                                </h5>
                                <p class="mb-0" style="color: #333; font-weight: 500;">
                                    <?php
                                    if (isset($assessment_type) && $assessment_type === 'depression') {
                                        // คำแนะนำสำหรับ Depression
                                        switch($assessment['result_level']) {
                                            case 'none':
                                                echo 'ยินดีด้วย! ท่านไม่มีภาวะซึมเศร้า ควรรักษาสุขภาพจิตที่ดีต่อไป โดยการออกกำลังกาย พักผ่อนเพียงพอ และมีกิจกรรมที่สร้างความสุข';
                                                break;
                                            case 'minimal':
                                                echo 'ท่านมีอาการซึมเศร้าเล็กน้อย ควรดูแลตนเองโดยการออกกำลังกาย พบปะเพื่อนฝูง และทำกิจกรรมที่ชื่นชอบ หากอาการไม่ดีขึ้นควรปรึกษาผู้เชี่ยวชาญ';
                                                break;
                                            case 'mild':
                                                echo 'ท่านมีอาการซึมเศร้าระดับเล็กน้อย ควรปรึกษาแพทย์หรือนักจิตวิทยา เพื่อรับคำแนะนำและการดูแลที่เหมาะสม';
                                                break;
                                            case 'moderate':
                                                echo 'ท่านมีอาการซึมเศร้าระดับปานกลาง ควรพบแพทย์เพื่อรับการประเมินและการรักษาที่เหมาะสม อย่าปล่อยให้อาการแย่ลง';
                                                break;
                                            case 'moderately_severe':
                                                echo 'ท่านมีอาการซึมเศร้าระดับค่อนข้างรุนแรง จำเป็นต้องพบแพทย์โดยเร็วเพื่อรับการรักษา และควรมีผู้ใกล้ชิดคอยดูแลและให้กำลังใจ';
                                                break;
                                            case 'severe':
                                                echo 'ท่านมีอาการซึมเศร้าระดับรุนแรง ต้องพบแพทย์ทันทีเพื่อรับการรักษา และควรมีผู้ดูแลอย่างใกล้ชิด หากมีความคิดทำร้ายตัวเองให้ติดต่อหมายเลขฉุกเฉิน';
                                                break;
                                            default:
                                                echo 'ควรปรึกษาผู้เชี่ยวชาญเพื่อรับคำแนะนำที่เหมาะสมกับสภาวะของท่าน';
                                        }
                                    } else {
                                        // คำแนะนำสำหรับ Burnout (เดิม)
                                        switch($assessment['result_level']) {
                                            case 'normal':
                                                echo 'ยินดีด้วย! ท่านไม่มีอาการของภาวะหมดไฟจากการทำงาน ควรรักษาสมดุลระหว่างการทำงานและการพักผ่อนต่อไป';
                                                break;
                                            case 'mild':
                                                echo 'ท่านมีอาการของภาวะหมดไฟเล็กน้อย ควรหาเวลาพักผ่อนเพิ่มขึ้น และจัดการความเครียดให้ดีขึ้น';
                                                break;
                                            case 'moderate':
                                                echo 'ท่านมีความเสี่ยงที่จะเกิดภาวะหมดไฟ ควรปรับลดภาระงาน หาเวลาพักผ่อน และปรึกษาผู้เชี่ยวชาญ';
                                                break;
                                            case 'high':
                                                echo 'ท่านมีภาวะหมดไฟระดับสูง ควรพักงานชั่วคราว และปรึกษาแพทย์หรือนักจิตวิทยาเพื่อรับการดูแลรักษา';
                                                break;
                                            case 'severe':
                                                echo 'ท่านมีภาวะหมดไฟระดับรุนแรง จำเป็นต้องหยุดพักและรับการรักษาจากผู้เชี่ยวชาญทันที';
                                                break;
                                            default:
                                                echo 'ควรปรึกษาผู้เชี่ยวชาญเพื่อรับคำแนะนำที่เหมาะสมกับสภาวะของท่าน';
                                        }
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>

                        <!-- ปุ่มดำเนินการ -->
                        <div class="mt-4 text-center">
                            <?php if (isset($assessment_type) && $assessment_type === 'depression'): ?>
                                <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-primary mr-2">
                                    <i class="fas fa-redo mr-2"></i>ทำแบบประเมินใหม่
                                </a>
                                <a href="<?php echo site_url('assessment/depression_history'); ?>" class="btn btn-info">
                                    <i class="fas fa-history mr-2"></i>ดูประวัติทั้งหมด
                                </a>
                            <?php else: ?>
                                <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-danger mr-2">
                                    <i class="fas fa-redo mr-2"></i>ทำแบบประเมินใหม่
                                </a>
                                <a href="<?php echo site_url('assessment/burnout_history'); ?>" class="btn btn-info">
                                    <i class="fas fa-history mr-2"></i>ดูประวัติทั้งหมด
                                </a>
                            <?php endif; ?>
                        </div>

                    <?php else: ?>
                        <!-- ไม่พบข้อมูล -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 5rem;"></i>
                            </div>
                            <h4 class="text-muted">ไม่พบข้อมูลการประเมิน</h4>
                            <p class="text-muted mb-4">
                                ข้อมูลการประเมินที่ท่านต้องการดูอาจถูกลบหรือไม่มีสิทธิ์เข้าถึง
                            </p>
                            <a href="<?php echo site_url('assessment/burnout/history'); ?>" class="btn btn-primary">
                                <i class="fas fa-arrow-left mr-2"></i>กลับประวัติการประเมิน
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.badge-lg {
    font-size: 1rem;
    padding: 0.75rem 1.5rem;
}

.score-display {
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.table th, .table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .score-display {
        font-size: 2rem !important;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 1rem;
    }
}
</style>

