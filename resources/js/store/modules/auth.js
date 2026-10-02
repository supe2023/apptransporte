import Http from '../../forms/http'
import Ls from '../../services/ls'
const state = {
    user: {},
    area_id: null,
    bandejas: [],
    permisos: [],
}

const getters = {
    getUser: state => state.user,
    getAreaId: state => state.area_id,
    getBandeja: state => state.bandejas.find(b => b.id == state.area_id),
    getPermisos: state => state.permisos,
    getBandejas: state => state.bandejas
}

const actions = {

    async login({ state, commit, dispatch }, form) {
        try {
            const payload = await Http.post('/api/auth/login', form);
            Ls.set('access_token', payload.token)
            await dispatch('fetchMe')
        } catch (e) {
            commit('util/showError', e, { root: true })
        }
    },
    async logout({ commit }) {
        try {
            const payload = await Http.sendForm('post', 'logout', null);
            Ls.clear()
            commit('setAreaId', null)
            commit('setBandejas', [])
            commit('setPermisos', [])
            vm.$router.push({ path: '/' })
        } catch (e) {
            console.log(e)
        }
    },
    async fetchMe({ commit }) {
        try {
            const payload = await axios.post('/api/auth/user')
            Ls.set('user', payload.data.user.name)
            Ls.set('rol', payload.data.user.role)
            commit('setUser', payload.data.user)
            commit('setPermisos', payload.data.permisos)
            if (payload.data.user.role == 'usuario_tramite') {
                vm.$router.push({ path: '/app/tramite/bandeja' })
            } else {
                vm.$router.push({ path: '/app/home' })
            }

        } catch (e) {
            console.log(e)
        }
    },
    async changePassword({ commit }, form) {
        try {
            const payload = Http.sendForm('post', 'changePassword', form);
            commit('util/showSnackbar', null, { root: true })
            vm.$router.push({ path: '/' })
        } catch (e) {
            console.log(e)
        }
    }
}

const mutations = {
    setUser: (state, payload) => {
        state.user = payload
    },
    setAreaId(state, payload) {
        state.area_id = payload
    },
    setBandejas(state, payload) {
        state.bandejas = payload
    },
    setPermisos(state, payload) {
        state.permisos = payload
    },
}

export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations
}