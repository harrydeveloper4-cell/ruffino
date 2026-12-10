@php
    $startTime = isset($class) && $class->start_time ? \Illuminate\Support\Str::substr($class->start_time, 0, 5) : '';
    $endTime = isset($class) && $class->end_time ? \Illuminate\Support\Str::substr($class->end_time, 0, 5) : '';
    $availableSeats = isset($class) && $class->available_seats ? $class->available_seats : 0;
    $classDate = isset($class) && $class->date ? $class->date->format('Y-m-d') : '';
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- Title -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Class Title <span class="text-rose-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $class->title ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Type -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Class Type <span class="text-rose-500">*</span></label>
        @php $selectedType = old('type', $class->type ?? ''); @endphp
        <select name="type" id="class_type" required
                class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">Select Type</option>
            <option value="online" {{ $selectedType === 'online' ? 'selected' : '' }}>Online</option>
            <option value="onsite" {{ $selectedType === 'onsite' ? 'selected' : '' }}>Onsite</option>
        </select>
        @error('type')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Onsite Location Link (sirf onsite par show hoga) -->
    <div id="location_link_wrapper" class="{{ $selectedType === 'onsite' ? '' : 'hidden' }}">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
            Location Link (Google Maps) <span class="text-rose-500">*</span>
        </label>
        <input type="url" name="location_link" id="location_link"
            value="{{ old('location_link', $class->location_link ?? '') }}"
            placeholder="https://maps.google.com/..."
            class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('location_link')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Price (USD) <span class="text-rose-500">*</span></label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $class->price ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('price')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Date -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Class Date</label>
        <input type="date" name="date" value="{{ old('date', $classDate) }}" min="{{ now()->format('Y-m-d') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('date')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Start Time -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Start Time</label>
        <input type="time" name="start_time" value="{{ old('start_time', $startTime) }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('start_time')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- End Time -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">End Time</label>
        <input type="time" name="end_time" value="{{ old('end_time', $endTime) }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('end_time')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Available Seats -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Available Seats</label>
        <input type="number" min="0" max="50" name="available_seats" value="{{ old('available_seats', $availableSeats) }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('available_seats')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Assigned Instructor -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Assign Instructor</label>
        <select name="instructor_id"
                class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="">— Not assigned —</option>
            @foreach(($instructors ?? collect()) as $instructor)
                <option value="{{ $instructor->id }}" {{ (string) old('instructor_id', $class->instructor_id ?? '') === (string) $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->name }}
                </option>
            @endforeach
        </select>
        @error('instructor_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Status -->
    {{--
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Status</label>
        @php
            $currentStatus = old('status', $class->status ?? 'scheduled');
        @endphp
        <select name="status"
                class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            <option value="scheduled" {{ $currentStatus === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
            <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        @error('status')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    --}}

    <!-- Description -->
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Description</label>
        <textarea name="description" rows="5"
                  class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $class->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('class_type');
        const wrapper = document.getElementById('location_link_wrapper');
        const input = document.getElementById('location_link');

        function toggleLocationField() {
            if (typeSelect.value === 'onsite') {
                wrapper.classList.remove('hidden');
                input.setAttribute('required', 'required');
            } else {
                wrapper.classList.add('hidden');
                input.removeAttribute('required');
            }
        }

        typeSelect.addEventListener('change', toggleLocationField);
        toggleLocationField();
    });
</script>