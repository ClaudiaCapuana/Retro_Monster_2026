@extends('layouts.templates.index')

@section('content')
     
        <div class="container mx-auto pb-12">
          <div class="flex flex-wrap justify-center">
            <div class="w-full">
              <div class="bg-gray-700 p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4 text-center creepster">
                  Modifier un monstre
                </h2>
                <form class="space-y-6" method="POST" action="{{route('monsters.update', $monster)}}" enctype="multipart/form-data">
                       @csrf
                    @method('PUT')
                  <div>
                    <label for="name" class="block mb-1">Nom</label>
                    <input
                      type="text"
                      id="name"
                      name="name"
                      required
                      value="{{$monster->name}}"
                      class="w-full border rounded px-3 py-2 text-gray-700"
                      placeholder="Nom de votre monstre"
                    />
                  </div>
                  <div>
                    <label for="type" class="block mb-1">Type</label>
                   <select name="type" id="type" required class="w-full border rounded px-3 py-2 text-gray-700">
                        <option value="">Choisissez le type de votre monstre</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}"
                                {{ $monster->type_id == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>


                  </div>
                  <div class="flex justify-between items-center">
                    <button
                      type="submit"
                      class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                    >
                      Ajouter
                    </button>
                    <button
                      type="reset"
                      class="text-red-400 hover:text-red-500"
                    >
                      Annuler
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
     

    
    </div>
@endsection