---
description: Quy chuẩn tổ chức SCSS, JS, SVG và build cho theme hoiantravel.
---

# Hoi An Travel Theme - Frontend Assets Rules

1. **Không viết CSS/JS inline trong file PHP:**
   - Tuyệt đối không viết thẻ `<style>...</style>` hoặc `<script>...</script>` trực tiếp vào các file `.php` (kể cả `template-parts/` hay page templates).
2. **Tổ chức SCSS chuẩn mực:**
   - Mọi quy tắc giao diện phải được viết bằng SCSS trong `assets/scss/` (bổ sung vào partial hiện có hoặc tạo partial mới theo component/page và `@import` vào `assets/scss/style.scss`).
3. **Tổ chức JS chuẩn mực:**
   - Mọi logic tương tác frontend phải được viết trong `assets/js/components/` (bổ sung vào module hiện có hoặc tạo file `.js` mới và `import` vào `assets/js/index.js`).
4. **Không tự động chạy `npm run build`:**
   - Sau khi cập nhật SCSS hoặc JS, **không** tự ý chạy `npm run build` (hoặc `webpack`), trừ khi người dùng yêu cầu rõ ràng.
5. **Quản lý tập trung SVG qua `inc/svg.php`:**
   - Tuyệt đối không viết thẻ `<svg>...</svg>` trực tiếp trong các file PHP/template/shortcode.
   - Mọi SVG icon mới phải được thêm vào mảng icon trong `inc/svg.php` (hoặc kiểm tra xem đã có sẵn chưa) và gọi lại bằng `ha_svg_icon('ten-icon')`.
