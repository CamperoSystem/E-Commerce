<template>
  <div>
    <!-- Filtros -->
    <div class="mb-6 bg-white p-4 rounded-lg shadow">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Búsqueda -->
        <div>
          <label for="search" class="block text-sm font-medium text-gray-700">Buscar</label>
          <input
            type="text"
            id="search"
            v-model="filters.search"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
            placeholder="Buscar productos..."
          >
        </div>
        <!-- Filtro por Categoría -->
        <div>
          <label for="category" class="block text-sm font-medium text-gray-700">Categoría</label>
          <select
            id="category"
            v-model="filters.categoria_id"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
          >
            <option value="">Todas las categorías</option>
            <option v-for="categoria in categorias" :key="categoria.id" :value="categoria.id">
              {{ categoria.nombre }}
            </option>
          </select>
        </div>
        <!-- Ordenar por -->
        <div>
          <label for="sort" class="block text-sm font-medium text-gray-700">Ordenar por</label>
          <select
            id="sort"
            v-model="filters.sortBy"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500"
          >
            <option value="nombre_asc">Nombre (A-Z)</option>
            <option value="nombre_desc">Nombre (Z-A)</option>
            <option value="precio_asc">Precio (Menor a Mayor)</option>
            <option value="precio_desc">Precio (Mayor a Menor)</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Lista de Productos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div v-for="producto in productos" :key="producto.id" class="bg-white rounded-lg shadow overflow-hidden">
        <div class="relative pb-[75%]">
          <img 
            :src="producto.imagen" 
            :alt="producto.nombre"
            class="absolute h-full w-full object-cover"
          >
        </div>
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-900">{{ producto.nombre }}</h3>
          <p class="mt-1 text-gray-600 text-sm line-clamp-2">{{ producto.descripcion }}</p>
          <div class="mt-2 flex items-center justify-between">
            <span class="text-xl font-bold text-primary-600">${{ producto.precio }}</span>
            <button 
              @click="addToCart(producto)"
              class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
            >
              <i class="fas fa-cart-plus mr-2"></i>
              Agregar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Paginación -->
    <div v-if="totalPages > 1" class="mt-6 flex justify-center">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <button
          :disabled="currentPage === 1"
          @click="changePage(currentPage - 1)"
          class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
        >
          <span class="sr-only">Anterior</span>
          <i class="fas fa-chevron-left"></i>
        </button>
        <button
          v-for="page in totalPages"
          :key="page"
          @click="changePage(page)"
          :class="[
            page === currentPage
              ? 'z-10 bg-primary-50 border-primary-500 text-primary-600'
              : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
            'relative inline-flex items-center px-4 py-2 border text-sm font-medium'
          ]"
        >
          {{ page }}
        </button>
        <button
          :disabled="currentPage === totalPages"
          @click="changePage(currentPage + 1)"
          class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
        >
          <span class="sr-only">Siguiente</span>
          <i class="fas fa-chevron-right"></i>
        </button>
      </nav>
    </div>
  </div>
</template>

<script>
import { ref, reactive, onMounted, watch } from 'vue'
import { useStore } from 'vuex'

export default {
  name: 'ProductList',
  setup() {
    const store = useStore()
    const productos = ref([])
    const categorias = ref([])
    const currentPage = ref(1)
    const totalPages = ref(1)
    const perPage = 12

    const filters = reactive({
      search: '',
      categoria_id: '',
      sortBy: 'nombre_asc',
    })

    const fetchProductos = async () => {
      try {
        const response = await fetch(`/api/productos?page=${currentPage.value}&search=${filters.search}&categoria_id=${filters.categoria_id}&sort=${filters.sortBy}&per_page=${perPage}`)
        const data = await response.json()
        productos.value = data.data
        totalPages.value = Math.ceil(data.total / perPage)
      } catch (error) {
        console.error('Error al cargar productos:', error)
      }
    }

    const fetchCategorias = async () => {
      try {
        const response = await fetch('/api/categorias')
        const data = await response.json()
        categorias.value = data
      } catch (error) {
        console.error('Error al cargar categorías:', error)
      }
    }

    const changePage = (page) => {
      currentPage.value = page
    }

    const addToCart = (producto) => {
      store.dispatch('cart/addItem', {
        id: producto.id,
        nombre: producto.nombre,
        precio: producto.precio,
        imagen: producto.imagen,
        cantidad: 1
      })
    }

    watch([() => filters.search, () => filters.categoria_id, () => filters.sortBy], () => {
      currentPage.value = 1
      fetchProductos()
    })

    watch(currentPage, () => {
      fetchProductos()
    })

    onMounted(() => {
      fetchProductos()
      fetchCategorias()
    })

    return {
      productos,
      categorias,
      filters,
      currentPage,
      totalPages,
      changePage,
      addToCart
    }
  }
}
</script>