/* WordPress */

/* Library */
import classNames from 'classnames';

/*Atrc*/
import { AtrcModal, AtrcWrap, AtrcSpinner } from 'atrc';

/* Inbuilt */

/*Local*/
const ModalLoading = () => {
    const style = {
        width: '100%',
        height: '100%',
    };
    return (
        <AtrcModal
            className='ps-preview__modal'
            __experimentalHideHeader={true}
            bodyOpenClassName='ps-preview__modal-open'
            isFullScreen={true}
            isDismissible={false}
            shouldCloseOnClickOutside={false}
            style={style}>
            <AtrcWrap
                className={classNames(
                    'at-trs',
                    'at-p',
                    'at-pos',
                    'at-h',
                    'at-w',
                    'ps-preview__modal--main',
                    'at-bg-cl',
                    'at-tf',
                )}>
                <AtrcSpinner />
            </AtrcWrap>
        </AtrcModal>
    )
};

export default ModalLoading;
