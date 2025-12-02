<script setup>
import { ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';
const qrData = ref(null);
const errorPago = ref(null);
const mostrarModal = ref(false);
const esPagoQr = ref(false); // Saber si es QR o no
const buscador = ref('');
const cargando = ref(false);
const showMensajeModal = ref(false);
const mensajeModal = ref('');

const resultados = ref([]);
const productosSeleccionados = ref([]);
const { pago_metodos } = defineProps({
  pago_metodos: Array
});
const form = useForm({
  productos: [],
  pago_metodo_id: '',
  nombre_cliente: '',
});

function redirigirAPedidos() {
  window.location.href = route('pedidos.index');
}


function buscarProductos() {
  const query = buscador.value.trim();

  if (query.length < 2) return;

  axios
    .get('/productos/buscar', {
      params: { q: query }
    })
    .then((response) => {
      console.log('Respuesta de API:', response.data);
      resultados.value = response.data;
    })
    .catch((error) => {
      console.error('Error al buscar productos:', error);
      resultados.value = [];
    });
}


function agregarProducto(producto) {
  if (productosSeleccionados.value.some(p => p.id === producto.id)) return;

  productosSeleccionados.value.push({
    id: producto.id,
    nombre: producto.nombre,
    precio: producto.precio,
    stock: producto.stock, // 👈 stock original
    cantidad: 1,              // 👈 cantidad solicitada
    subtotal: producto.precio,
  });


  actualizarFormulario();
}

function cambiarCantidad(index, nuevaCantidad) {
  const producto = productosSeleccionados.value[index];
  const cantidadMaxima = producto.stock; // ✅ usar stock

  if (nuevaCantidad > cantidadMaxima) {
    producto.cantidad = cantidadMaxima;
    producto.subtotal = producto.precio * producto.cantidad;
    mostrarMensaje(`La cantidad no puede superar el stock disponible (${cantidadMaxima})`);

  } else if (nuevaCantidad < 1) {
    producto.cantidad = 1;
    producto.subtotal = producto.precio;
  } else {
    producto.cantidad = nuevaCantidad;
    producto.subtotal = producto.precio * producto.cantidad;
  }

  actualizarFormulario();
}



function quitarProducto(index) {
  productosSeleccionados.value.splice(index, 1);
  actualizarFormulario();
}

function actualizarFormulario() {
  form.productos = productosSeleccionados.value.map(p => ({
    id: p.id,
    cantidad: p.cantidad,
    precio: p.precio,
  }));

  // 🔄 fuerza que Inertia reconozca el cambio

  form.transform(data => ({
    ...data,
    nombre_cliente: form.nombre_cliente, // 👈 asegúrate de incluirlo
    productos: form.productos,
    pago_metodo_id: form.pago_metodo_id,
  }));
}

async function submit() {
  // Validación
  if (!form.pago_metodo_id) {
    errorPago.value = 'Debe seleccionar un método de pago';
    return;
  } else {
    errorPago.value = null;
  }

  if (productosSeleccionados.value.length === 0) {
    form.errors.productos = 'Debe seleccionar al menos un producto';
    return;
  }

  cargando.value = true; // ← Mostrar modal de carga

  try {
    // Detectar si el método de pago es QR (ID 4)
    esPagoQr.value = (form.pago_metodo_id === 4);

    const response = await axios.post(route('pedidos.store'), form.data());

    if (response.data.success) {
      qrData.value = response.data.qrText || null;
      esPagoQr.value = !!response.data.qrText;
      mostrarModal.value = true;
    } else {
      alert('Error al procesar el pedido');
      console.error('Respuesta inesperada:', response.data);
    }
  } catch (error) {
    if (error.response && error.response.status === 422) {
      form.setError(error.response.data.errors);
    } else {
      form.setError({ general: 'Ocurrió un error inesperado. Intente nuevamente.' });
      console.error('Error inesperado:', error);
    }
  } finally {
    cargando.value = false; // ← Ocultar modal de carga
  }
}

function mostrarMensaje(texto) {
  mensajeModal.value = texto;
  showMensajeModal.value = true;
}


</script>

<template>

  <Head title="Crear Pedido" />
  <AuthenticatedLayout>
    <div class="p-6 text-[var(--text-color)]">
      <!-- Cliente -->
      <div class="mb-4">
        <label for="nombre_cliente" class="block text-sm font-medium mb-1">Nombre del Cliente</label>
        <input id="nombre_cliente" v-model="form.nombre_cliente" type="text" placeholder="Ej: Juan Pérez"
          class="border border-gray-300 rounded-lg p-2 w-full bg-[var(--background)] text-[var(--text-color)] shadow-sm" />
        <div v-if="form.errors.nombre_cliente" class="text-red-500 text-sm mt-1">
          {{ form.errors.nombre_cliente }}
        </div>
      </div>

      <!-- Método de pago -->
      <div class="mt-4">
        <label for="pago_metodo_id" class="block text-sm font-medium mb-1">Método de Pago</label>
        <select id="pago_metodo_id" v-model="form.pago_metodo_id"
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-[var(--background)] text-[var(--text-color)]">
          <option disabled value="">Seleccione un metodo de Pago</option>
          <option v-for="m in pago_metodos" :key="m.id" :value="m.id">{{ m.nombre }}</option>
        </select>
        <div v-if="errorPago" class="text-red-500 text-sm mt-1">{{ errorPago }}</div>
      </div>

      <!-- Buscador -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Buscador</label>
        <input v-model="buscador" @input="buscarProductos" type="text" placeholder="Buscar producto..."
          class="border border-gray-300 rounded-lg p-2 w-full bg-[var(--background)] text-[var(--text-color)] shadow-sm" />

        <div v-if="resultados.length"
          class="border border-gray-200 bg-[var(--card-background)] rounded-lg mt-2 shadow-sm">
          <div v-for="producto in resultados" :key="producto.id"
            class="cursor-pointer px-4 py-2 hover:bg-[var(--bg-color)] border-b last:border-b-0"
            @click="agregarProducto(producto)">
            {{ producto.nombre }} - ${{ producto.precio }} - Stock: {{ producto.stock }}

          </div>
        </div>
      </div>

      <h2 class="text-xl font-semibold mb-4">Productos Seleccionados</h2>

      <!-- Tabla -->
      <div class="bg-[var(--card-background)] rounded-lg shadow p-6 transition-colors">
        <table class="w-full">
          <thead>
            <tr class="bg-[var(--header-color)] text-[var(--primary-text-color)]">
              <th class="px-3 py-3 text-left">#</th>
              <th class="px-3 py-3 text-left">Nombre</th>
              <th class="px-3 py-3 text-left">Precio</th>
              <th class="px-3 py-3 text-left">Cantidad</th>
              <th class="px-3 py-3 text-left">Subtotal</th>
              <th class="px-3 py-3 text-left">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(producto, index) in productosSeleccionados" :key="producto.id"
              class="border-t hover:bg-[var(--bg-color)] transition duration-200">
              <td class="px-4 py-3">{{ index + 1 }}</td>
              <td class="px-4 py-3">{{ producto.nombre }}</td>
              <td class="px-4 py-3">${{ producto.precio }}</td>
              <td class="px-4 py-3">
                <input type="number"
                  class="border border-gray-300 rounded w-20 p-1 text-center bg-[var(--background)] text-[var(--text-color)]"
                  v-model.number="producto.cantidad" @change="cambiarCantidad(index, producto.cantidad)" min="1" />
              </td>
              <td class="px-4 py-3">${{ (producto.precio * producto.cantidad).toFixed(2) }}</td>
              <td class="px-4 py-3">
                <button @click="quitarProducto(index)"
                  class="inline-flex items-center bg-red-600 text-white py-1 px-3 rounded hover:bg-red-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-3-4v4" />
                  </svg>
                  Eliminar
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="form.errors.productos" class="text-red-500 text-sm mt-2">
          {{ form.errors.productos }}
        </div>
      </div>

      <div class="text-right text-lg font-semibold mt-4">
        Total: ${{productosSeleccionados.reduce((sum, p) => sum + (p.precio * p.cantidad), 0).toFixed(2)}}
      </div>

      <div class="mt-6">
        <button @click="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold">
          Guardar Pedido
        </button>
      </div>
    </div>
  </AuthenticatedLayout>

  <!-- Modal QR o confirmación -->
  <div v-if="mostrarModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div
      class="bg-[var(--card-background)] p-6 rounded-lg shadow-lg max-w-sm w-full text-center text-[var(--text-color)]">
      <template v-if="esPagoQr">
        <h2 class="text-xl font-semibold mb-4">Escanea el QR para pagar</h2>
        <img src="https://res.cloudinary.com/dgztdfswm/image/upload/v1751429189/products/tshaorqw02ch9ar17zod.jpg"
          alt="QR Estático" class="mx-auto mb-4 w-64 h-64 object-contain rounded shadow" />
      </template>

      <template v-else>
        <div class="flex flex-col items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-green-500 mb-4" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12l2 2l4 -4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
          </svg>
          <h2 class="text-xl font-semibold mb-2">¡Pedido creado exitosamente!</h2>
          <p class="text-[var(--text-color-secondary)]">Se ha registrado tu pedido.</p>
        </div>
      </template>

      <button @click="redirigirAPedidos" class="mt-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
        Cerrar
      </button>
    </div>
  </div>

  <!-- Modal Cargando -->
  <div v-if="cargando" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div
      class="bg-[var(--card-background)] p-6 rounded-lg shadow-lg max-w-sm w-full text-center text-[var(--text-color)]">
      <svg class="animate-spin h-8 w-8 text-blue-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
        viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
      </svg>
      <p class="text-[var(--text-color)]">Procesando pedido, por favor espere...</p>
    </div>
  </div>
  <div v-if="showMensajeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="p-6 rounded shadow-lg w-full max-w-md transition-colors"
      :style="{ backgroundColor: 'var(--modal-bg)', color: 'var(--modal-text)' }">
      <h2 class="text-xl font-semibold mb-4">Mensaje</h2>
      <p class="mb-4">{{ mensajeModal }}</p>
      <div class="flex justify-end">
        <button @click="showMensajeModal = false" class="py-2 px-4 rounded transition-colors"
          :style="{ backgroundColor: 'var(--modal-header)', color: 'var(--modal-text)' }">
          Cerrar
        </button>
      </div>
    </div>
  </div>

</template>
