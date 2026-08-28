/**
 * Editor UI for the YouTube Subscribe block.
 *
 * Written against the wp.* globals so the plugin needs no build step.
 *
 * The block is rendered on the server by ytsub_block_render(). The editor
 * shows a placeholder rather than the real button, because Google's
 * platform.js is not loaded in the editor and would leave an empty box.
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
	var ExternalLink      = wp.components.ExternalLink;

	// Site-wide settings, so the placeholder can show what an empty field
	// will fall back to. Set by wp_localize_script().
	var siteDefaults = window.ytsubBlockDefaults || {
		channel: '',
		layout: '',
		theme: '',
		count: '',
		settingsUrl: ''
	};

	// An empty value means "inherit the site setting". That has to be
	// distinct from the literal value "default", which is one of YouTube's
	// own layout/theme/count options.
	var inherit = { label: __( 'Use site default', 'show-youtube-subscribers-count' ), value: '' };

	var fields = [
		{
			key: 'layout',
			label: __( 'Layout', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Default', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Full', 'show-youtube-subscribers-count' ), value: 'full' }
			]
		},
		{
			key: 'theme',
			label: __( 'Theme', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Default', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Dark', 'show-youtube-subscribers-count' ), value: 'dark' }
			]
		},
		{
			key: 'count',
			label: __( 'Subscriber count', 'show-youtube-subscribers-count' ),
			options: [
				inherit,
				{ label: __( 'Show subscriber count', 'show-youtube-subscribers-count' ), value: 'default' },
				{ label: __( 'Hide subscriber count', 'show-youtube-subscribers-count' ), value: 'hidden' }
			]
		}
	];

	registerBlockType( 'ytsub/subscribe-button', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var channel    = attributes.channel || siteDefaults.channel;
			var usingSite  = ! attributes.channel && !! siteDefaults.channel;

			var controls = [
				el( TextControl, {
					key: 'channel',
					label: __( 'Channel ID', 'show-youtube-subscribers-count' ),
					value: attributes.channel,
					placeholder: siteDefaults.channel || 'UCxxxxxxxxxxxxxxxxxxxxxx',
					help: __( 'Leave empty to use the channel set under Settings > YT Sub Counter.', 'show-youtube-subscribers-count' ),
					onChange: function ( value ) {
						props.setAttributes( { channel: value } );
					}
				} )
			];

			fields.forEach( function ( field ) {
				controls.push(
					el( SelectControl, {
						key: field.key,
						label: field.label,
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

			var body;

			if ( channel ) {
				body = el(
					'p',
					null,
					usingSite
						? __( 'Using the site-wide channel: ', 'show-youtube-subscribers-count' ) + channel
						: __( 'Channel: ', 'show-youtube-subscribers-count' ) + channel
				);
			} else {
				body = el(
					Fragment,
					null,
					el( 'p', null, __( 'No channel set, so nothing will be displayed. Add a Channel ID in the block settings, or set one for the whole site.', 'show-youtube-subscribers-count' ) ),
					siteDefaults.settingsUrl
						? el( ExternalLink, { href: siteDefaults.settingsUrl }, __( 'Open YT Sub Counter settings', 'show-youtube-subscribers-count' ) )
						: null
				);
			}

			return el(
				Fragment,
				null,
				el( InspectorControls, null,
					el( PanelBody, { title: __( 'Subscribe button', 'show-youtube-subscribers-count' ) }, controls )
				),
				el( 'div', useBlockProps(),
					el(
						Placeholder,
						{
							icon: 'video-alt3',
							label: __( 'YouTube Subscribe', 'show-youtube-subscribers-count' ),
							instructions: __( 'The live subscribe button appears on the front end.', 'show-youtube-subscribers-count' )
						},
						body
					)
				)
			);
		},

		// Rendered by PHP on the front end.
		save: function () {
			return null;
		}
	} );
} )( window.wp );
