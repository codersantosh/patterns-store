/* WordPress */
import { __ } from '@wordpress/i18n';
import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep, map } from 'lodash';

/*Atrc*/
import {
	AtrcIcon,
	AtrcWord,
	AtrcSpinner,
	AtrcVideo,
	AtrcWrap,
	AtrcHeaderTitleButton,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcRepeater,
	AtrcRepeaterGroup,
	AtrcToggle,
	AtrcText,
	AtrcRepeaterGroupAdd,
	AtrcControlSelectPost,
	AtrcSelect,
} from 'atrc';

import {
	AtrcControlIconPicker,
	AtrcIconPickerDefaultIcons,
} from 'atrc/packages';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import {
	getAddedByKeyLevel1,
	getDeletedByKeyLevel2,
	getUpdatedByKeyLevel1,
	getUpdatedByKeyLevel2,
	getUpdatedByKeyLevel3,
} from '../../pricing/utils';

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
				<AtrcHeaderTitleButton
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
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								'"Coming Soon (Maintenance) mode" is a feature that allows you to create a temporary maintenance page for your website while you work on updates or changes. This page is displayed to visitors when they try to access your website, letting them know that your website is temporarily unavailable.',
								'patterns-store'
							)}
						</AtrcWord>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'Who can access the site during maintenance mode?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								"By default, only logged-in users with administrative privileges can access the site during maintenance mode. This is to ensure that visitors to your website don't see an unfinished or broken version of your site. However, you can customize this behaviour and allow all logged-in users.",
								'patterns-store'
							)}
						</AtrcWord>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'What content is displayed during maintenance mode?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								'During maintenance mode, the content displayed on your website is determined by the maintenance page that you have selected. You can choose to display a simple message informing visitors that your website is currently undergoing maintenance, or you can add more detailed information about the updates or changes that you are making. You can also add your logo, branding, and other design elements to the maintenance page to make it more visually appealing.',
								'patterns-store'
							)}
						</AtrcWord>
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

	const { dashboard = {} } = dbSettings;
	const {
		onAvatar = false,
		menuHeading = '',
		socialHeading = '',
		pages = [],
		logout = {},
		social = [],
	} = dashboard;

	const updateSettingKey = (key, val) => {
		const settingCloned = cloneDeep(dashboard);
		settingCloned[key] = val;
		dbUpdateSetting('dashboard', settingCloned);
	};

	return (
		<>
			<AtrcPanelBody
				title={__('Menu header', 'patterns-store')}
				initialOpen={true}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcToggle
						label={__('Enable avatar', 'patterns-store')}
						checked={onAvatar}
						onChange={() => {
							const updatedSettings = getUpdatedByKeyLevel1({
								settings: dashboard,
								key1: 'onAvatar',
								val1: !onAvatar,
							});
							dbUpdateSetting('dashboard', updatedSettings);
						}}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Menu heading', 'patterns-store')}
						value={menuHeading}
						onChange={(newVal) => {
							const updatedSettings = getUpdatedByKeyLevel1({
								settings: dashboard,
								key1: 'menuHeading',
								val1: newVal,
							});
							dbUpdateSetting('dashboard', updatedSettings);
						}}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>

			<AtrcPanelBody
				title={__('Menus & pages', 'patterns-store')}
				initialOpen={true}>
				<AtrcRepeater
					label={__('Menus & pages', 'patterns-store')}
					groups={() =>
						map(pages, (item, itemIndex) => (
							<AtrcRepeaterGroup
								key={itemIndex}
								groupIndex={itemIndex}
								deleteGroup={(itmIndex) => {
									const updatedSettings = getDeletedByKeyLevel2({
										settings: dashboard,
										key1: 'pages',
										key2: itemIndex,
									});
									dbUpdateSetting('dashboard', updatedSettings);
								}}
								groupTitle={sprintf(
									// translators: %s: placeholder for idx
									__('Item %d', 'patterns-store'),
									itemIndex + 1
								)}
								deleteTitle={__('Remove item', 'patterns-store')}>
								<AtrcPanelRow className={classNames('at-m')}>
									<AtrcToggle
										label={__('Enable menu', 'patterns-store')}
										checked={item.on}
										onChange={() => {
											const updatedSettings = getUpdatedByKeyLevel3({
												settings: dashboard,
												key1: 'pages',
												key2: itemIndex,
												key3: 'on',
												val3: !item.on,
											});
											dbUpdateSetting('dashboard', updatedSettings);
										}}
									/>
								</AtrcPanelRow>
								{item.on ? (
									<>
										<AtrcPanelRow className={classNames('at-m')}>
											<AtrcText
												label={__('Menu label', 'patterns-store')}
												value={item.menu}
												onChange={(newVal) => {
													const updatedSettings = getUpdatedByKeyLevel3({
														settings: dashboard,
														key1: 'pages',
														key2: itemIndex,
														key3: 'menu',
														val3: newVal,
													});
													dbUpdateSetting('dashboard', updatedSettings);
												}}
											/>
										</AtrcPanelRow>
										<AtrcPanelRow className={classNames('at-m')}>
											<AtrcText
												label={__('Page title', 'patterns-store')}
												value={item.title}
												onChange={(newVal) => {
													const updatedSettings = getUpdatedByKeyLevel3({
														settings: dashboard,
														key1: 'pages',
														key2: itemIndex,
														key3: 'title',
														val3: newVal,
													});
													dbUpdateSetting('dashboard', updatedSettings);
												}}
											/>
										</AtrcPanelRow>
										<AtrcPanelRow className={classNames('at-m')}>
											<AtrcText
												label={__('Menu slug', 'patterns-store')}
												value={item.slug}
												onChange={(newVal) => {
													const updatedSettings = getUpdatedByKeyLevel3({
														settings: dashboard,
														key1: 'pages',
														key2: itemIndex,
														key3: 'slug',
														val3: newVal,
													});
													dbUpdateSetting('dashboard', updatedSettings);
												}}
											/>
										</AtrcPanelRow>
										<AtrcPanelRow className={classNames('at-m')}>
											<AtrcControlSelectPost
												label={__('Select page', 'patterns-store')}
												wrapProps={{
													className: 'at-flx-grw-1',
												}}
												value={item.typeId}
												onChange={(newVal) => {
													const updatedSettings = getUpdatedByKeyLevel3({
														settings: dashboard,
														key1: 'pages',
														key2: itemIndex,
														key3: 'typeId',
														val3: newVal,
													});
													dbUpdateSetting('dashboard', updatedSettings);
												}}
												postType='page'
											/>
										</AtrcPanelRow>
									</>
								) : null}
							</AtrcRepeaterGroup>
						))
					}
					addGroup={() => (
						<AtrcRepeaterGroupAdd
							addGroup={() => {
								const addedSettings = getAddedByKeyLevel1({
									settings: dashboard,
									key1: 'pages',
									val1: {
										on: true,
										menu: '',
										title: '',
										slug: '',
										typeId: 0,
									},
								});
								dbUpdateSetting('dashboard', addedSettings);
							}}
							tooltipText={__('Add item', 'patterns-store')}
							label={__('Add item', 'patterns-store')}
						/>
					)}
				/>
			</AtrcPanelBody>
			<AtrcPanelBody
				title={__('Logout menu item', 'patterns-store')}
				initialOpen={true}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcToggle
						label={__('Add logout on menu', 'patterns-store')}
						checked={logout.on}
						onChange={() => {
							const updatedSettings = getUpdatedByKeyLevel2({
								settings: dashboard,
								key1: 'logout',
								key2: 'on',
								val2: !logout.on,
							});
							dbUpdateSetting('dashboard', updatedSettings);
						}}
					/>
				</AtrcPanelRow>
				{logout.on ? (
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcText
							label={__('Menu heading', 'patterns-store')}
							value={logout.menu}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel1({
									settings: dashboard,
									key1: 'logout',
									key2: 'menu',
									val2: newVal,
								});
								dbUpdateSetting('dashboard', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
				) : null}
			</AtrcPanelBody>
			<AtrcPanelBody
				title={__('Social icons', 'patterns-store')}
				initialOpen={true}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Menu heading', 'patterns-store')}
						value={socialHeading}
						onChange={(newVal) => {
							const updatedSettings = getUpdatedByKeyLevel1({
								settings: dashboard,
								key1: 'socialHeading',
								val1: newVal,
							});
							dbUpdateSetting('dashboard', updatedSettings);
						}}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('Social icons', 'patterns-store')}
						groups={() =>
							map(social, (item, itemIndex) => (
								<AtrcRepeaterGroup
									key={itemIndex}
									groupIndex={itemIndex}
									deleteGroup={(itmIndex) => {
										const updatedSettings = getDeletedByKeyLevel2({
											settings: dashboard,
											key1: 'social',
											key2: itemIndex,
										});
										dbUpdateSetting('dashboard', updatedSettings);
									}}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('Item %d', 'patterns-store'),
										itemIndex + 1
									)}
									deleteTitle={__('Remove item', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcToggle
											label={__('Enable menu', 'patterns-store')}
											checked={item.on}
											onChange={() => {
												const updatedSettings = getUpdatedByKeyLevel3({
													settings: dashboard,
													key1: 'social',
													key2: itemIndex,
													key3: 'on',
													val3: !item.on,
												});
												dbUpdateSetting('dashboard', updatedSettings);
											}}
										/>
									</AtrcPanelRow>
									{item.on ? (
										<>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcControlIconPicker
													label={__('Select icon', 'patterns-store')}
													options={AtrcIconPickerDefaultIcons()}
													value={item.icon}
													modalProps={{
														title: __('Icons', 'patterns-store'),
													}}
													onChange={(newVal) => {
														const updatedSettings = getUpdatedByKeyLevel3({
															settings: dashboard,
															key1: 'social',
															key2: itemIndex,
															key3: 'icon',
															val3: newVal,
														});
														dbUpdateSetting('dashboard', updatedSettings);
													}}
													closeOnIconSelect={true}
												/>
											</AtrcPanelRow>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcText
													label={__('Link full url', 'patterns-store')}
													value={item.link}
													type='url'
													onChange={(newVal) => {
														const updatedSettings = getUpdatedByKeyLevel3({
															settings: dashboard,
															key1: 'social',
															key2: itemIndex,
															key3: 'link',
															val3: newVal,
														});
														dbUpdateSetting('dashboard', updatedSettings);
													}}
												/>
											</AtrcPanelRow>
											<AtrcPanelRow className={classNames('at-m')}>
												<AtrcSelect
													label={__('Link target', 'patterns-store')}
													wrapProps={{
														className: 'at-flx-grw-1',
													}}
													value={item.target}
													options={[
														{
															value: '',
															label: __('Default', 'patterns-store'),
														},
														{
															value: '_blank',
															label: __(
																'Open link in a new tab ',
																'patterns-store'
															),
														},
													]}
													onChange={(newVal) => {
														const updatedSettings = getUpdatedByKeyLevel3({
															settings: dashboard,
															key1: 'social',
															key2: itemIndex,
															key3: 'target',
															val3: newVal,
														});
														dbUpdateSetting('dashboard', updatedSettings);
													}}
												/>
											</AtrcPanelRow>
										</>
									) : null}
								</AtrcRepeaterGroup>
							))
						}
						addGroup={() => (
							<AtrcRepeaterGroupAdd
								addGroup={() => {
									const addedSettings = getAddedByKeyLevel1({
										settings: dashboard,
										key1: 'social',
										val1: {
											on: true,
											icon: {
												id: '',
												svg: '',
											},
											link: '#',
											target: '',
										},
									});
									dbUpdateSetting('dashboard', addedSettings);
								}}
								tooltipText={__('Add item', 'patterns-store')}
								label={__('Add item', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>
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
				<AtrcHeaderTitleButton
					title={__('Dashboard settings', 'patterns-store')}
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
