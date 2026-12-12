@extends('layouts.app')

@section('title', 'Procesar Venta y Cobro - El Dorado')
@section('page_title', 'Caja: Registro de Venta y Emisión de Boleta')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/ventas-boleta.css') }}">
@endpush

@section('content')
<div class="row g-4">
    <!-- Columna Izquierda: Origen de la Venta (Comanda o Venta Directa) -->
    <div class="col-lg-7">
        <!-- Selector de Pedido Pendiente de Salón -->
        <div class="card card-custom mb-3">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-receipt text-warning me-1"></i> Comandas Listas para Cobro</h6>
                <span class="badge bg-primary">{{ $pedidosPendientesPago->count() }} esperando cobro</span>
            </div>
            <div class="card-body p-3">
                @if($pedidosPendientesPago->isNotEmpty())
                    <div class="list-group list-group-flush mb-2">
                        @foreach($pedidosPendientesPago as $p)
                            <a href="{{ route('ventas.create', ['pedido_id' => $p->id]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-2 {{ ($pedido && $pedido->id === $p->id) ? 'active bg-warning-subtle text-dark border-warning' : '' }}">
                                <div>
                                    <span class="fw-bold">Comanda #{{ $p->id }} &bull; {{ $p->mesa ? $p->mesa->numero : $p->tipo }}</span>
                                    <small class="d-block text-muted">Mozo: {{ $p->user->name }} &bull; {{ $p->detalles->count() }} productos</small>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold text-success fs-6">S/ {{ number_format($p->total, 2) }}</span>
                                    <small class="d-block text-muted">{{ $p->estado }}</small>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0 text-center py-2">
                        <em>No hay comandas pendientes de pago en este momento.</em>
                    </p>
                @endif
                @if($pedido)
                    <div class="text-end mt-2">
                        <a href="{{ route('ventas.create') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i> Desvincular comanda (Venta directa)
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Selección Manual de Productos (Venta Directa o Agregar Adicionales) -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam text-warning me-1"></i> Agregar Productos a la Venta</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-8">
                        <select id="select-producto" class="form-select form-select-sm">
                            <option value="">-- Seleccionar Producto de la Carta --</option>
                            @foreach($productos as $prod)
                                <option value="{{ $prod->id }}" data-nombre="{{ $prod->nombre }}" data-precio="{{ $prod->precio }}" data-stock="{{ $prod->stock }}">
                                    {{ $prod->nombre }} - S/ {{ number_format($prod->precio, 2) }} (Stock: {{ $prod->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-sm btn-outline-dark w-100 fw-semibold" onclick="agregarProductoDirecto()">
                            <i class="bi bi-plus-circle me-1"></i> Añadir a Caja
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Facturación y Confirmación de Transacción -->
    <div class="col-lg-5">
        <form action="{{ route('ventas.store') }}" method="POST" id="form-venta">
            @csrf
            @if($pedido)
                <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
            @endif

            <div class="card card-custom">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-cash-coin text-warning me-1"></i> Liquidación de Venta</h6>
                    <span class="badge bg-success-subtle text-success border border-success">Boleta B001</span>
                </div>
                <div class="card-body p-3">
                    @if($pedido)
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <strong>Cobrando Comanda #{{ $pedido->id }}:</strong> {{ $pedido->mesa ? $pedido->mesa->numero : $pedido->tipo }}
                        </div>
                    @else
                        <div class="alert alert-light border py-2 px-3 small mb-3 text-muted">
                            <i class="bi bi-info-circle me-1"></i> Venta Directa en Mostrador
                        </div>
                    @endif

                    <!-- Tabla de Productos a Facturar -->
                    <div class="table-responsive mb-3 billing-table-scroll">
                        <table class="table table-sm align-middle mb-0" id="tabla-venta">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="col-qty-sm text-center">Cant.</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="items-venta">
                                <!-- Se puebla con el pedido si existe, o dinámicamente -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Método de Pago -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Medio de Pago <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metodo_pago" id="mp-efectivo" value="Efectivo" checked>
                                <label class="btn btn-outline-secondary w-100 py-2 small" for="mp-efectivo">
                                    <i class="bi bi-cash d-block fs-5"></i> Efectivo
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metodo_pago" id="mp-tarjeta" value="Tarjeta">
                                <label class="btn btn-outline-secondary w-100 py-2 small" for="mp-tarjeta">
                                    <i class="bi bi-credit-card d-block fs-5"></i> Tarjeta
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metodo_pago" id="mp-yape" value="Yape/Plin">
                                <label class="btn btn-outline-secondary w-100 py-2 small" for="mp-yape">
                                    <i class="bi bi-qr-code d-block fs-5"></i> Yape/Plin
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Cuadro de Totales (Subtotal + Total) -->
                    <div class="bg-light p-3 rounded mb-3">
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span class="fw-semibold">Subtotal:</span>
                            <span id="txt-subtotal" class="fw-bold">S/ 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                            <span class="fs-5 fw-bold text-dark">TOTAL A COBRAR:</span>
                            <span class="fs-4 fw-bold text-success" id="txt-total">S/ 0.00</span>
                        </div>
                    </div>

                    <div class="alert alert-light border py-2 px-3 small text-muted mb-3">
                        <i class="bi bi-shield-lock-fill text-warning me-1"></i>
                        <strong>Transacción Segura (DB::transaction):</strong> El inventario se validará y descontará automáticamente al confirmar.
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark rounded-pill shadow-sm" id="btn-procesar-venta" disabled>
                        <i class="bi bi-printer-fill me-1"></i> Confirmar Pago y Emitir Boleta
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let ventaItems = [];

    @if($pedido)
        @foreach($pedido->detalles as $det)
            ventaItems.push({
                id: {{ $det->producto_id }},
                nombre: '{{ addslashes($det->producto->nombre) }}',
                precio: {{ $det->precio }},
                cantidad: {{ $det->cantidad }},
                stock: {{ $det->producto->stock }}
            });
        @endforeach
    @endif

    function agregarProductoDirecto() {
        const select = document.getElementById('select-producto');
        const id = select.value;
        if (!id) return;

        const opt = select.selectedOptions[0];
        const nombre = opt.dataset.nombre;
        const precio = parseFloat(opt.dataset.precio);
        const stock = parseInt(opt.dataset.stock);

        const existe = ventaItems.find(it => it.id == id);
        if (existe) {
            if (existe.cantidad + 1 > stock) {
                alert(`Stock insuficiente para "${nombre}". Disponible: ${stock}`);
                return;
            }
            existe.cantidad++;
        } else {
            if (stock < 1) {
                alert(`El producto "${nombre}" no tiene stock disponible.`);
                return;
            }
            ventaItems.push({ id, nombre, precio, cantidad: 1, stock });
        }
        select.value = '';
        renderVenta();
    }

    function cambiarCantVenta(index, delta) {
        const item = ventaItems[index];
        const nueva = item.cantidad + delta;
        if (nueva <= 0) {
            ventaItems.splice(index, 1);
        } else if (nueva > item.stock) {
            alert(`Stock insuficiente para "${item.nombre}". Disponible: ${item.stock}`);
        } else {
            item.cantidad = nueva;
        }
        renderVenta();
    }

    function renderVenta() {
        const tbody = document.getElementById('items-venta');
        tbody.innerHTML = '';

        if (ventaItems.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center py-4 text-muted small">
                        <em>Seleccione una comanda pendiente o añada productos de la carta para facturar.</em>
                    </td>
                </tr>
            `;
            document.getElementById('txt-subtotal').textContent = 'S/ 0.00';
            document.getElementById('txt-total').textContent = 'S/ 0.00';
            document.getElementById('btn-procesar-venta').disabled = true;
            return;
        }

        let total = 0;
        ventaItems.forEach((it, idx) => {
            const sub = it.precio * it.cantidad;
            total += sub;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <span class="small fw-semibold text-dark d-block">${it.nombre}</span>
                    <small class="text-muted">S/ ${it.precio.toFixed(2)} c/u</small>
                    <input type="hidden" name="productos[${idx}][id]" value="${it.id}">
                </td>
                <td class="text-center fw-bold">${it.cantidad}
                <input type="hidden"name="productos[${idx}][cantidad]"
                    value="${it.cantidad}"></td>
                </td>
                <td class="text-end small fw-bold">S/ ${sub.toFixed(2)}</td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('txt-subtotal').textContent = `S/ ${total.toFixed(2)}`;
        document.getElementById('txt-total').textContent = `S/ ${total.toFixed(2)}`;
        document.getElementById('btn-procesar-venta').disabled = false;
    }

    document.addEventListener('DOMContentLoaded', renderVenta);
</script>
@endpush
