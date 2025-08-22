<!-- Statistics Cards Row -->
<div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">people</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ผู้ใช้งานทั้งหมด</p>
                    <h4 class="mb-0"><?php echo number_format($total_users); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+<?php echo $user_count; ?> </span>ผู้ใช้ทั่วไป</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">business</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">หน่วยงาน</p>
                    <h4 class="mb-0"><?php echo number_format($total_departments); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+<?php echo $admin_count; ?> </span>ผู้ดูแลระบบ</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">assignment</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">แบบประเมิน</p>
                    <h4 class="mb-0"><?php echo number_format($total_assessments); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+3 </span>ประเภทแบบประเมิน</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-danger shadow-danger text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">bar_chart</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">รายงาน</p>
                    <h4 class="mb-0">12</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+2 </span>รายงานใหม่</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Tables Row -->
<div class="row mt-4">
    <div class="col-lg-4 col-md-6 mt-4 mb-4">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0">สถิติการใช้งาน</h6>
                <p class="text-sm">แบบประเมินที่ใช้งานมากที่สุด</p>
                <hr class="dark horizontal">
                <div class="d-flex">
                    <span class="material-icons-round text-sm my-auto me-1">schedule</span>
                    <p class="mb-0 text-sm">อัปเดตเมื่อ 2 นาทีที่แล้ว</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mt-4 mb-4">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-success shadow-success border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-line" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0">ผู้ใช้งานรายเดือน</h6>
                <p class="text-sm">จำนวนผู้ใช้งานที่เพิ่มขึ้น</p>
                <hr class="dark horizontal">
                <div class="d-flex">
                    <span class="material-icons-round text-sm my-auto me-1">schedule</span>
                    <p class="mb-0 text-sm">อัปเดตเมื่อ 5 นาทีที่แล้ว</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mt-4 mb-3">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-warning shadow-warning border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-line-tasks" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0">ประสิทธิภาพระบบ</h6>
                <p class="text-sm">การตอบสนองของระบบ</p>
                <hr class="dark horizontal">
                <div class="d-flex">
                    <span class="material-icons-round text-sm my-auto me-1">schedule</span>
                    <p class="mb-0 text-sm">อัปเดตเมื่อ 1 นาทีที่แล้ว</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions and Recent Activity -->
