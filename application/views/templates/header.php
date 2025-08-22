<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="<?php echo base_url('assets/img/apple-icon.png'); ?>">
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/favicon.png'); ?>">
    <title><?php echo isset($title) ? $title : 'ระบบพยาบาล Dashboard'; ?></title>
    
    <!-- Fonts and icons -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Sarabun:300,400,500,700,900|Roboto+Slab:400,700" />
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="https://demos.creative-tim.com/material-dashboard/assets/css/material-dashboard.css?v=3.0.0" rel="stylesheet" />
    
    <!-- Custom CSS for Thai language support -->
    <style>
        body, .card, .table, .btn, .form-control, .nav-link {
            font-family: 'Sarabun', sans-serif !important;
        }
        
        .material-icons-round {
            font-family: 'Material Icons Round' !important;
        }
        
        .bg-gradient-primary {
            background-image: linear-gradient(195deg, #42424a 0%, #191919 100%);
        }
        
        .bg-gradient-success {
            background-image: linear-gradient(195deg, #66BB6A 0%, #43A047 100%);
        }
        
        .bg-gradient-warning {
            background-image: linear-gradient(195deg, #FFA726 0%, #FB8C00 100%);
        }
        
        .bg-gradient-danger {
            background-image: linear-gradient(195deg, #EF5350 0%, #E53935 100%);
        }
        
        .bg-gradient-info {
            background-image: linear-gradient(195deg, #49a3f1 0%, #1A73E8 100%);
        }
        
        .card {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: none;
        }
        
        .icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-shape {
            border-radius: 0.75rem;
        }
        
        .border-radius-xl {
            border-radius: 0.75rem;
        }
        
        .shadow-primary {
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(64, 64, 64, 0.4);
        }
        
        .shadow-success {
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(76, 175, 80, 0.4);
        }
        
        .shadow-warning {
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(255, 152, 0, 0.4);
        }
        
        .shadow-danger {
            box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 0 7px 10px -5px rgba(244, 67, 54, 0.4);
        }
        
        .text-gradient {
            background: linear-gradient(195deg, #42424a 0%, #191919 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .text-success {
            color: #4caf50 !important;
        }
        
        .text-warning {
            color: #ff9800 !important;
        }
        
        .text-danger {
            color: #f44336 !important;
        }
        
        .text-info {
            color: #2196f3 !important;
        }
        
        .opacity-10 {
            opacity: 1 !important;
        }
        
        .chart-canvas {
            max-height: 170px;
        }
        
        .table th {
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
        }
        
        .badge {
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 0.5rem;
            padding: 0.5em 0.75em;
        }
        
        .timeline {
            position: relative;
        }
        
        .timeline-block {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .timeline-step {
            position: absolute;
            left: 0;
            top: 0;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        
        .timeline-content {
            margin-left: 40px;
        }
        
        .cursor-pointer {
            cursor: pointer;
        }
        
        .z-index-2 {
            z-index: 2;
        }
        
        .mt-n4 {
            margin-top: -1.5rem !important;
        }
        
        .pe-1 {
            padding-right: 0.25rem !important;
        }
        
        .ps-2 {
            padding-left: 0.5rem !important;
        }
        
        .ms-1 {
            margin-left: 0.25rem !important;
        }
        
        .me-1 {
            margin-right: 0.25rem !important;
        }
        
        .me-2 {
            margin-right: 0.5rem !important;
        }
    </style>
</head>

<body class="g-sidenav-show bg-gray-200">
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">หน้าหลัก</a></li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Dashboard</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">Dashboard - ระบบพยาบาล</h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        <div class="input-group input-group-outline">
                            <label class="form-label">ค้นหา...</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <ul class="navbar-nav justify-content-end">
                        <li class="nav-item d-flex align-items-center">
                            <a class="btn btn-outline-primary btn-sm mb-0 me-3" target="_blank" href="#">
                                <span class="material-icons-round">account_circle</span>
                                โปรไฟล์
                            </a>
                        </li>
                        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item px-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0">
                                <span class="material-icons-round fixed-plugin-button-nav cursor-pointer">settings</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown pe-2 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-icons-round">notifications</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                                <li class="mb-2">
                                    <a class="dropdown-item border-radius-md" href="javascript:;">
                                        <div class="d-flex py-1">
                                            <div class="my-auto">
                                                <span class="material-icons-round">email</span>
                                            </div>
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="text-sm font-weight-normal mb-1">
                                                    <span class="font-weight-bold">ข้อความใหม่</span> จากผู้ใช้งาน
                                                </h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    <span class="material-icons-round">schedule</span>
                                                    13 นาทีที่แล้ว
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->
        
        <div class="container-fluid py-4">

