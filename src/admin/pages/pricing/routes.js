/* WordPress */
import { __ } from '@wordpress/i18n';
import { useContext } from '@wordpress/element';

/*Atrc*/
import {
	AtrcRoute,
	AtrcRoutes,
	AtrcNavigate,
	AtrcNav,
	AtrcWireFrameSidebarContent,
	AtrcFooterTemplate1,
	AtrcButtonSaveTemplate1,
} from 'atrc';

/*Inbuilt*/
import { Template, Plan, License, Recurring } from './pages';
import { AtrcReduxContextData } from '../../routes';

/*Local*/
const ItemRouters = () => {
	const data = useContext(AtrcReduxContextData);
	const { dbIsLoading, dbCanSave, dbSettings, dbSaveSettings } = data;
	return (
		<>
			<AtrcRoutes>
				<AtrcRoute
					index
					exact
					path='template/*'
					element={<Template />}
				/>
				<AtrcRoute
					exact
					path='plan/*'
					element={<Plan />}
				/>
				<AtrcRoute
					exact
					path='license/*'
					element={<License />}
				/>

				<AtrcRoute
					exact
					path='recurring/*'
					element={<Recurring />}
				/>
				<AtrcRoute
					path='/'
					element={
						<AtrcNavigate
							to='template'
							replace
						/>
					}
				/>
			</AtrcRoutes>
			<AtrcFooterTemplate1 useDynamicPosition={true}>
				<AtrcButtonSaveTemplate1
					isLoading={dbIsLoading}
					canSave={dbCanSave}
					text={{
						saved: __('Saved', 'patterns-store'),
						save: __('Save settings', 'patterns-store'),
					}}
					disabled={dbIsLoading || !dbCanSave}
					onClick={() => dbSaveSettings(dbSettings)}
				/>
			</AtrcFooterTemplate1>
		</>
	);
};

const InitPricing = () => {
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
							to: 'template',
							children: __('Template', 'patterns-store'),
						},
						{
							to: 'plan',
							children: __('Plan', 'patterns-store'),
						},
						{
							to: 'license',
							children: __('License', 'patterns-store'),
						},
						{
							to: 'recurring',
							children: __('Recurring', 'patterns-store'),
						},
					]}
				/>
			}
			renderContent={<ItemRouters />}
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

export default InitPricing;
