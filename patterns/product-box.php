<?php
/**
 * Title: Hộp sản phẩm (giá, nơi bán, nút mua)
 * Slug: wriai-deals/product-box
 * Categories: wriai-deals-content
 * Keywords: sản phẩm, affiliate, mua, giá, deal
 * Viewport width: 760
 *
 * Khối này cũng là nguồn của hộp "Sản phẩm trong bài" trên thẻ bài viết (theme đọc hộp đầu tiên trong bài).
 * Đổi nút thành link /go/<slug>/ của Wriai Toolkit để đếm click.
 *
 * @package wriai-deals
 */

?>
<!-- wp:group {"className":"wdl-product","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-product"><!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":true} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","className":"wdl-product-img"} -->
<figure class="wp-block-image size-large wdl-product-img"><img src="" alt="Tên sản phẩm" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"wdl-store wdl-store--shopee"} -->
<p class="wdl-store wdl-store--shopee"><span class="wdl-sd"></span>Shopee Mall</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"wdl-product-name"} -->
<h3 class="wp-block-heading wdl-product-name">Tên sản phẩm cần giới thiệu</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"wdl-price"} -->
<p class="wdl-price"><strong>1.290.000đ</strong> <s>2.490.000đ</s> <span class="wdl-off-inline">-48%</span></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"wdl-checks"} -->
<ul class="wp-block-list wdl-checks"><!-- wp:list-item -->
<li>Điểm nổi bật thứ nhất</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Điểm nổi bật thứ hai</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wdl-btn-buy"} -->
<div class="wp-block-button wdl-btn-buy"><a class="wp-block-button__link wp-element-button" href="#" target="_blank" rel="sponsored nofollow noopener">Đến nơi bán</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
