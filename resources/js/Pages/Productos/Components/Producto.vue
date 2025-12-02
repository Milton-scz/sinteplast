<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    producto: {
        type: Object,
        required: true
    },
    esAdministrativo: {
        type: Boolean,
        required: true
    }
});

const showDeleteModal = ref(false);

const openDeleteModal = () => {
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
};

const confirmDelete = () => {
    router.delete(route('productos.destroy', props.producto), {
        onFinish: () => {
            showDeleteModal.value = false;
        }
    });
};
</script>

<template>
    <div class="bg-[var(--card-background)] text-[var(--text-color)] p-4 rounded-lg shadow border flex flex-col justify-between min-h-[460px]">
        
        <!-- Imagen del producto -->
        <img
            :src="producto.imagen_url"
            @error="e => e.target.src = '/imagenes/no-disponible.jpg'"
            alt="Producto"
            class="w-full h-40 sm:h-48 object-cover rounded-lg border mb-4"
            loading="lazy"
        />

        <!-- Información del producto -->
        <div class="flex-1">
            <div class="text-lg font-bold uppercase hover:text-[var(--primary)] transition-colors mb-2">
                {{ producto.nombre }} - {{ producto.formato }}
            </div>

            <p><span class="font-semibold">Precio:</span> {{ producto.precio }} Bs.</p>
            <p><span class="font-semibold">Categoría:</span> {{ producto.categoria }}</p>
            <p class="lowercase">
                <span class="font-semibold capitalize">Descripción:</span> {{ producto.descripcion }}
            </p>
            <p class="lowercase">
                <span class="font-semibold capitalize">Cantidad:</span> {{ producto.cantidad }}
            </p>
        </div>

        <!-- Botones (solo para administradores) -->
        <div  class="flex flex-wrap gap-2 mt-4">
            <Link
                :href="route('productos.edit', producto)"
                class="inline-flex items-center bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500 transition-colors w-full justify-center"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M11 5h4a2 2 0 012 2v2M16 3l5 5M12 20H6a2 2 0 01-2-2v-6l8-8 6 6-8 8z"/>
                </svg>
                Editar
            </Link>

            <button
                @click="openDeleteModal"
                class="inline-flex items-center bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-500 transition-colors w-full justify-center"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-3-4v4"/>
                </svg>
                Eliminar
            </button>
        </div>
    </div>

    <!-- Modal de confirmación -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="p-6 rounded shadow-lg w-full max-w-md transition-colors"
             :style="{ backgroundColor: 'var(--modal-bg)', color: 'var(--modal-text)' }">
            <h2 class="text-xl font-semibold mb-4">¿Estás seguro?</h2>
            <p class="mb-4">¿Deseas eliminar <strong>{{ producto.nombre }}</strong>?</p>
            <div class="flex justify-end">
                <button @click="closeDeleteModal" class="py-2 px-4 rounded mr-2 transition-colors"
                        :style="{ backgroundColor: 'var(--modal-header)', color: 'var(--modal-text)' }">
                    Cancelar
                </button>
                <button @click="confirmDelete" class="py-2 px-4 rounded transition-colors text-white"
                        style="background-color: var(--danger-color, #dc2626)">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</template>
