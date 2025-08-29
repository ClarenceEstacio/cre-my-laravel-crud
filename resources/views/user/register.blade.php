@include('partials.header')

<header class="max-w-lg mx-auto mt-10">
  <a href="#">
    <h1 class="text-4xl font-bold text-cyan-200 text-center">Student Register</h1>
  </a>
</header>

<main class="bg-white max-w-lg mx-auto p-8 my-10 rounded-2xl shadow-2xl">
  
  <section>
    <h3 class="font-bold text-2xl text-center">Welcome to Student System</h3>
    <p class="text-gray-600 pt-2 text-center">Create your account</p>
  </section>

  <section class="mt-8">
    <form action="/store" method="POST"  class="flex flex-col space-y-6">
      @csrf
      <!-- Name Input -->
      <div>
        <label for="name" class="block text-gray-700 text-sm font-medium mb-2">
          Name
        </label>
        <input 
          type="text" 
          name="name" 
          id="name"
          placeholder="Enter your name"
          class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          value="{{ old('name') }}"
        >
        <p class="text-red-500 text-xs mt-2">
          @error('name')
              {{$message}}
          @enderror
        </p>
      </div>

      <!-- Email Input -->
      <div>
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
          value="{{ old('email') }}"
        >
        <p class="text-red-500 text-xs mt-2">
          @error('email')
              {{$message}}
          @enderror
        </p>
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
        <p class="text-red-500 text-xs mt-2">
          @error('password')
              {{$message}}
          @enderror
        </p>
      </div>

      <!-- Confirm Password Input -->
      <div>
        <label for="password_confirmation" class="block text-gray-700 text-sm font-medium mb-2">
          Confirm Password
        </label>
        <input 
          type="password" 
          name="password_confirmation" 
          id="password_confirmation"
          placeholder="Confirm your Password"
          class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
        >
        <p class="text-red-500 text-xs mt-2">
          @error('password_confirmation')
              {{$message}}
          @enderror
        </p>
      </div>

      <!-- Submit Button -->
      <button 
        type="submit" 
        class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white py-3 rounded-lg 
               font-semibold text-lg shadow-md hover:from-cyan-600 hover:to-blue-700 
               focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 transition">
        Sign up
      </button>

      <!-- Sign in link -->
      <p class="text-center text-gray-600 text-sm mt-4">
        Already have an account? 
        <a href="/login" class="text-cyan-500 font-semibold hover:underline">
          Sign in to your account
        </a>
      </p>
    </form>
  </section>
</main>

@include('partials.footer')
