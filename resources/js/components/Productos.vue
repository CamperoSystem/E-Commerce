<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Productosssssssss</h2>
    <ul>
      <li v-for="p in productos" :key="p.id">
        {{ p.nombre }} - ${{ p.precio }}
      </li>
    </ul>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return { productos: [] };
  },
  async mounted() {
    const res = await axios.get('/api/productos');
    this.productos = res.data;
  },
};
</script>
