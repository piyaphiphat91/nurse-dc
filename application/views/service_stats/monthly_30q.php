<!-- Content Wrapper -->
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-body px-0 pb-2">
                    
                    <!-- Page Title -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3">
                                <i class="material-icons text-primary me-2" style="font-size: 2rem;">assignment</i>
                                <h4 class="mb-0 text-primary">บันทึกข้อมูลรายเดือน (30 ข้อ)</h4>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Header -->
                    <div class="row px-4 mb-4">
                        <div class="col-md-4">
                            <div class="input-group input-group-outline">
                                <label class="form-label">หน่วยงาน</label>
                                <select class="form-control" id="department_id" name="department_id" required>
                                    <option value="">เลือกหน่วยงาน</option>
                                    <?php if (!empty($departments)): ?>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo $dept['id']; ?>" 
                                                <?php echo ($selected_department == $dept['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($dept['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-outline">
                                <label class="form-label">เดือน</label>
                                <select class="form-control" id="month" name="month" required>
                                    <option value="">เลือกเดือน</option>
                                    <?php foreach ($months as $num => $name): ?>
                                        <option value="<?php echo $num; ?>" 
                                            <?php echo ($selected_month == $num) ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-outline">
                                <label class="form-label">ปี (พ.ศ.)</label>
                                <select class="form-control" id="year" name="year" required>
                                    <option value="">เลือกปี</option>
                                    <?php foreach ($years as $year_ad => $year_thai): ?>
                                        <option value="<?php echo $year_ad; ?>" 
                                            <?php echo ($selected_year == $year_ad) ? 'selected' : ''; ?>>
                                            <?php echo $year_thai; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Load Form Button -->
                    <div class="row px-4 mb-4">
                        <div class="col-12">
                            <button type="button" class="btn bg-gradient-info" id="loadFormBtn">
                                <i class="material-icons">refresh</i>
                                โหลดฟอร์ม
                            </button>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="row px-4 mb-4" id="progressContainer" style="display: none;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-sm font-weight-bold">ความคืบหน้าการกรอกฟอร์ม</span>
                                        <span class="text-sm" id="progressText">0%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-gradient-success" role="progressbar" 
                                             style="width: 0%" id="progressBar"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Container -->
                    <form id="monthly30qForm" style="display: none;">
                        <input type="hidden" id="form_department_id" name="department_id">
                        <input type="hidden" id="form_month" name="month">
                        <input type="hidden" id="form_year" name="year">
                        
                        <div class="px-4">
                            <!-- Form Content will be loaded here -->
                            <div id="formContent"></div>
                            
                            <!-- Action Buttons -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-outline-secondary" id="resetFormBtn">
                                            <i class="material-icons">refresh</i>
                                            รีเซ็ตฟอร์ม
                                        </button>
                                        <button type="button" class="btn bg-gradient-warning" id="saveDraftBtn">
                                            <i class="material-icons">save</i>
                                            บันทึกร่าง
                                        </button>
                                        <button type="button" class="btn bg-gradient-success" id="submitBtn">
                                            <i class="material-icons">send</i>
                                            ส่งข้อมูล
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Loading Indicator -->
                    <div class="text-center py-5" id="loadingIndicator" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">กำลังโหลดข้อมูล...</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
var formStructure = <?php echo json_encode($form_structure, JSON_UNESCAPED_UNICODE); ?>;
var existingData = <?php echo json_encode($existing_data, JSON_UNESCAPED_UNICODE); ?>;

document.addEventListener('DOMContentLoaded', function() {
    // Event listeners
    document.getElementById('loadFormBtn').addEventListener('click', loadForm);
    document.getElementById('resetFormBtn').addEventListener('click', resetForm);
    document.getElementById('saveDraftBtn').addEventListener('click', function() { submitForm('save_draft'); });
    document.getElementById('submitBtn').addEventListener('click', function() { submitForm('submit'); });
    
    // Auto-load form if department is pre-selected
    if (document.getElementById('department_id').value) {
        loadForm();
    }
});

function loadForm() {
    var departmentId = document.getElementById('department_id').value;
    var month = document.getElementById('month').value;
    var year = document.getElementById('year').value;
    
    if (!departmentId || !month || !year) {
        Swal.fire({
            icon: 'warning',
            title: 'ข้อมูลไม่ครบถ้วน',
            text: 'กรุณาเลือกหน่วยงาน เดือน และปี'
        });
        return;
    }
    
    // Show loading
    document.getElementById('loadingIndicator').style.display = 'block';
    document.getElementById('monthly30qForm').style.display = 'none';
    
    // Set hidden form values
    document.getElementById('form_department_id').value = departmentId;
    document.getElementById('form_month').value = month;
    document.getElementById('form_year').value = year;
    
    // Load existing data via AJAX
    fetch('<?php echo base_url("service_stats/get_monthly_30q_data"); ?>?' + 
          'department_id=' + departmentId + '&month=' + month + '&year=' + year)
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            existingData = data.data || {};
            generateFormContent();
            document.getElementById('loadingIndicator').style.display = 'none';
            document.getElementById('monthly30qForm').style.display = 'block';
            document.getElementById('progressContainer').style.display = 'block';
            updateProgress();
        } else {
            throw new Error(data.message || 'เกิดข้อผิดพลาดในการโหลดข้อมูล');
        }
    })
    .catch(function(error) {
        console.error('Error loading data:', error);
        document.getElementById('loadingIndicator').style.display = 'none';
        Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด',
            text: error.message || 'ไม่สามารถโหลดข้อมูลได้'
        });
    });
}

