/* WordPress */
import { __ } from '@wordpress/i18n';
import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep, map } from 'lodash';

import { BsX } from 'react-icons/bs';

/*Atrc*/
import {
	AtrcIcon,
	AtrcText,
	AtrcSpinner,
	AtrcVideo,
	AtrcWrap,
	AtrcTitleTemplate2,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcControlText,
	AtrcControlSelect,
	AtrcRepeater,
	AtrcRepeaterGroupAdd,
	AtrcRepeaterGroup,
} from 'atrc';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';

import {
	getAddedByKeyLevel4,
	getDeletedByKeyLevel5,
	getUpdatedByKeyLevel2,
	getUpdatedByKeyLevel4,
	getUpdatedByKeyLevel5,
} from '../utils';

/*Local*/

const getLabelByRedurrindId = (id) => {
	if ('day' === id) {
		return __('Daily', 'patterns-store');
	}
	if ('week' === id) {
		return __('Weekly', 'patterns-store');
	}
	if ('month' === id) {
		return __('Monthly', 'patterns-store');
	}
	if ('quarter' === id) {
		return __('Quarterly', 'patterns-store');
	}
	if ('semi-year' === id) {
		return __('Semi-Yearly', 'patterns-store');
	}
	if ('year' === id) {
		return __('Yearly', 'patterns-store');
	}
	if ('lifetime' === id) {
		return __('Lifetime', 'patterns-store');
	}
	return null;
};
const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { pricing = {} } = dbSettings;

	const { license = [], recurring = {} } = pricing;

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelect
					label={__('Recurring tabs', 'patterns-store')}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={recurring.tabs || []}
					isMulti={true}
					multiValType='array'
					options={[
						{
							value: 'day',
							label: __('Daily', 'patterns-store'),
						},
						{
							value: 'week',
							label: __('Weekly', 'patterns-store'),
						},
						{
							value: 'month',
							label: __('Monthly', 'patterns-store'),
						},
						{
							value: 'quarter',
							label: __('Quarterly', 'patterns-store'),
						},
						{
							value: 'semi-year',
							label: __('Semi-Yearly', 'patterns-store'),
						},
						{
							value: 'year',
							label: __('Yearly', 'patterns-store'),
						},
						{
							value: 'lifetime',
							label: __('Lifetime', 'patterns-store'),
						},
					]}
					onChange={(newVal) => {
						const updatedSettings = getUpdatedByKeyLevel2({
							settings: pricing,
							key1: 'recurring',
							key2: 'tabs',
							val2: newVal,
						});
						const newTabs = updatedSettings.recurring.tabs;
						const details = [];
						if (newTabs) {
							newTabs.forEach((newTab) => {
								details.push({
									label: '',
									id: newTab,
									desc: [],
								});
							});
						}
						updatedSettings.recurring.details = details;
						dbUpdateSetting('pricing', updatedSettings);
					}}
				/>
			</AtrcPanelRow>
			{recurring.details &&
				map(recurring.details, (group, groupIndex) => {
					const panelTitle = getLabelByRedurrindId(group.id);

					if (panelTitle) {
						return (
							<AtrcPanelRow className={classNames('at-m')}>
								<AtrcPanelBody
									className={classNames(AtrcPrefix('m-0'))}
									title={panelTitle}
									initialOpen={false}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcControlText
											label={__('Filter label', 'patterns-store')}
											value={group.filterLabel}
											onChange={(newVal) => {
												const updatedSettings = getUpdatedByKeyLevel4({
													settings: pricing,
													key1: 'recurring',
													key2: 'details',
													key3: groupIndex,
													key4: 'filterLabel',
													val4: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									</AtrcPanelRow>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcControlText
											label={__('Filter description', 'patterns-store')}
											value={group.filterDesc}
											onChange={(newVal) => {
												const updatedSettings = getUpdatedByKeyLevel4({
													settings: pricing,
													key1: 'recurring',
													key2: 'details',
													key3: groupIndex,
													key4: 'filterDesc',
													val4: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									</AtrcPanelRow>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcRepeater
											label={__('Recurring descriptions', 'patterns-store')}
											groups={() =>
												map(group.desc, (item, itemIndex) => (
													<AtrcRepeaterGroup
														key={itemIndex}
														groupIndex={itemIndex}
														deleteGroup={(itmIndex) => {
															const updatedSettings = getDeletedByKeyLevel5({
																settings: pricing,
																key1: 'recurring',
																key2: 'details',
																key3: groupIndex,
																key4: 'desc',
																key5: itemIndex,
															});
															dbUpdateSetting('pricing', updatedSettings);
														}}
														groupTitle={sprintf(
															// translators: %s: placeholder for idx
															__('Item %d', 'patterns-store'),
															itemIndex + 1
														)}
														deleteTitle={__('Remove item', 'patterns-store')}>
														<AtrcPanelRow className={classNames('at-m')}>
															<AtrcControlText
																label={__('Item description', 'patterns-store')}
																value={item}
																onChange={(newVal) => {
																	const updatedSettings = getUpdatedByKeyLevel5(
																		{
																			settings: pricing,
																			key1: 'recurring',
																			key2: 'details',
																			key3: groupIndex,
																			key4: 'desc',
																			key5: itemIndex,
																			val5: newVal,
																		}
																	);
																	dbUpdateSetting('pricing', updatedSettings);
																}}
															/>
														</AtrcPanelRow>
													</AtrcRepeaterGroup>
												))
											}
											addGroup={() => (
												<AtrcRepeaterGroupAdd
													addGroup={() => {
														const addedSettings = getAddedByKeyLevel4({
															settings: pricing,
															key1: 'recurring',
															key2: 'details',
															key3: groupIndex,
															key4: 'desc',
															val4: '',
														});
														dbUpdateSetting('pricing', addedSettings);
													}}
													tooltipText={__('Add item', 'patterns-store')}
													label={__('Add item', 'patterns-store')}
												/>
											)}
										/>
									</AtrcPanelRow>
								</AtrcPanelBody>
							</AtrcPanelRow>
						);
					}
					return null;
				})}
		</>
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
				<AtrcTitleTemplate2
					variant='docs'
					title={__('Documentation', 'patterns-store')}
					btnProps={{
						onClick: () => {
							const localStorageClone = cloneDeep(lsSettings);
							localStorageClone.mnDocs1 = !localStorageClone.mnDocs1;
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
							'What is the "Coming Soon (Maintenance) mode"?',
							'patterns-store'
						)}
						initialOpen={true}>
						<AtrcText
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								'"Coming Soon (Maintenance) mode" is a feature that allows you to create a temporary maintenance page for your website while you work on updates or changes. This page is displayed to visitors when they try to access your website, letting them know that your website is temporarily unavailable.',
								'patterns-store'
							)}
						</AtrcText>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'Who can access the site during maintenance mode?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcText
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								"By default, only logged-in users with administrative privileges can access the site during maintenance mode. This is to ensure that visitors to your website don't see an unfinished or broken version of your site. However, you can customize this behaviour and allow all logged-in users.",
								'patterns-store'
							)}
						</AtrcText>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'What content is displayed during maintenance mode?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcText
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								'During maintenance mode, the content displayed on your website is determined by the maintenance page that you have selected. You can choose to display a simple message informing visitors that your website is currently undergoing maintenance, or you can add more detailed information about the updates or changes that you are making. You can also add your logo, branding, and other design elements to the maintenance page to make it more visually appealing.',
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

const Settings = () => {
	const data = useContext(AtrcReduxContextData);
	const { dbIsLoading, dbCanSave, dbSettings, dbSaveSettings, lsSettings } =
		data;

	if (!dbSettings) {
		return null;
	}

	const { mnDocs1 } = lsSettings;

	return (
		<AtrcWireFrameHeaderContentFooter
			wrapProps={{
				className: classNames(AtrcPrefix('bg-white'), 'at-bg-cl'),
			}}
			renderHeader={
				<AtrcTitleTemplate2
					title={__('General settings', 'patterns-store')}
					btnProps={{
						className: classNames(
							AtrcPrefix('btn-spin'),
							'at-flx',
							'at-al-itm-ctr',
							'at-gap'
						),
						onClick: () => dbSaveSettings(dbSettings),
						isPrimary: true,
						disabled: dbIsLoading || !dbCanSave,
						children: (
							<>
								{dbCanSave
									? __('Save settings', 'patterns-store')
									: __('Saved', 'patterns-store')}
								{dbIsLoading ? <AtrcSpinner variant='inline' /> : ''}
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
						wrapProps={{
							tag: 'section',
						}}
						renderContent={
							<>
								<AtrcWireFrameHeaderContentFooter
									renderContent={<MainContent />}
								/>
							</>
						}
						renderSidebar={!mnDocs1 ? <Documentation /> : null}
						contentProps={{
							contentCol: mnDocs1 ? 'at-col-12' : 'at-col-9',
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
	);
};

export default Settings;
