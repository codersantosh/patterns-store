import './data.js';

/*Atrc*/
import { AtrcRoute, AtrcRoutes } from 'atrc';
import { Lists, Single } from './pages/index.js';

/*Inbuilt*/

/*Local*/
const InitPatterns = () => {
	return (
		<>
			<AtrcRoutes>
				<AtrcRoute
					index
					element={<Lists />}
				/>
				<AtrcRoute
					exact
					path='pattern/:id'
					element={<Single />}
				/>
			</AtrcRoutes>
		</>
	);
};

export default InitPatterns;
