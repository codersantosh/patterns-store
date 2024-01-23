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
	AtrcToggle,
	AtrcVideo,
	AtrcWrap,
	AtrcHeaderTitleButton,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcControlSelectPost,
	AtrcPanelBody,
	AtrcPanelRow,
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

	const { maintenance = {} } = dbSettings;
	const { active = false, access = 'admin', template = 0 } = maintenance;

	const updateSettingKey = (key, val) => {
		const settingCloned = cloneDeep(maintenance);
		settingCloned[key] = val;
		dbUpdateSetting('maintenance', settingCloned);
	};

	return (
		<>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcToggle
					label={__('Enable coming soon (Maintenance) mode', 'patterns-store')}
					checked={active}
					onChange={() => updateSettingKey('active', !active)}
				/>
			</AtrcPanelRow>
			{maintenance.active ? (
				<>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcSelect
							label={__('Access site', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={access}
							options={[
								{
									value: 'non',
									label: __('None', 'patterns-store'),
								},
								{
									value: 'login',
									label: __('Login user', 'patterns-store'),
								},
								{
									value: 'admin',
									label: __('Admin only', 'patterns-store'),
								},
							]}
							onChange={(newVal) => updateSettingKey('access', newVal)}
						/>
					</AtrcPanelRow>
					<AtrcPanelRow className={classNames('at-m')}>
						<AtrcControlSelectPost
							label={__('Select maintenance page', 'patterns-store')}
							wrapProps={{
								className: 'at-flx-grw-1',
							}}
							value={template}
							onChange={(newVal) => updateSettingKey('template', newVal)}
							postType='page'
						/>
					</AtrcPanelRow>
				</>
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
