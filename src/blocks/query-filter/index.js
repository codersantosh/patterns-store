/* WordPress */
import { registerBlockType } from '@wordpress/blocks';
import ServerSideRender from '@wordpress/server-side-render';
import { useBlockProps } from '@wordpress/block-editor';

/* Atrc */
import { AtrcWrap } from 'atrc';

/* Internal */
import metadata from './block.json';
import './style.scss';

function Edit({ attributes, name }) {
	return (
		<AtrcWrap {...useBlockProps()}>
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
