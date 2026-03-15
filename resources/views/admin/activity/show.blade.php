@extends('admin.activity.layouts.app')

@section('content')
<div class="container">
    <h4>Activity #{{ $activity->id }}</h4>

    <p><strong>Log:</strong> {{ $activity->log_name }}</p>
    <p><strong>Description:</strong> {{ $activity->description }}</p>
    <p><strong>Causer:</strong> {{ $activity->causer_id ?? 'system' }}</p>
    <p><strong>When:</strong> {{ $activity->created_at }}</p>

    <h5>Properties</h5>
    <pre style="background:#f5f5f5; padding:10px; border-radius:4px; max-height:400px; overflow:auto;">{{ json_encode($activity->properties->toArray(), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>

    <a href="{{ route('admin.activity.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
