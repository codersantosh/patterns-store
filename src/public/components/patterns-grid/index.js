/* Atrc */
import { AtrcWrap } from 'atrc';

/* Internal */
import Pattern from './pattern';
import EmptyResult from '../../pages/patterns/organisms/not-found';

/* Local */
function PatternsGrid(props) {
	const { patterns, ...defaultProps } = props;

	if (!patterns || !patterns.length) {
		return <EmptyResult />;
	}
	return (
		<AtrcWrap className='at-row at-gap'>
			{patterns &&
				patterns.map((post) => (
					<Pattern
						key={post.id}
						pattern={post}
						{...defaultProps}
					/>
				))}
		</AtrcWrap>
	);
}
export default PatternsGrid;
