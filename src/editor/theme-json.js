/* WordPress */
import { __ } from '@wordpress/i18n';
import { useState, useEffect } from '@wordpress/element';
import { FormFileUpload } from '@wordpress/components';

/*Atrc*/
import { AtrcApis } from 'atrc/build/data';

import {
	AtrcNotice,
	AtrcWrap,
	AtrcLink,
	AtrcModal,
	AtrcSpinner,
	AtrcText,
	AtrcList,
	AtrcLi,
} from 'atrc';

/* Local */
// Recursive component to render the file tree
const FileTree = ({ data, name }) => {
	if (typeof data === 'object' && data.name && data.url) {
		return (
			<AtrcWrap style={{ paddingLeft: '20px' }}>
				<AtrcLink
					href={data.url}
					target='_blank'
					rel='noopener noreferrer'>
					{data.name}
				</AtrcLink>
			</AtrcWrap>
		);
	}

	return (
		<AtrcWrap style={{ paddingLeft: '20px' }}>
			<AtrcWrap style={{ cursor: 'pointer', fontWeight: 'bold' }}>
				{name}
			</AtrcWrap>
			<AtrcWrap>
				{Object.keys(data).map((key) => (
					<FileTree
						key={key}
						name={key}
						data={data[key]}
					/>
				))}
			</AtrcWrap>
		</AtrcWrap>
	);
};

const ModelThemeJson = ({ setIsOpenThemeJson, postId }) => {
	const { themeJsonAllowed } = PatternsStoreLocalize;
	const [isLoading, setIsLoading] = useState(true);

	const [notice, setNotice] = useState();
	const [themeJsonData, setThemeJsonData] = useState();
	const [uploading, setUploading] = useState(false);
	const [error, setError] = useState(null);

	const getThemeJsonPackage = async () => {
		const getData = await AtrcApis.doApi({
			key: 'patternCustomThemeJson',
			type: 'getItem',
			rowId: postId,
		});
		setThemeJsonData(getData.themeJsonPackage);
		setIsLoading(false);
	};

	const uploadThemeJsonPackage = async (event) => {
		const file = event.target.files[0];

		if (!file) {
			setError(__('No files selected.', 'patterns-store'));
			return;
		}

		const validMimeTypes = [
			'application/zip',
			'application/x-zip-compressed',
			'multipart/x-zip',
			'application/x-compressed',
		];
		if (!validMimeTypes.includes(file.type)) {
			setError(__('Please upload a valid zip file.', 'patterns-store'));
			return;
		}

		setUploading(true);
		setError(null);

		const formData = new FormData();
		formData.append('themeJsonPackage', file);

		try {
			const getData = await AtrcApis.doApi({
				key: 'patternCustomThemeJson',
				type: 'updateItem',
				rowId: postId,
				data: formData,
			});
			console.log(getData);
			return;

			const result = await response.json();

			if (result.success) {
				setFileList(result.files);
			} else {
				setError('Failed to upload theme.');
			}
		} catch (error) {
			setError('Error uploading theme: ' + error.message);
		} finally {
			setUploading(false);
		}
	};

	useEffect(() => {
		if (postId) {
			getThemeJsonPackage();
		}
	}, [postId]);

	console.log(themeJsonData);
	const exampleFilePaths = {
		0: {
			name: 'theme.json',
			url: '#',
		},
		assets: {
			fonts: [
				{
					name: 'roboto_italic_100.ttf',
					url: '#',
				},
				{
					name: 'roboto_italic_300.ttf',
					url: '#',
				},
			],
		},
	};

	return (
		<AtrcModal
			bodyOpenClassName='ps-modal__open'
			onRequestClose={() => setIsOpenThemeJson(false)}
			title={__('Theme.json package', 'patterns-store')}
			isFullScreen={true}>
			{isLoading ? (
				<AtrcSpinner />
			) : (
				<AtrcWrap className='at-flx'>
					{themeJsonData ? (
						<FileTree
							name={__('Files', 'patterns-store')}
							data={themeJsonData}
						/>
					) : null}
					<AtrcWrap>
						<AtrcNotice
							autoDismiss={false}
							isDismissible={false}>
							<AtrcText tag='h4'>
								{__('Theme JSON package guidelines', 'patterns-store')}
							</AtrcText>
							<AtrcText>
								{__(
									'To ensure smooth processing of your theme JSON package zip file, please follow these guidelines:',
									'patterns-store'
								)}
							</AtrcText>
							<AtrcList>
								<AtrcLi>
									<strong>
										{__('Allowed file extensions:', 'patterns-store')}
									</strong>
									{themeJsonAllowed.extensions.join(', ')}
								</AtrcLi>
								<AtrcLi>
									<strong>
										{__('Allowed directories:', 'patterns-store')}
									</strong>
									{themeJsonAllowed.directories.join(', ')}
								</AtrcLi>
							</AtrcList>
							<AtrcText>
								{__('Example folder structure:', 'patterns-store')}
							</AtrcText>
							<FileTree
								name={__('Folder', 'patterns-store')}
								data={exampleFilePaths}
							/>
							<AtrcText>
								{__(
									'Please make sure that your zip file adheres to these guidelines. Any files or directories outside of these specifications may lead to processing errors.',
									'patterns-store'
								)}
							</AtrcText>
						</AtrcNotice>
						<FormFileUpload
							accept='.zip'
							onChange={uploadThemeJsonPackage}>
							{__('Upload new theme.json package', 'patterns-store')}
						</FormFileUpload>
					</AtrcWrap>
				</AtrcWrap>
			)}
		</AtrcModal>
	);
};

export default ModelThemeJson;
