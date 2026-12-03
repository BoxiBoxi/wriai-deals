<?php
/**
 * Title: Công khai liên kết
 * Slug: wriai-deals/disclosure
 * Categories: wriai-deals
 * Keywords: affiliate, tiếp thị liên kết, công khai
 * Viewport width: 340
 *
 * @package wriai-deals
 */

$wdl_page = get_page_by_path( 'cong-khai-lien-ket' );
?>
<!-- wp:group {"className":"wdl-disc","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-disc"><!-- wp:paragraph -->
<p><strong>Công khai liên kết.</strong> Một số liên kết trên site là liên kết tiếp thị. Khi bạn mua qua liên kết, chúng tôi có thể nhận hoa hồng từ sàn, giá bạn trả không thay đổi. Nội dung review được biên tập độc lập.<?php if ( $wdl_page ) : ?> <a href="<?php echo esc_url( get_permalink( $wdl_page ) ); ?>">Xem chi tiết</a><?php endif; ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
