@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-6">Create Block</h1>

    <form method="POST" action="{{ route('admin.blocks.store', $page) }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2">
                <option value="hero">Hero</option>
                <option value="text">Text</option>
                <option value="stats">Stats</option>
                <option value="accordion">Accordion</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">
                Content (JSON)
            </label>
            <textarea name="content"
                      rows="8"
                      class="w-full border rounded p-2"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Order</label>
            <input type="number"
                   name="order"
                   value="0"
                   class="w-full border rounded p-2">
        </div>

        <button class="bg-sky-600 text-white px-6 py-2 rounded">
            Save Block
        </button>
    </form>

</div>
@endsection
