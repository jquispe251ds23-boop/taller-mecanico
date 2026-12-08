<div class="grid">
    <label>Nombre completo
        <input name="name" value="{{ old('name', $tecnico->name) }}" @error('name') aria-invalid="true" @enderror>
        @error('name') <small>{{ $message }}</small> @enderror
    </label>
    <label>Correo electrónico
        <input type="email" name="email" value="{{ old('email', $tecnico->email) }}" @error('email') aria-invalid="true"
        @enderror>
        @error('email') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Especialidad automotriz
        <select name="especialidad" @error('especialidad') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach (\App\Models\User::ESPECIALIDADES as $esp)
                <option value="{{ $esp }}" @selected(old('especialidad', $tecnico->especialidad) === $esp)>
                    {{ $esp }}
                </option>
            @endforeach
        </select>
        @error('especialidad') <small>{{ $message }}</small> @enderror
    </label>
    <label>Celular (opcional)
        <input name="telefono" maxlength="9" value="{{ old('telefono', $tecnico->telefono) }}" @error('telefono')
        aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Contraseña {{ $tecnico->exists ? '(dejar en blanco para mantener)' : '' }}
        <input type="password" name="password" @error('password') aria-invalid="true" @enderror>
        @error('password') <small>{{ $message }}</small> @enderror
    </label>
    <label>Confirmar contraseña
        <input type="password" name="password_confirmation">
    </label>
</div>