@props(['property', 'status'])

{{-- One button that moves a property to another column of the board. --}}
<form method="POST" action="{{ route('agent.properties.status', $property) }}">
    @csrf
    @method('PATCH')
    <button type="submit" name="status" value="{{ $status }}" {{ $attributes->merge(['class' => 'btn-quiet']) }}>{{ $slot }}</button>
</form>
