@props(['nombre', 'etiqueta', 'ayuda' => null, 'tipo' => 'text', 'valor' => null])

@php $area = $tipo === 'textarea'; @endphp

<div class="campo">
    <label for="{{ $nombre }}">{{ $etiqueta }}</label>
    @if ($ayuda)
        <p class="ayuda" id="{{ $nombre }}-ayuda">{{ $ayuda }}</p>
    @endif
    <{{ $area ? 'textarea' : 'input' }} id="{{ $nombre }}" name="{{ $nombre }}"
        @unless ($area) type="{{ $tipo }}" @if ($tipo !== 'password') value="{{ old($nombre, $valor) }}" @endif @endunless
        @error($nombre) aria-invalid="true" @enderror
        aria-describedby="{{ $nombre }}-ayuda {{ $nombre }}-error" {{ $attributes }}>@if ($area){{ old($nombre, $valor) }}</textarea>@endif

    @error($nombre)
        <p class="falta" id="{{ $nombre }}-error">{{ $message }}</p>
    @enderror
</div>
