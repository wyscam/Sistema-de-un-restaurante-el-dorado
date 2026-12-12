@extends('layouts.app')

@section('title', 'Tomar Pedido - El Dorado')
@section('page_title', 'Registro de Comanda en Mesa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/pedidos-cocina.css') }}">
@endpush

@section('content')
<form action="{{ route('pedidos.store') }}" method="POST" id="form-pedido">
    @csrf

    <div class="row g-4">
        <!-- Columna Izquierda: Selección de Mesa y Catálogo de Platos -->
        <div class="col-lg-7">
            <!-- Datos de Mesa y Atención -->
            <div class="card card-custom mb-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-geo-alt-fill text-warning me-1"></i> Ubicación del Pedido</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Tipo de Pedido <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo-pedido" class="form-select" onchange="toggleMesaField()">
                                <option value="Salón" {{ old('tipo', 'Salón') === 'Salón' ? 'selected' : '' }}>Atención en Salón (Mesa)</option>
                                <option value="Llevar" {{ old('tipo') === 'Llevar' ? 'selected' : '' }}>Para Llevar</option>
                            </select>
                        </div>
                        <div class="col-md-7" id="campo-mesa">
                            <label class="form-label small fw-semibold">Seleccionar Mesa <span class="text-danger">*</span></label>
                            <select name="mesa_id" id="mesa_id" class="form-select">
                                <option value="">-- Elija una Mesa Disponible --</option>
                                @foreach($mesas as $mesa)
                                    <option value="{{ $mesa->id }}" {{ (old('mesa_id', $mesaIdSeleccionada) == $mesa->id) ? 'selected' : '' }}>
                                        {{ $mesa->numero }} (Capacidad: {{ $mesa->capacidad }} personas) - {{ $mesa->estado }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catálogo de Productos y Platos -->
            <div class="card card-custom">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-menu-button-wide text-warning me-1"></i> Carta del Restaurante</h6>
                    <small class="text-muted">Haga clic en un producto para añadirlo</small>
                </div>
                <div class="card-body p-3">
                    <!-- Nav Tabs por Categoría -->
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        @foreach($categorias as $idx => $cat)
                            <li class="nav-item me-1 mb-1" role="presentation">
                                <button class="nav-link btn-sm {{ $idx === 0 ? 'active' : '' }}" id="pills-cat-{{ $cat->id }}-tab" data-bs-toggle="pill" data-bs-target="#pills-cat-{{ $cat->id }}" type="button" role="tab">
                                    {{ $cat->nombre }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Contenido de Platos por Categoría -->
                    <div class="tab-content" id="pills-tabContent">
                        @foreach($categorias as $idx => $cat)
                            <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}" id="pills-cat-{{ $cat->id }}" role="tabpanel">
                                <div class="row g-2">
                                    @forelse($cat->productos as $prod)
                                        <div class="col-md-6">
                                            <div class="p-2 border rounded d-flex justify-content-between align-items-center bg-white shadow-sm h-100">
                                                <div>
                                                    <span class="fw-bold d-block text-dark small">{{ $prod->nombre }}</span>
                                                    <span class="text-success fw-bold small">S/ {{ number_format($prod->precio, 2) }}</span>
                                                    <span class="text-muted small ms-2">(Stock: {{ $prod->stock }})</span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill" onclick="agregarProducto({{ $prod->id }}, '{{ addslashes($prod->nombre) }}', {{ $prod->precio }}, {{ $prod->stock }})">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 py-3 text-center text-muted small">
                                            No hay productos disponibles en esta categoría.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Detalle de Comanda / Carrito -->
        <div class="col-lg-5">
            <div class="card card-custom h-100 d-flex flex-column">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff text-warning me-1"></i> Detalle de la Comanda</h6>
                    <span class="badge bg-warning text-dark fw-bold">Estado: Pendiente</span>
                </div>
                <div class="card-body p-3 flex-grow-1 d-flex flex-column">
                    <!-- Lista de Ítems en el Carrito -->
                    <div class="flex-grow-1 mb-3 cart-items-scroll">
                        <table class="table table-sm align-middle mb-0" id="tabla-comanda">
                            <thead class="table-light">
                                <tr>
                                    <th>Plato / Detalle</th>
                                    <th class="col-qty text-center">Cant.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="col-action"></th>
                                </tr>
                            </thead>
                            <tbody id="lista-items">
                                <!-- Se llena dinámicamente con JavaScript -->
                                <tr id="fila-vacia">
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-basket3 fs-2 d-block text-secondary opacity-50 mb-2"></i>
                                        <em>Aún no ha seleccionado productos para esta orden.</em>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Observaciones para Cocina -->
                    <div class="mb-3">
                        <label for="observaciones" class="form-label small fw-semibold">Observaciones / Notas para Cocina</label>
                        <textarea name="observaciones" id="observaciones" rows="2" class="form-control form-control-sm" placeholder="Ej. Trucha término bien frito, cuy sin picante, etc."></textarea>
                    </div>

                    <!-- Totales y Botón de Enviar a Cocina -->
                    <div class="border-top pt-3 mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fs-5 fw-bold text-dark">Total Estimado:</span>
                            <span class="fs-4 fw-bold text-success" id="total-estimado">S/ 0.00</span>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark rounded-pill shadow-sm" id="btn-enviar-pedido" disabled>
                            <i class="bi bi-send-fill me-1"></i> Enviar Comanda a Cocina
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let carrito = {};

    function toggleMesaField() {
        const tipo = document.getElementById('tipo-pedido').value;
        const campoMesa = document.getElementById('campo-mesa');
        const selectMesa = document.getElementById('mesa_id');
        if (tipo === 'Salón') {
            campoMesa.style.display = 'block';
            selectMesa.required = true;
        } else {
            campoMesa.style.display = 'none';
            selectMesa.required = false;
            selectMesa.value = '';
        }
    }

    function agregarProducto(id, nombre, precio, maxStock) {
        if (!carrito[id]) {
            if (maxStock < 1) {
                alert(`El producto "${nombre}" no cuenta con stock disponible.`);
                return;
            }
            carrito[id] = {
                id: id,
                nombre: nombre,
                precio: parseFloat(precio),
                cantidad: 1,
                maxStock: maxStock,
                notas: ''
            };
        } else {
            if (carrito[id].cantidad + 1 > maxStock) {
                alert(`No puede agregar más unidades de "${nombre}". Stock máximo disponible: ${maxStock}`);
                return;
            }
            carrito[id].cantidad++;
        }
        renderizarTabla();
    }

    function cambiarCantidad(id, delta) {
        if (!carrito[id]) return;
        const nuevaCantidad = carrito[id].cantidad + delta;
        if (nuevaCantidad <= 0) {
            delete carrito[id];
        } else if (nuevaCantidad > carrito[id].maxStock) {
            alert(`Stock insuficiente para "${carrito[id].nombre}". Máximo disponible: ${carrito[id].maxStock}`);
        } else {
            carrito[id].cantidad = nuevaCantidad;
        }
        renderizarTabla();
    }

    function eliminarItem(id) {
        delete carrito[id];
        renderizarTabla();
    }

    function renderizarTabla() {
        const tbody = document.getElementById('lista-items');
        const keys = Object.keys(carrito);
        tbody.innerHTML = '';

        if (keys.length === 0) {
            tbody.innerHTML = `
                <tr id="fila-vacia">
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-basket3 fs-2 d-block text-secondary opacity-50 mb-2"></i>
                        <em>Aún no ha seleccionado productos para esta orden.</em>
                    </td>
                </tr>
            `;
            document.getElementById('total-estimado').textContent = 'S/ 0.00';
            document.getElementById('btn-enviar-pedido').disabled = true;
            return;
        }

        let total = 0;
        keys.forEach((key, index) => {
            const item = carrito[key];
            const subtotal = item.precio * item.cantidad;
            total += subtotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <span class="fw-semibold text-dark small d-block">${item.nombre}</span>
                    <small class="text-muted">S/ ${item.precio.toFixed(2)} c/u</small>
                    <input type="hidden" name="productos[${index}][id]" value="${item.id}">
                </td>
                <td class="text-center">
                    <div class="input-group input-group-sm">
                        <button type="button" class="btn btn-outline-secondary" onclick="cambiarCantidad(${item.id}, -1)">-</button>
                        <input type="text" class="form-control text-center px-1" name="productos[${index}][cantidad]" value="${item.cantidad}" readonly>
                        <button type="button" class="btn btn-outline-secondary" onclick="cambiarCantidad(${item.id}, 1)">+</button>
                    </div>
                </td>
                <td class="text-end fw-bold text-dark small">
                    S/ ${subtotal.toFixed(2)}
                </td>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="eliminarItem(${item.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('total-estimado').textContent = `S/ ${total.toFixed(2)}`;
        document.getElementById('btn-enviar-pedido').disabled = false;
    }

    document.addEventListener('DOMContentLoaded', toggleMesaField);
</script>
@endpush
