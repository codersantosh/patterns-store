/* WordPress */
import { __ } from '@wordpress/i18n';
import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep } from 'lodash';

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
} from 'atrc';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import { map } from 'lodash';
import {
	getAddedByKeyLevel2,
	getDeletedByKeyLevel3,
	getUpdatedByKeyLevel2,
	getUpdatedByKeyLevel3,
} from '../utils';

/*Local*/

const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { pricing = {}, products = {} } = dbSettings;

	const { patternPlan = {}, patternKitPlan = {}, allAccessPlan = {} } = pricing;
	const { offKits = false, allAccess = 0 } = products;

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcPanelBody
					className={classNames(AtrcPrefix('m-0'))}
					title={__('Pattern plan', 'patterns-store')}
					initialOpen={false}>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Filter label', 'patterns-store')}
							value={patternPlan.filterLabel}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel2({
									settings: pricing,
									key1: 'patternPlan',
									key2: 'filterLabel',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Filter description', 'patterns-store')}
							value={patternPlan.filterDesc}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel2({
									settings: pricing,
									key1: 'patternPlan',
									key2: 'filterDesc',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Title', 'patterns-store')}
							value={patternPlan.title}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel2({
									settings: pricing,
									key1: 'patternPlan',
									key2: 'title',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlText
							label={__('Subtitle', 'patterns-store')}
							value={patternPlan.subtitle}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel2({
									settings: pricing,
									key1: 'patternPlan',
									key2: 'subtitle',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcRepeater
							label={__('Descriptions', 'patterns-store')}
							groups={() =>
								map(patternPlan.desc, (item, itemIndex) => (
									<AtrcRepeaterGroup
										key={itemIndex}
										groupIndex={itemIndex}
										deleteGroup={(itmIndex) => {
											const updatedSettings = getDeletedByKeyLevel3({
												settings: pricing,
												key1: 'patternPlan',
												key2: 'desc',
												key3: itemIndex,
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
													const updatedSettings = getUpdatedByKeyLevel3({
														settings: pricing,
														key1: 'patternPlan',
														key2: 'desc',
														key3: itemIndex,
														val3: newVal,
													});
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
										const addedSettings = getAddedByKeyLevel2({
											settings: pricing,
											key1: 'patternPlan',
											key2: 'desc',
											val2: '',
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
			{!offKits ? (
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcPanelBody
						className={classNames(AtrcPrefix('m-0'))}
						title={__('Pattern kit plan', 'patterns-store')}
						initialOpen={false}>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Filter label', 'patterns-store')}
								value={patternKitPlan.filterLabel}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'patternKitPlan',
										key2: 'filterLabel',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Filter description', 'patterns-store')}
								value={patternKitPlan.filterDesc}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'patternKitPlan',
										key2: 'filterDesc',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Title', 'patterns-store')}
								value={patternKitPlan.title}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'patternKitPlan',
										key2: 'title',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Subtitle', 'patterns-store')}
								value={patternKitPlan.subtitle}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'patternKitPlan',
										key2: 'subtitle',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcRepeater
								label={__('Descriptions', 'patterns-store')}
								groups={() =>
									map(patternKitPlan.desc, (item, itemIndex) => (
										<AtrcRepeaterGroup
											key={itemIndex}
											groupIndex={itemIndex}
											deleteGroup={(itmIndex) => {
												const updatedSettings = getDeletedByKeyLevel3({
													settings: pricing,
													key1: 'patternKitPlan',
													key2: 'desc',
													key3: itemIndex,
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
														const updatedSettings = getUpdatedByKeyLevel3({
															settings: pricing,
															key1: 'patternKitPlan',
															key2: 'desc',
															key3: itemIndex,
															val3: newVal,
														});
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
											const addedSettings = getAddedByKeyLevel2({
												settings: pricing,
												key1: 'patternKitPlan',
												key2: 'desc',
												val2: '',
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
			) : null}

			{allAccess ? (
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcPanelBody
						className={classNames(AtrcPrefix('m-0'))}
						title={__('All access plan', 'patterns-store')}
						initialOpen={false}>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Filter label', 'patterns-store')}
								value={allAccessPlan.filterLabel}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'allAccessPlan',
										key2: 'filterLabel',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Filter description', 'patterns-store')}
								value={allAccessPlan.filterDesc}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'allAccessPlan',
										key2: 'filterDesc',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Title', 'patterns-store')}
								value={allAccessPlan.title}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'allAccessPlan',
										key2: 'title',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlText
								label={__('Subtitle', 'patterns-store')}
								value={allAccessPlan.subtitle}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'allAccessPlan',
										key2: 'subtitle',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcRepeater
								label={__('Descriptions', 'patterns-store')}
								groups={() =>
									map(allAccessPlan.desc, (item, itemIndex) => (
										<AtrcRepeaterGroup
											key={itemIndex}
											groupIndex={itemIndex}
											deleteGroup={(itmIndex) => {
												const updatedSettings = getDeletedByKeyLevel3({
													settings: pricing,
													key1: 'allAccessPlan',
													key2: 'desc',
													key3: itemIndex,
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
														const updatedSettings = getUpdatedByKeyLevel3({
															settings: pricing,
															key1: 'allAccessPlan',
															key2: 'desc',
															key3: itemIndex,
															val3: newVal,
														});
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
											const addedSettings = getAddedByKeyLevel2({
												settings: pricing,
												key1: 'allAccessPlan',
												key2: 'desc',
												val2: '',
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
			) : null}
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
