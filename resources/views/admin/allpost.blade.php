@extends('layouts.app')

@section('header')
    <h2 class="section-title">
        @if(Auth::check() && Auth::user()->usertype == 'admin')
            {{ __('Admin Dashboard') }}
        @else
            {{ __('User Dashboard') }}
        @endif
    </h2>
@endsection

@section('content')
    <div class="py-12 posts-dark-section">
        <div class="container">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="section-title">Posts Management</h1>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                            <thead class="bg-green-600 text-white">
                                <tr>
                                    <th class="py-3 px-4 text-left text-sm sm:text-base">ID</th>
                                    <th class="py-3 px-4 text-left text-sm sm:text-base">Title</th>
                                    <th class="py-3 px-4 text-left text-sm sm:text-base">Description</th>
                                    <th class="py-3 px-4 text-left text-sm sm:text-base">Image</th>
                                    <th class="py-3 px-4 text-left text-sm sm:text-base">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($post as $posts)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-4 px-4 text-sm sm:text-base">{{ $posts->id }}</td>
                                    <td class="py-4 px-4 text-sm sm:text-base">{{ $posts->post_title }}</td>
                                    <td class="py-4 px-4 text-sm sm:text-base">{{ Str::limit($posts->description, 100) }}</td>
                                    <td class="py-4 px-4">
                                        <img class="w-16 h-16 sm:w-24 sm:h-24 object-cover rounded-md border border-gray-200" 
                                             src="{{ $posts->image_url }}" 
                                             alt="{{ $posts->post_title }}">
                                    </td>
                                    <td class="py-4 px-4 space-y-2 sm:space-y-0 sm:space-x-2 flex flex-col sm:flex-row">
                                        <a href="{{ route('admin.updatepost', $posts->id) }}" class="btn-primary text-xs sm:text-sm text-center">
                                            Update
                                        </a>
                                        <form action="{{ route('admin.deletepost', $posts->id) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-primary mt-2 bg-red-500 hover:bg-red-600 text-xs sm:text-sm w-full sm:w-auto">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection