<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Encabezado -->
      <div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Crear cuenta
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          ¿Ya tienes cuenta?
          <router-link to="/login" class="font-medium text-primary-600 hover:text-primary-500">
            Inicia sesión aquí
          </router-link>
        </p>
      </div>

      <!-- Formulario -->
      <form class="mt-8 space-y-6" @submit.prevent="handleSubmit">
        <div class="rounded-md shadow-sm -space-y-px">
          <!-- Nombre -->
          <div>
            <label for="nombre" class="sr-only">Nombre completo</label>
            <input
              id="nombre"
              v-model="form.nombre"
              type="text"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Nombre completo"
              :class="{ 'border-red-500': errors.nombre }"
            >
            <p v-if="errors.nombre" class="mt-1 text-sm text-red-600">{{ errors.nombre[0] }}</p>
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="sr-only">Correo electrónico</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Correo electrónico"
              :class="{ 'border-red-500': errors.email }"
            >
            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
          </div>

          <!-- Teléfono -->
          <div>
            <label for="telefono" class="sr-only">Teléfono</label>
            <input
              id="telefono"
              v-model="form.telefono"
              type="tel"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Teléfono"
              :class="{ 'border-red-500': errors.telefono }"
            >
            <p v-if="errors.telefono" class="mt-1 text-sm text-red-600">{{ errors.telefono[0] }}</p>
          </div>

          <!-- Dirección -->
          <div>
            <label for="direccion" class="sr-only">Dirección</label>
            <input
              id="direccion"
              v-model="form.direccion"
              type="text"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Dirección"
              :class="{ 'border-red-500': errors.direccion }"
            >
            <p v-if="errors.direccion" class="mt-1 text-sm text-red-600">{{ errors.direccion[0] }}</p>
          </div>

          <!-- Contraseña -->
          <div>
            <label for="password" class="sr-only">Contraseña</label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Contraseña"
              :class="{ 'border-red-500': errors.password }"
            >
            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
          </div>

          <!-- Confirmar Contraseña -->
          <div>
            <label for="password_confirmation" class="sr-only">Confirmar contraseña</label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              required
              class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 focus:z-10 sm:text-sm"
              placeholder="Confirmar contraseña"
            >
          </div>
        </div>

        <!-- Términos y condiciones -->
        <div class="flex items-center">
          <input
            id="terms"
            v-model="form.terms"
            type="checkbox"
            required
            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded"
            :class="{ 'border-red-500': errors.terms }"
          >
          <label for="terms" class="ml-2 block text-sm text-gray-900">
            Acepto los
            <router-link to="/terminos" class="font-medium text-primary-600 hover:text-primary-500">
              términos y condiciones
            </router-link>
          </label>
        </div>
        <p v-if="errors.terms" class="mt-1 text-sm text-red-600">{{ errors.terms[0] }}</p>

        <!-- Botón de registro -->
        <div>
          <button
            type="submit"
            :disabled="loading"
            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
            :class="{ 'opacity-75 cursor-not-allowed': loading }"
          >
            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
              <i class="fas fa-user-plus"></i>
            </span>
            {{ loading ? 'Creando cuenta...' : 'Crear cuenta' }}
          </button>
        </div>
      </form>

      <!-- Mensaje de error -->
      <div v-if="errorMessage" class="mt-4 text-center text-sm text-red-600">
        {{ errorMessage }}
      </div>
    </div>
  </div>
</template>

<script>
import { ref, reactive } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'

export default {
  name: 'Register',
  setup() {
    const store = useStore()
    const router = useRouter()

    const form = reactive({
      nombre: '',
      email: '',
      telefono: '',
      direccion: '',
      password: '',
      password_confirmation: '',
      terms: false
    })

    const loading = ref(false)
    const errors = ref({})
    const errorMessage = ref('')

    const handleSubmit = async () => {
      loading.value = true
      errors.value = {}
      errorMessage.value = ''

      try {
        await store.dispatch('auth/register', form)
        router.push('/')
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors
        } else {
          errorMessage.value = 'Error al crear la cuenta. Por favor, inténtalo de nuevo.'
        }
      } finally {
        loading.value = false
      }
    }

    return {
      form,
      loading,
      errors,
      errorMessage,
      handleSubmit
    }
  }
}
</script>