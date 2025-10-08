@extends('layouts.app')

@section('content')
    <div class="py-12 mt-5">
        <div class="container">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="px-6 py-8">
                    <h2 class="section-title">{{ __("Create a New Post") }}</h2>

                    
                    @if(session('success'))
                        <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.createpost') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-5">
                            <label for="title" class="block text-gray-700 font-semibold mb-1">{{ __("Post Title") }}</label>
                            <input type="text" name="title" id="title"
                                   class="w-full border rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                   placeholder="Enter Post Title" required>
                        </div>
<br><br>
                        <div class="mb-5">
                            <label for="description" class="block text-gray-700 font-semibold mb-1">{{ __("Post Description") }}</label>
                            <textarea name="description" id="description" rows="5"
                                      class="w-full border rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                                      placeholder="Write your post here..." required></textarea>
                        </div>
<br>
                        <div class="mb-5">
                            <label for="image" class="block text-gray-700 font-semibold mb-1">{{ __("Upload Image") }}</label>
                            <div class="file-upload-wrapper relative border border-dashed border-gray-300 rounded-md p-6 text-center">
                                <input type="file" name="image" id="image" accept="image/*"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 
                                              file:rounded-full file:border-0 
                                              file:text-sm file:font-semibold 
                                              file:bg-blue-50 file:text-blue-700 
                                              hover:file:bg-blue-100" />
                            </div>
                            <br>
                            @if(isset($previewImage))
                                <div class="mt-3">
                                    <img src="{{ asset('storage/'.$previewImage) }}" 
                                         class="w-24 h-24 object-cover rounded border" 
                                         alt="Image Preview">
                                </div>
                            @endif
                        </div>
<br>
                        <div class="text-center">
                            <button type="submit" class="btn-primary">
                                {{ __("Add Post") }}
                            </button>
                            <br><br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection