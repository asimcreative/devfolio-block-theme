#!/usr/bin/env node
/**
 * Renders screenshot.png (1200x900) and the README previews from a running
 * WordPress site that has Devfolio active.
 *
 * Usage:
 *   npm install --no-save playwright-core
 *   node scripts/screenshot.cjs http://localhost:8881
 *
 * Uses the locally installed Google Chrome (channel "chrome").
 */
'use strict';

const path = require( 'path' );
const { chromium } = require( 'playwright-core' );

const base = ( process.argv[ 2 ] || 'http://localhost:8881' ).replace( /\/$/, '' );
const root = path.resolve( __dirname, '..' );

const shots = [
	{ file: 'screenshot.png', url: '/', width: 1200, height: 900 },
	{ file: 'docs/preview-desktop.png', url: '/', width: 1440, height: 900 },
	{ file: 'docs/preview-mobile.png', url: '/', width: 390, height: 844, scale: 2 },
];

( async () => {
	const browser = await chromium.launch( { channel: 'chrome' } );
	for ( const shot of shots ) {
		const page = await browser.newPage( {
			viewport: { width: shot.width, height: shot.height },
			deviceScaleFactor: shot.scale || 1,
			reducedMotion: 'reduce',
		} );
		await page.goto( base + shot.url, { waitUntil: 'load', timeout: 60000 } );
		await page.evaluate( () => document.fonts.ready );
		await page.waitForTimeout( 500 );
		await page.screenshot( { path: path.join( root, shot.file ), timeout: 60000 } );
		console.log( `saved ${ shot.file }` );
		await page.close();
	}
	await browser.close();
} )();
