// Global variables
let eventData = null;

// Cache buster version - change this to force fresh loads
const CACHE_VERSION = Date.now();

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    fetchEventData();
    initScrollAnimations();
    initSmoothScroll();
    initNavigation();
});

// Fetch all event data from API
async function fetchEventData() {
    try {
        const response = await fetch('api/get_event_data.php');
        
        if (!response.ok) {
            return;
        }
        
        eventData = await response.json();

        if (eventData) {
            populateHeroSection();
            populateSaveTheDate();
            populateAttireColorPalette(); // Load color palettes dynamically
            populateLocationSection();
            populateGallery();
            populateTimeline();
            populateGuestList();
        }
    } catch (error) {
        // Error fetching event data
    }
}

// Populate Hero Section
function populateHeroSection() {
    if (eventData.event_info) {
        const info = eventData.event_info;
        const eventTitle = info.event_title || 'May and Lawrence Wedding';
        document.getElementById('eventTitle').textContent = eventTitle;

        // Update navigation title as well
        const navTitle = document.getElementById('navEventTitle');
        if (navTitle) {
            navTitle.textContent = eventTitle;
        }

        // Format event date
        if (info.event_date) {
            const eventDate = new Date(info.event_date);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('eventDate').textContent = eventDate.toLocaleDateString('en-US', options);
        }

        const heroImg = document.getElementById('heroImage');
        if (heroImg) {
            if (info.hero_image) {
                heroImg.src = info.hero_image;
                heroImg.style.display = 'block';
            } else {
                heroImg.style.display = 'none';
            }
        }
    }

    // Venue name is already populated from PHP
}

// Populate Save the Date and Countdown
function populateSaveTheDate() {
    if (eventData.event_info && eventData.event_info.event_date) {
        const eventDate = new Date(eventData.event_info.event_date);
        startCountdown(eventDate);
    }
}

