import numberFormat from './numberFormat';
import removeNullProps from './removeNullProps';

Vue.use(numberFormat,{
    mixins: Vue.filter('numberFormat', numberFormat)
});

Vue.use(removeNullProps,{
    mixins: Vue.filter('removeNullProps', removeNullProps)
});
