<x-layout>
    <section class="mb-8">
        <h1 class="text-3xl font-bold">Admin Projects</h1>
        <p>Manage your projects here.</p>
        <a href="/admin/projects/create" class="mt-4 inline-block rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-300">Create New Project</a>
    </section>

    <section>
        <h2 class="text-2xl font-bold">Projects List</h2>
        <ul class="mt-4 space-y-4">
            @foreach ($projects as $project)
                <li>
                    <h3 class="text-lg font-semibold">{{ $project->title }}</h3>
                    <p class="text-stone-600">{{ $project->description }}</p>
                    <a href="/admin/projects/{{ $project->id }}/edit" class="mt-2 inline-block rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-300">Edit</a>
                    <form action="/admin/projects/{{ $project->id }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="mt-2 inline-block rounded bg-red-500 px-4 py-2 text-white hover:bg-red-300">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>
</x-layout>