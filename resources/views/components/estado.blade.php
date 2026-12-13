@props(['activo'])

@if ($activo)
    <mark class="estado-activo">Activa</mark>
@else
    <mark class="estado-inactivo">Inactiva</mark>
@endif