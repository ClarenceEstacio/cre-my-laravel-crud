@include('partials.header', ['title' => $title])

<header class="max-w-lg mx-auto mt-10">
  <h1 class="text-4xl font-bold text-cyan-200 text-center">{{ $title }}</h1>
</header>

<main class="bg-white max-w-2xl mx-auto p-10 my-10 rounded-2xl shadow-xl">
  
  <section class="text-center">
    <h3 class="font-bold text-2xl">Edit Student</h3>
    <p class="text-gray-600 mt-2">{{ $student->first_name." ".$student->last_name }}</p>
  </section>

  <section class="mt-8">
    <form action="/student/{{$student->id}}" class="space-y-6" method="POST">
      @method('PUT')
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
            value="{{ old('first_name', $student->first_name) }}"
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
            value="{{ old('last_name', $student->last_name) }}"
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
            <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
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
            value="{{ old('age', $student->age) }}"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-700 
                   focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 outline-none transition"
          >
          @error('age')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <!-- Submit Button -->
      <button 
        type="submit" 
        class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white py-3 rounded-lg 
               font-semibold text-lg shadow-md hover:from-cyan-600 hover:to-blue-700 
               focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 transition mb-7"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        Update Student
      </button>

    </form>

    {{-- delete button --}}

    <form action="/student/{{$student->id}}" method="POST">
      @method ('delete')
      @csrf
      <button 
          type="submit" 
          class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-red-500 to-red-700 text-white py-3 rounded-lg 
            font-semibold text-lg shadow-md hover:from-red-600 hover:to-red-800 
            focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition"
            >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>  
            Delete
        </button>
    </form>
        
  </section>

  <x-messages/>
</main>

@include('partials.footer')
