<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import ProductoFrom from './Components/ProductoForm.vue';

defineProps({
    tipo_de_productos: {
        type: Array,
        required: true
    },
    presentaciones: {
        type: Array,
        required: true
    },
    categorias: {
        type: Array,
        required: true
    },
    producto: {
        type: Object,
        required: true
    }
});
</script>

<template>

    <Head title="Editar Producto" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Editar Producto:
                {{ producto.nombre }} -
                {{categorias.find(c => c.id === producto.categoria_id).nombre}} -
                {{presentaciones.find(p => p.id === producto.presentacion_id).nombre}} -
                {{tipo_de_productos.find(t => t.id === producto.tipo_de_producto_id).nombre}}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-[var(--card-background)] text-[var(--text-color)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6">
                        <ProductoFrom :tipo_de_producto="tipo_de_productos" :presentaciones="presentaciones"
                            :categorias="categorias" :producto="producto" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