// Countdown Timer
function startCountdown(eventDate) {
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = eventDate.getTime() - now;

        if (distance < 0) {
            document.querySelector('.countdown-container').innerHTML = '<h2 class="script-font" style="font-size: 3rem;">The Day Has Arrived!</h2>';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('days').textContent = days;
        document.getElementById('hours').textContent = hours;
        document.getElementById('minutes').textContent = minutes;
        document.getElementById('seconds').textContent = seconds;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
}

// Populate Attire Color Palettes
function populateAttireColorPalette() {
    if (eventData.attire) {
        const attire = eventData.attire;

        // Parse male colors
        if (attire.color_palette_male) {
            const maleColors = typeof attire.color_palette_male === 'string'
                ? JSON.parse(attire.color_palette_male)
                : attire.color_palette_male;

            const maleContainer = document.getElementById('maleColorPalette');
            maleContainer.innerHTML = '';

            maleColors.forEach(color => {
                const circle = document.createElement('div');
                circle.className = 'color-circle';
                circle.style.backgroundColor = color.hex;
                circle.title = color.name || color.hex;
                maleContainer.appendChild(circle);
            });
        }

        // Parse female colors
        if (attire.color_palette_female) {
            const femaleColors = typeof attire.color_palette_female === 'string'
                ? JSON.parse(attire.color_palette_female)
                : attire.color_palette_female;

            const femaleContainer = document.getElementById('femaleColorPalette');
            femaleContainer.innerHTML = '';

            femaleColors.forEach(color => {
                const circle = document.createElement('div');
                circle.className = 'color-circle';
                circle.style.backgroundColor = color.hex;
                circle.title = color.name || color.hex;
                femaleContainer.appendChild(circle);
            });
        }
    }
}

// Populate Location Section
function populateLocationSection() {
    if (eventData.location) {
        const loc = eventData.location;
        document.getElementById('venueName').textContent = loc.venue_name || '';
        document.getElementById('venueAddress').textContent = loc.address || '';
        document.getElementById('venueCity').textContent = `${loc.city || ''}, ${loc.zip_code || ''}`;

        if (loc.directions) {
            document.getElementById('venueDirections').textContent = loc.directions;
        }

        // Initialize map
        if (loc.latitude && loc.longitude) {
            const mapUrl = `https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=${loc.latitude},${loc.longitude}`;
            // For demo purposes, using a static embed based on venue name
            const staticMapUrl = `https://www.google.com/maps?q=${encodeURIComponent(loc.venue_name + ' ' + loc.address)}&output=embed`;
            document.getElementById('map').src = staticMapUrl;
        }
    }
}

// Populate Gallery - New Grid Layout
let galleryImages = [];
let currentLightboxIndex = 0;

// Helper function to fix image paths with cache busting
function fixImagePath(imagePath, addCacheBuster = true) {
    if (!imagePath) return '';

    let finalPath = '';

    // If it's already a full URL, use it as is
    if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
        finalPath = imagePath;
    }
    // If it starts with /, construct full URL using current origin
    else if (imagePath.startsWith('/')) {
        finalPath = window.location.origin + imagePath;
    }
    // Otherwise, make it relative to current page location
    else {
        // Remove any leading ./ or ../
        imagePath = imagePath.replace(/^\.\//, '').replace(/^\.\.\//, '');
        // Get base path from current location
        const basePath = window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/'));
        // Construct full URL
        if (imagePath.startsWith('/')) {
            finalPath = window.location.origin + imagePath;
        } else {
            finalPath = window.location.origin + (basePath ? basePath + '/' : '/') + imagePath;
        }
    }

    // Add cache buster for Safari iOS - forces fresh load
    if (addCacheBuster && finalPath) {
        const separator = finalPath.includes('?') ? '&' : '?';
        finalPath += separator + 'v=' + CACHE_VERSION;
    }

    return finalPath;
}

function populateGallery() {
    const galleryGrid = document.getElementById('galleryGrid');

    if (eventData && eventData.gallery && eventData.gallery.length > 0) {
        galleryImages = eventData.gallery;
        galleryGrid.innerHTML = '';

        const totalImages = eventData.gallery.length;

        // Add layout class based on image count
        galleryGrid.classList.remove('single-image', 'seven-images');
        if (totalImages === 1) {
            galleryGrid.classList.add('single-image');
        } else if (totalImages === 7) {
            galleryGrid.classList.add('seven-images');
        }

        // Animation types for variety
        const animations = ['fadeInUp', 'scaleIn', 'slideInLeft', 'slideInRight'];

        // Optimize loading: first 2-3 images load eagerly, rest lazy
        const eagerLoadCount = Math.min(3, totalImages);
        
        eventData.gallery.forEach((image, index) => {
            const galleryItem = document.createElement('div');

            // Calculate layout class based on position and total images
            let layoutClass = '';
            if (totalImages > 1) {
                // First image tall when 3+ images
                if (index === 0 && totalImages >= 3) {
                    layoutClass = 'tall';
                }
                // 4th image (index 3) tall when 6+ images
                else if (index === 3 && totalImages >= 6) {
                    layoutClass = 'tall';
                }
            }

            galleryItem.className = `gallery-item ${layoutClass}`;

            // Fix image path - handle both relative and absolute paths
            let imageSrc = fixImagePath(image.image_path);
            if (!imageSrc) {
                imageSrc = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="600" height="400"%3E%3Crect fill="%23FFE8E8" width="600" height="400"/%3E%3Ctext fill="%238B4513" font-family="Arial" font-size="20" x="50%25" y="50%25" text-anchor="middle" dy=".3em"%3EImage Missing%3C/text%3E%3C/svg%3E';
            }
            
            // Performance optimizations
            const isEager = index < eagerLoadCount;
            const loadingAttr = isEager ? 'eager' : 'lazy';
            const fetchPriority = isEager && index === 0 ? 'high' : 'auto';
            
            // Preload first image for faster initial render
            if (index === 0) {
                const preloadLink = document.createElement('link');
                preloadLink.rel = 'preload';
                preloadLink.as = 'image';
                preloadLink.href = imageSrc;
                document.head.appendChild(preloadLink);
            }
            
            // Calculate optimal image dimensions based on viewport
            const isMobile = window.innerWidth <= 768;
            const isTablet = window.innerWidth > 768 && window.innerWidth <= 1024;
            
            // Set appropriate dimensions for different screen sizes
            let imgWidth = 800;
            let imgHeight = 600;
            
            if (isMobile) {
                imgWidth = 400;
                imgHeight = 300;
            } else if (isTablet) {
                imgWidth = 600;
                imgHeight = 450;
            }
            
            galleryItem.innerHTML = `
                <div class="skeleton-loader"></div>
                <img src="${imageSrc}" alt="${image.caption || 'Gallery image'}"
                     loading="${loadingAttr}"
                     fetchpriority="${fetchPriority}"
                     decoding="async"
                     width="${imgWidth}"
                     height="${imgHeight}">
                <div class="gallery-overlay">
                    <div class="gallery-overlay-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                </div>
            `;
            
            // Get the img element and add event listeners properly
            const imgElement = galleryItem.querySelector('img');
            const skeletonElement = galleryItem.querySelector('.skeleton-loader');
            
            // Handle image load - Safari iOS compatible
            const handleImageLoad = function() {
                this.classList.add('loaded');
                // Add class to parent for CSS-based skeleton hiding (Safari iOS fix)
                galleryItem.classList.add('image-loaded');
                if (skeletonElement && skeletonElement.parentElement) {
                    skeletonElement.style.opacity = '0';
                    skeletonElement.style.display = 'none';
                    setTimeout(() => {
                        if (skeletonElement.parentElement) {
                            skeletonElement.remove();
                        }
                    }, 300);
                }
            };
            
            // Handle image error
            const handleImageError = function() {
                if (skeletonElement && skeletonElement.parentElement) {
                    skeletonElement.remove();
                }
                this.style.display = 'none';
                this.parentElement.style.background = 'linear-gradient(135deg, #f5f5f5, #e8e8e8)';
            };
            
            // Check if image is already loaded (cached images) - Safari iOS fix
            if (imgElement.complete && imgElement.naturalWidth > 0) {
                handleImageLoad.call(imgElement);
            } else {
                imgElement.addEventListener('load', handleImageLoad, { once: true });
                imgElement.addEventListener('error', handleImageError, { once: true });

                // Safari iOS fallback - force check after a short delay
                setTimeout(() => {
                    if (imgElement.complete && imgElement.naturalWidth > 0 && !imgElement.classList.contains('loaded')) {
                        handleImageLoad.call(imgElement);
                    }
                }, 500);
            }

            // Add click event for lightbox
            galleryItem.addEventListener('click', () => openLightbox(index));

            // Add staggered animation with variety
            const animationType = animations[index % animations.length];
            galleryItem.style.animationDelay = `${index * 0.15}s`;
            galleryItem.style.animation = `${animationType} 0.6s ease-out forwards`;
            galleryItem.style.opacity = '0';

            galleryGrid.appendChild(galleryItem);
        });
        
        // Use Intersection Observer for better lazy loading performance
        initLazyImageObserver();

        // Update lightbox total
        document.getElementById('lightboxTotal').textContent = galleryImages.length;

        // Safari iOS fallback - force all images to show after delay
        setTimeout(() => {
            document.querySelectorAll('.gallery-item img').forEach(img => {
                if (img.complete && img.naturalWidth > 0) {
                    img.classList.add('loaded');
                    img.closest('.gallery-item')?.classList.add('image-loaded');
                    const skeleton = img.closest('.gallery-item')?.querySelector('.skeleton-loader');
                    if (skeleton) {
                        skeleton.style.display = 'none';
                    }
                }
            });
        }, 1000);
    } else {
        // Show placeholder if no images
        galleryGrid.innerHTML = `
            <div class="gallery-item featured" style="display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f8f4f0, #e8e4e0); min-height: 300px; width: 100%;">
                <div style="text-align: center; color: #999;">
                    <i class="fas fa-camera" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                    <p style="font-style: italic;">Gallery photos coming soon...</p>
                </div>
            </div>
        `;
    }
}

// Intersection Observer for optimized lazy loading
function initLazyImageObserver() {
    // Only use if Intersection Observer is supported
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const galleryItem = img.closest('.gallery-item');
                    
                    // Force image to load if it hasn't started yet
                    if (img.complete === false && img.naturalWidth === 0) {
                        // Image hasn't loaded, trigger load
                        const currentSrc = img.src;
                        img.src = ''; // Clear src
                        img.src = currentSrc; // Reload
                    }
                    
                    // Ensure visibility after animation
                    if (galleryItem) {
                        setTimeout(() => {
                            galleryItem.style.opacity = '1';
                            if (img.complete) {
                                img.classList.add('loaded');
                            }
                        }, 100);
                    }
                    
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '100px' // Start loading 100px before image enters viewport
        });

        // Observe all lazy-loaded images
        const lazyImages = document.querySelectorAll('.gallery-item img[loading="lazy"]');
        lazyImages.forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Lightbox Functions
