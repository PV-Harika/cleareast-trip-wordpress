/**
 * ClearEast Trip - Main JavaScript
 * Handles all interactive functionality
 */

(function($) {
    'use strict';

    // Initialize when DOM is ready
    $(document).ready(function() {
        initAnimations();
        initContactForm();
        initScrollEffects();
        initMobileMenu();
        initNewsletterModal();
        initPerformanceMonitoring();
    });

    // Animation System
    function initAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe elements with animation classes
        $('.animate-on-scroll').each(function() {
            observer.observe(this);
        });

        // Parallax effect for hero section
        $(window).scroll(function() {
            const scrolled = $(window).scrollTop();
            const parallax = $('.hero-section');
            const speed = 0.5;
            
            parallax.css('transform', 'translateY(' + (scrolled * speed) + 'px)');
        });
    }

    // Contact Form Handling
    function initContactForm() {
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.text();
            
            // Show loading state
            submitBtn.text('Sending...').prop('disabled', true);
            
            // Collect form data
            const formData = {
                action: 'contact_form',
                nonce: cleareast_ajax.nonce,
                name: form.find('input[name="name"]').val(),
                email: form.find('input[name="email"]').val(),
                phone: form.find('input[name="phone"]').val(),
                destination: form.find('select[name="destination"]').val(),
                message: form.find('textarea[name="message"]').val()
            };
            
            // Send AJAX request
            $.ajax({
                url: cleareast_ajax.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        showNotification('Thank you! We\'ll get back to you soon.', 'success');
                        form[0].reset();
                    } else {
                        showNotification('Something went wrong. Please try again.', 'error');
                    }
                },
                error: function() {
                    showNotification('Network error. Please try again.', 'error');
                },
                complete: function() {
                    submitBtn.text(originalText).prop('disabled', false);
                }
            });
        });
    }

    // Scroll Effects
    function initScrollEffects() {
        // Header scroll effect
        $(window).scroll(function() {
            const header = $('#siteHeader');
            if ($(window).scrollTop() > 100) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }
        });

        // Back to top button
        const backToTopBtn = $('#backToTop');
        $(window).scroll(function() {
            if ($(window).scrollTop() > 300) {
                backToTopBtn.addClass('visible');
            } else {
                backToTopBtn.removeClass('visible');
            }
        });

        backToTopBtn.on('click', function() {
            $('html, body').animate({
                scrollTop: 0
            }, 800);
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $($(this).attr('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });
    }

    // Mobile Menu
    function initMobileMenu() {
        const mobileMenuToggle = $('#mobileMenuToggle');
        const mobileMenu = $('#mobileMenu');

        mobileMenuToggle.on('click', function() {
            mobileMenu.toggleClass('active');
            mobileMenuToggle.toggleClass('active');
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!mobileMenu.is(e.target) && !mobileMenuToggle.is(e.target) && mobileMenu.has(e.target).length === 0) {
                mobileMenu.removeClass('active');
                mobileMenuToggle.removeClass('active');
            }
        });

        // Close mobile menu when clicking on a link
        mobileMenu.find('a').on('click', function() {
            mobileMenu.removeClass('active');
            mobileMenuToggle.removeClass('active');
        });
    }

    // Newsletter Modal
    function initNewsletterModal() {
        const newsletterModal = $('#newsletterModal');
        const modalClose = $('#modalClose');

        // Show modal after 30 seconds if not shown before
        setTimeout(function() {
            if (!localStorage.getItem('newsletterShown')) {
                newsletterModal.addClass('active');
                localStorage.setItem('newsletterShown', 'true');
            }
        }, 30000);

        modalClose.on('click', function() {
            newsletterModal.removeClass('active');
        });

        // Newsletter form submission
        $('#newsletterForm').on('submit', function(e) {
            e.preventDefault();
            const email = $(this).find('input[type="email"]').val();
            
            // Here you would typically send this to your email service
            console.log('Newsletter signup:', email);
            
            // Show success message
            $(this).html('<p class="success-message">Thank you for subscribing!</p>');
            
            // Close modal after 2 seconds
            setTimeout(function() {
                newsletterModal.removeClass('active');
            }, 2000);
        });
    }

    // Performance Monitoring
    function initPerformanceMonitoring() {
        // Track page load time
        $(window).on('load', function() {
            if ('performance' in window) {
                const perfData = performance.getEntriesByType('navigation')[0];
                const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
                console.log('Page load time:', loadTime + 'ms');
                
                // Send to analytics if needed
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'timing_complete', {
                        name: 'load',
                        value: loadTime
                    });
                }
            }
        });

        // Track user interactions
        $('.hero-cta, .destination-link, .tier-cta').on('click', function() {
            const action = $(this).text().trim();
            if (typeof gtag !== 'undefined') {
                gtag('event', 'click', {
                    event_category: 'engagement',
                    event_label: action
                });
            }
        });
    }

    // WhatsApp Integration
    function initWhatsApp() {
        // Create WhatsApp float button
        const whatsappFloat = $('<div class="whatsapp-float" title="Chat with us on WhatsApp">💬</div>');
        $('body').append(whatsappFloat);

        whatsappFloat.on('click', function() {
            const message = encodeURIComponent('Hi! I\'m interested in planning a trip with ClearEast Trip.');
            const url = `https://wa.me/919876543210?text=${message}`;
            window.open(url, '_blank');
        });

        // Show welcome popup after 5 seconds
        setTimeout(function() {
            showWhatsAppWelcome();
        }, 5000);
    }

    function showWhatsAppWelcome() {
        const popup = $(`
            <div class="whatsapp-welcome-popup">
                <div class="popup-content">
                    <h3>Plan Your Dream Trip!</h3>
                    <p>Get personalized travel recommendations and instant quotes via WhatsApp.</p>
                    <button class="btn-primary" onclick="startTripInquiry()">Start Planning</button>
                    <button class="btn-secondary" onclick="closePopup()">Maybe Later</button>
                </div>
            </div>
        `);

        $('body').append(popup);
    }

    // Global functions for WhatsApp
    window.startTripInquiry = function() {
        const questions = [
            'Where would you like to travel?',
            'When are you planning to travel?',
            'How many people are traveling?',
            'What type of experience are you looking for?'
        ];

        let currentQuestion = 0;
        let answers = [];

        function askQuestion() {
            const answer = prompt(questions[currentQuestion]);
            if (answer) {
                answers.push(answer);
                currentQuestion++;

                if (currentQuestion < questions.length) {
                    askQuestion();
                } else {
                    // Send to WhatsApp with all answers
                    const message = `Hi! I'm interested in planning a trip:
Destination: ${answers[0]}
Dates: ${answers[1]}
Travelers: ${answers[2]}
Experience: ${answers[3]}`;

                    const encodedMessage = encodeURIComponent(message);
                    const url = `https://wa.me/919876543210?text=${encodedMessage}`;
                    window.open(url, '_blank');
                }
            }
        }

        askQuestion();
        closePopup();
    };

    window.closePopup = function() {
        $('.whatsapp-welcome-popup').remove();
    };

    // Initialize WhatsApp
    initWhatsApp();

    // Utility Functions
    function showNotification(message, type) {
        const notification = $(`
            <div class="notification notification-${type}">
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `);

        $('body').append(notification);

        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        }, 5000);

        // Manual close
        notification.find('.notification-close').on('click', function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        });
    }

    // Lazy Loading for Images
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }

    // Initialize lazy loading
    initLazyLoading();

    // Destination Card Hover Effects
    $('.destination-card').on('mouseenter', function() {
        $(this).addClass('hovered');
    }).on('mouseleave', function() {
        $(this).removeClass('hovered');
    });

    // Trip Tier Card Interactions
    $('.tier-card').on('click', function() {
        const link = $(this).find('.tier-cta').attr('href');
        if (link) {
            window.location.href = link;
        }
    });

    // Form Validation
    function validateForm(form) {
        let isValid = true;
        const requiredFields = form.find('[required]');

        requiredFields.each(function() {
            const field = $(this);
            const value = field.val().trim();

            if (!value) {
                field.addClass('error');
                isValid = false;
            } else {
                field.removeClass('error');
            }

            // Email validation
            if (field.attr('type') === 'email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    field.addClass('error');
                    isValid = false;
                }
            }
        });

        return isValid;
    }

    // Add form validation to contact form
    $('#contactForm input, #contactForm select, #contactForm textarea').on('blur', function() {
        const field = $(this);
        const value = field.val().trim();

        if (field.attr('required') && !value) {
            field.addClass('error');
        } else {
            field.removeClass('error');
        }
    });

    // Remove error class on input
    $('#contactForm input, #contactForm select, #contactForm textarea').on('input', function() {
        $(this).removeClass('error');
    });

})(jQuery);
