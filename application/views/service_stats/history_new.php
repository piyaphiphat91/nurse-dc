<?php
// โหลด layout หลัก
$this->load->view('layouts/top_nav_layout', array('content' => $content_html, 'page_title' => $page_title));

// กำหนดตัวแปรสำหรับ content
$content_html = '
<!-- ประวัติการบันทึกข้อมูลสถิติการให้บริการ -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-history mr-2"></i>
                        ' . $page_title . '
                    </h4>
                </div>
                <div class="card-body">
                    <!-- คำแนะนำ -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle mr-2"></i>ประวัติการบันทึกข้อมูล</h5>
                        <p class="mb-2">แสดงประวัติการบันทึกข้อมูลสถิติการให้บริการทั้งหมด</p>
                        <p class="mb-0">สามารถค้นหา กรอง และส่งออกข้อมูลได้</p>
                    </div>';

// Flash Messages
if ($this->session->flashdata('success_message')) {
    $content_html .= '
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-2"></i>
                        ' . $this->session->flashdata('success_message') . '
                    </div>';
}

$content_html .= '
                    <!-- ฟิลเตอร์และค้นหา -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-filter mr-2"></i>ค้นหาและกรองข้อมูล
                            </h6>
                        </div>
                        <div class="card-body">
                            <form id="filterForm" method="get">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="department_filter">หน่วยงาน</label>
                                            <select name="department_id" id="department_filter" class="form-control">
                                                <option value="">ทุกหน่วยงาน</option>';

if (!empty($departments)) {
    foreach ($departments as $dept) {
        $selected = ($filters['department_id'] == $dept['id']) ? 'selected' : '';
        $content_html .= '
                                                <option value="' . $dept['id'] . '" ' . $selected . '>
                                                    ' . htmlspecialchars($dept['name']) . '
                                                </option>';
    }
}

$content_html .= '
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_from">วันที่เริ่มต้น</label>
                                            <input type="date" name="date_from" id="date_from" class="form-control" 
                                                   value="' . htmlspecialchars($filters['date_from']) . '">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_to">วันที่สิ้นสุด</label>
                                            <input type="date" name="date_to" id="date_to" class="form-control" 
                                                   value="' . htmlspecialchars($filters['date_to']) . '">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div class="d-block">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-search mr-2"></i>ค้นหา
                                                </button>
                                                <a href="' . site_url('service_stats/history') . '" class="btn btn-secondary">
                                                    <i class="fas fa-undo mr-2"></i>รีเซ็ต
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>';

// สรุปข้อมูล
if (!empty($summary)) {
    $content_html .= '
                    <!-- สรุปข้อมูล -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>' . number_format($summary['total_records']) . '</h4>
                                    <p class="mb-0">รายการทั้งหมด</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>' . number_format($summary['total_opd']) . '</h4>
                                    <p class="mb-0">ผู้ป่วยนอกรวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>' . number_format($summary['total_ipd']) . '</h4>
                                    <p class="mb-0">ผู้ป่วยในรวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>' . $summary['departments_count'] . '</h4>
                                    <p class="mb-0">หน่วยงาน</p>
                                </div>
                            </div>
                        </div>
                    </div>';
}

// กราฟเปรียบเทียบ
if (!empty($chart_data)) {
    $content_html .= '
                    <!-- กราฟเปรียบเทียบยอดรายวัน -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-line mr-2"></i>กราฟเปรียบเทียบยอดรายวันของทุกหน่วยงาน
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <canvas id="currentTotalChart" width="400" height="200"></canvas>
                                    <h6 class="text-center mt-2">ยอดปัจจุบัน</h6>
                                </div>
                                <div class="col-md-6">
                                    <canvas id="opdIpdChart" width="400" height="200"></canvas>
                                    <h6 class="text-center mt-2">ผู้ป่วยนอก vs ผู้ป่วยใน</h6>
                                </div>
                            </div>
                        </div>
                    </div>';
}

$content_html .= '
                    <!-- ตารางข้อมูล -->
                    <div class="card">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-table mr-2"></i>รายการข้อมูล';

if (!empty($records)) {
    $content_html .= '
                                <span class="badge badge-primary">' . count($records) . ' รายการ</span>';
}

