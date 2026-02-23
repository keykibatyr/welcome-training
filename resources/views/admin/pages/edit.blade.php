@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-8">Edit Page: {{ $page->title }}</h1>

    {{-- Page Update --}}
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="mb-10">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium">Title</label>
            <input type="text" name="title"
                   value="{{ $page->title }}"
                   class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Slug</label>
            <input type="text" name="slug"
                   value="{{ $page->slug }}"
                   class="w-full border rounded p-2">
        </div>

        <button class="bg-sky-600 text-white px-6 py-2 rounded">
            Update Page
        </button>
    </form>

    <hr class="my-8">

    {{-- Blocks --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Blocks</h2>

        <a href="{{ route('admin.blocks.create', $page) }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            + Add Block
        </a>
    </div>

    <div class="space-y-6">
        @foreach($page->blocks as $block)
            <div class="border rounded p-6 bg-white shadow-sm">

                <div class="flex justify-between items-center mb-4">
                    <div>
                        <span class="text-sm text-gray-500">
                            Type: {{ $block->type }}
                        </span>
                        <div class="text-xs text-gray-400">
                            Order: {{ $block->order }}
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.blocks.edit', $block) }}"
                           class="text-blue-600">Edit</a>

                        <form method="POST"
                              action="{{ route('admin.blocks.destroy', $block) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Preview --}}
                <div class="bg-gray-50 p-4 rounded text-sm">
                    <pre class="whitespace-pre-wrap">
{{ json_encode($block->content, JSON_PRETTY_PRINT) }}
                    </pre>
                </div>

            </div>
        @endforeach
    </div>

</div>
@endsection
