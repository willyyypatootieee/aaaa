<article class="admin-card message-card {{ $message->read_at === null ? 'message-card-unread' : '' }}">
    <header class="message-card-header">
        <div class="message-sender">
            <span class="message-avatar" aria-hidden="true">{{ mb_substr($message->name, 0, 1) }}</span>
            <div class="message-sender-details">
                <h3>{{ $message->name }}</h3>
                <span class="message-email">{{ $message->email }}</span>
            </div>
        </div>
        @if($message->read_at === null)
            <span class="unread-badge">Baru</span>
        @else
            <span class="message-read-status">Sudah dibaca</span>
        @endif
    </header>
    <h3 class="message-subject">
        <a href="{{ route('admin.messages.show', $message) }}">{{ $message->subject }}</a>
    </h3>
    <p class="message-preview">{{ $message->message }}</p>
    <div class="message-card-footer">
        <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d M Y, H:i') }}</time>
        <div class="actions">
            <a class="button" href="{{ route('admin.messages.show', $message) }}" aria-label="Baca pesan dari {{ $message->name }}">Baca pesan ↗</a>
            <x-delete-button :action="route('admin.messages.destroy', $message)" />
        </div>
    </div>
</article>
