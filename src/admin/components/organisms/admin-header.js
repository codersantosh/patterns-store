/* WordPress */
import { __ } from '@wordpress/i18n';

import { useContext } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/*Atrc*/
import { AtrcButton, AtrcWrap, AtrcHeaderTemplate1 } from 'atrc/packages';

/* Inbuilt */
import { AtrcReduxContextData } from '../../routes';

/*Local*/
const AdminHeader = () => {
	const data = useContext(AtrcReduxContextData);

	const { lsSettings, lsSaveSettings } = data;

	const primaryNav = [
		{
			to: '/',
			children: __('Getting started', 'patterns-store'),
			end: true,
		},
		{
			to: '/settings',
			children: __('Settings', 'patterns-store'),
		},
		{
			to: '/pricing',
			children: __('Pricing', 'patterns-store'),
		},
		{
			to: '/preview-pattern',
			children: __('Preview pattern', 'patterns-store'),
		},
		{
			to: '/sites',
			children: __('Sites', 'patterns-store'),
		},
	];

	const whiteLabel = {
		logo:
			// eslint-disable-next-line no-undef
			PatternsStoreLocalize.PATTERNS_STORE_URL + 'assets/img/logo.png',
	};

	return (
		<AtrcHeaderTemplate1
			isSticky
			logo={{
				src: whiteLabel.logo,
			}}
			primaryNav={{
				navs: primaryNav,
			}}
			floatingSidebar={() => (
				<AtrcWrap className={classNames()}>
					<AtrcButton
						className={classNames()}
						onClick={() => lsSaveSettings(null)}>
						{__(
							'Show all hidden informations, notices and documentations ',
							'patterns-store'
						)}
					</AtrcButton>
				</AtrcWrap>
			)}
		/>
	);
};

export default AdminHeader;
