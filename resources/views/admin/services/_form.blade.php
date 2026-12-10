<div class="space-y-5">
    <!-- Title -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Service Title <span class="text-rose-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Description -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Description</label>
        <textarea name="description" rows="6"
                  class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>
