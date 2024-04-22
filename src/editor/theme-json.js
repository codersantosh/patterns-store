/* WordPress */
import { __ } from '@wordpress/i18n';
import { useMemo, useState } from '@wordpress/element';

/* Atrc */
import { AtrcApis } from 'atrc/packages/data';

import {
	AtrcModal,
	AtrcControlCodeTextarea,
	AtrcSpinner,
	AtrcTabPanel,
	AtrcButton,
	AtrcNotice,
	AtrcPreTemplate1,
	AtrcFormatCss,
} from 'atrc';

/* Local */
const ModelThemeJson = ({
	setIsOpenThemeJson,
	value,
	generated_css,
	onChange,
	isSaving,
	postId,
}) => {
	const [notice, setNotice] = useState();
	const [themeJsonCSS, setThemeJsonCss] = useState(generated_css);
	const [isCssSaving, setIsCssSaving] = useState(false);

	const formattedJson = useMemo(() => {
		if (value) {
			try {
				return JSON.stringify(JSON.parse(value), null, 2);
			} catch (error) {
				return value;
			}
		}
		return '';
	}, [value]);

	const generateCss = async () => {
		setIsCssSaving(true);
		try {
			const response = await AtrcApis.doApi({
				key: 'patternMeta',
				type: 'updateItem',
				rowId: postId,
				data: {
					'is-theme-json-css': true,
					'theme-json': value,
					pattern_id: postId,
				},
			});
			setIsCssSaving(false);

			if (response.code) {
				setNotice(__('Error saving CSS.', 'patterns-store') + response.message);
			} else {
				setNotice(__('Saved CSS.', 'patterns-store'));
				if (response.generated_css) {
					setThemeJsonCss(response.generated_css);
				}
			}
		} catch (error) {
			console.log(error);
		}
	};

	return (
		<AtrcModal
			bodyOpenClassName='ps-modal__open'
			onRequestClose={() => setIsOpenThemeJson(false)}
			title={__('Custom theme.json', 'patterns-store')}
			isFullScreen={true}>
			{isSaving ? <AtrcSpinner /> : null}
			<AtrcTabPanel
				className='my-tab-panel'
				activeClass='active-tab'
				tabs={[
					{
						name: 'themeJson',
						title: __('Custom theme.json', 'patterns-store'),
					},
					{
						name: 'css',
						title: __('Generate CSS', 'patterns-store'),
					},
				]}>
				{(tab) => {
					if ('themeJson' === tab.name) {
						return (
							<AtrcControlCodeTextarea
								allowReset={false}
								label={__('Custom theme.json', 'patterns-store')}
								label={__(
									'Patterns will automatically use pattern kits theme json',
									'patterns-store'
								)}
								value={formattedJson}
								onChange={(newVal) => onChange(newVal)}
								editorSettings={{
									indentUnit: 2,
									tabSize: 2,
									mode: 'json',
								}}
							/>
						);
					}
					return (
						<>
							{isCssSaving ? <AtrcSpinner /> : null}
							{notice ? (
								<AtrcNotice
									onRemove={() => setNotice('')}
									onAutoRemove={() => setNotice('')}>
									{notice}
								</AtrcNotice>
							) : null}
							<AtrcButton onClick={() => generateCss()}>
								{__('Generate CSS from theme.json', 'patterns-store')}
							</AtrcButton>
							<AtrcPreTemplate1 content={AtrcFormatCss(themeJsonCSS)} />
						</>
					);
				}}
			</AtrcTabPanel>
		</AtrcModal>
	);
};

export default ModelThemeJson;