function openLightbox(index) {
    currentLightboxIndex = index;
    const lightbox = document.getElementById('galleryLightbox');
    const lightboxImage = document.getElementById('lightboxImage');

    // Fix image path for Safari iOS - ensure absolute path
    let imageSrc = fixImagePath(galleryImages[index].image_path);
    lightboxImage.src = imageSrc;
    document.getElementById('lightboxCurrent').textContent = index + 1;

    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Add keyboard navigation
    document.addEventListener('keydown', handleLightboxKeyboard);
}

function closeLightbox() {
    const lightbox = document.getElementById('galleryLightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = '';

    // Remove keyboard listener
    document.removeEventListener('keydown', handleLightboxKeyboard);
}

function navigateLightbox(direction) {
    currentLightboxIndex += direction;

    // Loop around
    if (currentLightboxIndex < 0) {
        currentLightboxIndex = galleryImages.length - 1;
    } else if (currentLightboxIndex >= galleryImages.length) {
        currentLightboxIndex = 0;
    }

    const lightboxImage = document.getElementById('lightboxImage');
    lightboxImage.style.opacity = '0';

    setTimeout(() => {
        // Fix image path for Safari iOS - ensure absolute path
        let imageSrc = fixImagePath(galleryImages[currentLightboxIndex].image_path);
        lightboxImage.src = imageSrc;
        document.getElementById('lightboxCurrent').textContent = currentLightboxIndex + 1;
        lightboxImage.style.opacity = '1';
    }, 150);
}

function handleLightboxKeyboard(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    } else if (e.key === 'ArrowLeft') {
        navigateLightbox(-1);
    } else if (e.key === 'ArrowRight') {
        navigateLightbox(1);
    }
}

// Close lightbox when clicking outside the image
document.addEventListener('DOMContentLoaded', function() {
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox) {
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox || e.target.classList.contains('lightbox-content')) {
                closeLightbox();
            }
        });
    }
});

