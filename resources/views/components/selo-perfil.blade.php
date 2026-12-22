@props(['perfil'])
@php($p = is_object($perfil) ? ($perfil->value ?? (string) $perfil) : $perfil)
<span class="selo selo-{{ $p }}">{{ ucfirst($p) }}</span>
