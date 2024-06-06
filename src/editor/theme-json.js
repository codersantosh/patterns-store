/* WordPress */
import { __ } from '@wordpress/i18n';
import { useState, useEffect } from '@wordpress/element';
import { FormFileUpload } from '@wordpress/components';

/*Atrc*/
import { AtrcApis } from 'atrc/build/data';

import {
	AtrcText,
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
const ModelThemeJson = ({ setIsOpenThemeJson, postId }) => {
	console.log(postId);
	const [isLoading, setIsLoading] = useState(true);

	const [notice, setNotice] = useState();
	const [themeJsonData, setThemeJsonData] = useState();
	const [isCssSaving, setIsCssSaving] = useState(false);

	const getThemeJsonPackage = async () => {
		const getData = await AtrcApis.doApi({
			key: 'patternCustomThemeJson',
			type: 'getItem',
			rowId: postId,
		});
		console.log(getData);
		setThemeJsonData(getData);
		setIsLoading(false);
	};

	useEffect(() => {
		if (postId) {
			getThemeJsonPackage();
		}
	}, [postId]);

	return (
		<AtrcModal
			bodyOpenClassName='ps-modal__open'
			onRequestClose={() => setIsOpenThemeJson(false)}
			title={__('Theme.json package', 'patterns-store')}
			isFullScreen={true}>
			{isLoading ? (
				<AtrcSpinner />
			) : (
				<>
					{themeJsonData && themeJsonData.themeJsonPackage
						? themeJsonData.themeJsonPackage.map((file) => (
								<>
									<AtrcText>{file.name}</AtrcText>
								</>
						  ))
						: null}
					<FormFileUpload
						accept='.zip'
						onChange={(event) => console.log(event.currentTarget.files)}>
						Upload
					</FormFileUpload>
				</>
			)}

			<AtrcTabPanel
				className='my-tab-panel'
				activeClass='active-tab'
				tabs={[
					{
						name: 'themeJsonData',
						title: __('Custom theme.json', 'patterns-store'),
					},
					{
						name: 'css',
						title: __('Generate CSS', 'patterns-store'),
					},
				]}>
				{(tab) => {
					if ('themeJsonData' === tab.name) {
						return (
							<>
								<AtrcControlCodeTextarea
									allowReset={false}
									label={__('Custom theme.json', 'patterns-store')}
									label={__(
										'Patterns will automatically use pattern kits theme json',
										'patterns-store'
									)}
									value={''}
									onChange={(newVal) => onChange(newVal)}
									editorSettings={{
										indentUnit: 2,
										tabSize: 2,
										mode: 'json',
									}}
								/>
							</>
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
