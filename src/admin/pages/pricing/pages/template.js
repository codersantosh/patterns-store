/* WordPress */
import { __ } from '@wordpress/i18n';

import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

import { cloneDeep } from 'lodash';

/*Atrc*/
import {
	AtrcSpinner,
	AtrcWrap,
	AtrcIcon,
	AtrcTitleTemplate2,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcList,
	AtrcLi,
	AtrcText,
	AtrcControlSelect,
	AtrcControlText,
	AtrcControlSortable,
	AtrcControlCheckbox,
} from 'atrc';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import { getUpdatedByKeyLevel1, getUpdatedByKeyLevel2 } from '../utils';

/*Local*/
const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { pricing = {} } = dbSettings;
	const {
		template = 0,
		title = '',
		subtitle = '',
		planView = {},
		planContent = {},
		licView,
		recView,
		onLicense,
	} = pricing;

	return (
		<>
			{/* Pricing Template */}
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					label={__('Pricing main title', 'patterns-store')}
					value={title}
					onChange={(newVal) => {
						const updatedSettings = getUpdatedByKeyLevel1({
							settings: pricing,
							key1: 'title',
							val1: newVal,
						});
						dbUpdateSetting('pricing', updatedSettings);
					}}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					label={__('Pricing main subtitle', 'patterns-store')}
					value={subtitle}
					onChange={(newVal) => {
						const updatedSettings = getUpdatedByKeyLevel1({
							settings: pricing,
							key1: 'subtitle',
							val1: newVal,
						});
						dbUpdateSetting('pricing', updatedSettings);
					}}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcPanelBody
					className={classNames(AtrcPrefix('m-0'))}
					title={__('Plan view', 'patterns-store')}
					initialOpen={true}>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlSelect
							label={__('Pricing column view', 'patterns-store')}
							help={
								'variation' === planView.column
									? __(
											'Display pricing columns based on product type, such as pattern, pattern kit, and all-access plan. Make sure that you have chosen the "All Access" product and/or have not disabled pattern kits.',
											'patterns-store'
									  )
									: __(
											'Display pricing columns based on single item variations type, such as such as licenses and recurring payments.',
											'patterns-store'
									  )
							}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={planView.column}
							options={[
								{
									value: '',
									label: __('Product type wise pricing', 'patterns-store'),
								},
								{
									value: 'variation',
									label: __('Individual variation pricing', 'patterns-store'),
								},
							]}
							onChange={(newVal) => {
								const updatedSettings = getUpdatedByKeyLevel2({
									settings: pricing,
									key1: 'planView',
									key2: 'column',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
						/>
					</AtrcPanelRow>
					{'variation' === planView.column ? (
						<AtrcPanelRow className={classNames('at-m')}>
							<AtrcControlSelect
								label={__('Plan view', 'patterns-store')}
								help={__(
									'The plans are customizable on variation of item and can be tailored to suit individual, professional, business, and agency needs as per your specifications.',
									'patterns-store'
								)}
								wrapProps={{
									className: 'at-flx-grw-1',
								}}
								value={planView.view}
								options={[
									{
										value: '',
										label: __('Hide', 'patterns-store'),
									},
									{
										value: 'select',
										label: __('Select', 'patterns-store'),
									},
									{
										value: 'button',
										label: __('Button', 'patterns-store'),
									},
								]}
								onChange={(newVal) => {
									const updatedSettings = getUpdatedByKeyLevel2({
										settings: pricing,
										key1: 'planView',
										key2: 'view',
										val2: newVal,
									});
									dbUpdateSetting('pricing', updatedSettings);
								}}
							/>
						</AtrcPanelRow>
					) : null}
					<AtrcPanelRow className={classNames('at-flx-col', 'at-al-itm-st')}>
						<AtrcControlSortable
							label={__(
								'Enable, disable and arrange pricing plan column content',
								'brand-master'
							)}
							onChange={(newVal) => {
								const updatedSettings = AtrcNestedObjUpdateByKey2({
									settings: pricing,
									key1: 'planContent',
									key2: 'sort',
									val2: newVal,
								});
								dbUpdateSetting('pricing', updatedSettings);
							}}
							value={planContent.sort}
							items={[
								{
									value: 'price',
									children: (
										<AtrcControlCheckbox
											label={__('Price', 'brand-master')}
											checked={planContent.price}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'price',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'title',
									children: (
										<AtrcControlCheckbox
											label={__('Plan title', 'brand-master')}
											checked={planContent.title}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'title',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'subTitle',
									children: (
										<AtrcControlCheckbox
											label={__('Plan subtitle', 'brand-master')}
											checked={planContent.subTitle}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'subTitle',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'activationInfo',
									children: (
										<AtrcControlCheckbox
											label={__('Activation info', 'brand-master')}
											checked={planContent.activationInfo}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'activationInfo',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'purchaseButton',
									children: (
										<AtrcControlCheckbox
											label={__('Purchase button', 'brand-master')}
											checked={planContent.purchaseButton}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'purchaseButton',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'planDesc',
									children: (
										<AtrcControlCheckbox
											label={__('Plan description', 'brand-master')}
											checked={planContent.planDesc}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'planDesc',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'licenseDesc',
									children: (
										<AtrcControlCheckbox
											label={__('License description', 'brand-master')}
											checked={planContent.licenseDesc}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'licenseDesc',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'recurringInfo',
									children: (
										<AtrcControlCheckbox
											label={__('Recurring information', 'brand-master')}
											checked={planContent.recurringInfo}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'recurringInfo',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'recurringDesc',
									children: (
										<AtrcControlCheckbox
											label={__('Recurring description', 'brand-master')}
											checked={planContent.recurringDesc}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'recurringDesc',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
								{
									value: 'productTypeInfo',
									children: (
										<AtrcControlCheckbox
											label={__('Product type info', 'brand-master')}
											checked={planContent.productTypeInfo}
											onChange={(newVal) => {
												const updatedSettings = AtrcNestedObjUpdateByKey2({
													settings: pricing,
													key1: 'planContent',
													key2: 'productTypeInfo',
													val2: newVal,
												});
												dbUpdateSetting('pricing', updatedSettings);
											}}
										/>
									),
								},
							]}
						/>
					</AtrcPanelRow>
				</AtrcPanelBody>
			</AtrcPanelRow>

			{onLicense ? (
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcControlSelect
						label={__('Display number of licenses filter', 'patterns-store')}
						help={__('Number of license filter view', 'patterns-store')}
						wrapProps={{
							className: 'at-flx-grw-1',
						}}
						value={licView}
						options={[
							{
								value: '',
								label: __('Hide', 'patterns-store'),
							},
							{
								value: 'select',
								label: __('Select', 'patterns-store'),
							},
							{
								value: 'button',
								label: __('Button', 'patterns-store'),
							},
						]}
						onChange={(newVal) => {
							const updatedSettings = getUpdatedByKeyLevel1({
								settings: pricing,
								key1: 'licView',
								val1: newVal,
							});
							dbUpdateSetting('pricing', updatedSettings);
						}}
					/>
				</AtrcPanelRow>
			) : null}

			{PatternsStoreLocalize.has_edd_recurring ? (
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcControlSelect
						label={__('Display recurring filter', 'patterns-store')}
						help={__(
							'Annual, lifetime or other recurring filter view',
							'patterns-store'
						)}
						wrapProps={{
							className: 'at-flx-grw-1',
						}}
						value={recView}
						options={[
							{
								value: '',
								label: __('Hide', 'patterns-store'),
							},
							{
								value: 'select',
								label: __('Select', 'patterns-store'),
							},
							{
								value: 'button',
								label: __('Button', 'patterns-store'),
							},
						]}
						onChange={(newVal) => {
							const updatedSettings = getUpdatedByKeyLevel1({
								settings: pricing,
								key1: 'recView',
								val1: newVal,
							});
							dbUpdateSetting('pricing', updatedSettings);
						}}
					/>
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
							localStorageClone.gDocs1 = !localStorageClone.gDocs1;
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
					<AtrcPanelBody
						className={classNames(AtrcPrefix('m-0'))}
						title={__('What are Patterns?', 'patterns-store')}
						initialOpen={true}>
						<AtrcList>
							<AtrcLi>
								{__(
									'A pattern, in the context of WordPress, is a pre-designed block that users can easily insert into their posts and pages.',
									'patterns-store'
								)}
							</AtrcLi>
							<AtrcLi>
								{__(
									'These pre-designed blocks serve as reusable components and can include a variety of elements such as headers, footers, about us sections, accordions, progress bars, service sections, galleries, call-to-actions, and hero sections etc',
									'patterns-store'
								)}
							</AtrcLi>
							<AtrcLi>
								{__(
									'The purpose of patterns is to simplify the website-building process by providing users with professionally designed and easily customizable elements.',
									'patterns-store'
								)}
							</AtrcLi>
						</AtrcList>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__('What are Pattern Kits?', 'patterns-store')}
						initialOpen={false}>
						<AtrcList>
							<AtrcLi>
								{__(
									'Pattern kits are collections of similar patterns bundled together.',
									'patterns-store'
								)}
							</AtrcLi>
							<AtrcLi>
								{__(
									'These kits act as a set of related or cohesive design elements that users can apply to their websites collectively.',
									'patterns-store'
								)}
							</AtrcLi>
							<AtrcLi>
								{__(
									'The idea is to offer users a curated collection of patterns that work well together, providing a consistent and aesthetically pleasing design across various sections and pages of a website.',
									'patterns-store'
								)}
							</AtrcLi>
						</AtrcList>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'How to setup Pattern Kits and Patterns technically?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcText tag='h4'>
							{__('Establish Parent-Child Relationship', 'patterns-store')}
						</AtrcText>
						<AtrcText tag='p'>
							{__(
								'In the context of your Patterns and Pattern Kits setup, creating a parent-child relationship is crucial for organizing your design elements effectively. Follow these steps to establish this hierarchy:',
								'patterns-store'
							)}
						</AtrcText>
						<AtrcWrap tag='ol'>
							<AtrcLi>
								<AtrcText tag='h4'>
									{__('Creating a New Pattern Kit', 'patterns-store')}
								</AtrcText>
								<AtrcText tag='p'>
									{__(
										'By default, any top-level parent post acts as a "Pattern Kit." When you create a new post without selecting a parent, it is considered a top-level parent and automatically functions as a "Pattern Kit."',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcLi>
							<AtrcLi>
								<AtrcText tag='h4'>
									{__('Adding Patterns to a Kit:', 'patterns-store')}
								</AtrcText>
								<AtrcText tag='p'>
									{__(
										'Once your "Pattern Kit" is created (or any top-level parent post), you can now add individual "Patterns" to it. When creating or editing a "Pattern," locate the "Parent Pattern Kit" dropdown in the editor.',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcLi>
							<AtrcLi>
								<AtrcText tag='h4'>
									{__('Selecting Parent Pattern Kit:', 'patterns-store')}
								</AtrcText>
								<AtrcText tag='p'>
									{__(
										'In the "Parent Pattern Kit" dropdown, choose the appropriate "Pattern Kit" to associate the current "Pattern" with. This establishes a parent-child relationship between the "Pattern Kit" and the individual "Pattern."',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcLi>
							<AtrcLi>
								<AtrcText tag='h4'>
									{__('Direct Children of Pattern Kits:', 'patterns-store')}
								</AtrcText>
								<AtrcText tag='p'>
									{__(
										'All direct children of "Pattern Kits" are considered "Patterns" within the hierarchy. This default behavior allows you to easily distinguish between top-level "Pattern Kits" and their associated "Patterns."',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcLi>
							<AtrcLi>
								<AtrcText tag='h4'>
									{__('Visual Representation:', 'patterns-store')}
								</AtrcText>
								<AtrcText tag='p'>
									{__(
										'In the WordPress admin interface, the hierarchical relationship will be visually represented, showing the nested structure of your "Pattern Kits" and their associated "Patterns."',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcLi>
						</AtrcWrap>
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

	const { gDocs1 } = lsSettings;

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
						renderContent={
							<>
								<AtrcWireFrameHeaderContentFooter
									renderContent={<MainContent />}
								/>
							</>
						}
						renderSidebar={!gDocs1 ? <Documentation /> : null}
						contentProps={{
							contentCol: gDocs1 ? 'at-col-12' : 'at-col-9',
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
