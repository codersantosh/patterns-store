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
	AtrcTitleTemplate2,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcPanelBody,
	AtrcPanelRow,
	AtrcControlSelectPost,
	AtrcControlToggle,
	AtrcList,
	AtrcLi,
	AtrcText,
} from 'atrc';

/* Inbuilt */
import { AtrcReduxContextData } from '../../../routes';
import DocsTitle from '../../../components/molecules/docs-title';

/*Local*/

const MainContent = () => {
	const data = useContext(AtrcReduxContextData);

	const { dbSettings, dbUpdateSetting } = data;

	const { previewPattern = {} } = dbSettings;
	const { header = 0, footer = 0 } = previewPattern;

	const updateSettingKey = (key, val) => {
		const settingCloned = cloneDeep(previewPattern);
		settingCloned[key] = val;
		dbUpdateSetting('previewPattern', settingCloned);
	};

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelectPost
					label={__(
						'Select pattern for Header of preview pattern',
						'patterns-store'
					)}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={header}
					onChange={(newVal) => updateSettingKey('header', newVal)}
					postType='wp_block'
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlSelectPost
					label={__(
						'Select pattern for Footer of preview pattern',
						'patterns-store'
					)}
					wrapProps={{
						className: 'at-flx-grw-1',
					}}
					value={footer}
					onChange={(newVal) => updateSettingKey('footer', newVal)}
					postType='wp_block'
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcText
					dangerouslySetInnerHTML={{
						__html: sprintf(
							// translators: %s: link
							__(
								'You can add pattern from <a href="%1$s" target="_blank">here</a>.',
								'patterns-store'
							),
							PatternsStoreLocalize.wp_block_link
						),
					}}
				/>
			</AtrcPanelRow>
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
					title={__('Preview Pattern Header & Footer', 'patterns-store')}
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
				<AtrcWireFrameContentSidebar
					wrapProps={{
						allowContainer: true,
						type: 'fluid',
						tag: 'section',
						className: 'at-p',
					}}
					renderContent={<MainContent />}
					renderSidebar={!gDocs1 ? <Documentation /> : null}
					contentProps={{
						contentCol: gDocs1 ? 'at-col-12' : 'at-col-7',
					}}
					sidebarProps={{
						sidebarCol: 'at-col-5',
					}}
				/>
			}
			allowHeaderRow={false}
			allowHeaderCol={false}
			allowContentRow={false}
			allowContentCol={false}
		/>
	);
};
export default Settings;