// Populate Timeline
function populateTimeline() {
    if (eventData.timeline && eventData.timeline.length > 0) {
        const container = document.getElementById('timelineContainer');
        container.innerHTML = '<div class="timeline-line"></div>';

        eventData.timeline.forEach((item, index) => {
            const timelineItem = document.createElement('div');
            timelineItem.className = 'timeline-item';
            timelineItem.innerHTML = `
                <div class="timeline-content">
                    <div class="timeline-time">${formatTime(item.event_time)}</div>
                    <h3 class="timeline-event-name">${item.event_name}</h3>
                    <p class="timeline-description">${item.event_description || ''}</p>
                </div>
                <div class="timeline-icon">
                    <i class="${item.icon || 'fas fa-star'}"></i>
                </div>
                <div class="timeline-content" style="opacity: 0;"></div>
            `;
            container.appendChild(timelineItem);
        });
    }
}

// Format time from 24hr to 12hr
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
}

// Populate Guest List
function populateGuestList() {
    const guestSection = document.getElementById('guests');

    if (eventData.guests && eventData.guests.length > 0) {
        const container = document.getElementById('waterfallContainer');
        container.innerHTML = '';

        eventData.guests.forEach((guest, index) => {
            const guestCard = document.createElement('div');
            guestCard.className = 'guest-card';
            guestCard.style.animationDelay = `${index * 0.1}s`;
            guestCard.innerHTML = `
                <div class="guest-name">${guest.guest_name}</div>
            `;
            container.appendChild(guestCard);
        });

        // Show the section
        if (guestSection) guestSection.style.display = 'block';
    } else {
        // Hide the section and nav links if no guests
        if (guestSection) guestSection.style.display = 'none';

        // Hide guest navigation links
        document.querySelectorAll('a[href="#guests"]').forEach(link => {
            link.style.display = 'none';
        });

        // Hide guest dot navigation
        document.querySelectorAll('.dot-link[data-section="guests"]').forEach(dot => {
            dot.style.display = 'none';
        });
    }
}

// ========== RSVP FORM FUNCTIONALITY ==========

let guestCounter = 1;
let maxAllowedGuests = 1;
let rsvpCodeValidated = false;
let rsvpCodeCounter = 0;
let validatedRSVPCodes = []; // Store validated additional codes

// Validate RSVP Code on keyup (with debounce)
let validateTimeout;
document.addEventListener('DOMContentLoaded', function() {
    const rsvpCodeInput = document.getElementById('rsvpCode');
    if (rsvpCodeInput) {
        rsvpCodeInput.addEventListener('keyup', function() {
            clearTimeout(validateTimeout);
            validateTimeout = setTimeout(() => {
                validateRSVPCode(this.value);
            }, 300); // Wait 300ms after user stops typing
        });
    }
});

// Validate RSVP Code
async function validateRSVPCode(code) {
    const codeInput = document.getElementById('rsvpCode');
    const codeInfo = document.getElementById('rsvpCodeInfo');
    const alertInfo = document.getElementById('alertInfo');
    const additionalGuestsSection = document.getElementById('additionalGuestsSection');

    // Reset state
    alertInfo.classList.remove('show');
    rsvpCodeValidated = false;
    additionalGuestsSection.style.display = 'none';

    if (!code || code.length < 5) {
        codeInfo.innerHTML = '<i class="fas fa-info-circle"></i> Your unique code was sent to you personally along with this invitation';
        codeInfo.style.color = '#666';
        return;
    }

    try {
        codeInfo.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Validating code...';
        codeInfo.style.color = '#666';

        const response = await fetch(`api/validate_rsvp_code.php?code=${encodeURIComponent(code)}`);
        const result = await response.json();

        if (result.success) {
            rsvpCodeValidated = true;
            maxAllowedGuests = result.data.allowed_guests;

            codeInfo.innerHTML = `<i class="fas fa-check-circle"></i> Valid code for ${result.data.guest_name}`;
            codeInfo.style.color = '#28a745';

            // Show info about allowed guests
            if (maxAllowedGuests > 1) {
                alertInfo.innerHTML = `<i class="fas fa-users"></i> This code allows up to <strong>${maxAllowedGuests} guests</strong> (including yourself). You can add ${maxAllowedGuests - 1} additional guest(s).`;
                alertInfo.classList.add('show');
                additionalGuestsSection.style.display = 'block';

                // Update add guest button state
                updateAddGuestButtonState();
            }

            // Pre-fill guest name if available
            const guestNameInput = document.getElementById('guestName');
            if (guestNameInput && !guestNameInput.value && result.data.guest_name) {
                guestNameInput.value = result.data.guest_name;
            }

            // Pre-fill email if available
            const emailInput = document.getElementById('email');
            if (emailInput && !emailInput.value && result.data.email) {
                emailInput.value = result.data.email;
            }

        } else {
            codeInfo.innerHTML = `<i class="fas fa-times-circle"></i> ${result.message}`;
            codeInfo.style.color = '#dc3545';
            maxAllowedGuests = 1;
        }

    } catch (error) {
        console.error('Validation error:', error);
        codeInfo.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error validating code. Please try again.';
        codeInfo.style.color = '#dc3545';
    }
}

