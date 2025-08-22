<!-- แบบคัดกรองโรคซึมเศร้า (PHQ-9) -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-brain mr-2"></i>
                        <?php echo $page_title; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำการทำแบบประเมิน -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle mr-2"></i>
                            คำแนะนำการทำแบบประเมิน
                        </h6>
                        <p class="mb-2">
                            <strong>PHQ-9 (Patient Health Questionnaire-9)</strong> เป็นแบบประเมินมาตรฐานสำหรับคัดกรองภาวะซึมเศร้า
                        </p>
                        <ul class="mb-0">
                            <li>กรุณาอ่านคำถามแต่ละข้อให้ละเอียด</li>
                            <li>เลือกคำตอบที่ตรงกับความรู้สึกของคุณใน <strong>2 สัปดาห์ที่ผ่านมา</strong></li>
                            <li>ตอบตามความรู้สึกจริงเพื่อผลการประเมินที่แม่นยำ</li>
                            <li>ใช้เวลาประมาณ 3-5 นาที</li>
                        </ul>
                    </div>

                    <!-- ฟอร์มแบบประเมิน -->
                    <form id="depressionForm" method="post" action="<?php echo site_url('assessment/depression_save'); ?>">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-4">
                                    <i class="fas fa-question-circle mr-2"></i>
                                    ใน 2 สัปดาห์ที่ผ่านมา คุณมีปัญหาต่อไปนี้บ่อยแค่ไหน?
                                </h5>
                                
                                <?php $question_number = 1; ?>
                                <?php foreach ($questions as $question_id => $question_text): ?>
                                    <div class="card mb-3 border-left-primary">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <span class="badge badge-primary mr-2"><?php echo $question_number; ?></span>
                                                <?php echo htmlspecialchars($question_text); ?>
                                            </h6>
                                            
                                            <div class="row mt-3">
                                                <?php foreach ($answer_options as $value => $text): ?>
                                                    <div class="col-md-3 col-sm-6 mb-2">
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio" 
                                                                   class="custom-control-input" 
                                                                   id="q<?php echo $question_id; ?>_<?php echo $value; ?>" 
                                                                   name="answers[<?php echo $question_id; ?>]" 
                                                                   value="<?php echo $value; ?>" 
                                                                   required>
                                                            <label class="custom-control-label" 
                                                                   for="q<?php echo $question_id; ?>_<?php echo $value; ?>">
                                                                <span class="badge badge-outline-secondary mr-1"><?php echo $value; ?></span>
                                                                <?php echo htmlspecialchars($text); ?>
                                                            </label>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $question_number++; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="mb-2">ความคืบหน้า</h6>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" 
                                         role="progressbar" 
                                         style="width: 0%" 
                                         id="progressBar">
                                        <span id="progressText">0%</span>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    ตอบแล้ว <span id="answeredCount">0</span> จาก <?php echo count($questions); ?> ข้อ
                                </small>
                            </div>
                        </div>

                        <!-- ปุ่มส่งแบบประเมิน -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                <i class="fas fa-paper-plane mr-2"></i>
                                ส่งแบบประเมิน
                            </button>
                            <a href="<?php echo site_url('assessment'); ?>" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-arrow-left mr-2"></i>
                                กลับหน้าหลัก
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal แสดงผลการประเมิน -->
<div class="modal fade" id="resultModal" tabindex="-1" role="dialog" aria-labelledby="resultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="resultModalLabel">
                    <i class="fas fa-chart-pie mr-2"></i>
                    ผลการประเมินโรคซึมเศร้า
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="score-display mb-3" id="scoreDisplay">
                        <!-- คะแนนจะแสดงที่นี่ -->
                    </div>
                    <div class="result-text" id="resultText">
                        <!-- ผลการประเมินจะแสดงที่นี่ -->
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <h6 class="alert-heading">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        ข้อควรระวัง
                    </h6>
                    <p class="mb-0">
                        ผลการประเมินนี้เป็นเพียงการคัดกรองเบื้องต้นเท่านั้น 
                        หากมีอาการที่น่าเป็นห่วง ควรปรึกษาแพทย์หรือผู้เชี่ยวชาญด้านสุขภาพจิต
                    </p>
                </div>
                
                <div id="recommendationsSection">
                    <!-- คำแนะนำจะแสดงที่นี่ -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>
                    ปิด
                </button>
                <a href="<?php echo site_url('assessment/depression_history'); ?>" class="btn btn-info">
                    <i class="fas fa-history mr-2"></i>
                    ดูประวัติการประเมิน
                </a>
                <a href="<?php echo site_url('assessment'); ?>" class="btn btn-primary">
                    <i class="fas fa-home mr-2"></i>
                    กลับหน้าหลัก
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 4px solid #007bff !important;
}

.custom-control-label {
    cursor: pointer;
    font-weight: 500;
}

.custom-control-input:checked ~ .custom-control-label {
    color: #007bff;
    font-weight: 600;
}

