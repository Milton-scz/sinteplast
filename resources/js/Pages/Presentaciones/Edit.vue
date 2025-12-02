<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    presentacion: Object
});

const form = useForm({
    formato: props.presentacion.formato,
    descripcion: props.presentacion.descripcion
});

const submit = () => {
    form.put(route('presentaciones.update', props.presentacion));
};
</script>

<template>

    <Head title="Editar Presentacion" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Editar Presentacion
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-card-background shadow-sm sm:rounded-lg">
                    <div class="p-6 text-text-primary">


                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label for="formato" class="block font-bold mb-1">Nombre</label>
                                <input id="formato" v-model="form.formato" type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Nombre de la categoría" />
                                <div v-if="form.errors.formato" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.formato }}
                                </div>
                                <label for="descripcion" class="block font-bold mb-1">Descripcion</label>
                                <input id="descripcion" v-model="form.descripcion" type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Descripcion" />
                                <div v-if="form.errors.descripcion" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.descripcion }}
                                </div>
                            </div>

                            <button type="submit"
                                class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-500 transition-colors"
                                :disabled="form.processing">
                                Actualizar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
