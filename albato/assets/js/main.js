/* Albato front end: smooth scroll, scroll animations, hero particles, before/after tabs.
 * Progressive enhancement: all text is in the HTML; this file only adds motion.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	root.classList.add( 'al-has-js' );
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
		/* The WebGL ribbon (fx.js) replaces the particle network when it runs. */
		if ( canvas.parentElement && canvas.parentElement.classList.contains( 'al-has-fx' ) ) {
			canvas.style.display = 'none';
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
				scrollTrigger: { trigger: el, start: 'top 94%', once: true }
			} );
		} );

		/* Positions change once fonts and images are loaded */
		window.addEventListener( 'load', function () { window.ScrollTrigger.refresh(); } );
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( function () { window.ScrollTrigger.refresh(); } );
		}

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

	/* Send an inquiry to the REST endpoint. */
	function sendInquiry( data ) {
		var cfg = window.albatoInquiry || {};
		data.al_t = cfg.token || '';
		return fetch( cfg.endpoint, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify( data )
		} ).then( function ( r ) {
			return r.json().catch( function () { return {}; } ).then( function ( j ) {
				if ( ! r.ok || ! j.ok ) {
					throw new Error( j.message || 'Fehler' );
				}
				return j;
			} );
		} );
	}

	/* Contact form: validate and send without reload; plain POST still works without JS. */
	function initInquiryForm() {
		var form = document.querySelector( '[data-al-inquiry]' );
		if ( ! form || ! window.fetch || ! window.albatoInquiry ) {
			return;
		}
		var notice = form.querySelector( '.al-form__notice' );
		var button = form.querySelector( 'button[type="submit"]' );
		function show( text, ok ) {
			notice.hidden = false;
			notice.className = 'al-form__notice ' + ( ok ? 'is-ok' : 'is-error' );
			notice.textContent = text;
		}
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var invalid = null;
			form.querySelectorAll( '[required]' ).forEach( function ( el ) {
				var bad = el.type === 'checkbox' ? ! el.checked : ! el.value.trim() || ( el.type === 'email' && ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( el.value.trim() ) );
				el.setAttribute( 'aria-invalid', bad ? 'true' : 'false' );
				if ( bad && ! invalid ) {
					invalid = el;
				}
			} );
			if ( invalid ) {
				show( form.dataset.msgRequired || 'Bitte füllen Sie die markierten Pflichtfelder aus.', false );
				invalid.focus();
				return;
			}
			var data = {};
			new FormData( form ).forEach( function ( v, k ) { data[ k ] = v; } );
			data.source = form.dataset.lang && form.dataset.lang !== 'de' ? 'Landingpage Private KI (' + form.dataset.lang.toUpperCase() + ')' : 'Kontaktformular';
			button.disabled = true;
			sendInquiry( data ).then( function () {
				form.reset();
				show( form.dataset.msgOk || 'Danke, Ihre Anfrage ist angekommen.', true );
			} ).catch( function ( err ) {
				show( err.message + ' ' + ( form.dataset.msgAlt || 'Alternativ erreichen Sie uns unter' ) + ' ' + window.albatoInquiry.email + '.', false );
			} ).then( function () {
				button.disabled = false;
				notice.scrollIntoView( { block: 'center', behavior: reduceMotion ? 'auto' : 'smooth' } );
			} );
		} );
	}

	/* Assistant panel: optional KI-Assistent (server-side, text only) plus the fixed Anfrage dialog (no AI). */
	function initAssistant() {
		var cfg = window.albatoInquiry;
		var ai = window.albatoAI || null;
		var triggers = document.querySelectorAll( '[data-al-assistant]' );
		if ( ! cfg || ! window.fetch || ! triggers.length ) {
			return;
		}
		if ( ai ) {
			triggers.forEach( function ( t ) {
				var l = t.querySelector( '.al-assistant-fab__label' );
				if ( l ) {
					l.textContent = 'Fragen? KI-Assistent';
					t.setAttribute( 'aria-label', 'KI-Assistent und Anfrage öffnen' );
				}
			} );
		}
		var panel = document.createElement( 'div' );
		panel.className = 'al-assistant';
		panel.setAttribute( 'role', 'dialog' );
		panel.setAttribute( 'aria-modal', 'false' );
		panel.setAttribute( 'aria-labelledby', 'al-assistant-title' );
		panel.setAttribute( 'data-lenis-prevent', '' );
		panel.hidden = true;
		panel.innerHTML =
			'<div class="al-assistant__head"><span class="al-assistant-fab__icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><rect x="3" y="5" width="14" height="11" rx="4" stroke="#041015" stroke-width="1.6"/><circle cx="8" cy="10.5" r="1.3" fill="#041015"/><circle cx="12" cy="10.5" r="1.3" fill="#041015"/></svg></span>' +
			'<div><strong id="al-assistant-title">' + ( ai ? 'KI-Assistent' : 'Anfrage-Assistent' ) + '</strong><small>' + ( ai ? 'Antworten von einer KI, unverbindlich' : 'Automatischer Dialog, Antwort per E-Mail' ) + '</small></div>' +
			'<button type="button" class="al-assistant__close" aria-label="Schließen">×</button></div>' +
			'<div class="al-assistant__log" aria-live="polite"></div><div class="al-assistant__input"></div>';
		document.body.appendChild( panel );
		var log = panel.querySelector( '.al-assistant__log' );
		var input = panel.querySelector( '.al-assistant__input' );
		var data = { source: 'Anfrage-Assistent' };
		var started = false;
		var lastTrigger = null;

		function esc( t ) {
			var d = document.createElement( 'div' );
			d.textContent = t;
			return d.innerHTML;
		}
		function say( text, who ) {
			var m = document.createElement( 'div' );
			m.className = 'al-msg al-msg--' + ( who || 'bot' );
			m.textContent = text;
			log.appendChild( m );
			log.scrollTop = log.scrollHeight;
		}
		function chips( options, onPick ) {
			input.innerHTML = '<div class="al-assistant__chips"></div>';
			var box = input.firstChild;
			options.forEach( function ( o ) {
				var b = document.createElement( 'button' );
				b.type = 'button';
				b.textContent = o;
				b.addEventListener( 'click', function () { say( o, 'user' ); onPick( o ); } );
				box.appendChild( b );
			} );
			box.firstChild.focus();
		}
		function stepMessage() {
			say( ai ? 'Gern. Ich nehme Ihre Anfrage auf und leite sie direkt an Dong Yang weiter. Dieser Teil ist ein fester Dialog ohne KI.\n\nWorum geht es?' : 'Hallo! Ich nehme Ihre Anfrage auf und leite sie direkt an Dong Yang weiter. Ich bin ein automatischer Dialog, keine KI.\n\nWorum geht es?' );
			input.innerHTML = '<label class="screen-reader-text" for="al-a-msg">Ihre Nachricht</label><textarea id="al-a-msg" maxlength="4000" placeholder="Kurz Ihr Vorhaben oder Ihre Frage"></textarea><div class="al-assistant__row"><button type="button" class="al-btn">Weiter</button></div>';
			var ta = input.querySelector( 'textarea' );
			ta.focus();
			input.querySelector( 'button' ).addEventListener( 'click', function () {
				var v = ta.value.trim();
				if ( v.length < 3 ) {
					ta.setAttribute( 'aria-invalid', 'true' );
					ta.focus();
					return;
				}
				data.message = v;
				say( v, 'user' );
				stepService();
			} );
		}
		function stepService() {
			say( 'Welche Leistung passt am ehesten?' );
			chips( ( cfg.services || [] ).concat( [ 'Kurzberatung', 'Weiß ich noch nicht' ] ), function ( v ) { data.service = v; stepTime(); } );
		}
		function stepTime() {
			say( 'Wann möchten Sie starten?' );
			chips( [ 'Sofort', 'In 1 bis 3 Monaten', 'Später' ], function ( v ) { data.timeframe = v; stepContact(); } );
		}
		function stepContact() {
			say( 'Wie erreichen wir Sie? Nach den Eckdaten vereinbaren wir einen Termin für die telefonische Beratung.' );
			input.innerHTML =
				'<input type="text" id="al-a-name" placeholder="Name *" autocomplete="name" maxlength="120" aria-label="Name">' +
				'<input type="text" id="al-a-company" placeholder="Firma" autocomplete="organization" maxlength="160" aria-label="Firma">' +
				'<input type="email" id="al-a-email" placeholder="E-Mail *" autocomplete="email" maxlength="160" aria-label="E-Mail">' +
				'<input type="tel" id="al-a-phone" placeholder="Telefon (optional)" autocomplete="tel" maxlength="60" aria-label="Telefon">' +
				'<div class="al-check"><input type="checkbox" id="al-a-consent"><label for="al-a-consent">Ich bin einverstanden, dass meine Angaben zur Bearbeitung der Anfrage gespeichert werden. <a href="/datenschutz/">Datenschutz</a></label></div>' +
				'<p class="al-assistant__error" hidden></p><button type="button" class="al-btn">Anfrage senden</button>';
			var err = input.querySelector( '.al-assistant__error' );
			input.querySelector( '#al-a-name' ).focus();
			input.querySelector( '.al-btn' ).addEventListener( 'click', function () {
				var btn = this;
				var name = input.querySelector( '#al-a-name' ).value.trim();
				var email = input.querySelector( '#al-a-email' ).value.trim();
				var consent = input.querySelector( '#al-a-consent' ).checked;
				if ( ! name || ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( email ) || ! consent ) {
					err.hidden = false;
					err.textContent = 'Bitte Name, gültige E-Mail und Einwilligung angeben.';
					return;
				}
				data.name = name;
				data.email = email;
				data.company = input.querySelector( '#al-a-company' ).value.trim();
				data.phone = input.querySelector( '#al-a-phone' ).value.trim();
				data.consent = '1';
				btn.disabled = true;
				sendInquiry( data ).then( function () {
					input.innerHTML = '';
					say( 'Danke, ' + name + '! Ihre Anfrage ist angekommen. Wir melden uns per E-Mail und vereinbaren einen Termin für die telefonische Beratung.' );
				} ).catch( function ( e ) {
					btn.disabled = false;
					err.hidden = false;
					err.innerHTML = esc( e.message ) + ' Oder schreiben Sie an <a href="mailto:' + esc( cfg.email ) + '">' + esc( cfg.email ) + '</a>.';
				} );
			} );
		}

		function linkify( text ) {
			return esc( text )
				.replace( /https:\/\/(www\.)?albato\.de[^\s<]*/g, function ( u ) {
					var clean = u.replace( /[.,;:!?)]+$/, '' );
					return '<a href="' + clean + '">' + clean + '</a>' + u.slice( clean.length );
				} )
				.replace( /\b(info@albato\.de)\b/g, '<a href="mailto:$1">$1</a>' );
		}
		function sayBot( text ) {
			var m = document.createElement( 'div' );
			m.className = 'al-msg al-msg--bot';
			m.innerHTML = linkify( text );
			log.appendChild( m );
			log.scrollTop = log.scrollHeight;
			return m;
		}
		var sid = '';
		var busy = false;
		function stepChoose() {
			say( 'Hallo! Ich bin der KI-Assistent von Albato SoftIT. Fragen Sie mich zu Leistungen, Projekten und Zusammenarbeit. Oder senden Sie direkt eine Anfrage, dann meldet sich Dong Yang persönlich.' );
			chips( [ 'Frage stellen', 'Projekt anfragen' ], function ( v ) {
				if ( v === 'Frage stellen' ) {
					stepAI();
				} else {
					stepMessage();
				}
			} );
		}
		function stepAI() {
			input.innerHTML =
				'<p class="al-assistant__note">Antworten erzeugt eine KI, sie sind unverbindlich. Mit dem Senden wird Ihre Nachricht zur Beantwortung an ' + esc( ai.org || 'unseren KI-Anbieter' ) + ' übermittelt. Bitte keine sensiblen Daten eingeben. <a href="/datenschutz/">Datenschutz</a></p>' +
				'<div class="al-assistant__row"><label class="screen-reader-text" for="al-ai-msg">Ihre Frage</label><textarea id="al-ai-msg" maxlength="800" rows="2" placeholder="Ihre Frage"></textarea><button type="button" class="al-btn">Senden</button></div>' +
				'<button type="button" class="al-assistant__switch">Lieber direkt eine Anfrage senden</button>';
			var ta = input.querySelector( 'textarea' );
			var btn = input.querySelector( '.al-btn' );
			ta.focus();
			function send() {
				var v = ta.value.trim();
				if ( busy || v.length < 2 ) {
					return;
				}
				busy = true;
				btn.disabled = true;
				say( v, 'user' );
				ta.value = '';
				var typing = document.createElement( 'div' );
				typing.className = 'al-msg al-msg--bot al-msg--typing';
				typing.textContent = 'Schreibt';
				log.appendChild( typing );
				log.scrollTop = log.scrollHeight;
				fetch( ai.endpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					credentials: 'omit',
					body: JSON.stringify( { message: v, sid: sid, token: ai.token } )
				} ).then( function ( r ) {
					return r.json().catch( function () { return {}; } );
				} ).then( function ( j ) {
					if ( j && j.sid ) { sid = j.sid; }
					typing.remove();
					sayBot( ( j && j.reply ) || 'Das hat nicht geklappt. Schreiben Sie uns gern über https://albato.de/kontakt/.' );
				} ).catch( function () {
					typing.remove();
					sayBot( 'Keine Verbindung. Schreiben Sie uns gern an ' + cfg.email + '.' );
				} ).then( function () {
					busy = false;
					btn.disabled = false;
					ta.focus();
				} );
			}
			btn.addEventListener( 'click', send );
			ta.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' && ! e.shiftKey ) {
					e.preventDefault();
					send();
				}
			} );
			input.querySelector( '.al-assistant__switch' ).addEventListener( 'click', function () {
				stepMessage();
			} );
		}

		function open( trigger ) {
			lastTrigger = trigger;
			panel.hidden = false;
			requestAnimationFrame( function () { panel.classList.add( 'is-open' ); } );
			if ( ! started ) {
				started = true;
				if ( ai ) {
					stepChoose();
				} else {
					stepMessage();
				}
			} else {
				var f = input.querySelector( 'textarea, input, button' );
				if ( f ) { f.focus(); }
			}
		}
		function close() {
			panel.classList.remove( 'is-open' );
			setTimeout( function () { panel.hidden = true; }, 250 );
			if ( lastTrigger ) { lastTrigger.focus(); }
		}
		triggers.forEach( function ( t ) {
			t.setAttribute( 'aria-haspopup', 'dialog' );
			t.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				if ( panel.classList.contains( 'is-open' ) ) { close(); } else { open( t ); }
			} );
		} );
		panel.querySelector( '.al-assistant__close' ).addEventListener( 'click', close );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && panel.classList.contains( 'is-open' ) ) { close(); }
		} );
	}

	/* Quick contact: tap to open on touch, QR codes rendered on first open. */
	function initQuickContact() {
		var box = document.querySelector( '[data-al-quick]' );
		if ( ! box ) {
			return;
		}
		var tab = box.querySelector( '.al-quick__tab' );
		var drawn = false;
		function draw() {
			if ( drawn || ! window.qrcode ) {
				return;
			}
			drawn = true;
			box.querySelectorAll( '[data-al-qr]' ).forEach( function ( el ) {
				var qr = window.qrcode( 0, 'M' );
				qr.addData( el.getAttribute( 'data-al-qr' ) );
				qr.make();
				el.innerHTML = qr.createSvgTag( { cellSize: 4, margin: 1, scalable: true } );
			} );
		}
		function set( open ) {
			box.classList.toggle( 'is-open', open );
			tab.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( open ) { draw(); }
		}
		box.addEventListener( 'mouseenter', draw );
		box.addEventListener( 'focusin', draw );
		tab.addEventListener( 'click', function () { set( ! box.classList.contains( 'is-open' ) ); } );
		document.addEventListener( 'click', function ( e ) {
			if ( box.classList.contains( 'is-open' ) && ! box.contains( e.target ) ) { set( false ); }
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && box.classList.contains( 'is-open' ) ) { set( false ); tab.focus(); }
		} );
	}

	/* Project history: filter by group. */
	function initProjects() {
		var box = document.querySelector( '[data-al-projects]' );
		if ( ! box ) {
			return;
		}
		var buttons = box.querySelectorAll( '.al-filter' );
		var items = box.querySelectorAll( '.al-project' );
		buttons.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var f = b.getAttribute( 'data-filter' );
				buttons.forEach( function ( x ) { x.setAttribute( 'aria-pressed', x === b ? 'true' : 'false' ); } );
				items.forEach( function ( it ) {
					var groups = ( it.getAttribute( 'data-groups' ) || '' ).split( ' ' );
					it.hidden = f !== 'all' && groups.indexOf( f ) === -1;
				} );
				if ( window.ScrollTrigger ) { window.ScrollTrigger.refresh(); }
			} );
		} );
	}

	/* Safety net: never leave content invisible if an animation did not run. */
	function revealCheck() {
		document.querySelectorAll( '.al-js .al-reveal' ).forEach( function ( el ) {
			var r = el.getBoundingClientRect();
			if ( r.top < window.innerHeight * 0.8 && r.bottom > 0 && parseFloat( getComputedStyle( el ).opacity ) < 0.05 ) {
				el.style.opacity = '1';
				el.style.transform = 'none';
			}
		} );
	}
	function revealFallback() {
		var t = 0;
		setTimeout( revealCheck, 2500 );
		window.addEventListener( 'scroll', function () {
			clearTimeout( t );
			t = setTimeout( revealCheck, 900 );
		}, { passive: true } );
	}

	/* Opening FAQ items changes the page height: let ScrollTrigger recalculate. */
	function initDetails() {
		document.querySelectorAll( 'details' ).forEach( function ( d ) {
			d.addEventListener( 'toggle', function () {
				if ( window.ScrollTrigger ) { window.ScrollTrigger.refresh(); }
			} );
		} );
	}

	/* In-page menu (English and Chinese pages): highlight the section in view. */
	function initPageNav() {
		var links = Array.prototype.slice.call( document.querySelectorAll( '.al-pagenav a[href^="#"]' ) );
		if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var byId = {};
		var sections = [];
		links.forEach( function ( a ) {
			var el = document.getElementById( a.getAttribute( 'href' ).slice( 1 ) );
			if ( el ) {
				byId[ el.id ] = a;
				sections.push( el );
			}
		} );
		function mark( id ) {
			links.forEach( function ( a ) { a.removeAttribute( 'aria-current' ); } );
			if ( id && byId[ id ] ) {
				byId[ id ].setAttribute( 'aria-current', 'true' );
				var nav = byId[ id ].closest( '.al-pagenav' );
				if ( nav && nav.scrollWidth > nav.clientWidth ) {
					nav.scrollTo( { left: byId[ id ].offsetLeft - 16, behavior: 'smooth' } );
				}
			}
		}
		var visible = {};
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) { visible[ e.target.id ] = e.isIntersecting; } );
			var current = '';
			sections.forEach( function ( el ) { if ( visible[ el.id ] && ! current ) { current = el.id; } } );
			mark( current );
		}, { rootMargin: '-35% 0px -55% 0px' } );
		sections.forEach( function ( el ) { io.observe( el ); } );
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
		initInquiryForm();
		initAssistant();
		initDetails();
		initProjects();
		initQuickContact();
		initPageNav();
		revealFallback();
	} );
}() );
