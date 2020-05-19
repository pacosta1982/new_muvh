import numberFormat from './filters';

Vue.use(numberFormat,{
    mixins: Vue.filter('numberFormat', numberFormat)
});
