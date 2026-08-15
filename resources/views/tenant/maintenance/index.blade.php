{{-- FILE: resources/views/tenant/maintenance/index.blade.php --}}
@extends('layouts.tenant')
@section('title', 'Maintenance')
@section('content')
<div class="row pb30">
    <div class="col-lg-12">
        <div class="dashboard_title_area">
            <h2>Maintenance Requests</h2>
            <p class="text">Track all issues you have reported.</p>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end mb20">
    <a href="{{ route('tenant.maintenance.create') }}"
       class="ud-btn btn-thm bdrs60">
        <i class="fal fa-plus mr5"></i> Report New Issue
    </a>
</div>
<div class="ps-widget bgc-white bdrs12 default-box-shadow2 p30 mb30 overflow-hidden">
    @if($requests->isEmpty())
        <div class="text-center py-4">
            <i class="flaticon-repair fz40 d-block mb15" style="color:#ccc;"></i>
            <p class="text fz14">No maintenance requests yet.</p>
            <a href="{{ route('tenant.maintenance.create') }}"
               class="ud-btn btn-thm2 bdrs60 btn-sm">
                Report an Issue
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb0">
                <thead style="background:#f9f9f9;">
                    <tr>
                        <th class="fz13">Issue</th>
                        <th class="fz13">Category</th>
                        <th class="fz13">Priority</th>
                        <th class="fz13">Status</th>
                        <th class="fz13">Reported</th>
                        <th class="fz13">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                        <tr>
                            <td class="fw600 dark-color fz13">
                                {{ Str::limit($req->title, 35) }}
                            </td>
                            <td class="text fz13">{{ ucfirst($req->category) }}</td>
                            <td>
                                @php $pc = ['low'=>'#4caf50','medium'=>'#ff9800','high'=>'#f44336','emergency'=>'#9c27b0']; @endphp
                                <span class="bdrs4 px-2 py-1 fz12 fw600"
                                      style="background:{{ $pc[$req->priority] ?? '#ccc' }}20;
                                             color:{{ $pc[$req->priority] ?? '#ccc' }};">
                                    {{ ucfirst($req->priority) }}
                                </span>
                            </td>
                            <td>
                                @php $sc = ['submitted'=>'#607d8b','acknowledged'=>'#2196f3','in_progress'=>'#9c27b0','resolved'=>'#ff9800','closed'=>'#4caf50','disputed'=>'#f44336']; @endphp
                                <span class="bdrs4 px-2 py-1 fz12 fw600"
                                      style="background:{{ $sc[$req->status] ?? '#ccc' }}20;
                                             color:{{ $sc[$req->status] ?? '#ccc' }};">
                                    {{ ucwords(str_replace('_', ' ', $req->status)) }}
                                </span>
                            </td>
                            <td class="text fz12">{{ $req->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('tenant.maintenance.show', $req) }}"
                                   class="ud-btn btn-thm2 bdrs60"
                                   style="font-size:11px;padding:4px 12px;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
            <div class="mt20">{{ $requests->links() }}</div>
        @endif
    @endif
</div>
@endsection