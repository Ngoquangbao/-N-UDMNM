/**
 * Custom JavaScript for Ogani WordPress Theme
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        
        // Initialize theme
        initTheme();
        
        // Initialize WooCommerce
        if (typeof wc_add_to_cart_params !== 'undefined') {
            initWooCommerce();
        }
        
        // Initialize search
        initSearch();
        
        // Initialize newsletter
        initNewsletter();
        
        // Initialize mobile menu
        initMobileMenu();
        
        // Initialize smooth scroll
        initSmoothScroll();
        
        // Initialize lazy loading
        initLazyLoading();
        
        // Initialize tooltips
        initTooltips();
        
        // Initialize popovers
        initPopovers();
        
        // Initialize modals
        initModals();
        
        // Initialize carousels
        initCarousels();
        
        // Initialize filters
        initFilters();
        
        // Initialize animations
        initAnimations();
        
        // Initialize responsive
        initResponsive();
        
    });

    // Window load
    $(window).on('load', function() {
        
        // Initialize after everything is loaded
        initAfterLoad();
        
    });

    // Window resize
    $(window).on('resize', function() {
        
        // Handle resize events
        handleResize();
        
    });

    // Window scroll
    $(window).on('scroll', function() {
        
        // Handle scroll events
        handleScroll();
        
    });

    /**
     * Initialize theme
     */
    function initTheme() {
        
        // Add body classes
        $('body').addClass('ogani-theme');
        
        // Initialize tooltips
        if (typeof $.fn.tooltip !== 'undefined') {
            $('[data-toggle="tooltip"]').tooltip();
        }
        
        // Initialize popovers
        if (typeof $.fn.popover !== 'undefined') {
            $('[data-toggle="popover"]').popover();
        }
        
        // Initialize modals
        if (typeof $.fn.modal !== 'undefined') {
            $('.modal').modal();
        }
        
        // Initialize carousels
        if (typeof $.fn.owlCarousel !== 'undefined') {
            $('.owl-carousel').owlCarousel();
        }
        
        // Initialize filters
        if (typeof $.fn.mixItUp !== 'undefined') {
            $('.filter-container').mixItUp();
        }
        
        // Initialize animations
        if (typeof $.fn.animate !== 'undefined') {
            $('.animate-on-scroll').each(function() {
                var $this = $(this);
                var animation = $this.data('animation') || 'fadeIn';
                var delay = $this.data('delay') || 0;
                
                setTimeout(function() {
                    $this.addClass('animated ' + animation);
                }, delay);
            });
        }
        
    }

    /**
     * Initialize WooCommerce
     */
    function initWooCommerce() {
        
        // Add to cart AJAX
        $(document).on('click', '.add_to_cart_button', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var product_id = $button.data('product_id');
            var quantity = $button.data('quantity') || 1;
            
            // Show loading
            $button.addClass('loading');
            $button.text('Adding...');
            
            // AJAX request
            $.ajax({
                url: wc_add_to_cart_params.ajax_url,
                type: 'POST',
                data: {
                    action: 'ogani_add_to_cart',
                    product_id: product_id,
                    quantity: quantity,
                    nonce: wc_add_to_cart_params.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Update cart count
                        $('.cart-count').text(response.data.cart_count);
                        
                        // Update cart total
                        $('.cart-total').html(response.data.cart_total);
                        
                        // Show success message
                        showMessage('Product added to cart successfully!', 'success');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Added to Cart');
                        
                        // Trigger event
                        $(document).trigger('added_to_cart', [response.data]);
                    } else {
                        // Show error message
                        showMessage('Failed to add product to cart.', 'error');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Add to Cart');
                    }
                },
                error: function() {
                    // Show error message
                    showMessage('An error occurred. Please try again.', 'error');
                    
                    // Update button
                    $button.removeClass('loading');
                    $button.text('Add to Cart');
                }
            });
        });
        
        // Update cart
        $(document).on('click', '.update-cart', function(e) {
            e.preventDefault();
            
            var $form = $(this).closest('form');
            var formData = $form.serialize();
            
            // Show loading
            $(this).addClass('loading');
            $(this).text('Updating...');
            
            // AJAX request
            $.ajax({
                url: wc_add_to_cart_params.ajax_url,
                type: 'POST',
                data: formData + '&action=ogani_update_cart',
                success: function(response) {
                    if (response.success) {
                        // Update cart
                        $('.cart-content').html(response.data.cart_html);
                        
                        // Update cart count
                        $('.cart-count').text(response.data.cart_count);
                        
                        // Update cart total
                        $('.cart-total').html(response.data.cart_total);
                        
                        // Show success message
                        showMessage('Cart updated successfully!', 'success');
                        
                        // Update button
                        $('.update-cart').removeClass('loading');
                        $('.update-cart').text('Update Cart');
                        
                        // Trigger event
                        $(document).trigger('updated_cart', [response.data]);
                    } else {
                        // Show error message
                        showMessage('Failed to update cart.', 'error');
                        
                        // Update button
                        $('.update-cart').removeClass('loading');
                        $('.update-cart').text('Update Cart');
                    }
                },
                error: function() {
                    // Show error message
                    showMessage('An error occurred. Please try again.', 'error');
                    
                    // Update button
                    $('.update-cart').removeClass('loading');
                    $('.update-cart').text('Update Cart');
                }
            });
        });
        
        // Remove from cart
        $(document).on('click', '.remove-from-cart', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var cart_item_key = $button.data('cart_item_key');
            
            // Show loading
            $button.addClass('loading');
            $button.text('Removing...');
            
            // AJAX request
            $.ajax({
                url: wc_add_to_cart_params.ajax_url,
                type: 'POST',
                data: {
                    action: 'ogani_remove_from_cart',
                    cart_item_key: cart_item_key,
                    nonce: wc_add_to_cart_params.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Update cart
                        $('.cart-content').html(response.data.cart_html);
                        
                        // Update cart count
                        $('.cart-count').text(response.data.cart_count);
                        
                        // Update cart total
                        $('.cart-total').html(response.data.cart_total);
                        
                        // Show success message
                        showMessage('Product removed from cart!', 'success');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Remove');
                        
                        // Trigger event
                        $(document).trigger('removed_from_cart', [response.data]);
                    } else {
                        // Show error message
                        showMessage('Failed to remove product from cart.', 'error');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Remove');
                    }
                },
                error: function() {
                    // Show error message
                    showMessage('An error occurred. Please try again.', 'error');
                    
                    // Update button
                    $button.removeClass('loading');
                    $button.text('Remove');
                }
            });
        });
        
    }

    /**
     * Initialize search
     */
    function initSearch() {
        
        // Search form
        $('.search-form').on('submit', function(e) {
            var $form = $(this);
            var $input = $form.find('.search-field');
            var query = $input.val().trim();
            
            if (query.length < 3) {
                e.preventDefault();
                showMessage('Please enter at least 3 characters to search.', 'warning');
                return false;
            }
        });
        
        // Live search
        $('.search-field').on('input', function() {
            var $input = $(this);
            var query = $input.val().trim();
            
            if (query.length >= 3) {
                // Debounce search
                clearTimeout($input.data('search-timeout'));
                $input.data('search-timeout', setTimeout(function() {
                    performLiveSearch(query);
                }, 300));
            } else {
                // Clear results
                $('.search-results').hide();
            }
        });
        
    }

    /**
     * Perform live search
     */
    function performLiveSearch(query) {
        
        $.ajax({
            url: ogani_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'ogani_live_search',
                query: query,
                nonce: ogani_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Show results
                    $('.search-results').html(response.data.html).show();
                }
            },
            error: function() {
                // Hide results
                $('.search-results').hide();
            }
        });
        
    }

    /**
     * Initialize newsletter
     */
    function initNewsletter() {
        
        // Newsletter form
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $input = $form.find('.newsletter-email');
            var email = $input.val().trim();
            
            if (!isValidEmail(email)) {
                showMessage('Please enter a valid email address.', 'error');
                return false;
            }
            
            // Show loading
            var $button = $form.find('.newsletter-submit');
            $button.addClass('loading');
            $button.text('Subscribing...');
            
            // AJAX request
            $.ajax({
                url: ogani_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'ogani_newsletter_subscribe',
                    email: email,
                    nonce: ogani_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        showMessage('Thank you for subscribing!', 'success');
                        
                        // Clear form
                        $input.val('');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Subscribe');
                    } else {
                        // Show error message
                        showMessage(response.data.message || 'Failed to subscribe. Please try again.', 'error');
                        
                        // Update button
                        $button.removeClass('loading');
                        $button.text('Subscribe');
                    }
                },
                error: function() {
                    // Show error message
                    showMessage('An error occurred. Please try again.', 'error');
                    
                    // Update button
                    $button.removeClass('loading');
                    $button.text('Subscribe');
                }
            });
        });
        
    }

    /**
     * Initialize mobile menu
     */
    function initMobileMenu() {
        
        // Mobile menu toggle
        $('.mobile-menu-toggle').on('click', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var $menu = $('.mobile-menu');
            
            $button.toggleClass('active');
            $menu.toggleClass('active');
            
            // Toggle body scroll
            $('body').toggleClass('menu-open');
        });
        
        // Close mobile menu on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.mobile-menu, .mobile-menu-toggle').length) {
                $('.mobile-menu').removeClass('active');
                $('.mobile-menu-toggle').removeClass('active');
                $('body').removeClass('menu-open');
            }
        });
        
        // Close mobile menu on escape key
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27) {
                $('.mobile-menu').removeClass('active');
                $('.mobile-menu-toggle').removeClass('active');
                $('body').removeClass('menu-open');
            }
        });
        
    }

    /**
     * Initialize smooth scroll
     */
    function initSmoothScroll() {
        
        // Smooth scroll for anchor links
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            var target = $(this.hash);
            
            if (target.length) {
                e.preventDefault();
                
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800, 'swing');
            }
        });
        
    }

    /**
     * Initialize lazy loading
     */
    function initLazyLoading() {
        
        // Lazy load images
        if ('IntersectionObserver' in window) {
            var imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            $('.lazy').each(function() {
                imageObserver.observe(this);
            });
        }
        
    }

    /**
     * Initialize tooltips
     */
    function initTooltips() {
        
        // Custom tooltips
        $('[data-tooltip]').on('mouseenter', function() {
            var $this = $(this);
            var tooltip = $this.data('tooltip');
            
            $this.attr('title', tooltip);
        });
        
    }

    /**
     * Initialize popovers
     */
    function initPopovers() {
        
        // Custom popovers
        $('[data-popover]').on('click', function(e) {
            e.preventDefault();
            
            var $this = $(this);
            var popover = $this.data('popover');
            
            // Remove existing popovers
            $('.custom-popover').remove();
            
            // Create new popover
            var $popover = $('<div class="custom-popover">' + popover + '</div>');
            $('body').append($popover);
            
            // Position popover
            var offset = $this.offset();
            $popover.css({
                position: 'absolute',
                top: offset.top + $this.outerHeight() + 5,
                left: offset.left,
                zIndex: 9999
            });
            
            // Close popover on outside click
            $(document).on('click.popover', function(e) {
                if (!$(e.target).closest('[data-popover], .custom-popover').length) {
                    $('.custom-popover').remove();
                    $(document).off('click.popover');
                }
            });
        });
        
    }

    /**
     * Initialize modals
     */
    function initModals() {
        
        // Custom modals
        $('[data-modal]').on('click', function(e) {
            e.preventDefault();
            
            var $this = $(this);
            var modal = $this.data('modal');
            
            // Show modal
            $('#' + modal).addClass('active');
            $('body').addClass('modal-open');
        });
        
        // Close modal
        $('.modal-close, .modal-overlay').on('click', function() {
            $('.modal').removeClass('active');
            $('body').removeClass('modal-open');
        });
        
        // Close modal on escape key
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27) {
                $('.modal').removeClass('active');
                $('body').removeClass('modal-open');
            }
        });
        
    }

    /**
     * Initialize carousels
     */
    function initCarousels() {
        
        // Hero carousel
        if ($('.hero-carousel').length) {
            $('.hero-carousel').owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 1
                    },
                    1024: {
                        items: 1
                    }
                }
            });
        }
        
        // Product carousel
        if ($('.product-carousel').length) {
            $('.product-carousel').owlCarousel({
                loop: true,
                margin: 30,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    1024: {
                        items: 4
                    }
                }
            });
        }
        
        // Blog carousel
        if ($('.blog-carousel').length) {
            $('.blog-carousel').owlCarousel({
                loop: true,
                margin: 30,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    1024: {
                        items: 3
                    }
                }
            });
        }
        
    }

    /**
     * Initialize filters
     */
    function initFilters() {
        
        // Product filters
        $('.product-filter').on('click', function(e) {
            e.preventDefault();
            
            var $this = $(this);
            var filter = $this.data('filter');
            
            // Update active filter
            $('.product-filter').removeClass('active');
            $this.addClass('active');
            
            // Filter products
            if (filter === 'all') {
                $('.product-item').show();
            } else {
                $('.product-item').hide();
                $('.product-item[data-category="' + filter + '"]').show();
            }
        });
        
        // Price filter
        $('.price-filter').on('change', function() {
            var minPrice = parseFloat($('.price-min').val()) || 0;
            var maxPrice = parseFloat($('.price-max').val()) || Infinity;
            
            $('.product-item').each(function() {
                var $item = $(this);
                var price = parseFloat($item.data('price')) || 0;
                
                if (price >= minPrice && price <= maxPrice) {
                    $item.show();
                } else {
                    $item.hide();
                }
            });
        });
        
    }

    /**
     * Initialize animations
     */
    function initAnimations() {
        
        // Animate on scroll
        $(window).on('scroll', function() {
            $('.animate-on-scroll').each(function() {
                var $this = $(this);
                var elementTop = $this.offset().top;
                var elementBottom = elementTop + $this.outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();
                
                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $this.addClass('animated');
                }
            });
        });
        
    }

    /**
     * Initialize responsive
     */
    function initResponsive() {
        
        // Handle responsive events
        var resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                handleResponsive();
            }, 250);
        });
        
    }

    /**
     * Handle responsive
     */
    function handleResponsive() {
        
        var windowWidth = $(window).width();
        
        // Mobile menu
        if (windowWidth < 768) {
            $('.desktop-menu').hide();
            $('.mobile-menu').show();
        } else {
            $('.desktop-menu').show();
            $('.mobile-menu').hide();
        }
        
        // Carousel responsive
        if (windowWidth < 768) {
            $('.owl-carousel').trigger('destroy.owl.carousel');
            $('.owl-carousel').owlCarousel({
                items: 1,
                loop: true,
                margin: 0,
                nav: true,
                dots: true
            });
        }
        
    }

    /**
     * Initialize after load
     */
    function initAfterLoad() {
        
        // Remove loading class
        $('body').removeClass('loading');
        
        // Initialize animations
        $('.animate-on-load').addClass('animated');
        
    }

    /**
     * Handle resize
     */
    function handleResize() {
        
        // Handle resize events
        handleResponsive();
        
    }

    /**
     * Handle scroll
     */
    function handleScroll() {
        
        // Sticky header
        var scrollTop = $(window).scrollTop();
        
        if (scrollTop > 100) {
            $('.site-header').addClass('sticky');
        } else {
            $('.site-header').removeClass('sticky');
        }
        
        // Back to top button
        if (scrollTop > 300) {
            $('.back-to-top').addClass('visible');
        } else {
            $('.back-to-top').removeClass('visible');
        }
        
    }

    /**
     * Show message
     */
    function showMessage(message, type) {
        
        var $message = $('<div class="message message-' + type + '">' + message + '</div>');
        
        $('body').append($message);
        
        setTimeout(function() {
            $message.addClass('show');
        }, 100);
        
        setTimeout(function() {
            $message.removeClass('show');
            setTimeout(function() {
                $message.remove();
            }, 300);
        }, 3000);
        
    }

    /**
     * Validate email
     */
    function isValidEmail(email) {
        
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
        
    }

    /**
     * Debounce function
     */
    function debounce(func, wait, immediate) {
        
        var timeout;
        return function() {
            var context = this, args = arguments;
            var later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            var callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
        
    }

    /**
     * Throttle function
     */
    function throttle(func, limit) {
        
        var inThrottle;
        return function() {
            var args = arguments;
            var context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(function() {
                    inThrottle = false;
                }, limit);
            }
        };
        
    }

})(jQuery);
