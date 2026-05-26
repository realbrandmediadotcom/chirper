<x-layout>  
    <x-slot:title>
        Admin Dashboard
    </x-slot:title>

    <div class="max-w-5xl mx-auto space-y-8">

        <h1 class="text-3xl font-bold mt-8">
            Admin Dashboard
        </h1>
        <a href="/" class="btn btn-ghost">
            ← Back to Home
        </a> 
        <!-- Users Section -->
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">
                    User Management
                </h2>

                {{-- <div class="overflow-x-auto"> --}}
                <div class="overflow-x-auto overflow-y-visible relative">
                    {{-- <table class="table"> --}}
                    <table class="table table-zebra table-sm">    
                        <thead>
                            <tr>
                                <th class="w-48">Name</th>
                                <th class="w-48">Email</th>
                                <th class="w-48">Admin</th>
                                <th class="w-48">Status</th>
                                <th class="w-48">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @if ($user->is_admin)
                                            <span class="badge badge-success">
                                                Admin
                                            </span>
                                        @else
                                            <span class="badge">
                                                User
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($user->trashed())
                                            <span class="badge badge-error">
                                                Deleted
                                            </span>
                                        @elseif ($user->is_active)
                                            <span class="badge badge-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="relative overflow-visible">

                                        @canany(['manage', 'toggleRole', 'changePassword', 'delete', 'restore'], $user)

                                            <div class="dropdown dropdown-end dropdown-hover">

                                                <label
                                                    tabindex="0"
                                                    class="btn btn-sm btn-outline btn-primary"
                                                >
                                                    Actions
                                                </label>

                                                <ul
                                                    tabindex="0"
                                                    class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-52 z-[9999]"
                                                >

                                                    {{-- RESTORE --}}
                                                    @can('restore', $user)
                                                        @if ($user->trashed())
                                                            <li>
                                                                <form
                                                                    method="POST"
                                                                    action="/admin/users/{{ $user->id }}/restore"
                                                                >
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button
                                                                        class="w-full text-left"
                                                                        onclick="return confirm('Restore this user?')"
                                                                    >
                                                                        Restore User
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                    @endcan


                                                    @if (! $user->trashed())

                                                        {{-- TOGGLE ADMIN --}}
                                                        @can('toggleRole', $user)
                                                            <li>
                                                                <form
                                                                    method="POST"
                                                                    action="/admin/users/{{ $user->id }}/toggle-admin"
                                                                >
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button class="w-full text-left">
                                                                        {{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endcan


                                                        {{-- TOGGLE ACTIVE --}}
                                                        @can('manage', $user)
                                                            <li>
                                                                <form
                                                                    method="POST"
                                                                    action="/admin/users/{{ $user->id }}/toggle-active"
                                                                >
                                                                    @csrf
                                                                    @method('PATCH')

                                                                    <button class="w-full text-left">
                                                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endcan


                                                        {{-- DELETE --}}
                                                        @can('delete', $user)
                                                            <li>
                                                                <form
                                                                    method="POST"
                                                                    action="/admin/users/{{ $user->id }}"
                                                                >
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <button
                                                                        class="w-full text-left text-red-500"
                                                                        onclick="return confirm('Delete this user?')"
                                                                    >
                                                                        Delete User
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endcan


                                                        {{-- CHANGE PASSWORD --}}
                                                        @can('changePassword', $user)
                                                            <li>
                                                                <a href="/admin/users/{{ $user->id }}/password">
                                                                    Change Password
                                                                </a>
                                                            </li>
                                                        @endcan

                                                    @endif

                                                </ul>
                                            </div>

                                        @else

                                            <button
                                                class="btn btn-sm btn-disabled"
                                                disabled
                                            >
                                                No Permission
                                            </button>

                                        @endcanany

                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>

        <!-- Banned Words -->
        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <h2 class="card-title">
                    Banned Words
                </h2>

                <!-- Add Word -->
                <form method="POST" action="/admin/banned-words">
                    @csrf

                    <div class="flex gap-2">
                        <input
                            type="text"
                            name="word"
                            placeholder="Add banned word"
                            class="input input-bordered w-full"
                            required
                        >

                        <button class="btn btn-primary">
                            Add
                        </button>
                    </div>

                    @error('word')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </form>

                <div class="overflow-x-auto mt-6">
                    {{-- <table class="table"> --}}
                    <table class="table table-zebra table-sm"> 
                        <thead>
                            <tr>
                                <th class="w-48">Word</th>
                                <th class="w-48">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($bannedWords as $word)
                                <tr>
                                    <td>{{ $word->word }}</td>

                                    <td class="flex gap-2">

                                        <!-- Edit -->
                                        <a
                                            href="/admin/banned-words/{{ $word->id }}/edit"
                                            class="btn btn-sm btn-warning"
                                        >
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form method="POST" action="/admin/banned-words/{{ $word->id }}">
                                            @csrf
                                            @method('DELETE')

                                            <button 
                                                type="submit" 
                                                class="btn btn-sm btn-error" 
                                                onclick="return confirm('Are you sure you want to delete this banned word?')"
                                            >
                                                Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $bannedWords->links() }}
                </div>
            </div>
        </div>

    </div>
</x-layout>