  <!-- ประวัติการประเมินความเครียด -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-history mr-2"></i>
                        ประวัติการประเมินความเครียด  
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-2">
                                <i class="fas fa-user mr-2"></i>
                                <strong>ผู้ใช้:</strong> <?php echo htmlspecialchars($user['fname_th'] . ' ' . $user['lname_th']); ?>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-calendar mr-2"></i>
                                <strong>วันที่ดูข้อมูล:</strong> <?php echo date('d/m/Y H:i'); ?> น.
                            </p>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="<?php echo site_url('assessment/stress'); ?>" class="btn btn-warning">
                                <i class="fas fa-plus mr-2"></i>ทำแบบประเมินใหม่
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- สถิติส่วนตัว -->
            <?php if ($personal_stats): ?>
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary">จำนวนครั้งที่ประเมิน</h5>
                            <h2 class="text-dark"><?php echo $total_assessments; ?></h2>
                            <small class="text-muted">ครั้ง</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-info">
                        <div class="card-body text-center">
                            <h5 class="card-title text-info">คะแนนล่าสุด</h5>
                            <h2 class="text-dark"><?php echo $personal_stats['latest_score']; ?></h2>
                            <small class="text-muted">คะแนน</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-success">
                        <div class="card-body text-center">
                            <h5 class="card-title text-success">คะแนนเฉลี่ย</h5>
                            <h2 class="text-dark"><?php echo $personal_stats['average_score']; ?></h2>
                            <small class="text-muted">คะแนน</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-warning">
                        <div class="card-body text-center">
                            <h5 class="card-title text-warning">อัตราการปรับปรุง</h5>
                            <h2 class="text-dark">
                                <?php if ($personal_stats['improvement_rate'] > 0): ?>
                                    <i class="fas fa-arrow-up text-success"></i>
                                <?php elseif ($personal_stats['improvement_rate'] < 0): ?>
                                    <i class="fas fa-arrow-down text-danger"></i>
                                <?php else: ?>
                                    <i class="fas fa-minus text-muted"></i>
                                <?php endif; ?>
                                <?php echo abs($personal_stats['improvement_rate']); ?>%
                            </h2>
                            <small class="text-muted">
                                <?php echo $personal_stats['improvement_rate'] > 0 ? 'ดีขึ้น' : ($personal_stats['improvement_rate'] < 0 ? 'แย่ลง' : 'คงที่'); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- ผลการประเมินล่าสุด -->
            <?php if (!empty($assessments)): ?>
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar mr-2"></i>
                        ผลการประเมินล่าสุด
                    </h5>
                </div>
                <div class="card-body">
                    <?php 
                    $latest = $assessments[0];
                    $level_class = '';
                    $level_icon = '';
                    switch($latest['result_level']) {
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
                    <div class="row">
                        <div class="col-md-8">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-dark">วันที่: <?php echo date('d/m/Y H:i', strtotime($latest['assessment_date'])); ?> น.</h6>
                                <h5 class="text-dark">ผลการประเมิน: <span class="text-<?php echo $level_class; ?>"><?php echo $latest['result_text']; ?></span></h5>
                                <p class="text-dark mb-0">คะแนนรวม: <?php echo $latest['total_score']; ?></span> คะแนน</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="display-4 text-<?php echo $level_class; ?> mb-2">
                                <i class="<?php echo $level_icon; ?>"></i>
                            </div>
<!--
                            <a href="<?php echo site_url('assessment/view_stress_assessment/' . $latest['id']); ?>" class="btn btn-<?php echo $level_class; ?>">
                                <i class="fas fa-eye mr-2"></i>ดูรายละเอียด
                            </a>
-->    
                    </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- การวิเคราะห์แนวโน้ม -->
            <?php if (isset($trend_analysis) && $trend_analysis['trend'] !== 'insufficient_data'): ?>
            <div class="card mt-4">
                <div class="card-header bg-secondary text-Red">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line mr-2"></i>
                        การวิเคราะห์แนวโน้มและรูปแบบความเครียด
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>แนวโน้มคะแนน</h6>
                            <p class="mb-2">
                                <span>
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
                            <?php if (isset($stress_pattern)): ?>
                            <h6>รูปแบบความเครียด</h6>
                            <p class="mb-2">
                                <span>
                                    <?php echo $stress_pattern['description']; ?>
                                </span>
                            </p>
                            <p class="text-muted">
                                <?php echo $stress_pattern['recommendation']; ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($trend_analysis['recommendation'])): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6><i class="fas fa-lightbulb mr-2"></i>คำแนะนำจากการวิเคราะห์</h6>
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

            <!-- กราฟแนวโน้มคะแนน -->
            <?php if ($chart_data && count($chart_data) > 1): ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-area mr-2"></i>
                        กราฟแนวโน้มคะแนนการประเมิน
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="stressTrendChart" height="250"></canvas>
                </div>
            </div>
            <?php endif; ?>

            <!-- ประเมินความเสี่ยงรวม -->
            <?php if (isset($overall_risk)): ?>
            <div class="card mt-4">
                <div class="card-header bg-<?php echo $overall_risk['risk_level'] === 'high' ? 'danger' : ($overall_risk['risk_level'] === 'moderate' ? 'warning' : 'success'); ?> text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shield-alt mr-2"></i>
                        การประเมินความเสี่ยงรวม
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6>ระดับความเสี่ยง: 
                                <span >
                                    <?php echo $overall_risk['risk_description']; ?>
                                </span>
                            </h6>
                            
                            <?php if (!empty($overall_risk['risk_factors'])): ?>
                            <h6 class="mt-3">ปัจจัยเสี่ยงที่พบ:</h6>
                            <ul>
                                <?php foreach ($overall_risk['risk_factors'] as $factor): ?>
                                <li><?php echo htmlspecialchars($factor); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="display-4 text-<?php echo $overall_risk['risk_level'] === 'high' ? 'danger' : ($overall_risk['risk_level'] === 'moderate' ? 'warning' : 'success'); ?> mb-2">
                                <i class="fas fa-<?php echo $overall_risk['risk_level'] === 'high' ? 'exclamation-triangle' : ($overall_risk['risk_level'] === 'moderate' ? 'exclamation-circle' : 'check-circle'); ?>"></i>
                            </div>
                            <p class="text-muted">คะแนนความเสี่ยง: <?php echo $overall_risk['risk_score']; ?></p>
                        </div>
                    </div>
                    
                    <?php if (!empty($overall_risk['recommendations'])): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6><i class="fas fa-hands-helping mr-2"></i>คำแนะนำการดูแล</h6>
                        <ul class="mb-0">
                            <?php foreach ($overall_risk['recommendations'] as $rec): ?>
                            <li><?php echo htmlspecialchars($rec); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ตารางประวัติการประเมิน -->
            <div class="card mt-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-table mr-2"></i>
                        ประวัติการประเมินทั้งหมด
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($assessments)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="20%">วันที่ประเมิน</th>
                                    <th width="15%" class="text-center">คะแนนรวม</th>
                                    <th width="25%" class="text-center">ระดับความเสี่ยง</th>
                                    <th width="25%" class="text-center">ผลการประเมิน</th>
