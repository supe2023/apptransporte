import Vue from 'vue';
import Vuex from 'vuex';
import createPersistedState from 'vuex-persistedstate';
Vue.use(Vuex);

import auth from './store/modules/auth';
import util from './store/modules/util';

export default new Vuex.Store({
    modules:{
        auth,
        util,
    },
    plugins: [createPersistedState({
        /* Check All Options You Can Pass At this Link */
        /* https://github.com/robinvdvleuten/vuex-persistedstate#createpersistedstateoptions */
        key: 'vuex',
        // Declare All The State We Want to Persist (use dot anotation for object.key)
        paths: ['auth']
    })]
})
