<x-layout>
@if( session('created'))
    <div class="m-2 p-4 bg-green-100 rounded text-green-400">{{ session('created') }}</div>
@elseif( session('deleted'))
   <div class="px-4 py-2 bg-red-100 rounded  my-2 text-red-500">
   {{ session('deleted')}}
   </div>
@endif

    <h2>Currently Available Ninjas</h2>
    <ul>
        @foreach($ninjas as $ninja)
        <li>
            <x-card href="{{ route('ninjas.show', $ninja->id) }}" :highlight="$ninja->skill > 70">
            <div>
                <h3>{{ $ninja->name }}</h3>
                <p>{{ $ninja->dojo->name }}</p>
            </div>
            </x-card>
        </li>
        @endforeach
    </ul>
    {{ $ninjas->links() }}
</x-layout>
{{-- <p>{{ $ninja['name'] }} </p>
<a href="{{ route('show', $ninja['id'])}}">
    View Detail
</a> --}}
