/* WordPress */
import { useViewportMatch } from '@wordpress/compose';

/* Atrc */
import { AtrcSelect } from 'atrc';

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
		<AtrcSelect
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
