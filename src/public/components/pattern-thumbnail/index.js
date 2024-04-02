/* WordPress */
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

/* Library */
import classNames from 'classnames';

/* Atrc */
import { AtrcImg, AtrcLink, AtrcText, AtrcWrap } from 'atrc';

/* Inbuilt */
import PatternCopyOrMessage from '../pattern-copy-or-message';

/* Local */
function PatternThumbnail(props) {
	const {
		pattern,
		showPrice = true,
		showThumbnail = true,
		showGuide = true,
		showCopyOrMessage = true,
		target = null,
	} = props;

	const style = {
		display: 'block',
	};

	return (
		<AtrcWrap className='patterns-store-frame'>
			{showPrice && (
				<AtrcText
					className={classNames(
						'patterns-store-pricing',
						pattern && pattern.price
							? 'patterns-store-pro'
							: 'patterns-store-free'
					)}
					tag='span'>
					{pattern && pattern.price
						? pattern.price
						: __('Free', 'patterns-store')}
				</AtrcText>
			)}

			{showThumbnail && (
				<AtrcLink
					href={pattern.link}
					rel='bookmark'
					style={style}
					target={target}>
					<AtrcText
						tag='span'
						className='screen-reader-text'>
						{decodeEntities(pattern.title.rendered)}
					</AtrcText>
					<AtrcImg
						src={pattern.featured_images.full.url}
						alt={decodeEntities(pattern.title.rendered)}
					/>
				</AtrcLink>
			)}

			{showCopyOrMessage && (
				<PatternCopyOrMessage
					pattern={pattern}
					showGuide={showGuide}
				/>
			)}
		</AtrcWrap>
	);
}

export default PatternThumbnail;
