<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ระบบฐานข้อมูลพยาบาล</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-800">ระบบฐานข้อมูลพยาบาล</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">สวัสดี, <?php echo htmlspecialchars($current_user['fname_th'] . ' ' . $current_user['lname_th']); ?></span>
                    <?php if ($this->session->userdata('role') == 'admin'): ?>
                        <a href="<?php echo site_url('admin'); ?>" class="text-blue-600 hover:text-blue-800">จัดการผู้ใช้งาน</a>
                    <?php endif; ?>
                    <a href="<?php echo site_url('auth/logout'); ?>" class="text-red-600 hover:text-red-800">ออกจากระบบ</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 px-4">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h2>
            <p class="text-gray-600">ภาพรวมของระบบฐานข้อมูลพยาบาล</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">ผู้ใช้งานทั้งหมด</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($total_users); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Departments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">หน่วยงาน</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($total_departments); ?></p>
                    </div>
                </div>
            </div>

            <!-- Total Assessments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">แบบประเมิน</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($total_assessments); ?></p>
                    </div>
                </div>
            </div>

            <!-- SPST-20 Assessments -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">แบบวัดความเครียด</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($assessment_stats['spst20']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Assessment Menu -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">แบบประเมินสุขภาพ</h3>
                <div class="space-y-3">
                    <a href="<?php echo site_url('assessment/spst20'); ?>" class="block w-full text-left px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition duration-200">
                        แบบวัดความเครียด (SPST-20)
                    </a>
                    <a href="<?php echo site_url('assessment/burnout'); ?>" class="block w-full text-left px-4 py-2 bg-orange-50 text-orange-700 rounded-lg hover:bg-orange-100 transition duration-200">
                        แบบประเมินภาวะหมดไฟ (Burnout)
                    </a>
                    <a href="<?php echo site_url('assessment/depression'); ?>" class="block w-full text-left px-4 py-2 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition duration-200">
                        แบบคัดกรองโรคซึมเศร้า (2Q)
                    </a>
                </div>
            </div>

            <!-- Service Statistics -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">สถิติการให้บริการ</h3>
                <div class="space-y-3">
                    <a href="<?php echo site_url('service_stats/daily'); ?>" class="block w-full text-left px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition duration-200">
                        บันทึกข้อมูลประจำวัน
                    </a>
                    <a href="<?php echo site_url('service_stats/monthly'); ?>" class="block w-full text-left px-4 py-2 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 transition duration-200">
                        บันทึกข้อมูลประจำเดือน
                    </a>
                </div>
            </div>

            <!-- Admin Functions -->
            <?php if ($this->session->userdata('role') == 'admin'): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">การจัดการระบบ</h3>
                <div class="space-y-3">
                    <a href="<?php echo site_url('admin'); ?>" class="block w-full text-left px-4 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition duration-200">
                        จัดการผู้ใช้งาน
                    </a>
                    <a href="<?php echo site_url('reports'); ?>" class="block w-full text-left px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition duration-200">
                        รายงานสรุป
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">กิจกรรมล่าสุด</h3>
            </div>
            <div class="p-6">
                <?php if (empty($recent_assessments)): ?>
                    <p class="text-gray-500 text-center py-4">ยังไม่มีการประเมินในระบบ</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($recent_assessments as $assessment): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">
                                        <?php echo htmlspecialchars($assessment['fname_th'] . ' ' . $assessment['lname_th']); ?>
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        ทำแบบประเมิน: 
                                        <?php 
                                        $types = array(
                                            'spst20' => 'แบบวัดความเครียด (SPST-20)',
                                            'burnout' => 'แบบประเมินภาวะหมดไฟ (Burnout)',
                                            'depression' => 'แบบคัดกรองโรคซึมเศร้า (2Q)'
                                        );
                                        echo isset($types[$assessment['type']]) ? $types[$assessment['type']] : $assessment['type'];
                                        ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">
                                        <?php echo date('d/m/Y H:i', strtotime($assessment['assessment_date'])); ?>
                                    </p>
                                    <p class="text-sm font-medium text-blue-600">
                                        คะแนน: <?php echo $assessment['total_score']; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

