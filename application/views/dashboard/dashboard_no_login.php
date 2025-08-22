<!-- Summary Cards Row 1 -->
<div class="row">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">local_hospital</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ยอด OPD วันนี้</p>
                    <h4 class="mb-0" id="total-opd">0</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder" id="opd-online">0</span> Online + <span class="text-info text-sm font-weight-bolder" id="opd-onsite">0</span> Onsite</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">hotel</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ยอด IPD วันนี้</p>
                    <h4 class="mb-0" id="total-ipd">0</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder" id="ipd-online">0</span> Online + <span class="text-info text-sm font-weight-bolder" id="ipd-onsite">0</span> Onsite</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">business</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">หน่วยงานที่รายงาน</p>
                    <h4 class="mb-0" id="reporting-departments">0</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">จาก</span> <?php echo number_format($total_departments); ?> หน่วยงาน</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-danger shadow-danger text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">trending_up</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">อัตราการใช้เตียง</p>
                    <h4 class="mb-0" id="bed-utilization">0%</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder" id="current-total">0</span> / <span class="text-secondary text-sm" id="target-beds">0</span> เตียง</p>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards Row 2 -->
<div class="row mt-4">
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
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
    
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
             <!--   <div class="icon icon-lg icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-xl mt-n4 position-absolute">  -->
		<div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">business</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">หน่วยงาน</p>
                    <h4 class="mb-0"><?php echo number_format($total_departments); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder">ทั้งหมด</span> ในระบบ</p>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-sm-6">
        <div class="card">
            <div class="card-header p-3 pt-2">
		<div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <span class="material-icons-round opacity-10">admin_panel_settings</span>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">ผู้ดูแลระบบ</p>
                    <h4 class="mb-0"><?php echo number_format($admin_count); ?></h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-warning text-sm font-weight-bolder">Admin</span> Users</p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load daily service stats data
    loadDailyServiceStats();
    
    function loadDailyServiceStats() {
        fetch('<?php echo site_url("dashboard/get_daily_stats_for_dashboard"); ?>')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateSummaryCards(data.summary);
                } else {
                    console.error('Error loading daily service stats:', data.message);
                    showNoDataMessage();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNoDataMessage();
            });
    }
    
    function updateSummaryCards(summary) {
        // คำนวณยอด OPD และ IPD ตามที่ต้องการ
        var totalOPD = (summary.opd_online || 0) + (summary.opd_onsite || 0);
        var totalIPD = (summary.ipd_online || 0) + (summary.ipd_onsite || 0);
        
        document.getElementById('total-opd').textContent = totalOPD;
        document.getElementById('total-ipd').textContent = totalIPD;
        document.getElementById('opd-online').textContent = summary.opd_online || 0;
        document.getElementById('opd-onsite').textContent = summary.opd_onsite || 0;
        document.getElementById('ipd-online').textContent = summary.ipd_online || 0;
        document.getElementById('ipd-onsite').textContent = summary.ipd_onsite || 0;
        document.getElementById('reporting-departments').textContent = summary.reporting_departments || 0;
        document.getElementById('bed-utilization').textContent = (summary.bed_utilization || 0) + '%';
        document.getElementById('current-total').textContent = summary.current_total || 0;
        document.getElementById('target-beds').textContent = summary.target_beds || 0;
    }
    
    function showNoDataMessage() {
        // แสดงค่า 0 เมื่อไม่มีข้อมูล
        document.getElementById('total-opd').textContent = '0';
        document.getElementById('total-ipd').textContent = '0';
        document.getElementById('opd-online').textContent = '0';
        document.getElementById('opd-onsite').textContent = '0';
        document.getElementById('ipd-online').textContent = '0';
        document.getElementById('ipd-onsite').textContent = '0';
        document.getElementById('reporting-departments').textContent = '0';
        document.getElementById('bed-utilization').textContent = '0%';
        document.getElementById('current-total').textContent = '0';
        document.getElementById('target-beds').textContent = '0';
    }
    
    // Auto refresh every 5 minutes
    setInterval(loadDailyServiceStats, 300000);
});
</script>

