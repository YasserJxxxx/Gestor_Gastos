<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Gastos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="min-h-screen bg-linear-to-b from-sky-50 to-white">
        <div class="mx-auto max-w-md px-4 pb-10 pt-6">
            
            <div class="rounded-3xl bg-slate-900 p-5 text-white shadow-xl">
                
                <div class="flex items-center justify-between mb-4 border-b border-slate-700 pb-4">
                    <button id="btn-prev-mes" data-cy="btn-prev-mes" class="p-2 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <div class="text-center">
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Periodo</p>
                        <h1 id="mes-display" data-cy="mes-display" class="mt-1 text-lg font-semibold">Cargando...</h1>
                    </div>
                    <button id="btn-next-mes" data-cy="btn-next-mes" class="p-2 text-slate-400 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Saldo Mensual</p>
                        <p id="saldo-total" data-cy="saldo-total" class="mt-1 text-2xl font-bold">S/ 0.00</p>
                    </div>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-emerald-500/15 p-3">
                        <p class="text-xs text-emerald-200">Ingresos</p>
                        <p id="total-ingresos" class="mt-1 text-lg font-semibold text-emerald-300">S/ 0.00</p>
                    </div>
                    <div class="rounded-2xl bg-rose-500/15 p-3">
                        <p class="text-xs text-rose-200">Gastos</p>
                        <p id="total-gastos" class="mt-1 text-lg font-semibold text-rose-300">S/ 0.00</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-slate-800">Nueva transacción</h2>
                    <a href="/categorias" data-cy="link-categorias" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-sky-600 hover:bg-slate-200 transition-colors">+ Categorías</a>
                </div>
                <form id="transaccion-form" class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-sm text-slate-500">Tipo</label>
                            <select data-cy="tipo-select" id="tipo" name="tipo" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none">
                                <option value="Gasto">Gasto</option>
                                <option value="Ingreso">Ingreso</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm text-slate-500">Categoría</label>
                            <select id="categoria_id" name="categoria_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none">
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-sm text-slate-500">Monto</label>
                            <input data-cy="monto-input" type="number" step="0.01" min="0.01" id="monto" name="monto" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none" placeholder="0.00">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm text-slate-500">Fecha</label>
                            <input type="date" id="fecha" name="fecha" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-slate-500">Nota</label>
                        <input id="nota" name="nota" type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm focus:border-sky-500 focus:outline-none" placeholder="Descripción opcional">
                    </div>
                    <button data-cy="btn-guardar" type="submit" class="w-full rounded-2xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-700 transition-colors">
                        Guardar transacción
                    </button>
                    <div data-cy="mensaje-alerta" id="mensaje-alerta" class="hidden rounded-2xl px-3 py-2 text-sm"></div>
                </form>
            </div>

            <div class="mt-5 mb-10">
                <h3 class="text-sm font-semibold text-slate-700 px-1">Movimientos del mes</h3>
                <div id="lista-transacciones" class="mt-3 space-y-3"></div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('transaccion-form');
        const lista = document.getElementById('lista-transacciones');
        const alerta = document.getElementById('mensaje-alerta');
        const mesDisplay = document.getElementById('mes-display');
        
        // Estado del tiempo (Arrancamos en el mes y año actual)
        let fechaActual = new Date();
        const nombresMeses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        function formatCurrency(value) {
            return new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN' }).format(value);
        }

        function actualizarInterfazFecha() {
            mesDisplay.textContent = `${nombresMeses[fechaActual.getMonth()]} ${fechaActual.getFullYear()}`;
        }

        async function cargarTransacciones() {
            try {
                // Formateamos mes (ej: '06') y año (ej: '2026') para enviarlos a la API
                const mesParam = String(fechaActual.getMonth() + 1).padStart(2, '0');
                const anioParam = fechaActual.getFullYear();
                
                const response = await fetch(`/api/transacciones?mes=${mesParam}&anio=${anioParam}`);
                const resultado = await response.json();
                const transacciones = resultado.data || [];
                
                let ingresos = 0, gastos = 0;
                lista.innerHTML = '';
                
                if (transacciones.length === 0) {
                    lista.innerHTML = `<p data-cy="estado-vacio" class="text-center text-sm text-slate-400 py-4 bg-white rounded-2xl ring-1 ring-slate-200">No hay movimientos en este periodo.</p>`;
                }

                transacciones.forEach(item => {
                    const monto = parseFloat(item.monto);
                    const isIngreso = item.tipo === 'Ingreso';
                    if (isIngreso) ingresos += monto; else gastos += monto;

                    lista.innerHTML += `
                        <div class="rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200 flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-slate-800">${item.categoria?.nombre || 'Sin categoría'}</p>
                                <p class="text-xs text-slate-400">${item.fecha} • ${item.nota || ''}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold ${isIngreso ? 'text-emerald-600' : 'text-rose-600'}">
                                    ${isIngreso ? '+' : '-'}${formatCurrency(monto)}
                                </p>
                            </div>
                        </div>
                    `;
                });

                document.getElementById('saldo-total').textContent = formatCurrency(ingresos - gastos);
                document.getElementById('total-ingresos').textContent = formatCurrency(ingresos);
                document.getElementById('total-gastos').textContent = formatCurrency(gastos);
            } catch (error) { console.error(error); }
        }

        // Navegación en el tiempo
        document.getElementById('btn-prev-mes').addEventListener('click', () => {
            fechaActual.setMonth(fechaActual.getMonth() - 1);
            actualizarInterfazFecha();
            cargarTransacciones();
        });

        document.getElementById('btn-next-mes').addEventListener('click', () => {
            fechaActual.setMonth(fechaActual.getMonth() + 1);
            actualizarInterfazFecha();
            cargarTransacciones();
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const payload = {
                tipo: form.tipo.value,
                monto: form.monto.value,
                fecha: form.fecha.value || new Date().toISOString().split('T')[0],
                nota: form.nota.value,
                categoria_id: form.categoria_id.value
            };

            try {
                const response = await fetch('/api/transacciones', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                const resultado = await response.json();
                if (response.ok) {
                    alerta.className = 'block rounded-2xl bg-emerald-50 text-emerald-700 px-3 py-2 text-sm mt-3';
                    alerta.textContent = resultado.message;
                    form.reset();
                    fechaActual = new Date(); 
                    actualizarInterfazFecha();
                    cargarTransacciones(); 
                    setTimeout(() => alerta.classList.add('hidden'), 3000);
                } else {
                    // EL CAMINO MALO: Pintamos la alerta de rojo
                    alerta.className = 'block rounded-2xl bg-rose-50 text-rose-700 px-3 py-2 text-sm mt-3';
                    alerta.textContent = resultado.message || 'Error al guardar. Verifica los datos incompletos.';
                    setTimeout(() => alerta.classList.add('hidden'), 4000);
                }
            } catch (error) { console.error(error); }
        });

        // Inicialización
        document.getElementById('fecha').value = new Date().toISOString().split('T')[0];
        actualizarInterfazFecha();
        cargarTransacciones();
    </script>
</body>
</html>