// Add guest field
function addGuestField() {
    const container = document.getElementById('additionalGuestsContainer');
    const currentGuestCount = container.querySelectorAll('.guest-entry').length;

    // Check if we've reached the max
    if (currentGuestCount >= maxAllowedGuests - 1) {
        return;
    }

    guestCounter++;
    const guestNumber = currentGuestCount + 2; // +2 because primary is 1

    const guestEntry = document.createElement('div');
    guestEntry.className = 'guest-entry';
    guestEntry.id = `guest-${guestCounter}`;
    guestEntry.innerHTML = `
        <div class="guest-entry-header">
            <h5 class="guest-entry-title">Guest ${guestNumber}</h5>
            <button type="button" class="btn-remove-guest" onclick="removeGuestField(${guestCounter})">
                <i class="fas fa-times"></i> Remove
            </button>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="additionalGuestName${guestCounter}">Full Name *</label>
                    <input type="text" class="form-control additional-guest-name"
                           id="additionalGuestName${guestCounter}"
                           name="additionalGuestName${guestCounter}"
                           required
                           placeholder="Enter guest's full name">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Age Group *</label>
                    <div class="age-group-selector">
                        <div class="age-group-option">
                            <input type="radio" id="ageAdult${guestCounter}"
                                   name="ageGroup${guestCounter}"
                                   value="adult"
                                   checked>
                            <label for="ageAdult${guestCounter}">Adult</label>
                        </div>
                        <div class="age-group-option">
                            <input type="radio" id="ageChild${guestCounter}"
                                   name="ageGroup${guestCounter}"
                                   value="child">
                            <label for="ageChild${guestCounter}">Child</label>
                        </div>
                        <div class="age-group-option">
                            <input type="radio" id="ageInfant${guestCounter}"
                                   name="ageGroup${guestCounter}"
                                   value="infant">
                            <label for="ageInfant${guestCounter}">Infant</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="additionalGuestEmail${guestCounter}">Email (Optional)</label>
                    <input type="email" class="form-control"
                           id="additionalGuestEmail${guestCounter}"
                           name="additionalGuestEmail${guestCounter}"
                           placeholder="guest@example.com">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="additionalGuestPhone${guestCounter}">Phone (Optional)</label>
                    <input type="tel" class="form-control"
                           id="additionalGuestPhone${guestCounter}"
                           name="additionalGuestPhone${guestCounter}"
                           placeholder="+63 912 345 6789">
                </div>
            </div>
        </div>
    `;

    container.appendChild(guestEntry);
    updateAddGuestButtonState();

    // Animate entry
    guestEntry.style.opacity = '0';
    guestEntry.style.transform = 'translateY(-20px)';
    setTimeout(() => {
        guestEntry.style.transition = 'all 0.3s ease';
        guestEntry.style.opacity = '1';
        guestEntry.style.transform = 'translateY(0)';
    }, 10);
}

// Remove guest field
function removeGuestField(id) {
    const guestEntry = document.getElementById(`guest-${id}`);
    if (guestEntry) {
        guestEntry.style.transition = 'all 0.3s ease';
        guestEntry.style.opacity = '0';
        guestEntry.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            guestEntry.remove();
            updateGuestNumbers();
            updateAddGuestButtonState();
        }, 300);
    }
}

// Update guest numbers after removal
function updateGuestNumbers() {
    const container = document.getElementById('additionalGuestsContainer');
    const entries = container.querySelectorAll('.guest-entry');
    entries.forEach((entry, index) => {
        const title = entry.querySelector('.guest-entry-title');
        if (title) {
            title.textContent = `Guest ${index + 2}`;
        }
    });
}

// Update add guest button state
function updateAddGuestButtonState() {
    const addButton = document.getElementById('addGuestBtn');
    const container = document.getElementById('additionalGuestsContainer');
    const currentGuestCount = container.querySelectorAll('.guest-entry').length;

    if (currentGuestCount >= maxAllowedGuests - 1) {
        addButton.disabled = true;
        addButton.innerHTML = '<i class="fas fa-check"></i> Max Guests Reached';
    } else {
        addButton.disabled = false;
        addButton.innerHTML = `<i class="fas fa-plus"></i> Add Guest (${currentGuestCount + 1}/${maxAllowedGuests - 1})`;
    }
}

// ========== ADDITIONAL RSVP CODES FUNCTIONALITY ==========

// Add RSVP Code field
function addRSVPCodeField() {
    rsvpCodeCounter++;
    const container = document.getElementById('additionalRSVPCodesContainer');

    const codeEntry = document.createElement('div');
    codeEntry.className = 'guest-entry';
    codeEntry.id = `rsvpcode-${rsvpCodeCounter}`;
    codeEntry.innerHTML = `
        <div class="guest-entry-header">
            <h5 class="guest-entry-title">Additional Code #${rsvpCodeCounter}</h5>
            <button type="button" class="btn-remove-guest" onclick="removeRSVPCodeField(${rsvpCodeCounter})">
                <i class="fas fa-times"></i> Remove
            </button>
        </div>

        <div class="form-group">
            <label for="additionalCode${rsvpCodeCounter}">RSVP Code *</label>
            <input type="text" class="form-control additional-rsvp-code"
                   id="additionalCode${rsvpCodeCounter}"
                   placeholder="Enter RSVP code (e.g., MJWED-XYZ789)"
                   style="text-transform: uppercase; letter-spacing: 1px;"
                   data-code-id="${rsvpCodeCounter}">
            <small id="additionalCodeInfo${rsvpCodeCounter}" style="color: #666; font-size: 0.9rem; display: block; margin-top: 5px;">
                <i class="fas fa-info-circle"></i> Enter the RSVP code
            </small>
        </div>
    `;

    container.appendChild(codeEntry);

    // Add event listener for validation
    const input = document.getElementById(`additionalCode${rsvpCodeCounter}`);
    input.addEventListener('keyup', function() {
        clearTimeout(validateTimeout);
        validateTimeout = setTimeout(() => {
            validateAdditionalRSVPCode(this.value, rsvpCodeCounter);
        }, 300);
    });

    // Animate entry
    codeEntry.style.opacity = '0';
    codeEntry.style.transform = 'translateY(-20px)';
    setTimeout(() => {
        codeEntry.style.transition = 'all 0.3s ease';
        codeEntry.style.opacity = '1';
        codeEntry.style.transform = 'translateY(0)';
    }, 10);
}

