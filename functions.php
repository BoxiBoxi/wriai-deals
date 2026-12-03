<?php
/**
 * Wriai Deals – functions.
 *
 * Các khối động dùng "slot": một khối Nhóm có class wdl-slot--<tên> được thay bằng HTML lúc hiển thị.
 * Deal của ngày, Flash sale, Voucher là pattern đồng bộ (Giao diện → Trình chỉnh sửa → Patterns) nên sửa được
 * ngay trong Site Editor; chưa có pattern thì theme tự dựng từ các hộp sản phẩm trong bài.
 *
 * @package wriai-deals
 */

defined( 'ABSPATH' ) || exit;

define( 'WRIAI_DEALS_VERSION', '0.1.2' );

require_once get_template_directory() . '/inc/icons.php';

/**
 * Hỗ trợ theme.
 */
function wriai_deals_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	load_theme_textdomain( 'wriai-deals', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'wriai_deals_setup' );

/**
 * CSS + JS nhỏ (đếm ngược, sao chép mã, chia sẻ). Không dùng jQuery.
 */
function wriai_deals_enqueue() {
	wp_enqueue_style( 'wriai-deals', get_theme_file_uri( 'assets/css/theme.css' ), array(), WRIAI_DEALS_VERSION . '.' . filemtime( get_theme_file_path( 'assets/css/theme.css' ) ) ); // Đổi URL mỗi lần sửa CSS để CDN không giữ bản cũ.
	wp_enqueue_script(
		'wriai-deals',
		get_theme_file_uri( 'assets/js/deals.js' ),
		array(),
		WRIAI_DEALS_VERSION . '.' . filemtime( get_theme_file_path( 'assets/js/deals.js' ) ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'wriai_deals_enqueue' );

/**
 * Nhóm pattern.
 */
function wriai_deals_pattern_categories() {
	register_block_pattern_category( 'wriai-deals', array( 'label' => __( 'Wriai Deals: trang', 'wriai-deals' ) ) );
	register_block_pattern_category( 'wriai-deals-content', array( 'label' => __( 'Wriai Deals: trong bài viết', 'wriai-deals' ) ) );
}
add_action( 'init', 'wriai_deals_pattern_categories' );

/* ---------------------------------------------------------------------------
 * Biểu tượng
 * ------------------------------------------------------------------------ */

/**
 * Thẻ svg dùng biểu tượng trong sprite (in ở wp_body_open).
 *
 * @param string $name  Tên biểu tượng.
 * @param string $class sm | lg (kích thước).
 */
function wriai_deals_icon( $name, $class = 'sm' ) {
	return '<svg class="wdl-ic wdl-ic--' . esc_attr( $class ) . '" aria-hidden="true" focusable="false"><use href="#wdl-i-' . esc_attr( $name ) . '"/></svg>';
}

/**
 * Sprite biểu tượng, in một lần đầu trang.
 */
function wriai_deals_sprite() {
	$out = '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">';
	foreach ( wriai_deals_icon_paths() as $name => $paths ) {
		$out .= '<symbol id="wdl-i-' . esc_attr( $name ) . '" viewBox="0 0 24 24">' . $paths . '</symbol>';
	}
	echo $out . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput -- hằng số trong theme.
}
add_action( 'wp_body_open', 'wriai_deals_sprite' );

/* ---------------------------------------------------------------------------
 * Tiện ích
 * ------------------------------------------------------------------------ */

/**
 * Khoá sàn từ tên nơi bán (dùng đặt màu chấm).
 *
 * @param string $name Tên nơi bán.
 */
function wriai_deals_store_key( $name ) {
	$n = strtolower( remove_accents( (string) $name ) );
	foreach ( array( 'shopee' => 'shopee', 'laz' => 'lazada', 'tiki' => 'tiki', 'tiktok' => 'tiktok' ) as $needle => $key ) {
		if ( false !== strpos( $n, $needle ) ) {
			return $key;
		}
	}
	return 'other';
}

/**
 * Chữ giá ("1.290.000đ") thành số.
 *
 * @param string $s Chữ giá.
 */
function wriai_deals_price_num( $s ) {
	return (int) preg_replace( '/\D+/', '', (string) $s );
}

/**
 * Phần trăm giảm giữa giá mới và giá cũ (0 nếu không tính được).
 *
 * @param string $now Giá mới.
 * @param string $old Giá cũ.
 */
function wriai_deals_off( $now, $old ) {
	$a = wriai_deals_price_num( $now );
	$b = wriai_deals_price_num( $old );
	return ( $a > 0 && $b > $a ) ? (int) round( ( 1 - $a / $b ) * 100 ) : 0;
}

/**
 * "2 giờ trước" kiểu tiếng Việt.
 *
 * @param int $ts Thời điểm (timestamp).
 */
function wriai_deals_ago( $ts ) {
	$d = max( 0, time() - (int) $ts );
	if ( $d < 3600 ) {
		/* translators: %d: số phút. */
		return sprintf( __( '%d phút trước', 'wriai-deals' ), max( 1, (int) floor( $d / 60 ) ) );
	}
	if ( $d < DAY_IN_SECONDS ) {
		/* translators: %d: số giờ. */
		return sprintf( __( '%d giờ trước', 'wriai-deals' ), (int) floor( $d / 3600 ) );
	}
	if ( $d < 30 * DAY_IN_SECONDS ) {
		/* translators: %d: số ngày. */
		return sprintf( __( '%d ngày trước', 'wriai-deals' ), (int) floor( $d / DAY_IN_SECONDS ) );
	}
	return wp_date( 'd/m/Y', (int) $ts );
}

/**
 * Chữ "x giờ trước" thay cho ngày ở khối ngày đăng có class wdl-ago.
 *
 * @param string   $content  HTML khối.
 * @param array    $block    Dữ liệu khối.
 * @param WP_Block $instance Khối.
 */
function wriai_deals_post_date_ago( $content, $block, $instance ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'wdl-ago' ) || empty( $instance->context['postId'] ) ) {
		return $content;
	}
	$ts = get_post_time( 'U', true, (int) $instance->context['postId'] );
	return (string) preg_replace( '#(<time[^>]*>).*?(</time>)#s', '${1}' . esc_html( wriai_deals_ago( $ts ) ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/post-date', 'wriai_deals_post_date_ago', 10, 3 );

/**
 * Số phút đọc (khoảng 200 từ/phút).
 *
 * @param int $post_id Bài.
 */
function wriai_deals_read_minutes( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) ) );
	if ( $words < 50 ) { // Tiếng Việt: str_word_count đếm sai dấu, ước lượng theo ký tự.
		$words = (int) ( mb_strlen( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) ) / 5 );
	}
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Sản phẩm của bài: đọc từ khối "Hộp sản phẩm" (class wdl-product) đầu tiên trong bài, lưu đệm vào meta.
 *
 * @param int $post_id Bài.
 * @return array|null name, store, now, old, off, img (id), img_url, url
 */
