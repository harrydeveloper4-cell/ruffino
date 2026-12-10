@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Newsletters Subscriptions</h1>
    </div>
    
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="newslettersTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S.No</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email Address</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Subscribed Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($newsletters as $value)
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Serial number instead of database ID ($loop->iteration) -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-600">
                            {{ $value->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-slate-500">
                            {{ $value->created_at ? $value->created_at->format('d M Y, h:i A') : 'N/A' }}
                        </td>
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
        // DataTables is initialized on the newsletters table
        $('#newslettersTable').DataTable({
            "order": [[0, "asc"]] // Ascending order by serial number
        });
    });
</script>
@endpush