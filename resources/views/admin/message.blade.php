@extends('layouts.admin.main')

@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="h4">Chat with {{ $sender->name }}</h2>
            <ul class="list-unstyled mb-3" style="max-height: 50vh; overflow-y: auto; overflow-wrap: anywhere;">
                @forelse($messages as $message)
                    <li class="border-bottom py-2">
                        <strong>{{ (int) $message->flag === 2 ? 'Support' : $sender->name }}</strong>
                        <small>{{ $message->created_at?->format('d M Y, H:i') }}</small>
                        <p class="mb-0">{{ $message->message }}</p>
                    </li>
                @empty
                    <li>No messages yet.</li>
                @endforelse
            </ul>
            <form method="POST" action="{{ route('admin.messages.reply', $sender->id) }}">
                @csrf
                <label for="support-reply">Reply</label>
                <textarea class="form-control" id="support-reply" name="message" rows="2" maxlength="2000" required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-danger" role="alert">{{ $message }}</p>
                @enderror
                <button class="btn btn-primary mt-2" type="submit">Send</button>
            </form>
        </div>
    </div>
@endsection
