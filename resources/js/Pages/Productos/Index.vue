<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import VisitasFooter from '@/Components/VisitasFooter.vue';
import Productos from './Components/Productos.vue';
import { ref, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';

const currentTheme = ref(localStorage.getItem('theme') || 'light');

const props = defineProps({
    productos: {
        type: Array,
        required: true
    },
    visitas: {
        type: Object,
        required: true
    },
    esAdministrativo: {
        type: Boolean,
        required: true, 
    },
});

const productoList = ref([]);

onMounted(() => {
    productoList.value = props.productos;
    document.documentElement.className = `theme-${currentTheme.value}`;
});

const searchPizzas = (search) => {
    productoList.value = props.productos.filter(producto =>
        producto.nombre.toLowerCase().includes(search.toLowerCase()) ||
        producto.descripcion.toLowerCase().includes(search.toLowerCase()) ||
        producto.tamano.toLowerCase().includes(search.toLowerCase()) ||
        producto.categoria.toLowerCase().includes(search.toLowerCase())
    );
};

</script>
<template>
    <Head title="Producto" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-base md:text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Productos
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto w-full max-w-7xl sm:px-4 lg:px-8">
                <div class="overflow-hidden bg-card-background shadow-sm rounded-lg">
                    <div class="p-4 sm:p-6 lg:p-8 bg-background border-b border-gray-200">
                        <Productos :productos="productoList" :esAdministrativo="esAdministrativo" @buscar="searchPizzas" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

    <VisitasFooter :visitas="visitas.cant" />
</template>
