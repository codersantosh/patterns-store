/* WordPress */
import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/*Atrc*/
import {
	AtrcButton,
	AtrcButtonGroup,
	AtrcCheckbox,
	AtrcIcon,
	AtrcLink,
	AtrcTd,
	AtrcTr,
	AtrcWord,
	AtrcTooltip,
	AtrcTemplateImgAndWord,
	AtrcPrefix,
} from 'atrc';

import { BsPencilFill, BsTrash } from 'react-icons/bs';

/*Local*/
const SiteCard = ({
	item,
	setConfirmDelete,
	toggleSelect,
	isEven,
	selectedIds,
}) => {
	const [isChecked, setChecked] = useState(false);
	useEffect(() => {
		if (selectedIds.includes(item.id)) {
			setChecked(true);
		} else {
			setChecked(false);
		}
	}, [selectedIds]);

	return (
		<AtrcTr
			className={classNames(isEven ? 'at-bg-cl' : '', 'at-bdr')}
			isEven={isEven}>
			<AtrcTd className={'at-p'}>
				<AtrcCheckbox
					checked={isChecked}
					onChange={() => toggleSelect(item)}
				/>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcLink
					variant='site'
					type='router-link'
					to={`edit/${item.id}`}>
					<AtrcWord tag='span'>
						{item.title || __('…', 'patterns-store')}
					</AtrcWord>
				</AtrcLink>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcWord tag='span'>{item.url || __('…', 'patterns-store')}</AtrcWord>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcTemplateImgAndWord
					imgProps={{
						src: item['author-details'].img,
					}}
					wordProps={{
						children: item['author-details'].name,
					}}
				/>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcWord tag='span'>
					{item.version || __('…', 'patterns-store')}
				</AtrcWord>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcTooltip text={item['created-details'].date}>
					{item['created-details'].ago}
				</AtrcTooltip>
			</AtrcTd>
			<AtrcTd className={'at-p'}>
				<AtrcButtonGroup className={classNames(AtrcPrefix('m-0'))}>
					<AtrcTooltip text={__('Delete', 'patterns-store')}>
						<AtrcButton
							variant='site'
							className={classNames(
								'at-flx',
								'at-al-itm-ctr',
								'at-jfy-cont-ctr',
								'at-bdr-rad',
								'at-w',
								'at-h'
							)}
							onClick={() => {
								setConfirmDelete({
									ids: [item.id],
									open: true,
								});
							}}>
							<AtrcIcon
								type='bootstrap'
								icon={BsTrash}
							/>
						</AtrcButton>
					</AtrcTooltip>
					<AtrcTooltip text={__('Edit', 'patterns-store')}>
						<AtrcLink
							variant='site'
							type='router-link'
							to={`edit/${item.id}`}>
							<AtrcIcon
								type='bootstrap'
								icon={BsPencilFill}
							/>
						</AtrcLink>
					</AtrcTooltip>
				</AtrcButtonGroup>
			</AtrcTd>
		</AtrcTr>
	);
};

export default SiteCard;
