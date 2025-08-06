<h1 style="font-family: Arial, sans-serif; margin-bottom: 20px;">Crear Producto</h1>

<form action="{{ route('productos.store') }}" method="POST" style="font-family: Arial, sans-serif; max-width: 400px;">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" required
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <textarea name="descripcion" placeholder="Descripción" rows="4"
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;"></textarea>

    <input type="number" name="precio" placeholder="Precio" required step="0.01"
        style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">

    <input type="number" name="stock" placeholder="Stock" required
        style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">

    <button type="submit"
        style="background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">
        Guardar
    </button>
</form>
