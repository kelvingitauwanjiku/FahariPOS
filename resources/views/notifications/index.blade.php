@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="page-content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bx-bell"></i> Notifications</h4>
        @if($notifications->where('read_at', null)->count() > 0)
            <form action="{{ route('notifications.markAllRead') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="bx bx-check-circle me-1"></i> Mark All Read
                </button>
            </form>
        @endif
    </div>

    {{-- Notification List --}}
    <div class="row g-3">
        @forelse($notifications as $notification)
            @php
                $isUnread = is_null($notification->read_at);
                $bgClass = $isUnread ? 'bg-light border-start border-3 border-primary' : 'bg-white';
            @endphp
            <div class="col-12">
                <div class="card shadow-sm {{ $bgClass }} p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1 fw-bold">
                                <i class="bx bx-bell me-2"></i> {{ $notification->data['title'] ?? 'Notification' }}
                            </h6>
                            <p class="mb-1">{{ $notification->data['message'] ?? '' }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="text-end">
                            @if($isUnread)
                                <span class="badge bg-primary">New</span>
                            @else
                                <span class="badge bg-secondary">Read</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm text-center py-4">
                    <i class="bx bx-bell-off mb-2" style="font-size: 2rem;"></i>
                    <p class="mb-0 text-muted">No notifications found.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
