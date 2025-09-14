<x-layout>
<form action="{{ route('ninjas.store')}}" method="post">
@csrf
 <h2>Create a Ninja</h2>
 {{-- ninja name --}}
 <label for="name">Ninja name:</label>
 <input 
 type="text" 
 name="name" 
 id="name"
 value="{{ old('name')}}"
 required />

{{-- ninja strenght --}}
 <label for="skill">Ninja skill (0 - 100):</label>
 <input 
 type="number" 
 name="skill" 
 id="skill"
 value="{{ old('skill')}}"
 required />

 {{-- ninja bio --}}
 <label for="bio">Biography:</label>
 <textarea
 rows="5"
  name="bio" 
  id="bio"
  required>{{ old('bio') }}
 </textarea>

 {{-- select a dojo --}}
<label for="dojo_id">Dojo:</label>
<select name="dojo_id" id="dojo_id" required>
<option value="" disabled selected>Select a dojo</option>
@foreach($dojos as $dojo)
    <option value="{{ $dojo->id}}"   {{ $dojo->id == old('dojo_id') ? 'selected' : ''}}>{{ $dojo->name }}  </option>
@endforeach
</select> 

<button type="submit" class="btn mt-4">Create a Ninja</button>  

{{-- validation errors --}}
@if($errors->any())
<ul class="px-4 py-2 bg-red-100 rounded">
@foreach($errors->all() as $error)
    <li class="my-2 text-red-500">
    {{ $error }}
    </li>
@endforeach
</ul>
    
@endif
</form>
</x-layout>