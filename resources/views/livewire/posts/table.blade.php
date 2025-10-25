<table class="w-full border">
    <thead class="bg-gray-200">
        <tr>
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">Title</th>
            <th class="border px-2 py-1">Content</th>
            <th class="border px-2 py-1">Author</th>
            <th class="border px-2 py-1">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
            @include('livewire.posts.table-row', ['post' => $post])
        @endforeach
    </tbody>
</table>
