/* WordPress */
import { registerBlockType } from '@wordpress/blocks';

/* Atrc  */

/* Core blocks addons/modifications */
import './core-blocks-addons';

/* Internal */
import metadata from './block.json';
import Edit from './edit';
import Save from './save';
import './style.scss';

registerBlockType(metadata.name, {
	edit: Edit,
	save: Save,
});