function generateFormContent() {
    var formContent = document.getElementById('formContent');
    var html = '';
    
    // แสดงคำถามทุกข้อโดยไม่มีเงื่อนไข - ใช้ข้อมูลจาก JSON structure
    if (!formStructure.questions || formStructure.questions.length === 0) {
        // ถ้าไม่มีข้อมูลจาก database ให้สร้างคำถาม 30 ข้อแบบ default
        html = generateDefaultQuestions();
    } else {
        // ใช้ข้อมูลจาก database
        html = generateQuestionsFromStructure();
    }
    
    formContent.innerHTML = html;
    
    // Add event listeners for progress tracking
    var inputs = document.querySelectorAll('.question-input');
    inputs.forEach(function(input) {
        input.addEventListener('input', updateProgress);
        input.addEventListener('change', updateProgress);
    });
}

function generateQuestionsFromStructure() {
    var html = '';
    var currentGroup = '';
    var groupCount = 0;
    
    // แสดงคำถามทุกข้อโดยไม่มีเงื่อนไข
    formStructure.questions.forEach(function(question, index) {
        var questionNo = question.no;
        var mainNo = questionNo.replace(/[A-Z]/g, ''); // Remove letters to get main number
        
        // Check if this is a new group
        if (mainNo !== currentGroup) {
            if (currentGroup !== '') {
                html += '</div></div></div>'; // Close previous group
            }
            
            currentGroup = mainNo;
            groupCount++;
            
            // Find the label for this group
            var groupLabel = '';
            if (formStructure.labels) {
                var label = formStructure.labels.find(function(l) {
                    return l.no == mainNo;
                });
                if (label) {
                    groupLabel = label.question;
                }
            }
            
            // Start new group
            html += '<div class="card mb-4">';
            html += '<div class="card-header pb-0">';
            html += '<h6 class="text-primary">ตัวชี้วัดที่ ' + mainNo + '</h6>';
            if (groupLabel) {
                html += '<p class="text-sm mb-0">' + groupLabel + '</p>';
            }
            html += '</div>';
            html += '<div class="card-body">';
            html += '<div class="row">';
        }
        
        // Generate input field
        var fieldValue = existingData[question.field_name] || '';
        
        html += '<div class="col-md-6 mb-3">';
        html += '<div class="input-group input-group-outline">';
        html += '<label class="form-label">' + questionNo + '. ' + question.question + '</label>';
        
        if (question.input_type === 'number') {
            html += '<input type="number" class="form-control question-input" ';
            html += 'name="' + question.field_name + '" ';
            html += 'id="' + question.field_name + '" ';
            if (question.step) {
                html += 'step="' + question.step + '" ';
            }
            html += 'value="' + fieldValue + '">';
        } else {
            html += '<input type="text" class="form-control question-input" ';
            html += 'name="' + question.field_name + '" ';
            html += 'id="' + question.field_name + '" ';
            html += 'value="' + fieldValue + '">';
        }
        
        html += '</div>';
        html += '</div>';
    });
    
    // Close last group
    if (currentGroup !== '') {
        html += '</div></div></div>';
    }
    
    return html;
}

