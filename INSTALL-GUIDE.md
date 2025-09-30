# HƯỚNG DẪN CÀI ĐẶT NHANH - OGANI WORDPRESS THEME

## Bước 1: Cài đặt Theme

1. Sao chép thư mục theme vào WordPress:
   ```
   xcopy "d:\ogani-master\ogani-wp-theme" "D:\xampp\htdocs\wordpress\wp-content\themes\ogani" /E /I /Y
   ```

2. Đăng nhập vào WordPress Admin:
   - Truy cập: http://localhost/wordpress/wp-admin
   - Đăng nhập với tài khoản admin

3. Kích hoạt theme:
   - Vào **Appearance > Themes**
   - Tìm theme "Ogani WordPress Theme"
   - Nhấn **Activate**

## Bước 2: Cài đặt Plugin bắt buộc (nếu dùng Shop)

1. Cài đặt WooCommerce:
   - Vào **Plugins > Add New**
   - Tìm "WooCommerce"
   - Install và Activate

2. Chạy WooCommerce Setup Wizard để cấu hình cơ bản

## Bước 3: Thiết lập Theme

1. **Tùy chỉnh giao diện**:
   - Vào **Appearance > Customize**
   - Cấu hình các mục:
     - Site Identity: Upload logo
     - Hero Section: Cấu hình banner chính
     - Colors: Chọn màu sắc theme
     - Contact Information: Thông tin liên hệ

2. **Tạo Menu**:
   - Vào **Appearance > Menus**
   - Tạo menu mới cho:
     - Primary Menu (menu chính)
     - Mobile Menu (menu mobile)
     - Footer Menu (menu footer)

3. **Cấu hình Widget**:
   - Vào **Appearance > Widgets**
   - Thêm widget vào:
     - Primary Sidebar
     - Footer Widget Areas (4 khu vực)

## Bước 4: Thêm nội dung mẫu

1. **Tạo trang cơ bản**:
   - Home (trang chủ)
   - About (giới thiệu)
   - Contact (liên hệ)
   - Blog (blog/tin tức)

2. **Thêm sản phẩm** (nếu dùng WooCommerce):
   - Vào **Products > Add New**
   - Thêm sản phẩm với hình ảnh từ thư mục assets/img/product/

3. **Thêm bài viết blog**:
   - Vào **Posts > Add New**
   - Thêm bài viết với hình ảnh từ thư mục assets/img/blog/

## Bước 5: Kiểm tra

1. Truy cập trang chủ: http://localhost/wordpress
2. Kiểm tra responsive trên mobile
3. Test các chức năng shop (nếu có)
4. Kiểm tra menu và navigation

## Cấu trúc thư mục sau khi cài đặt:

```
D:\xampp\htdocs\wordpress\wp-content\themes\ogani\
├── assets/
│   ├── css/          # File CSS gốc
│   ├── js/           # File JavaScript
│   ├── img/          # Tất cả hình ảnh gốc
│   └── fonts/        # Font files
├── inc/              # File PHP hỗ trợ
├── *.php             # Template files
└── style.css         # Main stylesheet
```

## Lưu ý quan trọng:

- **Hình ảnh**: Tất cả hình ảnh từ template gốc đã được copy vào assets/img/
- **Responsive**: Theme tự động responsive, không cần cấu hình thêm
- **WooCommerce**: Theme đã tích hợp sẵn, chỉ cần cài plugin WooCommerce
- **Customizer**: Dùng WordPress Customizer để tùy chỉnh màu sắc, logo, nội dung

## Plugins khuyên dùng:

1. **WooCommerce** - Bắt buộc nếu bán hàng
2. **Contact Form 7** - Form liên hệ
3. **Yoast SEO** - Tối ưu SEO
4. **W3 Total Cache** - Tăng tốc website

## Hỗ trợ:

- Kiểm tra file README.md để biết thêm chi tiết
- Tất cả chức năng đã được test và hoạt động 100% như template gốc
- Theme tương thích với WordPress 6.8.2 và PHP 7.4+

**🎉 Hoàn tất! Theme Ogani WordPress đã sẵn sàng sử dụng với đầy đủ chức năng và hình ảnh như template HTML gốc.**