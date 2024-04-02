/* WordPress */
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';

/* Atrc */
import { AtrcWrap, AtrcHeader, AtrcText, AtrcButton, AtrcLink } from 'atrc';

import { AtrcApis } from 'atrc/packages/data';

/* Internal */
import withPreviewPattern from '../../components/pattern-preview/hoc-preview-pattern';
import PatternThumbnail from '../../components/pattern-thumbnail';
import Pricing from '../../components/pricing';
import PatternsGrid from '../../components/patterns-grid';

const Pattern = ({ onPreviewPatternChange }) => {
	const [pattern, setPattern] = useState(null);
	const [onPreview, setOnPattern] = useState(false);

	async function fetchApi(params) {
		const item = await AtrcApis.doApi({
			key: 'pwpGbp',
			type: 'getItem',
			rowId: window.patternsStoreData.currentPattternId,
		});
		setPattern(item);
	}

	useEffect(() => {
		if (!window.patternsStoreData.currentPattternId) {
			return;
		}
		fetchApi();
	}, [window.patternsStoreData.currentPattternId]);

	if (null === pattern) {
		return null;
	}

	return (
		<AtrcWrap className='at-ctnr'>
			<AtrcHeader className='patterns-store-pattern-header'>
				<AtrcText
					tag='h1'
					className='patterns-store-title'>
					{decodeEntities(pattern.title.rendered)}
				</AtrcText>
			</AtrcHeader>
			<PatternThumbnail pattern={pattern} />
			<AtrcButton
				className='patterns-store-preview'
				onClick={() => onPreviewPatternChange(pattern)}>
				{__('Preview', 'patterns-store')}
			</AtrcButton>
			{'pattern' === pattern['product-type'] && pattern['pattern-kit'] ? (
				<AtrcLink
					className='patterns-store-pattern-link'
					href={pattern['pattern-kit'].link}>
					{__('View pattern kit', 'patterns-store')}
				</AtrcLink>
			) : null}
			<Pricing id={pattern.id} />

			{'pattern-kit' === pattern['product-type'] && pattern.patterns ? (
				<PatternsGrid
					patterns={pattern.patterns}
					onPreviewPatternChange={onPreviewPatternChange}
				/>
			) : null}
		</AtrcWrap>
	);
};

export default withPreviewPattern(Pattern);
