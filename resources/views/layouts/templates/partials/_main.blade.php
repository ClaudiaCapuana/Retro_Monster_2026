   <?php 
   use App\MonsterType;
   use App\Rarety;
   ?>
   
   <div class="container mx-auto flex flex-wrap pt-4 pb-12">
      <main class="w-full md:w-3/4 p-4">
        <!-- Section Monstre Aléatoire -->
     @yield('content')
      </main>

      <!-- Sidebar -->
    @include('layouts.templates.partials._aside',['types'=>MonsterType::orderBy('name','asc')->get(), 'rareties'=>Rarety::orderBy('name','asc')->get()])
    </div>