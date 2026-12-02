<x-layout :title="$skill->exists ? 'Edit Keahlian' : 'Tambah Keahlian'" admin>
    <section class="section form-section">
        <x-section-heading eyebrow="Admin / Keahlian" :title="$skill->exists ? 'Edit Keahlian' : 'Tambah Keahlian'" />
        <p class="section-intro">Data baru langsung tampil di halaman CV publik.</p>
        <form method="POST" action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}">
            @csrf
            @if($skill->exists)
                @method('PATCH')
            @endif
            <x-field name="name" label="Nama Keahlian" :value="$skill->name" required maxlength="100" />
            <div class="field">
                <label for="level">Tingkat Keahlian *</label>
                <select id="level" name="level" required>
                    @foreach(\App\Models\Skill::LEVELS as $level)
                        <option value="{{ $level }}" @selected(old('level', $skill->level) === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                @error('level')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <x-field name="description" label="Deskripsi" type="textarea" :value="$skill->description" required maxlength="3000" />
            <div class="actions">
                <button class="button button-primary" type="submit">Simpan</button>
                <a class="button" href="{{ route('admin.dashboard') }}#keahlian">Batal</a>
            </div>
        </form>
    </section>
</x-layout>
