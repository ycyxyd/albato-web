/* Albato front end: smooth scroll, scroll animations, hero particles, before/after tabs.
 * Progressive enhancement: all text is in the HTML; this file only adds motion.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Before/after tabs work even without animation. */
	function initTabs() {
		document.querySelectorAll( '[data-al-tabs]' ).forEach( function ( group ) {
			var tabs = group.querySelectorAll( '[role="tab"]' );
			tabs.forEach( function ( tab ) {
				tab.addEventListener( 'click', function () {
					tabs.forEach( function ( t ) {
						var on = t === tab;
						t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
						var panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
						if ( panel ) {
							panel.hidden = ! on;
						}
					} );
				} );
			} );
		} );
	}

	/* Hero particle network on a canvas. Static frame when motion is reduced. */
	function initParticles() {
		var canvas = document.querySelector( '.al-hero__canvas' );
		if ( ! canvas || ! canvas.getContext ) {
			return;
		}
		var ctx = canvas.getContext( '2d' );
		var dpr = Math.min( window.devicePixelRatio || 1, 2 );
		var color = getComputedStyle( root ).getPropertyValue( '--al-accent' ).trim() || '#2EE6F2';
		var hex = color.replace( '#', '' );
		var r = parseInt( hex.slice( 0, 2 ), 16 ), g = parseInt( hex.slice( 2, 4 ), 16 ), b = parseInt( hex.slice( 4, 6 ), 16 );
		var w = 0, h = 0, pts = [], mouse = { x: -9999, y: -9999 }, raf = 0, visible = true;

		function size() {
			w = canvas.clientWidth;
			h = canvas.clientHeight;
			canvas.width = Math.round( w * dpr );
			canvas.height = Math.round( h * dpr );
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
			var count = Math.round( Math.min( 110, Math.max( 30, ( w * h ) / 14000 ) ) );
			pts = [];
			for ( var i = 0; i < count; i++ ) {
				pts.push( { x: Math.random() * w, y: Math.random() * h, vx: ( Math.random() - 0.5 ) * 0.35, vy: ( Math.random() - 0.5 ) * 0.35, r: 1 + Math.random() * 1.6 } );
			}
		}

		function draw() {
			ctx.clearRect( 0, 0, w, h );
			var maxD = 140;
			for ( var i = 0; i < pts.length; i++ ) {
				var p = pts[ i ];
				if ( ! reduceMotion ) {
					p.x += p.vx;
					p.y += p.vy;
					var dx = p.x - mouse.x, dy = p.y - mouse.y, dm = Math.sqrt( dx * dx + dy * dy );
					if ( dm < 160 && dm > 0.1 ) {
						p.x += ( dx / dm ) * 0.9;
						p.y += ( dy / dm ) * 0.9;
					}
					if ( p.x < 0 || p.x > w ) { p.vx *= -1; }
					if ( p.y < 0 || p.y > h ) { p.vy *= -1; }
				}
				for ( var j = i + 1; j < pts.length; j++ ) {
					var q = pts[ j ];
					var ex = p.x - q.x, ey = p.y - q.y, d = Math.sqrt( ex * ex + ey * ey );
					if ( d < maxD ) {
						ctx.strokeStyle = 'rgba(' + r + ',' + g + ',' + b + ',' + ( 0.22 * ( 1 - d / maxD ) ).toFixed( 3 ) + ')';
						ctx.lineWidth = 1;
						ctx.beginPath();
						ctx.moveTo( p.x, p.y );
						ctx.lineTo( q.x, q.y );
						ctx.stroke();
					}
				}
				ctx.fillStyle = 'rgba(' + r + ',' + g + ',' + b + ',0.75)';
				ctx.beginPath();
				ctx.arc( p.x, p.y, p.r, 0, Math.PI * 2 );
				ctx.fill();
			}
			if ( ! reduceMotion && visible ) {
				raf = requestAnimationFrame( draw );
			}
		}

		size();
		window.addEventListener( 'resize', function () { size(); if ( reduceMotion ) { draw(); } } );
		canvas.parentElement.addEventListener( 'pointermove', function ( e ) {
			var rect = canvas.getBoundingClientRect();
			mouse.x = e.clientX - rect.left;
			mouse.y = e.clientY - rect.top;
		} );
		/* Pause when the hero is off screen to save battery. */
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				if ( visible && ! reduceMotion ) {
					cancelAnimationFrame( raf );
					raf = requestAnimationFrame( draw );
				}
			} ).observe( canvas );
		}
		draw();
	}

	/* Smooth scrolling plus GSAP scroll animations. */
	function initMotion() {
		if ( reduceMotion || ! window.gsap || ! window.ScrollTrigger ) {
			return;
		}
		var gsap = window.gsap;
		gsap.registerPlugin( window.ScrollTrigger );
		if ( window.SplitText ) {
			gsap.registerPlugin( window.SplitText );
		}

		if ( window.Lenis ) {
			var lenis = new window.Lenis( { lerp: 0.1 } );
			lenis.on( 'scroll', window.ScrollTrigger.update );
			gsap.ticker.add( function ( time ) { lenis.raf( time * 1000 ); } );
			gsap.ticker.lagSmoothing( 0 );
		}

		root.classList.add( 'al-js' );

		/* Section reveal */
		gsap.utils.toArray( '.al-reveal' ).forEach( function ( el ) {
			gsap.to( el, {
				opacity: 1,
				y: 0,
				duration: 0.9,
				ease: 'power3.out',
				scrollTrigger: { trigger: el, start: 'top 85%', once: true }
			} );
		} );

		/* Hero headline split into lines */
		var h1 = document.querySelector( '.al-hero h1' );
		if ( h1 && window.SplitText ) {
			var split = window.SplitText.create( h1, { type: 'lines', mask: 'lines' } );
			gsap.from( split.lines, { yPercent: 110, duration: 1, ease: 'power4.out', stagger: 0.12, delay: 0.15 } );
		}

		/* Agent console steps appear one by one */
		gsap.from( '.al-console__row', { opacity: 0, y: 8, duration: 0.5, stagger: 0.7, delay: 0.4 } );

		/* Services: pin the section and move the track horizontally on desktop */
		var mm = gsap.matchMedia();
		mm.add( '(min-width: 961px)', function () {
			var track = document.querySelector( '.al-services__track' );
			if ( ! track ) {
				return;
			}
			track.style.overflow = 'visible';
			var distance = function () { return Math.max( 0, track.scrollWidth - track.clientWidth ); };
			gsap.to( track, {
				x: function () { return -distance(); },
				ease: 'none',
				scrollTrigger: {
					trigger: '.al-services',
					start: 'top top',
					end: function () { return '+=' + distance(); },
					pin: true,
					scrub: 1,
					invalidateOnRefresh: true
				}
			} );
			return function () { track.style.overflow = ''; };
		} );

		/* Process line draws while scrolling */
		gsap.utils.toArray( '.al-steps__line' ).forEach( function ( line ) {
			gsap.fromTo( line, { scaleX: 0 }, {
				scaleX: 1,
				ease: 'none',
				scrollTrigger: { trigger: line.parentElement, start: 'top 75%', end: 'bottom 55%', scrub: true }
			} );
		} );
	}

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		initTabs();
		initParticles();
		initMotion();
	} );
}() );
