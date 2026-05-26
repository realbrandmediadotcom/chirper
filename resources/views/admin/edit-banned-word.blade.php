<x-layout>

    <x-slot:title>
        Edit Banned Word
    </x-slot:title>

    <div class="max-w-xl mx-auto mt-10">

        <div class="card bg-base-100 shadow">
            <div class="card-body">

                <h1 class="text-2xl font-bold">
                    Edit Banned Word
                </h1>

                <form
                    method="POST"
                    action="/admin/banned-words/{{ $word->id }}"
                    class="space-y-4"
                >
                    @csrf
                    @method('PATCH')

                    <input
                        type="text"
                        name="word"
                        value="{{ old('word', $word->word) }}"
                        class="input input-bordered w-full"
                        required
                    >

                    <div class="flex gap-2">

                        <button class="btn btn-primary">
                            Save Changes
                        </button>

                        <a
                            href="/admin"
                            class="btn btn-ghost"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>

</x-layout>