<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const currentTheme = ref(localStorage.getItem('theme') || 'light');
</script>

<template>
    <Head title="Resultados de búsqueda" />

    <AuthenticatedLayout>
        <!-- Encabezado -->
        <template #header>
            <h2 
                class="text-xl font-semibold leading-tight"
                :class="currentTheme === 'dark' ? 'text-white' : 'text-gray-800'"
            >
                Resultados de búsqueda: "{{ $page.props.query }}"
            </h2>
        </template>

        <!-- Contenido -->
        <div class="py-12 bg-[var(--bg-color)] text-[var(--text-color)]">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-[var(--card-background)] shadow-md sm:rounded-lg p-6 border border-gray-300">

                    <!-- Usuarios -->
                    <h3 class="font-semibold text-lg mb-4 text-primary border-t pt-4">Usuarios</h3>
                    <div v-if="$page.props.users.length">
                        <ul>
                            <li 
                                v-for="user in $page.props.users" 
                                :key="user.id"
                                class="p-4 border rounded mb-2 bg-[var(--bg-color)] border-gray-200"
                            >
                                <span class="font-bold">{{ user.name }}</span> - {{ user.email }}
                            </li>
                        </ul>
                    </div>
                    <div v-else>
                        <p>No se encontraron usuarios.</p>
                    </div>

                    <!-- Productos -->
                    <h3 class="font-semibold text-lg mt-6 mb-4 text-primary border-t pt-4">Productos</h3>
                    <div v-if="$page.props.productos.length">
                        <ul>
                            <li 
                                v-for="producto in $page.props.productos" 
                                :key="producto.id"
                                class="p-4 border rounded mb-2 bg-[var(--bg-color)] border-gray-200"
                            >
                                <span class="font-bold">{{ producto.nombre }}</span> - {{ producto.precio }} Bs.
                            </li>
                        </ul>
                    </div>
                    <div v-else>
                        <p>No se encontraron productos.</p>
                    </div>

                    <!-- Categorías -->
                    <h3 class="font-semibold text-lg mt-6 mb-4 text-primary border-t pt-4">Categorías</h3>
                    <div v-if="$page.props.categorias.length">
                        <ul>
                            <li 
                                v-for="categoria in $page.props.categorias" 
                                :key="categoria.id"
                                class="p-4 border rounded mb-2 bg-[var(--bg-color)] border-gray-200"
                            >
                                {{ categoria.nombre }}
                            </li>
                        </ul>
                    </div>
                    <div v-else>
                        <p>No se encontraron categorías.</p>
                    </div>

                    <!-- Métodos de Pago -->
                    <h3 class="font-semibold text-lg mt-6 mb-4 text-primary border-t pt-4">Métodos de Pago</h3>
                    <div v-if="$page.props.metodosPago.length">
                        <ul>
                            <li 
                                v-for="metodo in $page.props.metodosPago" 
                                :key="metodo.id"
                                class="p-4 border rounded mb-2 bg-[var(--bg-color)] border-gray-200"
                            >
                                {{ metodo.nombre }}
                            </li>
                        </ul>
                    </div>
                    <div v-else>
                        <p>No se encontraron métodos de pago.</p>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
