/* WordPress */
import { useEffect } from '@wordpress/element';

/* Library */
import { useNavigate, useLocation } from 'react-router-dom';

/*Inbuilt*/
import { Form } from '../organisms';

/*Local*/
const Create = (props) => {
	const { item } = props;
	/*Redirect to edit page if in create page and have id*/
	const location = useLocation();
	const navigate = useNavigate();
	useEffect(() => {
		if (item && item.id && location.pathname.includes('create')) {
			navigate(location.pathname.replace('create', `edit/${item.id}`));
		}
	}, [item, location.pathname]);

	return <Form {...props} />;
};

export default Create;
