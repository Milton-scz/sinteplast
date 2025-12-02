<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import VisitasFooter from '@/Components/VisitasFooter.vue';
const props = defineProps({
    rutas: Array,
    visitas: {
        type: Object,
        required: true
    },
});

// Estado del modal
const showDeleteModal = ref(false);
const rutaSeleccionada = ref(null);

// Abrir modal
const openDeleteModal = (ruta) => {
    rutaSeleccionada.value = ruta;
    showDeleteModal.value = true;
};

// Cerrar modal
const closeDeleteModal = () => {
    showDeleteModal.value = false;
    rutaSeleccionada.value = null;
};

// Confirmar eliminación
const confirmarEliminacion = () => {
    router.delete(route('rutas.destroy', rutaSeleccionada.value), {
        onFinish: () => closeDeleteModal(),
    });
};
</script>

<template>
    <Head title="Rutas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Rutas
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)]">

                        <!-- Botón Nueva Ruta -->
                        <Link
                            :href="route('rutas.create')"
                            class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500 transition-colors mb-4 block w-full sm:w-auto text-center"
                        >
                            + Nueva Ruta
                        </Link>

                        <!-- Tabla de rutas -->
                        <div
                            class="p-6 lg:p-8 bg-[var(--bg-color)] border-b border-gray-200 text-[var(--text-color)] transition-colors rounded-lg overflow-x-auto"
                        >
                            <table class="w-full min-w-full">
                                <thead>
                                    <tr class="text-[var(--primary-text-color)] bg-[var(--header-color)] transition-colors">
                                        <th class="px-3 py-3 text-left">#</th>
                                        <th class="px-3 py-3 text-left">Nombre</th>
                                        <th class="px-3 py-3 text-left">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="ruta in rutas"
                                        :key="ruta.id"
                                        class="border-t border-gray-200 hover:bg-[var(--bg-color)] transition duration-200 text-[var(--text-color)]"
                                    >
                                        <td class="px-6 py-4">{{ ruta.id }}</td>
                                        <td class="px-6 py-4">{{ ruta.nombre }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col sm:flex-row gap-2">
                                                <Link
                                                    :href="route('rutas.edit', ruta)"
                                                    class="inline-flex items-center bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500 transition-colors"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M11 5h4a2 2 0 012 2v2M16 3l5 5M12 20H6a2 2 0 01-2-2v-6l8-8 6 6-8 8z" />
                                                    </svg>
                                                    Editar
                                                </Link>
                                                <button
                                                    @click="openDeleteModal(ruta)"
                                                    class="inline-flex items-center bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-500 transition-colors"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="2">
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
                </div>
            </div>
        </div>

        <!-- Modal de Confirmación -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="p-6 rounded shadow-lg w-full max-w-md transition-colors"
                :style="{ backgroundColor: 'var(--modal-bg)', color: 'var(--modal-text)' }">
                <h2 class="text-xl font-semibold mb-4">¿Estás seguro?</h2>
                <p class="mb-4">
                    ¿Deseas eliminar la ruta <strong>{{ rutaSeleccionada?.nombre }}</strong>?
                </p>
                <div class="flex justify-end gap-2">
                    <button @click="closeDeleteModal" class="py-2 px-4 rounded transition-colors"
                        :style="{ backgroundColor: 'var(--modal-header)', color: 'var(--modal-text)' }">
                        Cancelar
                    </button>
                    <button @click="confirmarEliminacion" class="py-2 px-4 rounded transition-colors text-white"
                        style="background-color: var(--danger-color, #dc2626)">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>

        <VisitasFooter :visitas="visitas.cant" />
    </AuthenticatedLayout>
</template>
