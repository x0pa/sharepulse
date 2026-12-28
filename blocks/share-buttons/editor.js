(function (blocks, element, blockEditor, components, serverSideRender) {
	var el = element.createElement;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var ServerSideRender = serverSideRender;

	blocks.registerBlockType('sharepulse/share-buttons', {
		edit: function (props) {
			var attrs = props.attributes;
			return el(
				element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Display Settings', initialOpen: true },
						el(SelectControl, {
							label: 'Button Style',
							value: attrs.style,
							options: [
								{ label: 'Default (from settings)', value: '' },
								{ label: 'Rounded', value: 'rounded' },
								{ label: 'Flat (Square)', value: 'flat' },
								{ label: 'Outline', value: 'outline' },
								{ label: 'Pill / Circle', value: 'circle' }
							],
							onChange: function (value) {
								props.setAttributes({ style: value });
							}
						}),
						el(ToggleControl, {
							label: 'Show share counts',
							checked: !!attrs.showCounts,
							onChange: function (value) {
								props.setAttributes({ showCounts: value });
							}
						})
					)
				),
				el(ServerSideRender, {
					block: 'sharepulse/share-buttons',
					attributes: attrs
				})
			);
		},
		save: function () {
			return null;
		}
	});
})(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender
);
