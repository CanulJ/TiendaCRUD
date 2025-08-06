<h1 style="font-family: Arial, sans-serif; margin-bottom: 20px;">Editar Producto</h1>

<form action="{{ route('productos.update', $producto) }}" method="POST" style="font-family: Arial, sans-serif; max-width: 400px;">
    @csrf
    @method('PUT')

    <label for="nombre" style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre:</label>
    <input type="text" id="nombre" name="nombre" value="{{ $producto->nombre }}" required
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <label for="descripcion" style="display: block; margin-bottom: 5px; font-weight: bold;">Descripción:</label>
    <textarea id="descripcion" name="descripcion" rows="4"
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">{{ $producto->descripcion }}</textarea>

    <label for="precio" style="display: block; margin-bottom: 5px; font-weight: bold;">Precio:</label>
    <input type="number" id="precio" name="precio" value="{{ $producto->precio }}" required step="0.01"
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <label for="stock" style="display: block; margin-bottom: 5px; font-weight: bold;">Stock:</label>
    <input type="number" id="stock" name="stock" value="{{ $producto->stock }}" required
        style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">

    <button type="submit"
        style="background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">
        Actualizar
    </button>
</form>
