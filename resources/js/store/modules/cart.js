export default {
  namespaced: true,

  state: () => ({
    items: []
  }),

  getters: {
    items: state => state.items,
    itemCount: state => state.items.reduce((count, item) => count + item.cantidad, 0),
    total: state => state.items.reduce((total, item) => total + (item.precio * item.cantidad), 0)
  },

  mutations: {
    ADD_ITEM(state, item) {
      const existingItem = state.items.find(i => i.id === item.id)
      if (existingItem) {
        existingItem.cantidad += item.cantidad
      } else {
        state.items.push(item)
      }
    },

    UPDATE_QUANTITY(state, { id, cantidad }) {
      const item = state.items.find(i => i.id === id)
      if (item) {
        item.cantidad = cantidad
      }
    },

    REMOVE_ITEM(state, id) {
      const index = state.items.findIndex(item => item.id === id)
      if (index > -1) {
        state.items.splice(index, 1)
      }
    },

    CLEAR_CART(state) {
      state.items = []
    }
  },

  actions: {
    addItem({ commit }, item) {
      commit('ADD_ITEM', item)
    },

    updateQuantity({ commit }, { id, cantidad }) {
      commit('UPDATE_QUANTITY', { id, cantidad })
    },

    removeItem({ commit }, id) {
      commit('REMOVE_ITEM', id)
    },

    clearCart({ commit }) {
      commit('CLEAR_CART')
    }
  }
}