$content_html .= '
                            </h6>
                            <div>
                                <a href="' . site_url('service_stats/export?' . $_SERVER['QUERY_STRING']) . '" 
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-download mr-2"></i>ส่งออก Excel
                                </a>
                                <a href="' . site_url('service_stats/daily') . '" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-2"></i>บันทึกใหม่
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">';

if (!empty($records)) {
    $content_html .= '
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="8%">วันที่</th>
                                            <th width="20%">หน่วยงาน</th>
                                            <th width="10%" class="text-center">ยอดปัจจุบัน</th>
                                            <th width="10%" class="text-center">OPD Online</th>
                                            <th width="10%" class="text-center">IPD Online</th>
                                            <th width="10%" class="text-center">OPD Onsite</th>
                                            <th width="10%" class="text-center">IPD Onsite</th>
                                            <th width="12%" class="text-center">บันทึกโดย</th>
                                            <th width="10%" class="text-center">การดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
    
    foreach ($records as $record) {
        $content_html .= '
                                        <tr>
                                            <td>' . date('d/m/Y', strtotime($record['record_date'])) . '</td>
                                            <td>' . htmlspecialchars($record['department_name']) . '</td>
                                            <td class="text-center">
                                                <span class="badge badge-primary">' . number_format($record['current_total']) . '</span>
                                            </td>
                                            <td class="text-center">' . number_format($record['opd_online']) . '</td>
                                            <td class="text-center">' . number_format($record['ipd_online']) . '</td>
                                            <td class="text-center">' . number_format($record['opd_onsite']) . '</td>
                                            <td class="text-center">' . number_format($record['ipd_onsite']) . '</td>
                                            <td class="text-center">
                                                <small>' . htmlspecialchars($record['created_by_name']) . '</small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="' . site_url('service_stats/view/' . $record['id']) . '" 
                                                       class="btn btn-sm btn-outline-primary" title="ดูรายละเอียด">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="' . site_url('service_stats/edit/' . $record['id']) . '" 
                                                       class="btn btn-sm btn-outline-warning" title="แก้ไข">
                                                        <i class="fas fa-edit"></i>
                                                    </a>';
        
        if ($this->session->userdata('role') === 'admin' || $record['created_by'] == $this->session->userdata('user_id')) {
            $content_html .= '
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteRecord(' . $record['id'] . ')" title="ลบ">
                                                        <i class="fas fa-trash"></i>
                                                    </button>';
        }
        
        $content_html .= '
                                                </div>
                                            </td>
                                        </tr>';
    }
    
    $content_html .= '
                                    </tbody>
                                </table>
                            </div>';
    
    // Pagination
    if (!empty($pagination)) {
        $content_html .= '
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        แสดง ' . $pagination['start'] . ' - ' . $pagination['end'] . ' 
                                        จาก ' . $pagination['total'] . ' รายการ
                                    </div>
                                    <div>
                                        ' . $pagination['links'] . '
                                    </div>
                                </div>
                            </div>';
    }
} else {
    $content_html .= '
                            <div class="text-center py-5">
                                <i class="fas fa-inbox text-muted" style="font-size: 4rem;"></i>
                                <h5 class="text-muted mt-3">ไม่พบข้อมูล</h5>
                                <p class="text-muted">ไม่มีข้อมูลการบันทึกตามเงื่อนไขที่เลือก</p>
                                <a href="' . site_url('service_stats/daily') . '" class="btn btn-primary">
                                    <i class="fas fa-plus mr-2"></i>บันทึกข้อมูลใหม่
                                </a>
                            </div>';
}

$content_html .= '
                        </div>
                    </div>

                    <!-- ลิงก์กลับ -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="' . site_url('service_stats') . '" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i>กลับหน้าแรก
                                </a>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="' . site_url('service_stats/reports') . '" class="btn btn-outline-success">
                                    <i class="fas fa-chart-bar mr-2"></i>ดูรายงาน
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>';

// เตรียมข้อมูลสำหรับกราฟ
$chart_data_json = array();
$departments_data = array();
$dates_data = array();

