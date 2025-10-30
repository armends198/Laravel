<x-layout>
  <x-slot name="title"> Create Job </x-slot>
  <h1>Create Job</h1>
  <form action="/jobs" method="POST">
    @csrf
    <input class="border-solid" type="text" name="title" placeholder="Title" />
    <input class="border-solid" type="text" name="description" placeholder="Description" />
    <button  type="submit">Submit</button>
  </form>
</x-layout>