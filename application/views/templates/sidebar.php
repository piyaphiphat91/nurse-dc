<!-- Sidebar -->
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="<?php echo site_url('dashboard'); ?>">
            <i class="material-icons text-white">local_hospital</i>
            <span class="ms-1 font-weight-bold text-white">ระบบพยาบาล</span>
        </a>
    </div>
    
    <hr class="horizontal light mt-0 mb-2">
    
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('dashboard'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">dashboard</i>
                    </div>
                    <span class="nav-link-text ms-1">หน้าแรก</span>
                </a>
            </li>
            
            <!-- Assessment -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'assessment') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('assessment'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">assignment</i>
                    </div>
                    <span class="nav-link-text ms-1">แบบประเมิน</span>
                </a>
            </li>
            
            <!-- Service Stats -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'service_stats') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('service_stats'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">bar_chart</i>
                    </div>
                    <span class="nav-link-text ms-1">สถิติการบริการ</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">การจัดการ</h6>
            </li>
            
            <?php if ($this->session->userdata('role') === 'admin'): ?>
            <!-- Users Management -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'users') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('admin/users'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">people</i>
                    </div>
                    <span class="nav-link-text ms-1">จัดการผู้ใช้</span>
                </a>
            </li>
            
            <!-- Departments -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'departments') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('admin/departments'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">business</i>
                    </div>
                    <span class="nav-link-text ms-1">จัดการหน่วยงาน</span>
                </a>
            </li>
            
            <!-- Content Management -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'content') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('admin/content'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">article</i>
                    </div>
                    <span class="nav-link-text ms-1">จัดการเนื้อหา</span>
                </a>
            </li>
            <?php endif; ?>
            
            <!-- Divider -->
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">ระบบ</h6>
            </li>
            
            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'settings') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('settings'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">settings</i>
                    </div>
                    <span class="nav-link-text ms-1">การตั้งค่า</span>
                </a>
            </li>
            
            <!-- Profile -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo ($this->uri->segment(1) == 'profile') ? 'active bg-gradient-primary' : ''; ?>" 
                   href="<?php echo site_url('profile'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">person</i>
                    </div>
                    <span class="nav-link-text ms-1">โปรไฟล์</span>
                </a>
            </li>
            
            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo site_url('auth/logout'); ?>">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">logout</i>
                    </div>
                    <span class="nav-link-text ms-1">ออกจากระบบ</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Sidebar Footer -->
    <div class="sidenav-footer position-absolute w-100 bottom-0">
        <div class="mx-3">
            <a class="btn bg-gradient-primary w-100" href="<?php echo site_url('assessment'); ?>" type="button">
                <i class="material-icons text-sm">assignment</i>
                &nbsp;&nbsp;เริ่มประเมิน
            </a>
        </div>
    </div>
</aside>
<!-- End Sidebar -->

