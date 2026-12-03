<?php
/**
 * Title: Đăng ký nhận deal
 * Slug: wriai-deals/subscribe
 * Categories: wriai-deals
 * Keywords: đăng ký, zalo, email, deal
 * Viewport width: 340
 *
 * Form theo quy ước của Wriai Toolkit (data-wriai-subscribe): lưu vào Wriai → Người đăng ký, xuất được CSV.
 *
 * @package wriai-deals
 */

?>
<!-- wp:group {"className":"wdl-box wdl-subs","layout":{"type":"default"}} -->
<div class="wp-block-group wdl-box wdl-subs"><!-- wp:heading {"level":3,"className":"wdl-box-t is-msg"} -->
<h3 class="wp-block-heading wdl-box-t is-msg">Nhận deal qua Zalo</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Mỗi sáng 8h, chúng tôi gửi 5 deal giảm sâu nhất. Không spam, huỷ bất cứ lúc nào.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<form class="wdl-subs-form" data-wriai-subscribe method="post"><input type="hidden" name="wriai_subscribe" value="1"><input type="hidden" name="source" value="Nhận deal qua Zalo"><label class="screen-reader-text" for="wdl-subs-contact">Số điện thoại</label><input id="wdl-subs-contact" name="contact" type="tel" required placeholder="Số điện thoại của bạn" autocomplete="tel"><input name="website" class="wriai-hp" tabindex="-1" autocomplete="off" aria-hidden="true"><button type="submit">Đăng ký nhận deal</button><p data-wriai-subscribe-msg role="status"></p></form>
<!-- /wp:html --></div>
<!-- /wp:group -->
