/*CSS*/
import './editor.scss';

/* WordPress */
import { __ } from '@wordpress/i18n';

import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/edit-post';
import { useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/*Atrc*/
import { AtrcApis } from 'atrc/packages/data';

import {
	AtrcButton,
	AtrcButtonGroup,
	AtrcControlText,
	AtrcControlTextarea,
	AtrcNotice,
	AtrcPanelRow,
	AtrcText,
	AtrcSpinner,
} from 'atrc';

/* Inbuilt */
import ModelThemeJson from './theme-json';

/* Local */
const PluginDocumentSettingPanelDemo = () => {
	const [metaData, setMetaData] = useState();
	const [timeoutId, setTimeoutId] = useState(null);
	const [notice, setNotice] = useState();
	const [defaultPricingLoading, setDefaultPricingLoading] = useState(false);
	const [isSaving, setIsSaving] = useState(false);
	const [isOpenThemeJson, setIsOpenThemeJson] = useState(false);

	const postId = useSelect((select) =>
		select('core/editor').getCurrentPostId()
	);

	const getMetaData = async () => {
		const getData = await AtrcApis.doApi({
			key: 'patternMeta',
			type: 'getItem',
			rowId: postId,
		});
		setMetaData(getData);
	};
	useEffect(() => {
		if (postId) {
			getMetaData();
		}
	}, [postId]);

	const saveMetaData = async (updatedData) => {
		setIsSaving(true);
		const { id, ...dataWithoutId } = updatedData;
		dataWithoutId.pattern_id = postId;
		const response = await AtrcApis.doApi({
			key: 'patternMeta',
			type: 'updateItem',
			rowId: postId,
			data: dataWithoutId,
		});
		if (response.code) {
			setNotice(
				__('Error saving metadata:', 'patterns-store') + response.message
			);
		} else {
			setNotice(__('Saved metadata', 'patterns-store'));
		}
		setIsSaving(false);
	};

	const addVariablePricing = async (itemType) => {
		setDefaultPricingLoading(true);
		const response = await AtrcApis.doApi({
			key: 'patternMeta',
			type: 'updateItem',
			rowId: postId,
			data: {
				'product-type': itemType,
				'is-pricing-data': true,
				pattern_id: postId,
			},
		});
		setDefaultPricingLoading(false);

		if (response.code) {
			setNotice(
				__('Error saving pricing:', 'patterns-store') + response.message
			);
		} else {
			setNotice(__('Saved pricing, Refresh for changes.', 'patterns-store'));
		}
	};

	const debouncedSave = (updatedData) => {
		if (timeoutId) {
			clearTimeout(timeoutId);
		}
		const newTimeoutId = setTimeout(() => {
			saveMetaData(updatedData); // Call saveMetaData after 2 seconds
		}, 2000);
		setTimeoutId(newTimeoutId);
	};

	const handleInputChange = (newValue, key) => {
		const newMetaData = {
			...metaData,
			[key]: newValue,
		};
		setMetaData(newMetaData);
		debouncedSave(newMetaData);
	};

	if (!postId || !metaData || !metaData.id) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			className={classNames('ps-edit-pnl')}
			name='patterns-store-pattern-meta'
			title={__('Patterns metadata', 'patterns-store')}>
			<AtrcPanelRow
				className={classNames(
					'at-m',
					'at-flx-col',
					'at-al-itm-st',
					'at-pos',
					'ps-default-pricing'
				)}>
				{isSaving ? <AtrcSpinner /> : null}
				{notice ? (
					<AtrcNotice
						onRemove={() => setNotice('')}
						onAutoRemove={() => setNotice('')}>
						{notice}
					</AtrcNotice>
				) : null}
				<AtrcText>{__('Insert default data', 'patterns-store')}</AtrcText>
				{defaultPricingLoading ? (
					<AtrcSpinner />
				) : (
					<AtrcButtonGroup>
						<AtrcButton
							onClick={() => {
								addVariablePricing('section');
							}}>
							{__('Section', 'patterns-store')}
						</AtrcButton>
						<AtrcButton
							onClick={() => {
								addVariablePricing('pattern');
							}}>
							{__('Pattern', 'patterns-store')}
						</AtrcButton>
						<AtrcButton
							onClick={() => {
								addVariablePricing('pattern-kits');
							}}>
							{__('Pattern kits', 'patterns-store')}
						</AtrcButton>
						<AtrcButton
							onClick={() => {
								addVariablePricing('all-access');
							}}>
							{__('All access', 'patterns-store')}
						</AtrcButton>
					</AtrcButtonGroup>
				)}
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcButton
					onClick={() => {
						setIsOpenThemeJson(true);
					}}>
					{__('Set theme.json', 'patterns-store')}
				</AtrcButton>
				{isOpenThemeJson ? (
					<ModelThemeJson
						isSaving={isSaving}
						setIsOpenThemeJson={setIsOpenThemeJson}
						value={metaData.theme_json}
						generated_css={metaData.generated_css}
						postId={postId}
						onChange={(newVal) => handleInputChange(newVal, 'theme_json')}
					/>
				) : null}
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					allowReset={false}
					label={__('Block types', 'patterns-store')}
					value={metaData.block_types}
					onChange={(newVal) => handleInputChange(newVal, 'block_types')}
				/>
			</AtrcPanelRow>

			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					allowReset={false}
					label={__('Image sources used in pattern(if any)', 'patterns-store')}
					value={metaData.image_sources}
					onChange={(newVal) => handleInputChange(newVal, 'image_sources')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					allowReset={false}
					label={__('Contains block types', 'patterns-store')}
					value={metaData.contains_block_types}
					readOnly
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					allowReset={false}
					label={__('Footnotes', 'patterns-store')}
					value={metaData.footnotes}
					onChange={(newVal) => handleInputChange(newVal, 'footnotes')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					allowReset={false}
					label={__('Viewport width', 'patterns-store')}
					value={metaData.viewport_width}
					onChange={(newVal) => handleInputChange(newVal, 'viewport_width')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					allowReset={false}
					label={__('WP locale', 'patterns-store')}
					value={metaData.wp_locale}
					onChange={(newVal) => handleInputChange(newVal, 'wp_locale')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					allowReset={false}
					label={__('WP version', 'patterns-store')}
					value={metaData.wp_version}
					onChange={(newVal) => handleInputChange(newVal, 'wp_version')}
				/>
			</AtrcPanelRow>
		</PluginDocumentSettingPanel>
	);
};

registerPlugin('patterns-store-pattern-meta', {
	render: PluginDocumentSettingPanelDemo,
});
