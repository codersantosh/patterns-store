/* WordPress */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import ServerSideRender from '@wordpress/server-side-render';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';

/* Atrc */
import { AtrcWrap, AtrcControlText } from 'atrc';

/* Internal */
import metadata from './block.json';
import './style.scss';

function Edit({ attributes, setAttributes, name }) {
	const { key } = attributes;
	return (
		<AtrcWrap {...useBlockProps()}>
			<InspectorControls>
				<AtrcControlText
					label={__('Enter filter key', 'patterns-store')}
					help={__(
						'The filter key will appear in the URL parameters. Currently, you can only add filter options through WordPress hooks.',
						'patterns-store'
					)}
					value={key}
					onChange={(newVal) => setAttributes({ key: newVal })}
				/>
			</InspectorControls>
			<ServerSideRender
				block={name}
				attributes={attributes}
				skipBlockSupportAttributes
			/>
		</AtrcWrap>
	);
}

registerBlockType(metadata.name, {
	edit: Edit,
	save: () => null,
});