// Remove RSVP Code field
function removeRSVPCodeField(id) {
    const codeEntry = document.getElementById(`rsvpcode-${id}`);
    if (codeEntry) {
        codeEntry.style.transition = 'all 0.3s ease';
        codeEntry.style.opacity = '0';
        codeEntry.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            codeEntry.remove();
            // Remove from validated codes array
            validatedRSVPCodes = validatedRSVPCodes.filter(c => c.id !== id);
        }, 300);
    }
}

// Validate Additional RSVP Code
async function validateAdditionalRSVPCode(code, codeId) {
    const codeInfo = document.getElementById(`additionalCodeInfo${codeId}`);

    if (!code || code.length < 5) {
        codeInfo.innerHTML = '<i class="fas fa-info-circle"></i> Enter the RSVP code';
        codeInfo.style.color = '#666';
        // Remove from validated array
        validatedRSVPCodes = validatedRSVPCodes.filter(c => c.id !== codeId);
        return;
    }

    try {
        codeInfo.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Validating code...';
        codeInfo.style.color = '#666';

        const response = await fetch(`api/validate_rsvp_code.php?code=${encodeURIComponent(code)}`);
        const result = await response.json();

        if (result.success) {
            // Show info with allowed guests count
            let infoText = `<i class="fas fa-check-circle"></i> Valid code for ${result.data.guest_name}`;

            if (result.data.allowed_guests > 1) {
                infoText += ` (${result.data.allowed_guests} guests allowed)`;
                codeInfo.innerHTML = infoText;
                codeInfo.style.color = '#28a745';
            } else {
                infoText += ` (single guest only)`;
                codeInfo.innerHTML = infoText;
                codeInfo.style.color = '#ff8c00'; // Orange color for warning
            }

            // Add to validated codes array
            const existingIndex = validatedRSVPCodes.findIndex(c => c.id === codeId);
            if (existingIndex >= 0) {
                validatedRSVPCodes[existingIndex] = {
                    id: codeId,
                    code: code.trim().toUpperCase(),
                    guest_name: result.data.guest_name,
                    email: result.data.email || '',
                    allowed_guests: result.data.allowed_guests
                };
            } else {
                validatedRSVPCodes.push({
                    id: codeId,
                    code: code.trim().toUpperCase(),
                    guest_name: result.data.guest_name,
                    email: result.data.email || '',
                    allowed_guests: result.data.allowed_guests
                });
            }
        } else {
            codeInfo.innerHTML = `<i class="fas fa-times-circle"></i> ${result.message}`;
            codeInfo.style.color = '#dc3545';
            // Remove from validated array
            validatedRSVPCodes = validatedRSVPCodes.filter(c => c.id !== codeId);
        }

    } catch (error) {
        console.error('Additional code validation error:', error);
        codeInfo.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error validating code';
        codeInfo.style.color = '#dc3545';
        validatedRSVPCodes = validatedRSVPCodes.filter(c => c.id !== codeId);
    }
}

