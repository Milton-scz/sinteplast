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
    <Head title="Supervisores" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Supervisores
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)]">

                        <!-- Botón crear supervisor -->
                        <Link
                            :href="route('supervisores.create')"
                            class="block w-full sm:w-auto bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500 transition-colors text-center mb-4"
                        >
                            + Nuevo Supervisor
                        </Link>

                        <!-- Componente de lista de usuarios -->
                        <Users :users="users" />
                    </div>
                </div>
            </div>
        </div>

        <VisitasFooter :visitas="visitas.cant" />
    </AuthenticatedLayout>
</template>
