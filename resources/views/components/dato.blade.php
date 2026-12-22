{{-- Muestra el dato; si falta, su etiqueta entre corchetes solo en local. --}}
@props(['valor' => null, 'falta'])
@if ($valor){{ $valor }}@elseif (app()->isLocal())<span class="pendiente">[{{ $falta }}]</span>@endif