// Handle RSVP Form Submission
async function submitRSVP(event) {
    event.preventDefault();

    const form = document.getElementById('rsvpForm');
    const submitBtn = document.getElementById('submitBtn');
    const alertSuccess = document.getElementById('alertSuccess');
    const alertError = document.getElementById('alertError');
    const alertInfo = document.getElementById('alertInfo');

    // Hide previous alerts
    alertSuccess.classList.remove('show');
    alertError.classList.remove('show');
    alertInfo.classList.remove('show');

    // Validate RSVP code
    if (!rsvpCodeValidated) {
        alertError.textContent = 'Please enter a valid RSVP code before submitting.';
        alertError.classList.add('show');
        alertError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading"></span> Submitting...';

    // Gather primary guest data
    const primaryFormData = {
        rsvp_code: document.getElementById('rsvpCode').value.trim().toUpperCase(),
        guest_name: document.getElementById('guestName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        attendance_status: document.querySelector('input[name="attendance"]:checked')?.value,
        message: document.getElementById('message').value,
        additional_guests: []
    };

    // Gather additional guests data (for primary code)
    const additionalGuestEntries = document.querySelectorAll('.guest-entry');
    additionalGuestEntries.forEach((entry, index) => {
        const id = entry.id.replace('guest-', '');
        const nameInput = entry.querySelector(`#additionalGuestName${id}`);
        const ageGroupInput = entry.querySelector(`input[name="ageGroup${id}"]:checked`);
        const emailInput = entry.querySelector(`#additionalGuestEmail${id}`);
        const phoneInput = entry.querySelector(`#additionalGuestPhone${id}`);

        if (nameInput && nameInput.value) {
            primaryFormData.additional_guests.push({
                guest_name: nameInput.value,
                age_group: ageGroupInput ? ageGroupInput.value : 'adult',
                email: emailInput ? emailInput.value : '',
                phone: phoneInput ? phoneInput.value : '',
                attendance_status: 'attending' // Default for additional guests
            });
        }
    });

    try {
        let totalCodesSubmitted = 0;
        let totalGuestsSubmitted = 0;
        let failedCodes = [];

        // Submit primary RSVP code first
        const primaryResponse = await fetch('api/submit_rsvp.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(primaryFormData)
        });

        const primaryResult = await primaryResponse.json();

        if (primaryResponse.ok || primaryResult.success) {
            totalCodesSubmitted++;
            totalGuestsSubmitted += primaryResult.total_guests || 1;
        } else {
            throw new Error(primaryResult.message || 'Failed to submit primary RSVP code');
        }

        // Submit additional RSVP codes if any
        if (validatedRSVPCodes.length > 0) {
            submitBtn.innerHTML = `<span class="loading"></span> Submitting additional codes (${totalCodesSubmitted}/${validatedRSVPCodes.length + 1})...`;

            for (const additionalCode of validatedRSVPCodes) {
                try {
                    const additionalFormData = {
                        rsvp_code: additionalCode.code,
                        guest_name: additionalCode.guest_name,
                        email: additionalCode.email ? String(additionalCode.email) : '',
                        phone: '',
                        attendance_status: 'attending',
                        message: `Submitted together with primary code: ${primaryFormData.rsvp_code}`,
                        additional_guests: []
                    };

                    console.log('Submitting additional code:', additionalFormData);

                    const additionalResponse = await fetch('api/submit_rsvp.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(additionalFormData)
                    });

                    const additionalResult = await additionalResponse.json();

                    if (additionalResponse.ok || additionalResult.success) {
                        totalCodesSubmitted++;
                        totalGuestsSubmitted += additionalResult.total_guests || 1;
                    } else {
                        failedCodes.push({
                            code: additionalCode.code,
                            reason: additionalResult.message
                        });
                    }

                    // Update loading message
                    submitBtn.innerHTML = `<span class="loading"></span> Submitting additional codes (${totalCodesSubmitted}/${validatedRSVPCodes.length + 1})...`;
                } catch (error) {
                    failedCodes.push({
                        code: additionalCode.code,
                        reason: error.message
                    });
                }
            }
        }

        // Show success message
        let successMessage = `Successfully submitted ${totalCodesSubmitted} RSVP code${totalCodesSubmitted > 1 ? 's' : ''} for ${totalGuestsSubmitted} guest${totalGuestsSubmitted > 1 ? 's' : ''}!`;

        if (failedCodes.length > 0) {
            successMessage += `\n\nHowever, ${failedCodes.length} code${failedCodes.length > 1 ? 's' : ''} failed:\n`;
            failedCodes.forEach(failed => {
                successMessage += `- ${failed.code}: ${failed.reason}\n`;
            });
        }

        alertSuccess.textContent = successMessage;
        alertSuccess.classList.add('show');
        form.reset();

        // Reset form state
        rsvpCodeValidated = false;
        maxAllowedGuests = 1;
        guestCounter = 1;
        rsvpCodeCounter = 0;
        validatedRSVPCodes = [];

        // Clear containers
        document.getElementById('additionalGuestsContainer').innerHTML = '';
        document.getElementById('additionalGuestsSection').style.display = 'none';
        document.getElementById('additionalRSVPCodesContainer').innerHTML = '';

        // Reset info messages
        document.getElementById('rsvpCodeInfo').innerHTML = '<i class="fas fa-info-circle"></i> Your unique code was sent to you personally along with this invitation';
        document.getElementById('rsvpCodeInfo').style.color = '#666';

        // Scroll to success message
        alertSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });

    } catch (error) {
        alertError.textContent = error.message || 'An error occurred. Please try again.';
        alertError.classList.add('show');
        alertError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit RSVP';
    }
}

// Scroll Animations with Section Fade Transition
let currentSectionIndex = 0;
let isScrollFading = false;
let scrollFadeOverlay = null;

function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Observe sections
    document.querySelectorAll('.section').forEach(section => {
        observer.observe(section);
    });

    // Observe timeline items
    setTimeout(() => {
        document.querySelectorAll('.timeline-item').forEach(item => {
            observer.observe(item);
        });
    }, 1000);

    // Initialize scroll fade transition
    initScrollFadeTransition();
}

