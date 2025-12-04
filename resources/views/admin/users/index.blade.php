<x-layout>
    <a href="{{ route('admin.dashboard') }}" class="block mb-12 text-xs text-blue-500">&larr; Go back to your
        dashboard</a>
    <h1 class="title">Manage Users</h1>

    <a href="{{ route('admin.users.create') }}"
        class="inline-block mb-4 bg-slate-600 text-white px-4 py-2 rounded hover:bg-slate-700">
        + Add New User
    </a>

    @if (session('success'))
        <x-flashMsg msg="{{ session('success') }}" />
    @endif

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm border-collapse">
            <thead>
                <tr class="bg-slate-100 text-left border">
                    <th class="p-3 border">Username</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Role</th>
                    <th class="p-3 border">Avatar</th>
                    <th class="p-3 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t odd:bg-gray-50">
                        <td class="p-3 border">{{ $user->username }}</td>
                        <td class="p-3 border">{{ $user->email }}</td>
                        <td class="p-3 border">{{ $user->role }}</td>
                        <td class="p-3 border text-center">
                            @if ($user->avatar)
                                <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('img/profile.jpg') }}" alt="Avatar"  class="h-10 w-10 rounded-full mx-auto">
                            @endif
                        </td>
                        <td class="p-3 border flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                                class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</x-layout>