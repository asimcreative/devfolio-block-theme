#!/usr/bin/env node
/**
 * Devfolio theme checks. Zero dependencies: run with `npm test`.
 *
 * Verifies theme.json and style variations, pattern headers, template part and
 * pattern references, block comment balance, text domain usage, bundled font
 * files, colour contrast of every palette and (when PHP is available) syntax.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const { spawnSync } = require( 'child_process' );

const ROOT = path.resolve( __dirname, '..' );
const TEXT_DOMAIN = 'devfolio';
const SLUG_PREFIX = 'devfolio/';

let passed = 0;
const failures = [];

function check( name, fn ) {
	try {
		const problems = fn() || [];
		if ( problems.length ) {
			failures.push( { name, problems } );
			console.log( `  ✗ ${ name }` );
			problems.forEach( ( p ) => console.log( `      - ${ p }` ) );
		} else {
			passed++;
			console.log( `  ✓ ${ name }` );
		}
	} catch ( error ) {
		failures.push( { name, problems: [ error.message ] } );
		console.log( `  ✗ ${ name }\n      - ${ error.message }` );
	}
}

const read = ( rel ) => fs.readFileSync( path.join( ROOT, rel ), 'utf8' );
const exists = ( rel ) => fs.existsSync( path.join( ROOT, rel ) );
const list = ( dir, ext ) =>
	fs.existsSync( path.join( ROOT, dir ) )
		? fs.readdirSync( path.join( ROOT, dir ) ).filter( ( f ) => f.endsWith( ext ) ).sort().map( ( f ) => `${ dir }/${ f }` )
		: [];

const themeJson = JSON.parse( read( 'theme.json' ) );
const variations = list( 'styles', '.json' );
const templates = list( 'templates', '.html' );
const parts = list( 'parts', '.html' );
const patternFiles = list( 'patterns', '.php' );
const phpFiles = [ 'functions.php', ...patternFiles ];

/* ------------------------------------------------------------------ helpers */

