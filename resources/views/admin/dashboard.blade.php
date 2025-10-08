@extends('layouts.app')

@push('head')
    <link rel="icon" href="/syed1.png?{{ time() }}" type="image/png">
    <link rel="shortcut icon" href="/syed1.png?{{ time() }}" type="image/png">
@endpush

@section('header')
    <div class="flex justify-center">
        <h2 class="section-title">
            @if(Auth::check() && Auth::user()->usertype == 'admin')
                {{ __('Admin Dashboard') }}
            @else
                {{ __('User Dashboard') }}
            @endif
        </h2>
    </div>
@endsection

@section('content')
    <div class="py-12">
        <div class="container">
            <div class="bg-gradient-to-r from-indigo-100 via-purple-100 to-pink-100 overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <div class="p-8 text-gray-900">
                    <h1 class="section-title">
                        @if(Auth::check() && Auth::user()->usertype == 'admin')
                            Welcome Admin, {{ Auth::user()->name }}!
                        @else
                            Welcome, {{ Auth::user()->name }}!
                        @endif
                    </h1>
                    



                 <p class="text-xl text-gray-800 dark:text-gray-300 text-center mb-4 font-medium transition-colors duration-300">
    {{ __("You're logged in as user:") }}
</p>

<p class="text-2xl text-red-600 dark:text-red-400 text-center mb-6 font-bold tracking-wide uppercase transition-colors duration-300">
    {{ Auth::user()->name }}
</p>



                   

  
  
  
  
  
                    </div>
            </div>
        </div>
    </div>
@endsection