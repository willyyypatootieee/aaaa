<x-layout :title="$experience->exists ? 'Edit Pengalaman' : 'Tambah Pengalaman'" admin>
    <section class="section form-section">
        <x-section-heading eyebrow="Admin / Pengalaman" :title="$experience->exists ? 'Edit Pengalaman' : 'Tambah Pengalaman'" />
        <p class="section-intro">Data baru langsung tampil di halaman CV publik.</p>
        <form method="POST" action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}">
            @csrf
            @if($experience->exists)
                @method('PATCH')
            @endif
            <x-field name="title" label="Judul Pengalaman" :value="$experience->title" required maxlength="150" />
            <x-field name="year" label="Tahun" :value="$experience->year" placeholder="2026 atau 2024–2026" maxlength="30" />
            <x-field name="description" label="Deskripsi" type="textarea" :value="$experience->description" required maxlength="5000" />
            <div class="actions">
                <button class="button button-primary" type="submit">Simpan</button>
                <a class="button" href="{{ route('admin.dashboard') }}#pengalaman">Batal</a>
            </div>
        </form>
    </section>
</x-layout>
