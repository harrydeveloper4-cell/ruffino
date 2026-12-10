<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- Title -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Product Title <span class="text-rose-500">*</span></label>
        <input type="text" id="product_title" name="title" value="{{ old('title', $product->title ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Slug (Auto-generated & Readonly) -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Slug <span class="text-rose-500">*</span></label>
        <input type="text" id="product_slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}" required readonly
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-slate-100 text-slate-500 focus:outline-none cursor-not-allowed">
        @error('slug')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Category -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Category <span class="text-rose-500">*</span></label>
        
        <select name="category_id" class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Select a category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Price ($) <span class="text-rose-500">*</span></label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('price')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Description -->
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Description</label>
        <textarea name="description" rows="4"
                  class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Add-ons (Key-Value Dynamic Rows) -->
    @php
        $initialAddons = old('addons');
        if (!$initialAddons && isset($product) && is_array($product->addons)) {
            $initialAddons = $product->addons;
        }
        if (!$initialAddons || !is_array($initialAddons) || empty($initialAddons)) {
            $initialAddons = [['key' => '', 'value' => '']];
        }
    @endphp

    <div class="md:col-span-2" x-data="{ addons: @js($initialAddons) }">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Specifications / Add-ons</label>
        
        <template x-for="(addon, index) in addons" :key="index">
            <div class="flex items-center gap-3 mb-3">
                <!-- Key Input -->
                <input type="text" x-model="addon.key" :name="`addons[${index}][key]`" placeholder="Key (e.g. Warranty)"
                    class="w-1/2 text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                
                <!-- Value Input -->
                <input type="text" x-model="addon.value" :name="`addons[${index}][value]`" placeholder="Value (e.g. 12 months)"
                    class="w-1/2 text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                
                <!-- Remove Button -->
                <button type="button" @click="addons.splice(index, 1)" class="text-rose-500 hover:text-rose-700 p-2 font-bold" x-show="addons.length > 1" title="Remove">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </template>

        <!-- Add More Button -->
        <button type="button" @click="addons.push({key: '', value: ''})" 
                class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition mt-1">
            + Add More
        </button>
        
        @error('addons')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Main Image -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Main Image</label>
        <input type="file" name="image" accept="image/*"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @if(isset($product) && $product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="mt-3 h-20 w-20 object-cover rounded-lg border border-slate-200">
        @endif
        @error('image')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Gallery Images -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Gallery Images</label>
        <input type="file" name="images[]" accept="image/*" multiple
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        <p class="text-xs text-slate-400 mt-1">You can select multiple images at once.</p>
        @error('images.*')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Labour Charges -->
    <style>[x-cloak] { display: none !important; }</style>
    @php
        $hasLabourDefault = old('has_labour_charges', (isset($product) && $product->labour_charges !== null && $product->labour_charges !== '') ? 1 : 0);
    @endphp
    <div class="md:col-span-2" x-data="{ hasLabour: {{ (int) $hasLabourDefault === 1 ? 'true' : 'false' }} }">
        <div class="flex items-center pt-1">
            <input type="hidden" name="has_labour_charges" value="0">
            <input type="checkbox" id="has_labour_charges" name="has_labour_charges" value="1" x-model="hasLabour"
                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <label for="has_labour_charges" class="ml-2 text-sm font-medium text-slate-700">Apply Labour Charges</label>
            @error('has_labour_charges')<p class="text-xs text-rose-600 mt-1 ml-2">{{ $message }}</p>@enderror
        </div>

        <div x-show="hasLabour" x-cloak class="mt-3 max-w-xs">
            <label for="labour_charges" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Labour Charges Amount (USD)</label>
            <input type="number" step="0.01" min="0" id="labour_charges" name="labour_charges"
                   value="{{ old('labour_charges', $product->labour_charges ?? '') }}"
                   class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            @error('labour_charges')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <!-- Status -->
    <div class="flex items-center pt-5">
        <input type="hidden" name="status" value="0">
        <input type="checkbox" id="status" name="status" value="1" @checked(old('status', $product->status ?? true))
               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        <label for="status" class="ml-2 text-sm font-medium text-slate-700">Active Product</label>
        @error('status')<p class="text-xs text-rose-600 mt-1 ml-2">{{ $message }}</p>@enderror
    </div>
</div>

<!-- Auto-generate Slug Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('product_title');
        const slugInput = document.getElementById('product_slug');

        if (titleInput && slugInput) {
            titleInput.addEventListener('keyup', function () {
                let title = titleInput.value;
                let slug = title.toLowerCase()
                    .replace(/[`~!@#$%^&*()|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '') // Removes special characters
                    .replace(/\s+/g, '-') // Replaces spaces with a dash '-'
                    .replace(/-+/g, '-'); // Converts multiple dashes into a single dash
                
                slugInput.value = slug;
            });
        }
    });
</script>