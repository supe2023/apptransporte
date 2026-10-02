import Http from '../../forms/http'
const state = {
    items: [],
    model: {},
    modelName: 'api/auth/permission',
}
const getters = {
    getItems: state => state.items,
    getModel: state => state.model,
}

const actions = {

    async index({ state, commit }) {
        try {
            const payload = await Http.get(state.modelName)
            commit('setitems', payload)
        } catch (e) {
            commit('util/showError', e, { root: true })
        }
    },
}

const mutations = {

    setitems(state, payload) {
        state.items = payload
    },   
}

export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations
}