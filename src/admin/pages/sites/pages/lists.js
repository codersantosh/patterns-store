/* WordPress */
import { __ } from '@wordpress/i18n';

import { useMemo } from '@wordpress/element';

import { dispatch, select } from '@wordpress/data';

/* Library */
import { cloneDeep } from 'lodash';

/* Library */
import classNames from 'classnames';

/*Atrc*/
import {
	AtrcIcon,
	AtrcVideo,
	AtrcTd,
	AtrcTr,
	AtrcWrap,
	AtrcWord,
	AtrcControlFile,
	AtrcModalConfirm,
	AtrcPanelBody,
	AtrcPagination,
	AtrcFooter,
	AtrcWireFrameContentSidebar,
	AtrcWireFrameHeaderContentFooter,
	AtrcWireFrameAdvancedMultiHeaders,
	AtrcHeaderTitleButton,
	AtrcTemplateListTable,
	AtrcPrefix,
} from 'atrc';

/*Atrc*/
import { BsX, BsTrash } from 'react-sites/bs';

/*Inbuilt*/
import { Card } from '../organisms';

import { isOdd } from '../../../../utils/functions';

/* Local */
const Documentation = ({ atrcStore, atrcStoreKey, localStorage }) => {
	return (
		<AtrcWireFrameHeaderContentFooter
			headerRowProps={{
				className: classNames(AtrcPrefix('header-docs'), 'at-m'),
			}}
			renderHeader={
				<AtrcHeaderTitleButton
					className={classNames(AtrcPrefix('docs-fix'))}
					variant='docs'
					title={__('Documentation', 'patterns-store')}
					btnProps={{
						onClick: () => {
							const localStorageClone = cloneDeep(localStorage);
							localStorageClone.siteListDocs1 =
								!localStorageClone.siteListDocs1;
							dispatch(atrcStore).saveSettings(atrcStoreKey, localStorageClone);
						},

						children: (
							<>
								<AtrcIcon
									type='bootstrap'
									site={BsX}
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
						title={__('What are custom sites?', 'patterns-store')}
						initialOpen={true}>
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								"Custom sites are unique graphics or symbols that are not included in the default site libraries. They can be added to your website by uploading the site files to your server or by creating them using a design tool. Custom sites can be used to enhance your website's visual appeal and convey meaning or information in a more engaging way. However, it's important to optimize the site files for web use and consider their impact on the website's performance and load times.",
								'patterns-store'
							)}
						</AtrcWord>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__('Do all custom sites load on my site?', 'patterns-store')}
						initialOpen={false}>
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								"No, When working with custom sites, it's important to note that only the active sites are available to select on the block editor, and on the front end, only the selected sites load as SVG files. This means that not all active custom sites are loaded on the front end, only the ones that have been specifically selected. By being selective with your site choices, you can optimize your website's performance and ensure that your content is presented in the most effective and efficient way.",
								'patterns-store'
							)}
						</AtrcWord>
					</AtrcPanelBody>
					<AtrcPanelBody
						title={__('How site load on the front end?', 'patterns-store')}
						initialOpen={false}>
						<AtrcWord
							tag='p'
							className={classNames(AtrcPrefix('m-0'), 'at-m')}>
							{__(
								'Only the selected custom sites that are used on your website will be loaded on the frontend. This is because sites are typically added to a website as individual SVG file.',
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

/* Local */
const Lists = (props) => {
	const {
		isLoading,
		queryArgs,
		items,
		countAllItem,
		countQueryItems,
		totalPages,
		selectedItems,
		confirmDelete,
		setQueryArgs,
		toggleSelectAll,
		toggleSelect,
		setConfirmDelete,
		deleteItems,
		updateItem,
		insertItem,
		setItem,
	} = props;

	if (countAllItem === null) {
		return '';
	}

	const selectedIds = useMemo(() => {
		if (selectedItems && selectedItems.length > 0) {
			return selectedItems.map((itm) => itm.id);
		}
		return [];
	}, [selectedItems]);

	const bulkActions = (type) => {
		if ('delete' === type) {
			setConfirmDelete({
				ids: selectedIds,
				open: true,
			});
		}
	};
	/* local storage */
	const atrcStore = 'patterns-store';
	const atrcStoreKey = 'atomicBuilderLocal';
	const localStorage = select(atrcStore).getSettings(atrcStoreKey, false) || {};

	const hideDocs = localStorage.siteListDocs1;

	return (
		<>
			<AtrcModalConfirm
				title={
					confirmDelete && confirmDelete.ids && confirmDelete.ids.length > 1
						? __('Delete the sites', 'patterns-store')
						: __('Delete the site', 'patterns-store')
				}
				isOpen={confirmDelete && confirmDelete.open}
				onConfirm={() => deleteItems(confirmDelete.ids)}
				onCancel={() =>
					setConfirmDelete({
						ids: [],
						open: false,
					})
				}
			/>
			<AtrcWrap className={classNames('at-ctnr-fld')}>
				<AtrcWireFrameContentSidebar
					wrapProps={{
						className: classNames(AtrcPrefix('bg-white'), 'at-bg-cl'),
					}}
					renderContent={
						<AtrcWireFrameHeaderContentFooter
							renderHeader={
								<AtrcWireFrameAdvancedMultiHeaders
									allowHeader={false}
									topHeader={{
										left: [],
										right: ['custom'],
									}}
									midHeader={{
										left: ['title', 'addNew'],
										right: ['search'],
									}}
									bottomHeader={{
										left: ['bulkCheck'],
										right: ['pagination', 'listGrid'],
									}}
									custom={
										<AtrcControlFile
											label={__('Add bulk sites', 'patterns-store')}
											value={{}}
											onChange={(newVal) => {
												if (newVal && newVal.data) {
													newVal.data.forEach((itm) =>
														insertItem({
															title: itm.title,
															url: itm.url,
														})
													);
												}
											}}
											type='buttonOnly'
											frameProps={{
												title: __(
													'Select or upload svg site',
													'patterns-store'
												),
												button: {
													text: __('Select site', 'patterns-store'),
												},
												multiple: true,
												library: {
													type: ['image/svg+xml'],
												},
											}}
											addButtonProps={{
												variant: 'primary',
												text: __('Add bulk sites', 'patterns-store'),
											}}
										/>
									}
									title={{
										children: __('Custom Icons', 'patterns-store'),
									}}
									addNew={{
										to: 'create',
										children: __('Add new', 'patterns-store'),
										onClick: () => setItem({}),
									}}
									search={{
										doSearch: (userInput) =>
											setQueryArgs({ page: 1, search: userInput }),
										value: queryArgs.search || '',
									}}
									bulkCheck={{
										checkProps: {
											checked:
												0 !== items.length &&
												items.length === selectedItems.length,
											onChange: () => toggleSelectAll(),
										},
										actions: [
											{
												buttonProps: {
													onClick: () => bulkActions('delete'),
												},
												tooltipProps: {
													text: __('Delete permanently', 'patterns-store'),
												},
												siteProps: {
													type: 'bootstrap',
													site: BsTrash,
												},
											},
										],
										toggleItems: ['order', 'refresh'],
										checkedIds: selectedIds,
									}}
									order={{
										selectProps: {
											value: queryArgs.orderby,
											options: [
												{ label: 'Date', value: 'created' },
												{ label: 'Family', value: 'title' },
											],
											onChange: (orderby) => setQueryArgs({ orderby }),
										},
										buttonProps: {
											onClick: () => {
												setQueryArgs({
													order: 'asc' === queryArgs.order ? 'desc' : 'asc',
												});
											},
										},
										order: queryArgs.order,
									}}
									refresh={{
										buttonProps: {
											onClick: () => setQueryArgs({}),
										},
										isPending: isLoading,
									}}
									pagination={{
										totalItems: countQueryItems,
										doPagination: (newPage) => setQueryArgs({ page: newPage }),
										currentPage: queryArgs.page,
										totalPages,
									}}
								/>
							}
							renderContent={
								<AtrcTemplateListTable
									tHeadLabels={[
										'__blank',
										__('Name', 'patterns-store'),
										__('Url', 'patterns-store'),
										__('Author', 'patterns-store'),
										__('Version', 'patterns-store'),
										__('Date', 'patterns-store'),
										__('Actions', 'patterns-store'),
									]}
									renderTbody={
										items.length ? (
											items.map(function (itm, index) {
												return (
													<Card
														item={itm}
														key={index}
														setConfirmDelete={setConfirmDelete}
														toggleSelect={toggleSelect}
														isEven={!isOdd(index + 1)}
														selectedIds={selectedIds}
													/>
												);
											})
										) : (
											<AtrcTr
												className={classNames('at-bdr')}
												isEven>
												<AtrcTd
													className={classNames('at-p')}
													colSpan='9'>
													{__('No sites found.', 'patterns-store')}
												</AtrcTd>
											</AtrcTr>
										)
									}
								/>
							}
							renderFooter={
								<AtrcFooter
									className={classNames(
										AtrcPrefix('footer-tbl'),
										'at-p',
										'at-flx',
										'at-jfy-cont-end'
									)}>
									{/* pagination */}

									<AtrcPagination
										totalItems={countQueryItems}
										doPagination={(newPage) => setQueryArgs({ page: newPage })}
										currentPage={queryArgs.page}
										totalPages={totalPages}
										isFooter={true}
									/>
								</AtrcFooter>
							}
							allowHeaderRow={false}
							allowHeaderCol={false}
							allowContentRow={false}
							allowContentCol={false}
							allowFooterRow={false}
							allowFooterCol={false}
						/>
					}
					renderSidebar={
						!hideDocs ? (
							<Documentation
								atrcStore={atrcStore}
								atrcStoreKey={atrcStoreKey}
								localStorage={localStorage}
							/>
						) : null
					}
					rowProps={{
						className: classNames(AtrcPrefix('m-0'), 'at-m'),
					}}
					contentProps={{
						contentCol: hideDocs ? 'at-col-12' : 'at-col-9',
					}}
					sidebarProps={{
						sidebarCol: 'at-col-3',
					}}
				/>
			</AtrcWrap>
		</>
	);
};

export default Lists;
