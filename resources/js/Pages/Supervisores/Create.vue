<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    supervisores: Array
});

const form = useForm({
    name: '',
    email: '',
});

const submit = () => {
    form.post(route('supervisores.store'));
};
</script>

<template>
    <Head title="Crear Supervisor" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-[var(--primary-text-color)] bg-[var(--primary-bg-color)] px-4 py-2 rounded transition-colors">
                Crear Supervisor
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)] transition-colors">
                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label for="name" class="block font-bold">Nombre</label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Nombre"
                                />
                                <div v-if="form.errors.name" class="text-red-500 text-sm">
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <div>
                                <label for="email" class="block font-bold">Correo</label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Correo"
                                />
                                <div v-if="form.errors.email" class="text-red-500 text-sm">
                                    {{ form.errors.email }}
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500 transition-colors"
                                :disabled="form.processing"
                            >
                                Crear
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
