/* WordPress */
import { __ } from '@wordpress/i18n';

import { useEffect } from '@wordpress/element';

/* Library */
import { useParams } from 'react-router-dom';

import { isEmpty, find } from 'lodash';

/*Atrc*/
import { AtrcWrap, AtrcSpinner } from 'atrc';

/*Inbuilt*/
import { Form } from '../organisms';

/*Local*/
const Edit = (props) => {
	const { items, item, getItem, setItem } = props;

	const { id } = useParams(),
		itemId = parseInt(id);

	useEffect(() => {
		if (items && (!item || isEmpty(item) || item.id !== itemId)) {
			const singleItem = find(items, (itm) => itm.id === parseInt(id));
			if (!singleItem) {
				getItem(itemId);
			} else {
				setItem(singleItem);
			}
		}
	}, [items]);

	if (!item || !item.id) {
		return <AtrcSpinner />;
	}

	if (item.id !== itemId) {
		return 'from here';
	}

	return (
		<>
			{item.notFound ? (
				<AtrcWrap>{__('Nothing found')}</AtrcWrap>
			) : (
				<Form {...props} />
			)}
		</>
	);
};

export default Edit;
