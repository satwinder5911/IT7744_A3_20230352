<x-layout>
        <a href="{{ route('admin.dashboard') }}" class="block mb-2 text-xs text-blue-500">&larr; Go back to your dashboard</a>
    <h1 class="title">Manage Posts</h1>

    @if(session('success'))
        <x-flashMsg msg="{{ session('success') }}" />
    @endif

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm border-collapse">
            <thead>
                <tr class="bg-slate-100 text-left border">
                    <th class="p-3 border">Title</th>
                    <th class="p-3 border">Slug</th>
                    <th class="p-3 border">User</th>
                    <th class="p-3 border">Image</th>
                    <th class="p-3 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr class="border-t odd:bg-gray-50">
                        <td class="p-3 border">{{ $post->title }}</td>
                        <td class="p-3 border">{{ $post->slug }}</td>
                        <td class="p-3 border">{{ $post->user->username }}</td>
                        <td class="p-3 border text-center">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="h-10 w-10 rounded-full mx-auto">
                            @endif
                        </td>
                        <td class="p-3 border flex gap-2">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</x-layout>