if (!empty($chart_data)) {
    foreach ($chart_data as $row) {
        $dept_name = $row['department_name'];
        $date = $row['record_date'];
        
        if (!isset($departments_data[$dept_name])) {
            $departments_data[$dept_name] = array(
                'current_total' => array(),
                'total_opd' => array(),
                'total_ipd' => array(),
                'dates' => array()
            );
        }
        
        $departments_data[$dept_name]['current_total'][] = (int)$row['current_total'];
        $departments_data[$dept_name]['total_opd'][] = (int)$row['total_opd'];
        $departments_data[$dept_name]['total_ipd'][] = (int)$row['total_ipd'];
        $departments_data[$dept_name]['dates'][] = $date;
        
        if (!in_array($date, $dates_data)) {
            $dates_data[] = $date;
        }
    }
    
    sort($dates_data);
    $chart_data_json = json_encode($departments_data);
    $dates_json = json_encode($dates_data);
} else {
    $chart_data_json = '{}';
    $dates_json = '[]';
}

$content_html .= '

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* Custom CSS สำหรับหน้าประวัติ */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.btn-group .btn {
    border-radius: 4px;
    margin: 0 1px;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
    border-radius: 10px;
}

.alert {
    border-radius: 10px;
    border: none;
}

/* Stats cards */
.card.bg-primary,
.card.bg-info,
.card.bg-success,
.card.bg-warning {
    background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-primary-dark, #0056b3) 100%) !important;
}

.card.bg-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
}

.card.bg-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
}

.card.bg-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>

<script>
var chartData = ' . $chart_data_json . ';
var datesData = ' . $dates_json . ';

$(document).ready(function() {
    // สร้างกราฟเปรียบเทียบ
    createCharts();
    
    // Delete record function
    window.deleteRecord = function(id) {
        Swal.fire({
            title: "ยืนยันการลบ",
            text: "คุณต้องการลบข้อมูลนี้หรือไม่?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "ลบ",
            cancelButtonText: "ยกเลิก"
        }).then((result) => {
            if (result.isConfirmed) {
                // ส่งคำขอลบข้อมูล
                $.ajax({
                    url: "' . site_url('service_stats/delete') . '/" + id,
                    type: "POST",
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            Swal.fire("สำเร็จ!", response.message, "success").then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire("เกิดข้อผิดพลาด!", response.message, "error");
                        }
                    },
                    error: function() {
                        Swal.fire("เกิดข้อผิดพลาด!", "ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้", "error");
                    }
                });
            }
        });
    };
});

function createCharts() {
    if (Object.keys(chartData).length === 0) {
        return;
    }
    
    // สีสำหรับแต่ละหน่วยงาน
    var colors = [
        "#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0", 
        "#9966FF", "#FF9F40", "#FF6384", "#C9CBCF"
    ];
    
    var departments = Object.keys(chartData);
    
    // กราฟยอดปัจจุบัน
    var ctx1 = document.getElementById("currentTotalChart").getContext("2d");
    var datasets1 = [];
    
    departments.forEach(function(dept, index) {
        datasets1.push({
            label: dept,
            data: chartData[dept].current_total,
            borderColor: colors[index % colors.length],
            backgroundColor: colors[index % colors.length] + "20",
            fill: false,
            tension: 0.1
        });
    });
    
    new Chart(ctx1, {
        type: "line",
        data: {
            labels: datesData,
            datasets: datasets1
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "top",
                },
                title: {
                    display: true,
                    text: "เปรียบเทียบยอดปัจจุบันของแต่ละหน่วยงาน"
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // กราฟ OPD vs IPD
    var ctx2 = document.getElementById("opdIpdChart").getContext("2d");
    var datasets2 = [];
    
    departments.forEach(function(dept, index) {
        datasets2.push({
            label: dept + " (OPD)",
            data: chartData[dept].total_opd,
            borderColor: colors[index % colors.length],
            backgroundColor: colors[index % colors.length] + "40",
            fill: false,
            tension: 0.1
        });
        
        datasets2.push({
            label: dept + " (IPD)",
            data: chartData[dept].total_ipd,
            borderColor: colors[index % colors.length],
            backgroundColor: colors[index % colors.length] + "60",
            fill: false,
            tension: 0.1,
            borderDash: [5, 5]
        });
    });
    
    new Chart(ctx2, {
        type: "line",
        data: {
            labels: datesData,
            datasets: datasets2
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "top",
                },
                title: {
                    display: true,
                    text: "เปรียบเทียบผู้ป่วยนอก vs ผู้ป่วยใน"
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}
</script>';

// โหลด layout หลัก
$this->load->view('layouts/top_nav_layout', array('content' => $content_html, 'page_title' => $page_title));
?>

