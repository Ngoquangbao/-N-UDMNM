/**
 * Customizer Controls
 */
(function($) {
    'use strict';

    // Dependency controls
    wp.customize.bind('ready', function() {
        
        // Show/hide hero button URL based on button text
        wp.customize('ogani_hero_button_text', function(setting) {
            wp.customize.control('ogani_hero_button_url', function(control) {
                var visibility = function() {
                    if (setting.get()) {
                        control.container.slideDown(180);
                    } else {
                        control.container.slideUp(180);
                    }
                };
                
                visibility();
                setting.bind(visibility);
            });
        });

        // Color scheme presets
        $('#customize-control-ogani_color_scheme').on('change', 'select', function() {
            var scheme = $(this).val();
            
            switch(scheme) {
                case 'green':
                    wp.customize('ogani_primary_color').set('#7fad39');
                    wp.customize('ogani_secondary_color').set('#252525');
                    break;
                case 'blue':
                    wp.customize('ogani_primary_color').set('#007cba');
                    wp.customize('ogani_secondary_color').set('#252525');
                    break;
                case 'red':
                    wp.customize('ogani_primary_color').set('#e74c3c');
                    wp.customize('ogani_secondary_color').set('#252525');
                    break;
                case 'orange':
                    wp.customize('ogani_primary_color').set('#f39c12');
                    wp.customize('ogani_secondary_color').set('#252525');
                    break;
            }
        });

    });

})(jQuery);