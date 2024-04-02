/* WordPress */
import { __, sprintf } from '@wordpress/i18n';
import { decodeEntities } from '@wordpress/html-entities';

/* Atrc */
import {
	AtrcText,
	AtrcLink,
	AtrcHr,
	AtrcButton,
	AtrcWrap,
	AtrcImg,
} from 'atrc';

/* Inbuilt */
import PatternThumbnail from '../pattern-thumbnail';
import Pricing from '../pricing';

const SubTitle = ({ pattern }) => {
	if ('pattern-kit' === pattern['product-type']) {
		return (
			<AtrcText tag='span'>
				{sprintf(
					__('%d patterns', 'patterns-store'),
					(pattern.patterns && pattern.patterns.length) || 0
				)}
			</AtrcText>
		);
	}
	return (
		<AtrcText tag='span'>
			{sprintf(
				__('in %s', 'patterns-store'),
				pattern['pattern-kit'] && pattern['pattern-kit'].title.rendered
			)}
		</AtrcText>
	);
};

function Pattern({
	className = 'at-col-4',
	pattern,
	onPreviewPatternChange,
	showThumbnail = true,
	showAuthor = true,
	showPrice = true,
	showTitle = true,
	showSubTitle = true,
	showPreview = true,
	showPurchase = true,
	showCopyOrMessage = true,
	showGuide = true,
	target = null,
}) {
	return (
		<AtrcWrap className={className}>
			<PatternThumbnail
				pattern={pattern}
				showPrice={showPrice}
				showThumbnail={showThumbnail}
				showCopyOrMessage={showCopyOrMessage}
				showGuide={showGuide}
				target={target}
			/>

			{showTitle && (
				<AtrcText tag='h2'>
					<AtrcLink
						href={pattern.link}
						target={target}>
						{decodeEntities(pattern.title.rendered)}
					</AtrcLink>
				</AtrcText>
			)}
			{showSubTitle && <SubTitle pattern={pattern} />}
			{showAuthor && pattern.author_meta ? (
				<AtrcLink
					href={pattern.author_meta.url}
					className='patterns-store-author-avatar'
					target={target}>
					<AtrcImg
						alt={pattern.author_meta.name}
						src={pattern.author_meta.avatar}
					/>
					{pattern.author_meta.name}
				</AtrcLink>
			) : null}

			<AtrcHr />
			{onPreviewPatternChange ? (
				<AtrcButton
					className='patterns-store-preview'
					onClick={() => onPreviewPatternChange(pattern)}>
					{__('Preview', 'patterns-store')}
				</AtrcButton>
			) : null}

			{showPurchase && <Pricing id={pattern.id} />}
		</AtrcWrap>
	);
}
export default Pattern;
