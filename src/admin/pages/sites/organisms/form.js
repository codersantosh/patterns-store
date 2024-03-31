/* WordPress */
import { __ } from '@wordpress/i18n';
import { useMemo, useContext } from '@wordpress/element';
import { arrowDown } from '@wordpress/icons';

/* Library */
import classNames from 'classnames';

import { cloneDeep } from 'lodash';

/*Atrc*/
import {
	AtrcText,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPanelBody,
	AtrcPrefix,
	AtrcPanelRow,
	AtrcControlSelectUser,
	AtrcControlTextarea,
	AtrcFooterTemplate1,
	AtrcButtonSaveTemplate1,
	AtrcTitleTemplate1,
	AtrcHr,
	AtrcControlCheckbox,
	AtrcControlDateTimePicker,
	AtrcControlText,
	AtrcDropdown,
	AtrcMenuGroup,
	AtrcMenuItemsChoice,
	AtrcButton,
} from 'atrc/packages';

/*Inbuilt*/
import { AtrcReduxContextData } from '../../../routes';
import { DocsTitle } from '../../../components/molecules';
/*Local*/
const MainContent = ({ updateItemData, formInput }) => {
	console.log(formInput);
	return (
		<AtrcWireFrameContentSidebar
			wrapProps={{
				tag: 'section',
			}}
			renderContent={
				<>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Site title', 'patterns-store')}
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
						<AtrcControlTextarea
							label={__('Site notes', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={formInput.notes}
							onChange={(newVal) => updateItemData('notes', newVal)}
						/>
					</AtrcPanelRow>

					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Plugin version', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={formInput.plugin_version}
							onChange={(newVal) => updateItemData('plugin_version', newVal)}
						/>
					</AtrcPanelRow>
				</>
			}
			renderSidebar={
				<>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlCheckbox
							label={__('Stick to the top of the sites list', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							checked={formInput.is_sticky}
							onChange={(newVal) =>
								updateItemData('is_sticky', !formInput.is_sticky)
							}
						/>
					</AtrcPanelRow>
					<AtrcHr />
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlDateTimePicker
							label={__('Date', 'patterns-store')}
							date={formInput.created_at}
							onChange={(newVal) => updateItemData('created_at', newVal)}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcText>{__('Status', 'patterns-store')}</AtrcText>
							<AtrcDropdown
								popoverProps={{ placement: 'bottom left' }}
								renderToggle={({ isOpen, onToggle }) => (
									<AtrcButton
										onClick={onToggle}
										hasIcon={true}
										variant='light'>
										{formInput.status || __('Select status', 'patterns-store')}
									</AtrcButton>
								)}
								renderContent={({ onToggle }) => (
									<AtrcMenuGroup
										label={__('Change Status', 'atrc-prefix-atrc')}>
										<AtrcMenuItemsChoice
											choices={[
												{
													value: 'active',
													label: __('Active', 'atrc-prefix-atrc'),
													info: __('Activate the site.', 'atrc-prefix-atrc'),
												},
												{
													value: 'inactive',
													label: __('Inactive', 'atrc-prefix-atrc'),
													info: __('Mark as inactive.', 'atrc-prefix-atrc'),
												},
												{
													value: 'denied',
													label: __('Access denied', 'atrc-prefix-atrc'),
													info: __(
														'Access denied to the site.',
														'atrc-prefix-atrc'
													),
												},
												{
													value: 'flag',
													label: __('Flag', 'atrc-prefix-atrc'),
													info: __('Mark as flagged', 'atrc-prefix-atrc'),
												},
											]}
											icon={arrowDown}
											value=''
											onSelect={(newVal) =>
												updateItemData('status', newVal)
											}></AtrcMenuItemsChoice>
									</AtrcMenuGroup>
								)}
							/>
						</AtrcPanelRow>
					</AtrcPanelRow>
					<AtrcHr />
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlSelectUser
							label={__('Site author', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={formInput.author}
							onChange={(newVal) => updateItemData('author', newVal)}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('IP Address', 'patterns-store')}
							readOnly
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={formInput.ip_address}
						/>
					</AtrcPanelRow>
				</>
			}
			contentProps={{
				contentCol: 'at-col-9',
			}}
			sidebarProps={{
				sidebarCol: 'at-col-3',
			}}
		/>
	);
};

const Documentation = () => {
	const data = useContext(AtrcReduxContextData);

	const { lsSettings, lsSaveSettings } = data;
	return (
		<AtrcWireFrameHeaderContentFooter
			headerRowProps={{
				className: classNames(AtrcPrefix('header-docs'), 'at-m'),
			}}
			renderHeader={
				<DocsTitle
					onClick={() => {
						const localStorageClone = cloneDeep(lsSettings);
						localStorageClone.bmLlDocs1 = !localStorageClone.bmLlDocs1;
						lsSaveSettings(localStorageClone);
					}}
				/>
			}
			renderContent={
				<>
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
		<AtrcWireFrameHeaderContentFooter
			wrapProps={{
				allowContainer: true,
				type: 'fluid',
				className: classNames(AtrcPrefix('bg-white'), 'at-bg-cl'),
			}}
			renderHeader={
				<AtrcTitleTemplate1
					title={
						formInput.id
							? __('Edit custom site', 'patterns-store')
							: __('Add custom site', 'patterns-store')
					}
				/>
			}
			renderContent={
				<AtrcWireFrameContentSidebar
					wrapProps={{
						tag: 'section',
					}}
					renderContent={
						<MainContent
							formInput={formInput}
							updateItemData={updateItemData}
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
			}
			renderFooter={
				<AtrcFooterTemplate1 useDynamicPosition={true}>
					<AtrcButtonSaveTemplate1
						isLoading={isLoading}
						canSave={canSave}
						text={{
							saved: __('Saved', 'patterns-store'),
							save: __('Save site', 'patterns-store'),
						}}
						disabled={isLoading || !canSave}
						onClick={() => {
							if (formInput.id) {
								updateItem(formInput);
							} else {
								insertItem(formInput);
							}
						}}
					/>
				</AtrcFooterTemplate1>
			}
			allowHeaderRow={false}
			allowHeaderCol={false}
			allowContentRow={false}
			allowContentCol={false}
		/>
	);
};
export default Form;
