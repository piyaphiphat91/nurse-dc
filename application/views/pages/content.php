<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <?php if (!empty($meta_keywords)): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo current_url(); ?>">
    <?php if (!empty($content['featured_image'])): ?>
    <meta property="og:image" content="<?php echo $content['featured_image']; ?>">
    <?php endif; ?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .content-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
        }
        
        .content-meta {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        .content-body {
            font-size: 1.1rem;
            line-height: 1.8;
        }
        
        .content-body img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
        
        .content-body h1, .content-body h2, .content-body h3,
        .content-body h4, .content-body h5, .content-body h6 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .content-body p {
            margin-bottom: 1.5rem;
        }
        
        .content-body blockquote {
            border-left: 4px solid #007bff;
            padding-left: 1rem;
            margin: 1.5rem 0;
            font-style: italic;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
        }
        
        .category-badge {
            background: #007bff;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            text-decoration: none;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        
        .category-badge:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
        }
        
        .related-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
        }
        
        .related-item {
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 0;
        }
        
        .related-item:last-child {
            border-bottom: none;
        }
        
        .related-item h6 {
            margin-bottom: 0.5rem;
        }
        
        .related-item a {
            text-decoration: none;
            color: #333;
        }
        
        .related-item a:hover {
            color: #007bff;
        }
        
        .share-buttons {
            position: sticky;
            top: 20px;
        }
        
        .share-btn {
            display: block;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: white;
            text-align: center;
            line-height: 50px;
            margin-bottom: 10px;
            text-decoration: none;
            transition: transform 0.2s;
        }
        
        .share-btn:hover {
            transform: scale(1.1);
            color: white;
            text-decoration: none;
        }
        
        .share-facebook { background: #3b5998; }
        .share-twitter { background: #1da1f2; }
        .share-line { background: #00c300; }
        .share-copy { background: #6c757d; }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
        }
        
        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            color: white;
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        .featured-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        @media (max-width: 768px) {
            .content-header {
                padding: 2rem 0;
            }
            
            .share-buttons {
                position: static;
                display: flex;
                justify-content: center;
                margin: 2rem 0;
            }
            
            .share-btn {
                margin: 0 5px;
            }
        }
    </style>
</head>
<body>

<!-- Content Header -->
<div class="content-header">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?php echo base_url(); ?>">
                        <i class="fas fa-home"></i> หน้าหลัก
                    </a>
                </li>
                <?php if (!empty($content_categories)): ?>
                    <?php foreach ($content_categories as $category): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('category/' . $category['slug']); ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo htmlspecialchars($content['title']); ?>
                </li>
            </ol>
        </nav>
        
        <!-- Title and Meta -->
        <div class="row">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">
                    <?php echo htmlspecialchars($content['title']); ?>
                </h1>
                
                <?php if (!empty($content['excerpt'])): ?>
                    <p class="lead mb-4">
                        <?php echo htmlspecialchars($content['excerpt']); ?>
                    </p>
                <?php endif; ?>
                
                <div class="content-meta">
                    <i class="fas fa-calendar me-2"></i>
                    <?php echo date('d F Y', strtotime($content['created_at'])); ?>
                    
                    <i class="fas fa-user ms-3 me-2"></i>
                    <?php echo htmlspecialchars($content['fname_th'] . ' ' . $content['lname_th']); ?>
                    
                    <?php if (!empty($content_categories)): ?>
                        <i class="fas fa-tags ms-3 me-2"></i>
                        <?php foreach ($content_categories as $category): ?>
                            <a href="<?php echo base_url('category/' . $category['slug']); ?>" class="category-badge">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <!-- Content -->
        <div class="col-lg-8">
            <!-- Featured Image -->
            <?php if (!empty($content['featured_image'])): ?>
                <img src="<?php echo $content['featured_image']; ?>" 
                     alt="<?php echo htmlspecialchars($content['title']); ?>" 
                     class="featured-image">
            <?php endif; ?>
            
            <!-- Content Body -->
            <div class="content-body">
                <?php echo $content['content']; ?>
            </div>
            
            <!-- Tags -->
            <?php if (!empty($content_categories)): ?>
                <div class="mt-5 pt-4 border-top">
                    <h6 class="mb-3">หมวดหมู่:</h6>
                    <?php foreach ($content_categories as $category): ?>
                        <a href="<?php echo base_url('category/' . $category['slug']); ?>" class="category-badge">
                            <i class="fas fa-tag me-1"></i>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Share Buttons (Mobile) -->
            <div class="d-lg-none">
                <div class="share-buttons">
                    <h6 class="text-center mb-3">แชร์เนื้อหา</h6>
                    <a href="#" class="share-btn share-facebook" onclick="shareOnFacebook()" title="แชร์บน Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="share-btn share-twitter" onclick="shareOnTwitter()" title="แชร์บน Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="share-btn share-line" onclick="shareOnLine()" title="แชร์บน LINE">
                        <i class="fab fa-line"></i>
                    </a>
                    <a href="#" class="share-btn share-copy" onclick="copyLink()" title="คัดลอกลิงก์">
                        <i class="fas fa-link"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Share Buttons (Desktop) -->
            <div class="d-none d-lg-block">
                <div class="share-buttons">
                    <h6 class="mb-3">แชร์เนื้อหา</h6>
                    <a href="#" class="share-btn share-facebook" onclick="shareOnFacebook()" title="แชร์บน Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="share-btn share-twitter" onclick="shareOnTwitter()" title="แชร์บน Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="share-btn share-line" onclick="shareOnLine()" title="แชร์บน LINE">
                        <i class="fab fa-line"></i>
                    </a>
                    <a href="#" class="share-btn share-copy" onclick="copyLink()" title="คัดลอกลิงก์">
                        <i class="fas fa-link"></i>
                    </a>
                </div>
            </div>
            
            <!-- Related Content -->
            <?php if (!empty($related_contents)): ?>
                <div class="related-content mt-4">
                    <h5 class="mb-3">
                        <i class="fas fa-newspaper me-2"></i>
                        เนื้อหาที่เกี่ยวข้อง
                    </h5>
                    
                    <?php foreach ($related_contents as $related): ?>
                        <div class="related-item">
                            <h6>
                                <a href="<?php echo base_url('page/' . $related['slug']); ?>">
                                    <?php echo htmlspecialchars($related['title']); ?>
                                </a>
                            </h6>
                            <?php if (!empty($related['excerpt'])): ?>
                                <p class="text-muted small mb-0">
                                    <?php echo character_limiter(strip_tags($related['excerpt']), 100); ?>
                                </p>
                            <?php endif; ?>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo date('d/m/Y', strtotime($related['created_at'])); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Back to Top -->
            <div class="text-center mt-4">
                <a href="#" class="btn btn-outline-primary" onclick="scrollToTop()">
                    <i class="fas fa-arrow-up me-1"></i>
                    กลับขึ้นด้านบน
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> ระบบจัดการเนื้อหา. สงวนลิขสิทธิ์.</p>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?php echo base_url('pages'); ?>" class="text-white me-3">เนื้อหาทั้งหมด</a>
                <a href="<?php echo base_url(); ?>" class="text-white">หน้าหลัก</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Share functions
function shareOnFacebook() {
    var url = encodeURIComponent(window.location.href);
    var title = encodeURIComponent('<?php echo addslashes($content['title']); ?>');
    window.open('https://www.facebook.com/sharer/sharer.php?u=' + url, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    var url = encodeURIComponent(window.location.href);
    var title = encodeURIComponent('<?php echo addslashes($content['title']); ?>');
    window.open('https://twitter.com/intent/tweet?url=' + url + '&text=' + title, '_blank', 'width=600,height=400');
}

function shareOnLine() {
    var url = encodeURIComponent(window.location.href);
    var title = encodeURIComponent('<?php echo addslashes($content['title']); ?>');
    window.open('https://social-plugins.line.me/lineit/share?url=' + url + '&text=' + title, '_blank', 'width=600,height=400');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        alert('คัดลอกลิงก์เรียบร้อยแล้ว');
    }, function() {
        // Fallback for older browsers
        var textArea = document.createElement('textarea');
        textArea.value = window.location.href;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('คัดลอกลิงก์เรียบร้อยแล้ว');
    });
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Add reading progress indicator
window.addEventListener('scroll', function() {
    var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var scrolled = (winScroll / height) * 100;
    
    // Create progress bar if it doesn't exist
    var progressBar = document.getElementById('reading-progress');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.id = 'reading-progress';
        progressBar.style.cssText = 'position: fixed; top: 0; left: 0; width: ' + scrolled + '%; height: 3px; background: #007bff; z-index: 9999; transition: width 0.1s;';
        document.body.appendChild(progressBar);
    } else {
        progressBar.style.width = scrolled + '%';
    }
});
</script>

</body>
</html>

