<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    tipodeproductos: Array
});
</script>

<template>

    <Head title="Tipo de Productos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Tipo de Productos
            </h2>
        </template>


        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-card-background shadow-sm sm:rounded-lg">
                    <div class="p-6 text-text-primary">
                        <Link :href="route('tipodeproductos.create')" as="button"
                            class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500">
                        + Nuevo Tipo de Producto
                        </Link>

                        <div class="p-6 lg:p-8 bg-background border-b border-gray-200 text-text-primary">
                            <div class="bg-card-background rounded-lg overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="text-primary bg-header">
                                            <th class="px-3 py-3">#</th>
                                            <th class="px-3 py-3">Nombre</th>
                                            <th class="px-3 py-3">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="tipoDeProducto in tipodeproductos" :key="tipoDeProducto.id"
                                            class="border-t border-gray-200 hover:bg-hover-background transition duration-200 text-row-text">
                                            <td class="px-6 py-4 text-center">{{ tipoDeProducto.id }}</td>
                                            <td class="px-6 py-4 text-center">{{ tipoDeProducto.nombre }}</td>
                                            <td class="px-6 py-4 text-center">
                                                <Link :href="route('tipodeproductos.edit', tipoDeProducto)"
                                                    class="inline-flex items-center bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5h4a2 2 0 012 2v2M16 3l5 5M12 20H6a2 2 0 01-2-2v-6l8-8 6 6-8 8z" />
                                                </svg>
                                                Editar
                                                </Link>
                                                <Link :href="route('tipodeproductos.destroy', tipoDeProducto)"
                                                    method="delete" as="button"
                                                    class="inline-flex items-center bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-500 ml-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-3-4v4" />
                                                </svg>
                                                Eliminar
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
