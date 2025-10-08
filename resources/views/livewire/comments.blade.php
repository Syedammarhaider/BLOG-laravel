<div>
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @auth
        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-lg font-semibold mb-3">Add a Comment</h3>
            <form wire:submit.prevent="addComment">
                <div class="mb-3">
                    <textarea
                        wire:model="newComment"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        rows="4"
                        placeholder="Write your comment here..."
                    ></textarea>
                    @error('newComment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md font-medium"
                >
                    Post Comment
                </button>
            </form>
        </div>
    @else
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-yellow-800">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                to join the conversation.
            </p>
        </div>
    @endauth

    <div class="space-y-4">
        @forelse ($comments as $comment)
            <div class="border-b border-gray-200 pb-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="font-semibold text-gray-900">{{ $comment->user->name ?? 'Anonymous' }}</span>
                            <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            @auth
                                @if ($comment->user_id === Auth::id())
                                    <div class="flex space-x-2">
                                        <button
                                            wire:click="editComment({{ $comment->id }})"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            wire:click="deleteComment({{ $comment->id }})"
                                            class="text-sm text-red-600 hover:underline"
                                            onclick="return confirm('Are you sure you want to delete this comment?')"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                @endif
                            @endauth
                        </div>

                        @if ($editingCommentId === $comment->id)
                            <div class="mb-3 p-3 bg-gray-50 rounded-lg">
                                <form wire:submit.prevent="updateComment">
                                    <div class="mb-3">
                                        <textarea
                                            wire:model="editingCommentBody"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            rows="3"
                                        ></textarea>
                                        @error('editingCommentBody') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex space-x-2">
                                        <button
                                            type="submit"
                                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm"
                                        >
                                            Update
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="cancelEdit"
                                            class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded-md text-sm"
                                        >
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <p class="text-gray-700 mb-2">{{ $comment->body }}</p>
                        @endif

                        @if ($comment->replies && $comment->replies->count() > 0)
                            <div class="ml-6 mt-3 space-y-3">
                                @foreach ($comment->replies as $reply)
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-1">
                                                <span class="font-semibold text-sm text-gray-900">{{ $reply->user->name ?? 'Anonymous' }}</span>
                                                <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                @auth
                                                    @if ($reply->user_id === Auth::id())
                                                        <div class="flex space-x-2">
                                                            <button
                                                                wire:click="editComment({{ $reply->id }})"
                                                                class="text-xs text-blue-600 hover:underline"
                                                            >
                                                                Edit
                                                            </button>
                                                            <button
                                                                wire:click="deleteComment({{ $reply->id }})"
                                                                class="text-xs text-red-600 hover:underline"
                                                                onclick="return confirm('Are you sure you want to delete this reply?')"
                                                            >
                                                                Delete
                                                            </button>
                                                        </div>
                                                    @endif
                                                @endauth
                                            </div>

                                            @if ($editingCommentId === $reply->id)
                                                <div class="mb-2 p-2 bg-gray-50 rounded">
                                                    <form wire:submit.prevent="updateComment">
                                                        <div class="mb-2">
                                                            <textarea
                                                                wire:model="editingCommentBody"
                                                                class="w-full px-2 py-1 border border-gray-300 rounded text-sm"
                                                                rows="2"
                                                            ></textarea>
                                                            @error('editingCommentBody') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                                        </div>
                                                        <div class="flex space-x-1">
                                                            <button
                                                                type="submit"
                                                                class="bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded text-xs"
                                                            >
                                                                Update
                                                            </button>
                                                            <button
                                                                type="button"
                                                                wire:click="cancelEdit"
                                                                class="bg-gray-500 hover:bg-gray-600 text-white px-2 py-1 rounded text-xs"
                                                            >
                                                                Cancel
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            @else
                                                <p class="text-sm text-gray-700">{{ $reply->body }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-8">No comments yet. Be the first to share your thoughts!</p>
        @endforelse

        @if ($comments->hasPages())
            <div class="mt-6">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