function generateDefaultQuestions() {
    // สร้างคำถาม 30 ข้อแบบ default ถ้าไม่มีข้อมูลจาก database
    var defaultQuestions = [
        {group: '1', title: 'ข้อมูลผู้ป่วย', questions: [
            {no: '1A', text: 'จำนวนผู้ป่วยนอกที่มารับบริการ (ราย)', field: 'q1a', type: 'number'},
            {no: '1B', text: 'จำนวนผู้ป่วยนอกที่มารับบริการ (ครั้ง)', field: 'q1b', type: 'number'},
            {no: '2A', text: 'จำนวนผู้ป่วยในที่เข้ารับการรักษา (ราย)', field: 'q2a', type: 'number'},
            {no: '2B', text: 'จำนวนผู้ป่วยในที่เข้ารับการรักษา (ครั้ง)', field: 'q2b', type: 'number'},
            {no: '3', text: 'จำนวนผู้ป่วยฉุกเฉินที่มารับบริการ (ราย)', field: 'q3', type: 'number'}
        ]},
        {group: '2', title: 'การส่งต่อและผลลัพธ์', questions: [
            {no: '4', text: 'จำนวนผู้ป่วยที่ได้รับการส่งต่อ (ราย)', field: 'q4', type: 'number'},
            {no: '5', text: 'จำนวนผู้ป่วยที่เสียชีวิต (ราย)', field: 'q5', type: 'number'}
        ]},
        {group: '3', title: 'ตัวชี้วัดเตียง', questions: [
            {no: '6', text: 'จำนวนวันนอนรวม (วัน)', field: 'q6', type: 'number'},
            {no: '7', text: 'อัตราการครองเตียง (%)', field: 'q7', type: 'number', step: '0.01'},
            {no: '8', text: 'ระยะเวลาการนอนเฉลี่ย (วัน)', field: 'q8', type: 'number', step: '0.01'},
            {no: '9', text: 'อัตราการหมุนเวียนเตียง (ครั้ง)', field: 'q9', type: 'number', step: '0.01'}
        ]},
        {group: '4', title: 'การให้บริการทางการแพทย์', questions: [
            {no: '10', text: 'จำนวนการผ่าตัด (ครั้ง)', field: 'q10', type: 'number'},
            {no: '11', text: 'จำนวนการคลอด (ครั้ง)', field: 'q11', type: 'number'},
            {no: '12', text: 'จำนวนการตรวจทางห้องปฏิบัติการ (ครั้ง)', field: 'q12', type: 'number'},
            {no: '13', text: 'จำนวนการตรวจทางรังสี (ครั้ง)', field: 'q13', type: 'number'},
            {no: '14', text: 'จำนวนการให้บริการฟื้นฟูสมรรถภาพ (ครั้ง)', field: 'q14', type: 'number'},
            {no: '15', text: 'จำนวนการให้บริการทันตกรรม (ครั้ง)', field: 'q15', type: 'number'},
            {no: '16', text: 'จำนวนการให้บริการเภสัชกรรม (ครั้ง)', field: 'q16', type: 'number'},
            {no: '17', text: 'จำนวนการให้บริการโภชนาการ (ครั้ง)', field: 'q17', type: 'number'},
            {no: '18', text: 'จำนวนการให้บริการสังคมสงเคราะห์ (ครั้ง)', field: 'q18', type: 'number'},
            {no: '19', text: 'จำนวนการให้บริการจิตวิทยา (ครั้ง)', field: 'q19', type: 'number'},
            {no: '20', text: 'จำนวนการให้บริการการพยาบาล (ครั้ง)', field: 'q20', type: 'number'}
        ]},
        {group: '5', title: 'ทรัพยากรบุคคล', questions: [
            {no: '21', text: 'จำนวนบุคลากรทางการแพทย์ (คน)', field: 'q21', type: 'number'},
            {no: '22', text: 'จำนวนบุคลากรทางการพยาบาล (คน)', field: 'q22', type: 'number'},
            {no: '23', text: 'จำนวนบุคลากรสนับสนุน (คน)', field: 'q23', type: 'number'}
        ]},
        {group: '6', title: 'การเงิน', questions: [
            {no: '24', text: 'รายได้จากการให้บริการ (บาท)', field: 'q24', type: 'number', step: '0.01'},
            {no: '25', text: 'ค่าใช้จ่ายในการดำเนินงาน (บาท)', field: 'q25', type: 'number', step: '0.01'}
        ]},
        {group: '7', title: 'คุณภาพและความปลอดภัย', questions: [
            {no: '26', text: 'ความพึงพอใจของผู้ป่วย (%)', field: 'q26', type: 'number', step: '0.01'},
            {no: '27', text: 'ความพึงพอใจของบุคลากร (%)', field: 'q27', type: 'number', step: '0.01'},
            {no: '28', text: 'จำนวนข้อร้องเรียน (ครั้ง)', field: 'q28', type: 'number'},
            {no: '29', text: 'จำนวนอุบัติการณ์ความปลอดภัย (ครั้ง)', field: 'q29', type: 'number'},
            {no: '30', text: 'คะแนนประเมินคุณภาพ (%)', field: 'q30', type: 'number', step: '0.01'}
        ]}
    ];
    
    var html = '';
    
    defaultQuestions.forEach(function(group) {
        html += '<div class="card mb-4">';
        html += '<div class="card-header pb-0">';
        html += '<h6 class="text-primary">กลุ่มที่ ' + group.group + ': ' + group.title + '</h6>';
        html += '</div>';
        html += '<div class="card-body">';
        html += '<div class="row">';
        
        group.questions.forEach(function(question) {
            var fieldValue = existingData[question.field] || '';
            
            html += '<div class="col-md-6 mb-3">';
            html += '<div class="input-group input-group-outline">';
            html += '<label class="form-label">' + question.no + '. ' + question.text + '</label>';
            html += '<input type="' + question.type + '" class="form-control question-input" ';
            html += 'name="' + question.field + '" ';
            html += 'id="' + question.field + '" ';
            if (question.step) {
                html += 'step="' + question.step + '" ';
            }
            html += 'value="' + fieldValue + '">';
            html += '</div>';
            html += '</div>';
        });
        
        html += '</div></div></div>';
    });
    
    return html;
}

