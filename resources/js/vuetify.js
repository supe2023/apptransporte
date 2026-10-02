import Vue from 'vue';
import Vuetify from 'vuetify';

Vue.use(Vuetify)

export default new Vuetify({
    icons: {
        iconfont: 'mdi', // default - only for display purposes
    },
    theme: {
        themes:{
            light:{
                primary: '#3f51b5',
                info: '#4c86b5',
                success: '#17b535',
                secondary: '#b0bec5',
                accent: '#8c9eff',
                error: '#b71c1c',
                entidad: '#002940',
            }
        }
    }
})
