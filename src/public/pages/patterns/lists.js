/* WordPress */
import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/* Atrc */
import {
	AtrcWrap,
	AtrcFooter,
	AtrcWireFrameHeaderContentFooter,
	AtrcPrefix,
	AtrcWireFrameSidebarContent,
	AtrcButton,
	AtrcButtonGroup,
} from 'atrc';

/* Inbuilt */
/* HOC */
import withPreviewPattern from '../../components/pattern-preview/hoc-preview-pattern';

/* Hooks */
import useFocusOnNavigation from '../../hooks/use-focus-on-navigation';

/* Components */
import PatternsGrid from '../../components/patterns-grid';

/* Local Molecules */
import CategoriesSelectList from './molecules/categories-select-list';
import PatternSelectControl from './molecules/pattern-select-control';
import PatternSearch from './molecules/search';
import Pagination from './molecules/pagination';

/* Local */
const PatternsGridWithPreview = withPreviewPattern(PatternsGrid);

const Lists = (props) => {
	const {
		patterns,
		categories,
		totalPages,
		countQueryItems,
		queryArgs,
		setQueryArgs,
	} = props;

	if (countQueryItems === undefined) {
		return '';
	}
	const [catOpts, setCatOpt] = useState(false);

	const [ref, onNavigation] = useFocusOnNavigation();

	useEffect(() => {
		const newCatOpts = [];
		categories &&
			categories.forEach((cat) => {
				newCatOpts.push({
					label: cat.name,
					value: cat.slug,
				});
			});
		setCatOpt(newCatOpts);
	}, [categories]);

	return (
		<AtrcWireFrameSidebarContent
			wrapProps={{
				tag: 'div',
				// className: 'at-ctnr',
			}}
			renderContent={
				<AtrcWireFrameHeaderContentFooter
					renderHeader={
						<AtrcWrap
							className={classNames('at-flx', 'at-al-itm-ctr', 'at-gap')}>
							<AtrcButtonGroup className={classNames('at-flx-grw-1')}>
								<AtrcButton
									variant='light'
									isActive={'patterns' !== queryArgs['product-type']}
									onClick={() =>
										setQueryArgs({
											'product-type': 'pattern-kits',
										})
									}>
									{__('Pattern Kits', 'patterns-store')}
								</AtrcButton>
								<AtrcButton
									variant='light'
									isActive={'patterns' === queryArgs['product-type']}
									onClick={() =>
										setQueryArgs({
											'product-type': 'patterns',
										})
									}>
									{__('Patterns', 'patterns-store')}
								</AtrcButton>
							</AtrcButtonGroup>
							<AtrcWrap>
								<PatternSelectControl
									label={__('Filter by', 'patterns-store')}
									param='type'
									defaultValue=''
									options={[
										{
											label: __('All', 'patterns-store'),
											value: '',
										},
										{
											label: __('Pro', 'patterns-store'),
											value: 'pro',
										},
										{
											label: __('Free', 'patterns-store'),
											value: 'free',
										},
									]}
									setQueryArgs={setQueryArgs}
									value={queryArgs && queryArgs.type}
								/>
							</AtrcWrap>
							<PatternSearch
								label={__('Search patterns', 'patterns-store')}
								param='search'
								setQueryArgs={setQueryArgs}
								value={queryArgs && queryArgs.search}
							/>
						</AtrcWrap>
					}
					renderContent={<PatternsGridWithPreview patterns={patterns} />}
					renderFooter={
						<AtrcFooter
							className={classNames(
								AtrcPrefix('footer-tbl'),
								'at-flx',
								'at-p',
								'at-jfy-cont-end'
							)}>
							{/* pagination */}
							<Pagination
								totalPages={parseInt(totalPages)}
								currentPage={parseInt(queryArgs.page) || 1}
								onNavigation={onNavigation}
								setQueryArgs={setQueryArgs}
								param='page'
							/>
						</AtrcFooter>
					}
					headerProps={{
						className: 'ps-card ps-hdr-fl at-bg-white at-p at-bdr at-m',
					}}
					allowHeaderRow={false}
					allowHeaderCol={false}
					allowContentRow={false}
					allowContentCol={false}
					allowFooterRow={false}
					allowFooterCol={false}
				/>
			}
			renderSidebar={
				<CategoriesSelectList
					options={catOpts}
					setQueryArgs={setQueryArgs}
					value={queryArgs && queryArgs.categories}
					param='categories'
				/>
			}
			rowProps={{
				className: classNames(AtrcPrefix('m-0'), 'at-m'),
			}}
			contentProps={{
				contentCol: 'at-col-9',
			}}
			sidebarProps={{
				sidebarCol: 'at-col-3',
			}}
		/>
	);
};

export default withPreviewPattern(Lists);
