<?php
/**
 * Title: Thẻ bài viết (trong Query Loop)
 * Slug: wriai-deals/post-card
 * Categories: wriai-deals
 * Inserter: no
 *
 * Ảnh, chuyên mục, tiêu đề, mô tả, người viết + thời gian, và hộp "Sản phẩm trong bài" lấy từ hộp sản phẩm đầu tiên trong bài.
 *
 * @package wriai-deals
 */

?>
<!-- wp:group {"className":"wdl-card","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","className":"wdl-card-media"} /-->

<!-- wp:group {"className":"wdl-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-card-body"><!-- wp:post-terms {"term":"category","className":"wdl-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"wdl-card-title"} /-->

<!-- wp:post-excerpt {"excerptLength":26,"className":"wdl-card-excerpt"} /-->

<!-- wp:group {"className":"wdl-by","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group wdl-by"><!-- wp:post-author {"avatarSize":24,"showAvatar":true,"byline":""} /-->

<!-- wp:post-date {"className":"wdl-ago"} /-->

<!-- wp:wriai-deals/slot {"name":"readtime"} /--></div>
<!-- /wp:group -->

<!-- wp:wriai-deals/slot {"name":"inprod"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
