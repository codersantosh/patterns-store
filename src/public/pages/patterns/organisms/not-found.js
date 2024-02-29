/* WordPress */
import { __ } from '@wordpress/i18n';

/* Atrc */
import { AtrcWrap, AtrcText, AtrcPrefix } from 'atrc';
import classNames from 'classnames';

/* Local */
function EmptyResult() {
	return (
		<AtrcWrap className={classNames(AtrcPrefix('404'))}>
			<AtrcWrap className='at-ctnr'>
				<AtrcWrap
					className={classNames(
						'at-flx',
						'at-flx-col',
						'at-jfy-cont-ctr',
						'at-al-itm-ctr',
						AtrcPrefix('404-cont')
					)}>
					<AtrcText
						tag='h3'
						className={classNames(AtrcPrefix('m-0'))}>
						{__('No results found', 'patterns-store')}
					</AtrcText>

					<AtrcText tag='h2'>
						{__(
							"We can't seem to find the item you're looking for",
							'patterns-store'
						)}
					</AtrcText>
				</AtrcWrap>
			</AtrcWrap>
		</AtrcWrap>
	);
}

export default EmptyResult;
