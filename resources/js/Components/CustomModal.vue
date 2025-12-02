<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-[var(--modal-bg)] text-[var(--modal-text)] rounded-lg shadow-lg w-full max-w-2xl p-6 relative transition-colors">
      <button
        @click="$emit('close')"
        class="absolute top-2 right-2 text-[var(--modal-text)] hover:text-red-500 transition-colors text-xl font-bold"
        aria-label="Cerrar"
      >
        &times;
      </button>
      <slot />
    </div>
  </div>
</template>

<script setup>
defineProps({
  show: Boolean
});
</script>
