import Typograf from 'typograf';

const tp = new Typograf({ locale: ['ru'] });

// prevent single-letter words at line end
tp.enableRule('ru/nbsp/afterShortWord');

// optional but recommended
tp.enableRule('ru/dash/main');
tp.enableRule('ru/quote');

export default tp;