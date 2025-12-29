@props(['route'])

<form action="{{ $route }}" method="POST"
      onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">

    @csrf
    @method('DELETE')

    <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
        Eliminar
    </button>
</form>
