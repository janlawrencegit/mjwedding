<?php
    require_once 'config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    // Fetch location data
    $sql = "SELECT * FROM location LIMIT 1";
    $result = $conn->query($sql);
    $location = $result->fetch(PDO::FETCH_ASSOC);

    $sql1 = "SELECT * FROM event_info LIMIT 1";
    $result1 = $conn->query($sql1);
    $location1 = $result1->fetch(PDO::FETCH_ASSOC);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Join us for our special event celebration">
    <meta name="author" content="Event Organizer">
    <title>May and Lawrence</title>
	<link rel="icon" type="image/png" sizes="50x50" href="uploads/gallery/titleimg.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Playball&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
      <!-- Preconnect for faster image loading -->
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://images.unsplash.com">


    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body class="smooth-scroll">

    <!-- Side Navigation Dots -->
    <div class="side-nav-dots" id="sideNavDots">
        <a href="#hero" class="dot-link active" data-section="hero" data-tooltip="Home"></a>
        <a href="#save-date" class="dot-link" data-section="save-date" data-tooltip="Save the Date"></a>
        <a href="#attire" class="dot-link" data-section="attire" data-tooltip="Dress Code"></a>
        <a href="#location" class="dot-link" data-section="location" data-tooltip="Venue"></a>
        <a href="#gallery" class="dot-link" data-section="gallery" data-tooltip="Gallery"></a>
        <a href="#timeline" class="dot-link" data-section="timeline" data-tooltip="Schedule"></a>
        <a href="#guests" class="dot-link" data-section="guests" data-tooltip="Guests"></a>
        <a href="#rsvp" class="dot-link" data-section="rsvp" data-tooltip="RSVP"></a>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar" id="mainNavbar">
        <div class="nav-container">
            <div class="nav-header">
                <div class="nav-brand">
                    <a href="#hero" class="brand-link script-font" id="navEventTitle">May and Lawrence</a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>

            <!-- Navigation Menu -->
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item"><a href="#hero" class="nav-link active">Home</a></li>
                <li class="nav-item"><a href="#save-date" class="nav-link">Save the Date</a></li>
                <li class="nav-item"><a href="#attire" class="nav-link">Dress Code</a></li>
                <li class="nav-item"><a href="#location" class="nav-link">Venue</a></li>
                <li class="nav-item"><a href="#gallery" class="nav-link">Gallery</a></li>
                <li class="nav-item"><a href="#timeline" class="nav-link">Schedule</a></li>
                <li class="nav-item"><a href="#guests" class="nav-link">Guests</a></li>
                <li class="nav-item"><a href="#rsvp" class="nav-link nav-link-cta">RSVP</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <img id="heroImage" class="hero-image">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title-large" id="eventTitle">May and Lawrence Wedding</h1>
            <p class="hero-event-info" id="eventInfo">
                <span id="eventDate"><?php echo htmlspecialchars($location1['event_date']); ?></span>  |  <span id="venueName"><?php echo htmlspecialchars($location1['venue_date']); ?></span>
            </p>
            <a href="#rsvp" class="hero-rsvp-btn">RSVP</a>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- Save the Date Section -->
    <section id="save-date" class="section save-date-section">
        <div class="section-decoration">
            <div class="deco-ring ring-1"></div>
            <div class="deco-ring ring-2"></div>
            <div class="deco-sparkle sparkle-1"><i class="fas fa-sparkles"></i></div>
            <div class="deco-sparkle sparkle-2"><i class="fas fa-star"></i></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Save the Date</span>
            </h2>
            <div class="countdown-container">
                <div class="countdown-item">
                    <span class="countdown-number" id="days">0</span>
                    <span class="countdown-label">Days</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="hours">0</span>
                    <span class="countdown-label">Hours</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="minutes">0</span>
                    <span class="countdown-label">Minutes</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="seconds">0</span>
                    <span class="countdown-label">Seconds</span>
                </div>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <h3 class="script-font" style="font-size: 2.5rem; color: #8b4513;"><?php echo date('F j, Y', strtotime($location1['event_date'])); ?></h3>
            </div>
        </div>
    </section>

    <!-- Attire Section -->
    <section id="attire" class="section attire-section">
        <div class="section-decoration">
            <div class="deco-leaf leaf-1"><i class="fas fa-leaf"></i></div>
            <div class="deco-leaf leaf-2"><i class="fas fa-leaf"></i></div>
            <div class="deco-dot dot-pattern-1"></div>
            <div class="deco-dot dot-pattern-2"></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Attire</span>
            </h2>
            <div class="attire-content">
                <p class="attire-description" style="font-size: 1.1rem; line-height: 1.8; max-width: 800px; margin: 0 auto 50px;">
                    The dress code for the wedding is semi-formal. We are asking all of our guests to color coordinate and dress within the color palette of warm and cool earth tones. See below for color palette.
                </p>

                <!-- <div class="attire-gallery">
                    <div class="attire-row">
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=400" alt="Pink blazer outfit">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=400" alt="Mustard dress">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?w=400" alt="Brown suit">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=400" alt="Gray dress">
                        </div>
                    </div>
                    <div class="attire-row">
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1612424804768-452f4e4a9e67?w=400" alt="Rust dress">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1593030668990-39f1722c5188?w=400" alt="Beige suit">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?w=400" alt="Olive dress">
                        </div>
                        <div class="attire-image">
                            <img src="https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=400" alt="Tan blazer">
                        </div>
                    </div>
                </div> -->

                <!-- Male Color Palette -->
                <div style="margin-top: 40px;">
                    <h4 style="text-align: center; color: var(--text-dark); margin-bottom: 20px; font-size: 1.5rem;">For Gentlemen</h4>
                    <div class="color-palette" id="maleColorPalette">
                        <!-- Male colors will be loaded by JavaScript -->
                    </div>
                </div>

                <!-- Female Color Palette -->
                <div style="margin-top: 40px;">
                    <h4 style="text-align: center; color: var(--text-dark); margin-bottom: 20px; font-size: 1.5rem;">For Ladies</h4>
                    <div class="color-palette" id="femaleColorPalette">
                        <!-- Female colors will be loaded by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="location" class="section location-section">
        <div class="section-decoration">
            <div class="deco-map map-pin-1"><i class="fas fa-map-marker-alt"></i></div>
            <div class="deco-map map-pin-2"><i class="fas fa-location-dot"></i></div>
            <div class="deco-wave wave-1"></div>
            <div class="deco-wave wave-2"></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Venue</span>
            </h2>
            <div class="location-content">
                <div class="location-details">
                    <h3 class="venue-name" id="venueName"><?php echo htmlspecialchars($location['venue_name']); ?></h3>
                    <div class="address-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span id="venueAddress"><?php echo htmlspecialchars($location['address']); ?></span>
                    </div>
                    <div class="address-item">
                        <i class="fas fa-city"></i>
                        <span id="venueCity">
                            <?php
                            echo htmlspecialchars($location['city']);
                            if (!empty($location['zip_code'])) echo ' ' . htmlspecialchars($location['zip_code']);
                            ?>
                        </span>
                    </div>
                    <div class="address-item">
                        <i class="fas fa-directions"></i>
                        <span id="venueDirections"><?php echo htmlspecialchars($location['directions']); ?></span>
                    </div>
                </div>
                <div class="map-container">
                    <iframe
                        id="map"
                        src="https://www.google.com/maps?q=<?php echo $location['latitude']; ?>,<?php echo $location['longitude']; ?>&hl=es;z=14&output=embed"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section gallery-section">
        <div class="gallery-bg-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-heart heart-1"><i class="fas fa-heart"></i></div>
            <div class="decoration-heart heart-2"><i class="fas fa-heart"></i></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Our Moments</span>
            </h2>
            <p class="gallery-subtitle">Captured memories of our journey together</p>

            <!-- Gallery Grid -->
            <div class="gallery-grid" id="galleryGrid">
                <!-- Gallery items will be populated by JavaScript -->
            </div>
        </div>

        <!-- Lightbox Modal -->
        <div class="gallery-lightbox" id="galleryLightbox">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
            <button class="lightbox-prev" onclick="navigateLightbox(-1)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="lightbox-next" onclick="navigateLightbox(1)">
                <i class="fas fa-chevron-right"></i>
            </button>
            <div class="lightbox-content">
                <img id="lightboxImage" src="" alt="Gallery image">
            </div>
            <div class="lightbox-counter">
                <span id="lightboxCurrent">1</span> / <span id="lightboxTotal">1</span>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section id="timeline" class="section timeline-section">
        <div class="section-decoration">
            <div class="deco-clock clock-1"><i class="fas fa-clock"></i></div>
            <div class="deco-clock clock-2"><i class="fas fa-hourglass-half"></i></div>
            <div class="deco-swirl swirl-1"></div>
            <div class="deco-swirl swirl-2"></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Event Schedule</span>
            </h2>
            <div class="timeline-container" id="timelineContainer">
                <div class="timeline-line"></div>
                <!-- Timeline items will be populated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Guest List Section -->
    <section id="guests" class="section guest-list-section">
        <div class="section-decoration">
            <div class="deco-confetti confetti-1"></div>
            <div class="deco-confetti confetti-2"></div>
            <div class="deco-confetti confetti-3"></div>
            <div class="deco-flower flower-1"><i class="fas fa-spa"></i></div>
            <div class="deco-flower flower-2"><i class="fas fa-spa"></i></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">Our Honored Guests</span>
            </h2>
            <div class="waterfall-container" id="waterfallContainer">
                <!-- Guest cards will be populated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- RSVP Section -->
    <section id="rsvp" class="section rsvp-section">
        <div class="section-decoration">
            <div class="deco-envelope envelope-1"><i class="fas fa-envelope-open-text"></i></div>
            <div class="deco-envelope envelope-2"><i class="fas fa-paper-plane"></i></div>
            <div class="deco-heart-float heart-float-1"><i class="fas fa-heart"></i></div>
            <div class="deco-heart-float heart-float-2"><i class="fas fa-heart"></i></div>
            <div class="deco-heart-float heart-float-3"><i class="fas fa-heart"></i></div>
        </div>
        <div class="container-custom">
            <h2 class="section-title">
                <span class="script-font">RSVP</span>
            </h2>

            <!-- Important Notice -->
            <div style="max-width: 1500px; width: 95%; margin: 0 auto 30px; text-align: center;">
                <div style="background: #fff8e1; border-left: 4px solid #8b4513; padding: 25px 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <h4 style="color: #8b4513; margin: 0 0 15px 0; font-size: 1.3rem;">
                        <i class="fas fa-heart"></i> A Note From Us
                    </h4>
                    <p style="margin: 0; color: #666; line-height: 1.8; font-size: 1.05rem;">
                        We're so excited to celebrate with you! Due to our intimate venue size, we're keeping this celebration limited to those who received a personal invitation with an RSVP code. We hope you understand and look forward to sharing this special day with you!
                    </p>
                </div>
            </div>

            <div class="rsvp-container">
                <div id="alertSuccess" class="alert alert-success"></div>
                <div id="alertError" class="alert alert-error"></div>
                <div id="alertInfo" class="alert alert-info"></div>

                <form id="rsvpForm" onsubmit="submitRSVP(event)">
                    <!-- RSVP Code Field - First -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="rsvpCode">RSVP Code *</label>
                                <input type="text" class="form-control" id="rsvpCode" name="rsvpCode" required
                                       placeholder="Enter your invitation code (e.g., MJWED-ABC123)"
                                       style="text-transform: uppercase; letter-spacing: 1px;">
                                <small id="rsvpCodeInfo" style="color: #666; font-size: 0.9rem; display: block; margin-top: 5px;">
                                    <i class="fas fa-info-circle"></i> Your unique code was sent to you personally along with this invitation
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Guest Section -->
                    <div style="background: #f9f9f9; padding: 18px; border-radius: 10px; margin-bottom: 18px;">
                        <h4 style="color: var(--primary-gold); margin-bottom: 15px; font-size: 1.05rem;">
                            <i class="fas fa-user"></i> Primary Contact
                        </h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="guestName">Full Name *</label>
                                    <input type="text" class="form-control" id="guestName" name="guestName" required placeholder="Enter your full name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="your.email@example.com">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+63 912 345 6789">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Will you be attending? *</label>
                                    <div class="radio-group" style="display: flex; gap: 20px; flex-wrap: wrap;">
                                        <div class="radio-option" style="display: flex; align-items: center; gap: 8px;">
                                            <input type="radio" id="attending" name="attendance" value="attending" required>
                                            <label for="attending" style="margin: 0; cursor: pointer;">Attending</label>
                                        </div>
                                        <div class="radio-option" style="display: flex; align-items: center; gap: 8px;">
                                            <input type="radio" id="notAttending" name="attendance" value="not_attending">
                                            <label for="notAttending" style="margin: 0; cursor: pointer;">Not Attending</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Guests Section -->
                    <div id="additionalGuestsSection" style="display: none; margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h4 style="color: var(--primary-gold); margin: 0; font-size: 1.05rem;">
                                <i class="fas fa-users"></i> Additional Guests
                            </h4>
                            <button type="button" class="btn-add-guest" id="addGuestBtn" onclick="addGuestField()">
                                <i class="fas fa-plus"></i> Add Guest
                            </button>
                        </div>

                        <div id="additionalGuestsContainer">
                            <!-- Additional guest fields will be added here dynamically -->
                        </div>
                    </div>

                    <!-- Additional RSVP Codes Section -->
                    <div style="margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h4 style="color: var(--primary-gold); margin: 0; font-size: 1.05rem;">
                                <i class="fas fa-ticket-alt"></i> Additional RSVP Codes
                            </h4>
                            <button type="button" class="btn-add-guest" onclick="addRSVPCodeField()">
                                <i class="fas fa-plus"></i> Add RSVP Code
                            </button>
                        </div>
                        <p style="color: #666; font-size: 0.85rem; margin-bottom: 12px;">
                            <i class="fas fa-info-circle"></i> If you have additional RSVP codes (e.g., for family members), you can add them here to submit all in one go.
                        </p>

                        <div id="additionalRSVPCodesContainer">
                            <!-- Additional RSVP code fields will be added here dynamically -->
                        </div>
                    </div>

                    <!-- Special Message -->
                    <div class="form-group">
                        <label for="message">Special Message (Optional)</label>
                        <textarea class="form-control" id="message" name="message" rows="3" placeholder="Share your well wishes or special requests..."></textarea>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" class="btn-rsvp" id="submitBtn">
                            Submit RSVP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #333; color: white; padding: 30px 20px; text-align: center;">
        <p style="margin: 0; font-size: 0.9rem;">
            &copy; <?php echo date('Y'); ?> May & Lawrence Wedding
        </p>
        <p style="margin: 10px 0 0 0; font-size: 0.85rem; color: #aaa;">
            Developed with <i class="fas fa-heart" style="color: #8B4513;"></i> by <strong style="color: #C3B091;">Jan Lawrence A. Salazar</strong>
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript with cache busting -->
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>

</body>
</html>
