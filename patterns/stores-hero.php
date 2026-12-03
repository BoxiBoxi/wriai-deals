<?php
/**
 * Title: Trang chủ kiểu 2: banner + lối tắt theo sàn
 * Slug: wriai-deals/stores-hero
 * Categories: wriai-deals
 * Keywords: banner, sàn, shopee, lazada, tiki, tiktok
 * Viewport width: 1200
 *
 * Bốn ô sàn chỉ là chữ (không dùng logo) và trỏ tới link /go/san-<tên>/ của Wriai Toolkit (trang chủ của sàn).
 *
 * @package wriai-deals
 */

$wdl_stores = array(
	array( 'shopee', 'Shopee Mall', 'san-shopee' ),
	array( 'lazada', 'LazMall', 'san-lazada' ),
	array( 'tiki', 'Tiki Trading', 'san-tiki' ),
	array( 'tiktok', 'TikTok Shop', 'san-tiktok' ),
);
$wdl_tiles = '';
foreach ( $wdl_stores as $wdl_s ) {
	$wdl_tiles .= '<!-- wp:paragraph {"className":"wdl-store-tile wdl-store--' . $wdl_s[0] . '"} -->' . "\n"
		. '<p class="wdl-store-tile wdl-store--' . $wdl_s[0] . '"><a href="' . esc_url( home_url( '/go/' . $wdl_s[2] . '/' ) ) . '" target="_blank" rel="sponsored nofollow noopener"><span class="wdl-sd"></span><strong>' . esc_html( $wdl_s[1] ) . '</strong><span>Xem deal trên sàn</span></a></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n";
}
?>
<!-- wp:group {"className":"wdl-banner","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-banner"><!-- wp:group {"className":"wdl-wrap wdl-banner-in","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-wrap wdl-banner-in"><!-- wp:paragraph {"className":"wdl-pill is-dark"} -->
<p class="wdl-pill is-dark">Cập nhật mỗi sáng · Chỉ shop Mall và Official</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Mọi deal đáng mua, <em>gom về một chỗ</em>.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wdl-lead"} -->
<p class="wdl-lead">Chọn sàn bạn hay mua, hoặc kéo xuống xem flash sale, voucher và review theo từng nhóm hàng.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"wdl-store-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-store-tiles"><?php echo $wdl_tiles; // phpcs:ignore WordPress.Security.EscapeOutput -- đã escape từng phần. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-wrap wdl-hero-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-wrap wdl-hero-wrap"><!-- wp:pattern {"slug":"wriai-deals/trust"} /--></div>
<!-- /wp:group -->
