<!-- แบบประเมินภาวะหมดไฟ (Burnout) -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-clipboard-check mr-2"></i>
                        แบบประเมินภาวะหมดไฟ (Burnout) ในการทำงาน
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำ -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle mr-2"></i>คำแนะนำในการทำแบบประเมิน</h5>
                        <p class="mb-2">โปรดอ่านข้อความแต่ละข้อและเลือกคำตอบที่ตรงกับความรู้สึกของท่านมากที่สุด</p>
                        <p class="mb-0">แบบประเมินนี้มี <strong>15 ข้อคำถาม</strong> กรุณาตอบให้ครบทุกข้อ</p>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- ฟอร์มแบบประเมิน -->
                    <form id="burnoutAssessmentForm" method="post" action="<?php echo site_url('assessment/burnout/save'); ?>">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="5%" class="text-center">#</th>
                                        <th width="55%">ข้อคำถาม</th>
                                        <th width="40%" class="text-center">ความถี่ในการเกิดขึ้น</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($questions)): ?>
                                        <?php foreach ($questions as $question): ?>
                                            <tr>
                                                <td class="text-center align-middle">
                                                    <strong><?php echo $question['question_number']; ?>.</strong>
                                                </td>
                                                <td class="align-middle">
                                                    <?php echo htmlspecialchars($question['question_text']); ?>
                                                </td>
                                                <td class="text-center">
                                                    <select name="answers[<?php echo $question['question_number']; ?>]" 
                                                            class="form-control form-control-sm answer-select" 
                                                            required>
                                                        <option value="">ไม่ได้เลือก</option>
                                                        <?php foreach ($answer_options as $value => $text): ?>
                                                            <option value="<?php echo $value; ?>">
                                                                <?php echo htmlspecialchars($text); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                ไม่พบข้อมูลคำถาม
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- ปุ่มส่งแบบประเมิน -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="progress" style="height: 25px;">
                                    <div id="progressBar" class="progress-bar bg-success" role="progressbar" 
                                         style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <span id="progressText">0/15 ข้อ</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-secondary mr-2" onclick="resetForm()">
                                    <i class="fas fa-undo mr-2"></i>รีเซ็ต
                                </button>
                                <button type="submit" class="btn btn-success" id="submitBtn" disabled>
                                    <i class="fas fa-paper-plane mr-2"></i>บันทึกผลการประเมิน
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- ลิงก์ประวัติการประเมิน -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="<?php echo site_url('assessment/burnout/history'); ?>" class="btn btn-outline-info">
                                    <i class="fas fa-history mr-2"></i>ดูประวัติการประเมิน
                                </a>
                            </div>
                            <?php if ($this->session->userdata('role') === 'admin'): ?>
                                 
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal แสดงผลการประเมิน -->
<div class="modal fade" id="resultModal" tabindex="-1" role="dialog" aria-labelledby="resultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader">
                <h5 class="modal-title" id="resultModalLabel">
                    <i class="fas fa-chart-pie mr-2"></i>ผลการประเมินภาวะหมดไฟ
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- ผลการประเมินจะแสดงที่นี่ -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>ปิด
                </button>
                <a href="<?php echo site_url('assessment/burnout/history'); ?>" class="btn btn-info">
                    <i class="fas fa-history mr-2"></i>ดูประวัติการประเมิน
                </a>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Custom CSS สำหรับแบบประเมิน */
.answer-select {
    min-width: 200px;
}

.table th {
    vertical-align: middle;
}

.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
    transition: width 0.3s ease;
}

#progressText {
    font-weight: bold;
    line-height: 25px;
}

.modal-header.bg-success {
    background-color: #28a745 !important;
    color: white;
}

.modal-header.bg-warning {
    background-color: #ffc107 !important;
    color: #212529;
}

.modal-header.bg-danger {
    background-color: #dc3545 !important;
    color: white;
}

.modal-header.bg-info {
    background-color: #17a2b8 !important;
    color: white;
}

