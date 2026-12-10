@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Manage Newsletters</h1>
            <p class="text-sm text-slate-500 mt-1">Review and manage messages submitted through the contact form.</p>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="newslettersTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S.No</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($newsletters as $newsletter)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">{{ $newsletter->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#newslettersTable').DataTable({
            "order": [[0, "desc"]]
        });

        const newsletterModal = document.getElementById('newsletterModal');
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