<template>
  <div class="p-8">
    <h1 class="text-3xl font-bold text-gray-800 text-center">Mis Pedidos</h1>
    <p class="text-gray-600 text-center mt-4">
      Aquí podrás ver el historial de tus pedidos realizados.
    </p>

    <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="pedido in pedidos"
        :key="pedido.id"
        class="border rounded-xl shadow-md p-4 bg-white"
      >
        <h2 class="text-xl font-semibold">Pedido #{{ pedido.id }}</h2>
        <p class="text-gray-500">Fecha: {{ pedido.fecha }}</p>
        <p class="text-gray-700 font-medium mt-2">
          Total: ${{ pedido.total.toFixed(2) }}
        </p>
        <p class="text-sm text-gray-600 mt-1">Estado: {{ pedido.estado }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Orders',
  data() {
    return {
      pedidos: [
        { id: 1, fecha: '2025-10-20', total: 120.5, estado: 'Entregado' },
        { id: 2, fecha: '2025-10-21', total: 89.9, estado: 'En camino' },
      ],
    }
  },
}
</script>

<style scoped>
</style>
