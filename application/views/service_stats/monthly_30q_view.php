<!-- Content Wrapper -->
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">
                            <i class="material-icons opacity-10">visibility</i>
                            รายละเอียดข้อมูลรายเดือน (30 ข้อ)
                        </h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    
                    <!-- Header Information -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <h6 class="text-sm font-weight-bold mb-1">หน่วยงาน</h6>
                                            <p class="text-sm mb-0"><?php echo htmlspecialchars($record['department_name']); ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <h6 class="text-sm font-weight-bold mb-1">ช่วงเวลา</h6>
                                            <p class="text-sm mb-0"><?php echo $month_name . ' ' . $year_thai; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <h6 class="text-sm font-weight-bold mb-1">สถานะ</h6>
                                            <?php
                                            $status_class = '';
                                            $status_text = '';
                                            switch ($record['status']) {
                                                case 'draft':
                                                    $status_class = 'bg-gradient-warning';
                                                    $status_text = 'ร่าง';
                                                    break;
                                                case 'submitted':
                                                    $status_class = 'bg-gradient-info';
                                                    $status_text = 'ส่งแล้ว';
                                                    break;
                                                case 'approved':
                                                    $status_class = 'bg-gradient-success';
                                                    $status_text = 'อนุมัติ';
                                                    break;
                                                case 'rejected':
                                                    $status_class = 'bg-gradient-danger';
                                                    $status_text = 'ไม่อนุมัติ';
                                                    break;
                                                default:
                                                    $status_class = 'bg-gradient-secondary';
                                                    $status_text = 'ไม่ระบุ';
                                            }
                                            ?>
                                            <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                        </div>
                                        <div class="col-md-3">
                                            <h6 class="text-sm font-weight-bold mb-1">วันที่บันทึก</h6>
                                            <p class="text-sm mb-0"><?php echo date('d/m/Y H:i', strtotime($record['created_at'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <a href="<?php echo base_url('service_stats/monthly_30q_history'); ?>" class="btn btn-outline-secondary">
                                <i class="material-icons">arrow_back</i>
                                กลับไปหน้าประวัติ
                            </a>
                            <?php if ($record['status'] === 'draft'): ?>
                                <a href="<?php echo base_url('service_stats/monthly_30q?edit=' . $record['id']); ?>" class="btn bg-gradient-warning">
                                    <i class="material-icons">edit</i>
                                    แก้ไขข้อมูล
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Data Display -->
                    <div class="px-4">
                        <?php if (!empty($form_structure['questions'])): ?>
                            <?php
                            // Group questions by main topic
                            $currentGroup = '';
                            $groupCount = 0;
                            
                            foreach ($form_structure['questions'] as $question):
                                $questionNo = $question['no'];
                                $mainNo = preg_replace('/[A-Z]/', '', $questionNo); // Remove letters to get main number
                                
                                // Check if this is a new group
                                if ($mainNo !== $currentGroup):
                                    if ($currentGroup !== ''):
                                        echo '</div></div></div>'; // Close previous group
                                    endif;
                                    
                                    $currentGroup = $mainNo;
                                    $groupCount++;
                                    
                                    // Find the label for this group
                                    $groupLabel = '';
                                    if (!empty($form_structure['labels'])):
                                        foreach ($form_structure['labels'] as $label):
                                            if ($label['no'] == $mainNo):
                                                $groupLabel = $label['question'];
                                                break;
                                            endif;
                                        endforeach;
                                    endif;
                            ?>
                                    <!-- Start new group -->
                                    <div class="card mb-4">
                                        <div class="card-header pb-0">
                                            <h6 class="text-primary">ตัวชี้วัดที่ <?php echo $mainNo; ?></h6>
                                            <?php if ($groupLabel): ?>
                                                <p class="text-sm mb-0"><?php echo htmlspecialchars($groupLabel); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                            <?php endif; ?>
                            
                                <!-- Display question and answer -->
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <h6 class="text-sm font-weight-bold mb-2">
                                            <?php echo $questionNo . '. ' . htmlspecialchars($question['question']); ?>
                                        </h6>
                                        <div class="answer-display">
                                            <?php
                                            $fieldValue = isset($record[$question['field_name']]) ? $record[$question['field_name']] : '';
                                            if ($fieldValue !== '' && $fieldValue !== null):
                                                if ($question['data_type'] === 'INT'):
                                                    echo '<span class="text-lg font-weight-bold text-primary">' . number_format($fieldValue) . '</span>';
                                                elseif ($question['data_type'] === 'DECIMAL'):
                                                    echo '<span class="text-lg font-weight-bold text-primary">' . number_format($fieldValue, 2) . '</span>';
                                                else:
                                                    echo '<span class="text-lg font-weight-bold text-primary">' . htmlspecialchars($fieldValue) . '</span>';
                                                endif;
                                            else:
                                                echo '<span class="text-muted">ไม่มีข้อมูล</span>';
                                            endif;
                                            ?>
                                        </div>
                                        <small class="text-muted">ประเภท: <?php echo $question['data_type']; ?></small>
                                    </div>
                                </div>
                            
                            <?php endforeach; ?>
                            
                            <?php if ($currentGroup !== ''): ?>
                                        </div>
                                    </div>
                                </div> <!-- Close last group -->
                            <?php endif; ?>
                            
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="material-icons">warning</i>
                                ไม่พบโครงสร้างคำถาม
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="row px-4 mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>สรุปข้อมูล</h6>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $totalQuestions = count($form_structure['questions']);
                                    $answeredQuestions = 0;
                                    
                                    foreach ($form_structure['questions'] as $question) {
                                        $fieldValue = isset($record[$question['field_name']]) ? $record[$question['field_name']] : '';
                                        if ($fieldValue !== '' && $fieldValue !== null) {
                                            $answeredQuestions++;
                                        }
                                    }
                                    
                                    $completionPercentage = $totalQuestions > 0 ? round(($answeredQuestions / $totalQuestions) * 100) : 0;
                                    ?>
                                    
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h3 class="font-weight-bold text-primary"><?php echo $totalQuestions; ?></h3>
                                                <p class="text-sm mb-0">คำถามทั้งหมด</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h3 class="font-weight-bold text-success"><?php echo $answeredQuestions; ?></h3>
                                                <p class="text-sm mb-0">ตอบแล้ว</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h3 class="font-weight-bold text-warning"><?php echo ($totalQuestions - $answeredQuestions); ?></h3>
                                                <p class="text-sm mb-0">ยังไม่ตอบ</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h3 class="font-weight-bold text-info"><?php echo $completionPercentage; ?>%</h3>
                                                <p class="text-sm mb-0">ความสมบูรณ์</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Progress Bar -->
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-sm font-weight-bold">ความคืบหน้า</span>
                                            <span class="text-sm"><?php echo $completionPercentage; ?>%</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar <?php echo $completionPercentage < 50 ? 'bg-gradient-danger' : ($completionPercentage < 80 ? 'bg-gradient-warning' : 'bg-gradient-success'); ?>" 
                                                 role="progressbar" style="width: <?php echo $completionPercentage; ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.answer-display {
    min-height: 2rem;
    display: flex;
    align-items: center;
}

.border {
    border: 1px solid #e9ecef !important;
}

.border:hover {
    border-color: #dee2e6 !important;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.progress {
    height: 8px;
    border-radius: 4px;
}

.progress-bar {
    transition: width 0.3s ease;
}

@media (max-width: 768px) {
    .col-md-6 {
        margin-bottom: 1rem;
    }
    
    .text-center h3 {
        font-size: 1.5rem;
    }
}
</style>

