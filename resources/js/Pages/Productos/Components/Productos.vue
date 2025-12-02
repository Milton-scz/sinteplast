<script setup>
import Producto from './Producto.vue';
import { Link } from '@inertiajs/vue3';

const { productos, esAdministrativo } = defineProps({
    productos: {
        type: Array,
        required: true,
    },
    esAdministrativo: {
        type: Boolean,
        required: true,
    },
});
</script>

<template>
    <div class="p-4 sm:p-6 lg:p-8 bg-[var(--card-background)] border-b border-gray-200 transition-colors">

        <!-- Barra de acciones de administración -->
        <div
       
            class="bg-base-200 border border-base-300 rounded-lg p-3 mb-4"
        >
            <div class="flex flex-col sm:flex-row flex-wrap gap-1 mt-2 mb-2">
                <Link
                    class="inline-flex items-center justify-center bg-blue-600 text-white py-1.5 px-4 rounded-lg hover:bg-blue-500 transition w-full sm:w-auto"
                    :href="route('productos.create')">
                    + Nuevo Producto
                </Link>
                <Link
                    class="inline-flex items-center justify-center bg-blue-600 text-white py-1.5 px-4 rounded-lg hover:bg-blue-500 transition w-full sm:w-auto"
                    :href="route('categorias.index')">
                    + Categorías
                </Link>
                <Link
                    class="inline-flex items-center justify-center bg-blue-600 text-white py-1.5 px-4 rounded-lg hover:bg-blue-500 transition w-full sm:w-auto"
                    :href="route('presentaciones.index')">
                    + Presentación
                </Link>
                <Link
                    class="inline-flex items-center justify-center bg-blue-600 text-white py-1.5 px-4 rounded-lg hover:bg-blue-500 transition w-full sm:w-auto"
                    :href="route('tipodeproductos.index')">
                    + Tipo de Producto
                </Link>
            </div>
        </div>

        <!-- Lista de productos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <Producto
                v-for="producto in productos"
                :key="producto.id"
                :producto="producto"
                :esAdministrativo="esAdministrativo"
            />
        </div>
    </div>
</template>
