# Ogani WordPress Theme

A professional, responsive WordPress theme based on the Ogani HTML template by Colorlib. Perfect for organic food stores, grocery shops, and eCommerce websites.

## Features

### Design & Layout
- **Responsive Design**: Fully responsive and mobile-friendly
- **Modern UI**: Clean, professional design with organic/natural styling
- **Customizable Colors**: Easy color scheme customization
- **Typography Options**: Google Fonts integration with Cairo font family
- **Hero Section**: Customizable hero banner with call-to-action

### eCommerce Features (WooCommerce Support)
- **Full WooCommerce Integration**: Complete shop functionality
- **Product Catalog**: Beautiful product grid and list views  
- **Product Pages**: Detailed single product pages with image galleries
- **Shopping Cart**: Custom cart page design
- **Checkout**: Streamlined checkout process
- **Product Categories**: Organized product categorization
- **Product Search**: Advanced product search functionality

### Blog Features
- **Blog Layouts**: Grid and list blog layouts
- **Post Types**: Support for standard post formats
- **Comments**: Threaded comment system
- **Categories & Tags**: Full taxonomy support
- **Recent Posts Widget**: Sidebar widgets for recent content

### Theme Features
- **Custom Menus**: Multiple menu locations (primary, mobile, footer)
- **Widget Areas**: Multiple widget-ready areas
- **Theme Customizer**: Live preview customization options
- **Custom Post Types**: Featured products and testimonials
- **Social Media**: Social media integration
- **Contact Info**: Customizable contact information
- **Newsletter**: Newsletter subscription functionality

### Technical Features
- **WordPress 6.8.2 Compatible**: Latest WordPress version support
- **PHP 7.4+**: Modern PHP compatibility
- **Performance Optimized**: Fast loading and optimized code
- **SEO Friendly**: Clean, semantic HTML markup
- **Translation Ready**: Full translation support with .pot file
- **Child Theme Support**: Easy customization without losing updates

## Installation

### Quick Installation
1. Download the theme files
2. Copy the `ogani` folder to `D:\xampp\htdocs\wordpress\wp-content\themes\`
3. Log into WordPress admin
4. Go to **Appearance > Themes**
5. Activate the **Ogani WordPress Theme**

### Recommended Plugins
- **WooCommerce**: For eCommerce functionality
- **Contact Form 7**: For contact forms
- **Yoast SEO**: For search engine optimization
- **Elementor**: For advanced page building (optional)

## Configuration

### Theme Setup
1. Go to **Appearance > Customize**
2. Configure the following sections:
   - **Site Identity**: Upload logo and set site title
   - **Hero Section**: Set hero image, title, and description
   - **Colors**: Customize primary and secondary colors
   - **Typography**: Choose font families
   - **Contact Information**: Set phone, email, address
   - **Social Media**: Add social media links

### WooCommerce Setup (if using eCommerce)
1. Install and activate WooCommerce plugin
2. Run the WooCommerce setup wizard
3. Add products and configure shop settings
4. Set up payment methods and shipping

### Menu Setup
1. Go to **Appearance > Menus**
2. Create menus for:
   - Primary Menu (main navigation)
   - Mobile Menu (hamburger menu)
   - Footer Menu (footer links)

### Widget Setup
1. Go to **Appearance > Widgets**
2. Configure widgets for:
   - Primary Sidebar
   - Footer areas (4 widget areas available)

## Customization

### Colors
The theme includes a color customization system:
- Primary Color: Main brand color (buttons, links, etc.)
- Secondary Color: Text and secondary elements
- Use the Theme Customizer for live preview

### Typography
- Body Font: Main content font
- Heading Font: Headings and titles font
- Google Fonts integration available

### Hero Section
- Background Image: Custom hero background
- Title: Main hero title (HTML allowed)
- Subtitle: Hero subtitle text
- Description: Hero description text
- Button: Customizable call-to-action button

## File Structure

```
ogani/
├── assets/
│   ├── css/          # Stylesheets
│   ├── js/           # JavaScript files  
│   ├── img/          # Theme images
│   └── fonts/        # Font files
├── inc/
│   ├── customizer.php        # Theme customizer
│   ├── template-functions.php # Helper functions
│   └── woocommerce.php      # WooCommerce integration
├── style.css         # Main stylesheet (WordPress required)
├── functions.php     # Theme functions
├── index.php         # Main template
├── header.php        # Header template
├── footer.php        # Footer template
├── single.php        # Single post template
├── home.php          # Blog template
├── 404.php           # 404 error template
├── archive-product.php    # WooCommerce shop template
├── single-product.php     # WooCommerce product template
├── cart.php               # WooCommerce cart template
└── screenshot.png    # Theme screenshot
```

## Support & Documentation

### Getting Help
- Check WordPress Codex for general WordPress help
- WooCommerce documentation for eCommerce features
- Theme customizer provides live preview of changes

### Common Issues
1. **WooCommerce styles not working**: Ensure WooCommerce plugin is active
2. **Menu not showing**: Create and assign menus in Appearance > Menus
3. **Images not displaying**: Check file paths and upload images to Media Library
4. **Customizer changes not saving**: Check file permissions

### Performance Tips
- Optimize images before uploading
- Use caching plugins for better performance  
- Minimize plugins to essential ones only
- Keep WordPress and plugins updated

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Changelog

### Version 1.0.0
- Initial release
- Complete Ogani HTML template conversion
- WooCommerce integration
- Theme customizer implementation
- Responsive design
- Blog functionality
- Custom post types
- Widget areas
- Multiple template pages

## Credits

- **Original HTML Template**: [Ogani by Colorlib](https://colorlib.com)
- **Framework**: WordPress
- **eCommerce**: WooCommerce
- **Icons**: Font Awesome, Elegant Icons
- **Fonts**: Google Fonts (Cairo)
- **CSS Framework**: Bootstrap 4.4.1

## License

This theme is licensed under the GPL v2 or later.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.
```

## Development Team

Developed as a complete WordPress theme conversion from the original Ogani HTML template, maintaining 100% design fidelity while adding WordPress and WooCommerce functionality.