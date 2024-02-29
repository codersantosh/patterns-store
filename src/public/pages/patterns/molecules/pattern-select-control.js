/* WordPress */
import { useViewportMatch } from '@wordpress/compose';

/* Atrc */
import { AtrcControlSelect } from 'atrc';

/* Internal */
const PatternSelectControl = ({
	defaultValue,
	label,
	param,
	options,
	value,
	setQueryArgs,
}) => {
	const hideLabel = useViewportMatch('medium', '>=');

	if (!options) {
		return null;
	}

	return (
		<AtrcControlSelect
			label={label}
			hideLabelFromVision={hideLabel}
			value={value}
			options={options}
			onChange={(newValue) => {
				setQueryArgs({
					[param]: newValue,
				});
			}}
		/>
	);
};

export default PatternSelectControl;
