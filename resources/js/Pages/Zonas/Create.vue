<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    supervisores: Array
});

const form = useForm({
    nombre: '',
    descripcion: '',
    supervisor: null,
});

const submit = () => {
    form.post(route('zonas.store'));
};
</script>

<template>
    <Head title="Crear Zona" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-[var(--primary-text-color)] bg-[var(--primary-bg-color)] px-4 py-2 rounded transition-colors">
                Crear Zona
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)] transition-colors">
                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label for="nombre" class="block font-bold">Nombre</label>
                                <input
                                    id="nombre"
                                    v-model="form.nombre"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Nombre de la Zona"
                                />
                                <div v-if="form.errors.nombre" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.nombre }}
                                </div>
                            </div>

                            <div>
                                <label for="descripcion" class="block font-bold">Descripción</label>
                                <input
                                    id="descripcion"
                                    v-model="form.descripcion"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Descripción"
                                />
                                <div v-if="form.errors.descripcion" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.descripcion }}
                                </div>
                            </div>

                            <div>
                                <label for="supervisor" class="block font-bold">Supervisor a cargo</label>
                                <select
                                    id="supervisor"
                                    name="supervisor"
                                    v-model.number="form.supervisor"
                                    class="w-full border border-gray-300 rounded p-2 bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                >
                                    <option :value="null" disabled hidden>Seleccione al Supervisor</option>
                                    <option v-for="supervisor in supervisores" :key="supervisor.id" :value="supervisor.id">
                                        {{ supervisor.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.supervisor" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.supervisor }}
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="py-2 px-4 rounded-lg text-white bg-blue-600 hover:bg-blue-500 transition-colors"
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
