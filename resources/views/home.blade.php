@extends('layouts.app')

@section('content')
  <section class="flex items-center justify-center min-h-[70vh]">
  <div class="p-8  bg-gradient-to-r from-white to-amber-50 
              dark:from-gray-700 dark:to-gray-900
 rounded-lg shadow text-center">
    <h1 class="text-5xl font-bold mb-4">Welcome to the App</h1>
    <p class="mb-6 text-xl md:text-2xl max-w-2xl mx-auto">
      We are a website design company in Egypt with over 10 years of experience creating software solutions
      that set you apart from your competitors with distinctive, modern designs.
    </p>
    <a href="{{ route('users') }}" class="inline-block text-white bg-gradient-to-r from-red-600 to-amber-100
     hover:gradient-to-r hover:from-amber-100 hover:to-red-600 focus:ring-2 focus:outline-none focus:ring-red-300
      font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">
      Get Started
    </a>
  </div>
</section>

@endsection