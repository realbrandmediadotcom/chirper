<x-layout>
    <x-slot:title>
        Change Password
    </x-slot:title>

    <div class="max-w-xl mx-auto mt-10">

        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <h1 class="text-2xl font-bold">
                    Change Password
                </h1>                               
                <p>
                    User: {{ $user->name }}
                </p>

                <form method="POST"
                      action="/admin/users/{{ $user->id }}/password"
                      class="space-y-4 mt-4">

                    @csrf
                    @method('PATCH')

                    <!-- New Password -->
                    <div>
                        <label class="label">New Password</label>

                        <div class="flex">
                            <input type="password"
                                   id="EditnewPassword"
                                   name="password"
                                   class="input input-bordered w-full rounded-r-none"
                                   required>

                            <button type="button"
                                    id="toggleEditNewPassword"
                                    class="btn btn-outline rounded-l-none px-3">
                                👁
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="label">Confirm Password</label>

                        <div class="flex">
                            <input type="password"
                                   id="confirmEditPassword"
                                   name="password_confirmation"
                                   class="input input-bordered w-full rounded-r-none"
                                   required>

                            <button type="button"
                                    id="toggleConfirmEditPassword"
                                    class="btn btn-outline rounded-l-none px-3">
                                👁
                            </button>
                        </div>
                    </div>
                    <div>                        
                        <button class="btn btn-primary">
                            Update Password
                        </button>
                        <a href="/admin" class="btn btn-ghost">
                            Cancel
                        </a>
                    </div>                     

                </form>

            </div>
        </div>

    </div>
</x-layout>