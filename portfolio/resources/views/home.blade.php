<x-layout>
    <section class="mb-8">
        <h1 class="text-3xl font-bold">Hi, I am {{ $name }}.</h1>
        <p>I am a {{ $profession }}. Welcome to my portfolio website!</p>
        <a href="/about" class="mt-4 inline-block rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-300">Learn more about me</a>
    </section>

    <section>
        <h2 class="text-2xl font-bold">My Projects List</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <article class="border rounded p-4 bg-white shadow">
                    @if ($project->image_path)
                        <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="mb-4 w-full h-auto rounded">
                    @endif
                    <h3 class="text-lg font-semibold">{{ $project->title }}</h3>
                    <p class="text-stone-600">{{ $project->description }}</p>
                    <div class="mt-2">
                        @if ($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" class="inline-block rounded bg-gray-500 px-4 py-2 text-white hover:bg-gray-300">GitHub</a>
                        @endif
                        @if ($project->live_url)
                            <a href="{{ $project->live_url }}" target="_blank" class="ml-2 inline-block rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-300">Live Demo</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>