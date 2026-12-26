@props(['usuario' => null])

@php $propia = $usuario?->is(auth()->user()); @endphp

<x-campo nombre="name" etiqueta="Nombre" :valor="$usuario?->name" maxlength="255" autocomplete="off" required />
<x-campo nombre="email" etiqueta="Correo para entrar" tipo="email" :valor="$usuario?->email" autocomplete="off" required />
<fieldset>
    <legend>Rol</legend>
    @foreach (App\Enums\Rol::cases() as $rol)
        <label class="rol">
            <input type="radio" name="rol" value="{{ $rol->value }}" @checked(old('rol', $usuario?->rol->value) === $rol->value) required>
            <span><b>{{ $rol->nombre() }}.</b> {{ $rol->permisos() }}</span>
        </label>
    @endforeach
    @error('rol')
        <p class="falta">{{ $message }}</p>
    @enderror
</fieldset>
@unless ($propia)
    <x-campo nombre="password" :etiqueta="$usuario ? 'Clave nueva (opcional)' : 'Clave inicial'" tipo="password" ayuda="12 letras o más. La persona puede cambiarla en Mi clave." autocomplete="new-password" />
@endunless
