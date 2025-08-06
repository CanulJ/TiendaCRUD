<h1 style="font-family: Arial, sans-serif; margin-bottom: 20px;">Lista de Productos</h1>

<a href="{{ route('productos.create') }}" style="display: inline-block; margin-bottom: 15px; padding: 8px 12px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">
    + Nuevo Producto
</a>

@if(session('success'))
    <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
    <thead style="background-color: #007bff; color: white;">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $producto)
            <tr>
                <td>{{ $producto->nombre }}</td>
                <td>${{ number_format($producto->precio, 2) }}</td>
                <td>{{ $producto->stock }}</td>
                <td>
                    <a href="{{ route('productos.show', $producto) }}" style="margin-right: 8px; color: #17a2b8; text-decoration: none;">Ver</a>
                    <a href="{{ route('productos.edit', $producto) }}" style="margin-right: 8px; color: #ffc107; text-decoration: none;">Editar</a>
                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar este producto?');" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0;">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center;">No hay productos disponibles.</td>
            </tr>
        @endforelse
    </tbody>
</table>
