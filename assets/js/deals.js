/* Wriai Deals: đếm ngược, sao chép mã, chia sẻ, menu điện thoại. Không phụ thuộc thư viện nào. */
( function () {
	'use strict';

	var toastEl, toastTimer;
	function toast( msg ) {
		if ( ! toastEl ) {
			toastEl = document.createElement( 'div' );
			toastEl.className = 'wdl-toast';
			toastEl.setAttribute( 'role', 'status' );
			toastEl.setAttribute( 'aria-live', 'polite' );
			document.body.appendChild( toastEl );
		}
		toastEl.textContent = msg;
		toastEl.classList.add( 'is-show' );
		clearTimeout( toastTimer );
		toastTimer = setTimeout( function () {
			toastEl.classList.remove( 'is-show' );
		}, 2200 );
	}

	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve, reject ) {
			var ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			document.body.appendChild( ta );
			ta.select();
			try {
				document.execCommand( 'copy' ) ? resolve() : reject();
			} catch ( e ) {
				reject( e );
			}
			document.body.removeChild( ta );
		} );
	}

	/* Đếm ngược: data-wdl-countdown="slot:6" (hết ở mốc 6 giờ kế tiếp theo giờ Việt Nam) hoặc ngày giờ ISO. */
	var ICT = 7 * 3600 * 1000;
	function remaining( spec ) {
		var now = Date.now();
		if ( 0 === spec.indexOf( 'slot:' ) ) {
			var ms = ( parseInt( spec.slice( 5 ), 10 ) || 24 ) * 3600 * 1000;
			return ( Math.floor( ( now + ICT ) / ms ) + 1 ) * ms - ( now + ICT );
		}
		var end = Date.parse( spec );
		return isNaN( end ) ? 0 : Math.max( 0, end - now );
	}
	function pad( n ) {
		return ( n < 10 ? '0' : '' ) + n;
	}
	var clocks = document.querySelectorAll( '[data-wdl-countdown]' );
	function tick() {
		for ( var i = 0; i < clocks.length; i++ ) {
			var s = Math.floor( remaining( clocks[ i ].getAttribute( 'data-wdl-countdown' ) ) / 1000 );
			clocks[ i ].innerHTML = '<span>' + pad( Math.floor( s / 3600 ) ) + '</span><i>:</i><span>' + pad( Math.floor( ( s % 3600 ) / 60 ) ) + '</span><i>:</i><span>' + pad( s % 60 ) + '</span>';
		}
	}
	if ( clocks.length ) {
		tick();
		setInterval( tick, 1000 );
	}

	document.addEventListener( 'click', function ( e ) {
		/* Sao chép mã voucher. */
		var c = e.target.closest( '.wdl-cp .wdl-copy' );
		if ( c ) {
			e.preventDefault();
			var card = c.closest( '.wdl-cp' );
			var codeEl = card && card.querySelector( 'code' );
			var code = codeEl ? codeEl.textContent.trim() : '';
			if ( ! code ) {
				return;
			}
			var link = c.querySelector( 'a' ) || c;
			var old = link.textContent;
			copyText( code ).then( function () {
				toast( 'Đã sao chép mã ' + code );
				link.textContent = 'Đã chép';
				c.classList.add( 'is-done' );
				setTimeout( function () {
					link.textContent = old;
					c.classList.remove( 'is-done' );
				}, 1800 );
			}, function () {
				toast( 'Không chép được, hãy bôi đen mã và sao chép thủ công.' );
			} );
			return;
		}

		/* Chia sẻ bài viết. */
		var b = e.target.closest( '[data-wdl-share]' );
		if ( b ) {
			var box = b.closest( '.wdl-share' );
			var url = box.getAttribute( 'data-url' );
			var title = box.getAttribute( 'data-title' );
			var msg = box.querySelector( '.wdl-share-msg' );
			var say = function ( t ) {
				if ( msg ) {
					msg.textContent = t;
					setTimeout( function () {
						msg.textContent = '';
					}, 4000 );
				}
			};
			if ( 'copy' === b.getAttribute( 'data-wdl-share' ) ) {
				e.preventDefault();
				copyText( url ).then( function () {
					say( box.getAttribute( 'data-copied' ) );
				} );
			} else {
				e.preventDefault();
				if ( navigator.share ) {
					navigator.share( { title: title, url: url } ).catch( function () {} );
				} else {
					copyText( url ).then( function () {
						say( box.getAttribute( 'data-zalo' ) );
					} ).finally( function () {
						window.open( 'https://chat.zalo.me/', '_blank', 'noopener' );
					} );
				}
			}
			return;
		}

		/* Nút "Tìm" ở thanh dưới điện thoại: cuộn lên và focus ô tìm kiếm. */
		var f = e.target.closest( '[data-wdl-focus-search]' );
		if ( f ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
			var input = document.querySelector( '.wdl-search input[type="search"]' );
			if ( input ) {
				setTimeout( function () {
					input.focus();
				}, 250 );
			}
		}
	} );

	/* Menu điện thoại: ngăn kéo mở bằng nút ☰, đóng bằng nút X, phím Esc hoặc bấm nền; khoá cuộn nền khi mở. */
	var drawer = document.getElementById( 'wdl-drawer' );
	var opener = document.querySelector( '[data-wdl-menu-open]' );
	function setMenu( open ) {
		if ( ! drawer ) {
			return;
		}
		drawer.classList.toggle( 'is-open', open );
		drawer.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		document.documentElement.classList.toggle( 'wdl-lock', open );
		if ( opener ) {
			opener.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( open ) {
			var x = drawer.querySelector( '.wdl-drawer-x' );
			setTimeout( function () {
				if ( x ) {
					x.focus();
				}
			}, 50 );
		} else if ( opener && document.activeElement && drawer.contains( document.activeElement ) ) {
			opener.focus();
		}
	}
	document.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '[data-wdl-menu-open]' ) ) {
			setMenu( true );
		} else if ( drawer && drawer.classList.contains( 'is-open' ) && ( e.target.closest( '[data-wdl-menu-close]' ) || e.target.closest( '.wdl-drawer a' ) ) ) {
			setMenu( false );
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( ! drawer || ! drawer.classList.contains( 'is-open' ) ) {
			return;
		}
		if ( 'Escape' === e.key ) {
			setMenu( false );
		} else if ( 'Tab' === e.key ) { /* Giữ focus trong ngăn kéo. */
			var f = drawer.querySelectorAll( 'a[href], button, summary' );
			if ( f.length ) {
				var first = f[ 0 ];
				var last = f[ f.length - 1 ];
				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		}
	} );
	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 782 ) {
			setMenu( false );
		}
	} );
}() );
