@extends('layouts.admin-app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Category</h1>
            <p class="text-sm text-slate-500 mt-1">Update details for {{ $category->title }}.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
           class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
            ← Back to Categories
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])

        <div class="flex justify-end gap-2 pt-4 border-t border-slate-200">
            <a href="{{ route('admin.categories.index') }}"
               class="px-4 py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-300 transition">Cancel</a>
            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition shadow-sm">Update Category</button>
        </div>
    </form>
</div>
@endsection