function updateProgress() {
    var inputs = document.querySelectorAll('.question-input');
    var totalInputs = inputs.length;
    var filledInputs = 0;
    
    inputs.forEach(function(input) {
        if (input.value.trim() !== '') {
            filledInputs++;
        }
    });
    
    var percentage = totalInputs > 0 ? Math.round((filledInputs / totalInputs) * 100) : 0;
    
    document.getElementById('progressBar').style.width = percentage + '%';
    document.getElementById('progressText').textContent = percentage + '% (' + filledInputs + '/' + totalInputs + ')';
    
    // Change color based on progress
    var progressBar = document.getElementById('progressBar');
    progressBar.className = 'progress-bar';
    if (percentage < 30) {
        progressBar.classList.add('bg-gradient-danger');
    } else if (percentage < 70) {
        progressBar.classList.add('bg-gradient-warning');
    } else {
        progressBar.classList.add('bg-gradient-success');
    }
}

function resetForm() {
    Swal.fire({
        title: 'ยืนยันการรีเซ็ตฟอร์ม',
        text: 'คุณต้องการล้างข้อมูลทั้งหมดในฟอร์มหรือไม่?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ใช่, รีเซ็ต',
        cancelButtonText: 'ยกเลิก'
    }).then(function(result) {
        if (result.isConfirmed) {
            var inputs = document.querySelectorAll('.question-input');
            inputs.forEach(function(input) {
                input.value = '';
            });
            updateProgress();
            
            Swal.fire({
                icon: 'success',
                title: 'รีเซ็ตเรียบร้อย',
                text: 'ฟอร์มถูกล้างข้อมูลแล้ว',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}

function submitForm(action) {
    var departmentId = document.getElementById('form_department_id').value;
    var month = document.getElementById('form_month').value;
    var year = document.getElementById('form_year').value;
    
    if (!departmentId || !month || !year) {
        Swal.fire({
            icon: 'warning',
            title: 'ข้อมูลไม่ครบถ้วน',
            text: 'กรุณาเลือกหน่วยงาน เดือน และปี'
        });
        return;
    }
    
    // Collect form data
    var formData = new FormData();
    formData.append('department_id', departmentId);
    formData.append('month', month);
    formData.append('year', year);
    formData.append('action', action);
    
    var inputs = document.querySelectorAll('.question-input');
    inputs.forEach(function(input) {
        if (input.value.trim() !== '') {
            formData.append(input.name, input.value);
        }
    });
    
    // Show loading
    var actionText = (action === 'submit') ? 'ส่งข้อมูล' : 'บันทึกร่าง';
    Swal.fire({
        title: 'กำลัง' + actionText + '...',
        allowOutsideClick: false,
        didOpen: function() {
            Swal.showLoading();
        }
    });
    
    // Submit via AJAX
    fetch('<?php echo base_url("service_stats/monthly_30q"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        Swal.close();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: data.message,
                showCancelButton: true,
                confirmButtonText: 'ไปดูประวัติการบันทึก',
                cancelButtonText: 'อยู่หน้านี้ต่อ'
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = '<?php echo base_url("service_stats/monthly_30q_history"); ?>';
                } else {
                    // Reload form to show updated data
                    loadForm();
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: data.message || 'ไม่สามารถบันทึกข้อมูลได้'
            });
        }
    })
    .catch(function(error) {
        console.error('Error submitting form:', error);
        Swal.close();
        Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด',
            text: 'ไม่สามารถส่งข้อมูลได้ กรุณาลองใหม่อีกครั้ง'
        });
    });
}
</script>

<style>
.gap-2 {
    gap: 0.5rem;
}

.question-input:focus {
    border-color: #e91e63;
    box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
}

.card-header h6 {
    margin-bottom: 0.5rem;
}

.progress {
    height: 8px;
    border-radius: 4px;
}

.progress-bar {
    transition: width 0.3s ease;
}

@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .d-flex.gap-2 .btn {
        margin-bottom: 0.5rem;
    }
}
</style>

