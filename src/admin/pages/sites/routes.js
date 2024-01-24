import { useCallback as AtrcUseCallback } from '@wordpress/element';

import { map as AtrcMap, isEmpty as AtrcIsEmpty } from 'lodash';

/*Atrc*/
import {
	AtrcSpinner,
	AtrcNotice,
	AtrcWrapFloating,
	AtrcUseDelayFunction,
	AtrcRoute,
	AtrcRoutes,
} from 'atrc';

import { AtrcApplyWithItems } from 'atrc/packages/data';

/*Inbuilt*/
import { Create, Edit, Lists } from './pages';

/*Local*/
const SiteRouters = (props) => {
	const { countAllItem, notices, removeNotice } = props;

	/*Handling notice for all list, add and edit*/
	const useDelayedFn = AtrcUseCallback(AtrcUseDelayFunction, []);
	const { dlaFn } = useDelayedFn(removeNotice);

	if (countAllItem === null) {
		return <AtrcSpinner />;
	}

	return (
		<>
			<AtrcRoutes>
				<AtrcRoute
					index
					element={<Lists {...props} />}
				/>
				<AtrcRoute
					exact
					path={'create'}
					element={<Create {...props} />}
				/>
				<AtrcRoute
					exact
					path='edit/:id'
					element={<Edit {...props} />}
				/>
			</AtrcRoutes>
			{/*Notice is common*/}
			{!AtrcIsEmpty(notices) ? (
				<AtrcWrapFloating>
					{AtrcMap(notices, (value, key) => (
						<AtrcNotice
							key={key}
							autoDismiss={5000}
							onAutoRemove={() => {
								dlaFn(key);
							}}
							onRemove={() => removeNotice(key)}>
							{value.message}
						</AtrcNotice>
					))}
				</AtrcWrapFloating>
			) : null}
		</>
	);
};

const SiteRoutersWithHoc = AtrcApplyWithItems(SiteRouters);

const InitCustomSites = () => {
	return (
		<SiteRoutersWithHoc
			atrcStore='patterns-store'
			atrcStoreKey='sites'
		/>
	);
};
export default InitCustomSites;
