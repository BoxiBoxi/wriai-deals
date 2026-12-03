/* Khối dữ liệu theme (Wriai Deals): xem trước thật qua ServerSideRender, chọn loại ở cột phải. Không cần build. */
( function ( wp ) {
	var el = wp.element.createElement;
	var SelectControl = wp.components.SelectControl;
	var PanelBody = wp.components.PanelBody;
	var ServerSideRender = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;

	var SLOTS = [
		[ 'catnav', 'Thanh chuyên mục (có bảng mega menu)' ],
		[ 'hdlinks', 'Liên kết nhỏ ở đầu trang' ],
		[ 'burger', 'Nút menu trên điện thoại' ],
		[ 'drawer', 'Ngăn kéo menu trên điện thoại' ],
		[ 'deal-of-day', 'Deal của ngày' ],
		[ 'flash-sale', 'Flash sale' ],
		[ 'vouchers', 'Voucher' ],
		[ 'news-tabs', 'Tab chuyên mục' ],
		[ 'hot', 'Đọc nhiều nhất' ],
		[ 'side-related', 'Bài liên quan (cột phải)' ],
		[ 'bestsellers', 'Bán chạy tuần này' ],
		[ 'promo', 'Banner cột phải' ],
		[ 'toc', 'Mục lục bài viết' ],
		[ 'share', 'Chia sẻ bài viết' ],
		[ 'author', 'Hộp tác giả' ],
		[ 'related', 'Bài liên quan (cuối bài)' ],
		[ 'readtime', 'Số phút đọc' ],
		[ 'inprod', 'Sản phẩm trong bài' ],
		[ 'cat-sections', 'Mỗi chuyên mục một hàng bài' ],
		[ 'top-story', 'Bài nổi bật + 4 bài nhỏ' ],
		[ 'deal-table', 'Bảng deal' ]
	];
	var OPTIONS = SLOTS.map( function ( s ) {
		return { value: s[ 0 ], label: s[ 1 ] };
	} );

	/* Khi đang sửa một bài, gửi id bài để xem trước đúng dữ liệu; sửa template thì để server lấy bài mới nhất làm mẫu. */
	function previewArgs() {
		try {
			var ed = wp.data.select( 'core/editor' );
			if ( ed && ed.getCurrentPostType && 'post' === ed.getCurrentPostType() ) {
				return { post_id: ed.getCurrentPostId() };
			}
		} catch ( e ) {}
		return {};
	}

	wp.blocks.registerBlockType( 'wriai-deals/slot', {
		edit: function ( props ) {
			var name = props.attributes.name;
			var blockProps = useBlockProps( { className: 'wdl-slot-edit' } );
			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Khối dữ liệu', initialOpen: true },
						el( SelectControl, {
							label: 'Loại nội dung',
							value: name,
							options: [ { value: '', label: '— Chọn —' } ].concat( OPTIONS ),
							onChange: function ( v ) {
								props.setAttributes( { name: v } );
							},
							help: 'Nội dung được theme tự điền từ bài viết, chuyên mục và pattern đồng bộ.'
						} )
					)
				),
				name
					? el( ServerSideRender, {
							block: 'wriai-deals/slot',
							attributes: { name: name },
							urlQueryArgs: previewArgs(),
							EmptyResponsePlaceholder: function () {
								return el( 'div', { className: 'wdl-slot-ph' }, 'Khối này chưa có nội dung để hiển thị.' );
							}
					  } )
					: el( 'div', { className: 'wdl-slot-ph' }, 'Chọn loại nội dung ở cột phải.' )
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp ) );
