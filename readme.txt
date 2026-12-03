=== Wriai Deals ===
Contributors: wriai
Requires at least: 6.6
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme cho site săn deal, mã giảm giá và review bán hàng tiếp thị liên kết (Shopee, Lazada, Tiki, TikTok Shop). Tông trắng, đen, đỏ.

== Có gì trong theme ==

* Menu điện thoại (dưới 783px): nút ☰ ở đầu trang mở ngăn kéo gồm chuyên mục (có cấp con), Deal hôm nay, Voucher, Công khai liên kết; đóng bằng nút X, phím Esc hoặc bấm nền. Thanh chuyên mục ngang chỉ hiện trên màn hình lớn.

* Thanh trên cùng (freeship, liên hệ), header có ô tìm kiếm lớn, thanh chuyên mục ngang có biểu tượng, nút "Tất cả" mở bảng mega menu (tự dựng từ chuyên mục, chuyên mục cha có con lên đầu bảng).
* Trang chủ: hero, "Deal của ngày" có đồng hồ đếm ngược, dải cam kết, lưới Flash sale (thẻ sản phẩm có % giảm, nơi bán, giá mới/cũ, thanh "đã bán", nút "Đến nơi bán"), Voucher có nút Sao chép, "Đọc trước khi mua" (thẻ bài có hộp "Sản phẩm trong bài"), cột phải (đọc nhiều, bán chạy tuần này, đăng ký nhận deal, công khai liên kết).
* Hộp sản phẩm trong bài (ảnh, nơi bán, giá, điểm nổi bật, nút mua), hộp tóm tắt, bảng, trích dẫn, FAQ.
* Link mua nên dùng link /go/<slug>/ của plugin Wriai Toolkit (có rel="sponsored nofollow" và đếm click).
* JS rất nhỏ (đếm ngược, sao chép mã, chia sẻ), không dùng jQuery. Font Be Vietnam Pro nằm trong theme.

== Đổi kiểu trang chủ ==

Mặc định (kiểu 1 "Cửa hàng deal", bám mockup): trang chủ dùng templates/front-page.html.
Muốn kiểu khác: Trang → mở trang đang đặt làm trang chủ → cột phải "Template" → chọn:

* "Trang chủ: Deal theo chuyên mục": banner tối + bốn ô sàn (chữ, link trang chủ sàn), flash sale và voucher cuộn ngang, mỗi chuyên mục một hàng bài, không có cột phải.
* "Trang chủ: Tạp chí review": bài nổi bật lớn + 4 bài nhỏ, bảng deal tổng hợp từ các hộp sản phẩm trong bài, voucher, danh sách bài dạng hàng và cột phải.

Chọn lại "Mặc định" để về kiểu 1.

== Đổi kiểu trang bài viết ==

Mặc định: ảnh đầu bài + cột phải. Sửa bài viết → cột phải "Template" (hoặc "Mẫu") → chọn:

* "Bài viết: Ảnh lớn toàn chiều rộng": tiêu đề giữa trang, ảnh 21:9 rộng, nội dung một cột.
* "Bài viết: Đọc tập trung": cột hẹp 740px, mô tả ngắn dưới tiêu đề, không ảnh đầu bài.

== Sửa Deal của ngày, Flash sale, Voucher, Banner cột phải ==

Deal và voucher không phải loại nội dung riêng: chúng là pattern đồng bộ, sửa trực tiếp trong Giao diện → Trình chỉnh sửa → Patterns:

* "Deal của ngày" (slug deal-cua-ngay): ảnh, tên, giá, nơi bán, link nút.
* "Flash sale" (slug flash-sale): mỗi thẻ là một nhóm khối; nhân đôi thẻ để thêm sản phẩm. Thanh "đã bán" là khối HTML (đổi số % trong style width). Đồng hồ: khối HTML có thuộc tính data-wdl-countdown, "slot:6" = kết thúc ở mốc 6 giờ kế tiếp theo giờ Việt Nam ("slot:24" = hết ngày), hoặc ngày giờ cụ thể như "2026-12-12T23:59:00+07:00".
* "Voucher" (slug voucher): sửa mã trong khối chữ có `<code>`; nút "Sao chép" tự chép mã trong thẻ đó.
* "Banner cột phải" (slug banner-cot-phai): ảnh, nút, link tài trợ tuỳ ý.

