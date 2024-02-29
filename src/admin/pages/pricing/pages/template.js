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
} from 'atrc';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import { getUpdatedByKeyLevel1, getUpdatedByKeyLevel2 } from '../utils';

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

const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { pricing = {} } = dbSettings;
	const {
		template = 0,
		title = '',
		subtitle = '',
		planView = {},
		licView,
		recView,
	} = pricing;

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelect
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
					onChange={(newVal) => {
						const updatedSettings = getUpdatedByKeyLevel1({
							settings: pricing,
							key1: 'template',
							val1: newVal,
						});
						dbUpdateSetting('pricing', updatedSettings);
					}}
				/>
			</AtrcPanelRow>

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
			<AtrcPanelBody
				className={classNames(AtrcPrefix('m-0'))}
				title={__('Plan view', 'patterns-store')}
				initialOpen={true}>
				<AtrcPanelRow className={classNames('at-m')}>
					<AtrcControlSelect
						label={__('Pricing column view', 'patterns-store')}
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
			</AtrcPanelBody>

			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelect
					label={__('License view', 'patterns-store')}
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
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelect
					label={__('Recurring view', 'patterns-store')}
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
