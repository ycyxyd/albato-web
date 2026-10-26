/*!
 * Albato visual effects.
 *
 * 1. Hero ribbon field: plain WebGL fragment shader, no library.
 *    Adapted from "Ribbon Field" in ThreeUI Community
 *    (https://github.com/MengTo/threeui), MIT License, Copyright (c) 2026 Meng To.
 *    Colours and transparency changed to match albato.de.
 * 2. Orbital sphere ("KI-Kern") in the closing call to action:
 *    loaded on demand from fx-orb.min.js (Three.js), see fx/orb.js in the repository.
 *
 * Both effects pause when off screen or when the tab is hidden and show a single
 * still frame when the visitor prefers reduced motion.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	var VERT = 'attribute vec2 position;void main(){gl_Position=vec4(position,0.0,1.0);}';

	var FRAG = [
		'precision highp float;',
		'uniform vec2 resolution;',
		'uniform float time;',
		'uniform vec2 pointer;',
		'uniform float narrow;',
		'float hash(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}',
		'float ribbon(vec2 uv,float offset,float width,float phase){',
		'  float y=0.50+0.13*sin((uv.x*2.15)+phase)+0.040*sin((uv.x*7.0)-phase*0.7);',
		'  float d=abs(uv.y-y-offset);',
		'  return exp(-(d*d)/width);',
		'}',
		'void main(){',
		'  vec2 uv=gl_FragCoord.xy/resolution.xy;',
		'  float t=time*0.22;',
		'  float drift=(pointer.x-0.5)*0.06;',
		/* Desktop: ribbons on the right half behind the visual. Mobile: whole width, softer. */
		'  float rightFade=mix(smoothstep(0.12,0.62,uv.x),0.75,narrow);',
		'  float centerDark=1.0-smoothstep(0.0,0.88,distance(uv,vec2(0.18,0.48)));',
		'  float r1=ribbon(vec2(uv.x+drift,uv.y),mix(0.33,0.30,narrow),0.0065,t+0.9);',
		'  float r2=ribbon(vec2(uv.x-drift*0.7,uv.y),mix(-0.36,-0.40,narrow),0.0085,t+3.25);',
		'  float r3=ribbon(vec2(uv.x+drift*0.4,uv.y),0.22,0.014,t+1.85);',
		'  float glow=r1*1.14+r2*1.05+r3*0.48;',
		/* Site palette: accent #2EE6F2, secondary #A28BFA, a blue in between. */
		'  vec3 cyan=vec3(0.180,0.902,0.949);',
		'  vec3 violet=vec3(0.635,0.545,0.980);',
		'  vec3 blue=vec3(0.380,0.660,0.990);',
		'  vec3 col=cyan*r1*1.25+blue*r2*0.80+violet*r2*0.45+violet*r3*0.75;',
		'  float bloom=exp(-pow(distance(uv,vec2(0.80,0.86+0.035*sin(t))),2.0)/0.050);',
		'  bloom+=exp(-pow(distance(uv,vec2(0.66,0.12+0.025*cos(t))),2.0)/0.030);',
		'  col+=cyan*bloom*0.30;',
		'  vec2 grid=fract(gl_FragCoord.xy/7.0)-0.5;',
		'  float dotShape=smoothstep(0.29,0.11,length(grid));',
		'  float noise=hash(floor(gl_FragCoord.xy/7.0));',
		'  float scan=0.72+0.28*sin((uv.x+uv.y)*38.0+time*1.3);',
		'  float dots=dotShape*(0.48+0.52*noise)*scan;',
		'  float alpha=clamp((glow*2.3+bloom*0.60)*dots*rightFade,0.0,1.0);',
		'  alpha*=1.0-centerDark*0.62;',
		'  alpha*=mix(1.0,0.7,narrow);',
		'  gl_FragColor=vec4(min(col,vec3(1.0)),alpha);',
		'}'
	].join( '\n' );

	function compile( gl, type, src ) {
		var s = gl.createShader( type );
		gl.shaderSource( s, src );
		gl.compileShader( s );
		if ( ! gl.getShaderParameter( s, gl.COMPILE_STATUS ) ) {
			throw new Error( gl.getShaderInfoLog( s ) || 'shader' );
		}
		return s;
	}

	/* Returns true when the ribbon runs, so the 2D particle fallback can stay off. */
	function initRibbon() {
		var canvas = document.querySelector( '.al-hero__fx' );
		if ( ! canvas ) {
			return false;
		}
		var host = canvas.parentElement;
		var gl;
		try {
			gl = canvas.getContext( 'webgl', { alpha: true, antialias: false, premultipliedAlpha: false, powerPreference: 'low-power' } );
		} catch ( e ) {
			gl = null;
		}
		if ( ! gl ) {
			return false;
		}
		var prog;
		try {
			prog = gl.createProgram();
			gl.attachShader( prog, compile( gl, gl.VERTEX_SHADER, VERT ) );
			gl.attachShader( prog, compile( gl, gl.FRAGMENT_SHADER, FRAG ) );
			gl.linkProgram( prog );
			if ( ! gl.getProgramParameter( prog, gl.LINK_STATUS ) ) {
				return false;
			}
		} catch ( e ) {
			return false;
		}
		gl.useProgram( prog );
		var buf = gl.createBuffer();
		gl.bindBuffer( gl.ARRAY_BUFFER, buf );
		gl.bufferData( gl.ARRAY_BUFFER, new Float32Array( [ -1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1 ] ), gl.STATIC_DRAW );
		var pos = gl.getAttribLocation( prog, 'position' );
		gl.enableVertexAttribArray( pos );
		gl.vertexAttribPointer( pos, 2, gl.FLOAT, false, 0, 0 );
		gl.enable( gl.BLEND );
		gl.blendFunc( gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA );
		gl.clearColor( 0, 0, 0, 0 );

		var uRes = gl.getUniformLocation( prog, 'resolution' );
		var uTime = gl.getUniformLocation( prog, 'time' );
		var uPtr = gl.getUniformLocation( prog, 'pointer' );
		var uNarrow = gl.getUniformLocation( prog, 'narrow' );
		var px = 0.72, py = 0.42, tx = 0.72, ty = 0.42, raf = 0, visible = true, start = performance.now();

		function resize() {
			var r = host.getBoundingClientRect();
			var dpr = Math.min( window.devicePixelRatio || 1, 1.5 );
			canvas.width = Math.max( 1, Math.floor( r.width * dpr ) );
			canvas.height = Math.max( 1, Math.floor( r.height * dpr ) );
			gl.viewport( 0, 0, canvas.width, canvas.height );
			gl.uniform2f( uRes, canvas.width, canvas.height );
			gl.uniform1f( uNarrow, r.width < 900 ? 1 : 0 );
			if ( reduceMotion ) {
				frame( start + 4000 );
			}
		}

		function frame( now ) {
			px += ( tx - px ) * 0.035;
			py += ( ty - py ) * 0.035;
			gl.clear( gl.COLOR_BUFFER_BIT );
			gl.uniform1f( uTime, ( now - start ) * 0.001 );
			gl.uniform2f( uPtr, px, py );
			gl.drawArrays( gl.TRIANGLES, 0, 6 );
		}

		function loop( now ) {
			frame( now );
			raf = visible && ! document.hidden ? requestAnimationFrame( loop ) : 0;
		}

		function play() {
			if ( ! reduceMotion && ! raf && visible && ! document.hidden ) {
				raf = requestAnimationFrame( loop );
			}
		}

		host.addEventListener( 'pointermove', function ( e ) {
			var r = host.getBoundingClientRect();
			tx = 0.72 + ( ( e.clientX - r.left ) / Math.max( r.width, 1 ) - 0.72 );
			ty = 0.42 + ( 1 - ( e.clientY - r.top ) / Math.max( r.height, 1 ) - 0.42 );
		}, { passive: true } );
		window.addEventListener( 'resize', resize );
		document.addEventListener( 'visibilitychange', play );
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				play();
			} ).observe( host );
		}
		resize();
		host.classList.add( 'al-has-fx' );
		if ( reduceMotion ) {
			frame( start + 4000 );
		} else {
			play();
		}
		return true;
	}

	/* Load the Three.js sphere only when its section comes close to the viewport. */
	function initOrb() {
		var host = document.querySelector( '[data-al-orb]' );
		if ( ! host || ! ( 'IntersectionObserver' in window ) || ! window.albatoFx || ! window.albatoFx.orb ) {
			return;
		}
		var test = document.createElement( 'canvas' );
		if ( ! ( test.getContext( 'webgl2' ) || test.getContext( 'webgl' ) ) ) {
			return;
		}
		var io = new IntersectionObserver( function ( entries ) {
			if ( ! entries[ 0 ].isIntersecting ) {
				return;
			}
			io.disconnect();
			import( window.albatoFx.orb ).then( function ( mod ) {
				mod.mountOrb( host, { reduceMotion: reduceMotion } );
			} ).catch( function () {} );
		}, { rootMargin: '400px 0px' } );
		io.observe( host );
	}

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		var ok = false;
		try {
			ok = initRibbon();
		} catch ( e ) {
			ok = false;
		}
		window.albatoFxRibbon = ok;
		initOrb();
	} );
}() );
