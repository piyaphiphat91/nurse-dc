<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="<?php echo site_url('dashboard'); ?>">หน้าแรก</a>
                </li>
                <?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
                    <?php foreach ($breadcrumb as $key => $item): ?>
                        <?php if ($key === array_key_last($breadcrumb)): ?>
                            <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><?php echo $item['title']; ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item text-sm">
                                <a class="opacity-5 text-dark" href="<?php echo $item['url']; ?>"><?php echo $item['title']; ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ol>
            <h6 class="font-weight-bolder mb-0"><?php echo isset($page_title) ? $page_title : 'ระบบฐานข้อมูลพยาบาล'; ?></h6>
        </nav>
        
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
            <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                <!-- Search -->
                <div class="input-group input-group-outline">
                    <label class="form-label">ค้นหา...</label>
                    <input type="text" class="form-control" id="globalSearch">
                </div>
            </div>
            
            <ul class="navbar-nav justify-content-end">
                <!-- Notifications -->
                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-icons cursor-pointer">notifications</i>
                        <span class="badge badge-sm bg-gradient-danger position-absolute top-0 start-100 translate-middle" id="notificationCount" style="display: none;">0</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="javascript:;">
                                <div class="d-flex py-1">
                                    <div class="my-auto">
                                        <img src="<?php echo base_url('assets/img/team-2.jpg'); ?>" class="avatar avatar-sm me-3" alt="notification">
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">
                                            <span class="font-weight-bold">การแจ้งเตือนใหม่</span>
                                        </h6>
                                        <p class="text-xs text-secondary mb-0">
                                            <i class="material-icons text-xs">schedule</i>
                                            13 นาทีที่แล้ว
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- User Profile -->
                <li class="nav-item dropdown pe-2 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body font-weight-bold px-0" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="material-icons">account_circle</i>
                        <span class="d-sm-inline d-none ms-1">
                            <?php 
                            $user_data = $this->session->userdata();
                            if (isset($user_data['fname_th']) && isset($user_data['lname_th'])) {
                                echo $user_data['fname_th'] . ' ' . $user_data['lname_th'];
                            } else {
                                echo 'ผู้ใช้งาน';
                            }
                            ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item border-radius-md" href="<?php echo site_url('profile'); ?>">
                                <div class="d-flex py-1">
                                    <div class="avatar avatar-sm bg-gradient-secondary me-3 my-auto">
                                        <i class="material-icons text-white">person</i>
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">โปรไฟล์</h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item border-radius-md" href="<?php echo site_url('settings'); ?>">
                                <div class="d-flex py-1">
                                    <div class="avatar avatar-sm bg-gradient-secondary me-3 my-auto">
                                        <i class="material-icons text-white">settings</i>
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">การตั้งค่า</h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item border-radius-md" href="<?php echo site_url('auth/logout'); ?>">
                                <div class="d-flex py-1">
                                    <div class="avatar avatar-sm bg-gradient-danger me-3 my-auto">
                                        <i class="material-icons text-white">logout</i>
                                    </div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">ออกจากระบบ</h6>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Mobile Menu Toggle -->
                <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                    <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </a>
                </li>
                
                <!-- Settings -->
                <li class="nav-item px-3 d-flex align-items-center">
                    <a href="<?php echo site_url('settings'); ?>" class="nav-link text-body p-0">
                        <i class="material-icons fixed-plugin-button-nav cursor-pointer">settings</i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- End Navbar -->

