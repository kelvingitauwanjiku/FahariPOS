@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="page-content">
    <h4>Messages</h4>
    <div class="list-group">
        @forelse($messages as $message)
            <a href="{{ route('messages.show', $message->id) }}" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $message->sender->name ?? 'Unknown' }}</strong>
                        <p>{{ Str::limit($message->content, 50) }}</p>
                    </div>
                    <small>{{ $message->created_at->diffForHumans() }}</small>
                </div>
            </a>
        @empty
            <p class="text-center p-3">No messages found.</p>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $messages->links() }}
    </div>
</div>
@endsection
