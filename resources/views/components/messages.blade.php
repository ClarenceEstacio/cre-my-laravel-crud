@if (session()->has('message'))
<script src="//unpkg.com/alpinejs" defer></script>

<div 
    x-data="{ show: true }" 
    x-init="setTimeout(() => show = false, 5000)" 
    x-show="show" 
    x-transition:enter="transform transition ease-out duration-500" 
    x-transition:enter-start="translate-y-5 opacity-0" 
    x-transition:enter-end="translate-y-0 opacity-100" 
    x-transition:leave="transform transition ease-in duration-500" 
    x-transition:leave-start="opacity-100" 
    x-transition:leave-end="opacity-0 translate-y-5"
    class="fixed bottom-5 right-5 max-w-sm w-full bg-teal-100 border-l-4 border-teal-500 rounded-lg px-6 py-4 shadow-lg flex items-start space-x-3"
    role="alert"
>
    <!-- Icon -->
    <div class="flex-shrink-0">
        <svg class="h-6 w-6 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4 -4m6 2a9 9 0 11-18 0a9 9 0 0118 0z"/>
        </svg>
    </div>

    <!-- Text -->
    <div class="flex-1">
        <p class="font-semibold text-teal-800">Success!</p>
        <p class="text-sm text-teal-700">{{ session('message') }}</p>
    </div>

    <!-- Close Button -->
    <button @click="show = false" class="text-teal-600 hover:text-teal-800">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
@endif