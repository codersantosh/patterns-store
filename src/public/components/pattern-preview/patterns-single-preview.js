/* WordPress */
import { decodeEntities } from '@wordpress/html-entities';
import { useState, useEffect } from '@wordpress/element';

/* Library */
import classNames from 'classnames';
import { cloneDeep } from 'lodash';

/* Atrc */
import { AtrcButton, AtrcImg, AtrcModal, AtrcText, AtrcWrap } from 'atrc';

/* Internal */
import Canvas from './canvas';
import PatternCopyOrMessage from '../pattern-copy-or-message';
import { addQueryArgs } from '@wordpress/url';
import Pattern from '../patterns-grid/pattern';

/* Local 
Initial product is the product which first trigger this component.
Main product is the product which details is used for the main preview for the Header part. It is required because of Pattern Kits.
Related items are patterns for pattern kits and all posts for pattern.
*/
const PatternSinglePreview = ({
	currentPattern,
	onPreviewPatternChange,
	posts = null,
}) => {
	const [initialProduct, setInitialProduct] = useState(null);
	const [mainProduct, setMainProduct] = useState(null);
	const [relatedItems, setRelatedItems] = useState(null);
	const [prevNextPattern, setPrevNextPattern] = useState({
		prev: null,
		next: null,
	});

	const [hideControl, setHideControl] = useState(false);
	const [deviceControl, setDeviceControl] = useState('');

	/* Related items are directly related to the first currentPattern that is loaded to this component,
	for pattern kis patterns and for pattern all posts.
	Also added initial Product.
	*/
	useEffect(() => {
		if (currentPattern) {
			if ('pattern-kit' === currentPattern['product-type']) {
				if (currentPattern.patterns) {
					const items = cloneDeep(currentPattern.patterns);
					items.unshift(currentPattern);
					setRelatedItems(items);
				}
			} else {
				setRelatedItems(posts);
			}
		}

		setInitialProduct(currentPattern);
		return () => {
			setRelatedItems(null);
			setInitialProduct(null);
		};
	}, []);

	/* mainProduct is initial product for Pattern Kit but each time different for Pattern*/
	useEffect(() => {
		console.log(initialProduct);
		if (initialProduct && currentPattern) {
			if ('pattern-kit' === initialProduct['product-type']) {
				setMainProduct(initialProduct);
			} else {
				setMainProduct(currentPattern);
			}
		}
	}, [initialProduct, currentPattern]);

	/* Set prev and next item */
	useEffect(() => {
		if (currentPattern && relatedItems && Array.isArray(relatedItems)) {
			const index = relatedItems.findIndex(
				(obj) => obj.id === currentPattern.id
			);

			if (index !== -1) {
				// Set prev and next based on the found index
				const prev = index > 0 ? relatedItems[index - 1] : null;
				const next =
					index < relatedItems.length - 1 ? relatedItems[index + 1] : null;

				setPrevNextPattern({
					prev,
					next,
				});
			} else {
				// Handle case when pattern is not found
				setPrevNextPattern({
					prev: null,
					next: null,
				});
			}
		} else {
			// Handle case when pattern or relatedItems are not defined
			setPrevNextPattern({
				prev: null,
				next: null,
			});
		}
	}, [currentPattern, relatedItems]);

	if (!mainProduct || !mainProduct.link) {
		return null;
	}

	const style = {
		width: '100%',
		height: '100%',
		zIndex: '999',
	};
	return (
		<AtrcModal
			className='ps-preview__modal'
			__experimentalHideHeader={true}
			isFullScreen={true}
			isDismissible={false}
			shouldCloseOnClickOutside={false}
			onRequestClose={() => onPreviewPatternChange(null)}
			style={style}>
			<AtrcWrap
				className={classNames(
					'ps-preview',
					'at-flx',
					'at-h',
					hideControl ? 'ps-hide-ctrl' : '',
					deviceControl ? 'ps-device-' + deviceControl : ''
				)}>
				<AtrcWrap className='ps-preview__sidebar at-pos at-z-idx at-trs at-w at-h at-bg at-bdr'>
					<AtrcWrap className='ps-preview__hdr'>
						<div className='ps-preview__actions'>
							<AtrcButton
								className='ps-preview__close'
								onClick={() => onPreviewPatternChange(null)}>
								Close icon
							</AtrcButton>
							<AtrcButton
								className='ps-preview__prev'
								disabled={!prevNextPattern.prev}
								onClick={() => {
									if (prevNextPattern.prev) {
										onPreviewPatternChange(prevNextPattern.prev);
									}
								}}>
								Prev icon
							</AtrcButton>
							<AtrcButton
								className='ps-preview__next'
								disabled={!prevNextPattern.next}
								onClick={() => {
									if (prevNextPattern.next) {
										onPreviewPatternChange(prevNextPattern.next);
									}
								}}>
								Next Icon
							</AtrcButton>
						</div>
					</AtrcWrap>
					{mainProduct ? (
						<AtrcWrap className='ps-preview__cont'>
							<AtrcText tag='h4'>
								{decodeEntities(mainProduct.title.rendered)}
							</AtrcText>
							<AtrcImg
								src={mainProduct.featured_images.full.url}
								alt={decodeEntities(mainProduct.title.rendered)}
							/>
							<PatternCopyOrMessage
								pattern={mainProduct}
								showGuide={false}
							/>
						</AtrcWrap>
					) : null}

					{mainProduct &&
					'pattern-kit' === mainProduct['product-type'] &&
					relatedItems ? (
						<AtrcWrap className='at-row'>
							{relatedItems &&
								relatedItems.map((post) => (
									<Pattern
										key={post.id}
										pattern={post}
										className={classNames(
											'at-col-12',
											post.id === currentPattern.id ? 'ps-active' : '',
											deviceControl ? 'ps-device-' + deviceControl : ''
										)}
										showPurchase={false}
										showSubTitle={false}
										showAuthor={false}
										showGuide={false}
										onPreviewPatternChange={onPreviewPatternChange}
										target='__blank'
									/>
								))}
						</AtrcWrap>
					) : null}

					<AtrcWrap className='ps-preview__ftr'>
						<AtrcButton
							className='ps-preview__collapse-btn'
							onClick={() => setHideControl(!hideControl)}>
							<AtrcText
								tag='span'
								className='ps-preview__collapse-arrow'></AtrcText>
							<AtrcText
								tag='span'
								className='ps-preview__collapse-lbl'>
								Hide Controls
							</AtrcText>
						</AtrcButton>
						<AtrcWrap className='ps-preview__devices-wrp'>
							<AtrcWrap className='ps-preview__devices'>
								<AtrcButton
									className='ps-preview__desktop active'
									aria-pressed='true'
									data-device='desktop'
									onClick={() => setDeviceControl('')}>
									<AtrcText
										tag='span'
										className='screen-reader-text'>
										Enter desktop preview mode
									</AtrcText>
								</AtrcButton>
								<AtrcButton
									className='ps-preview__tablet'
									aria-pressed='false'
									data-device='tablet'
									onClick={() => setDeviceControl('t')}>
									<AtrcText
										tag='span'
										className='screen-reader-text'>
										Enter tablet preview mode
									</AtrcText>
								</AtrcButton>
								<AtrcButton
									className='ps-preview__mobile'
									aria-pressed='false'
									data-device='mobile'
									onClick={() => setDeviceControl('m')}>
									<AtrcText
										tag='span'
										className='screen-reader-text'>
										Enter mobile preview mode
									</AtrcText>
								</AtrcButton>
							</AtrcWrap>
						</AtrcWrap>
					</AtrcWrap>
				</AtrcWrap>
				<AtrcWrap className='ps-preview__main at-w at-h at-pos at-z-idx'>
					<Canvas
						url={addQueryArgs(currentPattern.link, {
							view: 'ps-hdr-pattern-ftr',
						})}
					/>
				</AtrcWrap>
			</AtrcWrap>
		</AtrcModal>
	);
};

export default PatternSinglePreview;
