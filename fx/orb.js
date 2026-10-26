/*!
 * Albato "KI-Kern": orbital point sphere with Three.js.
 * Adapted from "Orbital Sphere" in ThreeUI Community (https://github.com/MengTo/threeui),
 * MIT License, Copyright (c) 2026 Meng To. Colours, sizing and lifecycle changed for albato.de.
 * Build: npm run build:fx (bundles the used parts of Three.js into albato/assets/js/fx-orb.min.js).
 */
import {
	Scene, PerspectiveCamera, WebGLRenderer, Group, BufferGeometry, BufferAttribute,
	Float32BufferAttribute, PointsMaterial, Points, LineBasicMaterial, Line, SphereGeometry,
	MeshBasicMaterial, Mesh, Color, AdditiveBlending,
} from 'three';

const CYAN = new Color( '#2EE6F2' );
const VIOLET = new Color( '#A28BFA' );
const BLUE = new Color( '#61A8FC' );

export function mountOrb( host, opts = {} ) {
	const reduceMotion = !! opts.reduceMotion;
	const small = window.innerWidth < 760;
	const canvas = document.createElement( 'canvas' );
	canvas.className = 'al-orb__canvas';
	canvas.setAttribute( 'aria-hidden', 'true' );
	host.appendChild( canvas );

	let renderer;
	try {
		renderer = new WebGLRenderer( { canvas, alpha: true, antialias: true, powerPreference: 'low-power' } );
	} catch ( e ) {
		canvas.remove();
		return null;
	}
	renderer.setPixelRatio( Math.min( window.devicePixelRatio || 1, 1.75 ) );
	renderer.setClearColor( 0x000000, 0 );

	const scene = new Scene();
	const camera = new PerspectiveCamera( 45, 1, 0.1, 100 );
	camera.position.z = 6.2;
	const group = new Group();
	scene.add( group );

	// Point shell: Fibonacci sphere, thinned by a smooth noise so it looks organic.
	const R = 2.2;
	const N = small ? 7000 : 15000;
	const pos = new Float32Array( N * 3 );
	const col = new Float32Array( N * 3 );
	const tmp = new Color();
	let n = 0;
	for ( let i = 0; i < N; i++ ) {
		const phi = Math.acos( -1 + ( 2 * i ) / N );
		const theta = Math.sqrt( N * Math.PI ) * phi;
		const x = R * Math.cos( theta ) * Math.sin( phi );
		const y = R * Math.sin( theta ) * Math.sin( phi );
		const z = R * Math.cos( phi );
		const f = Math.sin( x * 3.5 ) * Math.cos( y * 3.5 ) * Math.sin( z * 3.5 ) + Math.cos( x * 6 ) * 0.4;
		if ( f <= -0.1 ) {
			continue;
		}
		const k = 1 + f * 0.1;
		pos[ n * 3 ] = x * k;
		pos[ n * 3 + 1 ] = y * k;
		pos[ n * 3 + 2 ] = z * k;
		tmp.copy( VIOLET ).lerp( CYAN, f > 0.5 ? 1 : ( y / R + 1 ) * 0.35 );
		col[ n * 3 ] = tmp.r;
		col[ n * 3 + 1 ] = tmp.g;
		col[ n * 3 + 2 ] = tmp.b;
		n++;
	}
	const geo = new BufferGeometry();
	geo.setAttribute( 'position', new BufferAttribute( pos.slice( 0, n * 3 ), 3 ) );
	geo.setAttribute( 'color', new BufferAttribute( col.slice( 0, n * 3 ), 3 ) );
	const pMat = new PointsMaterial( { size: small ? 0.022 : 0.017, vertexColors: true, transparent: true, opacity: 0.85, blending: AdditiveBlending, depthWrite: false } );
	group.add( new Points( geo, pMat ) );

	// Orbits with travelling nodes.
	const lMat = new LineBasicMaterial( { color: BLUE, transparent: true, opacity: 0.28, blending: AdditiveBlending } );
	const disposables = [ geo, pMat, lMat ];
	const lines = [];
	for ( let i = 0; i < 6; i++ ) {
		const g = new BufferGeometry();
		const pts = [];
		const r = R * ( 1.1 + ( i % 3 ) * 0.07 );
		for ( let s = 0; s <= 120; s++ ) {
			const a = ( s / 120 ) * Math.PI * 2;
			pts.push( Math.cos( a ) * r, Math.sin( a ) * r, Math.sin( a * 4 ) * 0.08 );
		}
		g.setAttribute( 'position', new Float32BufferAttribute( pts, 3 ) );
		const line = new Line( g, lMat );
		line.rotation.x = ( i * 1.13 ) % ( Math.PI * 2 );
		line.rotation.y = ( i * 2.07 ) % ( Math.PI * 2 );
		group.add( line );
		lines.push( line );
		disposables.push( g );
		if ( i % 2 ) {
			const dotG = new SphereGeometry( 0.03, 12, 12 );
			const dotM = new MeshBasicMaterial( { color: CYAN } );
			const dot = new Mesh( dotG, dotM );
			const a = i * 0.9;
			dot.position.set( Math.cos( a ) * r, Math.sin( a ) * r, 0 );
			const haloG = new SphereGeometry( 0.1, 12, 12 );
			const haloM = new MeshBasicMaterial( { color: VIOLET, transparent: true, opacity: 0.25, blending: AdditiveBlending } );
			dot.add( new Mesh( haloG, haloM ) );
			line.add( dot );
			disposables.push( dotG, dotM, haloG, haloM );
		}
	}

	function resize() {
		const w = host.clientWidth;
		const h = host.clientHeight;
		renderer.setSize( w, h, false );
		camera.aspect = w / Math.max( 1, h );
		camera.updateProjectionMatrix();
		// Keep the sphere inside the section height on every screen.
		const fit = Math.min( 1, camera.aspect / 1.1 );
		group.scale.setScalar( 0.84 * Math.max( 0.62, fit ) );
	}

	let raf = 0;
	let visible = true;
	function render() {
		group.rotation.y += 0.0008;
		group.rotation.x += 0.0003;
		lines.forEach( ( l, i ) => {
			l.rotation.z += 0.0004 * ( i % 2 ? -1 : 1 );
		} );
		renderer.render( scene, camera );
	}
	function loop() {
		render();
		raf = visible && ! document.hidden ? requestAnimationFrame( loop ) : 0;
	}
	function play() {
		if ( ! reduceMotion && ! raf && visible && ! document.hidden ) {
			raf = requestAnimationFrame( loop );
		}
	}

	const ro = new ResizeObserver( () => {
		resize();
		if ( reduceMotion ) {
			render();
		}
	} );
	ro.observe( host );
	const io = new IntersectionObserver( ( e ) => {
		visible = e[ 0 ].isIntersecting;
		play();
	} );
	io.observe( host );
	document.addEventListener( 'visibilitychange', play );

	resize();
	group.rotation.set( 0.35, 0.6, 0 );
	render();
	host.classList.add( 'is-ready' );
	play();

	return {
		destroy() {
			cancelAnimationFrame( raf );
			ro.disconnect();
			io.disconnect();
			disposables.forEach( ( d ) => d.dispose() );
			renderer.dispose();
			canvas.remove();
		},
	};
}
