<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="nombre_unidad" class="form-label">{{ __('Nombre Unidad') }}</label>
            <input type="text" name="nombre_unidad" class="form-control @error('nombre_unidad') is-invalid @enderror" value="{{ old('nombre_unidad', $unidadmedida?->nombre_unidad) }}" id="nombre_unidad" placeholder="Nombre Unidad">
            {!! $errors->first('nombre_unidad', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>