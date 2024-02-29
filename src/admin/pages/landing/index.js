/* WordPress */
import { __, sprintf } from '@wordpress/i18n';

import { useContext } from '@wordpress/element';

/* Library */
import { cloneDeep } from 'lodash';

/*Atrc*/
import { AtrcLandingTemplate1, AtrcPrefix } from 'atrc';

import {
	BsFiles,
	BsCameraVideo,
	BsHeadset,
	BsChatLeftText,
	BsBook,
	BsFileRichtext,
	BsPuzzle,
	BsFillGearFill,
	BsPencilSquare,
	BsTools,
	BsType,
	BsInfoCircle,
	BsDroplet,
	BsPalette2,
	BsPencil,
	BsAward,
} from 'react-icons/bs';

/* Inbuilt */
import { AtrcReduxContextData } from '../../routes';

/* Local */
const Landing = () => {
	const data = useContext(AtrcReduxContextData);
	const { lsSettings, lsUpdateSetting, lsSaveSettings } = data;

	const whiteLabel = {
		name: 'Patterns Store',

		logo:
			// eslint-disable-next-line no-undef
			PatternsStoreLocalize.PATTERNS_STORE_URL + 'assets/img/logo-200-200.png',
		pluginUrl: 'https://patternswp.com/',
		supportUrl: 'https://patternswp.com/',
		email: 'supports@patternswp.com',
		location: __('Kathmandu, Nepal', 'patterns-store'),
		facebook: 'https://www.facebook.com/Patternswp-101644588836371',
		twitter: 'https://twitter.com/PatternsWP',
		// eslint-disable-next-line no-undef
		changelog: PatternsStoreLocalize.changelog,
	};

	/* Notice */
	whiteLabel.notice = {
		on: lsSettings.gs1,
		text: sprintf(
			// translators: %d: number of variations
			__(
				`Congratulations on choosing the %s for your website development. This plugin is designed to help you quickly and efficiently build your patters store ie patterns and patterns kits. To ensure a smooth process, we recommend taking a few minutes to read the following information on how the plugin works. This page is not just another "getting started" page, but rather a comprehensive resource that will help you save hundreds of hours in the long run.Please read it carefully to fully understand the plugin's capabilities and how to use them effectively.`,
				'patterns-store'
			),
			whiteLabel.name
		),
		onRemove: () => {
			const localStorageClone = cloneDeep(lsSettings);
			localStorageClone.gs1 = !localStorageClone.gs1;
			lsSaveSettings(localStorageClone);
		},
	};

	/*Banner */
	whiteLabel.banner = {
		leadText: sprintf(
			__(
				`Congratulations! You've successfully installed %1$s and it's ready for you to embark on crafting captivating designs for your users.`,
				'patterns-store'
			),
			whiteLabel.name,
			whiteLabel.name,
			whiteLabel.name
		),
		normalText: sprintf(
			__(
				`If you have any questions or need assistance, please don't hesitate to contact us for support. The %s plugin caters to WordPress developers and designers seeking to create and display patterns and pattern kits for their users or clients. It is specifically crafted to facilitate the development and showcasing of various design elements within the WordPress platform. It seamlessly integrates with the Easy Digital Download Plugin (EDD), a free plugin that enables you to display patterns for free. If you decide to sell patterns, you can upgrade to the premium version of %s. We hope you enjoy using %s and we can't wait to see the amazing designs you offer with it.`,
				'patterns-store'
			),
			whiteLabel.name,
			whiteLabel.name,
			whiteLabel.name
		),
		buttons: [
			{
				text: __('Get started', 'patterns-store'),
				url: 'https://patternswp.com/',
				target: '__blank',
			},
			{
				text: __('Docmentation', 'patterns-store'),
				url: 'https://patternswp.com/',
				target: '__blank',
			},
			{
				text: __('Get premium', 'patterns-store'),
				url: 'https://patternswp.com/',
				target: '__blank',
			},
		],
		image:
			'https://www.cosmoswp.com/wp-content/uploads/2019/11/starter-sites-1.png',
	};

	/* Banner columns */
	whiteLabel.bannerColumns = [
		{
			icon: BsFiles,
			title: __('Create Patterns', 'patterns-store'),
			class: AtrcPrefix('bg-grad-1'),
		},
		{
			icon: BsPuzzle,
			title: __('Bundle to Patterns Kits', 'patterns-store'),
			class: AtrcPrefix('bg-grad-2'),
		},
		{
			icon: BsFileRichtext,
			title: __('Start for free or sell them', 'patterns-store'),
			class: AtrcPrefix('bg-grad-3'),
		},
	];

	/* Banner columns */
	whiteLabel.links = [
		{
			icon: BsBook,
			title: __('Knowledge base', 'patterns-store'),
			subtitle: sprintf(
				// translators: %s: plugin name
				__(
					`The utilization of %s can be facilitated by perusing comprehensive and well-documented articles.`,
					'patterns-store'
				),
				whiteLabel.name
			),
			buttonLink: 'https://patternswp.com/',
			buttonText: __('Visit knowledge base', 'patterns-store'),
		},
		{
			icon: BsChatLeftText,
			title: __('Community', 'patterns-store'),
			subtitle: __(
				`Our objective is to enhance the customer experience, therefore, we invite you to join our Facebook community where you can receive immediate support.`,
				'patterns-store'
			),
			buttonLink: 'https://patternswp.com/',
			buttonText: __('Visit knowledge base', 'patterns-store'),
		},
		{
			icon: BsHeadset,
			title: __('24x7 support', 'patterns-store'),
			subtitle: sprintf(
				// translators: %s: plugin name
				__(
					`Our support team is available 24/7 to assist you in the event that you encounter any problems while utilizing %s.`,
					'patterns-store'
				),
				name
			),
			buttonLink: 'https://patternswp.com/',
			buttonText: __('Create a ticket', 'patterns-store'),
		},
		{
			icon: BsCameraVideo,
			title: __('Video guide', 'patterns-store'),
			subtitle: __(
				'The plugin is accompanied by comprehensive video tutorials that provide practical demonstrations for most customization.',
				'patterns-store'
			),
			buttonLink: 'https://patternswp.com/',
			buttonText: __('View video guide', 'patterns-store'),
		},
	];

	/* Banner columns */
	whiteLabel.settingLinks = [
		{
			icon: BsFillGearFill,
			title: __('General settings', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsPencilSquare,
			title: __('Basic editing mode', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsTools,
			title: __('Maintenance', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsType,
			title: __('Custom fonts', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsInfoCircle,
			title: __('Custom icons', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsDroplet,
			title: __('Global styles', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsPalette2,
			title: __('Color modes', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsPencil,
			title: __('Editing modes', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsFiles,
			title: __('Patterns templates', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
		{
			icon: BsAward,
			title: __('White label', 'patterns-store'),
			link: 'https://patternswp.com/',
		},
	];

	// eslint-disable-next-line no-undef
	if ('white_label' in PatternsStoreLocalize) {
		// eslint-disable-next-line no-undef
		if (PatternsStoreLocalize.white_label.name) {
			// eslint-disable-next-line no-undef
			whiteLabel.name = PatternsStoreLocalize.white_label.name;
		}
	}
	return <AtrcLandingTemplate1 {...whiteLabel} />;
};

export default Landing;
