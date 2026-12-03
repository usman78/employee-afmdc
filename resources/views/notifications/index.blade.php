@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3>All Notifications</h3>
            <p class="text-muted">Your recent notifications, including ones you have already read.</p>
        </div>
        @if ($unreadNotificationCount > 0)
            <form method="POST" action="{{ route('notifications.mark-all-as-read') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Mark All as Read</button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                <a class="list-group-item list-group-item-action {{ $notification->read_at ? '' : 'font-weight-bold' }}"
                   href="{{ route('notifications.redirect', $notification->id) }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <span>{{ $notification->data['message'] ?? 'You have a new notification.' }}</span>
                        @if (!$notification->read_at)
                            <span class="badge badge-primary ml-3">Unread</span>
                        @endif
                    </div>
                    <small class="text-muted">{{ $notification->created_at->format('F j, Y, g:i a') }}</small>
                </a>
            @empty
                <div class="list-group-item text-muted">You have no notifications.</div>
            @endforelse
        </div>
    </div>

    {{ $notifications->links('pagination::bootstrap-4') }}
</div>
@endsection
