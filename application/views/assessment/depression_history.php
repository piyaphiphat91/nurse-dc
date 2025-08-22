<!-- ประวัติการประเมินโรคซึมเศร้า -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-brain mr-2"></i>
                        ประวัติการประเมินโรคซึมเศร้า (PHQ-9)
                    </h4>
                </div>
                <div class="card-body">
                    <!-- สรุปข้อมูลการประเมิน -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h3 class="mb-1" style="color: #2c3e50; font-weight: 700;"><?php echo count($assessments); ?></h3>
                                    <p class="mb-0">จำนวนครั้งที่ประเมิน</p>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($assessments)): ?>
                            <?php 
                            $latest_assessment = $assessments[0];
                            $level_colors = [
                                'minimal' => 'success',
                                'mild' => 'warning', 
                                'moderate' => 'info',
                                'moderately_severe' => 'danger',
                                'severe' => 'dark'
                            ];
                            $latest_color = isset($level_colors[$latest_assessment['result_level']]) ? 
                                           $level_colors[$latest_assessment['result_level']] : 'secondary';
                            ?>
                            
                            <div class="col-md-3 col-sm-6 mb-3">
                                <div class="card bg-<?php echo $latest_color; ?> text-white">
                                    <div class="card-body text-center">
                                        <h3 class="mb-1"><?php echo $latest_assessment['total_score']; ?>/27</h3>
                                        <p class="mb-0">คะแนนล่าสุด</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 col-sm-12 mb-3">
                                <div class="card" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                                    <div class="card-body">
                                        <h6 class="card-title" style="color: #2c3e50; font-weight: 600;">ผลการประเมินล่าสุด</h6>
                                        <span class="badge badge-<?php echo $latest_color; ?> badge-lg" style="background-color: #e3f2fd; color: #2c3e50; font-weight: 600; padding: 8px 16px; border-radius: 20px; border: 1px solid #bbdefb;">
                                            <?php echo htmlspecialchars($latest_assessment['result_text']); ?>
                                        </span>
                                        <p class="text-muted mt-2 mb-0" style="color: #2c3e50 !important; font-weight: 500;">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($latest_assessment['assessment_date'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- การวิเคราะห์ข้อมูลภาพรวม -->
                    <?php if (!empty($analysis)): ?>
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border-info">
                                    <div class="card-header bg-light">
                                        <h5 class="card-title mb-0" style="color: #2c3e50; font-weight: 600;">
                                            <i class="fas fa-chart-line mr-2 text-info"></i>
                                            การวิเคราะห์ข้อมูลภาพรวม
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <div class="text-center p-3 border rounded" style="background-color: #e8f5e8;">
                                                    <h4 class="text-success mb-1"><?php echo $analysis['average_score']; ?></h4>
                                                    <small class="text-muted">คะแนนเฉลี่ย</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <div class="text-center p-3 border rounded" style="background-color: #fff3cd;">
                                                    <h4 class="text-warning mb-1"><?php echo $analysis['days_span']; ?></h4>
                                                    <small class="text-muted">วันที่ติดตาม</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <div class="text-center p-3 border rounded" style="background-color: #d1ecf1;">
                                                    <h4 class="text-info mb-1">
                                                        <?php 
                                                        $trend_icons = [
                                                            'increasing' => '📈',
                                                            'decreasing' => '📉', 
                                                            'stable' => '➡️'
                                                        ];
                                                        echo isset($trend_icons[$analysis['trend']]) ? $trend_icons[$analysis['trend']] : '📊';
                                                        ?>
                                                    </h4>
                                                    <small class="text-muted">
                                                        <?php 
                                                        $trend_text = [
                                                            'increasing' => 'แย่ลง',
                                                            'decreasing' => 'ดีขึ้น',
                                                            'stable' => 'คงที่'
                                                        ];
                                                        echo isset($trend_text[$analysis['trend']]) ? $trend_text[$analysis['trend']] : 'ไม่ระบุ';
                                                        ?>
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mb-3">
                                                <div class="text-center p-3 border rounded" style="background-color: #f8d7da;">
                                                    <h4 class="mb-1" style="color: <?php echo $analysis['improvement_rate'] >= 0 ? '#28a745' : '#dc3545'; ?>">
                                                        <?php echo $analysis['improvement_rate']; ?>%
                                                    </h4>
                                                    <small class="text-muted">อัตราการปรับปรุง</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- สรุปการวิเคราะห์ -->
                                        <div class="mt-3 p-3 bg-light rounded">
                                            <h6 style="color: #2c3e50; font-weight: 600;">
                                                <i class="fas fa-lightbulb mr-2 text-warning"></i>
                                                สรุปการวิเคราะห์
                                            </h6>
                                            <p class="mb-2" style="color: #2c3e50;">
                                                จากการประเมิน <strong><?php echo $analysis['total_assessments']; ?> ครั้ง</strong> 
                                                ในช่วง <strong><?php echo $analysis['days_span']; ?> วัน</strong> 
                                                คะแนนเฉลี่ยของคุณอยู่ที่ <strong><?php echo $analysis['average_score']; ?> คะแนน</strong>
                                            </p>
                                            <p class="mb-0" style="color: #2c3e50;">
                                                แนวโน้มการเปลี่ยนแปลง: 
                                                <span class="badge badge-<?php echo $analysis['trend'] == 'decreasing' ? 'success' : ($analysis['trend'] == 'increasing' ? 'danger' : 'secondary'); ?>">
                                                    <?php echo isset($trend_text[$analysis['trend']]) ? $trend_text[$analysis['trend']] : 'ไม่ระบุ'; ?>
                                                </span>
                                                <?php if ($analysis['improvement_rate'] != 0): ?>
                                                    อัตราการปรับปรุง: 
                                                    <span class="badge badge-<?php echo $analysis['improvement_rate'] >= 0 ? 'success' : 'danger'; ?>">
                                                        <?php echo $analysis['improvement_rate']; ?>%
                                                    </span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- คำแนะนำการปฏิบัติตัว -->
                    <?php if (!empty($recommendations)): ?>
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border-success">
                                    <div class="card-header bg-light">
                                        <h5 class="card-title mb-0" style="color: #2c3e50; font-weight: 600;">
                                            <i class="fas fa-heart mr-2 text-success"></i>
                                            คำแนะนำการปฏิบัติตัวให้เหมาะสม
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <?php foreach ($recommendations as $index => $recommendation): ?>
                                                <div class="col-md-6 mb-3">
                                                    <div class="d-flex align-items-start">
                                                        <div class="flex-shrink-0">
                                                            <span>
                                                                <?php echo $index + 1; ?><?php echo ". "; ?>
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ml-3">
                                                            <p class="mb-0" style="color: #2c3e50; font-weight: 500;">
                                                                <?php echo htmlspecialchars($recommendation); ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        
                                        <div class="mt-3 p-3 bg-success text-white rounded">
                                            <h6 class="mb-2">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                ข้อควรจำ
                                            </h6>
                                            <p class="mb-0">
                                                หากมีอาการรุนแรงหรือมีความคิดทำร้ายตัวเอง กรุณาติดต่อแพทย์หรือสายด่วนสุขภาพจิต 1323 ทันที
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history mr-2"></i>
                    ประวัติการประเมิน
                </h5>
            </div>
            <div class="card-body">
                <!-- ตารางประวัติการประเมิน -->
                <?php if (!empty($assessments)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ลำดับ</th>
                                        <th>วันที่ประเมิน</th>
                                        <th>คะแนนรวม</th>
                                        <th>ระดับความรุนแรง</th>
                                    <!--    <th>การดำเนินการ</th>   -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach ($assessments as $assessment): ?>
                                        <?php
                                        $level_colors = [
                                            'minimal' => 'success',
                                            'mild' => 'warning',
                                            'moderate' => 'info', 
                                            'moderately_severe' => 'danger',
                                            'severe' => 'dark'
                                        ];
                                        $color = isset($level_colors[$assessment['result_level']]) ? 
                                                $level_colors[$assessment['result_level']] : 'secondary';
                                        ?>
                                        <tr>
                                            <td style="color: #2c3e50; font-weight: 600;">
                                                <?php echo $counter; ?>
                                            </td>
                                            <td style="color: #2c3e50; font-weight: 500;">
                                                <?php echo date('d/m/Y H:i', strtotime($assessment['assessment_date'])); ?>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: #e8f5e8; color: #2c3e50; font-weight: 600; padding: 8px 12px; border-radius: 20px; border: 1px solid #c3e6cb;">
                                                    <?php echo $assessment['total_score']; ?>/27
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: #e3f2fd; color: #2c3e50; font-weight: 600; padding: 8px 12px; border-radius: 20px; border: 1px solid #bbdefb; min-width: 120px; text-align: center;">
                                                    <?php echo htmlspecialchars($assessment['result_text']); ?>
                                                </span>
                                            </td>
<!-- 
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary rounded-circle" 
                                                        style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;"
                                                        onclick="viewAssessmentDetail(<?php echo $assessment['id']; ?>)"
                                                        title="ดูรายละเอียดการประเมิน">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </td>
-->
                                        </tr>
                                        <?php $counter++; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- ปุ่มกลับและทำแบบประเมินใหม่ -->
                        <div class="text-center mt-4">
                            <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-primary btn-lg mr-2">
                                <i class="fas fa-plus mr-2"></i>
                                ทำแบบประเมินใหม่
                            </a>
                            <a href="<?php echo site_url('assessment'); ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left mr-2"></i>
                                กลับหน้าหลัก
                            </a>
                        </div>
                        
                    <?php else: ?>
                        <!-- ไม่มีประวัติการประเมิน -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-brain text-muted" style="font-size: 5rem;"></i>
                            </div>
                            <h5 class="text-muted mb-3">ยังไม่มีประวัติการประเมินโรคซึมเศร้า</h5>
                            <p class="text-muted mb-4">
                                เริ่มทำแบบประเมินเพื่อติดตามสุขภาพจิตของคุณ
                            </p>
                            <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-play mr-2"></i>
                                เริ่มทำแบบประเมิน
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal แสดงรายละเอียดการประเมิน -->
<div class="modal fade" id="assessmentDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    รายละเอียดการประเมินโรคซึมเศร้า
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="assessmentDetailContent">
                <!-- เนื้อหาจะถูกโหลดด้วย AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<style>
.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #2c3e50;
}

.table td {
    vertical-align: middle;
}

@media (max-width: 768px) {
    .btn-lg {
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function viewAssessmentDetail(assessmentId) {
    // แสดง loading
    $('#assessmentDetailContent').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">กำลังโหลด...</span>
            </div>
            <p class="mt-2">กำลังโหลดข้อมูล...</p>
        </div>
    `);
    
    $('#assessmentDetailModal').modal('show');
    
    // โหลดข้อมูลรายละเอียดด้วย AJAX
    $.ajax({
        url: '<?php echo site_url("assessment/view_assessment"); ?>/' + assessmentId,
        type: 'GET',
        dataType: 'html',
        success: function(response) {
            $('#assessmentDetailContent').html(response);
        },
        error: function(xhr, status, error) {
            $('#assessmentDetailContent').html(`
                <div class="alert alert-danger">
                    <h6 class="alert-heading">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        เกิดข้อผิดพลาด
                    </h6>
                    <p class="mb-0">
                        ไม่สามารถโหลดข้อมูลได้ กรุณาลองใหม่อีกครั้ง
                    </p>
                </div>
            `);
        }
    });
}

$(document).ready(function() {
    // เพิ่ม tooltip สำหรับปุ่มต่างๆ
    $('[title]').tooltip();
    
    // เพิ่ม animation สำหรับ cards
    $('.card').hover(
        function() {
            $(this).addClass('shadow-lg').css('transform', 'translateY(-2px)');
        },
        function() {
            $(this).removeClass('shadow-lg').css('transform', 'translateY(0)');
        }
    );
});
</script>

