(function (wp) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	wp.blocks.registerBlockType('kelvarion/quote-calculator', {
		edit: function (props) {
			var attributes = props.attributes;
			var set = function (key) {
				return function (value) {
					var change = {};
					change[key] = value;
					props.setAttributes(change);
				};
			};
			return el(
				'div',
				wp.blockEditor.useBlockProps(),
				el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: __('Calculator', 'kelvarion-contractor-quote-block-lite') },
						el(wp.components.SelectControl, {
							label: __('Trade', 'kelvarion-contractor-quote-block-lite'),
							value: attributes.trade,
							options: window.kqbliteTrades || [],
							onChange: set('trade'),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						}),
						el(wp.components.TextControl, {
							label: __('Heading (optional)', 'kelvarion-contractor-quote-block-lite'),
							value: attributes.title,
							onChange: set('title'),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						})
					)
				),
				el(
					wp.components.Disabled,
					null,
					el(wp.serverSideRender, { block: 'kelvarion/quote-calculator', attributes: attributes })
				)
			);
		},
		save: function () {
			return null;
		},
	});
})(window.wp);
