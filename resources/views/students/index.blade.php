@include('partials.header')
<?php $arr = array('title' => 'Student System');?>
<x-nav :data="$arr"/>
<x-messages/>
<!-- Page Header -->
<header class="max-w-lg mx-auto mt-10">
  <h1 class="text-4xl font-bold text-cyan-500 text-center">Student List</h1>
</header>

<!-- Student Table -->
<section class="mt-10 px-4 mb-10">
  <div class="overflow-x-auto shadow-lg rounded-lg">
    <table class="w-full text-sm text-left border-collapse">
      <thead class="bg-gray-900 text-gray-200 uppercase text-xs">
        <tr>
          <th scope="col" class="py-3 px-6">First Name</th>
          <th scope="col" class="py-3 px-6">Last Name</th>
          <th scope="col" class="py-3 px-6">Gender</th>
          <th scope="col" class="py-3 px-6">Email</th>
          <th scope="col" class="py-3 px-6">Age</th>
           <th scope="col" class="py-3 px-6"></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($students as $student)
        <tr class="bg-white border-b hover:bg-gray-100 transition">
          <td class="py-4 px-6 font-medium text-gray-900">
            {{ $student->first_name }}
          </td>
          <td class="py-4 px-6">
            {{ $student->last_name }}
          </td>
          <td class="py-4 px-6">
            {{ $student->gender }}
          </td>
          <td class="py-4 px-6">
            {{ $student->email }}
          </td>
          <td class="py-4 px-6">
            {{ $student->age }}
          </td>
          <td>
            <a href="/student/{{$student->id}}" class="bg-sky-600 text-white px-4 py-1 border rounded-2xl">View</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    {{$students->links()}}
  </div>
</section>
<x-messages/>

@include('partials.footer')

{{-- @foreach ($students as $student)
      <p>
        <strong>
          {{$student->id}} {{$student->first_name}}
          {{$student->last_name}} 
        </strong>
      </p>
      <p> 
        Age: {{ $student->age }} <br>
        Gender: {{ $student->gender }} <br>
        Email: {{ $student->email }}
      </p>

@endforeach --}}


      {{-- <p>
        <strong>
          {{$students->id}} {{$students->first_name}}
          {{$students->last_name}} 
        </strong>
      </p>
      <p> 
        Age: {{ $students->age }} <br>
        Gender: {{ $students->gender }} <br>
        Email: {{ $students->email }}
      </p> --}}










  {{-- display using eloquent
  @foreach ($students as $student)
      <p>
        <strong>
          {{$student->id}} {{$student->first_name}}
          {{$student->last_name}} 
        </strong>
      </p>
      <p> 
        Age: {{ $student->age }} <br>
        Gender: {{ $student->gender }} <br>
        Email: {{ $student->email }}
      </p>

  @endforeach --}}

{{-- count
  @foreach ($students as $student)
    Gender: {{ $student->gender }} - Count: {{ $student->gender_count }} <br>
@endforeach --}}
  


