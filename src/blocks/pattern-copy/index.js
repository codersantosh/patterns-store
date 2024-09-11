/* WordPress */
import { registerBlockType } from '@wordpress/blocks';

/* Core blocks addons/modifications */
import '../../utils/core-blocks-variations.js';

/* Patterns relations query */
import '../../utils/core-blocks-extra-options';
import '../../utils/block-css.js';

/* Internal */
import metadata from './block.json';
import Edit from './edit';
import Save from './save';

registerBlockType(metadata.name, {
    edit: Edit,
    save: Save,
});
