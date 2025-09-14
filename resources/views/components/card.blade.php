@props(['highlight' => false])

<div @class(['highlight' => $highlight, 'card' ])>
    {{ $slot}}
    {{-- href="{{ $attributes->get('href')}}"    == {{  $attributes }}--}}
    <a {{ $attributes }} class="btn">View Detail</a>
</div>
