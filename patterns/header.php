<?php
/**
 * Title: Đầu trang
 * Slug: wriai-deals/header
 * Categories: wriai-deals
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Gồm: dải trên cùng (freeship, liên hệ), hàng logo + ô tìm kiếm lớn + liên kết nhỏ, thanh chuyên mục ngang có biểu tượng
 * (tự dựng từ chuyên mục, nút "Tất cả" mở bảng mega menu). Sửa chữ dải trên cùng ngay trong Site Editor.
 *
 * @package wriai-deals
 */

$wdl_contact = get_page_by_path( 'lien-he' );
$wdl_disc    = get_page_by_path( 'cong-khai-lien-ket' );
?>
<!-- wp:group {"className":"wdl-topbar","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-topbar"><!-- wp:group {"className":"wdl-wrap wdl-topbar-in","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group wdl-wrap wdl-topbar-in"><!-- wp:paragraph {"className":"wdl-tb-l"} -->
<p class="wdl-tb-l">Nhiều shop miễn phí vận chuyển từ <strong>299.000đ</strong> · Hoàn tiền đến <strong>12%</strong> khi mua qua liên kết</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wdl-tb-r"} -->
<p class="wdl-tb-r"><?php if ( $wdl_disc ) : ?><a href="<?php echo esc_url( get_permalink( $wdl_disc ) ); ?>">Công khai liên kết</a><?php endif; ?><?php if ( $wdl_contact ) : ?><a href="<?php echo esc_url( get_permalink( $wdl_contact ) ); ?>">Liên hệ hợp tác</a><?php endif; ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-hd-main","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-hd-main"><!-- wp:group {"className":"wdl-wrap wdl-hd","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group wdl-wrap wdl-hd"><!-- wp:wriai-deals/slot {"name":"burger"} /-->

<!-- wp:group {"className":"wdl-logo","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group wdl-logo"><!-- wp:site-logo {"width":38,"shouldSyncIcon":true} /-->

<!-- wp:group {"className":"wdl-logo-t","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-logo-t"><!-- wp:site-title {"level":0,"className":"wdl-brand"} /-->

<!-- wp:site-tagline {"className":"wdl-tagline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:search {"label":"Tìm kiếm","showLabel":false,"placeholder":"Tìm sản phẩm, bài review, mã giảm giá…","buttonText":"Tìm kiếm","buttonPosition":"button-inside","className":"wdl-search"} /-->

<!-- wp:wriai-deals/slot {"name":"hdlinks"} /--></div>
<!-- /wp:group -->

<!-- wp:wriai-deals/slot {"name":"catnav"} /--></div>
<!-- /wp:group -->

<!-- wp:wriai-deals/slot {"name":"drawer"} /-->
