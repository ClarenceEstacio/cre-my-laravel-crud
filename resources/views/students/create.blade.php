@include('partials.header', ['title' => $title])

<header class="max-w-lg mx-auto mt-10">
  <h1 class="text-4xl font-bold text-cyan-200 text-center">{{ $title }}</h1>
</header>

<main class="bg-white max-w-2xl mx-auto p-10 my-10 rounded-2xl shadow-xl">
  
  <section class="text-center">
    <h3 class="font-bold text-2xl">Welcome to Student System</h3>
    <p class="text-gray-600 mt-2">Fill out the form to add a new student</p>
  </section>

  <section class="mt-8">
    <form action="/add/student" method="POST" class="space-y-6">
      @csrf

      <!-- First & Last Name -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="first_name" class="block text-gray-700 text-sm font-medium mb-2">Firstname</label>
          <input 
            type="text" 
            name="first_name" 
            id="first_name"
            placeholder="Enter your Firstname"
            value="{{ old('first_name') }}"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                   focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          >
          @error('first_name')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="last_name" class="block text-gray-700 text-sm font-medium mb-2">Lastname</label>
          <input 
            type="text" 
            name="last_name" 
            id="last_name"
            placeholder="Enter your Lastname"
            value="{{ old('last_name') }}"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                   focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          >
          @error('last_name')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <!-- Gender & Age -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="gender" class="block text-gray-700 text-sm font-medium mb-2">Gender</label>
          <select 
            name="gender" 
            id="gender"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                   focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          >
            <option value="">Select Gender</option>
            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
          </select>
          @error('gender')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="age" class="block text-gray-700 text-sm font-medium mb-2">Age</label>
          <input 
            type="number" 
            name="age" 
            id="age"
            placeholder="Enter your Age"
            value="{{ old('age') }}"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                   focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          >
          @error('age')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
        <input 
          type="email" 
          name="email" 
          id="email"
          placeholder="Enter your Email"
          value="{{ old('email') }}"
          class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                 focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
        >
        @error('email')
          <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
        @enderror
      </div>

      <!-- Submit Button -->
      <button 
        type="submit" 
        class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white py-3 rounded-lg 
               font-semibold text-lg shadow-md hover:from-cyan-600 hover:to-blue-700 
               focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 transition">
        ➕ Add New Student
      </button>
    </form>
  </section>

  <x-messages/>
</main>

@include('partials.footer')
