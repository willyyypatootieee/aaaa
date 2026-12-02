<x-layout title="Dashboard Admin" admin>
    <section class="section dashboard-intro">
        <x-section-heading eyebrow="Admin / Ringkasan" title="Dashboard Admin" />
        <p>Selamat datang, {{ auth()->user()->name }}. Data di bawah ini diambil langsung dari database dan tampil di halaman CV publik.</p>
        <div class="actions">
            <a class="button" href="{{ route('admin.skills.create') }}">Tambah Keahlian</a>
            <a class="button" href="{{ route('admin.experiences.create') }}">Tambah Pengalaman</a>
            <a class="button" href="{{ route('admin.messages.index') }}">Pesan Masuk ({{ $unreadCount }})</a>
            <a class="button" href="{{ route('home') }}">Lihat CV Publik ↗</a>
        </div>
    </section>
    <section class="section" id="profil">
        <x-section-heading eyebrow="Data / Profil" title="Foto profil" />
        <figure class="portrait">
            <img src="{{ $photoUrl }}" alt="Foto profil saat ini" referrerpolicy="no-referrer">
        </figure>
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="field">
                <label for="photo">Unggah foto PNG / JPG (maksimal 2 MB)</label>
                <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" required aria-describedby="photo-help">
                <p id="photo-help">Pilih file PNG atau JPG, maksimal 6000 × 6000 piksel. Gunakan unggahan atau URL di bawah, bukan keduanya.</p>
                @error('photo')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <button class="button button-primary" type="submit">Unggah foto profil</button>
        </form>
        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PATCH')
            <x-field name="photo_url" label="URL foto profil (HTTPS)" type="url" required maxlength="2048" placeholder="https://example.com/foto.jpg" />
            <p>Gunakan tautan HTTPS langsung ke gambar. Tautan LinkedIn dapat kedaluwarsa; gunakan URL gambar permanen untuk foto pengganti.</p>
            <button class="button button-primary" type="submit">Simpan foto profil</button>
        </form>
    </section>
    <section class="section" id="keahlian">
        <x-section-heading eyebrow="Data / Keahlian" :title="'Keahlian ('.$skills->count().')'" />
        <a class="button add-button" href="{{ route('admin.skills.create') }}">Tambah Keahlian</a>
        <div class="admin-list">
            @forelse($skills as $skill)
                <article class="admin-card">
                    <h3>{{ $skill->name }} <span>{{ $skill->level }}</span></h3>
                    <p>{{ $skill->description }}</p>
                    <small>ID: {{ $skill->id }}</small>
                    <div class="actions">
                        <a class="button" href="{{ route('admin.skills.edit', $skill) }}">Edit</a>
                        <x-delete-button :action="route('admin.skills.destroy', $skill)" />
                    </div>
                </article>
            @empty
                <p class="empty-state">Belum ada keahlian. Tambahkan yang pertama.</p>
            @endforelse
        </div>
    </section>
    <section class="section" id="pengalaman">
        <x-section-heading eyebrow="Data / Pengalaman" :title="'Pengalaman ('.$experiences->count().')'" />
        <a class="button add-button" href="{{ route('admin.experiences.create') }}">Tambah Pengalaman</a>
        <div class="admin-list">
            @forelse($experiences as $experience)
                <article class="admin-card">
                    <h3>{{ $experience->title }} <span>{{ $experience->year }}</span></h3>
                    <p class="preserve-lines">{{ $experience->description }}</p>
                    <small>ID: {{ $experience->id }}</small>
                    <div class="actions">
                        <a class="button" href="{{ route('admin.experiences.edit', $experience) }}">Edit</a>
                        <x-delete-button :action="route('admin.experiences.destroy', $experience)" />
                    </div>
                </article>
            @empty
                <p class="empty-state">Belum ada pengalaman.</p>
            @endforelse
        </div>
    </section>
    <section class="section">
        <x-section-heading eyebrow="Pesan / Kontak" :title="'Pesan Terbaru ('.$unreadCount.' belum dibaca)'" />
        @forelse($messages as $message)
            @include('admin.messages.card', ['message' => $message])
        @empty
            <p class="empty-state">Belum ada pesan masuk.</p>
        @endforelse
        <a class="button" href="{{ route('admin.messages.index') }}">Lihat Semua Pesan</a>
    </section>
</x-layout>
