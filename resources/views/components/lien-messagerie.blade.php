@php
    $nonLus = \App\Models\Message::where('destinataire_id', auth()->id())->whereNull('lu_le')->count();
@endphp

<a href="{{ route('messagerie') }}"
   {{ $attributes->merge(['class' => 'inline-block px-4 py-2 rounded-md hover:opacity-90', 'style' => 'background-color:#1f2937;color:#ffffff;']) }}>
    Messagerie @if ($nonLus) ({{ $nonLus }} non lu{{ $nonLus > 1 ? 's' : '' }}) @endif
</a>
