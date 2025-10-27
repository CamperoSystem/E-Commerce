<template>
  <div>
    <!-- Navbar -->
    <nav class="bg-primary-700 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <!-- Logo y Menú Principal -->
          <div class="flex items-center">
            <router-link to="/" class="text-xl font-bold">PetShop</router-link>
            <div class="hidden md:block ml-10">
              <div class="flex items-baseline space-x-4">
                <router-link to="/" class="nav-link">Inicio</router-link>
                <router-link to="/productos" class="nav-link">Productos</router-link>
                <router-link to="/categorias" class="nav-link">Categorías</router-link>
              </div>
            </div>
          </div>

          <!-- Menú Usuario -->
          <div class="flex items-center">
            <router-link v-if="!isAuthenticated" to="/login" class="nav-link">
              Iniciar Sesión
            </router-link>
            <template v-else>
              <router-link to="/carrito" class="nav-link relative">
                <span class="sr-only">Carrito</span>
                <i class="fas fa-shopping-cart"></i>
                <span v-if="cartItemCount" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                  {{ cartItemCount }}
                </span>
              </router-link>
              <div class="ml-3 relative">
                <div>
                  <button @click="toggleUserMenu" class="flex text-sm rounded-full focus:outline-none">
                    <span class="sr-only">Abrir menú de usuario</span>
                    <img v-if="user?.avatar" :src="user.avatar" alt="" class="h-8 w-8 rounded-full">
                    <div v-else class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                      <span class="text-gray-600">{{ userInitials }}</span>
                    </div>
                  </button>
                </div>
                <!-- Menú desplegable -->
                <div v-if="showUserMenu" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5">
                  <router-link to="/perfil" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Mi Perfil
                  </router-link>
                  <router-link to="/pedidos" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Mis Pedidos
                  </router-link>
                  <router-link v-if="isAdmin" to="/admin" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Panel Admin
                  </router-link>
                  <button @click="logout" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Cerrar Sesión
                  </button>
                </div>
              </div>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <slot></slot>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-8">
      <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 class="text-lg font-semibold mb-4">Contacto</h3>
            <p>Email: contacto@petshop.com</p>
            <p>Teléfono: (123) 456-7890</p>
          </div>
          <div>
            <h3 class="text-lg font-semibold mb-4">Enlaces</h3>
            <ul>
              <li><router-link to="/about">Sobre Nosotros</router-link></li>
              <li><router-link to="/terms">Términos y Condiciones</router-link></li>
              <li><router-link to="/privacy">Política de Privacidad</router-link></li>
            </ul>
          </div>
          <div>
            <h3 class="text-lg font-semibold mb-4">Síguenos</h3>
            <div class="flex space-x-4">
              <a href="#" class="hover:text-gray-300"><i class="fab fa-facebook"></i></a>
              <a href="#" class="hover:text-gray-300"><i class="fab fa-twitter"></i></a>
              <a href="#" class="hover:text-gray-300"><i class="fab fa-instagram"></i></a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'

export default {
  name: 'MainLayout',
  setup() {
    const store = useStore()
    const router = useRouter()
    const showUserMenu = ref(false)

    const isAuthenticated = computed(() => store.getters['auth/isAuthenticated'])
    const user = computed(() => store.getters['auth/user'])
    const isAdmin = computed(() => user.value?.rol === 'admin')
    const cartItemCount = computed(() => store.getters['cart/itemCount'])
    const userInitials = computed(() => {
      if (!user.value?.nombre) return ''
      return user.value.nombre.split(' ').map(n => n[0]).join('').toUpperCase()
    })

    const toggleUserMenu = () => {
      showUserMenu.value = !showUserMenu.value
    }

    const logout = async () => {
      await store.dispatch('auth/logout')
      router.push('/login')
    }

    return {
      isAuthenticated,
      user,
      isAdmin,
      cartItemCount,
      userInitials,
      showUserMenu,
      toggleUserMenu,
      logout
    }
  }
}
</script>

<style scoped>
.nav-link {
  @apply px-3 py-2 rounded-md text-sm font-medium hover:bg-primary-600;
}
</style>