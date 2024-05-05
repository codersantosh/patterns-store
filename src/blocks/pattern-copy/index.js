/* WordPress */
import { registerBlockType } from '@wordpress/blocks';

/* Internal */
import Edit from '../../utils/dynamic-edit';
import metadata from './block.json';
import './style.scss';

registerBlockType(metadata.name, {
	edit: Edit,
	save: () => null,
});
