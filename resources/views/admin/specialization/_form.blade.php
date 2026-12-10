
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- Title -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Title <span class="text-rose-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $specialization->title ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Description -->
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Description</label>
        <textarea name="description" rows="5"
                  class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $specialization->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>
