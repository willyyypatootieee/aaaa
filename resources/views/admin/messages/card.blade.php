<article class="admin-card message-card">
    <div class="row-title">
        <h3>
            <a href="{{ route('admin.messages.show', $message) }}">#{{ $message->id }} — {{ $message->name }}</a>
            <span>{{ $message->email }}</span>
        </h3>
        @if($message->read_at === null)
            <span class="unread-badge">Baru</span>
        @endif
    </div>
    <p><strong>Subjek:</strong> {{ $message->subject }}</p>
    <small>Dibuat: {{ $message->created_at->format('d M Y, H:i') }}</small>
</article>
