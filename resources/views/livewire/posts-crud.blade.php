<div class="container-fluid">
    <div class="card mt-5 py-5 border-2 border-blue-200 rounded-2xl ">
        <h1 class="text-center font-bold text-3xl ">Livewire CRUD</h1>

        @if (session('success'))
            <div class="bg-green-500 border-2 border-black-10 rounded-2xl mb-2 ">
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="card mt-5 py-4 border-2 border-green-200 rounded-2xl ">

        {{-- Create/Edit form --}}
        <h2 class="text-center font-bold text-xl underline decoration-2 text-blue-500">
            {{ $isEdit ? 'Edit Post' : 'Create Post' }}</h2>

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">
            <div class="mb-4">
                <label for="title" class="block text-gray-800 font-bold ml-3 uppercase">Title:-</label>
                <input id="title" type="text" wire:model.live="title" placeholder="Enter title"
                    class=" w-full border-2 border-black-50 rounded-lg p-2 ">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="body" class="block text-gray-800 font-bold ml-3 uppercase">Body:-</label>

                <textarea id="body" rows="4" wire:model.live="body" placeholder="Enter body"
                    class="w-full border-2 border-black-50 rounded-lg p-2"></textarea>

                @error('body')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>


            <div class="flex items-center gap-3">
                <!-- Primary: Save / Update -->
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 ml-3 text-sm font-medium rounded-xl bg-blue-600 text-white hover:bg-blue-700 disabled:cursor-not-allowed  border border-transparent shadow-sm"
                    wire:loading.attr="disabled">
                    {{ $isEdit ? 'Update' : 'Save' }}
                </button>

                <!-- Secondary: Cancel -->
                <button type="button"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium
           rounded-xl border border-gray-300
           text-gray-700 bg-white
           hover:bg-gray-50 hover:text-gray-900"
                    wire:click="resetForm">
                    Cancel
                </button>
            </div>

        </form>
    </div>
    <div class="card mt-2 p-4 border-2 rounded-2xl">
        <h1 class="text-green-500 font-bold text-left capitalize text-2xl underline decoration-100">Filters</h1>
    </div>

    <div class="card p-4 border-2 border-orange-100 rounded-2xl mt-2">
        <div>
            <label for="search" class="font-bold ml-2">Search</label>
            <input id="search" type="text" wire:model.live="search" placeholder="Search title or body…"
                class="w-full p-2 border-2 rounded-2xl">
        </div>
        <div class="mt-2">
            <label for="perPage" class="font-bold flex ml-2">Per page</label>
            <select id="perPage" wire:model.live="perPage" class="w-60 p-2 border-2 rounded-2xl">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
            </select>
        </div>
    </div>
    <div class="card mt-2 p-4 border-2 rounded-2xl">
        <h1 class="text-red-500 font-bold text-center capitalize text-2xl underline decoration-100">All List</h1>
    </div>


    {{-- List controls --}}
    <div class="card p-4 mt-4 border-2 border-red-200 rounded-2xl">



        {{-- Posts table --}}
     <div class="card border-2 border-black/50 rounded-2xl mt-4">
    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="text-left px-2 py-2 border-b border-gray-200 w-[70px]">#</th>
                <th class="text-left px-2 py-2 border-b border-gray-200">Title</th>
                <th class="text-left px-2 py-2 border-b border-gray-200">Body</th>
                <th class="text-left px-2 py-2 border-b border-gray-200 w-40">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr wire:key="post-{{ $post->id }}">
                    <td class="px-2 py-2 border-b border-slate-100">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-2 py-2 border-b border-slate-100 font-semibold">
                        {{ $post->title }}
                    </td>
                    <td class="px-2 py-2 border-b border-slate-100">
                        {{ $post->body }}
                    </td>
                    <td class="px-2 py-2 border-b border-slate-100">
                        <button
                            class="px-3 py-1.5 border border-gray-200 rounded-lg bg-gray-100 hover:bg-gray-200 transition"
                            wire:click="edit({{ $post->id }})">
                            Edit
                        </button>
                        <button
                            class="px-3 py-1.5 border border-gray-200 rounded-lg bg-red-100 hover:bg-red-200 ml-2 transition"
                            wire:click="delete({{ $post->id }})"
                            onclick="return confirm('Delete this post?')">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-gray-500">
                        No posts found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        <div style="margin-top:12px;">
            {{ $posts->links() }}
        </div>
    </div>
</div>
