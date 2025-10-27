<template>
  <div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Carrito de Compras</h2>

    <!-- Carrito Vacío -->
    <div v-if="!items.length" class="text-center py-8">
      <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
      <p class="text-gray-500">Tu carrito está vacío</p>
      <router-link 
        to="/productos" 
        class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700"
      >
        Ver Productos
      </router-link>
    </div>

    <!-- Lista de Items -->
    <div v-else>
      <div class="space-y-4">
        <div v-for="item in items" :key="item.id" class="flex items-center space-x-4 py-4 border-b">
          <!-- Imagen del Producto -->
          <div class="flex-shrink-0 w-24 h-24">
            <img :src="item.imagen" :alt="item.nombre" class="w-full h-full object-cover rounded">
          </div>

          <!-- Detalles del Producto -->
          <div class="flex-grow">
            <h3 class="text-lg font-medium text-gray-900">{{ item.nombre }}</h3>
            <p class="text-sm text-gray-500">Precio unitario: ${{ item.precio }}</p>
          </div>

          <!-- Controles de Cantidad -->
          <div class="flex items-center space-x-2">
            <button 
              @click="updateQuantity(item.id, item.cantidad - 1)"
              class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100"
              :disabled="item.cantidad <= 1"
            >
              <i class="fas fa-minus text-sm"></i>
            </button>
            <span class="w-12 text-center">{{ item.cantidad }}</span>
            <button 
              @click="updateQuantity(item.id, item.cantidad + 1)"
              class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-300 hover:bg-gray-100"
            >
              <i class="fas fa-plus text-sm"></i>
            </button>
          </div>

          <!-- Subtotal y Eliminar -->
          <div class="text-right">
            <p class="text-lg font-medium text-gray-900">${{ (item.precio * item.cantidad).toFixed(2) }}</p>
            <button 
              @click="removeItem(item.id)"
              class="text-sm text-red-600 hover:text-red-800"
            >
              <i class="fas fa-trash"></i> Eliminar
            </button>
          </div>
        </div>
      </div>

      <!-- Resumen y Checkout -->
      <div class="mt-8">
        <div class="bg-gray-50 p-6 rounded-lg">
          <h4 class="text-lg font-medium text-gray-900 mb-4">Resumen del Pedido</h4>
          <div class="space-y-2">
            <div class="flex justify-between">
              <span>Subtotal</span>
              <span>${{ subtotal.toFixed(2) }}</span>
            </div>
            <div class="flex justify-between">
              <span>IVA (21%)</span>
              <span>${{ iva.toFixed(2) }}</span>
            </div>
            <div class="border-t pt-2 mt-2">
              <div class="flex justify-between font-bold">
                <span>Total</span>
                <span>${{ total.toFixed(2) }}</span>
              </div>
            </div>
          </div>
          <button 
            @click="proceedToCheckout"
            class="mt-6 w-full bg-primary-600 text-white py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
          >
            Proceder al Pago
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'

export default {
  name: 'ShoppingCart',
  setup() {
    const store = useStore()
    const router = useRouter()

    const items = computed(() => store.getters['cart/items'])
    
    const subtotal = computed(() => {
      return items.value.reduce((total, item) => {
        return total + (item.precio * item.cantidad)
      }, 0)
    })

    const iva = computed(() => subtotal.value * 0.21)
    const total = computed(() => subtotal.value + iva.value)

    const updateQuantity = (id, cantidad) => {
      if (cantidad < 1) return
      store.dispatch('cart/updateQuantity', { id, cantidad })
    }

    const removeItem = (id) => {
      store.dispatch('cart/removeItem', id)
    }

    const proceedToCheckout = () => {
      if (!store.getters['auth/isAuthenticated']) {
        router.push('/login?redirect=/checkout')
        return
      }
      router.push('/checkout')
    }

    return {
      items,
      subtotal,
      iva,
      total,
      updateQuantity,
      removeItem,
      proceedToCheckout
    }
  }
}
</script>