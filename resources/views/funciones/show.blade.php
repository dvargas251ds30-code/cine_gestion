@extends('layouts.app')

@section('titulo', 'Seleccionar Butacas')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🎬 {{ $funcion->pelicula->titulo }} <span class="tag-clasif">{{ $funcion->pelicula->clasificacion }}</span></h1>
            <p style="margin:0; color:#cbd5e1;">
                📅 {{ $funcion->fecha_hora_inicio->format('d/m/Y') }} · ⏰ {{ $funcion->fecha_hora_inicio->format('H:i') }}
                · 🏟️ {{ $funcion->sala->nombre }} ({{ $funcion->sala->tipo }})
                · Precio por entrada: <strong style="color:#ff6b00;">S/ {{ number_format($funcion->precio_base, 2) }}</strong>
            </p>
        </div>
        <a href="{{ route('funciones.index') }}" role="button" class="secondary outline">← Volver a Cartelera</a>
    </div>

    @error('butacas')
        <article style="border-left: 4px solid #e50914; background: rgba(229,9,20,0.12); color:#fca5a5;">
            {{ $message }}
        </article>
    @enderror

    <form method="POST" action="{{ route('ventas.store', $funcion) }}">
        @csrf

        <article style="text-align:center; background:#141a24;">
            <div style="background: linear-gradient(90deg, transparent, #ff6b00, transparent); height: 6px; width: 70%; margin: 0 auto 0.5rem; border-radius: 99px;"></div>
            <small style="letter-spacing: 3px; color:#94a3b8;">PANTALLA</small>

            <div style="margin: 1.5rem 0; overflow-x: auto;">
                @foreach ($mapaButacas as $fila => $butacas)
                    <div style="display:flex; gap:0.45rem; justify-content:center; align-items:center; margin-bottom:0.5rem;">
                        <strong style="width:24px; color:#ff6b00;">{{ $fila }}</strong>
                        @foreach ($butacas as $butaca)
                            @php $ocupada = in_array($butaca->id, $ocupadas); @endphp
                            @if ($ocupada)
                                <span style="padding:0.35rem 0.55rem; border-radius:6px; background:#334155; color:#64748b; font-size:0.8rem; cursor:not-allowed;" title="Ocupada">
                                    {{ $butaca->codigo }}
                                </span>
                            @else
                                <label style="margin:0; cursor:pointer;">
                                    <input type="checkbox" name="butacas[]" value="{{ $butaca->id }}"
                                           class="check-butaca" data-codigo="{{ $butaca->codigo }}"
                                           style="display:none;">
                                    <span class="pill-butaca" style="display:inline-block; padding:0.35rem 0.55rem; border-radius:6px; border:1px solid #3b82f6; color:#93c5fd; font-size:0.8rem; user-select:none;">
                                        {{ $butaca->codigo }}
                                    </span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div style="display:flex; justify-content:center; gap:1.5rem; font-size:0.85rem; color:#94a3b8;">
                <span>🟦 Disponible</span>
                <span>🟥 Seleccionada</span>
                <span>⬛ Ocupada</span>
            </div>
        </article>

        @if (auth()->user()->tieneRol('cliente') || auth()->user()->tieneRol('taquillero'))
            <article>
                <div class="grid">
                    <div>
                        <small>BUTACAS SELECCIONADAS</small>
                        <h4 id="resumen-butacas" style="margin:0.2rem 0; color:#fff;">Ninguna</h4>
                        <strong style="color:#ff6b00; font-size:1.2rem;">Total: S/ <span id="resumen-total">0.00</span></strong>
                    </div>

                    <label>Método de pago
                        <select name="metodo_pago">
                            <option value="tarjeta">Tarjeta Crédito / Débito</option>
                            <option value="yape">Yape</option>
                            <option value="plin">Plin</option>
                            @if (auth()->user()->tieneRol('taquillero'))
                                <option value="efectivo">Efectivo en Caja</option>
                            @endif
                        </select>
                    </label>

                    <div style="display:flex; align-items:end;">
                        <button type="submit" class="btn-cine" style="margin:0;">
                            🎟️ Confirmar Compra
                        </button>
                    </div>
                </div>
            </article>
        @endif
    </form>

    @can('update', $funcion)
        <div class="acciones">
            <a href="{{ route('funciones.edit', $funcion) }}" role="button">Editar Función</a>
            <form method="POST" action="{{ route('funciones.destroy', $funcion) }}"
                  onsubmit="return confirm('¿Eliminar esta función de la cartelera?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        </div>
    @endcan

    <script>
        const precioBase = {{ $funcion->precio_base }};
        const checks = document.querySelectorAll('.check-butaca');
        const resumenButacas = document.getElementById('resumen-butacas');
        const resumenTotal = document.getElementById('resumen-total');

        checks.forEach(chk => {
            chk.addEventListener('change', () => {
                const pill = chk.nextElementSibling;
                if (chk.checked) {
                    pill.style.background = '#e50914';
                    pill.style.borderColor = '#e50914';
                    pill.style.color = '#fff';
                } else {
                    pill.style.background = 'transparent';
                    pill.style.borderColor = '#3b82f6';
                    pill.style.color = '#93c5fd';
                }

                const seleccionadas = Array.from(checks)
                    .filter(c => c.checked)
                    .map(c => c.dataset.codigo);

                if (resumenButacas) {
                    resumenButacas.textContent = seleccionadas.length ? seleccionadas.join(', ') : 'Ninguna';
                    resumenTotal.textContent = (seleccionadas.length * precioBase).toFixed(2);
                }
            });
        });
    </script>
@endsection