// Initialize scroll-based blur transition between sections
function initScrollFadeTransition() {
    const sections = document.querySelectorAll('section[id]');

    // Add CSS transition to all sections for smooth blur
    sections.forEach(section => {
        section.style.transition = 'filter 0.3s ease-out, opacity 0.3s ease-out';
    });

    let lastScrollY = window.scrollY;

    // Use scroll event for more precise control
    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        const scrollingDown = currentScrollY > lastScrollY;
        const viewportHeight = window.innerHeight;

        // Only blur when section is almost gone (less than 30% visible)
        const blurThreshold = viewportHeight * 0.3;

        sections.forEach(section => {
            const rect = section.getBoundingClientRect();

            // Section is leaving through TOP (scrolling down)
            if (rect.top < 0 && rect.bottom > 0 && rect.bottom < blurThreshold) {
                if (scrollingDown) {
                    // Only blur when less than 30% is visible
                    const visiblePortion = rect.bottom / blurThreshold;
                    const blurAmount = Math.max(0, (1 - visiblePortion) * 6);
                    section.style.filter = `blur(${blurAmount}px)`;
                    section.style.opacity = Math.max(0.4, visiblePortion);
                } else {
                    section.style.filter = 'blur(0px)';
                    section.style.opacity = '1';
                }
            }
            // Section is leaving through BOTTOM (scrolling up)
            else if (rect.top > viewportHeight - blurThreshold && rect.top < viewportHeight && rect.bottom > viewportHeight) {
                if (!scrollingDown) {
                    // Only blur when less than 30% is visible
                    const visiblePortion = (viewportHeight - rect.top) / blurThreshold;
                    const blurAmount = Math.max(0, (1 - visiblePortion) * 6);
                    section.style.filter = `blur(${blurAmount}px)`;
                    section.style.opacity = Math.max(0.4, visiblePortion);
                } else {
                    section.style.filter = 'blur(0px)';
                    section.style.opacity = '1';
                }
            }
            // Section is visible (any other case) - keep clear
            else {
                section.style.filter = 'blur(0px)';
                section.style.opacity = '1';
            }
        });

        lastScrollY = currentScrollY;
    });
}

// Smooth Scroll with Custom Easing
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                // On mobile, wait for menu to fully close before calculating scroll
                const isMobile = window.innerWidth <= 768;
                if (isMobile) {
                    // Wait for menu to close completely
                    setTimeout(() => {
                        smoothScrollTo(target);
                    }, 350);
                } else {
                    smoothScrollTo(target);
                }
            }
        });
    });
}

// Custom smooth scroll - simple and accurate
function smoothScrollTo(element) {
    // Use small offset to ensure section title is fully visible below navbar
    const isMobile = window.innerWidth <= 768;
    // Mobile navbar is ~45px, add 5px buffer = 50px offset
    // Desktop navbar is ~80px, add 10px buffer = 90px offset
    const offset = isMobile ? 50 : 90;

    // Use getBoundingClientRect for accurate position
    const rect = element.getBoundingClientRect();
    const absoluteTop = rect.top + window.pageYOffset;

    // Scroll target: section top minus offset
    const scrollTarget = absoluteTop - offset;

    // Scroll to target
    window.scrollTo({
        top: scrollTarget,
        behavior: 'smooth'
    });

    // Force update active state after scroll completes
    setTimeout(() => {
        updateActiveNavLink();
    }, 600);
}

// Parallax effect for hero section
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const heroImage = document.getElementById('heroImage');
    if (heroImage) {
        heroImage.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

// Add animation delay to guest cards as they're created
function addGuestCardAnimations() {
    const guestCards = document.querySelectorAll('.guest-card');
    guestCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.05}s`;
    });
}

// ========== NAVIGATION FUNCTIONALITY ==========

function initNavigation() {
    const navbar = document.getElementById('mainNavbar');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navLinks = document.querySelectorAll('.nav-link');

    // Mobile menu toggle
    navToggle.addEventListener('click', function() {
        navToggle.classList.toggle('active');
        navMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking a link
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navToggle.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = navbar.contains(event.target);
        if (!isClickInsideNav && navMenu.classList.contains('active')) {
            navToggle.classList.remove('active');
            navMenu.classList.remove('active');
        }
    });

    // Add scrolled class to navbar on scroll (navbar stays visible)
    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        // Update active link based on scroll position
        updateActiveNavLink();
    });

    // Initialize active link on page load
    updateActiveNavLink();
}

// Update active navigation link based on current scroll position
function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    const dotLinks = document.querySelectorAll('.dot-link');

    // Use fixed navbar height for consistency
    const isMobile = window.innerWidth <= 768;
    const navbarHeight = isMobile ? 45 : 80;

    let currentSection = 'hero';

    // Check each section using getBoundingClientRect
    sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        // Section is "active" when its top is at or above the check point
        // and its bottom is still below it
        if (rect.top <= navbarHeight + 20 && rect.bottom > navbarHeight + 20) {
            currentSection = section.getAttribute('id');
        }
    });

    // Update nav links
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${currentSection}`) {
            link.classList.add('active');
        }
    });

    // Update dot links
    dotLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-section') === currentSection) {
            link.classList.add('active');
        }
    });
}
