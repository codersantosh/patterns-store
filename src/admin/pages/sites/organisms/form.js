/* WordPress */
import { __ } from '@wordpress/i18n';
import { useMemo, useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep } from 'lodash';

import { BsX } from 'react-icons/bs';

/*Atrc*/
import {
	AtrcWrap,
	AtrcText,
	AtrcControlText,
	AtrcSpinner,
	AtrcIcon,
	AtrcVideo,
	AtrcTitleTemplate2,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPanelBody,
	AtrcPrefix,
	AtrcPanelRow,
	AtrcControlSelectUser,
} from 'atrc';

/*Inbuilt*/
import { AtrcReduxContextData } from '../../../routes';

/*Local*/
const Documentation = () => {
	const data = useContext(AtrcReduxContextData);

	const { lsSettings, lsSaveSettings } = data;
	return (
		<AtrcWireFrameHeaderContentFooter
			headerRowProps={{
				className: classNames(AtrcPrefix('header-docs'), 'at-m'),
			}}
			renderHeader={
				<AtrcTitleTemplate2
					variant='docs'
					title={__('Documentation', 'patterns-store')}
					btnProps={{
						onClick: () => {
							const localStorageClone = cloneDeep(lsSettings);
							localStorageClone.siteEditDocs1 =
								!localStorageClone.siteEditDocs1;
							lsSaveSettings(localStorageClone);
						},

						children: (
							<>
								<AtrcIcon
									type='bootstrap'
									icon={BsX}
								/>
							</>
						),
					}}
				/>
			}
			renderContent={
				<>
					<AtrcVideo
						url='https://www.youtube.com/watch?v=bGMi7L78hVk'
						width='100%'
						className={classNames('at-m')}
					/>
					<AtrcPanelBody
						className={classNames(AtrcPrefix('m-0'))}
						title={__(
							'What factors should be considered when adding custom sites to a website?',
							'patterns-store'
						)}
						initialOpen={true}>
						<AtrcText
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								"When adding custom sites to a website, several factors should be considered. First, it's important to only select the necessary sites to convey meaning or enhance the visual appeal of your website, as loading too many sites can slow down your website's performance. Second, you should consider the format of the sites, the site should be SVG files, and ensure that they are optimized for web use.",
								'patterns-store'
							)}
						</AtrcText>
					</AtrcPanelBody>
				</>
			}
			allowHeaderRow={false}
			allowHeaderCol={false}
			allowContentRow={false}
			allowContentCol={false}
		/>
	);
};

/*Local*/
const Form = (props) => {
	const { updateItemData, item, insertItem, updateItem, isLoading, canSave } =
		props;

	const formInput = useMemo(() => {
		if (item) {
			return item;
		}
		return {};
	}, [item]);

	/* local storage */
	const data = useContext(AtrcReduxContextData);
	const { lsSettings } = data;

	const { siteEditDocs1 } = lsSettings;
	return (
		<AtrcWrap className={classNames('at-ctnr-fld')}>
			<AtrcWireFrameHeaderContentFooter
				wrapProps={{
					className: classNames(AtrcPrefix('bg-white'), 'at-bg-cl'),
				}}
				renderHeader={
					<AtrcTitleTemplate2
						title={
							formInput.id
								? __('Edit custom site', 'patterns-store')
								: __('Add custom site', 'patterns-store')
						}
						btnProps={{
							className: classNames(
								AtrcPrefix('btn-spin'),
								'at-flx',
								'at-al-itm-ctr',
								'at-gap'
							),
							onClick: () => {
								if (formInput.id) {
									updateItem(formInput);
								} else {
									insertItem(formInput);
								}
							},
							isPrimary: true,
							disabled: isLoading || !canSave,
							children: (
								<>
									{canSave
										? __('Save site', 'patterns-store')
										: __('Saved', 'patterns-store')}
									{isLoading ? <AtrcSpinner variant='inline' /> : ''}
								</>
							),
						}}
					/>
				}
				renderContent={
					<AtrcWrap
						tag='section'
						className={classNames('at-p', AtrcPrefix('form'))}>
						<AtrcWireFrameContentSidebar
							renderContent={
								<AtrcWireFrameHeaderContentFooter
									renderContent={
										<>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcControlText
													label={__('Site name', 'patterns-store')}
													wrapProps={{
														className: 'at-flx-grw-1',
													}}
													value={formInput.title}
													onChange={(newVal) => updateItemData('title', newVal)}
												/>
											</AtrcPanelRow>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcControlText
													label={__('Site URL', 'patterns-store')}
													wrapProps={{
														className: 'at-flx-grw-1',
													}}
													value={formInput.url}
													onChange={(newVal) => updateItemData('url', newVal)}
												/>
											</AtrcPanelRow>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcControlSelectUser
													label={__('Site author user', 'patterns-store')}
													wrapProps={{
														className: 'at-flx-grw-1',
													}}
													value={formInput.author}
													onChange={(newVal) =>
														updateItemData('author', newVal)
													}
												/>
											</AtrcPanelRow>
										</>
									}
								/>
							}
							renderSidebar={!siteEditDocs1 ? <Documentation /> : null}
							contentProps={{
								contentCol: siteEditDocs1 ? 'at-col-12' : 'at-col-9',
							}}
							sidebarProps={{
								sidebarCol: 'at-col-3',
							}}
						/>
					</AtrcWrap>
				}
				allowHeaderRow={false}
				allowHeaderCol={false}
				allowContentRow={false}
				allowContentCol={false}
			/>
		</AtrcWrap>
	);
};
export default Form;
