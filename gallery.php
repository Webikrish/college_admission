<?php
// Start session for user authentication
session_start();

// Database connection
$host = '127.0.0.1';
$dbname = 'krish_college';
$username = 'root'; // Change as per your setup
$password = ''; // Change as per your setup

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get all active gallery items
$stmt = $pdo->prepare("SELECT * FROM gallery WHERE is_active = 1 ORDER BY uploaded_at DESC");
$stmt->execute();
$galleryItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all active gallery videos
$videoStmt = $pdo->prepare("SELECT * FROM gallery_videos WHERE is_active = 1 ORDER BY uploaded_at DESC");
$videoStmt->execute();
$galleryVideos = $videoStmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories for images
$imageCategories = array_unique(array_column($galleryItems, 'category'));

// Get unique categories for videos
$videoCategories = array_unique(array_column($galleryVideos, 'category'));
$allCategories = array_unique(array_merge($imageCategories, $videoCategories));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Krish College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #7f8c8d;
            --video-color: #9b59b6;
            --image-color: #2ecc71;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-text);
            background-color: var(--light-bg);
        }

        .gallery-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 80px 0 40px;
            margin-bottom: 40px;
        }

        .gallery-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .gallery-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Gallery Tabs */
        .gallery-tabs {
            background: white;
            border-radius: 15px;
            padding: 0;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .gallery-tab {
            padding: 15px 30px;
            background: transparent;
            border: none;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--light-text);
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .gallery-tab:hover {
            color: var(--primary-color);
        }

        .gallery-tab.active {
            color: var(--secondary-color);
            border-bottom: 3px solid var(--secondary-color);
            background: rgba(52, 152, 219, 0.05);
        }

        /* Filter Buttons */
        .filter-buttons {
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .filter-btn {
            background: white;
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        /* Content Sections */
        .content-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Gallery Items */
        .gallery-item {
            margin-bottom: 30px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            background: white;
            height: 100%;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        /* Image Items */
        .gallery-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover .gallery-image {
            transform: scale(1.05);
        }

        /* Video Items */
        .video-thumbnail-container {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            background: #000;
        }

        .video-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
            transition: all 0.5s ease;
        }

        .video-play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
            background: rgba(155, 89, 182, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .video-play-button:hover {
            background: var(--video-color);
            transform: translate(-50%, -50%) scale(1.1);
        }

        .video-source-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .gallery-item:hover .video-thumbnail {
            transform: scale(1.05);
            opacity: 1;
        }

        /* Content Styling */
        .gallery-content {
            padding: 20px;
        }

        .gallery-category {
            display: inline-block;
            background: var(--secondary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .image-category {
            background: var(--image-color);
        }

        .video-category {
            background: var(--video-color);
        }

        .gallery-item-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .gallery-item-description {
            color: var(--light-text);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .gallery-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 0.85rem;
            color: var(--light-text);
        }

        .video-duration {
            background: var(--video-color);
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: 600;
        }

        /* Empty States */
        .empty-gallery {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .empty-gallery i {
            font-size: 4rem;
            color: var(--light-text);
            margin-bottom: 20px;
        }

        .empty-gallery h3 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        /* Modals */
        .gallery-modal .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .gallery-modal-img {
            width: 100%;
            max-height: 70vh;
            object-fit: contain;
        }

        .video-modal iframe {
            width: 100%;
            height: 500px;
            border: none;
            border-radius: 10px;
        }

        /* Footer */
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--secondary-color);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .back-to-top:hover {
            background: var(--accent-color);
            transform: translateY(-5px);
            color: white;
        }

        /* Statistics */
        .gallery-stats {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-count {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--light-text);
        }

        .images-stat {
            color: var(--image-color);
            background: rgba(46, 204, 113, 0.1);
        }

        .videos-stat {
            color: var(--video-color);
            background: rgba(155, 89, 182, 0.1);
        }

        @media (max-width: 768px) {
            .gallery-title {
                font-size: 2.2rem;
            }
            
            .gallery-header {
                padding: 60px 0 30px;
            }
            
            .gallery-tabs {
                flex-direction: column;
            }
            
            .gallery-tab {
                width: 100%;
                text-align: center;
                border-bottom: 1px solid #eee;
            }
            
            .filter-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-btn {
                width: 80%;
                margin-bottom: 10px;
            }
            
            .video-modal iframe {
                height: 300px;
            }
            
            .stat-count {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
   

    <!-- Header -->
    <header class="gallery-header text-center">
        <div class="container">
            <h1 class="gallery-title">College Gallery</h1>
            <p class="gallery-subtitle">Explore our campus life, events, infrastructure, and student activities through images and videos.</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Statistics -->
        <div class="gallery-stats">
            <div class="stat-item images-stat">
                <div class="stat-count"><?php echo count($galleryItems); ?></div>
                <div class="stat-label">Images</div>
            </div>
            <div class="stat-item videos-stat">
                <div class="stat-count"><?php echo count($galleryVideos); ?></div>
                <div class="stat-label">Videos</div>
            </div>
            <div class="stat-item">
                <div class="stat-count"><?php echo count($allCategories); ?></div>
                <div class="stat-label">Categories</div>
            </div>
        </div>

        <!-- Gallery Tabs -->
        

        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All Categories</button>
            <?php foreach($allCategories as $category): ?>
                <?php if(!empty($category)): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars($category); ?>">
                        <?php echo ucfirst(htmlspecialchars($category)); ?>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- All Media Section -->
        <div class="content-section active" id="all-content">
            <!-- Images Grid -->
            <div class="row" id="images-container">
                <?php if(count($galleryItems) > 0): ?>
                    <?php foreach($galleryItems as $item): ?>
                        <div class="col-lg-4 col-md-6 gallery-col" data-type="image" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                            <div class="gallery-item">
                                <div class="gallery-image-container" style="overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                         class="gallery-image"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imageModal"
                                         data-img="<?php echo htmlspecialchars($item['image_url']); ?>"
                                         data-title="<?php echo htmlspecialchars($item['title']); ?>"
                                         data-description="<?php echo htmlspecialchars($item['description']); ?>"
                                         data-category="<?php echo htmlspecialchars($item['category']); ?>">
                                </div>
                                <div class="gallery-content">
                                    <span class="gallery-category image-category"><?php echo ucfirst(htmlspecialchars($item['category'])); ?></span>
                                    <h3 class="gallery-item-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                                    <?php if($item['description']): ?>
                                        <p class="gallery-item-description"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <?php endif; ?>
                                    <div class="gallery-meta">
                                        <span><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($item['uploaded_at'])); ?></span>
                                        <span><i class="fas fa-image"></i> Image</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-gallery">
                            <i class="far fa-images"></i>
                            <h3>No Images Available</h3>
                            <p>Check back soon for updates to our gallery.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Videos Grid -->
            <div class="row mt-5" id="videos-container">
                <?php if(count($galleryVideos) > 0): ?>
                    <?php foreach($galleryVideos as $video): ?>
                        <div class="col-lg-4 col-md-6 gallery-col" data-type="video" data-category="<?php echo htmlspecialchars($video['category']); ?>">
                            <div class="gallery-item">
                                <div class="video-thumbnail-container">
                                    <?php if($video['thumbnail_url']): ?>
                                        <img src="<?php echo htmlspecialchars($video['thumbnail_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($video['title']); ?>" 
                                             class="video-thumbnail">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);"></div>
                                    <?php endif; ?>
                                    
                                    <button class="video-play-button" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#videoModal"
                                            data-video-source="<?php echo htmlspecialchars($video['video_source']); ?>"
                                            data-video-url="<?php echo htmlspecialchars($video['video_url']); ?>"
                                            data-title="<?php echo htmlspecialchars($video['title']); ?>"
                                            data-description="<?php echo htmlspecialchars($video['description']); ?>"
                                            data-category="<?php echo htmlspecialchars($video['category']); ?>">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    
                                    <div class="video-source-badge">
                                        <?php echo strtoupper(htmlspecialchars($video['video_source'])); ?>
                                    </div>
                                    
                                    <?php if($video['duration']): ?>
                                        <div class="video-duration" style="position: absolute; bottom: 15px; left: 15px;">
                                            <?php echo htmlspecialchars($video['duration']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="gallery-content">
                                    <span class="gallery-category video-category"><?php echo ucfirst(htmlspecialchars($video['category'])); ?></span>
                                    <h3 class="gallery-item-title"><?php echo htmlspecialchars($video['title']); ?></h3>
                                    <?php if($video['description']): ?>
                                        <p class="gallery-item-description"><?php echo htmlspecialchars($video['description']); ?></p>
                                    <?php endif; ?>
                                    <div class="gallery-meta">
                                        <span><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($video['uploaded_at'])); ?></span>
                                        <span><i class="fas fa-eye"></i> <?php echo intval($video['views_count']); ?> views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-gallery">
                            <i class="fas fa-video-slash"></i>
                            <h3>No Videos Available</h3>
                            <p>Check back soon for video updates.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Images Only Section -->
        <div class="content-section" id="images-content">
            <div class="row" id="images-only-container">
                <!-- Same as images in all-content -->
                <?php include 'images_grid.php'; ?>
            </div>
        </div>

        <!-- Videos Only Section -->
        <div class="content-section" id="videos-content">
            <div class="row" id="videos-only-container">
                <!-- Same as videos in all-content -->
                <?php include 'videos_grid.php'; ?>
            </div>
        </div>
    </main>

    <!-- Image Modal -->
    <div class="modal fade gallery-modal" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="" class="gallery-modal-img mb-3" id="modalImage">
                    <h4 id="modalTitle"></h4>
                    <p id="modalDescription" class="text-muted"></p>
                    <div class="d-flex justify-content-between mt-3">
                        <span class="badge bg-success" id="modalCategory"></span>
                        <a href="#" class="btn btn-outline-primary" id="modalDownload" download>
                            <i class="fas fa-download me-2"></i>Download
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal -->
    <div class="modal fade gallery-modal video-modal" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModalLabel">Video Player</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="videoPlayerContainer"></div>
                    <div class="mt-3">
                        <h4 id="videoModalTitle"></h4>
                        <p id="videoModalDescription" class="text-muted"></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge bg-purple" id="videoModalCategory"></span>
                            <div>
                                <i class="fas fa-eye me-2"></i>
                                <span id="videoViewsCount">0</span> views
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Krish College</h5>
                    <p>Providing quality education and building future leaders since 1995.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light">Home</a></li>
                        <li><a href="courses.php" class="text-light">Courses</a></li>
                        <li><a href="gallery.php" class="text-light">Gallery</a></li>
                        <li><a href="contact.php" class="text-light">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt"></i> Krish College, Chennai, Tamil Nadu</p>
                    <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                    <p><i class="fas fa-envelope"></i> info@krishcollege.edu</p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> Krish College. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript for Gallery Functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab Switching
            const tabs = document.querySelectorAll('.gallery-tab');
            const contentSections = document.querySelectorAll('.content-section');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show target section
                    contentSections.forEach(section => {
                        section.classList.remove('active');
                        if(section.id === targetId) {
                            section.classList.add('active');
                        }
                    });
                });
            });
            
            // Filter functionality
            const filterButtons = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-col');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Filter items based on active section
                    const activeSection = document.querySelector('.content-section.active').id;
                    
                    galleryItems.forEach(item => {
                        const itemCategory = item.getAttribute('data-category');
                        const itemType = item.getAttribute('data-type');
                        let shouldShow = false;
                        
                        // Check if item belongs to active section
                        if(activeSection === 'all-content') {
                            shouldShow = true;
                        } else if(activeSection === 'images-content' && itemType !== 'image') {
                            shouldShow = false;
                        } else if(activeSection === 'videos-content' && itemType !== 'video') {
                            shouldShow = false;
                        } else {
                            shouldShow = true;
                        }
                        
                        // Apply category filter
                        if(shouldShow && filterValue !== 'all' && itemCategory !== filterValue) {
                            shouldShow = false;
                        }
                        
                        item.style.display = shouldShow ? 'block' : 'none';
                    });
                });
            });
            
            // Back to top button
            const backToTopButton = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.style.display = 'flex';
                } else {
                    backToTopButton.style.display = 'none';
                }
            });
            
            backToTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            
            // Image modal functionality
            const imageModal = document.getElementById('imageModal');
            if (imageModal) {
                imageModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const imageUrl = button.getAttribute('data-img');
                    const title = button.getAttribute('data-title');
                    const description = button.getAttribute('data-description');
                    const category = button.getAttribute('data-category');
                    
                    document.getElementById('modalImage').src = imageUrl;
                    document.getElementById('modalTitle').textContent = title;
                    document.getElementById('modalDescription').textContent = description;
                    document.getElementById('modalCategory').textContent = category;
                    document.getElementById('modalDownload').href = imageUrl;
                });
            }
            
            // Video modal functionality
            const videoModal = document.getElementById('videoModal');
            if (videoModal) {
                videoModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const videoSource = button.getAttribute('data-video-source');
                    const videoUrl = button.getAttribute('data-video-url');
                    const title = button.getAttribute('data-title');
                    const description = button.getAttribute('data-description');
                    const category = button.getAttribute('data-category');
                    
                    let videoEmbed = '';
                    
                    switch(videoSource) {
                        case 'youtube':
                            // Extract YouTube video ID
                            let videoId = videoUrl;
                            if(videoUrl.includes('youtu.be/')) {
                                videoId = videoUrl.split('youtu.be/')[1];
                            } else if(videoUrl.includes('v=')) {
                                videoId = videoUrl.split('v=')[1];
                                const ampersandPosition = videoId.indexOf('&');
                                if(ampersandPosition !== -1) {
                                    videoId = videoId.substring(0, ampersandPosition);
                                }
                            }
                            videoEmbed = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
                            break;
                            
                        case 'vimeo':
                            // Extract Vimeo video ID
                            const vimeoId = videoUrl.split('vimeo.com/')[1];
                            videoEmbed = `<iframe src="https://player.vimeo.com/video/${vimeoId}?autoplay=1" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>`;
                            break;
                            
                        case 'direct':
                            videoEmbed = `<video controls autoplay style="width:100%; height:500px; border-radius:10px;">
                                <source src="${videoUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>`;
                            break;
                    }
                    
                    document.getElementById('videoPlayerContainer').innerHTML = videoEmbed;
                    document.getElementById('videoModalTitle').textContent = title;
                    document.getElementById('videoModalDescription').textContent = description;
                    document.getElementById('videoModalCategory').textContent = category;
                });
                
                // Clear video when modal closes
                videoModal.addEventListener('hidden.bs.modal', function() {
                    document.getElementById('videoPlayerContainer').innerHTML = '';
                });
            }
            
            // Add fade-in animation for gallery items
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            galleryItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(item);
            });
        });
    </script>
</body>
</html>