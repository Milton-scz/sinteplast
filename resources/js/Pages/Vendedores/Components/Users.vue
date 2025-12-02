<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

const showDeleteModal = ref(false);
const userToDelete = ref(null);

function openConfirmModal(user) {
    userToDelete.value = user;
    showDeleteModal.value = true;
}

function closeConfirmModal() {
    showDeleteModal.value = false;
    userToDelete.value = null;
}

function confirmDelete() {
    router.delete(route('users.destroy', userToDelete.value));
    closeConfirmModal();
}

defineProps({
    users: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <div class="p-6 lg:p-8 bg-[var(--bg-color)] border-b border-gray-200 text-[var(--text-color)] transition-colors">
        <div class="bg-[var(--card-background)] rounded-lg overflow-x-auto transition-colors">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="text-[var(--primary-text-color)] bg-[var(--header-color)] transition-colors">
                        <th class="px-3 py-3 text-left">#</th>
                        <th class="px-3 py-3 text-left">Nombre</th>
                        <th class="px-3 py-3 text-left">Correo</th>
                        <th class="px-3 py-3 text-left">Zona</th>
                        <th class="px-3 py-3 text-left">Ruta</th>
                        <th class="px-3 py-3 text-left">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id"
                        class="border-t border-gray-200 hover:bg-[var(--bg-color)] transition duration-200 text-[var(--text-color)]">
                        <td class="px-6 py-4">{{ user.id }}</td>
                        <td class="px-6 py-4">{{ user.name }}</td>
                        <td class="px-6 py-4">{{ user.email }}</td>
                        <td class="px-6 py-4">
                            {{ user.ruta.map(z => z.zona.nombre).join(', ') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ user.ruta.map(z => z.nombre).join(', ') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col sm:flex-row justify-center gap-2">
                                <button @click="openConfirmModal(user)"
                                    class="inline-flex items-center justify-center bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-3-4v4" />
                                    </svg>
                                    Eliminar
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de confirmación -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="p-6 rounded shadow-lg w-full max-w-md transition-colors"
            :style="{ backgroundColor: 'var(--modal-bg)', color: 'var(--modal-text)' }">
            <h2 class="text-xl font-semibold mb-4">¿Estás seguro?</h2>
            <p class="mb-4">
                ¿Deseas eliminar al usuario <strong>{{ userToDelete?.name }}</strong>?
            </p>
            <div class="flex justify-end gap-2">
                <button @click="closeConfirmModal" class="py-2 px-4 rounded transition-colors"
                    :style="{ backgroundColor: 'var(--modal-header)', color: 'var(--modal-text)' }">
                    Cancelar
                </button>
                <button @click="confirmDelete"
                    class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded transition-colors">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</template>
