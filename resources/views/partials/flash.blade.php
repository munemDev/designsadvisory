@foreach (['success' => 'success', 'status' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $key => $type)
    @if (session($key))
        <div class="container mt-3">
            <div class="alert alert-{{ $type }} d-flex gap-2 align-items-start mb-0" role="{{ $type === 'danger' ? 'alert' : 'status' }}">
                <x-icon :name="$type === 'success' ? 'check' : 'sparkle'" />
                <div>{{ session($key) }}</div>
            </div>
        </div>
    @endif
@endforeach
