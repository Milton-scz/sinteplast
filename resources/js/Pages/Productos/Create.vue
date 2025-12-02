<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import ProductoForm from './Components/ProductoForm.vue';

defineProps({
    presentaciones: {
        type: Array,
        required: true
    },
    categorias: {
        type: Array,
        required: true
    },
    tipo_de_producto: {
        type: Array,
        required: true
    },
})
</script>

<template>
    <Head title="Registrar Producto" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-[var(--text-color)]">
                Registrar Producto
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] text-[var(--text-color)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6">
                        <ProductoForm
                            :tipo_de_producto="tipo_de_producto"
                            :presentaciones="presentaciones"
                            :categorias="categorias"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
