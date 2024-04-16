/* WordPress */
import { useMemo } from '@wordpress/element';

/* Atrc */
import { AtrcWrap } from 'atrc';

/* Internal */
import Pattern from './pattern';
import EmptyResult from '../../pages/patterns/organisms/not-found';
import PatternsStoreGetColClasses from '../../utils';

/* Local */
function PatternsGrid(props) {
	const { patterns, ...defaultProps } = props;

	if (!patterns || !patterns.length) {
		return <EmptyResult />;
	}

	const atColClasses = useMemo(() => {
		return PatternsStoreGetColClasses(patterns.length);
	}, [patterns]);

	return (
		<AtrcWrap className='at-row at-gap'>
			{patterns &&
				patterns.map((post) => (
					<Pattern
						className={atColClasses}
						key={post.id}
						pattern={post}
						{...defaultProps}
					/>
				))}
		</AtrcWrap>
	);
}
export default PatternsGrid;
