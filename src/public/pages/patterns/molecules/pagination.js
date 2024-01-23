/* WordPress */
import { sprintf } from '@wordpress/i18n';
import { getQueryString, getPathAndQueryString } from '@wordpress/url';

/* Atrc */
import { AtrcPublicPagination } from 'atrc';

/* Inbuilt */
export default function Pagination({
	currentPage = 1,
	onNavigation,
	totalPages,
	param,
	setQueryArgs,
}) {
	if (!totalPages || totalPages <= 1) {
		return null;
	}

	const path = getPathAndQueryString(window.location.href);
	const queryString = getQueryString(path) ? '?' + getQueryString(path) : '';
	const basePath = path.replace(queryString, '').replace(/page\/\d+\/?/, '');

	const urlFormat = `${basePath}page/%s/`;

	const getPageUrl = (page) => {
		const pageUrl = page === 1 ? `${basePath}` : sprintf(urlFormat, page);
		return `${pageUrl}${queryString}`;
	};

	const onClick = (event, page) => {
		event.preventDefault();
		if ('function' === typeof onNavigation) {
			onNavigation();
			setQueryArgs({
				[param]: page,
			});
		}
	};

	return (
		<AtrcPublicPagination
			totalPages={totalPages}
			currentPage={parseInt(currentPage) || 1}
			doPagination={(event, page) => {
				console.log(page);
				onClick(event, page);
			}}
			getPageUrl={(page) => getPageUrl(page)}
		/>
	);
}
