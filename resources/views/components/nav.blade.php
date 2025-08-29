@include('partials.header')

<!-- Navbar -->
<nav x-data="{ open: false }" class="bg-gray-900 text-white shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center">
      
      <!-- Logo -->
      <a href="/" class="flex items-center py-5 px-2 text-cyan-400 text-xl font-bold">
        {{$data['title']}}
      </a>

      <!-- Mobile button -->
      <button @click="open = !open" class="md:hidden focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" height="28px" viewBox="0 -960 960 960" width="28px" fill="#e3e3e3">
          <path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/>
        </svg>
      </button>

      <!-- Desktop Menu -->
      <div class="hidden md:flex items-center space-x-1">
        @auth
        <a href="/add/student" class="py-5 px-3 hover:text-cyan-300 transition">Add New</a>
        <form action="/logout" method="POST">
          @csrf
          <button href="/logout" class="py-5 px-3 hover:text-cyan-300 transition">logout</button>
        </form>
        @else
        <a href="/login" class="py-5 px-3 hover:text-cyan-300 transition">Sign in</a>
        <a href="/register" class="py-5 px-3 hover:text-cyan-300 transition">Sign up</a>
        @endauth
        
        
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div x-show="open" 
       x-transition:enter="transition ease-out duration-200" 
       x-transition:enter-start="opacity-0 transform scale-95" 
       x-transition:enter-end="opacity-100 transform scale-100" 
       x-transition:leave="transition ease-in duration-150" 
       x-transition:leave-start="opacity-100 transform scale-100" 
       x-transition:leave-end="opacity-0 transform scale-95" 
       class="md:hidden bg-gray-800">
      <x-items/>
  </div>
</nav>
