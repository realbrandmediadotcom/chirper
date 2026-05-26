<x-layout>
    <div class="max-w-md mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-4">
            Change Your Password
        </h1>

        <form method="POST" action="/change-password" class="space-y-4">
            @csrf

            <!-- New Password -->
            <div>
                <label class="label">New Password</label>

                <div class="flex">
                    <input type="password"
                           id="ChangenewPassword"
                           name="password"
                           class="input input-bordered w-full rounded-r-none"
                           required>

                    <button type="button"
                            id="toggleChangeNewPassword"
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
                           id="confirmChangePassword"
                           name="password_confirmation"
                           class="input input-bordered w-full rounded-r-none"
                           required>

                    <button type="button"
                            id="toggleConfirmChangePassword"
                            class="btn btn-outline rounded-l-none px-3">
                        👁
                    </button>
                </div>
            </div>

            <button class="btn btn-primary w-full">
                Update Password
            </button>
        </form>
    </div>
</x-layout>