/**
 * Editor side of the theme blocks (plain JS, no build step).
 *
 * The blocks are dynamic: render.php builds their markup on every request. Without a definition
 * here the block editor would not know them at all (no inserter entry, "unsupported block" in the
 * Site Editor). Each one shows the site's own markup through ServerSideRender, and the sidebar
 * edits the few settings from its block.json. Names, titles and attributes come from block.json.
 *
 * Loaded only in the editor (registered in inc/blocks.php as the editorScript of every block).
 */
( function ( wp ) {
	const el = wp.element.createElement;
	const { __ } = wp.i18n;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, RangeControl, SelectControl, Disabled } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	/** Live preview of a block, rendered by its render.php; links and forms inside stay inert. */
	function preview( name, attributes ) {
		return el( Disabled, null, el( ServerSideRender, { block: name, attributes } ) );
	}

	/** A block whose only editor part is the preview plus an optional settings panel. */
	function register( name, panel ) {
		wp.blocks.registerBlockType( name, {
			edit: ( props ) =>
				el(
					'div',
					useBlockProps(),
					panel ? el( InspectorControls, null, el( PanelBody, { title: __( 'Settings', 'openmu-classic' ) }, panel( props ) ) ) : null,
					preview( name, props.attributes )
				),
			save: () => null,
		} );
	}

	// Login screen header: which art and how tall.
	register( 'openmu-classic/hero', ( { attributes, setAttributes } ) => [
		el( SelectControl, {
			key: 'art',
			label: __( 'Art', 'openmu-classic' ),
			value: attributes.art,
			options: [
				{ label: __( 'Login screen', 'openmu-classic' ), value: 's5' },
				{ label: __( 'Knight', 'openmu-classic' ), value: 'knight' },
			],
			onChange: ( art ) => setAttributes( { art } ),
		} ),
		el( SelectControl, {
			key: 'size',
			label: __( 'Size', 'openmu-classic' ),
			value: attributes.size,
			options: [
				{ label: __( 'Full (front page)', 'openmu-classic' ), value: 'full' },
				{ label: __( 'Slim (inner pages)', 'openmu-classic' ), value: 'slim' },
			],
			onChange: ( size ) => setAttributes( { size } ),
		} ),
	] );

	// Notice line: how many news titles take turns.
	register( 'openmu-classic/notice', ( { attributes, setAttributes } ) =>
		el( RangeControl, {
			label: __( 'Number of news', 'openmu-classic' ),
			min: 1,
			max: 8,
			value: attributes.count,
			onChange: ( count ) => setAttributes( { count } ),
		} )
	);

	// Server orbs: the number of players that fills the red orb.
	register( 'openmu-classic/orbs', ( { attributes, setAttributes } ) =>
		el( RangeControl, {
			label: __( 'Players for a full orb', 'openmu-classic' ),
			min: 10,
			max: 5000,
			step: 10,
			value: attributes.capacity,
			onChange: ( capacity ) => setAttributes( { capacity } ),
		} )
	);

	// No settings: the class roster and the account window.
	register( 'openmu-classic/roster' );
	register( 'openmu-classic/account' );
} )( window.wp );
