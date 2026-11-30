@if ($errors->any())
    <div class="form-error" role="alert">
        <strong>Se encontraron errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf

<div class="form-grid">
    <div class="field">
        <label for="nombre">Nombre completo</label>
        <input
            id="nombre"
            type="text"
            name="nombre"
            value="{{ old('nombre', $aprendiz->nombre) }}"
            maxlength="120"
            placeholder="Ej. Camila Duque"
            required
        >
    </div>

    <div class="field">
        <label for="documento">Número de documento</label>
        <input
            id="documento"
            type="text"
            name="documento"
            value="{{ old('documento', $aprendiz->documento) }}"
            maxlength="40"
            placeholder="Escribe el documento"
            required
        >
    </div>

    <div class="field">
        <label for="correo">Correo electrónico</label>
        <input
            id="correo"
            type="email"
            name="correo"
            value="{{ old('correo', $aprendiz->correo) }}"
            maxlength="120"
            placeholder="nombre@correo.com"
            required
        >
    </div>

    <div class="field">
        <label for="ficha_id">Número de ficha <span class="field-hint">Opcional</span></label>
        <input
            id="ficha_id"
            type="number"
            name="ficha_id"
            value="{{ old('ficha_id', $aprendiz->ficha_id) }}"
            placeholder="Ej. 2874501"
        >
    </div>
</div>

<div class="form-actions">
    <button type="submit">{{ $buttonText ?? 'Guardar' }}</button>
    <a class="text-link" href="{{ route('aprendices.index') }}">Cancelar</a>
</div>
