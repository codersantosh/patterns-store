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
	AtrcRepeater,
	AtrcRepeaterGroup,
	AtrcRepeaterGroupAdd,
	AtrcControlToggle,
} from 'atrc';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';

import {
	getAddedByKeyLevel1,
	getAddedByKeyLevel3,
	getDeletedByKeyLevel2,
	getDeletedByKeyLevel4,
	getUpdatedByKeyLevel1,
	getUpdatedByKeyLevel3,
	getUpdatedByKeyLevel4,
} from '../utils';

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

const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { pricing = {} } = dbSettings;

	const { onLicense = false, license = [] } = pricing;

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlToggle
					label={__('Enable item activation limit', 'patterns-store')}
					help={__(
						'Activate a limit on the number of activations for variable pricing and enable license options as well.',
						'patterns-store'
					)}
					checked={onLicense}
					onChange={() => {
						const updatedSettings = getUpdatedByKeyLevel1({
							settings: pricing,
							key1: 'onLicense',
							val1: !onLicense,
						});
						dbUpdateSetting('pricing', updatedSettings);
					}}
				/>
			</AtrcPanelRow>
			{onLicense ? (
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('License group', 'patterns-store')}
						groups={() =>
							map(license, (group, groupIndex) => (
								<AtrcRepeaterGroup
									key={groupIndex}
									groupIndex={groupIndex}
									deleteGroup={(itmIndex) => {
										const updatedSettings = getDeletedByKeyLevel2({
											settings: pricing,
											key1: 'license',
											key2: groupIndex,
										});
										dbUpdateSetting('pricing', updatedSettings);
									}}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('License group %d', 'patterns-store'),
										groupIndex + 1
									)}
									deleteTitle={__('Remove license group', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcControlText
											label={__('Filter label', 'patterns-store')}
											value={group.filterLabel}
											onChange={(newVal) => {
												const updatedSettings = getUpdatedByKeyLevel3({
													settings: pricing,
													key1: 'license',
													key2: groupIndex,
													key3: 'filterLabel',
													val3: newVal,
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
												const updatedSettings = getUpdatedByKeyLevel3({
													settings: pricing,
													key1: 'license',
													key2: groupIndex,
													key3: 'filterDesc',
													val3: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									</AtrcPanelRow>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcControlText
											label={__('Activation limit', 'patterns-store')}
											value={group.limit}
											type='number'
											onChange={(newVal) => {
												const updatedSettings = getUpdatedByKeyLevel3({
													settings: pricing,
													key1: 'license',
													key2: groupIndex,
													key3: 'limit',
													val3: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									</AtrcPanelRow>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcRepeater
											label={__('License descriptions', 'patterns-store')}
											groups={() =>
												map(group.desc, (item, itemIndex) => (
													<AtrcRepeaterGroup
														key={itemIndex}
														groupIndex={itemIndex}
														deleteGroup={(itmIndex) => {
															const updatedSettings = getDeletedByKeyLevel4({
																settings: pricing,
																key1: 'license',
																key2: groupIndex,
																key3: 'desc',
																key4: itemIndex,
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
																	const updatedSettings = getUpdatedByKeyLevel4(
																		{
																			settings: pricing,
																			key1: 'license',
																			key2: groupIndex,
																			key3: 'desc',
																			key4: itemIndex,
																			val4: newVal,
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
														const addedSettings = getAddedByKeyLevel3({
															settings: pricing,
															key1: 'license',
															key2: groupIndex,
															key3: 'desc',
															val3: '',
														});
														dbUpdateSetting('pricing', addedSettings);
													}}
													tooltipText={__('Add item', 'patterns-store')}
													label={__('Add item', 'patterns-store')}
												/>
											)}
										/>
									</AtrcPanelRow>
								</AtrcRepeaterGroup>
							))
						}
						addGroup={() => (
							<AtrcRepeaterGroupAdd
								addGroup={() => {
									const addedSettings = getAddedByKeyLevel1({
										settings: pricing,
										key1: 'license',
										val1: {
											limit: 1,
											desc: [],
										},
									});
									dbUpdateSetting('pricing', addedSettings);
								}}
								tooltipText={__('Add license group', 'patterns-store')}
								label={__('Add license group', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			) : null}
		</>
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
