<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    ruta: Object,
    vendedores: Array,
    zonas: Array
});

const form = useForm({
    nombre: props.ruta.nombre,
    dias: props.ruta.dias,
    user_id: props.ruta.user_id,
    zona_id: props.ruta.zona_id,
});

const submit = () => {
    form.put(route('rutas.update', props.ruta));
};
</script>

<template>
    <Head title="Editar Ruta" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-[var(--primary-text-color)] bg-[var(--primary-bg-color)] px-4 py-2 rounded transition-colors">
                Editar Ruta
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
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--background)] text-[var(--text-color)] transition-colors"
                                    placeholder="Nombre de la Ruta"
                                />
                                <div v-if="form.errors.nombre" class="text-red-500 text-sm">
                                    {{ form.errors.nombre }}
                                </div>
                            </div>

                            <div>
                                <label for="dias" class="block font-bold">Días</label>
                                <input
                                    id="dias"
                                    v-model="form.dias"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--background)] text-[var(--text-color)] transition-colors"
                                    placeholder="Días de realización"
                                />
                                <div v-if="form.errors.dias" class="text-red-500 text-sm">
                                    {{ form.errors.dias }}
                                </div>
                            </div>

                            <div>
                                <label for="zona_id" class="block font-bold">Zona designada</label>
                                <select
                                    id="zona_id"
                                    v-model.number="form.zona_id"
                                    class="w-full border border-gray-300 rounded p-2 bg-[var(--background)] text-[var(--text-color)] transition-colors"
                                >
                                    <option value="0" disabled hidden>Seleccione la zona</option>
                                    <option v-for="zona in zonas" :key="zona.id" :value="zona.id">
                                        {{ zona.nombre }}
                                    </option>
                                </select>
                                <div v-if="form.errors.zona_id" class="text-red-500 text-sm mt-2">
                                    {{ form.errors.zona_id }}
                                </div>
                            </div>

                            <div>
                                <label for="user_id" class="block font-bold">Vendedor designado</label>
                                <select
                                    id="user_id"
                                    v-model.number="form.user_id"
                                    class="w-full border border-gray-300 rounded p-2 bg-[var(--background)] text-[var(--text-color)] transition-colors"
                                >
                                    <option value="0" disabled hidden>Seleccione al Vendedor</option>
                                    <option v-for="vendedor in vendedores" :key="vendedor.id" :value="vendedor.id">
                                        {{ vendedor.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.user_id" class="text-red-500 text-sm mt-2">
                                    {{ form.errors.user_id }}
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500 transition-colors"
                                :disabled="form.processing"
                            >
                                Actualizar
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
