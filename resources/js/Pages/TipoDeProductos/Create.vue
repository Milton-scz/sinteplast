<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    nombre: ''
});

const submit = () => {
    form.post(route('tipodeproductos.store'));
};
</script>

<template>
    <Head title="Crear Tipo de Producto" />

    <AuthenticatedLayout>
                <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Crear Tipo de Producto
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-card-background shadow-sm sm:rounded-lg">
                    <div class="p-6 text-text-primary">


                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <label for="nombre" class="block font-bold mb-1">Nombre</label>
                                <input
                                    id="nombre"
                                    v-model="form.nombre"
                                    type="text"
                                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                                    placeholder="Interior,Exterior..."
                                />
                                <div v-if="form.errors.nombre" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.nombre }}
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="py-2 px-4 rounded-lg text-white bg-green-600 hover:bg-green-500 transition-colors"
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
