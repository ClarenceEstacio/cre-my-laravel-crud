@include('partials.header')

<header class="max-w-lg mx-auto mt-10">
  <a href="#">
    <h1 class="text-4xl font-bold text-cyan-200 text-center">Student Login</h1>
  </a>
</header>

<main class="bg-white max-w-lg mx-auto p-8 my-10 rounded-2xl shadow-2xl">
  
  <section>
    <h3 class="font-bold text-2xl text-center">Welcome to Student System</h3>
    <p class="text-gray-600 pt-2 text-center">Sign in to your account</p>
  </section>

  <section class="mt-8">
    <form action="/login/process" method="POST"  class="flex flex-col space-y-6">
      @csrf
      <!-- Email Input -->
      <div>
        <p class="text-red-500 text-xs mt-2">
          @error('email')
              {{$message}}
          @enderror
        </p>
        <label for="email" class="block text-gray-700 text-sm font-medium mb-2">
          Email Address
        </label>
        <input 
          type="email" 
          name="email" 
          id="email"
          placeholder="Enter your email"
          class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          autocomplete="off"
          {{-- value={{old('email')}} --}}
        >
        
      </div>
      <!-- Password Input -->
      <div>
        <label for="password" class="block text-gray-700 text-sm font-medium mb-2">
          Password
        </label>
        <input 
          type="password" 
          name="password" 
          id="password"
          placeholder="Enter your password"
          class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
        >
      </div>

      <!-- Submit Button -->
      <button 
        type="submit" 
        class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white py-3 rounded-lg 
               font-semibold text-lg shadow-md hover:from-cyan-600 hover:to-blue-700 
               focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 transition">
        Login
      </button>
    </form>
  </section>
  <x-messages/>
</main>


@include('partials.footer')
