import { createRouter, createWebHistory } from 'vue-router'

// Layout
import MainLayout from '../layouts/MainLayout.vue'

// Views
import Home from '../views/Home.vue'
import Login from '../views/auth/Login.vue'
import Register from '../views/auth/Register.vue'
import ProductList from '../components/productos/ProductList.vue'
import ProductDetail from '../components/productos/ProductDetail.vue'
import ShoppingCart from '../components/cart/ShoppingCart.vue'
import Checkout from '../views/checkout/Checkout.vue'
import Profile from '../views/user/Profile.vue'
import Orders from '../views/user/Orders.vue'

const routes = [
  {
    path: '/',
    component: MainLayout,
    children: [
      { path: '', name: 'home', component: Home },
      { path: 'productos', name: 'productos', component: ProductList },
      { path: 'productos/:id', name: 'producto-detalle', component: ProductDetail, props: true },
      { path: 'carrito', name: 'carrito', component: ShoppingCart },
      { path: 'checkout', name: 'checkout', component: Checkout },
      { path: 'perfil', name: 'perfil', component: Profile },
      { path: 'pedidos', name: 'pedidos', component: Orders }
    ]
  },
  { path: '/login', name: 'login', component: Login },
  { path: '/registro', name: 'registro', component: Register }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
