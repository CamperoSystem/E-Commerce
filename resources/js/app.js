import { createApp } from 'vue'
import App from './views/App.vue'
import router from './router'
// import store from './store'  // comentar si no usas Vuex
import '../css/app.css'

const app = createApp(App)

app.use(router)
// app.use(store) // activar si usas Vuex
app.mount('#app')
