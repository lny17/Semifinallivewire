<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Posts</h2>

    @if (session()->has('success'))
        <div class="bg-green-200 text-green-800 px-3 py-2 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Create Form --}}
    @if ($isCreating)
        @include('livewire.posts.create')

    {{-- Edit Form --}}
    @elseif ($isEditing)
        <div class="border p-4 rounded bg-yellow-50">
            <h3 class="font-semibold mb-3">Edit Post</h3>

            <form wire:submit.prevent="update">
                <div class="mb-2">
                    <label class="block font-medium">Title</label>
                    <input type="text" wire:model="title" class="border rounded w-full px-2 py-1">
                    @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-2">
                    <label class="block font-medium">Content</label>
                    <textarea wire:model="content" class="border rounded w-full px-2 py-1"></textarea>
                    @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-2">
                    <label class="block font-medium">Author</label>
                    <input type="text" wire:model="author" class="border rounded w-full px-2 py-1">
                    @error('author') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2 mt-3">
                    <button type="button" wire:click="hideForm" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</button>
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
                </div>
            </form>
        </div>

    {{-- Default Table View --}}
    @else
        <button wire:click="showForm" class="bg-blue-500 text-white px-4 py-2 rounded mb-4">+ New Post</button>
        @include('livewire.posts.table')
    @endif
</div>
