<div class="space-y-5">
    <!-- Title -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Category Name <span class="text-rose-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>
