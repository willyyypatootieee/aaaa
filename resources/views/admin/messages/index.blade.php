<x-layout title="Pesan Masuk" admin>
    <section class="section">
        <x-section-heading eyebrow="Admin / Kontak" :title="'Pesan Masuk ('.$messages->total().')'" />
        @forelse($messages as $message)
            @include('admin.messages.card', ['message' => $message])
        @empty
            <p class="empty-state">Belum ada pesan masuk.</p>
        @endforelse
        {{ $messages->links() }}
    </section>
</x-layout>
