<h1 style="font-family: Arial, sans-serif; margin-bottom: 20px;">Detalle del Producto</h1>

<div style="font-family: Arial, sans-serif; max-width: 400px;">

    <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
    <p><strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}</p>
    <p><strong>Stock:</strong> {{ $producto->stock }}</p>

    <a href="{{ route('productos.index') }}" 
       style="display: inline-block; margin-top: 20px; padding: 8px 12px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
       ← Volver
    </a>
</div>
