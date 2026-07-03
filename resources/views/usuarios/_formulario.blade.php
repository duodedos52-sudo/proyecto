<div class="form-grid">
    <div class="field">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre ?? '') }}" required>
        @error('nombre') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="email">Correo *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}" required>
        @error('email') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="rol">Rol *</label>
        <select id="rol" name="rol">
            <option value="empleado" @selected(old('rol', $usuario->rol ?? 'empleado') == 'empleado')>Empleado</option>
            <option value="admin" @selected(old('rol', $usuario->rol ?? '') == 'admin')>Administrador</option>
        </select>
    </div>
    <div class="field">
        <label for="contrasena">{{ isset($usuario) ? 'Nueva contraseña' : 'Contraseña *' }}</label>
        <input type="password" id="contrasena" name="contrasena"
               placeholder="{{ isset($usuario) ? 'Dejar en blanco para no cambiarla' : 'Mínimo 6 caracteres' }}"
               @if (!isset($usuario)) required @endif>
        @error('contrasena') <span class="err">{{ $message }}</span> @enderror
    </div>
</div>
