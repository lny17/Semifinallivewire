<div class="border p-4 rounded bg-gray-50">
    <h3 class="font-semibold mb-3">Create New Post</h3>

    <form wire:submit.prevent="save">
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


        <div class="flex gap-2 mt-3">
            <button type="button" wire:click="hideForm" class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</button>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Submit</button>
        </div>
    </form>
</div>
