<?php
/**
 * Title: Chân trang
 * Slug: wriai-deals/footer
 * Categories: wriai-deals
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package wriai-deals
 */

$wdl_tree  = wriai_deals_category_tree();
$wdl_pages = array();
foreach ( array( 'gioi-thieu' => 'Giới thiệu', 'cong-khai-lien-ket' => 'Công khai liên kết', 'chinh-sach-bao-mat' => 'Chính sách bảo mật', 'lien-he' => 'Liên hệ hợp tác' ) as $wdl_slug => $wdl_label ) {
	$wdl_p = get_page_by_path( $wdl_slug );
	if ( $wdl_p && 'publish' === $wdl_p->post_status ) {
		$wdl_pages[] = array( $wdl_label, get_permalink( $wdl_p ) );
	}
}
$wdl_credit = wriai_deals_credit();
?>
<!-- wp:group {"className":"wdl-footer","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-footer"><!-- wp:group {"className":"wdl-wrap wdl-ft","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-wrap wdl-ft"><!-- wp:group {"className":"wdl-ft-brand","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-ft-brand"><!-- wp:group {"className":"wdl-logo","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group wdl-logo"><!-- wp:site-logo {"width":36,"shouldSyncIcon":true} /-->

<!-- wp:group {"className":"wdl-logo-t","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-logo-t"><!-- wp:site-title {"level":0,"className":"wdl-brand"} /-->

<!-- wp:site-tagline {"className":"wdl-tagline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"wdl-ft-about"} -->
<p class="wdl-ft-about">Trang tổng hợp deal, mã giảm giá và review sản phẩm cho người mua sắm online. Chúng tôi đọc kỹ giá và điều kiện trước khi giới thiệu.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"wdl-ft-stores"} -->
<p class="wdl-ft-stores"><span>Shopee</span><span>Lazada</span><span>Tiki</span><span>TikTok Shop</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-ft-col","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-ft-col"><!-- wp:heading {"level":5} -->
<h5 class="wp-block-heading">Danh mục</h5>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( array_slice( $wdl_tree['leaves'], 0, 6 ) as $wdl_c ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( get_category_link( $wdl_c ) ); ?>"><?php echo esc_html( $wdl_c->name ); ?></a></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-ft-col","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-ft-col"><!-- wp:heading {"level":5} -->
<h5 class="wp-block-heading">Thông tin</h5>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><?php foreach ( $wdl_pages as $wdl_p ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $wdl_p[1] ); ?>"><?php echo esc_html( $wdl_p[0] ); ?></a></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-ft-col wdl-ft-note","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-ft-col wdl-ft-note"><!-- wp:heading {"level":5} -->
<h5 class="wp-block-heading">Công khai</h5>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Một số liên kết là liên kết tiếp thị: chúng tôi có thể nhận hoa hồng khi bạn mua, giá bạn trả không đổi. Giá và khuyến mại có thể thay đổi theo thời gian thực trên sàn.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wdl-wrap wdl-copy","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group wdl-wrap wdl-copy"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?></p>
<!-- /wp:paragraph -->
<?php if ( $wdl_credit ) : ?>

<!-- wp:paragraph {"className":"wdl-credit"} -->
<p class="wdl-credit"><?php echo wp_kses( $wdl_credit, array( 'a' => array( 'href' => array(), 'rel' => array() ) ) ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
