/* WordPress */
import { __ } from '@wordpress/i18n';

/*Atrc*/
import {
	AtrcRoute,
	AtrcRoutes,
	AtrcNavigate,
	AtrcNav,
	AtrcWireFrameSidebarContent,
} from 'atrc';

/*Inbuilt*/
import { General, Maintenance, Advanced, Dashboard } from './pages';

/*Local*/
const IconRouters = () => {
	return (
		<AtrcRoutes>
			<AtrcRoute
				index
				exact
				path='general/*'
				element={<General />}
			/>
			<AtrcRoute
				exact
				path='advanced/*'
				element={<Advanced />}
			/>
			<AtrcRoute
				exact
				path='dashboard/*'
				element={<Dashboard />}
			/>
			<AtrcRoute
				exact
				path='maintenance/*'
				element={<Maintenance />}
			/>
			<AtrcRoute
				path='/'
				element={
					<AtrcNavigate
						to='general'
						replace
					/>
				}
			/>
		</AtrcRoutes>
	);
};

const InitIcons = () => {
	return (
		<AtrcWireFrameSidebarContent
			wrapProps={{
				tag: 'div',
				className: 'at-ctnr-fld',
			}}
			rowProps={{}}
			renderSidebar={
				<AtrcNav
					variant='vertical'
					navs={[
						{
							to: 'general',
							children: __('General', 'patterns-store'),
						},
						{
							to: 'advanced',
							children: __('Advanced', 'patterns-store'),
						},
						{
							to: 'dashboard',
							children: __('Dashboard', 'patterns-store'),
						},
						{
							to: 'maintenance',
							children: __('Maintenance', 'patterns-store'),
						},
					]}
				/>
			}
			renderContent={<IconRouters />}
			contentProps={{
				tag: 'div',
				contentCol: 'at-col-10',
			}}
			sidebarProps={{
				sidebarCol: 'at-col-2',
			}}
		/>
	);
};

export default InitIcons;
