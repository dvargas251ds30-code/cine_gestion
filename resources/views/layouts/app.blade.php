<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .aviso-ok        { border-left: 6px solid #2f7d52; }
        .aviso-error     { border-left: 6px solid #b3261e; }
        .acciones        { display: flex; gap: 1rem; align-items: center; }
        .estado-activo   { background: #e6f2ea; color: #2f7d52; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; }
        nav form         { margin: 0; }
        nav button       { margin: 0; padding: .35rem .9rem; }
        .marca-cine {
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-decoration: none;
    background: linear-gradient(90deg, #e50914, #ff6b00);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}
.caja-auth {
    max-width: 460px;
    margin: 2rem auto;
    padding: 2rem;
    border-radius: 12px;
    border-top: 4px solid #e50914;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
}
.caja-registro {
    max-width: 650px;
}
.caja-auth h1 {
    text-align: center;
    margin-bottom: 0.25rem;
    font-size: 1.75rem;
}
.subtitulo-auth {
    text-align: center;
    color: var(--pico-muted-color);
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}
.btn-cine {
    width: 100%;
    background: linear-gradient(90deg, #e50914, #ff6b00);
    border: none;
    color: #fff;
    font-weight: 700;
    margin-top: 0.5rem;
}
.btn-cine:hover {
    opacity: 0.92;
}
.pie-auth {
    text-align: center;
    margin-top: 1.25rem;
    font-size: 0.9rem;
}
/* Hero Banner de Cine Prime */
.hero-cine {
    background: linear-gradient(135deg, #1b0b12 0%, #2a1019 50%, #141923 100%);
    border-left: 5px solid #e50914;
    border-radius: 14px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
}
.hero-cine h1 {
    margin-bottom: 0.4rem;
    font-size: 2rem;
}
.hero-cine p {
    color: #cbd5e1;
    margin-bottom: 1.2rem;
}
.badge-rol {
    display: inline-block;
    background: #e50914;
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.6rem;
}

/* Cuadrícula de Tarjetas de Cartelera */
.grid-cartelera {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 1.25rem;
    margin-top: 1.25rem;
}
.card-pelicula {
    background: #18202c;
    border: 1px solid #263142;
    border-radius: 12px;
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.card-pelicula:hover {
    transform: translateY(-4px);
    border-color: #e50914;
}
.poster-simulado {
    height: 110px;
    border-radius: 8px;
    background: linear-gradient(120deg, #e50914, #ff6b00);
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 0.75rem;
    margin-bottom: 1rem;
    color: #fff;
    font-weight: 800;
}
.tag-clasif {
    background: rgba(0, 0, 0, 0.65);
    padding: 0.15rem 0.5rem;
    border-radius: 6px;
    font-size: 0.75rem;
}
.hora-pill {
    display: inline-block;
    background: #243042;
    border: 1px solid #3b4d68;
    color: #fff;
    padding: 0.3rem 0.65rem;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.9rem;
}
.header-modulo {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #263142;
}
.header-modulo h1 {
    margin: 0;
    font-size: 1.8rem;
}

/* Tablas modernas y limpias */
table {
    background: #18202c;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #263142;
}
table thead th {
    background: #111722;
    color: #ff6b00;
    text-transform: uppercase;
    font-size: 0.78rem;
    letter-spacing: 0.6px;
    border-bottom: 2px solid #e50914;
}
table tbody tr:hover {
    background: #1e2837;
}

/* Badges de estado y roles */
.badge-activo, .est-confirmada, .est-cartelera {
    background: rgba(34, 197, 94, 0.15);
    color: #4ade80;
    border: 1px solid rgba(34, 197, 94, 0.35);
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
}
.badge-inactivo, .est-cancelada, .est-inactiva {
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
    border: 1px solid rgba(239, 68, 68, 0.35);
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
}
.badge-info, .est-pendiente, .est-proximo_estreno {
    background: rgba(245, 158, 11, 0.15);
    color: #fbbf24;
    border: 1px solid rgba(245, 158, 11, 0.35);
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
}

/* Tarjetas de salas */
.card-sala {
    background: #18202c;
    border: 1px solid #263142;
    border-top: 4px solid #ff6b00;
    border-radius: 12px;
    padding: 1.25rem;
}
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul>
    <li>
        <a href="{{ route('inicio') }}" class="marca-cine">
            🎬 {{ config('app.name') }}
        </a>
    </li>
</ul>

            @auth
    <ul>
        <li><a href="{{ route('inicio') }}">Inicio</a></li>
        <li><a href="{{ route('funciones.index') }}">Cartelera</a></li>

        @if (auth()->user()->tieneRol('cliente'))
            <li><a href="{{ route('ventas.index') }}">🎟️ Mis Entradas</a></li>
        @endif

        @if (auth()->user()->tieneRol('taquillero'))
            <li><a href="{{ route('ventas.index') }}">🧾 Ventas Taquilla</a></li>
        @endif

        @if (auth()->user()->tieneRol('administrador'))
            <li><a href="{{ route('programacion.sala') }}">Horarios por Sala</a></li>
            <li><a href="{{ route('peliculas.index') }}">Películas</a></li>
            <li><a href="{{ route('salas.index') }}">Salas</a></li>
            <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
            <li><a href="{{ route('ventas.index') }}">Reporte Ventas</a></li>
        @endif

        <li>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="secondary outline" style="padding: 0.3rem 0.75rem;">
                    Salir ({{ auth()->user()->name }})
                </button>
            </form>
        </li>
    </ul>
@endauth

           
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>

    <footer class="container">
        <small>DSI406 · Tecnología Backend · Sistema de Cine</small>
    </footer>
</body>
</html>