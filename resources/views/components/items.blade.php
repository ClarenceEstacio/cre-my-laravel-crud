<ul class="flex flex-col px-4 py-2 space-y-2">
  @auth
  <li>
    <a href="/add/student" class="py-5 px-3 hover:text-cyan-300 transition">Add New</a>
  </li>
  <li>
      <form action="/logout" method="POST">
        @csrf
        <button href="/logout" class="block py-2 px-3 hover:bg-gray-700 rounded">Logout</button>
      </form>
    </li>
  @else
  <li>
    <a href="/login" class="block py-2 px-3 hover:bg-gray-700 rounded">Sign In</a>
  </li>
  <li>
    <a href="/register" class="block py-2 px-3 hover:bg-gray-700 rounded">Sign up</a>
  </li>
  @endauth
  
</ul>