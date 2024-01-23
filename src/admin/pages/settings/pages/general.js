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
	AtrcHeaderTitleButton,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcControlSelectPost,
	AtrcToggle,
	AtrcUl,
	AtrcLi,
	AtrcWord,
} from 'atrc';

import { BsX } from 'react-icons/bs';

/* Inbuilt */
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
				<AtrcHeaderTitleButton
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
						<AtrcUl>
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
						</AtrcUl>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__('What are Pattern Kits?', 'patterns-store')}
						initialOpen={false}>
						<AtrcUl>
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
						</AtrcUl>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__(
							'How to setup Pattern Kits and Patterns technically?',
							'patterns-store'
						)}
						initialOpen={false}>
						<AtrcWord tag='h4'>
							{__('Establish Parent-Child Relationship', 'patterns-store')}
						</AtrcWord>
						<AtrcWord tag='p'>
							{__(
								'In the context of your Patterns and Pattern Kits setup, creating a parent-child relationship is crucial for organizing your design elements effectively. Follow these steps to establish this hierarchy:',
								'patterns-store'
							)}
						</AtrcWord>
						<AtrcWrap tag='ol'>
							<AtrcLi>
								<AtrcWord tag='h4'>
									{__('Creating a New Pattern Kit', 'patterns-store')}
								</AtrcWord>
								<AtrcWord tag='p'>
									{__(
										'By default, any top-level parent post acts as a "Pattern Kit." When you create a new post without selecting a parent, it is considered a top-level parent and automatically functions as a "Pattern Kit."',
										'patterns-store'
									)}
								</AtrcWord>
							</AtrcLi>
							<AtrcLi>
								<AtrcWord tag='h4'>
									{__('Adding Patterns to a Kit:', 'patterns-store')}
								</AtrcWord>
								<AtrcWord tag='p'>
									{__(
										'Once your "Pattern Kit" is created (or any top-level parent post), you can now add individual "Patterns" to it. When creating or editing a "Pattern," locate the "Parent Pattern Kit" dropdown in the editor.',
										'patterns-store'
									)}
								</AtrcWord>
							</AtrcLi>
							<AtrcLi>
								<AtrcWord tag='h4'>
									{__('Selecting Parent Pattern Kit:', 'patterns-store')}
								</AtrcWord>
								<AtrcWord tag='p'>
									{__(
										'In the "Parent Pattern Kit" dropdown, choose the appropriate "Pattern Kit" to associate the current "Pattern" with. This establishes a parent-child relationship between the "Pattern Kit" and the individual "Pattern."',
										'patterns-store'
									)}
								</AtrcWord>
							</AtrcLi>
							<AtrcLi>
								<AtrcWord tag='h4'>
									{__('Direct Children of Pattern Kits:', 'patterns-store')}
								</AtrcWord>
								<AtrcWord tag='p'>
									{__(
										'All direct children of "Pattern Kits" are considered "Patterns" within the hierarchy. This default behavior allows you to easily distinguish between top-level "Pattern Kits" and their associated "Patterns."',
										'patterns-store'
									)}
								</AtrcWord>
							</AtrcLi>
							<AtrcLi>
								<AtrcWord tag='h4'>
									{__('Visual Representation:', 'patterns-store')}
								</AtrcWord>
								<AtrcWord tag='p'>
									{__(
										'In the WordPress admin interface, the hierarchical relationship will be visually represented, showing the nested structure of your "Pattern Kits" and their associated "Patterns."',
										'patterns-store'
									)}
								</AtrcWord>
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

	const { products = {} } = dbSettings;
	const {
		disableRename = false,
		disableKits = false,
		allAccess = 0,
		excluded = [],
	} = products;

	const updateSettingKey = (key, val) => {
		const settingCloned = cloneDeep(products);
		settingCloned[key] = val;
		dbUpdateSetting('products', settingCloned);
	};

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcToggle
					label={__('Disable "Download/s" Renaming', 'patterns-store')}
					help={__(
						'Disabling this option will keep the default labels for "Pattern" and "Patterns" as "Download" and "Downloads" throughout your website.',
						'patterns-store'
					)}
					checked={disableRename}
					onChange={() => updateSettingKey('disableRename', !disableRename)}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcToggle
					label={__('Disable Pattern Kits', 'patterns-store')}
					help={__(
						'Disabling this option will break the Parent-Child Relationship between Pattern Kits and Patterns. In this mode, every post will be considered as an individual Pattern, and Pattern Kits will not be available.',
						'patterns-store'
					)}
					checked={disableKits}
					onChange={() => updateSettingKey('disableKits', !disableKits)}
				/>
			</AtrcPanelRow>

			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelectPost
					label={__('Select "all access" product', 'patterns-store')}
					help={__(
						'Any product selected as an "All Access" product is considered special. When a user purchases this product, they gain access to all patterns and pattern kits. Additionally, these special products will not be visible in the lists of patterns and pattern kits.',
						'patterns-store'
					)}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={allAccess}
					onChange={(newVal) => updateSettingKey('allAccess', newVal)}
					postType={PatternsStoreLocalize.postType}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelectPost
					label={__(
						'Exclude items from patterns and patters kits',
						'patterns-store'
					)}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={excluded}
					onChange={(newVal) => updateSettingKey('excluded', newVal)}
					postType={PatternsStoreLocalize.postType}
					isMulti={true}
					multiValType='array'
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
