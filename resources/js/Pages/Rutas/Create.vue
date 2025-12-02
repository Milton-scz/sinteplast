<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    vendedores: Array,
    zonas: Array
});

const form = useForm({
    nombre: '',
    dias: '',
    vendedor: null,
    zona: null
});

const submit = () => {
    form.post(route('rutas.store'));
};
</script>

<template>
    <Head title="Crear Ruta" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-[var(--primary-text-color)] bg-[var(--primary-bg-color)] px-4 py-2 rounded transition-colors">
                Crear Ruta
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
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Días de realización"
                                />
                                <div v-if="form.errors.dias" class="text-red-500 text-sm">
                                    {{ form.errors.dias }}
                                </div>
                            </div>

                            <div>
                                <label for="zona" class="block font-bold">Zona designada</label>
                                <select
                                    id="zona"
                                    v-model.number="form.zona"
                                    class="w-full border border-gray-300 rounded p-2 bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                >
                                    <option :value="null" disabled hidden>Seleccione la zona</option>
                                    <option v-for="zona in zonas" :key="zona.id" :value="zona.id">
                                        {{ zona.nombre }}
                                    </option>
                                </select>
                                <div v-if="form.errors.zona" class="text-red-500 text-sm">
                                    {{ form.errors.zona }}
                                </div>
                            </div>

                            <div>
                                <label for="vendedor" class="block font-bold">Vendedor designado</label>
                                <select
                                    id="vendedor"
                                    v-model.number="form.vendedor"
                                    class="w-full border border-gray-300 rounded p-2 bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                >
                                    <option :value="null" disabled hidden>Seleccione al Vendedor</option>
                                    <option v-for="vendedor in vendedores" :key="vendedor.id" :value="vendedor.id">
                                        {{ vendedor.name }}
                                    </option>
                                </select>
                                <div v-if="form.errors.vendedor" class="text-red-500 text-sm">
                                    {{ form.errors.vendedor }}
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500 transition-colors"
                                :disabled="form.processing"
                            >
                                Guardar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
