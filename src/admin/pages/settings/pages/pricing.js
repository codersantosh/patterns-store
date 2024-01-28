/* WordPress */
import { __ } from '@wordpress/i18n';
import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep } from 'lodash';

/*Atrc*/
import {
	AtrcIcon,
	AtrcWord,
	AtrcSelect,
	AtrcSpinner,
	AtrcVideo,
	AtrcWrap,
	AtrcHeaderTitleButton,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcText,
	AtrcRepeater,
	AtrcRepeaterGroup,
	AtrcRepeaterGroupAdd,
} from 'atrc';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import { map } from 'lodash';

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

	const { pricing = {} } = dbSettings;
	console.log(pricing);
	const {
		template = 0,
		patternPlan = {},
		patternKitPlan = {},
		allAccessPlan = {},
		recurring = {},
		license = [],
	} = pricing;

	const updateSettingKey = (key, val) => {
		const settingCloned = cloneDeep(pricing);
		settingCloned[key] = val;
		dbUpdateSetting('pricing', settingCloned);
	};

	/* Update Plan */
	const updatePlan = ({ item, key, subKey, newVal }) => {
		const planCloned = cloneDeep(item);
		console.log(planCloned);
		planCloned[subKey] = newVal;
		updateSettingKey(key, planCloned);
	};

	/* Delete Plan Desc*/
	const deletePlanDesc = ({ item, key, subKey }) => {
		const planCloned = cloneDeep(item);

		if (planCloned && planCloned.desc && planCloned.desc.length) {
			const descCloned = [...item.desc];
			descCloned.splice(subKey, 1);
			planCloned.desc = descCloned;
		}
		updateSettingKey(key, planCloned);
	};

	/* Update Plan Desc*/
	const updatePlanDesc = ({ item, key, subKey, newVal }) => {
		const planCloned = cloneDeep(item);

		let descCloned = [];

		if (planCloned && planCloned.desc && planCloned.desc.length) {
			descCloned = [...planCloned.desc];
		}
		descCloned[subKey] = newVal;
		planCloned.desc = descCloned;

		updateSettingKey(key, planCloned);
	};

	/* Add Plan Desc*/
	const addPlanDesc = ({ item, key }) => {
		const planCloned = cloneDeep(item);

		let descCloned = [];

		if (planCloned && planCloned.desc && planCloned.desc.length) {
			descCloned = [...planCloned.desc];
		}
		descCloned.push('');
		planCloned.desc = descCloned;

		updateSettingKey(key, planCloned);
	};
	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcSelect
					label={__('Pricing template', 'patterns-store')}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={template}
					options={[
						{
							value: 0,
							label: __('Default', 'patterns-store'),
						},
						{
							value: 1,
							label: __('Template 1', 'patterns-store'),
						},
					]}
					onChange={(newVal) => updateSettingKey('template', newVal)}
				/>
			</AtrcPanelRow>
			<AtrcPanelBody
				className={classNames(AtrcPrefix('m-0'))}
				title={__('Pattern plan', 'patterns-store')}
				initialOpen={false}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Pattern plan title', 'patterns-store')}
						value={patternPlan.title}
						onChange={(newVal) =>
							updatePlan({
								item: patternPlan,
								key: 'patternPlan',
								subKey: 'title',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Pattern plan subtitle', 'patterns-store')}
						value={patternPlan.subtitle}
						onChange={(newVal) =>
							updatePlan({
								item: patternPlan,
								key: 'patternPlan',
								subKey: 'subtitle',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('Pattern descriptions', 'patterns-store')}
						groups={() =>
							map(patternPlan.desc, (item, itemIndex) => (
								<AtrcRepeaterGroup
									key={itemIndex}
									groupIndex={itemIndex}
									deleteGroup={(itmIndex) =>
										deletePlanDesc({
											item: patternPlan,
											key: 'patternPlan',
											subKey: itemIndex,
										})
									}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('Item %d', 'patterns-store'),
										itemIndex + 1
									)}
									deleteTitle={__('Remove item', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcText
											label={__('Item description', 'patterns-store')}
											value={item}
											onChange={(newVal) =>
												updatePlanDesc({
													item: patternPlan,
													key: 'patternPlan',
													subKey: itemIndex,
													newVal,
												})
											}
										/>
									</AtrcPanelRow>
								</AtrcRepeaterGroup>
							))
						}
						addGroup={() => (
							<AtrcRepeaterGroupAdd
								addGroup={() =>
									addPlanDesc({
										item: patternPlan,
										key: 'patternPlan',
									})
								}
								tooltipText={__('Add item', 'patterns-store')}
								label={__('Add item', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>
			<AtrcPanelBody
				className={classNames(AtrcPrefix('m-0'))}
				title={__('Pattern kit plan', 'patterns-store')}
				initialOpen={false}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Pattern kit plan title', 'patterns-store')}
						value={patternKitPlan.title}
						onChange={(newVal) =>
							updatePlan({
								item: patternKitPlan,
								key: 'patternKitPlan',
								subKey: 'title',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('Pattern kit plan subtitle', 'patterns-store')}
						value={patternKitPlan.subtitle}
						onChange={(newVal) =>
							updatePlan({
								item: patternKitPlan,
								key: 'patternKitPlan',
								subKey: 'subtitle',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('Pattern kit descriptions', 'patterns-store')}
						groups={() =>
							map(patternKitPlan.desc, (item, itemIndex) => (
								<AtrcRepeaterGroup
									key={itemIndex}
									groupIndex={itemIndex}
									deleteGroup={(itmIndex) =>
										deletePlanDesc({
											item: patternKitPlan,
											key: 'patternKitPlan',
											subKey: itemIndex,
										})
									}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('Item %d', 'patterns-store'),
										itemIndex + 1
									)}
									deleteTitle={__('Remove item', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcText
											label={__('Item description', 'patterns-store')}
											value={item}
											onChange={(newVal) =>
												updatePlanDesc({
													item: patternKitPlan,
													key: 'patternKitPlan',
													subKey: itemIndex,
													newVal,
												})
											}
										/>
									</AtrcPanelRow>
								</AtrcRepeaterGroup>
							))
						}
						addGroup={() => (
							<AtrcRepeaterGroupAdd
								addGroup={() =>
									addPlanDesc({
										item: patternKitPlan,
										key: 'patternKitPlan',
									})
								}
								tooltipText={__('Add item', 'patterns-store')}
								label={__('Add item', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>
			<AtrcPanelBody
				className={classNames(AtrcPrefix('m-0'))}
				title={__('All access plan', 'patterns-store')}
				initialOpen={false}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('All access plan title', 'patterns-store')}
						value={allAccessPlan.title}
						onChange={(newVal) =>
							updatePlan({
								item: allAccessPlan,
								key: 'allAccessPlan',
								subKey: 'title',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcText
						label={__('All access plan subtitle', 'patterns-store')}
						value={allAccessPlan.subtitle}
						onChange={(newVal) =>
							updatePlan({
								item: allAccessPlan,
								key: 'allAccessPlan',
								subKey: 'subtitle',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('All access descriptions', 'patterns-store')}
						groups={() =>
							map(allAccessPlan.desc, (item, itemIndex) => (
								<AtrcRepeaterGroup
									key={itemIndex}
									groupIndex={itemIndex}
									deleteGroup={(itmIndex) =>
										deletePlanDesc({
											item: allAccessPlan,
											key: 'allAccessPlan',
											subKey: itemIndex,
										})
									}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('Item %d', 'patterns-store'),
										itemIndex + 1
									)}
									deleteTitle={__('Remove item', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcText
											label={__('Item description', 'patterns-store')}
											value={item}
											onChange={(newVal) =>
												updatePlanDesc({
													item: allAccessPlan,
													key: 'allAccessPlan',
													subKey: itemIndex,
													newVal,
												})
											}
										/>
									</AtrcPanelRow>
								</AtrcRepeaterGroup>
							))
						}
						addGroup={() => (
							<AtrcRepeaterGroupAdd
								addGroup={() =>
									addPlanDesc({
										item: allAccessPlan,
										key: 'allAccessPlan',
									})
								}
								tooltipText={__('Add item', 'patterns-store')}
								label={__('Add item', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>
			<AtrcPanelBody
				className={classNames(AtrcPrefix('m-0'))}
				title={__('Recurring', 'patterns-store')}
				initialOpen={false}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcSelect
						label={__('Active recurring tabs', 'patterns-store')}
						wrapProps={{
							className: 'at-flx-grw-1',
						}}
						value={recurring.tabs || []}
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
						]}
						onChange={(newVal) =>
							updatePlan({
								item: recurring,
								key: 'recurring',
								subKey: 'tabs',
								newVal,
							})
						}
					/>
				</AtrcPanelRow>

				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcRepeater
						label={__('Recurring details descriptions', 'patterns-store')}
						groups={() =>
							map(allAccessPlan.details, (item, itemIndex) => (
								<AtrcRepeaterGroup
									key={itemIndex}
									groupIndex={itemIndex}
									deleteGroup={(itmIndex) =>
										deletePlanDesc({
											item: allAccessPlan,
											key: 'allAccessPlan',
											subKey: itemIndex,
										})
									}
									groupTitle={sprintf(
										// translators: %s: placeholder for idx
										__('Item %d', 'patterns-store'),
										itemIndex + 1
									)}
									deleteTitle={__('Remove item', 'patterns-store')}>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcSelect
											label={__('Select recurring', 'patterns-store')}
											wrapProps={{
												className: 'at-flx-grw-1',
											}}
											value={recurring.tabs || []}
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
											]}
											onChange={(newVal) =>
												updatePlan({
													item: recurring,
													key: 'recurring',
													subKey: 'tabs',
													newVal,
												})
											}
										/>
									</AtrcPanelRow>
									<AtrcPanelRow className={classNames('at-m')}>
										<AtrcRepeater
											label={__('Description', 'patterns-store')}
											groups={() =>
												map(allAccessPlan.desc, (item, itemIndex) => (
													<AtrcRepeaterGroup
														key={itemIndex}
														groupIndex={itemIndex}
														deleteGroup={(itmIndex) =>
															deletePlanDesc({
																item: allAccessPlan,
																key: 'allAccessPlan',
																subKey: itemIndex,
															})
														}
														groupTitle={sprintf(
															// translators: %s: placeholder for idx
															__('Item %d', 'patterns-store'),
															itemIndex + 1
														)}
														deleteTitle={__('Remove item', 'patterns-store')}>
														<AtrcPanelRow className={classNames('at-m')}>
															<AtrcText
																label={__('Item description', 'patterns-store')}
																value={item}
																onChange={(newVal) =>
																	updatePlanDesc({
																		item: allAccessPlan,
																		key: 'allAccessPlan',
																		subKey: itemIndex,
																		newVal,
																	})
																}
															/>
														</AtrcPanelRow>
													</AtrcRepeaterGroup>
												))
											}
											addGroup={() => (
												<AtrcRepeaterGroupAdd
													addGroup={() =>
														addPlanDesc({
															item: allAccessPlan,
															key: 'allAccessPlan',
														})
													}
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
								addGroup={() =>
									addPlanDesc({
										item: allAccessPlan,
										key: 'allAccessPlan',
									})
								}
								tooltipText={__('Add item', 'patterns-store')}
								label={__('Add item', 'patterns-store')}
							/>
						)}
					/>
				</AtrcPanelRow>
			</AtrcPanelBody>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcRepeater
					label={__('Licensing', 'patterns-store')}
					groups={() =>
						map(allAccessPlan.desc, (item, itemIndex) => (
							<AtrcRepeaterGroup
								key={itemIndex}
								groupIndex={itemIndex}
								deleteGroup={(itmIndex) =>
									deletePlanDesc({
										item: allAccessPlan,
										key: 'allAccessPlan',
										subKey: itemIndex,
									})
								}
								groupTitle={sprintf(
									// translators: %s: placeholder for idx
									__('Item %d', 'patterns-store'),
									itemIndex + 1
								)}
								deleteTitle={__('Remove item', 'patterns-store')}>
								<AtrcPanelRow className={classNames('at-m')}>
									<AtrcText
										label={__('Item description', 'patterns-store')}
										value={item}
										onChange={(newVal) =>
											updatePlanDesc({
												item: allAccessPlan,
												key: 'allAccessPlan',
												subKey: itemIndex,
												newVal,
											})
										}
									/>
								</AtrcPanelRow>
							</AtrcRepeaterGroup>
						))
					}
					addGroup={() => (
						<AtrcRepeaterGroupAdd
							addGroup={() =>
								addPlanDesc({
									item: allAccessPlan,
									key: 'allAccessPlan',
								})
							}
							tooltipText={__('Add item', 'patterns-store')}
							label={__('Add item', 'patterns-store')}
						/>
					)}
				/>
			</AtrcPanelRow>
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
