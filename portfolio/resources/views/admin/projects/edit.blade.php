<x-layout>
    <x-slot name="header">
        <h1>Edit Project</h1>
    </x-slot>

    <form action="/admin/projects/{{ $project->id }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-md bg-white p-6 rounded shadow border border-gray-300 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" value="{{ old('title', $project->title) }}" id="title" class="border border-gray-300 p-2 rounded">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" class="border border-gray-300 p-2 rounded">{{ old('description', $project->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="github_link" class="block text-sm font-medium text-gray-700">GitHub URL</label>
            <input type="url" name="github_link" value="{{ old('github_link', $project->github_link) }}" id="github_link" class="border border-gray-300 p-2 rounded">
        </div>
        <div>
            <label for="live_url" class="block text-sm font-medium text-gray-700">Live URL</label>
            <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" id="live_url" class="border border-gray-300 p-2 rounded">
        </div>
        <div>
            <label for="image_path" class="block text-sm font-medium text-gray-700">Image Path</label>
            @if ($project->image_path)
                <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="mb-2 w-full h-auto rounded">
            @endif
            <input type="file" name="image_path" id="image_path" class="border border-gray-300 p-2 rounded">
        </div>
        <button type="submit" class="btn btn-primary border shadow-sm bg-blue-500">Update</button>
    </form>
</x-layout>