( function ( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	var el = element.createElement;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'maca-downlist/file-list', {
		title: i18n.__( 'maca DownList List', 'maca-downlist' ),
		description: i18n.__( 'Display a downloadable file list from maca DownList.', 'maca-downlist' ),
		icon: 'download',
		category: 'widgets',
		attributes: {
			list: { type: 'string', default: '' },
			layout: { type: 'string', default: 'grid' },
			limit: { type: 'number', default: -1 },
			heading: { type: 'boolean', default: true },
		},
		edit: function ( props ) {
			var lists = ( window.macaDownlistBlockData && window.macaDownlistBlockData.lists ) || [];
			var listOptions = [
				{ label: i18n.__( 'All lists (grouped)', 'maca-downlist' ), value: '' },
			].concat( lists );

			return el(
				'div',
				useBlockProps( { className: 'sf-block-editor' } ),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: i18n.__( 'List settings', 'maca-downlist' ), initialOpen: true },
						el( SelectControl, {
							label: i18n.__( 'List', 'maca-downlist' ),
							value: props.attributes.list,
							options: listOptions,
							onChange: function ( value ) {
								props.setAttributes( { list: value } );
							},
						} ),
						el( SelectControl, {
							label: i18n.__( 'Layout', 'maca-downlist' ),
							value: props.attributes.layout,
							options: [
								{ label: i18n.__( 'Grid', 'maca-downlist' ), value: 'grid' },
								{ label: i18n.__( 'List', 'maca-downlist' ), value: 'list' },
							],
							onChange: function ( value ) {
								props.setAttributes( { layout: value } );
							},
						} ),
						el( ToggleControl, {
							label: i18n.__( 'Show list heading', 'maca-downlist' ),
							checked: props.attributes.heading !== false,
							onChange: function ( value ) {
								props.setAttributes( { heading: value } );
							},
						} )
					)
				),
				el( ServerSideRender, {
					block: 'maca-downlist/file-list',
					attributes: props.attributes,
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
);