<!--
                                    <th width="10%" class="text-center">ดำเนินการ</th>
-->
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assessments as $index => $assessment): ?>
                                    <?php
                                    $level_class = '';
                                    switch($assessment['result_level']) {
                                        case 'low':
                                            $level_class = 'success';
                                            break;
                                        case 'moderate':
                                            $level_class = 'warning';
                                            break;
                                        case 'high':
                                            $level_class = 'danger';
                                            break;
                                        default:
                                            $level_class = 'secondary';
                                    }
                                    ?>
                                    <tr>
                                        <td class="text-center align-middle">
                                            <?php echo $index + 1; ?>
                                        </td>
                                        <td class="align-middle">
                                            <?php echo date('d/m/Y H:i', strtotime($assessment['assessment_date'])); ?>
                                            <?php if ($index === 0): ?>
                                                <span class="align-middle text-dark">*ล่าสุด*</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="align-middle text-dark">
                                                <?php echo $assessment['total_score']; ?>
                                            </span>
                                        </td>

                                        <td class="align-middle">
                                            <div class="bg-<?php echo $level_class; ?> text-white px-2 py-1 rounded text-center">
                                                <?php echo $assessment['result_level'] === 'low' ? 'ต่ำ' : ($assessment['result_level'] === 'moderate' ? 'ปานกลาง' : 'สูง'); ?>
                                            </div>
                                        </td>

                                        <td class="align-middle text-dark">
                                            <?php echo htmlspecialchars($assessment['result_text']); ?>
                                        </td>
