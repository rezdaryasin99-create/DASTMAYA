@props(['buyerRequest', 'property', 'toldAt'])

{{-- "Told" when the buyer already knows. If not, a button for after the phone call. --}}
@if ($toldAt)
    <span class="font-medium">{{ __('Told') }}</span>
@elseif ($property->status === 'available')
    <form method="POST" action="{{ route('agent.buyer-requests.told', [$buyerRequest, $property]) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn-quiet">{{ __('I called them') }}</button>
    </form>
@else
    <span class="text-soft">{{ __('Not for sale now') }}</span>
@endif
