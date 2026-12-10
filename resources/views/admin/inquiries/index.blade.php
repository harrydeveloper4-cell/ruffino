@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Manage Inquiries</h1>
            <p class="text-sm text-slate-500 mt-1">Review and manage messages submitted through the contact form.</p>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="inquiriesTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S.No</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">First Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Last Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Phone</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Message</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($inquiries as $inquiry)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">{{ $inquiry->f_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">{{ $inquiry->l_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">{{ $inquiry->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700 font-medium">{{ ucfirst($inquiry->subject) }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">{{ Str::limit($inquiry->message, 40) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="viewInquiryBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $inquiry->id }}">View</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Inquiry Details Modal (Dark Theme Matching) --}}
<div id="inquiryModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-lg shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="inquiryModalTitle">Inquiry Details</h3>
            <button id="closeInquiryModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <div class="space-y-3 text-sm">
            <div>
                <span class="text-xs text-slate-400 uppercase font-semibold">Sender Name:</span>
                <p id="inquiryName" class="font-medium text-white"></p>
            </div>
            <div>
                <span class="text-xs text-slate-400 uppercase font-semibold">Email Address:</span>
                <p id="inquiryEmail" class="font-medium text-indigo-400"></p>
            </div>
            <div>
                <span class="text-xs text-slate-400 uppercase font-semibold">Phone Number:</span>
                <p id="inquiryPhone" class="font-medium text-white"></p>
            </div>
            <div>
                <span class="text-xs text-slate-400 uppercase font-semibold">Subject / Topic:</span>
                <p id="inquirySubject" class="font-medium text-white"></p>
            </div>
            <div>
                <span class="text-xs text-slate-400 uppercase font-semibold">Message:</span>
                <p id="inquiryMessage" class="mt-1 p-3 bg-zinc-800/80 border border-zinc-700 rounded-lg text-slate-200 whitespace-pre-line text-sm"></p>
            </div>
        </div>

        <div class="flex items-center justify-end pt-4 border-t border-zinc-800 mt-6">
            <button id="closeInquiryModalBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Close</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#inquiriesTable').DataTable({
            "order": [[0, "desc"]]
        });

        const inquiryModal = document.getElementById('inquiryModal');
        const closeInquiryModalBtn = document.getElementById('closeInquiryModalBtn');
        const closeInquiryModalIcon = document.getElementById('closeInquiryModalIcon');
        
        const inquiryName = document.getElementById('inquiryName');
        const inquiryEmail = document.getElementById('inquiryEmail');
        const inquiryPhone = document.getElementById('inquiryPhone');
        const inquirySubject = document.getElementById('inquirySubject');
        const inquiryMessage = document.getElementById('inquiryMessage');

        function closeModal() {
            inquiryModal.classList.add('hidden');
        }

        closeInquiryModalBtn.addEventListener('click', closeModal);
        closeInquiryModalIcon.addEventListener('click', closeModal);

        window.addEventListener('click', (event) => {
            if (event.target === inquiryModal) {
                closeModal();
            }
        });

        // View Inquiry button click handler via AJAX
        $(document).on('click', '.viewInquiryBtn', function() {
            const id = $(this).data('id');
            
            $.ajax({
                url: "{{ url('/admin/inquiries') }}/" + id,
                method: 'GET',
                success: function(data) {
                    inquiryName.textContent = data.name || 'N/A';
                    inquiryEmail.textContent = data.email || 'N/A';
                    inquiryPhone.textContent = data.phone || 'N/A';
                    inquirySubject.textContent = data.subject || 'N/A';
                    inquiryMessage.textContent = data.message || 'N/A';
                    
                    inquiryModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    alert('Error fetching inquiry details: ' + xhr.responseText);
                }
            });
        });
    });
</script>
@endpush