@extends('layouts.app')

@section('title', 'Message Detail')

@section('content')
<div class="page-content">
    <h4>From: {{ $message->sender->name ?? 'Unknown' }}</h4>
    <p>{{ $message->content }}</p>
    <small>Sent: {{ $message->created_at->format('d M Y H:i') }}</small>
    <div class="mt-3">
        <a href="{{ route('messages.index') }}" class="btn btn-secondary">Back to Messages</a>
    </div>
</div>
@endsection
