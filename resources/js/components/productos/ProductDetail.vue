<template>
  <div class="p-4">
    <h1 class="text-2xl font-bold">Detalle del Producto</h1>
    <p>ID del producto: {{ id }}</p>
  </div>
</template>

<script>
import { useRoute } from 'vue-router'

export default {
  name: 'ProductDetail',
  setup() {
    const route = useRoute()
    const id = route.params.id
    return { id }
  }
}
</script>
