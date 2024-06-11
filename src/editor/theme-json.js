/* WordPress */
import { __ } from '@wordpress/i18n';
import { useState, useEffect } from '@wordpress/element';
import { FormFileUpload } from '@wordpress/components';

/* Library */
import classNames from 'classnames';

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
	AtrcIconSvg,
	AtrcHr,
} from 'atrc';

/* Local */
// Recursive component to render the file tree
const FileTree = ({ data, name = '' }) => {
	if (typeof data === 'object' && data.name && data.url) {
		return (
			<AtrcLi className='ps-tree-folder-file at-flx at-al-itm-ctr at-gap at-m'>
				<AtrcIconSvg
					className={classNames('ps-tree-folder-file-icon')}
					svg='<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16">
                 <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5z"/></svg>'
				/>
				<AtrcLink
					className={classNames('ps-tree-folder-file-lnk')}
					href={data.url}
					target='_blank'
					rel='noopener noreferrer'>
					{data.name}
				</AtrcLink>
			</AtrcLi>
		);
	}

	if (name) {
		return (
			<>
				<AtrcLi className={classNames('ps-tree-folder', 'at-m')}>
					<AtrcWrap
						className={classNames(
							'ps-tree-folder-ttl',
							'at-flx',
							'at-al-itm-ctr',
							'at-gap'
						)}>
						<AtrcIconSvg
							className={classNames('ps-tree-folder-ttl-icon')}
							svg='<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16">
                            <path d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a2 2 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139q.323-.119.684-.12h5.396z" /></svg>'
						/>

						<AtrcText
							tag='h6'
							className={classNames('ps-tree-folder-ttl-txt', 'at-m')}>
							{name}
						</AtrcText>
					</AtrcWrap>

					<FileTree
						name=''
						data={data}
					/>
				</AtrcLi>
			</>
		);
	}

	if (Object.keys(data)) {
		return (
			<AtrcList
				className={classNames(
					'ps-tree',
					'at-flx',
					'at-flx-col',
					'at-gap',
					'at-m'
				)}>
				{Object.keys(data).map((key) => (
					<FileTree
						key={key}
						name={key}
						data={data[key]}
					/>
				))}
			</AtrcList>
		);
	}

	return null;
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
			className={classNames('ps-theme-json-modal')}
			bodyOpenClassName='ps-modal__open'
			onRequestClose={() => setIsOpenThemeJson(false)}
			title={__('Theme.json package', 'patterns-store')}
			isFullScreen={true}>
			{isLoading ? (
				<AtrcSpinner />
			) : (
				<AtrcWrap className={classNames('at-row')}>
					<AtrcWrap className={classNames('at-col-3')}>
						<AtrcWrap
							className={classNames(
								'ps-theme-json-modal-sidebar',
								'at-p',
								'at-bdr',
								'at-h'
							)}>
							<>
								<AtrcText
									tag='h6'
									className={classNames('at-m', 'ps-tree-ttl')}>
									{__('Folder', 'patterns-store')}
								</AtrcText>
								{themeJsonData ? <FileTree data={themeJsonData} /> : null}
							</>
						</AtrcWrap>
					</AtrcWrap>
					<AtrcWrap className={classNames('at-col-9')}>
						<AtrcWrap
							className={classNames('ps-theme-json-modal-main', 'at-p')}>
							<AtrcText
								tag='h3'
								className={classNames('ps-theme-json-modal-main-ttl', 'at-m')}>
								{__('Theme JSON package guidelines', 'patterns-store')}
							</AtrcText>

							<AtrcText>
								{__(
									'To ensure smooth processing of your theme JSON package zip file, please follow these guidelines:',
									'patterns-store'
								)}
							</AtrcText>

							<AtrcList className={classNames('ps-file-type-info', 'at-m')}>
								<AtrcLi>
									<AtrcText tag='span'>
										{__('Allowed file extensions : ', 'patterns-store')}
										<AtrcWrap
											tag='span'
											className={classNames('ps-allowed-types')}>
											{themeJsonAllowed.extensions.join(', ')}
										</AtrcWrap>
									</AtrcText>
								</AtrcLi>
								<AtrcLi>
									<AtrcText tag='span'>
										{__('Allowed directories : ', 'patterns-store')}
										<AtrcWrap
											tag='span'
											className={classNames('ps-allowed-types')}>
											{themeJsonAllowed.directories.join(', ')}
										</AtrcWrap>
									</AtrcText>
								</AtrcLi>
							</AtrcList>

							<AtrcHr />
							<AtrcText tag='h6'>
								{__('Example folder structure : ', 'patterns-store')}
							</AtrcText>

							<AtrcWrap className={classNames('ps-file-structure', 'at-m')}>
								<AtrcText
									tag='h6'
									className={classNames('at-m', 'ps-tree-ttl')}>
									{__('Folder', 'patterns-store')}
								</AtrcText>
								<FileTree data={exampleFilePaths} />
							</AtrcWrap>
							<AtrcHr />

							<AtrcNotice
								status='warning'
								isDismissible={false}>
								<AtrcText className={classNames('at-m')}>
									{__(
										'Please make sure that your zip file adheres to these guidelines. Any files or directories outside of these specifications may lead to processing errors.',
										'patterns-store'
									)}
								</AtrcText>
							</AtrcNotice>

							<AtrcWrap className={classNames('at-flx', 'at-al-itm-ctr')}>
								<FormFileUpload
									isPrimary
									accept='.zip'
									onChange={uploadThemeJsonPackage}>
									{__('Upload new theme.json package', 'patterns-store')}
								</FormFileUpload>
								<AtrcSpinner variant='inline' />
							</AtrcWrap>
						</AtrcWrap>
					</AtrcWrap>
				</AtrcWrap>
			)}
		</AtrcModal>
	);
};

export default ModelThemeJson;
