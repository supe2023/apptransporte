require('./bootstrap');

import Vue from 'vue';
import router from './router';
import App from './App.vue';
import vuetify from './vuetify';
import VueMask from 'v-mask';
import store from './store';
import { sync } from 'vuex-router-sync';

Vue.use(VueMask);

sync(store, router)

window.vm = new Vue({
    store,
    router,
    vuetify,
    el: '#app',
    template: '<App/>',
    components: { App },
});