Khi cài theme, lần đầu vào trang quản trị theme tự tạo sẵn "Voucher" và "Banner cột phải" với nội dung mẫu, chỉ cần sửa lại. Xoá pattern nào thì khối đó ẩn, theme không tạo lại. Chưa có "Deal của ngày" / "Flash sale" thì theme tự dựng từ các hộp sản phẩm trong bài.

== Hộp sản phẩm trong bài ==

Chèn pattern "Hộp sản phẩm" (nhóm "Wriai Deals: trong bài viết"). Theme đọc hộp sản phẩm đầu tiên trong mỗi bài để hiện "Sản phẩm trong bài" trên thẻ bài, "Bảng deal" (trang chủ kiểu 3) và "Bán chạy tuần này" (cột phải). Giữ nguyên các class wdl-store, wdl-product-name, wdl-price (giá mới trong thẻ strong, giá cũ trong thẻ s) và nút có class wdl-btn-buy. Kết quả được lưu đệm trong meta _wdl_product_v4 và tự tính lại khi lưu bài.

== Công khai liên kết và form nhận deal ==

* Đoạn "Công khai liên kết" ở cột phải là pattern wriai-deals/disclosure; trang chi tiết là trang có slug cong-khai-lien-ket.
* Ô "Nhận deal qua Zalo" ở cột phải (pattern wriai-deals/subscribe) dùng quy ước của Wriai Toolkit 0.3.0 trở lên: số điện thoại được lưu vào Wriai → Người đăng ký trong trang quản trị (có xuất CSV), không cần dịch vụ email. Cần bật plugin Wriai Toolkit. Muốn đổi nhãn nguồn, sửa giá trị input name="source"; muốn nhận email thay vì số điện thoại, đổi type và placeholder của input name="contact".
* Giỏ hàng và đăng nhập trong mockup đã bỏ vì site không có chức năng đó; thay bằng hai liên kết "Mã giảm giá" và "Công khai liên kết".

== Khối dữ liệu trong Site Editor ==

Các phần tự điền (flash sale, bài đọc nhiều, mục lục...) là block "Khối dữ liệu theme" (wriai-deals/slot). Trong Site Editor khối hiển thị nội dung xem trước thật (lấy bài mới nhất làm mẫu); chọn loại ở cột phải. Khối Nhóm có class wdl-slot--<tên> của các template cũ vẫn chạy.

== Chuyên mục ==

Thanh chuyên mục lấy chuyên mục có bài; thứ tự ưu tiên: cong-nghe, gia-dung, lam-dep, meo-mua-sam, qua-tang (đổi bằng filter wriai_deals_cat_order). Chuyên mục cha (ví dụ "Review") chứa các chuyên mục con thì hiện trong bảng mega menu. Chuyên mục "Quà tặng" tô đỏ.

== Nạp nội dung demo ==

Playground: tools/blueprint-deals.json (đọc tools/demo-deals.php, tools/demo-deals/site.json, posts.json hoặc posts.sample.json, ảnh trong tools/demo-deals/images).

== Copyright ==

Wriai Deals WordPress Theme, (C) 2026 Wriai.
Wriai Deals is distributed under the terms of the GNU GPL v2 or later.

= Fonts =

Be Vietnam Pro, (C) 2021 The Be Vietnam Pro Project Authors
License: SIL Open Font License, Version 1.1 – assets/fonts/be-vietnam-pro/OFL.txt

= Images =

Logo trong assets/images do Wriai tạo, phát hành theo GPL v2 or later.
screenshot.png dùng ảnh từ Pexels, Pixabay, Unsplash (giấy phép miễn phí của từng trang).

= Icons =

Lucide, ISC License – https://lucide.dev/license

== Changelog ==

= 0.1.2 =
* Sửa thẻ Voucher: đường gạch đứt chạy hết chiều ngang, bỏ khoảng trống thừa quanh nút Sao chép.
* Sửa link ở dòng bản quyền chân trang bấm không được (trùng class với nút Sao chép).
* Tự tạo sẵn pattern đồng bộ Voucher và Banner cột phải (nội dung mẫu) khi cài theme, không cần nạp demo.

= 0.1.1 =
* Khối dữ liệu theme (wriai-deals/slot) thay cho Nhóm rỗng: xem trước thật trong Site Editor.
* Form nhận deal lưu vào Wriai → Người đăng ký (Wriai Toolkit 0.3.0).
* Menu hamburger cho điện thoại.

= 0.1.0 =
* Bản đầu tiên.
