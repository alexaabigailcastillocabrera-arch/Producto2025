<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="nombre_producto" class="form-label">{{ __('Nombre Producto') }}</label>
            <input type="text" name="nombre_producto" class="form-control @error('nombre_producto') is-invalid @enderror" value="{{ old('nombre_producto', $producto?->nombre_producto) }}" id="nombre_producto" placeholder="Nombre Producto">
            {!! $errors->first('nombre_producto', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion_producto" class="form-label">{{ __('Descripcion Producto') }}</label>
            <input type="text" name="descripcion_producto" class="form-control @error('descripcion_producto') is-invalid @enderror" value="{{ old('descripcion_producto', $producto?->descripcion_producto) }}" id="descripcion_producto" placeholder="Descripcion Producto">
            {!! $errors->first('descripcion_producto', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="precio_compra" class="form-label">{{ __('Precio Compra') }}</label>
            <input type="text" name="precio_compra" class="form-control @error('precio_compra') is-invalid @enderror" value="{{ old('precio_compra', $producto?->precio_compra) }}" id="precio_compra" placeholder="Precio Compra">
            {!! $errors->first('precio_compra', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="preciounitario" class="form-label">{{ __('Preciounitario') }}</label>
            <input type="text" name="preciounitario" class="form-control @error('preciounitario') is-invalid @enderror" value="{{ old('preciounitario', $producto?->preciounitario) }}" id="preciounitario" placeholder="Preciounitario">
            {!! $errors->first('preciounitario', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_ingreso" class="form-label">{{ __('Fecha Ingreso') }}</label>
            <input type="text" name="fecha_ingreso" class="form-control @error('fecha_ingreso') is-invalid @enderror" value="{{ old('fecha_ingreso', $producto?->fecha_ingreso) }}" id="fecha_ingreso" placeholder="Fecha Ingreso">
            {!! $errors->first('fecha_ingreso', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cantidad_ingresada" class="form-label">{{ __('Cantidad Ingresada') }}</label>
            <input type="text" name="cantidad_ingresada" class="form-control @error('cantidad_ingresada') is-invalid @enderror" value="{{ old('cantidad_ingresada', $producto?->cantidad_ingresada) }}" id="cantidad_ingresada" placeholder="Cantidad Ingresada">
            {!! $errors->first('cantidad_ingresada', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="stock" class="form-label">{{ __('Stock') }}</label>
            <input type="text" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $producto?->stock) }}" id="stock" placeholder="Stock">
            {!! $errors->first('stock', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado" class="form-label">{{ __('Estado') }}</label>
            <input type="text" name="estado" class="form-control @error('estado') is-invalid @enderror" value="{{ old('estado', $producto?->estado) }}" id="estado" placeholder="Estado">
            {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="modelo_id" class="form-label">{{ __('Modelo Id') }}</label>
            <input type="text" name="modelo_id" class="form-control @error('modelo_id') is-invalid @enderror" value="{{ old('modelo_id', $producto?->modelo_id) }}" id="modelo_id" placeholder="Modelo Id">
            {!! $errors->first('modelo_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="marca_id" class="form-label">{{ __('Marca Id') }}</label>
            <input type="text" name="marca_id" class="form-control @error('marca_id') is-invalid @enderror" value="{{ old('marca_id', $producto?->marca_id) }}" id="marca_id" placeholder="Marca Id">
            {!! $errors->first('marca_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="categoria_id" class="form-label">{{ __('Categoria Id') }}</label>
            <input type="text" name="categoria_id" class="form-control @error('categoria_id') is-invalid @enderror" value="{{ old('categoria_id', $producto?->categoria_id) }}" id="categoria_id" placeholder="Categoria Id">
            {!! $errors->first('categoria_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="unidadmedida_id" class="form-label">{{ __('Unidadmedida Id') }}</label>
            <input type="text" name="unidadmedida_id" class="form-control @error('unidadmedida_id') is-invalid @enderror" value="{{ old('unidadmedida_id', $producto?->unidadmedida_id) }}" id="unidadmedida_id" placeholder="Unidadmedida Id">
            {!! $errors->first('unidadmedida_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>