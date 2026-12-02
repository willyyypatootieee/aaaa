<x-layout title="Detail Pesan" admin>
    <section class="section">
        <x-section-heading eyebrow="Admin / Pesan" :title="$message->subject" />
        <p>Dari <strong>{{ $message->name }}</strong> — <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
        <p class="muted">{{ $message->created_at->format('d M Y, H:i') }}</p>
        <div class="admin-card message-body preserve-lines">{{ $message->message }}</div>
        <div class="actions">
            <a class="button" href="{{ route('admin.messages.index') }}">Kembali</a>
            <a class="button button-primary" href="mailto:{{ $message->email }}">Balas via email ↗</a>
            <x-delete-button :action="route('admin.messages.destroy', $message)" />
        </div>
    </section>
</x-layout>
