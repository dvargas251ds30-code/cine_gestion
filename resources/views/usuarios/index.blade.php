@extends('layouts.app')

@section('titulo', 'Gestión de Usuarios')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>👥 Usuarios del Sistema</h1>
            <small>Administradores, personal de taquilla y clientes registrados</small>
        </div>
        <a href="{{ route('usuarios.create') }}" role="button" class="btn-cine" style="width:auto;">
            + Nuevo Usuario
        </a>
    </div>

    <form method="GET" action="{{ route('usuarios.index') }}" class="grid">
        <input type="search" name="buscar" placeholder="Buscar por nombre, correo o DNI..." value="{{ request('buscar') }}">
        <select name="rol">
            <option value="">Todos los roles</option>
            <option value="administrador" @selected(request('rol') === 'administrador')>Administrador</option>
            <option value="taquillero" @selected(request('rol') === 'taquillero')>Taquillero</option>
            <option value="cliente" @selected(request('rol') === 'cliente')>Cliente</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>DNI</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($usuarios as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->dni ?? '—' }}</td>
                <td>
                    @if ($u->rol === 'administrador')
                        <span class="badge-inactivo">Administrador</span>
                    @elseif ($u->rol === 'taquillero')
                        <span class="badge-info">Taquillero</span>
                    @else
                        <span class="badge-activo">Cliente</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('usuarios.edit', $u) }}">Editar</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No se encontraron usuarios.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1.5rem;">
        {{ $usuarios->links() }}
    </div>
@endsection