function wriai_deals_post_product( $post_id ) {
	static $mem = array();
	$post_id = (int) $post_id;
	if ( array_key_exists( $post_id, $mem ) ) {
		return $mem[ $post_id ];
	}
	$cached = get_post_meta( $post_id, '_wdl_product_v4', true );
	if ( 'none' === $cached ) {
		$mem[ $post_id ] = null;
		return null;
	}
	if ( is_array( $cached ) && ! empty( $cached['name'] ) ) {
		$mem[ $post_id ] = $cached;
		return $cached;
	}
	$html = (string) get_post_field( 'post_content', $post_id );
	$pos  = false;
	if ( preg_match( '/class="[^"]*wdl-product"/', $html, $pm, PREG_OFFSET_CAPTURE ) ) { // Tìm trong thuộc tính class, không nhầm với JSON của comment khối.
		$pos = $pm[0][1];
	}
	$p = null;
	if ( false !== $pos ) {
		$seg  = substr( $html, $pos, 6000 );
		if ( preg_match( '/class="[^"]*wdl-product"/', $seg, $nx, PREG_OFFSET_CAPTURE, 10 ) ) { // Cắt ở hộp sản phẩm kế tiếp (nếu có).
			$seg = substr( $seg, 0, $nx[0][1] );
		}
		$name = preg_match( '#class="[^"]*wdl-product-name[^"]*"[^>]*>(.*?)</h[1-6]>#s', $seg, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '';
		if ( '' !== $name ) {
			$p = array(
				'name'    => $name,
				'store'   => preg_match( '#class="wdl-store[^"]*"[^>]*>(?:<span[^>]*></span>)?(.*?)</p>#s', $seg, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '',
				'now'     => preg_match( '#<strong[^>]*>(.*?)</strong>#s', $seg, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '',
				'old'     => preg_match( '#<s>(.*?)</s>#s', $seg, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '',
				'img'     => preg_match( '#wp-image-(\d+)#', $seg, $m ) ? (int) $m[1] : 0,
				'img_url' => preg_match( '#<img[^>]+src="([^"]+)"#', $seg, $m ) ? $m[1] : '',
				'url'     => preg_match( '#<a[^>]+class="[^"]*wp-block-button__link[^"]*"[^>]*href="([^"]+)"#', $seg, $m ) || preg_match( '#<a[^>]+href="([^"]+)"[^>]*class="[^"]*wp-block-button__link#', $seg, $m ) ? html_entity_decode( $m[1] ) : '',
			);
			$p['off'] = wriai_deals_off( $p['now'], $p['old'] );
		}
	}
	update_post_meta( $post_id, '_wdl_product_v4', $p ? $p : 'none' );
	$mem[ $post_id ] = $p;
	return $p;
}

/**
 * Sửa bài thì tính lại sản phẩm.
 *
 * @param int $post_id Bài.
 */
function wriai_deals_forget_product( $post_id ) {
	delete_post_meta( $post_id, '_wdl_product_v4' );
}
add_action( 'save_post_post', 'wriai_deals_forget_product' );

/**
 * Ảnh nhỏ của sản phẩm (ưu tiên bản thumbnail trong thư viện).
 *
 * @param array  $p    Sản phẩm.
 * @param string $size Kích thước.
 */
function wriai_deals_product_img( $p, $size = 'thumbnail' ) {
	$url = $p['img'] ? wp_get_attachment_image_url( (int) $p['img'], $size ) : '';
	return $url ? $url : $p['img_url'];
}

/**
 * Các bài có hộp sản phẩm (mới nhất trước), mỗi sản phẩm một lần.
 *
 * @param int   $n       Số sản phẩm.
 * @param int[] $exclude Bài bỏ qua.
 * @return array[] Mỗi phần tử: array( 'post' => WP_Post, 'p' => sản phẩm ).
 */
function wriai_deals_products( $n, $exclude = array() ) {
	static $all = null;
	if ( null === $all ) {
		$all = array();
		foreach ( get_posts( array( 'numberposts' => 40, 'post_type' => 'post' ) ) as $post ) {
			$p = wriai_deals_post_product( $post->ID );
			if ( $p ) {
				$all[] = array( 'post' => $post, 'p' => $p );
			}
		}
	}
	$out  = array();
	$seen = array();
	foreach ( $all as $row ) {
		$key = strtolower( $row['p']['name'] );
		if ( in_array( $row['post']->ID, $exclude, true ) || isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;
		$out[]        = $row;
		if ( count( $out ) >= $n ) {
			break;
		}
	}
	return $out;
}

/**
 * Chấm màu theo sàn + tên nơi bán.
 *
 * @param string $store Tên nơi bán.
 */
function wriai_deals_store_html( $store ) {
	if ( '' === $store ) {
		return '';
	}
	return '<span class="wdl-store wdl-store--' . esc_attr( wriai_deals_store_key( $store ) ) . '"><i class="wdl-sd"></i>' . esc_html( $store ) . '</span>';
}

/**
 * Ảnh đại diện nhỏ của bài (nếu có).
 *
 * @param int    $post_id Bài.
 * @param string $size    Kích thước.
 */
function wriai_deals_thumb( $post_id, $size = 'medium_large' ) {
	return get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy', 'alt' => '' ) );
}

/* ---------------------------------------------------------------------------
 * Mục lục + gắn id tiêu đề (bài viết)
 * ------------------------------------------------------------------------ */

/**
 * Id cho tiêu đề.
 *
 * @param string $text Chữ tiêu đề.
 * @param array  $used Id đã dùng (tham chiếu).
 */
function wriai_deals_heading_id( $text, &$used ) {
	$id   = sanitize_title( remove_accents( wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) ) );
	$id   = $id ? $id : 'muc';
	$base = $id;
	$n    = 2;
	while ( isset( $used[ $id ] ) ) {
		$id = $base . '-' . $n++;
	}
	$used[ $id ] = true;
	return $id;
}

/**
 * Gắn id cho H2/H3 trong bài.
 *
 * @param string $content Nội dung bài.
 */
function wriai_deals_heading_anchors( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
		return $content;
	}
	$used = array();
	return preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		static function ( $m ) use ( &$used ) {
			if ( false !== stripos( $m[2], ' id=' ) ) {
				return $m[0];
			}
			return '<h' . $m[1] . $m[2] . ' id="' . esc_attr( wriai_deals_heading_id( $m[3], $used ) ) . '">' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'wriai_deals_heading_anchors', 30 );

/**
 * Danh sách H2 của bài (cùng cách tạo id với nội dung).
 *
 * @param int $post_id Bài.
 */
function wriai_deals_headings( $post_id ) {
	$html = (string) get_post_field( 'post_content', $post_id );
	if ( ! preg_match_all( '#<h([23])([^>]*)>(.*?)</h\1>#is', $html, $m, PREG_SET_ORDER ) ) {
		return array();
	}
	$used = array();
	$out  = array();
	foreach ( $m as $h ) {
		$id = wriai_deals_heading_id( $h[3], $used );
		if ( '2' === $h[1] ) {
			$out[] = array( 'text' => trim( wp_strip_all_tags( $h[3] ) ), 'id' => $id );
		}
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Slot: block động wriai-deals/slot (tên slot nằm trong thuộc tính "name").
 * Vẫn hỗ trợ kiểu cũ: khối Nhóm có class wdl-slot--<tên> (template người dùng đã lưu không bị vỡ).
 * ------------------------------------------------------------------------ */

/**
 * Nhãn + mô tả tiếng Việt của từng slot (dùng cho khung xem trước rỗng trong Site Editor).
 */
function wriai_deals_slot_labels() {
	return array(
		'catnav'       => array( 'Thanh chuyên mục', 'thanh chuyên mục ngang có biểu tượng và bảng mega menu' ),
		'hdlinks'      => array( 'Liên kết đầu trang', 'liên kết Mã giảm giá và Công khai liên kết cạnh ô tìm kiếm' ),
		'burger'       => array( 'Nút menu điện thoại', 'nút ☰ mở menu trên điện thoại' ),
		'drawer'       => array( 'Ngăn kéo menu điện thoại', 'menu chuyên mục toàn màn hình trên điện thoại' ),
		'deal-of-day'  => array( 'Deal của ngày', 'thẻ deal lớn có đồng hồ đếm ngược' ),
		'flash-sale'   => array( 'Flash sale', 'lưới sản phẩm giảm giá có đồng hồ đếm ngược' ),
		'vouchers'     => array( 'Voucher', 'các thẻ mã giảm giá có nút Sao chép, sửa trong Mẫu khối → "Voucher"' ),
		'news-tabs'    => array( 'Tab chuyên mục', 'các liên kết chuyên mục phía trên danh sách bài' ),
		'hot'          => array( 'Đọc nhiều nhất', 'danh sách 5 bài nhiều bình luận nhất' ),
		'side-related' => array( 'Bài liên quan (cột phải)', 'bài cùng chuyên mục với bài đang xem' ),
		'bestsellers'  => array( 'Bán chạy tuần này', 'sản phẩm lấy từ hộp sản phẩm trong các bài mới' ),
		'promo'        => array( 'Banner cột phải', 'nội dung pattern đồng bộ "Banner cột phải" (cần tạo pattern)' ),
		'toc'          => array( 'Mục lục', 'mục lục tự động từ các tiêu đề H2 trong bài' ),
		'share'        => array( 'Chia sẻ', 'nút chia sẻ Zalo, Facebook, X, chép link' ),
		'author'       => array( 'Hộp tác giả', 'ảnh, tên và giới thiệu của người viết bài' ),
		'related'      => array( 'Bài liên quan cuối bài', 'lưới 4 bài liên quan' ),
		'readtime'     => array( 'Số phút đọc', 'thời gian đọc ước tính của bài' ),
		'inprod'       => array( 'Sản phẩm trong bài', 'hộp ảnh, tên, giá và nút xem giá lấy từ hộp sản phẩm đầu tiên trong bài' ),
		'cat-sections' => array( 'Chuyên mục từng hàng', 'mỗi chuyên mục một hàng 4 bài' ),
		'top-story'    => array( 'Bài nổi bật', 'bài nổi bật lớn và 4 bài nhỏ' ),
		'deal-table'   => array( 'Bảng deal', 'bảng sản phẩm tổng hợp từ các hộp sản phẩm trong bài' ),
	);
}

/**
 * Đang trả lời yêu cầu REST (xem trước trong Site Editor).
 */
function wriai_deals_is_rest_preview() {
	return ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() );
}

/**
 * Xem trước trong editor: dựng "bài hiện tại" giả (bài đang sửa hoặc bài mới nhất) để các slot cần bài có dữ liệu mẫu.
 *
 * @return array|null Trạng thái cũ để khôi phục, null nếu không có bài nào.
 */
function wriai_deals_preview_enter() {
	$id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- chỉ đọc id để xem trước, đã kiểm tra quyền ở REST.
	if ( ! $id || 'post' !== get_post_type( $id ) ) {
		$latest = get_posts( array( 'numberposts' => 1, 'post_type' => 'post', 'fields' => 'ids' ) );
		$id     = $latest ? (int) $latest[0] : 0;
	}
	if ( ! $id ) {
		return null;
	}
	global $wp_query, $post;
	$old   = array( 'q' => $wp_query, 'post' => isset( $post ) ? $post : null );
	$query = new WP_Query( array( 'p' => $id, 'post_type' => 'post', 'posts_per_page' => 1, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	$wp_query = $query; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	if ( $query->have_posts() ) {
		$post = $query->posts[0]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $post );
	}
	$old['id'] = $id;
	return $old;
}

/**
 * Khôi phục sau khi xem trước.
 *
 * @param array|null $old Trạng thái cũ.
 */
function wriai_deals_preview_leave( $old ) {
	if ( ! $old ) {
		return;
	}
	global $wp_query, $post;
	$wp_query = $old['q']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	$post     = $old['post']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	if ( $post ) {
		setup_postdata( $post );
	} else {
		wp_reset_postdata();
	}
}

/**
 * Chạy một slot và trả HTML (dùng chung cho block mới và Nhóm kiểu cũ).
 *
 * @param string $name  Tên slot (catnav, flash-sale...).
 * @param int    $pid   Bài trong Query Loop (0 nếu không có).
 * @param string $class Class người dùng nhập (wdl-scroll làm hàng cuộn ngang).
 */
function wriai_deals_run_slot( $name, $pid = 0, $class = '' ) {
	$name = sanitize_key( str_replace( '_', '-', (string) $name ) );
	$fn   = 'wriai_deals_slot_' . str_replace( '-', '_', $name );
	if ( '' === $name || ! function_exists( $fn ) ) {
		return '';
	}
	$preview = wriai_deals_is_rest_preview();
	if ( $preview && in_array( $name, array( 'burger', 'drawer' ), true ) ) { // Chỉ hiện trên điện thoại nên xem trước bằng khung mô tả.
		$lab = wriai_deals_slot_labels();
		return '<div class="wdl-slot-ph"><strong>' . esc_html( $lab[ $name ][0] ) . '</strong><span>' . esc_html( 'Hiển thị ' . $lab[ $name ][1] . ' (chỉ thấy khi xem ở màn hình nhỏ).' ) . '</span></div>';
	}
	$old     = $preview ? wriai_deals_preview_enter() : null;
	if ( $preview && ! $pid && $old ) {
		$pid = (int) $old['id'];
	}
	$html = (string) call_user_func( $fn, $pid ? $pid : (int) get_the_ID() );
	if ( $preview ) {
		wriai_deals_preview_leave( $old );
		if ( '' === trim( $html ) ) {
			$labels = wriai_deals_slot_labels();
			$lab    = isset( $labels[ $name ] ) ? $labels[ $name ] : array( $name, '' );
			return '<div class="wdl-slot-ph"><strong>' . esc_html( $lab[0] ) . '</strong><span>' . esc_html( 'Hiển thị ' . $lab[1] . '. Chưa có dữ liệu để xem trước.' ) . '</span></div>';
		}
	}
	if ( '' !== $html && false !== strpos( $class, 'wdl-scroll' ) ) {
		$html = '<div class="wdl-scroll">' . $html . '</div>'; // Các hàng cuộn ngang (trang chủ kiểu 2).
	}
	return $html;
}

/**
 * Render của block wriai-deals/slot.
 *
 * @param array    $attrs   Thuộc tính.
 * @param string   $content Nội dung (không dùng).
 * @param WP_Block $block   Khối (có context postId khi nằm trong Query Loop).
 */
function wriai_deals_slot_block( $attrs, $content, $block ) {
	$pid = ( $block && ! empty( $block->context['postId'] ) ) ? (int) $block->context['postId'] : 0;
	return wriai_deals_run_slot( isset( $attrs['name'] ) ? $attrs['name'] : '', $pid, isset( $attrs['className'] ) ? (string) $attrs['className'] : '' );
}

/**
 * Đăng ký block (script editor viết tay, không cần build).
 */
function wriai_deals_register_blocks() {
	register_block_type( get_template_directory() . '/blocks/slot', array( 'render_callback' => 'wriai_deals_slot_block' ) );
}
add_action( 'init', 'wriai_deals_register_blocks' );

/**
 * Kiểu cũ: khối Nhóm có class wdl-slot--<tên> được thay bằng HTML lúc hiển thị.
 *
 * @param string        $content  Nội dung khối.
 * @param array         $block    Dữ liệu khối.
 * @param WP_Block|null $instance Khối (có context postId khi nằm trong Query Loop).
 */
function wriai_deals_render_slot( $content, $block, $instance = null ) {
	if ( 'core/group' !== $block['blockName'] || empty( $block['attrs']['className'] ) || ! preg_match( '/\bwdl-slot--([a-z-]+)/', $block['attrs']['className'], $m ) ) {
		return $content;
	}
	$pid = ( $instance && ! empty( $instance->context['postId'] ) ) ? (int) $instance->context['postId'] : 0;
	return wriai_deals_run_slot( $m[1], $pid, $block['attrs']['className'] );
}
add_filter( 'render_block', 'wriai_deals_render_slot', 10, 3 );

/**
 * Nội dung một pattern đồng bộ theo slug (đã render), rỗng nếu chưa có.
 *
 * @param string $slug Slug.
 */
function wriai_deals_synced( $slug ) {
	$blocks = get_posts( array( 'post_type' => 'wp_block', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1 ) );
	return $blocks ? do_blocks( $blocks[0]->post_content ) : '';
}

/**
 * Tạo sẵn pattern đồng bộ "Voucher" và "Banner cột phải" (nội dung mẫu, sửa trong Mẫu khối) để hai khối này hiện ngay
 * sau khi cài theme, không cần nạp demo. Chạy một lần: xoá pattern sau đó thì khối ẩn và theme không tạo lại.
 */
function wriai_deals_seed_synced() {
	if ( get_option( 'wriai_deals_seeded' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	update_option( 'wriai_deals_seeded', WRIAI_DEALS_VERSION, false );
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( array( 'voucher' => __( 'Voucher', 'wriai-deals' ), 'banner-cot-phai' => __( 'Banner cột phải', 'wriai-deals' ) ) as $slug => $title ) {
		$exists = get_posts( array( 'post_type' => 'wp_block', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		$pat    = $registry->get_registered( 'wriai-deals/' . $slug );
		if ( $exists || ! $pat || empty( $pat['content'] ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'wp_block',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $pat['content'],
			)
		);
	}
}
add_action( 'admin_init', 'wriai_deals_seed_synced' );

/**
 * Chuyên mục dạng lá (không có con) + con của chuyên mục cha, theo thứ tự ưu tiên; dùng cho thanh chuyên mục.
 *
 * @return array{roots:WP_Term[],kids:array<int,WP_Term[]>,leaves:WP_Term[]}
 */
function wriai_deals_category_tree() {
	static $tree = null;
	if ( null !== $tree ) {
		return $tree;
	}
	$all   = get_categories( array( 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	$kids  = array();
	$roots = array();
	foreach ( $all as $t ) {
		if ( $t->parent ) {
			$kids[ $t->parent ][] = $t;
		} else {
			$roots[] = $t;
		}
	}
	$total  = static function ( $t ) use ( &$total, $kids ) {
		$n = (int) $t->count;
		foreach ( isset( $kids[ $t->term_id ] ) ? $kids[ $t->term_id ] : array() as $k ) {
			$n += $total( $k );
		}
		return $n;
	};
	$roots  = array_values( array_filter( $roots, static function ( $t ) use ( $total ) {
		return $total( $t ) > 0;
	} ) );
	$order  = (array) apply_filters( 'wriai_deals_cat_order', array( 'cong-nghe', 'gia-dung', 'lam-dep', 'meo-mua-sam', 'qua-tang' ) );
	$rank   = static function ( $t ) use ( $order ) {
		$i = array_search( $t->slug, $order, true );
		return false === $i ? 100 : $i;
	};
	$leaves = array();
	foreach ( $roots as $r ) {
		if ( ! empty( $kids[ $r->term_id ] ) ) {
			foreach ( $kids[ $r->term_id ] as $k ) {
				if ( $k->count > 0 ) {
					$leaves[] = $k;
				}
			}
		} else {
			$leaves[] = $r;
		}
	}
	usort( $leaves, static function ( $a, $b ) use ( $rank ) {
		return $rank( $a ) <=> $rank( $b ) ?: $b->count <=> $a->count;
	} );
	$tree = array( 'roots' => $roots, 'kids' => $kids, 'leaves' => $leaves );
	return $tree;
}

/**
 * Biểu tượng theo slug chuyên mục.
 *
 * @param string $slug Slug.
 */
function wriai_deals_cat_icon( $slug ) {
	$map = array(
		'cong-nghe'   => 'laptop',
		'gia-dung'    => 'home',
		'lam-dep'     => 'sparkle',
		'meo-mua-sam' => 'wallet',
		'qua-tang'    => 'gift',
		'review'      => 'award',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'grid';
}

/**
 * URL trang danh sách bài (trang "Bài viết" nếu có).
 */
function wriai_deals_blog_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/**
 * Slot: thanh chuyên mục ngang có biểu tượng, nút "Tất cả danh mục" mở bảng (mega menu).
 */
function wriai_deals_slot_catnav() {
	$tree = wriai_deals_category_tree();
	if ( ! $tree['leaves'] ) {
		return '';
	}
	$cur = is_category() ? (int) get_queried_object_id() : 0;

	// Bảng mega: mỗi chuyên mục cha một cột (con hoặc 3 bài mới), thêm cột bài mới nhất.
	$cols = '';
	$mega_roots = $tree['roots'];
	usort( $mega_roots, static function ( $a, $b ) use ( $tree ) { // Chuyên mục có con (ví dụ Review) lên đầu bảng.
		return (int) ! empty( $tree['kids'][ $b->term_id ] ) <=> (int) ! empty( $tree['kids'][ $a->term_id ] );
	} );
	foreach ( array_slice( $mega_roots, 0, 3 ) as $r ) {
		$items = '';
		if ( ! empty( $tree['kids'][ $r->term_id ] ) ) {
			foreach ( $tree['kids'][ $r->term_id ] as $k ) {
				$items .= '<li><a href="' . esc_url( get_category_link( $k ) ) . '">' . wriai_deals_icon( wriai_deals_cat_icon( $k->slug ) ) . esc_html( $k->name ) . '<span>' . (int) $k->count . '</span></a></li>';
			}
		} else {
			foreach ( get_posts( array( 'numberposts' => 3, 'cat' => $r->term_id ) ) as $p ) {
				$items .= '<li><a class="is-post" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
			}
		}
		$cols .= '<div class="wdl-mega-col"><a class="wdl-mega-head" href="' . esc_url( get_category_link( $r ) ) . '">' . esc_html( $r->name ) . wriai_deals_icon( 'chev' ) . '</a><ul>' . $items . '</ul></div>';
	}
	$latest = get_posts( array( 'numberposts' => 1, 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$feat   = '';
	if ( $latest ) {
		$feat = '<a class="wdl-mega-feat" href="' . esc_url( get_permalink( $latest[0] ) ) . '"><span class="wdl-mega-img">' . get_the_post_thumbnail( $latest[0]->ID, 'medium', array( 'loading' => 'eager', 'fetchpriority' => 'low', 'decoding' => 'async', 'alt' => '' ) ) /* Không lazy: ảnh ẩn trong menu để lazy sẽ giữ request. */ . '</span><span class="wdl-mega-kicker">' . esc_html__( 'Mới nhất', 'wriai-deals' ) . '</span><span class="wdl-mega-title">' . esc_html( get_the_title( $latest[0] ) ) . '</span></a>';
	}

	$html  = '<nav class="wdl-cats" aria-label="' . esc_attr__( 'Chuyên mục', 'wriai-deals' ) . '"><div class="wdl-wrap wdl-cats-in">';
	$html .= '<div class="wdl-allcats"><a class="wdl-cat is-all' . ( is_home() || is_front_page() ? ' is-on' : '' ) . '" href="' . esc_url( wriai_deals_blog_url() ) . '">' . wriai_deals_icon( 'grid' ) . esc_html__( 'Tất cả', 'wriai-deals' ) . '</a><div class="wdl-mega">' . $cols . $feat . '</div></div>';
	foreach ( $tree['leaves'] as $t ) {
		$cls   = 'wdl-cat' . ( 'qua-tang' === $t->slug ? ' is-hl' : '' ) . ( $cur === (int) $t->term_id ? ' is-on' : '' );
		$html .= '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( get_category_link( $t ) ) . '">' . wriai_deals_icon( wriai_deals_cat_icon( $t->slug ) ) . esc_html( $t->name ) . '</a>';
	}
	$html .= '<span class="wdl-cats-gap"></span><a class="wdl-cat" href="' . esc_url( home_url( '/#flash' ) ) . '">' . wriai_deals_icon( 'zap' ) . esc_html__( 'Deal hôm nay', 'wriai-deals' ) . '</a><a class="wdl-cat" href="' . esc_url( home_url( '/#voucher' ) ) . '">' . wriai_deals_icon( 'ticket' ) . esc_html__( 'Voucher', 'wriai-deals' ) . '</a>';
	return $html . '</div></nav>';
}


/* ---------------------------------------------------------------------------
 * Menu điện thoại: nút ☰ + ngăn kéo (JS trong assets/js/deals.js)
 * ------------------------------------------------------------------------ */

/**
 * Slot: nút ☰ (chỉ hiện ở màn hình nhỏ).
 */
function wriai_deals_slot_burger() {
	return '<button type="button" class="wdl-burger" aria-expanded="false" aria-controls="wdl-drawer" data-wdl-menu-open><span class="screen-reader-text">' . esc_html__( 'Mở menu', 'wriai-deals' ) . '</span><svg class="wdl-ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>';
}

/**
 * Một dòng của menu điện thoại.
 *
 * @param string $icon  Biểu tượng.
 * @param string $label Chữ.
 * @param string $url   Link.
 * @param string $class Class thêm.
 */
function wriai_deals_dm_link( $icon, $label, $url, $class = '' ) {
	return '<a class="wdl-dm-a ' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . wriai_deals_icon( $icon ) . '<span>' . esc_html( $label ) . '</span></a>';
}

/**
 * Slot: ngăn kéo menu (chuyên mục có cấp con, deal, voucher, công khai liên kết).
 */
function wriai_deals_slot_drawer() {
	$tree = wriai_deals_category_tree();
	$list = '<li>' . wriai_deals_dm_link( 'home', __( 'Trang chủ', 'wriai-deals' ), home_url( '/' ) ) . '</li>';
	foreach ( $tree['roots'] as $r ) {
		if ( ! empty( $tree['kids'][ $r->term_id ] ) ) {
			$kids = '<li>' . wriai_deals_dm_link( 'chev', sprintf( /* translators: %s: tên chuyên mục. */ __( 'Tất cả %s', 'wriai-deals' ), $r->name ), get_category_link( $r ) ) . '</li>';
			foreach ( $tree['kids'][ $r->term_id ] as $k ) {
				if ( $k->count > 0 ) {
					$kids .= '<li>' . wriai_deals_dm_link( wriai_deals_cat_icon( $k->slug ), $k->name, get_category_link( $k ) ) . '</li>';
				}
			}
			$list .= '<li><details class="wdl-dm-sub" open><summary>' . wriai_deals_icon( wriai_deals_cat_icon( $r->slug ) ) . '<span>' . esc_html( $r->name ) . '</span><svg class="wdl-ic wdl-ic--sm wdl-dm-chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><ul>' . $kids . '</ul></details></li>';
		} else {
			$list .= '<li>' . wriai_deals_dm_link( wriai_deals_cat_icon( $r->slug ), $r->name, get_category_link( $r ), 'qua-tang' === $r->slug ? 'is-hl' : '' ) . '</li>';
		}
	}
	$deal = '<li>' . wriai_deals_dm_link( 'zap', __( 'Deal hôm nay', 'wriai-deals' ), home_url( '/#flash' ) ) . '</li><li>' . wriai_deals_dm_link( 'ticket', __( 'Voucher, mã giảm giá', 'wriai-deals' ), home_url( '/#voucher' ) ) . '</li>';
	$info = '';
	foreach ( array( 'cong-khai-lien-ket' => array( 'info', __( 'Công khai liên kết', 'wriai-deals' ) ), 'gioi-thieu' => array( 'news', __( 'Giới thiệu', 'wriai-deals' ) ), 'lien-he' => array( 'msg', __( 'Liên hệ hợp tác', 'wriai-deals' ) ) ) as $slug => $it ) {
		$pg = get_page_by_path( $slug );
		if ( $pg && 'publish' === $pg->post_status ) {
			$info .= '<li>' . wriai_deals_dm_link( $it[0], $it[1], get_permalink( $pg ) ) . '</li>';
		}
	}
	$name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	return '<div class="wdl-drawer" id="wdl-drawer" role="dialog" aria-modal="true" aria-label="' . esc_attr__( 'Menu', 'wriai-deals' ) . '" aria-hidden="true"><div class="wdl-drawer-bg" data-wdl-menu-close></div><div class="wdl-drawer-panel">'
		. '<div class="wdl-drawer-head"><span class="wdl-drawer-title">' . esc_html( $name ) . '</span><button type="button" class="wdl-drawer-x" data-wdl-menu-close><span class="screen-reader-text">' . esc_html__( 'Đóng menu', 'wriai-deals' ) . '</span><svg class="wdl-ic" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>'
		. '<nav class="wdl-dm" aria-label="' . esc_attr__( 'Menu chính', 'wriai-deals' ) . '"><ul>' . $list . '</ul><p class="wdl-dm-label">' . esc_html__( 'Săn deal', 'wriai-deals' ) . '</p><ul>' . $deal . '</ul>' . ( $info ? '<p class="wdl-dm-label">' . esc_html__( 'Thông tin', 'wriai-deals' ) . '</p><ul>' . $info . '</ul>' : '' ) . '</nav></div></div>';
}

/**
 * Slot: liên kết nhỏ bên phải ô tìm kiếm (thay giỏ hàng/đăng nhập trong mockup, vì site không có chức năng đó).
 */
function wriai_deals_slot_hdlinks() {
	$disc = get_page_by_path( 'cong-khai-lien-ket' );
	$html = '<a class="wdl-hd-link" href="' . esc_url( home_url( '/#voucher' ) ) . '">' . wriai_deals_icon( 'ticket', 'lg' ) . '<span>' . esc_html__( 'Mã giảm giá', 'wriai-deals' ) . '</span></a>';
	if ( $disc ) {
		$html .= '<a class="wdl-hd-link" href="' . esc_url( get_permalink( $disc ) ) . '">' . wriai_deals_icon( 'info', 'lg' ) . '<span>' . esc_html__( 'Công khai liên kết', 'wriai-deals' ) . '</span></a>';
	}
	return '<div class="wdl-hd-links">' . $html . '</div>';
}

/**
 * Slot: dải trên cùng khi không dùng pattern (không cần: topbar là pattern tĩnh). Giữ chỗ cho tương lai.
 */

/* ---------------------------------------------------------------------------
 * Deal của ngày, Flash sale, Voucher
 * ------------------------------------------------------------------------ */

/**
 * Link mua của sản phẩm (đã escape), mở tab mới, rel tiếp thị.
 *
 * @param string $url   URL.
 * @param string $label Chữ nút.
 * @param string $class Class thêm.
 */
function wriai_deals_buy_button( $url, $label, $class = '' ) {
	return '<div class="wp-block-buttons"><div class="wp-block-button wdl-btn-buy ' . esc_attr( $class ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '" target="_blank" rel="sponsored nofollow noopener">' . esc_html( $label ) . '</a></div></div>';
}

/**
 * Thẻ sản phẩm trong lưới flash sale (cùng cấu trúc class với pattern đồng bộ).
 *
 * @param array    $p    Sản phẩm (name, store, now, old, img_url, url).
 * @param int|null $sold Đã bán %, null thì ẩn thanh.
 */
function wriai_deals_deal_card( $p, $sold = null ) {
	$off = $p['off'];
	$img = wriai_deals_product_img( $p, 'medium' );
	$bar = '';
	if ( null !== $sold ) {
		$bar = '<div class="wdl-prog' . ( $sold > 80 ? ' is-hot' : '' ) . '"><div class="wdl-prog-tr"><i style="width:' . (int) $sold . '%"></i></div><span>' . esc_html( $sold > 80 ? __( 'Sắp hết hàng', 'wriai-deals' ) : sprintf( /* translators: %d: phần trăm. */ __( 'Đã bán %d%%', 'wriai-deals' ), $sold ) ) . '</span></div>';
	}
	return '<div class="wdl-p"><div class="wdl-p-media">' . ( $img ? '<figure class="wdl-p-img"><img src="' . esc_url( $img ) . '" alt="" loading="lazy"></figure>' : '' ) . ( $off ? '<p class="wdl-off">-' . (int) $off . '%</p>' : '' ) . '</div>'
		. '<p class="wdl-store wdl-store--' . esc_attr( wriai_deals_store_key( $p['store'] ) ) . '"><i class="wdl-sd"></i>' . esc_html( $p['store'] ) . '</p>'
		. '<p class="wdl-p-t"><a href="' . esc_url( $p['url'] ) . '" target="_blank" rel="sponsored nofollow noopener">' . esc_html( $p['name'] ) . '</a></p>'
		. '<p class="wdl-price"><strong>' . esc_html( $p['now'] ) . '</strong>' . ( $p['old'] ? ' <s>' . esc_html( $p['old'] ) . '</s>' : '' ) . '</p>' . $bar
		. wriai_deals_buy_button( $p['url'], __( 'Đến nơi bán', 'wriai-deals' ) ) . '</div>';
}

/**
 * Đầu mỗi khu vực: nhãn nhỏ + tiêu đề + phần bên phải.
 *
 * @param string $icon    Biểu tượng của nhãn.
 * @param string $eyebrow Nhãn.
 * @param string $title   Tiêu đề.
 * @param string $right   HTML bên phải (đã escape).
 * @param bool   $red     Nhãn màu đỏ.
 */
function wriai_deals_section_head( $icon, $eyebrow, $title, $right = '', $red = false ) {
	return '<div class="wdl-sec-h"><div><p class="wdl-eyebrow' . ( $red ? ' is-red' : '' ) . '">' . wriai_deals_icon( $icon ) . esc_html( $eyebrow ) . '</p><h2>' . esc_html( $title ) . '</h2></div>' . ( $right ? '<div class="wdl-sec-r">' . $right . '</div>' : '' ) . '</div>';
}

/**
 * Đồng hồ đếm ngược (JS đọc data-wdl-countdown: "slot:6" = hết ở mốc 6 giờ kế tiếp theo giờ VN, hoặc ngày giờ ISO).
 *
 * @param string $spec Cấu hình.
 */
function wriai_deals_countdown( $spec = 'slot:6' ) {
	return '<div class="wdl-cd" data-wdl-countdown="' . esc_attr( $spec ) . '"><span>00</span><i>:</i><span>00</span><i>:</i><span>00</span></div>';
}

/**
 * Slot: Deal của ngày (hero).
 */
function wriai_deals_slot_deal_of_day() {
	$synced = wriai_deals_synced( 'deal-cua-ngay' );
	if ( '' !== $synced ) {
		return $synced;
	}
	$rows = wriai_deals_products( 1 );
	if ( ! $rows ) {
		return '';
	}
	$p   = $rows[0]['p'];
	$img = wriai_deals_product_img( $p, 'medium_large' );
	return '<div class="wdl-dod"><div class="wdl-dod-h"><p class="wdl-eyebrow is-red">' . wriai_deals_icon( 'zap' ) . esc_html__( 'Deal của ngày', 'wriai-deals' ) . '</p>' . wriai_deals_countdown( 'slot:24' ) . '</div>'
		. '<div class="wdl-p-media">' . ( $img ? '<figure class="wdl-p-img"><img src="' . esc_url( $img ) . '" alt=""></figure>' : '' ) . ( $p['off'] ? '<p class="wdl-off">-' . (int) $p['off'] . '%</p>' : '' ) . '</div>'
		. '<p class="wdl-store wdl-store--' . esc_attr( wriai_deals_store_key( $p['store'] ) ) . '"><i class="wdl-sd"></i>' . esc_html( $p['store'] ) . '</p><h3>' . esc_html( $p['name'] ) . '</h3>'
		. '<p class="wdl-price is-lg"><strong>' . esc_html( $p['now'] ) . '</strong>' . ( $p['old'] ? ' <s>' . esc_html( $p['old'] ) . '</s>' : '' ) . '</p>'
		. wriai_deals_buy_button( $p['url'], __( 'Đến nơi bán', 'wriai-deals' ), 'is-full' ) . '</div>';
}

/**
 * Slot: Flash sale.
 *
 * Sửa: Giao diện → Trình chỉnh sửa → Patterns → "Flash sale" (pattern đồng bộ slug flash-sale).
 */
function wriai_deals_slot_flash_sale() {
	$synced = wriai_deals_synced( 'flash-sale' );
	if ( '' !== $synced ) {
		return $synced;
	}
	$rows = wriai_deals_products( 10 );
	if ( ! $rows ) {
		return '';
	}
	$cards = '';
	foreach ( $rows as $row ) {
		$cards .= wriai_deals_deal_card( $row['p'] );
	}
	$right = '<div class="wdl-cd-wrap">' . esc_html__( 'Kết thúc sau', 'wriai-deals' ) . ' ' . wriai_deals_countdown( 'slot:6' ) . '</div>';
	return '<section class="wdl-sec wdl-wrap" id="flash">' . wriai_deals_section_head( 'zap', 'Flash Sale', __( 'Giá sốc trong khung giờ vàng', 'wriai-deals' ), $right, true ) . '<div class="wdl-grid">' . $cards . '</div></section>';
}

/**
 * Slot: Voucher (chỉ hiện khi đã có pattern đồng bộ slug voucher).
 */
function wriai_deals_slot_vouchers() {
	return wriai_deals_synced( 'voucher' );
}

/* ---------------------------------------------------------------------------
 * Thẻ bài viết, hộp "Sản phẩm trong bài"
 * ------------------------------------------------------------------------ */

/**
 * Slot: số phút đọc (nằm trong thẻ bài).
 *
 * @param int $pid Bài.
 */
function wriai_deals_slot_readtime( $pid ) {
	/* translators: %d: số phút. */
	return $pid ? '<span class="wdl-rt">' . esc_html( sprintf( __( '%d phút đọc', 'wriai-deals' ), wriai_deals_read_minutes( $pid ) ) ) . '</span>' : '';
}

/**
 * Hộp "Sản phẩm trong bài": ảnh nhỏ, tên, giá, nút xem giá.
 *
 * @param int $pid Bài.
 */
function wriai_deals_slot_inprod( $pid ) {
	$p = $pid ? wriai_deals_post_product( $pid ) : null;
	if ( ! $p ) {
		return '';
	}
	$img = wriai_deals_product_img( $p, 'thumbnail' );
	return '<div class="wdl-inprod"><span class="wdl-inprod-img">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" loading="lazy">' : wriai_deals_icon( 'bag', 'lg' ) ) . '</span>'
		. '<div class="wdl-inprod-x"><span class="wdl-adlabel">' . esc_html__( 'Sản phẩm trong bài', 'wriai-deals' ) . '</span><b>' . esc_html( $p['name'] ) . '</b><span class="wdl-price"><strong>' . esc_html( $p['now'] ) . '</strong>' . ( $p['old'] ? ' <s>' . esc_html( $p['old'] ) . '</s>' : '' ) . '</span></div>'
		. '<a class="wdl-inprod-btn" href="' . esc_url( $p['url'] ) . '" target="_blank" rel="sponsored nofollow noopener">' . esc_html__( 'Xem giá', 'wriai-deals' ) . wriai_deals_icon( 'ext' ) . '</a></div>';
}

/**
 * Thẻ bài viết bằng PHP (dùng ở khối dựng sẵn: bài liên quan, chuyên mục trên trang chủ kiểu 2...).
 *
 * @param WP_Post $p     Bài.
 * @param string  $class Class thêm.
 */
function wriai_deals_post_card( $p, $class = '' ) {
	$cats = get_the_category( $p->ID );
	return '<article class="wdl-card ' . esc_attr( $class ) . '"><a class="wdl-card-media" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . wriai_deals_thumb( $p->ID ) . '</a><div class="wdl-card-body">'
		. ( $cats ? '<a class="wdl-chip" href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>' : '' )
		. '<h3 class="wdl-card-title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. '<div class="wdl-by"><span>' . esc_html( wriai_deals_ago( get_post_time( 'U', true, $p ) ) ) . '</span><span>' . esc_html( get_the_author_meta( 'display_name', $p->post_author ) ) . '</span></div>'
		. wriai_deals_slot_inprod( $p->ID ) . '</div></article>';
}

/**
 * Slot: tab chuyên mục trên đầu khu "Đọc trước khi mua" (liên kết thật tới trang chuyên mục).
 */
function wriai_deals_slot_news_tabs() {
	$tree = wriai_deals_category_tree();
	$html = '<a class="is-on" href="' . esc_url( wriai_deals_blog_url() ) . '">' . esc_html__( 'Tất cả', 'wriai-deals' ) . '</a>';
	foreach ( array_slice( $tree['leaves'], 0, 4 ) as $t ) {
		$html .= '<a href="' . esc_url( get_category_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
	}
	return '<div class="wdl-tabs">' . $html . '</div>';
}

/* ---------------------------------------------------------------------------
 * Cột phải
 * ------------------------------------------------------------------------ */

/**
 * Hộp cột phải.
 *
 * @param string $icon  Biểu tượng.
 * @param string $title Tiêu đề.
 * @param string $body  HTML.
 * @param string $class Class thêm.
 */
function wriai_deals_side_box( $icon, $title, $body, $class = '' ) {
	return '<div class="wdl-box ' . esc_attr( $class ) . '"><h3 class="wdl-box-t">' . wriai_deals_icon( $icon ) . esc_html( $title ) . '</h3>' . $body . '</div>';
}

/**
 * Slot: đọc nhiều nhất (nhiều bình luận trước, sau đó mới nhất).
 *
 * @param int $pid Bài đang xem (loại ra).
 */
function wriai_deals_slot_hot( $pid ) {
	$exclude = is_singular( 'post' ) ? get_queried_object_id() : 0;
	$posts   = get_posts( array( 'numberposts' => 5, 'post__not_in' => $exclude ? array( $exclude ) : array(), 'orderby' => array( 'comment_count' => 'DESC', 'date' => 'DESC' ) ) );
	if ( ! $posts ) {
		return '';
	}
	$li = '';
	foreach ( $posts as $i => $p ) {
		$li .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '"><span class="wdl-no">' . ( $i + 1 ) . '</span>' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return wriai_deals_side_box( 'flame', __( 'Đọc nhiều nhất', 'wriai-deals' ), '<ol class="wdl-rank">' . $li . '</ol>' );
}

/**
 * Slot: bài liên quan (cột phải, chỉ ở trang bài viết).
 */
function wriai_deals_slot_side_related() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$id    = get_queried_object_id();
	$posts = get_posts( array( 'numberposts' => 4, 'post__not_in' => array( $id ), 'category__in' => wp_get_post_categories( $id ) ) );
	if ( ! $posts ) {
		return '';
	}
	$li = '';
	foreach ( $posts as $p ) {
		$li .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . get_the_post_thumbnail( $p->ID, 'thumbnail', array( 'loading' => 'lazy', 'alt' => '' ) ) . '<span>' . esc_html( get_the_title( $p ) ) . '</span></a></li>';
	}
	return wriai_deals_side_box( 'news', __( 'Bài liên quan', 'wriai-deals' ), '<ul class="wdl-mini">' . $li . '</ul>' );
}

/**
 * Slot: bán chạy tuần này (sản phẩm lấy từ các bài mới, bỏ sản phẩm của bài đang xem).
 */
function wriai_deals_slot_bestsellers() {
	$exclude = is_singular( 'post' ) ? array( get_queried_object_id() ) : array();
	$rows    = wriai_deals_products( 4, $exclude );
	if ( ! $rows ) {
		return '';
	}
	$html = '';
	foreach ( $rows as $row ) {
		$p     = $row['p'];
		$img   = wriai_deals_product_img( $p, 'thumbnail' );
		$html .= '<a class="wdl-top-p" href="' . esc_url( $p['url'] ) . '" target="_blank" rel="sponsored nofollow noopener"><span class="wdl-top-img">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" loading="lazy">' : '' ) . '</span><span class="wdl-top-x">' . esc_html( $p['name'] ) . '<br><span class="wdl-price"><strong>' . esc_html( $p['now'] ) . '</strong>' . ( $p['old'] ? ' <s>' . esc_html( $p['old'] ) . '</s>' : '' ) . '</span></span></a>';
	}
	return wriai_deals_side_box( 'award', __( 'Bán chạy tuần này', 'wriai-deals' ), $html );
}

/**
 * Slot: banner cột phải do người dùng sửa (pattern đồng bộ "banner-cot-phai"); chưa có thì không hiện.
 */
function wriai_deals_slot_promo() {
	$html = wriai_deals_synced( (string) apply_filters( 'wriai_deals_banner_slug', 'banner-cot-phai' ) );
	return '' === $html ? '' : '<div class="wdl-promo">' . $html . '</div>';
}

/* ---------------------------------------------------------------------------
 * Bài viết: mục lục, chia sẻ, tác giả, bài liên quan
 * ------------------------------------------------------------------------ */

/**
 * Slot: mục lục (từ 3 tiêu đề trở lên).
 */
function wriai_deals_slot_toc() {
	if ( ! is_singular() ) {
		return '';
	}
	$items = wriai_deals_headings( get_queried_object_id() );
	if ( count( $items ) < 3 ) {
		return '';
	}
	$html = '';
	foreach ( $items as $h ) {
		$html .= '<li><a href="#' . esc_attr( $h['id'] ) . '">' . esc_html( $h['text'] ) . '</a></li>';
	}
	return '<details class="wdl-toc" open><summary>' . esc_html__( 'Nội dung chính', 'wriai-deals' ) . '</summary><ol>' . $html . '</ol></details>';
}

/**
 * Slot: hộp tác giả.
 */
function wriai_deals_slot_author() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$uid  = (int) get_post_field( 'post_author', get_queried_object_id() );
	$bio  = get_the_author_meta( 'description', $uid );
	$name = get_the_author_meta( 'display_name', $uid );
	return '<div class="wdl-author">' . get_avatar( $uid, 64, '', $name ) . '<div><p class="wdl-author-kicker">' . esc_html__( 'Người viết', 'wriai-deals' ) . '</p><p class="wdl-author-name"><a href="' . esc_url( get_author_posts_url( $uid ) ) . '">' . esc_html( $name ) . '</a></p><p class="wdl-author-bio">' . esc_html( $bio ? $bio : __( 'Biên tập viên săn deal và review. Mọi đánh giá do biên tập độc lập, không nhận tiền để khen.', 'wriai-deals' ) ) . '</p></div></div>';
}

/**
 * Slot: chia sẻ (Zalo dùng bảng chia sẻ của điện thoại; máy tính chép link rồi mở Zalo Web).
 */
function wriai_deals_slot_share() {
	if ( ! is_singular() ) {
		return '';
	}
	$url   = get_permalink( get_queried_object_id() );
	$title = wp_strip_all_tags( get_the_title( get_queried_object_id() ) );
	$u     = rawurlencode( $url );
	return '<div class="wdl-share" data-url="' . esc_url( $url ) . '" data-title="' . esc_attr( $title ) . '" data-copied="' . esc_attr__( 'Đã chép link bài viết', 'wriai-deals' ) . '" data-zalo="' . esc_attr__( 'Đã chép link, dán vào Zalo để gửi', 'wriai-deals' ) . '"><span class="wdl-share-label">' . esc_html__( 'Chia sẻ', 'wriai-deals' ) . '</span>'
		. '<a class="wdl-share-btn" href="https://chat.zalo.me/" data-wdl-share="zalo" target="_blank" rel="noopener">Zalo</a>'
		. '<a class="wdl-share-btn" href="' . esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $u ) . '" target="_blank" rel="noopener">Facebook</a>'
		. '<a class="wdl-share-btn" href="' . esc_url( 'https://twitter.com/intent/tweet?url=' . $u . '&text=' . rawurlencode( $title ) ) . '" target="_blank" rel="noopener">X</a>'
		. '<button type="button" class="wdl-share-btn" data-wdl-share="copy">' . esc_html__( 'Chép link', 'wriai-deals' ) . '</button><span class="wdl-share-msg" role="status" aria-live="polite"></span></div>';
}

/**
 * Slot: bài liên quan cuối bài (4 bài; cùng chuyên mục trước).
 */
function wriai_deals_slot_related() {
	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$id    = get_queried_object_id();
	$posts = get_posts( array( 'numberposts' => 4, 'post__not_in' => array( $id ), 'category__in' => wp_get_post_categories( $id ) ) );
	if ( count( $posts ) < 4 ) {
		$posts = array_merge( $posts, get_posts( array( 'numberposts' => 4 - count( $posts ), 'post__not_in' => array_merge( array( $id ), wp_list_pluck( $posts, 'ID' ) ) ) ) );
	}
	if ( ! $posts ) {
		return '';
	}
	$cards = '';
	foreach ( $posts as $p ) {
		$cards .= wriai_deals_post_card( $p );
	}
	return '<section class="wdl-related wdl-wrap wdl-sec"><h2 class="wdl-h2">' . esc_html__( 'Có thể bạn quan tâm', 'wriai-deals' ) . '</h2><div class="wdl-cards wdl-cards--4">' . $cards . '</div></section>';
}

/* ---------------------------------------------------------------------------
 * Trang chủ kiểu 2 và 3
 * ------------------------------------------------------------------------ */

/**
 * Slot (kiểu 2): mỗi chuyên mục một hàng 4 bài.
 */
function wriai_deals_slot_cat_sections() {
	$tree = wriai_deals_category_tree();
	$html = '';
	foreach ( array_slice( $tree['leaves'], 0, 4 ) as $t ) {
		$posts = get_posts( array( 'numberposts' => 4, 'cat' => $t->term_id ) );
		if ( ! $posts ) {
			continue;
		}
		$cards = '';
		foreach ( $posts as $p ) {
			$cards .= wriai_deals_post_card( $p );
		}
		$more  = '<a class="wdl-more" href="' . esc_url( get_category_link( $t ) ) . '">' . esc_html__( 'Xem tất cả', 'wriai-deals' ) . wriai_deals_icon( 'chev' ) . '</a>';
		$html .= '<section class="wdl-sec wdl-wrap">' . wriai_deals_section_head( wriai_deals_cat_icon( $t->slug ), __( 'Review & hướng dẫn', 'wriai-deals' ), $t->name, $more ) . '<div class="wdl-cards wdl-cards--4">' . $cards . '</div></section>';
	}
	return $html;
}

/**
 * Slot (kiểu 3): bài nổi bật lớn + 4 bài nhỏ.
 */
function wriai_deals_slot_top_story() {
	$sticky = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
	$first  = $sticky ? get_posts( array( 'post__in' => $sticky, 'numberposts' => 1, 'ignore_sticky_posts' => true ) ) : array();
	if ( ! $first ) {
		$first = get_posts( array( 'numberposts' => 1, 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( ! $first ) {
		return '';
	}
	$big   = $first[0];
	$rest  = get_posts( array( 'numberposts' => 4, 'post__not_in' => array( $big->ID ) ) );
	$cats  = get_the_category( $big->ID );
	$prod  = wriai_deals_post_product( $big->ID );
	$html  = '<section class="wdl-sec wdl-wrap wdl-top"><a class="wdl-big" href="' . esc_url( get_permalink( $big ) ) . '"' . ( get_the_post_thumbnail_url( $big, 'large' ) ? ' style="--wdl-big-img:url(' . esc_url( get_the_post_thumbnail_url( $big, 'large' ) ) . ')"' : '' ) . '>'
		. ( $cats ? '<span class="wdl-chip is-onimg">' . esc_html( $cats[0]->name ) . '</span>' : '' )
		. '<span class="wdl-big-title">' . esc_html( get_the_title( $big ) ) . '</span><span class="wdl-big-ex">' . esc_html( wp_trim_words( get_the_excerpt( $big ), 28, '…' ) ) . '</span>'
		. ( $prod ? '<span class="wdl-big-prod">' . esc_html( $prod['name'] ) . ' · <b>' . esc_html( $prod['now'] ) . '</b></span>' : '' ) . '</a><div class="wdl-top-list">';
	foreach ( $rest as $p ) {
		$c     = get_the_category( $p->ID );
		$html .= '<a class="wdl-row" href="' . esc_url( get_permalink( $p ) ) . '"><span class="wdl-row-img">' . get_the_post_thumbnail( $p->ID, 'medium', array( 'loading' => 'lazy', 'alt' => '' ) ) . '</span><span class="wdl-row-x">' . ( $c ? '<span class="wdl-row-cat">' . esc_html( $c[0]->name ) . '</span>' : '' ) . '<span class="wdl-row-t">' . esc_html( get_the_title( $p ) ) . '</span><span class="wdl-row-d">' . esc_html( wriai_deals_ago( get_post_time( 'U', true, $p ) ) ) . '</span></span></a>';
	}
	return $html . '</div></section>';
}

/**
 * Slot (kiểu 3): bảng deal tổng hợp từ các hộp sản phẩm trong bài.
 */
function wriai_deals_slot_deal_table() {
	$rows = wriai_deals_products( 8 );
	if ( ! $rows ) {
		return '';
	}
	$tr = '';
	foreach ( $rows as $i => $row ) {
		$p    = $row['p'];
		$img  = wriai_deals_product_img( $p, 'thumbnail' );
		$tr  .= '<tr><td class="wdl-dt-no">' . ( $i + 1 ) . '</td><td><div class="wdl-dt-prod"><span class="wdl-dt-img">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" loading="lazy">' : '' ) . '</span><span><b>' . esc_html( $p['name'] ) . '</b><a class="wdl-dt-post" href="' . esc_url( get_permalink( $row['post'] ) ) . '">' . esc_html__( 'Đọc review', 'wriai-deals' ) . '</a></span></div></td><td>' . wriai_deals_store_html( $p['store'] ) . '</td><td class="wdl-price"><strong>' . esc_html( $p['now'] ) . '</strong>' . ( $p['old'] ? ' <s>' . esc_html( $p['old'] ) . '</s>' : '' ) . ( $p['off'] ? ' <span class="wdl-off-inline">-' . (int) $p['off'] . '%</span>' : '' ) . '</td><td class="wdl-dt-act">' . wriai_deals_buy_button( $p['url'], __( 'Đến nơi bán', 'wriai-deals' ) ) . '</td></tr>';
	}
	return '<section class="wdl-sec wdl-wrap" id="flash">' . wriai_deals_section_head( 'scale', __( 'Bảng deal', 'wriai-deals' ), __( 'Sản phẩm đáng mua nhất tuần này', 'wriai-deals' ) ) . '<div class="wdl-card-box wdl-dt"><table><thead><tr><th></th><th>' . esc_html__( 'Sản phẩm', 'wriai-deals' ) . '</th><th>' . esc_html__( 'Nơi bán', 'wriai-deals' ) . '</th><th>' . esc_html__( 'Giá', 'wriai-deals' ) . '</th><th></th></tr></thead><tbody>' . $tr . '</tbody></table></div></section>';
}

/**
 * Trang chủ tĩnh có chọn template riêng thì dùng template đó thay cho front-page.html.
 *
 * @param string[] $templates Danh sách template.
 */
function wriai_deals_front_page_hierarchy( $templates ) {
	if ( 'page' === get_option( 'show_on_front' ) && get_page_template_slug( (int) get_option( 'page_on_front' ) ) ) {
		return array();
	}
	return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'wriai_deals_front_page_hierarchy' );

/* ---------------------------------------------------------------------------
 * Thanh dưới cùng trên điện thoại
 * ------------------------------------------------------------------------ */

/**
 * Thanh điều hướng cố định ở đáy màn hình nhỏ.
 */
function wriai_deals_bottom_nav() {
	if ( is_admin() ) {
		return;
	}
	$items = array(
		array( 'home', __( 'Trang chủ', 'wriai-deals' ), home_url( '/' ), is_front_page() ),
		array( 'zap', __( 'Deal', 'wriai-deals' ), home_url( '/#flash' ), false ),
		array( 'news', __( 'Tin tức', 'wriai-deals' ), wriai_deals_blog_url(), is_home() || is_category() || is_singular( 'post' ) ),
		array( 'ticket', __( 'Mã', 'wriai-deals' ), home_url( '/#voucher' ), false ),
		array( 'search', __( 'Tìm', 'wriai-deals' ), '#top', false ),
	);
	$html  = '';
	foreach ( $items as $it ) {
		$html .= '<a' . ( $it[3] ? ' class="is-on"' : '' ) . ' href="' . esc_url( $it[2] ) . '"' . ( 'search' === $it[0] ? ' data-wdl-focus-search' : '' ) . '>' . wriai_deals_icon( $it[0], 'lg' ) . esc_html( $it[1] ) . '</a>';
	}
	echo '<nav class="wdl-bnav" aria-label="' . esc_attr__( 'Điều hướng nhanh', 'wriai-deals' ) . '">' . $html . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput -- đã escape từng phần.
}
add_action( 'wp_footer', 'wriai_deals_bottom_nav' );

/**
 * Dòng ghi công ở chân trang. Bỏ bằng: add_filter( 'wriai_deals_credit', '__return_empty_string' ).
 */
function wriai_deals_credit() {
	$html = sprintf(
		/* translators: 1: theme link, 2: Wriai link. */
		__( 'Giao diện %1$s · Nội dung viết cùng %2$s', 'wriai-deals' ),
		'<a href="https://wriai.com/vi/wordpress-themes/wriai-deals">Wriai Deals</a>',
		'<a href="https://wriai.com/vi">Wriai</a>'
	);
	return (string) apply_filters( 'wriai_deals_credit', $html );
}

/* ---------------------------------------------------------------------------
 * Bình luận: chữ tiếng Việt kể cả khi site để ngôn ngữ tiếng Anh
 * ------------------------------------------------------------------------ */

/**
 * Tiêu đề khung bình luận: "3 bình luận".
 *
 * @param string $content HTML khối.
 */
function wriai_deals_comments_title( $content ) {
	$n = (int) get_comments_number();
	if ( ! $n ) {
		return '';
	}
	/* translators: %s: số bình luận. */
	$text = sprintf( _n( '%s bình luận', '%s bình luận', $n, 'wriai-deals' ), number_format_i18n( $n ) );
	return (string) preg_replace( '#(<h[1-6][^>]*>).*?(</h[1-6]>)#s', '${1}' . esc_html( $text ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/comments-title', 'wriai_deals_comments_title' );

/**
 * Nút trả lời.
 *
 * @param array $args Tham số.
 */
function wriai_deals_reply_args( $args ) {
	$args['reply_text'] = __( 'Trả lời', 'wriai-deals' );
	return $args;
}
add_filter( 'comment_reply_link_args', 'wriai_deals_reply_args' );

/**
 * Form bình luận.
 *
 * @param array $d Mặc định.
 */
function wriai_deals_comment_form( $d ) {
	$req                       = ' <span class="required">*</span>';
	$d['title_reply']          = __( 'Để lại bình luận', 'wriai-deals' );
	/* translators: %s: tên người được trả lời. */
	$d['title_reply_to']       = __( 'Trả lời %s', 'wriai-deals' );
	$d['cancel_reply_link']    = __( 'Huỷ', 'wriai-deals' );
	$d['label_submit']         = __( 'Gửi bình luận', 'wriai-deals' );
	$d['comment_notes_before'] = '<p class="comment-notes">' . esc_html__( 'Email của bạn sẽ không hiển thị công khai.', 'wriai-deals' ) . '</p>';
	$d['comment_field']        = '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Bình luận', 'wriai-deals' ) . $req . '</label><textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></p>';
	$d['fields']['author']     = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Tên', 'wriai-deals' ) . $req . '</label><input id="author" name="author" type="text" maxlength="245" autocomplete="name" required></p>';
	$d['fields']['email']      = '<p class="comment-form-email"><label for="email">Email' . $req . '</label><input id="email" name="email" type="email" maxlength="100" autocomplete="email" required></p>';
	unset( $d['fields']['url'] );
	if ( isset( $d['fields']['cookies'] ) ) {
		$d['fields']['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"> <label for="wp-comment-cookies-consent">' . esc_html__( 'Lưu tên và email cho lần bình luận sau.', 'wriai-deals' ) . '</label></p>';
	}
	return $d;
}
add_filter( 'comment_form_defaults', 'wriai_deals_comment_form' );

/**
 * Form mặc định lấy trường từ comment_form_default_fields trước comment_form_defaults; giữ đồng bộ.
 *
 * @param array $fields Trường.
 */
function wriai_deals_comment_fields( $fields ) {
	unset( $fields['url'] );
	return $fields;
}
add_filter( 'comment_form_default_fields', 'wriai_deals_comment_fields' );

/**
 * Tên site hai phần ("MuaKhéo"): phần từ chữ hoa thứ hai trở đi tô đỏ, giống logo trong mockup.
 *
 * @param string $content HTML khối.
 * @param array  $block   Dữ liệu khối.
 */
function wriai_deals_brand( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'wdl-brand' ) ) {
		return $content;
	}
	return (string) preg_replace_callback(
		'#(<a[^>]*>)([^<]+)(</a>)#u',
		static function ( $m ) {
			$t = wp_specialchars_decode( $m[2], ENT_QUOTES );
			if ( preg_match( '/^([^\p{Lu}]*\p{Lu}[^\p{Lu}\s]*)(\p{Lu}.*)$/u', $t, $p ) ) {
				return $m[1] . esc_html( $p[1] ) . '<i>' . esc_html( $p[2] ) . '</i>' . $m[3];
			}
			return $m[0];
		},
		$content,
		1
	);
}
add_filter( 'render_block_core/site-title', 'wriai_deals_brand', 10, 2 );
