/**
 * Customizer Live Preview
 */
(function($) {
    'use strict';

    // Hero title
    wp.customize('ogani_hero_title', function(value) {
        value.bind(function(newval) {
            $('.hero__text h2').html(newval);
        });
    });

    // Hero subtitle
    wp.customize('ogani_hero_subtitle', function(value) {
        value.bind(function(newval) {
            $('.hero__text span').text(newval);
        });
    });

    // Hero description
    wp.customize('ogani_hero_desc', function(value) {
        value.bind(function(newval) {
            $('.hero__text p').text(newval);
        });
    });

    // Hero button text
    wp.customize('ogani_hero_button_text', function(value) {
        value.bind(function(newval) {
            $('.hero__text .primary-btn').text(newval);
        });
    });

    // Primary color
    wp.customize('ogani_primary_color', function(value) {
        value.bind(function(newval) {
            $('head').append('<style>.primary-btn, .site-btn, .header__cart__price span { background-color: ' + newval + ' !important; }</style>');
        });
    });

    // Secondary color
    wp.customize('ogani_secondary_color', function(value) {
        value.bind(function(newval) {
            $('head').append('<style>.header__menu ul li a { color: ' + newval + ' !important; }</style>');
        });
    });

    // Footer copyright
    wp.customize('ogani_footer_copyright', function(value) {
        value.bind(function(newval) {
            $('.footer__copyright__text p').html(newval);
        });
    });

    // Newsletter title
    wp.customize('ogani_newsletter_title', function(value) {
        value.bind(function(newval) {
            $('.footer__widget h6').first().text(newval);
        });
    });

    // Newsletter description
    wp.customize('ogani_newsletter_desc', function(value) {
        value.bind(function(newval) {
            $('.footer__widget p').first().text(newval);
        });
    });

    // Body font
    wp.customize('ogani_body_font', function(value) {
        value.bind(function(newval) {
            $('body').css('font-family', newval + ', sans-serif');
        });
    });

    // Heading font
    wp.customize('ogani_heading_font', function(value) {
        value.bind(function(newval) {
            $('h1, h2, h3, h4, h5, h6, .hero__text h2, .section-title h2').css('font-family', newval + ', sans-serif');
        });
    });

})(jQuery);