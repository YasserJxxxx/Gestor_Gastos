<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Categorías</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="min-h-screen bg-linear-to-b from-sky-50 to-white">
        <div class="mx-auto max-w-md px-4 pb-10 pt-6">
            
            <div class="mb-5 flex items-center justify-between">
                <a href="/" class="flex items-center text-sm font-semibold text-sky-600 hover:text-sky-800">
                    ← Volver al Dashboard
                </a>
                <h1 class="text-xl font-bold text-slate-800">Categorías</h1>
            </div>

            <div class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-base font-semibold text-slate-800">Crear nueva categoría</h2>
                <form id="categoria-form" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-sm text-slate-500">Nombre</label>
                        <input data-cy="cat-nombre" type="text" id="nombre" name="nombre" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none" placeholder="Ej. Educación">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-slate-500">Tipo</label>
                        <select data-cy="cat-tipo" id="tipo" name="tipo" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none">
                            <option value="Gasto">Gasto</option>
                            <option value="Ingreso">Ingreso</option>
                        </select>
                    </div>
                    <button data-cy="cat-btn-guardar" type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                        Guardar Categoría
                    </button>
                    <div data-cy="cat-mensaje" id="mensaje-alerta" class="hidden rounded-2xl px-3 py-2 text-sm"></div>
                </form>
            </div>

            <div class="mt-5">
                <h3 class="px-1 text-sm font-semibold text-slate-700">Tus Categorías</h3>
                <div id="lista-categorias" class="mt-3 space-y-2"></div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('categoria-form');
        const lista = document.getElementById('lista-categorias');
        const alerta = document.getElementById('mensaje-alerta');

        function mostrarMensaje(texto, esError = false) {
            alerta.className = `block rounded-2xl px-3 py-2 text-sm mt-3 ${esError ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700'}`;
            alerta.textContent = texto;
            setTimeout(() => { alerta.classList.add('hidden'); }, 4000);
        }

        async function cargarCategorias() {
            try {
                const response = await fetch('/api/categorias');
                const resultado = await response.json();
                const categorias = resultado.data || [];
                
                lista.innerHTML = '';
                categorias.forEach(cat => {
                    const isIngreso = cat.tipo === 'Ingreso';
                    lista.innerHTML += `
                        <div class="flex items-center justify-between rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                            <div>
                                <p class="font-semibold text-slate-800">${cat.nombre}</p>
                                <span class="text-xs font-medium ${isIngreso ? 'text-emerald-600' : 'text-rose-600'}">${cat.tipo}</span>
                            </div>
                            <button onclick="eliminarCategoria(${cat.id})" data-cy="btn-eliminar-${cat.id}" class="text-rose-500 hover:text-rose-700 p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    `;
                });
            } catch (error) { console.error(error); }
        }

        async function eliminarCategoria(id) {
            if (!confirm('¿Estás seguro de eliminar esta categoría?')) return;
            
            try {
                const response = await fetch(`/api/categorias/${id}`, { method: 'DELETE' });
                const resultado = await response.json();
                
                if (response.ok) {
                    mostrarMensaje(resultado.message);
                    cargarCategorias();
                } else {
                    mostrarMensaje(resultado.message, true); // True = Error (422)
                }
            } catch (error) { console.error(error); }
        }

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const payload = { nombre: form.nombre.value, tipo: form.tipo.value };

            try {
                const response = await fetch('/api/categorias', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                const resultado = await response.json();
                if (response.ok) {
                    mostrarMensaje(resultado.message);
                    form.reset();
                    cargarCategorias();
                } else {
                    mostrarMensaje(resultado.message || 'Error de validación', true);
                }
            } catch (error) { console.error(error); }
        });

        cargarCategorias();
    </script>
</body>
</html>