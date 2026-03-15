
@extends('admin.activity.layouts.app')

@section('content')
<div class="container">
    <h3>Activity Logs</h3>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="method" class="form-control">
                <option value="">All Methods</option>
                <option value="GET" {{ request('method')=='GET'?'selected':'' }}>GET</option>
                <option value="POST" {{ request('method')=='POST'?'selected':'' }}>POST</option>
                <option value="PUT" {{ request('method')=='PUT'?'selected':'' }}>PUT</option>
                <option value="DELETE" {{ request('method')=='DELETE'?'selected':'' }}>DELETE</option>
            </select>
        </div>

        <div class="col-md-3">
            <input type="text" name="route" class="form-control" placeholder="Route contains" value="{{ request('route') }}">
        </div>

        <div class="col-md-2">
            <input type="number" name="status" class="form-control" placeholder="Status" value="{{ request('status') }}">
        </div>

        <div class="col-md-2">
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>

        <div class="col-md-2">
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>

        <div class="col-md-1">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

   

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0 small">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Log</th>
                        <th>Method</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th>User</th>
                        <th>IP</th>
                        <th>When</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($logs as $log)
                    @php $p = $log->properties->toArray(); @endphp
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>{{ $log->log_name }}</td>
                        <td>{{ $p['method'] ?? '-' }}</td>
                        <td style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $p['route'] ?? '-' }}</td>
                        <td>{{ $p['status'] ?? '-' }}</td>
                        <td>{{ $log->causer_id ?? '-' }}</td>
                        <td>{{ $p['ip'] ?? '-' }}</td>
                        <td>{{ $log->created_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('admin.activity.show', $log) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection
