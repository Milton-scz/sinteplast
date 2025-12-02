<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const searchQuery = ref('')

const performSearch = () => {
  const query = searchQuery.value.trim()
  if (query.length >= 2) {
    router.get('/search', { q: query })
  }
}
</script>

<template>
  <div class="flex items-center space-x-2">
    <input
      v-model="searchQuery"
      @keyup.enter="performSearch"
      type="text"
      placeholder="Buscar en el sitio..."
      class="border border-gray-300 rounded-lg px-4 py-2 w-64 bg-[var(--background)] text-[var(--text-color)] shadow-sm"
    />
    <button
      @click="performSearch"
      class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-500 transition-colors"
    >
      Buscar
    </button>
  </div>
</template>
