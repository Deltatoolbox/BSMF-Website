<?php
// Configuration
$newsDirectory = 'news/';
$galleryDirectory = 'images/gallery/';

// Helper function to get all news files
function getNewsFiles($dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        return [];
    }
    
    $files = array_diff(scandir($dir), ['.', '..']);
    $newsFiles = [];
    
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) == 'txt') {
            $newsFiles[] = $file;
        }
    }
    
    // Sort by modification time (newest first)
    usort($newsFiles, function($a, $b) use ($dir) {
        return filemtime($dir . $b) - filemtime($dir . $a);
    });
    
    return $newsFiles;
}

// Helper function to get all gallery images
function getGalleryImages($dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        return [];
    }
    
    $files = array_diff(scandir($dir), ['.', '..']);
    $images = [];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    foreach ($files as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, $allowedExtensions)) {
            $images[] = $file;
        }
    }
    
    return $images;
}

// Get news and gallery data
$newsFiles = getNewsFiles($newsDirectory);
$galleryImages = getGalleryImages($galleryDirectory);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSMF Battalion - The Very Special Operators</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Pathway+Extreme:wght@700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for new features */
        .tab-container {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .tab-button {
            padding: 0.8rem 1.5rem;
            background: rgba(0, 0, 0, 0.5);
            color: #cccccc;
            border: 2px solid #4a4a4a;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .tab-button.active {
            background: #4a4a4a;
            color: #ffffff;
        }
        
        .tab-button:hover {
            background: #4a4a4a;
            color: #ffffff;
        }
        
        .tab-content {
            display: none;
            animation: fadeIn 0.6s ease-out;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* News styles */
        .news-item {
            background: rgba(0, 0, 0, 0.3);
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 4px solid #4a4a4a;
            transition: all 0.3s ease;
        }
        
        .news-item:hover {
            background: rgba(0, 0, 0, 0.5);
            border-left-color: #666666;
            transform: translateX(5px);
        }
        
        .news-title {
            font-size: 1.5rem;
            color: #ffffff;
            margin-bottom: 0.5rem;
            font-family: 'Pathway Extreme', sans-serif;
        }
        
        .news-date {
            color: #888888;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .news-content {
            color: #cccccc;
            line-height: 1.8;
        }
        
        /* Gallery styles */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            border: 2px solid #4a4a4a;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            border-color: #666666;
        }
        
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        .gallery-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.8);
            color: #ffffff;
            padding: 1rem;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-caption {
            transform: translateY(0);
        }
        
        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            cursor: pointer;
        }
        
        .lightbox img {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.8);
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 40px;
            font-size: 40px;
            color: #ffffff;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .lightbox-close:hover {
            color: #cccccc;
        }
        
        .no-content {
            text-align: center;
            color: #888888;
            padding: 3rem;
            font-style: italic;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">BSMF BATTALION</div>
        <nav>
            <ul>
                <li><a href="#mission">Mission</a></li>
                <li><a href="#selection">Selection</a></li>
                <li><a href="#news">News</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#rules">Rules</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="main">
            <h1>VERY SPECIAL OPERATORS</h1>
            <p class="subtitle">Professional. Dedicated. Invincible. Back. Stabbing. Mother. Fuckers!!</p>
            <a href="#mission" class="button">VIEW MISSION OBJECTIVES</a>
        </section>

        <section id="mission">
            <h2>Our Mission</h2>
            <p>The <strong>BSMF Battalion</strong> is an elite unit dedicated to the most critical and demanding operations. We operate in all environments, focusing on precision and discretion. Our mission is to protect and neutralize threats where other forces cannot.</p>
            <p>We demand total loyalty and exceptional skills from our operators.</p>
        </section>

        <section id="selection">
            <h2>Selection & Training</h2>
            <p>The process of joining the BSMF is extremely rigorous. Only those with unwavering mental fortitude and physical endurance will succeed.</p>
            <ul>
                <li>Phase 1: Physical and Psychological Assessments</li>
                <li>Phase 2: Extended Field Exercise and Stress Testing</li>
                <li>Phase 3: Specialist Training (CQB, Marksmanship, Infiltration)</li>
            </ul>
        </section>
        
        <section id="news">
            <h2>News & Updates</h2>
            <?php if (empty($newsFiles)): ?>
                <div class="no-content">
                    <p>No news available at the moment. Check back later for updates.</p>
                </div>
            <?php else: ?>
                <?php foreach ($newsFiles as $newsFile): ?>
                    <?php
                    $filePath = $newsDirectory . $newsFile;
                    $content = file_get_contents($filePath);
                    $lines = explode("\n", $content);
                    $title = $lines[0] ?? 'Untitled';
                    $date = date("F j, Y", filemtime($filePath));
                    $newsContent = implode("\n", array_slice($lines, 1));
                    ?>
                    <div class="news-item">
                        <h3 class="news-title"><?php echo htmlspecialchars($title); ?></h3>
                        <div class="news-date">Posted on <?php echo $date; ?></div>
                        <div class="news-content"><?php echo nl2br(htmlspecialchars($newsContent)); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
        
        <section id="gallery">
            <h2>Operations Gallery</h2>
            <div class="tab-container">
                <button class="tab-button active" onclick="showTab('combat')">Combat Operations</button>
                <button class="tab-button" onclick="showTab('training')">Training</button>
                <button class="tab-button" onclick="showTab('equipment')">Equipment</button>
            </div>
            
            <div id="combat" class="tab-content active">
                <?php if (empty($galleryImages)): ?>
                    <div class="no-content">
                        <p>No images available in the gallery.</p>
                    </div>
                <?php else: ?>
                    <div class="gallery-grid">
                        <?php foreach ($galleryImages as $image): ?>
                            <?php
                            $imageName = pathinfo($image, PATHINFO_FILENAME);
                            $imageName = str_replace(['_', '-'], ' ', $imageName);
                            $imageName = ucwords($imageName);
                            ?>
                            <div class="gallery-item" onclick="openLightbox('<?php echo $galleryDirectory . $image; ?>')">
                                <img src="<?php echo $galleryDirectory . $image; ?>" alt="<?php echo htmlspecialchars($imageName); ?>">
                                <div class="gallery-caption"><?php echo htmlspecialchars($imageName); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div id="training" class="tab-content">
                <div class="no-content">
                    <p>Training content coming soon.</p>
                </div>
            </div>
            
            <div id="equipment" class="tab-content">
                <div class="no-content">
                    <p>Equipment content coming soon.</p>
                </div>
            </div>
        </section>
        
        <section id="rules">
            <h2>Rules of Engagement</h2>
            <ul>
                <li>Rule 1: Mission comes first, always</li>
                <li>Rule 2: Never leave a man behind</li>
                <li>Rule 3: Maintain operational security at all times</li>
                <li>Rule 4: Adapt, improvise, overcome</li>
                <li>Rule 5: Trust your team with your life</li>
            </ul>
        </section>
        
        <section id="contact">
            <h2>Contact</h2>
            <p>For confidential inquiries regarding recruitment or operations, please use the designated encrypted channels.</p>
            <div class="contact-actions">
                <a href="https://discord.gg/UVVv82znHn" class="discord-button" target="_blank">
                    <span class="discord-icon">📢</span>
                    Join Discord Server
                </a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 BSMF Battalion - [BSMF]ARctic. All Rights Reserved.</p>
    </footer>
    
    <!-- Lightbox -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-img" src="" alt="">
    </div>
    
    <script>
        // Tab functionality
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab
            const selectedTab = document.getElementById(tabName);
            if (selectedTab) {
                selectedTab.classList.add('active');
            }
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        // Lightbox functionality
        function openLightbox(imageSrc) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            lightboxImg.src = imageSrc;
            lightbox.style.display = 'block';
        }
        
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
        }
        
        // Close lightbox with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>

</body>
</html>