function patternHeaders( source ) {
	const doc = source.match( /\/\*\*([\s\S]*?)\*\// );
	const headers = {};
	if ( ! doc ) {
		return headers;
	}
	for ( const line of doc[ 1 ].split( '\n' ) ) {
		const m = line.match( /^\s*\*\s*([A-Z][A-Za-z ]+):\s*(.+)$/ );
		if ( m ) {
			headers[ m[ 1 ].trim() ] = m[ 2 ].trim();
		}
	}
	return headers;
}

const patterns = patternFiles.map( ( file ) => {
	const source = read( file );
	return { file, source, headers: patternHeaders( source ) };
} );
const patternSlugs = new Set( patterns.map( ( p ) => p.headers.Slug ) );

function luminance( hex ) {
	const c = hex.replace( '#', '' );
	const full = c.length === 3 ? c.split( '' ).map( ( x ) => x + x ).join( '' ) : c;
	const [ r, g, b ] = [ 0, 2, 4 ].map( ( i ) => {
		const v = parseInt( full.slice( i, i + 2 ), 16 ) / 255;
		return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
	} );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

function contrast( a, b ) {
	const [ hi, lo ] = [ luminance( a ), luminance( b ) ].sort( ( x, y ) => y - x );
	return ( hi + 0.05 ) / ( lo + 0.05 );
}

// Walks serialized block markup and reports unbalanced block comments.
function blockBalance( markup ) {
	const stack = [];
	const problems = [];
	const re = /<!--\s+(\/)?wp:([a-z0-9/-]+)(\s+\{[\s\S]*?\})?\s+(\/)?-->/g;
	let m;
	while ( ( m = re.exec( markup ) ) ) {
		const [ , closing, name, , selfClosing ] = m;
		if ( selfClosing ) {
			continue;
		}
		if ( closing ) {
			const open = stack.pop();
			if ( open !== name ) {
				problems.push( `closing wp:${ name } does not match ${ open ? 'wp:' + open : 'nothing' }` );
			}
		} else {
			stack.push( name );
		}
	}
	if ( stack.length ) {
		problems.push( `unclosed: ${ stack.map( ( s ) => 'wp:' + s ).join( ', ' ) }` );
	}
	return problems;
}

// Strips PHP from a pattern so the block JSON can be parsed.
const stripPhp = ( source ) => source.replace( /^<\?php[\s\S]*?\?>/, '' ).replace( /<\?php[\s\S]*?\?>/g, 'x' );

/* ------------------------------------------------------------------ checks */

console.log( '\nDevfolio theme checks\n' );

check( 'theme.json uses schema version 3', () =>
	themeJson.version === 3 ? [] : [ `version is ${ themeJson.version }` ]
);

check( 'style variations parse and use schema version 3', () => {
	const problems = [];
	if ( variations.length < 3 ) {
		problems.push( `expected at least 3 variations, found ${ variations.length }` );
	}
	for ( const file of variations ) {
		const json = JSON.parse( read( file ) );
		if ( json.version !== 3 ) {
			problems.push( `${ file }: version ${ json.version }` );
		}
		if ( ! json.title ) {
			problems.push( `${ file }: missing title` );
		}
	}
	return problems;
} );

check( 'style.css has the required theme headers', () => {
	const css = read( 'style.css' );
	const required = [ 'Theme Name', 'Author', 'Author URI', 'Theme URI', 'Description', 'Requires at least', 'Tested up to', 'Requires PHP', 'Version', 'License', 'License URI', 'Text Domain', 'Tags' ];
	const problems = required.filter( ( h ) => ! new RegExp( `^${ h }:\\s*\\S`, 'm' ).test( css ) ).map( ( h ) => `missing ${ h }` );
	const domain = css.match( /^Text Domain:\s*(\S+)/m );
	if ( domain && domain[ 1 ] !== TEXT_DOMAIN ) {
		problems.push( `Text Domain is ${ domain[ 1 ] }` );
	}
	return problems;
} );

check( 'version headers agree and match the theme.json schema', () => {
	const css = read( 'style.css' );
	const readme = read( 'readme.txt' );
	const header = ( text, name ) => ( text.match( new RegExp( `^${ name }:\\s*(\\S+)`, 'm' ) ) || [] )[ 1 ];
	const problems = [];
	for ( const name of [ 'Requires at least', 'Tested up to', 'Requires PHP' ] ) {
		if ( header( css, name ) !== header( readme, name ) ) {
			problems.push( `${ name }: style.css has ${ header( css, name ) }, readme.txt has ${ header( readme, name ) }` );
		}
	}
	const version = header( css, 'Version' );
	for ( const [ where, value ] of [
		[ 'readme.txt Stable tag', header( readme, 'Stable tag' ) ],
		[ 'package.json version', JSON.parse( read( 'package.json' ) ).version ],
	] ) {
		if ( value !== version ) {
			problems.push( `${ where } is ${ value }, style.css Version is ${ version }` );
		}
	}
	// WordPress reads theme.json version 3 since 6.6.
	const [ major, minor ] = ( header( css, 'Requires at least' ) || '0.0' ).split( '.' ).map( Number );
	if ( themeJson.version === 3 && ( major < 6 || ( major === 6 && minor < 6 ) ) ) {
		problems.push( `theme.json version 3 needs WordPress 6.6, the theme asks for ${ major }.${ minor }` );
	}
	return problems;
} );

check( 'every pattern has Title, Slug and Categories headers', () => {
	const problems = [];
	for ( const p of patterns ) {
		for ( const h of [ 'Title', 'Slug', 'Categories' ] ) {
			if ( ! p.headers[ h ] ) {
				problems.push( `${ p.file }: missing ${ h }` );
			}
		}
	}
	return problems;
} );

check( `pattern slugs are prefixed "${ SLUG_PREFIX }", unique and match file names`, () => {
	const problems = [];
	const seen = new Set();
	for ( const p of patterns ) {
		const slug = p.headers.Slug || '';
		if ( ! slug.startsWith( SLUG_PREFIX ) ) {
			problems.push( `${ p.file }: slug "${ slug }"` );
		}
		if ( seen.has( slug ) ) {
			problems.push( `${ p.file }: duplicate slug "${ slug }"` );
		}
		seen.add( slug );
		if ( slug.slice( SLUG_PREFIX.length ) !== path.basename( p.file, '.php' ) ) {
			problems.push( `${ p.file }: slug "${ slug }" does not match file name` );
		}
	}
	return problems;
} );

check( 'pattern categories are registered by the theme or core', () => {
	const functions = read( 'functions.php' );
	const themeCats = [ ...functions.matchAll( /register_block_pattern_category\(\s*'([^']+)'/g ) ].map( ( m ) => m[ 1 ] );
	const coreCats = [ 'banner', 'buttons', 'columns', 'text', 'query', 'featured', 'call-to-action', 'team', 'testimonials', 'services', 'contact', 'about', 'portfolio', 'gallery', 'media', 'videos', 'audio', 'posts', 'footer', 'header' ];
	const known = new Set( [ ...themeCats, ...coreCats ] );
	const problems = [];
	for ( const p of patterns ) {
		for ( const cat of ( p.headers.Categories || '' ).split( ',' ).map( ( s ) => s.trim() ).filter( Boolean ) ) {
			if ( ! known.has( cat ) ) {
				problems.push( `${ p.file }: unknown category "${ cat }"` );
			}
		}
	}
	return problems;
} );

check( 'every referenced template part exists', () => {
	const problems = [];
	for ( const file of [ ...templates, ...parts, ...patternFiles ] ) {
		for ( const m of read( file ).matchAll( /<!--\s+wp:template-part\s+(\{[\s\S]*?\})\s+\/-->/g ) ) {
			const { slug } = JSON.parse( m[ 1 ] );
			if ( ! exists( `parts/${ slug }.html` ) ) {
				problems.push( `${ file }: parts/${ slug }.html not found` );
			}
		}
	}
	for ( const part of themeJson.templateParts || [] ) {
		if ( ! exists( `parts/${ part.name }.html` ) ) {
			problems.push( `theme.json templateParts: parts/${ part.name }.html not found` );
		}
	}
	for ( const tpl of themeJson.customTemplates || [] ) {
		if ( ! exists( `templates/${ tpl.name }.html` ) ) {
			problems.push( `theme.json customTemplates: templates/${ tpl.name }.html not found` );
		}
	}
	return problems;
} );

check( 'every referenced pattern exists', () => {
	const problems = [];
	for ( const file of [ ...templates, ...parts, ...patternFiles ] ) {
		for ( const m of read( file ).matchAll( /<!--\s+wp:pattern\s+(\{[\s\S]*?\})\s+\/-->/g ) ) {
			const { slug } = JSON.parse( m[ 1 ] );
			if ( ! patternSlugs.has( slug ) ) {
				problems.push( `${ file }: pattern "${ slug }" not found` );
			}
		}
	}
	return problems;
} );

check( 'required templates are present', () =>
	[ 'index', 'home', 'front-page', 'single', 'page', 'archive', 'search', '404' ]
		.filter( ( t ) => ! exists( `templates/${ t }.html` ) )
		.map( ( t ) => `templates/${ t }.html missing` )
);

check( 'block comments are balanced and block attributes are valid JSON', () => {
	const problems = [];
	for ( const file of [ ...templates, ...parts, ...patternFiles ] ) {
		const markup = file.endsWith( '.php' ) ? stripPhp( read( file ) ) : read( file );
		blockBalance( markup ).forEach( ( p ) => problems.push( `${ file }: ${ p }` ) );
		for ( const m of markup.matchAll( /<!--\s+wp:[a-z0-9/-]+\s+(\{[\s\S]*?\})\s+\/?-->/g ) ) {
			try {
				JSON.parse( m[ 1 ] );
			} catch ( e ) {
				problems.push( `${ file }: invalid block JSON ${ m[ 1 ].slice( 0, 60 ) }...` );
			}
		}
	}
	return problems;
} );

check( `translation functions use the "${ TEXT_DOMAIN }" text domain`, () => {
	const problems = [];
	const fnRe = /\b(__|_e|_x|_ex|_n|_nx|esc_html__|esc_html_e|esc_html_x|esc_attr__|esc_attr_e|esc_attr_x)\(\s*((?:'(?:[^'\\]|\\.)*'\s*,\s*)+)'([^']*)'\s*\)/g;
	for ( const file of phpFiles ) {
		const source = read( file );
		const calls = [ ...source.matchAll( fnRe ) ];
		for ( const m of calls ) {
			if ( m[ 3 ] !== TEXT_DOMAIN ) {
				problems.push( `${ file }: ${ m[ 1 ] }() uses "${ m[ 3 ] }"` );
			}
		}
		const total = ( source.match( /\b(?:__|_e|_x|_ex|_n|_nx|esc_html__|esc_html_e|esc_html_x|esc_attr__|esc_attr_e|esc_attr_x)\(/g ) || [] ).length;
		if ( total !== calls.length ) {
			problems.push( `${ file }: ${ total - calls.length } translation call(s) without a literal text domain` );
		}
	}
	return problems;
} );

check( 'pattern output is escaped (no bare echo of translations)', () => {
	const problems = [];
	for ( const p of patterns ) {
		for ( const m of p.source.matchAll( /echo\s+(__|_x)\(/g ) ) {
			problems.push( `${ p.file }: unescaped echo ${ m[ 1 ] }()` );
		}
	}
	return problems;
} );

check( 'bundled font files and their licences exist', () => {
	const problems = [];
	for ( const family of themeJson.settings.typography.fontFamilies ) {
		for ( const face of family.fontFace || [] ) {
			for ( const src of face.src ) {
				const rel = src.replace( /^file:\.\//, '' );
				if ( ! exists( rel ) ) {
					problems.push( `${ family.name }: ${ rel } missing` );
				} else if ( ! exists( path.join( path.dirname( rel ), 'OFL.txt' ) ) ) {
					problems.push( `${ family.name }: OFL.txt missing next to ${ rel }` );
				}
			}
		}
	}
	return problems;
} );

check( 'every palette meets WCAG AA contrast for text and buttons', () => {
	const problems = [];
	const palettes = [ [ 'theme.json', themeJson.settings.color.palette ] ];
	for ( const file of variations ) {
		const json = JSON.parse( read( file ) );
		if ( json.settings?.color?.palette ) {
			palettes.push( [ file, json.settings.color.palette ] );
		}
	}
	const pairs = [
		[ 'contrast', 'base' ],
		[ 'contrast', 'base-2' ],
		[ 'contrast-2', 'base' ],
		[ 'contrast-2', 'base-2' ],
		[ 'accent', 'base' ],
		[ 'accent', 'base-2' ],
		[ 'on-accent', 'accent' ],
		[ 'on-accent', 'accent-2' ],
		[ 'accent-2', 'base-2' ],
		[ 'base', 'contrast' ],
	];
	for ( const [ file, palette ] of palettes ) {
		const colors = Object.fromEntries( palette.map( ( c ) => [ c.slug, c.color ] ) );
		for ( const [ fg, bg ] of pairs ) {
			if ( ! colors[ fg ] || ! colors[ bg ] ) {
				problems.push( `${ file }: missing ${ colors[ fg ] ? bg : fg }` );
				continue;
			}
			const ratio = contrast( colors[ fg ], colors[ bg ] );
			if ( ratio < 4.5 ) {
				problems.push( `${ file }: ${ fg } on ${ bg } is ${ ratio.toFixed( 2 ) }:1` );
			}
		}
	}
	return problems;
} );

check( 'the mobile menu overlay can cover the screen', () => {
	const problems = [];
	// These properties turn an element into the containing block of the
	// position: fixed menu overlay inside it, which then only fills the header.
	const css = read( 'assets/css/theme.css' ).replace( /\/\*[\s\S]*?\*\//g, '' );
	for ( const [ , selector, body ] of css.matchAll( /([^{}]+)\{([^{}]*)\}/g ) ) {
		const onHeader = selector.split( ',' ).some( ( s ) => /header\.wp-block-template-part$/.test( s.trim() ) );
		const trap = body.match( /(?:^|[\s;-])(backdrop-filter|filter|transform|perspective|contain|will-change)\s*:/ );
		if ( onHeader && trap ) {
			problems.push( `theme.css: ${ trap[ 1 ] } on the header element` );
		}
	}
	// WordPress uses the root padding in clamp(), where a unitless 0 is invalid.
	for ( const [ side, value ] of Object.entries( themeJson.styles.spacing.padding ) ) {
		if ( value === '0' ) {
			problems.push( `theme.json: root padding ${ side } is "0", use "0px"` );
		}
	}
	// Without these, core paints the open menu white in every style variation.
	const nav = read( 'patterns/header.php' ).match( /wp:navigation (\{[^\n]*\}) -->/ );
	const attrs = nav ? JSON.parse( nav[ 1 ] ) : {};
	if ( ! attrs.overlayBackgroundColor || ! attrs.overlayTextColor ) {
		problems.push( 'patterns/header.php: the navigation has no overlay colours' );
	}
	return problems;
} );

check( 'PHP files pass php -l', () => {
	const probe = spawnSync( 'php', [ '-v' ], { encoding: 'utf8' } );
	if ( probe.status !== 0 ) {
		console.log( '      (php not found on PATH, skipped)' );
		return [];
	}
	const problems = [];
	for ( const file of phpFiles ) {
		const res = spawnSync( 'php', [ '-l', path.join( ROOT, file ) ], { encoding: 'utf8' } );
		if ( res.status !== 0 ) {
			problems.push( `${ file }: ${ ( res.stdout + res.stderr ).trim() }` );
		}
	}
	return problems;
} );

const total = passed + failures.length;
console.log( `\n${ passed }/${ total } checks passed (${ patterns.length } patterns, ${ templates.length } templates, ${ parts.length } parts, ${ variations.length } style variations)\n` );
process.exit( failures.length ? 1 : 0 );
