import axios from 'axios'

export default {
  namespaced: true,

  state: () => ({
    user: null,
    token: localStorage.getItem('token')
  }),

  getters: {
    user: state => state.user,
    token: state => state.token,
    isAuthenticated: state => !!state.token,
    isAdmin: state => state.user?.rol === 'admin'
  },

  mutations: {
    SET_USER(state, user) {
      state.user = user
    },

    SET_TOKEN(state, token) {
      state.token = token
      if (token) {
        localStorage.setItem('token', token)
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
      } else {
        localStorage.removeItem('token')
        delete axios.defaults.headers.common['Authorization']
      }
    }
  },

  actions: {
    async login({ commit }, credentials) {
      try {
        const response = await axios.post('/api/auth/login', credentials)
        const { user, token } = response.data
        commit('SET_USER', user)
        commit('SET_TOKEN', token)
        return true
      } catch (error) {
        console.error('Error de login:', error)
        throw error
      }
    },

    async register({ commit }, userData) {
      try {
        const response = await axios.post('/api/auth/register', userData)
        const { user, token } = response.data
        commit('SET_USER', user)
        commit('SET_TOKEN', token)
        return true
      } catch (error) {
        console.error('Error de registro:', error)
        throw error
      }
    },

    async logout({ commit }) {
      try {
        await axios.post('/api/auth/logout')
      } catch (error) {
        console.error('Error al cerrar sesión:', error)
      } finally {
        commit('SET_USER', null)
        commit('SET_TOKEN', null)
      }
    },

    async fetchUser({ commit }) {
      try {
        const response = await axios.get('/api/auth/user')
        commit('SET_USER', response.data)
      } catch (error) {
        console.error('Error al obtener usuario:', error)
        commit('SET_USER', null)
        commit('SET_TOKEN', null)
      }
    },

    async updateProfile({ commit }, userData) {
      try {
        const response = await axios.put('/api/auth/profile', userData)
        commit('SET_USER', response.data)
        return true
      } catch (error) {
        console.error('Error al actualizar perfil:', error)
        throw error
      }
    },

    initialize({ commit, dispatch }) {
      const token = localStorage.getItem('token')
      if (token) {
        commit('SET_TOKEN', token)
        dispatch('fetchUser')
      }
    }
  }
}