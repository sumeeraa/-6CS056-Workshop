@props(['route'])

<form action="{{ $route }}" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300 cursor-pointer">
        Delete
    </button>
</form>
