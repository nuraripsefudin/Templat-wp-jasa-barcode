/**
 * Jasa Barcode Pertamina – front-end interactions.
 *
 * Reimplements the behaviour of the reference landing page (mobile drawer,
 * WhatsApp customer-service popup, testimonial carousel and the "order baru"
 * push notification) with plain JavaScript so it works on any WordPress host.
 */
( function () {
	'use strict';

	var data = window.jbpData || {};
	var assets = ( data.assets || '' ).replace( /\/$/, '' );

	document.addEventListener( 'DOMContentLoaded', function () {
		initDrawer();
		initWhatsApp();
		initTestimonials();
		initOrderPush();
	} );

	/* ----------------------------------------------------------------- */
	/* Mobile menu drawer                                                */
	/* ----------------------------------------------------------------- */
	function initDrawer() {
		var drawer = document.querySelector( '[data-drawer]' );
		if ( ! drawer ) {
			return;
		}

		function open() {
			drawer.classList.add( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'false' );
			document.body.style.overflow = 'hidden';
		}

		function close() {
			drawer.classList.remove( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'true' );
			document.body.style.overflow = '';
		}

		document.querySelectorAll( '[data-menu-open]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', open );
		} );

		drawer.querySelectorAll( '[data-menu-close], [data-menu-link]' ).forEach( function ( el ) {
			el.addEventListener( 'click', close );
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && drawer.classList.contains( 'is-open' ) ) {
				close();
			}
		} );
	}

	/* ----------------------------------------------------------------- */
	/* WhatsApp customer-service popup                                   */
	/* ----------------------------------------------------------------- */
	function initWhatsApp() {
		var panel = document.querySelector( '[data-wa-panel]' );
		var toggle = document.querySelector( '[data-wa-toggle]' );
		if ( ! panel ) {
			return;
		}

		function open() {
			panel.classList.add( 'is-open' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'true' );
			}
		}

		function close() {
			panel.classList.remove( 'is-open' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				panel.classList.contains( 'is-open' ) ? close() : open();
			} );
		}

		panel.querySelectorAll( '[data-wa-close]' ).forEach( function ( el ) {
			el.addEventListener( 'click', close );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( panel.classList.contains( 'is-open' ) && ! panel.contains( e.target ) && e.target !== toggle ) {
				close();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				close();
			}
		} );
	}

	/* ----------------------------------------------------------------- */
	/* Testimonial carousel                                              */
	/* ----------------------------------------------------------------- */
	function initTestimonials() {
		var main = document.querySelector( 'main' );
		if ( ! main ) {
			return;
		}

		var total = 11;
		var slides = [];
		for ( var i = 1; i <= total; i++ ) {
			slides.push( {
				src: assets + '/testimonials/testimoni%20' + i + '.webp',
				alt: 'Testimoni pelanggan ' + i
			} );
		}

		var section = document.createElement( 'section' );
		section.className = 'testimonial-section';
		section.setAttribute( 'aria-labelledby', 'testimonial-title' );
		section.innerHTML =
			'<div class="testimonial-shell">' +
				'<div class="testimonial-heading">' +
					'<p class="testimonial-eyebrow">Cerita pelanggan kami</p>' +
					'<h2 id="testimonial-title">Dipercaya Ribuan Customer</h2>' +
					'<p>Lihat pengalaman pelanggan yang telah mendapatkan pendampingan pendaftaran barcode Pertamina dengan proses yang jelas dan nyaman.</p>' +
				'</div>' +
				'<div class="testimonial-stage" aria-live="polite">' +
					'<div class="testimonial-slide is-active"></div>' +
					'<button class="testimonial-control testimonial-control-prev" type="button" aria-label="Testimoni sebelumnya"><span aria-hidden="true">&lsaquo;</span></button>' +
					'<button class="testimonial-control testimonial-control-next" type="button" aria-label="Testimoni berikutnya"><span aria-hidden="true">&rsaquo;</span></button>' +
				'</div>' +
				'<div class="testimonial-footer">' +
					'<p></p>' +
					'<div class="testimonial-dots" role="tablist" aria-label="Pilih testimoni"></div>' +
				'</div>' +
			'</div>';

		main.appendChild( section );

		var slideEl = section.querySelector( '.testimonial-slide' );
		var counterEl = section.querySelector( '.testimonial-footer > p' );
		var dotsWrap = section.querySelector( '.testimonial-dots' );
		var index = 0;
		var paused = false;

		function render() {
			var slide = slides[ index ];
			slideEl.innerHTML = '<img src="' + slide.src + '" alt="' + slide.alt + '" loading="eager" decoding="async">';
			counterEl.textContent = pad( index + 1 ) + ' / ' + pad( slides.length );
			Array.prototype.forEach.call( dotsWrap.children, function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === index );
				dot.setAttribute( 'aria-selected', i === index ? 'true' : 'false' );
			} );
		}

		slides.forEach( function ( slide, i ) {
			var dot = document.createElement( 'button' );
			dot.className = 'testimonial-dot';
			dot.type = 'button';
			dot.setAttribute( 'role', 'tab' );
			dot.setAttribute( 'aria-label', 'Tampilkan testimoni ' + ( i + 1 ) );
			dot.addEventListener( 'click', function () {
				index = i;
				render();
			} );
			dotsWrap.appendChild( dot );
		} );

		section.querySelector( '.testimonial-control-prev' ).addEventListener( 'click', function () {
			index = ( index - 1 + slides.length ) % slides.length;
			render();
		} );
		section.querySelector( '.testimonial-control-next' ).addEventListener( 'click', function () {
			index = ( index + 1 ) % slides.length;
			render();
		} );

		[ 'mouseenter', 'focusin' ].forEach( function ( evt ) {
			section.addEventListener( evt, function () { paused = true; } );
		} );
		[ 'mouseleave', 'focusout' ].forEach( function ( evt ) {
			section.addEventListener( evt, function () { paused = false; } );
		} );

		render();
		window.setInterval( function () {
			if ( paused ) {
				return;
			}
			index = ( index + 1 ) % slides.length;
			render();
		}, 3000 );

		function pad( n ) {
			return String( n ).padStart( 2, '0' );
		}
	}

	/* ----------------------------------------------------------------- */
	/* "Order baru" push notification                                    */
	/* ----------------------------------------------------------------- */
	function initOrderPush() {
		var people = [
			[ 'Andi Pratama', 'Baru saja' ],
			[ 'Sari Dewi', '1 menit lalu' ],
			[ 'Reza Maulana', '2 menit lalu' ],
			[ 'Maya Kartika', '3 menit lalu' ],
			[ 'Budi Santoso', '4 menit lalu' ],
			[ 'Dina Rahmawati', '5 menit lalu' ],
			[ 'Fajar Nugroho', '6 menit lalu' ],
			[ 'Linda Wijaya', '7 menit lalu' ],
			[ 'Hendra Lesmana', '8 menit lalu' ],
			[ 'Putri Anggraini', '9 menit lalu' ],
			[ 'Kevin Tanuwijaya', '11 menit lalu' ],
			[ 'Rani Oktaviani', '13 menit lalu' ],
			[ 'Agus Setiawan', '15 menit lalu' ],
			[ 'Nadia Safitri', '18 menit lalu' ],
			[ 'Yoga Prasetyo', '22 menit lalu' ],
			[ 'Intan Permatasari', '27 menit lalu' ],
			[ 'Rizky Ramadhan', '35 menit lalu' ],
			[ 'Wulan Sari', '48 menit lalu' ],
			[ 'Dimas Ardiansyah', '1 jam lalu' ],
			[ 'Citra Lestari', '2 jam lalu' ]
		];

		var queue = [];
		var stopped = false;

		function shuffle() {
			queue = people.slice();
			for ( var i = queue.length - 1; i > 0; i-- ) {
				var j = Math.floor( Math.random() * ( i + 1 ) );
				var tmp = queue[ i ];
				queue[ i ] = queue[ j ];
				queue[ j ] = tmp;
			}
		}

		function initials( name ) {
			return name.split( ' ' ).map( function ( w ) { return w.charAt( 0 ); } ).join( '' ).slice( 0, 2 ).toUpperCase();
		}

		function show( person, onDone ) {
			var aside = document.createElement( 'aside' );
			aside.className = 'order-push-notice';
			aside.innerHTML =
				'<button class="order-push-notice__action" type="button" aria-label="Lihat order ' + person[ 0 ] + '"></button>' +
				'<span class="order-push-notice__avatar" aria-hidden="true">' + initials( person[ 0 ] ) +
					'<span class="order-push-notice__badge">&check;</span></span>' +
				'<div class="order-push-notice__content">' +
					'<p class="order-push-notice__eyebrow"><span class="order-push-notice__pulse" aria-hidden="true"></span>Order Baru</p>' +
					'<p class="order-push-notice__title">Jasa Barcode Pertamina</p>' +
					'<p class="order-push-notice__detail"><strong>' + person[ 0 ] + '</strong>' +
						'<span class="order-push-notice__dot" aria-hidden="true">&bull;</span>' +
						'<span>' + person[ 1 ] + '</span></p>' +
				'</div>' +
				'<button class="order-push-notice__close" type="button" aria-label="Tutup notifikasi order">&times;</button>';

			document.body.appendChild( aside );

			aside.querySelector( '.order-push-notice__action' ).addEventListener( 'click', function () {
				var target = document.querySelector( '#harga' );
				if ( target ) {
					target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} );

			aside.querySelector( '.order-push-notice__close' ).addEventListener( 'click', function () {
				stopped = true;
				aside.classList.add( 'order-push-notice--leaving' );
				window.setTimeout( function () {
					aside.remove();
				}, 320 );
			} );

			window.setTimeout( function () {
				aside.classList.add( 'order-push-notice--leaving' );
				window.setTimeout( function () {
					aside.remove();
					if ( ! stopped && onDone ) {
						onDone();
					}
				}, 320 );
			}, 7320 );
		}

		function loop() {
			if ( stopped ) {
				return;
			}
			if ( ! queue.length ) {
				shuffle();
			}
			var person = queue.shift();
			show( person, loop );
		}

		shuffle();
		window.setTimeout( loop, 17000 );
	}
} )();
