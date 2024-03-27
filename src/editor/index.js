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
import { AtrcControlText, AtrcControlTextarea, AtrcPanelRow } from 'atrc/build';

/* Local */
const PluginDocumentSettingPanelDemo = () => {
	const [metaData, setMetaData] = useState();
	const [timeoutId, setTimeoutId] = useState(null);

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
		const { id, ...dataWithoutId } = updatedData;
		dataWithoutId.pattern_id = postId;
		const response = await AtrcApis.doApi({
			key: 'patternMeta',
			type: 'updateItem',
			rowId: postId,
			data: dataWithoutId,
		});
		if (!response.id) {
			console.error(
				__('Error saving metadata:', 'patterns-store') + response.error
			);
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

	if (!metaData || !metaData.id) {
		return null;
	}

	return (
		<PluginDocumentSettingPanel
			name='patterns-store-pattern-meta'
			title={__('Patterns metadata', 'patterns-store')}>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					label={__('Block types', 'patterns-store')}
					value={metaData.block_types}
					onChange={(newVal) => handleInputChange(newVal, 'block_types')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					label={__('Contains block types', 'patterns-store')}
					value={metaData.contains_block_types}
					readOnly
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlTextarea
					label={__('Footnotes', 'patterns-store')}
					value={metaData.footnotes}
					onChange={(newVal) => handleInputChange(newVal, 'footnotes')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					label={__('Viewport width', 'patterns-store')}
					value={metaData.viewport_width}
					onChange={(newVal) => handleInputChange(newVal, 'viewport_width')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
					label={__('WP locale', 'patterns-store')}
					value={metaData.wp_locale}
					onChange={(newVal) => handleInputChange(newVal, 'wp_locale')}
				/>
			</AtrcPanelRow>
			<AtrcPanelRow className={classNames('at-m')}>
				<AtrcControlText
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
