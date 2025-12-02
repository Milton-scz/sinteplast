<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import VisitasFooter from '@/Components/VisitasFooter.vue';
import { Head, Link } from '@inertiajs/vue3';
import Users from './Components/Users.vue';

defineProps({
    users: {
        type: Array,
        required: true
    },
    visitas: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head title="Vendedores" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Vendedores
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)]">

                        <!-- Botón crear vendedor -->
                        <Link
                            :href="route('vendedores.create')"
                            class="block w-full sm:w-auto bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500 transition-colors text-center mb-4"
                        >
                            + Nuevo Vendedor
                        </Link>

                        <!-- Tabla de usuarios (vendedores) -->
                        <Users :users="users" />
                    </div>
                </div>
            </div>
        </div>

        <VisitasFooter :visitas="visitas.cant" />
    </AuthenticatedLayout>
</template>
