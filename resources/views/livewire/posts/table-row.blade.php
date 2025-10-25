<tr class="{{ $post->is_archived ? 'bg-gray-200 text-gray-500 line-through' : '' }}">
    <td class="border px-2 py-1">{{ $post->id }}</td>
    <td class="border px-2 py-1">{{ $post->title }}</td>
    <td class="border px-2 py-1">{{ $post->content }}</td>
    <td class="border px-2 py-1">{{ $post->author }}</td>
    <td class="border px-2 py-1 text-center">
        <button wire:click="toggleArchive({{ $post->id }})"
                class="{{ $post->is_archived ? 'bg-blue-400' : 'bg-yellow-400' }} text-white px-2 py-1 rounded">
            {{ $post->is_archived ? 'Unarchive' : 'Archive' }}
        </button>
        <button wire:click="delete({{ $post->id }})" class="bg-red-400 text-white px-2 py-1 rounded">Delete</button>
    </td>
</tr>
