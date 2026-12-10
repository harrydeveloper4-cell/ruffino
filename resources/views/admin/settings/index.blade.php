@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Admin Settings</h1>
    {{--
    <div class="flex justify-end mb-4">
        <button id="createSettingBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm">Create New Setting</button>
    </div>
    --}}
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="settingsTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Key</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Value</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($settings as $setting)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $setting->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-600">
                            {{ $setting->key }}
                            <span class="block text-xs font-normal text-slate-400 uppercase">({{ $setting->type ?? 'text' }})</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">
                            @if($setting->type === 'image')
                                @if($setting->value)
                                    <div class="flex items-center gap-2">
                                        <img src="{{ asset($setting->value) }}" alt="Setting Image" class="w-10 h-10 object-cover rounded-lg border border-slate-200">
                                        
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">No image uploaded</span>
                                @endif
                            @elseif($setting->type === 'url')
                                <a href="{{ $setting->value }}" target="_blank" class="text-indigo-600 hover:underline flex items-center gap-1 truncate">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    {{ $setting->value }}
                                </a>
                            @elseif($setting->type === 'phone')
                                <a href="tel:{{ $setting->value }}" class="text-slate-700 hover:text-indigo-600 font-medium">
                                    {{ $setting->value }}
                                </a>
                            @else
                                {{ Str::limit($setting->value, 50) }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="editSettingBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $setting->id }}">Edit</button>
                            <!-- <button class="deleteSettingBtn text-red-600 hover:text-red-900 font-semibold" data-id="{{ $setting->id }}">Delete</button> -->
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create/Edit Setting Modal (Dark Theme Matching) --}}
<div id="settingModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-md shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="modalTitle">Create Setting</h3>
            <button id="closeModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <form id="settingForm" class="space-y-4">
            <input type="hidden" id="settingId" name="id">
            
            <div>
                <label for="settingKey" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Key:</label>
                <input type="text" id="settingKey" name="key" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label for="settingType" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Type:</label>
                <select id="settingType" name="type" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="text">Text</option>
                    <option value="url">URL</option>
                    <option value="image">Image (Path)</option>
                    <option value="phone">Phone Number</option>
                </select>
            </div>

            <div>
                <label for="settingValueContainer" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Value:</label>
                <div id="settingValueContainer">
                    <!-- The dynamic input field will be rendered here via JavaScript -->
                    <input type="text" id="settingValue" name="value" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800 mt-6">
                <button id="cancelSettingBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Cancel</button>
                <button id="saveSettingBtn" type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Save Setting</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#settingsTable').DataTable();

        const settingModal = document.getElementById('settingModal');
        const createSettingBtn = document.getElementById('createSettingBtn');
        const cancelSettingBtn = document.getElementById('cancelSettingBtn');
        const closeModalIcon = document.getElementById('closeModalIcon');
        const settingForm = document.getElementById('settingForm');
        const modalTitle = document.getElementById('modalTitle');
        const settingId = document.getElementById('settingId');
        const settingKey = document.getElementById('settingKey');
        const settingType = document.getElementById('settingType');
        const valueContainer = document.getElementById('settingValueContainer');

        function updateValueInput(type, defaultValue = '') {
            let inputHtml = '';
            if (type === 'url') {
                inputHtml = `<input type="url" id="settingValue" name="value" value="${defaultValue}" placeholder="https://example.com" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">`;
            } else if (type === 'image') {
                inputHtml = `<input type="file" id="settingValue" name="value" accept="image/*" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">`;
                if(defaultValue) {
                    inputHtml += `<p class="text-xs text-slate-400 mt-1">Current: ${defaultValue}</p>`;
                }
            } else if (type === 'phone') {
                inputHtml = `<input type="tel" id="settingValue" name="value" value="${defaultValue}" placeholder="+92 300 1234567" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">`;
            } else {
                inputHtml = `<textarea id="settingValue" name="value" rows="3" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">${defaultValue}</textarea>`;
            }
            valueContainer.innerHTML = inputHtml;
        }

        settingType.addEventListener('change', function() {
            updateValueInput(this.value);
        });

        function resetForm() {
            settingForm.reset();
            settingId.value = '';
            settingKey.disabled = false; // Key is enabled when creating
            settingKey.classList.remove('opacity-50', 'cursor-not-allowed');
            settingType.value = 'text';
            updateValueInput('text');
            modalTitle.textContent = 'Create Setting';
        }

        if(createSettingBtn) {
            createSettingBtn.addEventListener('click', () => {
                resetForm();
                settingModal.classList.remove('hidden');
            });
        }

        cancelSettingBtn.addEventListener('click', () => {
            settingModal.classList.add('hidden');
        });

        closeModalIcon.addEventListener('click', () => {
            settingModal.classList.add('hidden');
        });

        window.addEventListener('click', (event) => {
            if (event.target === settingModal) {
                settingModal.classList.add('hidden');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editSettingBtn', function() {
            const id = $(this).data('id');$.ajax({
                url: "{{ url('/admin/settings') }}/" + id + "/edit",
                method: 'GET',
                success: function(data) {
                    modalTitle.textContent = 'Edit Setting';
                    settingId.value = data.id;
                    settingKey.value = data.key || '';
                    
                    // Disable the key while editing
                    settingKey.disabled = true;
                    settingKey.classList.add('opacity-50', 'cursor-not-allowed');

                    settingType.value = data.type || 'text';
                    updateValueInput(data.type || 'text', data.value || '');
                    
                    setTimeout(() => {
                        const settingValueInput = document.getElementById('settingValue');
                        if (settingValueInput && data.type !== 'image') {
                            settingValueInput.value = data.value || '';
                        }
                    }, 50);

                    settingModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    alert('Error fetching setting data: ' + xhr.responseText);
                }
            });
        });

        // Delete button click handler
        $(document).on('click', '.deleteSettingBtn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this setting?')) {
                $.ajax({
                    url: "{{ url('/admin/settings') }}/" + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.success);
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('Error deleting setting: ' + xhr.responseText);
                    }
                });
            }
        });

        // Form submission handler
        settingForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const id = settingId.value;
            const url = id ? "{{ url('/admin/settings') }}/" + id : "{{ route('admin.settings.store') }}";
            
            let formData = new FormData(settingForm);
            
            // Since disabled fields are not included in FormData, explicitly append the key when editing
            if (id) {
                formData.append('key', settingKey.value);
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.success);
                    settingModal.classList.add('hidden');
                    location.reload();
                },
                error: function(xhr) {
                    let errorMsg = 'Validation error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        errorMsg = '';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + '\n';
                        }
                    }
                    alert('Error: ' + errorMsg);
                }
            });
        });
    });
</script>
@endpush