.result-card {
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.score-display {
    font-size: 3rem;
    font-weight: bold;
}

.result-text {
    font-size: 1.2rem;
    font-weight: 500;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .answer-select {
        min-width: 150px;
    }
    
    .score-display {
        font-size: 2rem;
    }
}
</style>

<script>
$(document).ready(function() {
    // ตรวจสอบความคืบหน้าการตอบคำถาม
    function updateProgress() {
        const totalQuestions = $('.answer-select').length;
        const answeredQuestions = $('.answer-select').filter(function() {
            return $(this).val() !== '';
        }).length;
        
        const percentage = (answeredQuestions / totalQuestions) * 100;
        
        $('#progressBar').css('width', percentage + '%');
        $('#progressBar').attr('aria-valuenow', percentage);
        $('#progressText').text(answeredQuestions + '/' + totalQuestions + ' ข้อ');
        
        // เปิด/ปิดปุ่มส่ง
        if (answeredQuestions === totalQuestions) {
            $('#submitBtn').prop('disabled', false);
            $('#progressBar').removeClass('bg-warning').addClass('bg-success');
        } else {
            $('#submitBtn').prop('disabled', true);
            $('#progressBar').removeClass('bg-success').addClass('bg-warning');
        }
    }
    
    // เมื่อเลือกคำตอบ
    $('.answer-select').on('change', function() {
        updateProgress();
    });
    
    // ส่งแบบประเมิน
    $('#burnoutAssessmentForm').on('submit', function(e) {
        e.preventDefault();
        
        // ตรวจสอบว่าตอบครบทุกข้อ
        const unanswered = $('.answer-select').filter(function() {
            return $(this).val() === '';
        });
        
        if (unanswered.length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'กรุณาตอบคำถามให้ครบ',
                text: 'ยังมีคำถามที่ยังไม่ได้ตอบ ' + unanswered.length + ' ข้อ',
                confirmButtonText: 'ตกลง'
            });
            return;
        }
        
        // แสดง loading
        Swal.fire({
            title: 'กำลังประมวลผล...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // ส่งข้อมูล
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    showResultModal(response);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: response.message || 'ไม่สามารถบันทึกข้อมูลได้',
                        confirmButtonText: 'ตกลง'
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                    confirmButtonText: 'ตกลง'
                });
            }
        });
    });
    
    // แสดงผลการประเมินใน Modal
    function showResultModal(result) {
        let headerClass = 'bg-info';
        let iconClass = 'fas fa-info-circle';
        
        // กำหนดสีตามระดับความเสี่ยง
        switch(result.result_level) {
            case 'normal':
                headerClass = 'bg-success';
                iconClass = 'fas fa-check-circle';
                break;
            case 'mild':
                headerClass = 'bg-warning';
                iconClass = 'fas fa-exclamation-triangle';
                break;
            case 'moderate':
                headerClass = 'bg-info';
                iconClass = 'fas fa-info-circle';
                break;
            case 'high':
                headerClass = 'bg-danger';
                iconClass = 'fas fa-exclamation-triangle';
                break;
            case 'severe':
                headerClass = 'bg-danger';
                iconClass = 'fas fa-skull-crossbones';
                break;
        }
        
        $('#modalHeader').removeClass().addClass('modal-header ' + headerClass);
        
        const modalContent = `
            <div class="text-center">
                <div class="result-card p-4 mb-4" style="background: linear-gradient(135deg, ${result.color_code}20, ${result.color_code}10);">
                    <div class="score-display" style="color: ${result.color_code};">
                        ${result.total_score}
                    </div>
                    <div class="text-muted">คะแนนรวม</div>
                </div>
                
                <div class="result-text mb-3" style="color: ${result.color_code};">
                    <i class="${iconClass} mr-2"></i>
                    ${result.result_text}
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title">วันที่ประเมิน</h6>
                                <p class="card-text">${result.assessment_date}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title">ระดับความเสี่ยง</h6>
                                <p class="card-text">${result.result_level.toUpperCase()}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-lightbulb mr-2"></i>คำแนะนำ</h6>
                    <p class="mb-0">
                        ${getRecommendation(result.result_level)}
                    </p>
                </div>
            </div>
        `;
        
        $('#modalBody').html(modalContent);
        $('#resultModal').modal('show');
        
        // รีเซ็ตฟอร์มหลังแสดงผล
        setTimeout(function() {
            resetForm();
        }, 1000);
    }
    
    // คำแนะนำตามระดับความเสี่ยง
    function getRecommendation(level) {
        switch(level) {
            case 'normal':
                return 'ยินดีด้วย! ท่านไม่มีอาการของภาวะหมดไฟจากการทำงาน ควรรักษาสมดุลระหว่างการทำงานและการพักผ่อนต่อไป';
            case 'mild':
                return 'ท่านมีอาการของภาวะหมดไฟเล็กน้อย ควรหาเวลาพักผ่อนเพิ่มขึ้น และจัดการความเครียดให้ดีขึ้น';
            case 'moderate':
                return 'ท่านมีความเสี่ยงที่จะเกิดภาวะหมดไฟ ควรปรับลดภาระงาน หาเวลาพักผ่อน และปรึกษาผู้เชี่ยวชาญ';
            case 'high':
                return 'ท่านมีความเสี่ยงสูงต่อภาวะหมดไฟ ควรปรึกษาแพทย์หรือนักจิตวิทยา และพิจารณาลาพักผ่อน';
            case 'severe':
                return 'ท่านมีความเสี่ยงรุนแรงต่อภาวะหมดไฟ ควรปรึกษาแพทย์โดยด่วน และหยุดพักจากการทำงานชั่วคราว';
            default:
                return 'ควรปรึกษาผู้เชี่ยวชาญเพื่อรับคำแนะนำที่เหมาะสม';
        }
    }
    
    // เริ่มต้นตรวจสอบความคืบหน้า
    updateProgress();
});

// รีเซ็ตฟอร์ม
function resetForm() {
    $('#burnoutAssessmentForm')[0].reset();
    $('.answer-select').val('');
    $('#progressBar').css('width', '0%');
    $('#progressBar').attr('aria-valuenow', 0);
    $('#progressText').text('0/15 ข้อ');
    $('#submitBtn').prop('disabled', true);
    $('#progressBar').removeClass('bg-success').addClass('bg-warning');
}

// ตรวจสอบผลการประเมินจาก flashdata
<?php if ($this->session->flashdata('assessment_result')): ?>
    $(document).ready(function() {
        const result = <?php echo json_encode($this->session->flashdata('assessment_result')); ?>;
        if (result && result.success) {
            setTimeout(function() {
                showResultModal(result);
            }, 500);
        }
    });
<?php endif; ?>
</script>

