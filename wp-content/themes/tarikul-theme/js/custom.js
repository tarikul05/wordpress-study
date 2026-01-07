/**
 * Custom JavaScript for Tarikul Theme
 * 
 * @package Tarikul_Theme
 * @since 1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        /**
         * Smooth scrolling for anchor links
         */
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                location.hostname === this.hostname) {
                
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 800, 'swing');
                }
            }
        });

        /**
         * Add active class to navigation on scroll
         */
        $(window).on('scroll', function() {
            var scrollPos = $(window).scrollTop();
            
            $('section').each(function() {
                var sectionTop = $(this).offset().top - 100;
                var sectionBottom = sectionTop + $(this).outerHeight();
                var sectionId = $(this).attr('id');
                
                if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
                    $('nav a').removeClass('active');
                    $('nav a[href="#' + sectionId + '"]').addClass('active');
                }
            });
        });

        /**
         * Animate skill progress bars on scroll
         */
        function animateSkills() {
            $('.trk-skill-progress-bar').each(function() {
                var skillBar = $(this);
                var skillPercentage = skillBar.css('width');
                
                if (isElementInViewport(skillBar)) {
                    skillBar.css('width', '0%').animate({
                        width: skillPercentage
                    }, 1500);
                }
            });
        }

        /**
         * Check if element is in viewport
         */
        function isElementInViewport(el) {
            var rect = el[0].getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }

        /**
         * Trigger animations on scroll
         */
        var skillsAnimated = false;
        $(window).on('scroll', function() {
            if (!skillsAnimated && $('.trk-skill-progress-bar').length) {
                animateSkills();
                skillsAnimated = true;
            }
        });

        /**
         * Portfolio item hover effect
         */
        $('.portfolio-item').hover(
            function() {
                $(this).find('.portfolio-overlay').fadeIn(300);
            },
            function() {
                $(this).find('.portfolio-overlay').fadeOut(300);
            }
        );

        /**
         * Add fade-in animation to elements on scroll
         */
        function fadeInOnScroll() {
            $('.fade-in-element').each(function() {
                if (isElementInViewport($(this))) {
                    $(this).addClass('fade-in-active');
                }
            });
        }

        $(window).on('scroll', fadeInOnScroll);
        fadeInOnScroll(); // Run on page load

        /**
         * Mobile menu toggle (if needed)
         */
        $('.mobile-menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.primary-navigation').toggleClass('mobile-menu-open');
        });

        /**
         * Back to top button
         */
        if ($('#back-to-top').length) {
            var scrollTrigger = 300;
            
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > scrollTrigger) {
                    $('#back-to-top').addClass('show');
                } else {
                    $('#back-to-top').removeClass('show');
                }
            });

            $('#back-to-top').on('click', function(e) {
                e.preventDefault();
                $('html, body').animate({ scrollTop: 0 }, 800);
            });
        }

        /**
         * Lazy load images
         */
        if ('loading' in HTMLImageElement.prototype) {
            const images = document.querySelectorAll('img[loading="lazy"]');
            images.forEach(img => {
                img.src = img.dataset.src;
            });
        }

    });

})(jQuery);