.badge-outline-secondary {
    color: #6c757d;
    border: 1px solid #6c757d;
    background-color: transparent;
}

.score-display {
    font-size: 3rem;
    font-weight: bold;
}

.progress {
    height: 25px;
}

.progress-bar {
    font-weight: 600;
    line-height: 25px;
}

@media (max-width: 768px) {
    .col-md-3 {
        margin-bottom: 10px;
    }
    
    .btn-lg {
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }
    
    .score-display {
        font-size: 2rem;
    }
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    const totalQuestions = <?php echo count($questions); ?>;
    
    // ตรวจสอบความคืบหน้า
    function updateProgress() {
        const answeredCount = $('input[type="radio"]:checked').length;
        const percentage = Math.round((answeredCount / totalQuestions) * 100);
        
        $('#progressBar').css('width', percentage + '%');
        $('#progressText').text(percentage + '%');
        $('#answeredCount').text(answeredCount);
        
        // เปิด/ปิดปุ่มส่ง
        if (answeredCount === totalQuestions) {
            $('#submitBtn').prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary');
        } else {
            $('#submitBtn').prop('disabled', true).removeClass('btn-primary').addClass('btn-secondary');
        }
    }
    
    // เมื่อเลือกคำตอบ
    $('input[type="radio"]').change(function() {
        updateProgress();
    });
    
    // ส่งแบบประเมิน
    $('#depressionForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        // แสดง loading
        Swal.fire({
            title: 'กำลังประมวลผล...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    // แสดงผลการประเมิน
                    showResult(response);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: response.message || 'ไม่สามารถบันทึกข้อมูลได้'
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้'
                });
            }
        });
    });
    
    // แสดงผลการประเมิน
    function showResult(data) {
        // กำหนดสีตามระดับ
        let scoreColor = '#28a745'; // เขียว
        let levelClass = 'success';
        
        if (data.result_level === 'mild') {
            scoreColor = '#ffc107';
            levelClass = 'warning';
        } else if (data.result_level === 'moderate') {
            scoreColor = '#17a2b8';
            levelClass = 'info';
        } else if (data.result_level === 'moderately_severe') {
            scoreColor = '#fd7e14';
            levelClass = 'warning';
        } else if (data.result_level === 'severe') {
            scoreColor = '#dc3545';
            levelClass = 'danger';
        }
        
        // แสดงคะแนน
        $('#scoreDisplay').html(`
            <div style="color: ${scoreColor};">
                ${data.total_score}/27
            </div>
        `);
        
        // แสดงผลการประเมิน
        $('#resultText').html(`
            <span class="badge badge-${levelClass} badge-lg p-3">
                ${data.result_text}
            </span>
        `);
        
        // แสดงคำแนะนำ (ถ้ามี)
        if (data.recommendations) {
            let recommendationsHtml = `
                <div class="alert alert-info">
                    <h6 class="alert-heading">
                        <i class="fas fa-lightbulb mr-2"></i>
                        คำแนะนำ
                    </h6>
                    <ul class="mb-0">
            `;
            
            data.recommendations.forEach(function(recommendation) {
                recommendationsHtml += `<li>${recommendation}</li>`;
            });
            
            recommendationsHtml += `
                    </ul>
                </div>
            `;
            
            $('#recommendationsSection').html(recommendationsHtml);
        }
        
        // แสดง modal
        $('#resultModal').modal({
            backdrop: 'static',
            keyboard: true,
            show: true
        });
        
        // แสดงข้อความสำเร็จและพาไปหน้าสรุปผลการประเมิน
        Swal.fire({
            icon: 'success',
            title: 'บันทึกเรียบร้อย!',
            text: 'ผลการประเมินได้รับการบันทึกแล้ว',
            timer: 2000,
            showConfirmButton: false
        }).then(function() {
            // หลังจากแสดง SweetAlert เสร็จ ให้พาไปหน้าสรุปผลการประเมิน
            setTimeout(function() {
                if (data.assessment_id) {
                    window.location.href = '<?php echo site_url("assessment/view_assessment/"); ?>' + data.assessment_id;
                } else {
                    // ถ้าไม่มี assessment_id ให้ไปหน้าประวัติการประเมิน
                    window.location.href = '<?php echo site_url("assessment/depression_history"); ?>';
                }
            }, 500);
        });
    }
    
    // จัดการ modal events
    $('#resultModal').on('hidden.bs.modal', function () {
        // ล้างข้อมูลใน modal เมื่อปิด
        $('#scoreDisplay').html('');
        $('#resultText').html('');
        $('#recommendationsSection').html('');
    });
    
    // เพิ่มการจัดการปุ่ม ESC
    $(document).keyup(function(e) {
        if (e.keyCode === 27) { // ESC key
            $('#resultModal').modal('hide');
        }
    });
    
    // เพิ่มการจัดการคลิกนอก modal
    $('#resultModal').on('click', function(e) {
        if (e.target === this) {
            $(this).modal('hide');
        }
    });
});
</script>

