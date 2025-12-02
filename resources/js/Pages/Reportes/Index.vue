<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import VisitasFooter from '@/Components/VisitasFooter.vue';

// Props desde el backend
const props = defineProps({
    datos: Array,
    tipo: String,
    visitas: {
        type: Object,
        required: true
    }
});

// Formulario reactivo
const form = ref({
    tipoReporte: props.tipo ?? null,
});

// Cargar datos dinámicamente según tipo
const cargarDatos = () => {
    if (form.value.tipoReporte) {
        router.get(route('reportes.index'), {
            tipo: form.value.tipoReporte,
        });
    }
};
</script>

<template>
    <Head title="Reportes" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Reportes
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)]">

                        <!-- Selector -->
                        <div class="mb-4">
                            <label class="block font-semibold mb-1">Selecciona un tipo de reporte:</label>
                            <select v-model="form.tipoReporte" @change="cargarDatos"
                                class="border rounded p-2 w-full max-w-xs">
                                <option :value="null" disabled hidden>Seleccione un tipo</option>
                                <option value="vendedores">Reporte de Vendedores</option>
                                <option value="productos">Reporte de Productos</option>
                            </select>

                            <div class="mt-4">
                                <a v-if="form.tipoReporte"
                                    :href="route('reportes.exportar.pdf', { tipo: form.tipoReporte })" target="_blank"
                                    class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                                    Exportar PDF
                                </a>
                            </div>
                        </div>

                        <!-- Tabla -->
                        <div class="overflow-x-auto rounded-lg mt-4 transition-colors">
                            <table v-if="props.datos.length > 0" class="w-full min-w-[1000px]">
                                <thead>
                                    <tr class="text-primary bg-header">
                                        <th class="px-3 py-3">#</th>

                                        <!-- Vendedores -->
                                        <th v-if="form.tipoReporte === 'vendedores'" class="px-3 py-3">Nombre</th>
                                        <th v-if="form.tipoReporte === 'vendedores'" class="px-3 py-3">Correo</th>
                                        <th v-if="form.tipoReporte === 'vendedores'" class="px-3 py-3">Cantidad de Pedidos</th>

                                        <!-- Productos -->
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Nombre</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Precio</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Categoría</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Presentación</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Tipo</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Disponible</th>
                                        <th v-if="form.tipoReporte === 'productos'" class="px-3 py-3">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in props.datos" :key="item.id"
                                        class="border-t border-gray-200 hover:bg-hover-background transition duration-200 text-row-text">
                                        <td class="px-6 py-4 text-center">{{ item.id }}</td>

                                        <!-- Vendedores -->
                                        <td v-if="form.tipoReporte === 'vendedores'" class="px-6 py-4 text-center">{{ item.name }}</td>
                                        <td v-if="form.tipoReporte === 'vendedores'" class="px-6 py-4 text-center">{{ item.email }}</td>
                                        <td v-if="form.tipoReporte === 'vendedores'" class="px-6 py-4 text-center">{{ item.pedidos_count }}</td>

                                        <!-- Productos -->
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.nombre }}</td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.precio }}</td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.categoria }}</td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.presentacion }}</td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.tipo }}</td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">
                                            <span :class="item.disponible ? 'text-green-600' : 'text-red-600'">
                                                {{ item.disponible ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td v-if="form.tipoReporte === 'productos'" class="px-6 py-4 text-center">{{ item.cantidad }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mensajes -->
                        <p v-if="form.tipoReporte && props.datos.length === 0" class="text-gray-500 mt-4">
                            No hay resultados para el reporte seleccionado.
                        </p>
                        <p v-else-if="!form.tipoReporte" class="text-gray-500 mt-4">
                            Seleccione un tipo de reporte para ver resultados.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

    <VisitasFooter :visitas="visitas.cant" />
</template>

