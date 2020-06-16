import './bootstrap';

import 'vue-multiselect/dist/vue-multiselect.min.css';
import flatPickr from 'vue-flatpickr-component';
import VueQuillEditor from 'vue-quill-editor';
import Notifications from 'vue-notification';
import Multiselect from 'vue-multiselect';
import VeeValidate from 'vee-validate';
import es from 'vee-validate/dist/locale/es';
import 'flatpickr/dist/flatpickr.css';
import VueCookie from 'vue-cookie';
import { Admin } from 'craftable';
import VModal from 'vue-js-modal'
import Vue from 'vue';
import {Tabs, Tab} from 'vue-tabs-component';
import VueFilterDateFormat from 'vue-filter-date-format';

import './app-components/bootstrap';
import './index';

import 'craftable/dist/ui';

import 'vue-tabs-component/docs/resources/tabs-component.css';

Vue.component('multiselect', Multiselect);

Vue.use(VeeValidate, {strict: true, locale: es});

Vue.component('datetime', flatPickr);
Vue.use(VModal, { dialog: true, dynamic: true, injectModalsContainer: true });
Vue.use(VueQuillEditor);
Vue.use(Notifications);
Vue.use(VueCookie);
Vue.use(VueFilterDateFormat);

Vue.component('tabs', Tabs);
Vue.component('tab', Tab);

new Vue({
    mixins: [Admin],
});