<div class="row mb-4">
    <div class="col-lg-8 col-md-6 mb-md-0 mb-4">
        <div class="card">
            <div class="card-header pb-0">
                <div class="row">
                    <div class="col-lg-6 col-7">
                        <h6>กิจกรรมล่าสุด</h6>
                        <p class="text-sm mb-0">
                            <span class="font-weight-bold ms-1">ผู้ใช้งานที่ลงทะเบียนล่าสุด</span>
                        </p>
                    </div>
                    <div class="col-lg-6 col-5 my-auto text-end">
                        <div class="dropdown float-lg-end pe-4">
                            <a class="cursor-pointer" id="dropdownTable" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-icons-round">more_vert</span>
                            </a>
                            <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
                                <li><a class="dropdown-item border-radius-md" href="<?php echo site_url('admin/users'); ?>">ดูทั้งหมด</a></li>
                                <li><a class="dropdown-item border-radius-md" href="<?php echo site_url('admin/users/add'); ?>">เพิ่มผู้ใช้งาน</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ผู้ใช้งาน</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">หน่วยงาน</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">สถานะ</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">วันที่ลงทะเบียน</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($recent_users) && !empty($recent_users)): ?>
                                <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm"><?php echo htmlspecialchars($user['fname_th'] . ' ' . $user['lname_th']); ?></h6>
                                                <p class="text-xs text-secondary mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0"><?php echo htmlspecialchars($user['department_name']); ?></p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-sm bg-gradient-<?php echo ($user['role'] == 'admin') ? 'success' : 'info'; ?>">
                                            <?php echo ($user['role'] == 'admin') ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">ไม่มีข้อมูลผู้ใช้งาน</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <h6>เมนูลัด</h6>
                <p class="text-sm">
                    <span class="font-weight-bold">ฟังก์ชันที่ใช้งานบ่อย</span>
                </p>
            </div>
            <div class="card-body p-3">
                <div class="timeline timeline-one-side">
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <span class="material-icons-round text-success text-gradient">psychology</span>
                        </span>
                        <div class="timeline-content">
                            <h6 class="text-dark text-sm font-weight-bold mb-0">แบบวัดความเครียด</h6>
                            <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">SPST-20</p>
                            <a href="<?php echo site_url('assessment/spst20'); ?>" class="btn btn-sm btn-outline-primary mt-2">เริ่มประเมิน</a>
                        </div>
                    </div>
                    
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <span class="material-icons-round text-warning text-gradient">local_fire_department</span>
                        </span>
                        <div class="timeline-content">
                            <h6 class="text-dark text-sm font-weight-bold mb-0">ประเมินภาวะหมดไฟ</h6>
                            <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">Burnout Assessment</p>
                            <a href="<?php echo site_url('assessment/burnout'); ?>" class="btn btn-sm btn-outline-warning mt-2">เริ่มประเมิน</a>
                        </div>
                    </div>
                    
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <span class="material-icons-round text-danger text-gradient">sentiment_very_dissatisfied</span>
                        </span>
                        <div class="timeline-content">
                            <h6 class="text-dark text-sm font-weight-bold mb-0">คัดกรองโรคซึมเศร้า</h6>
                            <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">Depression Screening</p>
                            <a href="<?php echo site_url('assessment/depression'); ?>" class="btn btn-sm btn-outline-danger mt-2">เริ่มประเมิน</a>
                        </div>
                    </div>
                    
                    <?php if ($this->session->userdata('role') == 'admin'): ?>
                    <div class="timeline-block">
                        <span class="timeline-step">
                            <span class="material-icons-round text-info text-gradient">people</span>
                        </span>
                        <div class="timeline-content">
                            <h6 class="text-dark text-sm font-weight-bold mb-0">จัดการผู้ใช้งาน</h6>
                            <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">User Management</p>
                            <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-sm btn-outline-info mt-2">จัดการ</a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart 1 - Bar Chart
    var ctx1 = document.getElementById("chart-bars").getContext("2d");
    new Chart(ctx1, {
        type: "bar",
        data: {
            labels: ["SPST-20", "Burnout", "Depression"],
            datasets: [{
                label: "จำนวนการใช้งาน",
                tension: 0.4,
                borderWidth: 0,
                borderRadius: 4,
                borderSkipped: false,
                backgroundColor: "rgba(255, 255, 255, .8)",
                data: [50, 20, 10],
                maxBarThickness: 6
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        suggestedMin: 0,
                        suggestedMax: 500,
                        beginAtZero: true,
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                        color: "#fff"
                    },
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });

    // Chart 2 - Line Chart
    var ctx2 = document.getElementById("chart-line").getContext("2d");
    new Chart(ctx2, {
        type: "line",
        data: {
            labels: ["มค", "กพ", "มีค", "เมย", "พค", "มิย", "กค"],
            datasets: [{
                label: "ผู้ใช้งาน",
                tension: 0,
                borderWidth: 0,
                pointRadius: 5,
                pointBackgroundColor: "rgba(255, 255, 255, .8)",
                pointBorderColor: "transparent",
                borderColor: "rgba(255, 255, 255, .8)",
                borderColor: "rgba(255, 255, 255, .8)",
                borderWidth: 4,
                backgroundColor: "transparent",
                fill: true,
                data: [50, 40, 300, 320, 500, 350, 200],
                maxBarThickness: 6
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });

    // Chart 3 - Performance Chart
    var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");
    new Chart(ctx3, {
        type: "line",
        data: {
            labels: ["00:00", "04:00", "08:00", "12:00", "16:00", "20:00", "24:00"],
            datasets: [{
                label: "ประสิทธิภาพ",
                tension: 0,
                borderWidth: 0,
                pointRadius: 5,
                pointBackgroundColor: "rgba(255, 255, 255, .8)",
                pointBorderColor: "transparent",
                borderColor: "rgba(255, 255, 255, .8)",
                borderWidth: 4,
                backgroundColor: "transparent",
                fill: true,
                data: [90, 85, 95, 88, 92, 89, 94],
                maxBarThickness: 6
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                y: {
                    grid: {
                        drawBorder: false,
                        display: true,
                        drawOnChartArea: true,
                        drawTicks: false,
                        borderDash: [5, 5],
                        color: 'rgba(255, 255, 255, .2)'
                    },
                    ticks: {
                        display: true,
                        padding: 10,
                        color: '#f8f9fa',
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                        display: false,
                        drawOnChartArea: false,
                        drawTicks: false,
                        borderDash: [5, 5]
                    },
                    ticks: {
                        display: true,
                        color: '#f8f9fa',
                        padding: 10,
                        font: {
                            size: 14,
                            weight: 300,
                            family: "Sarabun",
                            style: 'normal',
                            lineHeight: 2
                        },
                    }
                },
            },
        },
    });
});
</script>

