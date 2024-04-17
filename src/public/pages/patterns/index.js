/* Atrc */
import { AtrcApplyWithItems } from 'atrc/packages/data';
import { AtrcSpinner } from 'atrc';

/* Inbuilt */
import PatternsLists from './lists';

/* Local */
const PatternsListsWrap = (props) => {
	const {
		items,
		totalPages,
		countQueryItems,
		queryArgs,
		setQueryArgs,
		categories = [],
		isArchive = false,
	} = props;

	if (null === totalPages) {
		return <AtrcSpinner />;
	}

	const setQueryArgsWithHiddenData = (args) => {
		setQueryArgs(args);
	};

	return (
		<PatternsLists
			patterns={items}
			categories={categories}
			totalPages={totalPages}
			countQueryItems={countQueryItems}
			queryArgs={queryArgs}
			isArchive={isArchive}
			setQueryArgs={setQueryArgsWithHiddenData}
		/>
	);
};
const PatternsListsWithHoc = AtrcApplyWithItems(PatternsListsWrap);

const InitPatternsLists = ({ categories, isArchive = false }) => {
	return (
		<PatternsListsWithHoc
			atrcStore='patterns-store'
			atrcStoreKey='pwpGbp'
			hiddenQueryArgsData={{
				categories: categories,
			}}
			categories={categories}
			isArchive={isArchive}
		/>
	);
};

const PatternsWithCategories = (props) => {
	const { items, isLoading } = props;
	if (isLoading) {
		return <AtrcSpinner />;
	}

	return <InitPatternsLists categories={items} />;
};

const PatternsWithCategoriesWithHoc = AtrcApplyWithItems(
	PatternsWithCategories
);

const InitPatternsWithCategoriesWithHoc = () => {
	/* For  archive page no need of filter of categories*/

	if (
		window.patternsStoreData.patterns_store_archive &&
		window.patternsStoreData.patterns_store_archive.archive_type
	) {
		return (
			<InitPatternsLists
				categories={[]}
				isArchive={true}
			/>
		);
	}

	return (
		<PatternsWithCategoriesWithHoc
			atrcStore='patterns-store'
			atrcStoreKey='pwpGbpCategory'
		/>
	);
};
export default InitPatternsWithCategoriesWithHoc;
