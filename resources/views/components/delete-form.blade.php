@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-block"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <x-button type="submit" variant="danger">Delete</x-button>
</form>
