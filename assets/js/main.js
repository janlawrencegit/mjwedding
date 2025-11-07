// Global variables
let eventData = null;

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
        console.error('Error fetching event data:', error);
    }
}

// Populate Hero Section
function populateHeroSection() {
    if (eventData.event_info) {
        const info = eventData.event_info;
        const eventTitle = info.event_title || 'Our Special Day';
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

        if (info.hero_image) {
            const heroImg = document.getElementById('heroImage');
            heroImg.src = info.hero_image;
            heroImg.style.display = 'block';
        } else {
            // Keep the default image from HTML if no hero_image in database
            const heroImg = document.getElementById('heroImage');
            heroImg.style.display = 'block';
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

// Populate Gallery
function populateGallery() {
    if (eventData.gallery && eventData.gallery.length > 0) {
        const carouselInner = document.getElementById('carouselInner');
        const carouselIndicators = document.getElementById('carouselIndicators');

        carouselInner.innerHTML = '';
        carouselIndicators.innerHTML = '';

        eventData.gallery.forEach((image, index) => {
            // Create carousel item
            const carouselItem = document.createElement('div');
            carouselItem.className = `carousel-item ${index === 0 ? 'active' : ''}`;
            carouselItem.innerHTML = `
                <img src="${image.image_path}" class="d-block w-100" alt="${image.caption || 'Gallery image'}" onerror="this.src='https://via.placeholder.com/900x500/FFE8E8/D4AF37?text=Beautiful+Moment'">
            `;
            carouselInner.appendChild(carouselItem);

            // Create indicator button
            const indicator = document.createElement('button');
            indicator.type = 'button';
            indicator.setAttribute('data-bs-target', '#galleryCarousel');
            indicator.setAttribute('data-bs-slide-to', index);
            indicator.setAttribute('aria-label', `Slide ${index + 1}`);
            if (index === 0) {
                indicator.className = 'active';
                indicator.setAttribute('aria-current', 'true');
            }
            carouselIndicators.appendChild(indicator);
        });
    }
}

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
    if (eventData.guests && eventData.guests.length > 0) {
        const container = document.getElementById('waterfallContainer');
        container.innerHTML = '';

        eventData.guests.forEach((guest, index) => {
            const guestCard = document.createElement('div');
            guestCard.className = 'guest-card';
            guestCard.style.animationDelay = `${index * 0.1}s`;
            guestCard.innerHTML = `
                <div class="guest-name">${guest.guest_name}</div>
                ${guest.family_name ? `<div class="family-name">${guest.family_name}</div>` : ''}
            `;
            container.appendChild(guestCard);
        });
    }
}

// Handle RSVP Form Submission
async function submitRSVP(event) {
    event.preventDefault();

    const form = document.getElementById('rsvpForm');
    const submitBtn = document.getElementById('submitBtn');
    const alertSuccess = document.getElementById('alertSuccess');
    const alertError = document.getElementById('alertError');

    // Hide previous alerts
    alertSuccess.classList.remove('show');
    alertError.classList.remove('show');

    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading"></span> Submitting...';

    // Gather form data
    const formData = {
        rsvp_code: document.getElementById('rsvpCode').value.trim().toUpperCase(),
        guest_name: document.getElementById('guestName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        attendance_status: document.querySelector('input[name="attendance"]:checked')?.value,
        message: document.getElementById('message').value
    };

    try {
        const response = await fetch('api/submit_rsvp.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (response.ok) {
            alertSuccess.textContent = result.message;
            alertSuccess.classList.add('show');
            form.reset();

            // Scroll to success message
            alertSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            throw new Error(result.message);
        }
    } catch (error) {
        alertError.textContent = error.message || 'An error occurred. Please try again.';
        alertError.classList.add('show');
        alertError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit RSVP';
    }
}

// Scroll Animations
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
}

// Smooth Scroll
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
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

    // Add scrolled class to navbar on scroll and hide on scroll down
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        // Hide navbar on scroll down, show on scroll up
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        lastScrollTop = scrollTop;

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

    let currentSection = '';
    const scrollPosition = window.scrollY + 100; // Offset for navbar height

    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;

        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
            currentSection = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href');
        if (href === `#${currentSection}`) {
            link.classList.add('active');
        }
    });

    dotLinks.forEach(link => {
        link.classList.remove('active');
        const section = link.getAttribute('data-section');
        if (section === currentSection) {
            link.classList.add('active');
        }
    });
}
