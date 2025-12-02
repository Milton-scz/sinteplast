<script setup>
import { useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    presentaciones: Array,
    tipo_de_producto: Array,
    categorias: Array,
    producto: Object
});

const form = useForm({
    nombre: '',
    precio: '',
    presentacion_id: null,
    tipo_de_producto_id: null,
    categoria_id: null,
    descripcion: '',
    cantidad: 1,
    foto: null,
    foto_preview: null,
});

const buttonLabel = props.producto ? 'Editar producto' : 'Registrar producto';

if (props.producto) {
    form.nombre = props.producto.nombre;
    form.precio = props.producto.precio;
    form.presentacion_id = props.producto.presentacion_id;
    form.tipo_de_producto_id = props.producto.tipo_de_producto_id;
    form.categoria_id = props.producto.categoria_id;
    form.descripcion = props.producto.descripcion;
    form.foto_preview = props.producto.imagen_url;
    form.cantidad = props.producto.cantidad;
}

const handleFileChange = (e) => {
    form.foto = e.target.files[0];
    form.foto_preview = URL.createObjectURL(e.target.files[0]);
};

const submit = () => {
   form.precio = form.precio !== '' ? parseFloat(form.precio) : null;


    if (props.producto) {
        // Para editar productos
        router.post(route('productos.update', props.producto.id), {
            _method: 'PUT',
            nombre: form.nombre,
            precio: form.precio,
            presentacion_id: form.presentacion_id,
            tipo_de_producto_id: form.tipo_de_producto_id,
            categoria_id: form.categoria_id,
            descripcion: form.descripcion,
            foto: form.foto,
            cantidad: form.cantidad
        }, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                // Opcional: lógica después del éxito
            },
            onError: (errors) => {
                // Los errores se manejan automáticamente
                console.log(errors);
            }
        });
    } else {
        // Para crear productos nuevos
        form.post(route('productos.store'), {
            forceFormData: true,
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-4 text-[var(--text-color)]">

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block font-bold">Nombre</label>
            <input id="nombre" type="text" v-model="form.nombre"
                class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                placeholder="Nombre del producto" />
            <div v-if="form.errors.nombre" class="text-red-500 text-sm">{{ form.errors.nombre }}</div>
        </div>

        <!-- Precio -->
        <div>
            <label for="precio" class="block font-bold">Precio</label>
            <input id="precio" type="text"
                class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                placeholder="Precio 1.0" :value="form.precio"
                @input="e => form.precio = e.target.value.replace(',', '.')" />
            <div v-if="form.errors.precio" class="text-red-500 text-sm">
                {{ form.errors.precio }}
            </div>
        </div>
        <!-- Cantidad -->
        <div>
            <label for="cantidad" class="block font-bold">Cantidad</label>
            <input id="cantidad" type="number" v-model="form.cantidad"
                class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                placeholder="Descripción del producto" />
            <div v-if="form.errors.cantidad" class="text-red-500 text-sm">{{ form.errors.cantidad }}</div>
        </div>
        <!-- Contenedor de los 3 selects -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Presentación -->
            <div>
                <label for="presentacion_id" class="block font-bold">Presentación</label>
                <select id="presentacion_id" v-model.number="form.presentacion_id"
                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors">
                    <option :value="null" disabled hidden>Seleccione la presentación</option>
                    <option v-for="p in presentaciones" :key="p.id" :value="p.id">
                        {{ p.formato }}
                    </option>
                </select>
                <div v-if="form.errors.presentacion_id" class="text-red-500 text-sm">
                    {{ form.errors.presentacion_id }}
                </div>
            </div>

            <!-- Tipo de producto -->
            <div>
                <label for="tipo_de_producto_id" class="block font-bold">Tipo de producto</label>
                <select id="tipo_de_producto_id" v-model.number="form.tipo_de_producto_id"
                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors">
                    <option :value="null" disabled hidden>Seleccione el tipo de producto</option>
                    <option v-for="t in tipo_de_producto" :key="t.id" :value="t.id">
                        {{ t.nombre }}
                    </option>
                </select>
                <div v-if="form.errors.tipo_de_producto_id" class="text-red-500 text-sm">
                    {{ form.errors.tipo_de_producto_id }}
                </div>
            </div>

            <!-- Categoría -->
            <div>
                <label for="categoria_id" class="block font-bold">Categoría</label>
                <select id="categoria_id" v-model.number="form.categoria_id"
                    class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors">
                    <option :value="null" disabled hidden>Seleccione la categoría</option>
                    <option v-for="c in categorias" :key="c.id" :value="c.id">
                        {{ c.nombre }}
                    </option>
                </select>
                <div v-if="form.errors.categoria_id" class="text-red-500 text-sm">
                    {{ form.errors.categoria_id }}
                </div>
            </div>
        </div>

        <!-- Descripción -->
        <div>
            <label for="descripcion" class="block font-bold">Descripción</label>
            <input id="descripcion" type="text" v-model="form.descripcion"
                class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors"
                placeholder="Descripción del producto" />
            <div v-if="form.errors.descripcion" class="text-red-500 text-sm">{{ form.errors.descripcion }}</div>
        </div>

        <!-- Imagen -->
        <div>
            <label for="foto" class="block font-bold">Foto del producto</label>
            <input id="foto" type="file" accept="image/*" @change="handleFileChange"
                class="border border-gray-300 rounded p-2 w-full bg-[var(--primary-bg-color)] text-[var(--primary-text-color)] transition-colors" />
            <div v-if="form.errors.foto" class="text-red-500 text-sm">{{ form.errors.foto }}</div>
        </div>

        <!-- Preview de imagen -->
        <div v-if="form.foto_preview" class="mt-4">
            <p class="font-semibold mb-1">Preview de la imagen:</p>
            <img :src="form.foto_preview" alt="preview" class="w-48 border rounded" />
        </div>

        <!-- Botón -->
        <div class="pt-4">
            <button type="submit"
                class="py-2 px-4 rounded-lg text-white bg-blue-600 hover:bg-blue-500 transition-colors"
                :disabled="form.processing">
                {{ buttonLabel }}
            </button>
        </div>
    </form>
</template>