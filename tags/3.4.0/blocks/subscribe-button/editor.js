/**
 * Editor UI for the YouTube Subscribe block.
 *
 * Written against the wp.* globals so the plugin needs no build step.
 *
 * The block is rendered on the server by ytsub_block_render(). Google's
 * platform.js is not loaded in the editor, so the canvas shows the same
 * stand-in button the settings screen uses: it follows the chosen layout,
 * theme and count, so the block looks like what the visitor will get.
 */
( function ( wp ) {
	'use strict';

	var el                = wp.element.createElement;
	var Fragment          = wp.element.Fragment;
	var __                = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var TextControl       = wp.components.TextControl;
	var SelectControl     = wp.components.SelectControl;
	var Placeholder       = wp.components.Placeholder;
	var Button            = wp.components.Button;

	// Site-wide settings, so a field left empty can show what it falls back to.
	// Set by wp_localize_script().
	var siteDefaults = window.ytsubBlockDefaults || {
		channel: '',
		layout: '',
		theme: '',
		count: '',
		settingsUrl: ''
	};

	// The YouTube glyph, so the inserter and the block list show the plugin's
	// own mark rather than a generic dashicon.
	var icon = el(
		'svg',
		{ viewBox: '0 0 24 24', xmlns: 'http://www.w3.org/2000/svg' },
		el( 'path', {
			d: 'M21.6 7.2a2.5 2.5 0 0 0-1.75-1.77C18.3 5 12 5 12 5s-6.3 0-7.85.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.75 1.77C5.7 19 12 19 12 19s6.3 0 7.85-.43a2.5 2.5 0 0 0 1.75-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15V9l5.2 3-5.2 3Z'
		} )
	);

	// An empty value means "inherit the site setting". That has to be
	// distinct from the literal value "default", which is one of YouTube's
	// own layout/theme/count options.
	var inherit = { label: __( 'Use site default', 'show-youtube-subscribers-count' ), value: '' };

	var fields = [
		{
			key: 'layout',
			label: __( 'Layout', 'show-youtube-subscribers-count' ),
			help: __( 'Full adds your channel avatar.', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Default', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Full', 'show-youtube-subscribers-count' ), value: 'full' }
			]
		},
		{
			key: 'theme',
			label: __( 'Theme', 'show-youtube-subscribers-count' ),
			help: __( 'Dark suits dark backgrounds.', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Default', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Dark', 'show-youtube-subscribers-count' ), value: 'dark' }
			]
		},
		{
			key: 'count',
			label: __( 'Subscriber count', 'show-youtube-subscribers-count' ),
			help: __( 'The count comes from YouTube.', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Show subscriber count', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Hide subscriber count', 'show-youtube-subscribers-count' ), value: 'hidden' }
			]
		}
	];

	/**
	 * What a block attribute resolves to once the site defaults are applied.
	 */
	function resolve( attributes, key ) {
		return attributes[ key ] || siteDefaults[ key ] || 'default';
	}

	/**
	 * The stand-in button. Mirrors ytsub_preview_markup() in PHP, including
	 * its class names, so both are styled by the one stylesheet.
	 */
	function previewButton( attributes ) {
		var layout  = resolve( attributes, 'layout' );
		var theme   = resolve( attributes, 'theme' );
		var count   = resolve( attributes, 'count' );
		var classes = [ 'ytsub-preview' ];

		if ( 'full' === layout ) {
			classes.push( 'is-full' );
		}

		if ( 'dark' === theme ) {
			classes.push( 'is-dark' );
		}

		if ( 'hidden' === count ) {
			classes.push( 'is-count-hidden' );
		}

		return el(
			'span',
			{ className: classes.join( ' ' ), 'aria-hidden': true },
			el( 'span', { className: 'ytsub-preview__avatar' } ),
			el(
				'span',
				{ className: 'ytsub-preview__button' },
				el( 'span', { className: 'ytsub-preview__glyph' } ),
				el(
					'span',
					{ className: 'ytsub-preview__label' },
					'full' === layout
						? __( 'YouTube', 'show-youtube-subscribers-count' )
						: __( 'Subscribe', 'show-youtube-subscribers-count' )
				)
			),
			el( 'span', { className: 'ytsub-preview__count' }, '1.2K' )
		);
	}

	registerBlockType( 'ytsub/subscribe-button', {
		icon: icon,

		edit: function ( props ) {
			var attributes = props.attributes;
			var channel    = attributes.channel || siteDefaults.channel;

			var controls = [
				el( TextControl, {
					key: 'channel',
					__nextHasNoMarginBottom: true,
					label: __( 'Channel ID', 'show-youtube-subscribers-count' ),
					value: attributes.channel,
					placeholder: siteDefaults.channel || 'UCxxxxxxxxxxxxxxxxxxxxxx',
					help: siteDefaults.channel
						? __( 'Leave empty to use the site-wide channel.', 'show-youtube-subscribers-count' )
						: __( 'Leave empty to use the channel set under Settings > YT Sub Counter.', 'show-youtube-subscribers-count' ),
					onChange: function ( value ) {
						props.setAttributes( { channel: value } );
					}
				} )
			];

			fields.forEach( function ( field ) {
				controls.push(
					el( SelectControl, {
						key: field.key,
						__nextHasNoMarginBottom: true,
						label: field.label,
						help: field.help,
						value: attributes[ field.key ],
						options: field.options,
						onChange: function ( value ) {
							var update = {};
							update[ field.key ] = value;
							props.setAttributes( update );
						}
					} )
				);
			} );

			var inspector = el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Settings', 'show-youtube-subscribers-count' ) },
					controls
				)
			);

			// Without a channel the front end renders nothing at all, so say
			// so here rather than showing a button that will never appear.
			if ( ! channel ) {
				return el(
					Fragment,
					null,
					inspector,
					el(
						'div',
						useBlockProps(),
						el(
							Placeholder,
							{
								icon: icon,
								label: __( 'YouTube Subscribe', 'show-youtube-subscribers-count' ),
								instructions: __( 'Add a channel ID to display the subscribe button. Without one, nothing is shown on the front end.', 'show-youtube-subscribers-count' )
							},
							siteDefaults.settingsUrl
								? el(
									Button,
									{ variant: 'primary', href: siteDefaults.settingsUrl, target: '_blank' },
									__( 'Set a channel for the whole site', 'show-youtube-subscribers-count' )
								)
								: null
						)
					)
				);
			}

			return el(
				Fragment,
				null,
				inspector,
				el( 'div', useBlockProps(), previewButton( attributes ) )
			);
		},

		// Rendered by PHP on the front end.
		save: function () {
			return null;
		}
	} );
} )( window.wp );
