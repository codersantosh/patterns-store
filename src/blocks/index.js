/* index.scss */
import './index.scss';

/*Code reference from
 * gutenberg\packages\block-library\src\index.js
 * */
/*Atrc*/
const { AtrcRegisterBlockType } = window.Atrc;

/* Internal dependencies */
import * as a1 from './a1';
import * as a20 from './a20';
import * as a30 from './a30';
import * as a40 from './a40';
import * as a50 from './a50';
import * as a60 from './a60';
import * as a70 from './a70';
import * as a80 from './a80';
import * as i1 from './i1';
import * as s1 from './s1';
import * as s10 from './s10';
import * as s11 from './s11';
import * as s20 from './s20';
import * as m1 from './m1';
import * as m5 from './m5';
import * as m10 from './m10';
import * as m11 from './m11';
import * as m15 from './m15';
import * as m17 from './m17';
import * as m20 from './m20';
import * as m21 from './m21';
import * as m22 from './m22';
import * as m30 from './m30';
import * as m31 from './m31';
import * as m32 from './m32';
import * as m33 from './m33';
import * as m34 from './m34';
import * as m40 from './m40';
import * as m41 from './m41';
import * as m42 from './m42';
import * as m50 from './m50';
import * as m51 from './m51';
import * as m60 from './m60';
import * as m70 from './m70';
import * as m80 from './m80';
import * as m90 from './m90';
import * as q1 from './q1';
import * as q9 from './q9';
import * as q20 from './q20';

/**
 * Function to register an individual block.
 * https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/
 *
 * @param {Object} block The block to be registered.
 *
 */
const registerBlock = (block) => {
	if (!block) {
		return;
	}
	const { metadata, settings } = block;
	AtrcRegisterBlockType(metadata, settings);
};

/**
 * Function to get all the blocks in an array.
 */
export const getBlocks = () => [
	// Common blocks are grouped at the top to prioritize their display
	// in various contexts â€” like the inserter and auto-complete components.
	a1,
	a20,
	a30,
	a40,
	a50,
	a60,
	a70,
	a80,
	i1,
	s1,
	s10,
	s11,
	s20,
	m1,
	m5,
	m10,
	m11,
	m15,
	m17,
	m20,
	m21,
	m22,
	m30,
	m31,
	m32,
	m33,
	m34,
	m40,
	m41,
	m42,
	m50,
	m51,
	m60,
	m70,
	m80,
	m90,
	q1,
	q9,
	q20,
];

/**
 * Function to register blocks provided by the PLUGIN.
 *
 * @param {Array} blocks An optional array of the core blocks being registered.
 *
 */
export const registerBlocks = (blocks = getBlocks()) => {
	blocks.forEach(registerBlock);
};
