const getColSuffixNum = (colNum) => {
	const colNumCases = new Map([
		[5, 3],
		[1, 12],
		[2, 6],
		[3, 4],
		[4, 3],
		[6, 3],
	]);

	return colNumCases.get(colNum) || '';
};

const PatternsStoreGetColClasses = (numOfCol) => {
	let inhCls = '';

	if (!numOfCol) {
		return inhCls;
	}

	const colSuffixNum = getColSuffixNum(numOfCol);

	inhCls += colSuffixNum ? ` at-col-${colSuffixNum}` : ' at-col';

	return inhCls;
};

export default PatternsStoreGetColClasses;