<!--
                                        <td class="text-center align-middle">
                                            <a href="<?php echo site_url('assessment/view_stress_assessment/' . $assessment['id']); ?>" 
                                               class="btn btn-sm btn-outline-primary" title="ดูรายละเอียด">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
-->
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="display-4 text-muted mb-3">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h5 class="text-muted">ยังไม่มีประวัติการประเมิน</h5>
                        <p class="text-muted">เริ่มต้นการประเมินความเครียดของคุณวันนี้</p>
                        <a href="<?php echo site_url('assessment/stress'); ?>" class="btn btn-warning">
                            <i class="fas fa-plus mr-2"></i>ทำแบบประเมินแรก
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ลิงก์เพิ่มเติม -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>การประเมินอื่นๆ</h6>
                            <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-outline-info mr-2 mb-2">
                                <i class="fas fa-fire mr-2"></i>ประเมินภาวะหมดไฟ
                            </a>
                            <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-outline-secondary mb-2">
                                <i class="fas fa-sad-tear mr-2"></i>ประเมินภาวะซึมเศร้า
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                             
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($chart_data && count($chart_data) > 1): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ข้อมูลสำหรับกราฟ
    const chartData = <?php echo json_encode($chart_data); ?>;
    
    const ctx = document.getElementById('stressTrendChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(item => item.formatted_date),
            datasets: [{
                label: 'คะแนนความเครียด',
                data: chartData.map(item => item.score),
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: chartData.map(item => {
                    if (item.level === 'high') return '#dc3545';
                    if (item.level === 'moderate') return '#ffc107';
                    return '#28a745';
                }),
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        afterLabel: function(context) {
                            const level = chartData[context.dataIndex].level;
                            const levelText = {
                                'low': 'ความเครียดต่ำ',
                                'moderate': 'ความเครียดปานกลาง',
                                'high': 'ความเครียดสูง'
                            };
                            return 'ระดับ: ' + (levelText[level] || level);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 40,
                    ticks: {
                        stepSize: 5
                    },
                    title: {
                        display: true,
                        text: 'คะแนน'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'วันที่ประเมิน'
                    }
                }
            },
            elements: {
                point: {
                    hoverRadius: 8
                }
            }
        }
    });
});
</script>
<?php endif; ?>

<script>
function exportData() {
    Swal.fire({
        title: 'ส่งออกข้อมูล',
        text: 'เลือกรูปแบบที่ต้องการส่งออก',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-file-excel mr-2"></i>Excel',
        cancelButtonText: '<i class="fas fa-file-pdf mr-2"></i>PDF'
    }).then((result) => {
        if (result.isConfirmed) {
            // Export to Excel
            window.location.href = '<?php echo site_url("assessment/export_stress_history/excel"); ?>';
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Export to PDF
            window.location.href = '<?php echo site_url("assessment/export_stress_history/pdf"); ?>';
        }
    });
}
</script>

<style>
.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 0.75rem;
}

.display-4 {
    font-size: 3rem;
}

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

.text-dark {
    color: #343a40 !important;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .btn {
        margin-bottom: 0.5rem;
    }
}
</style>

