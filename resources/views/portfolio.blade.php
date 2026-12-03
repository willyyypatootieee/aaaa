<x-layout>
    <section class="hero" id="tentang">
        <div class="hero-copy">
            <p class="eyebrow">Daftar riwayat hidup <span class="eyebrow-divider">/</span> {{ $profile['location'] }}</p>
            <h1>{{ $profile['name'] }}</h1>
            <p class="hero-role">{{ $profile['role'] }}</p>
            <p class="bio">{{ $profile['bio'] }}</p>
            <div class="profile-contact">
                <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>
                <a href="tel:+628157022210">{{ $profile['phone'] }}</a>
                <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
                <a href="{{ $profile['website'] }}" target="_blank" rel="noopener noreferrer">willyworks.my.id ↗</a>
            </div>
            <p class="availability"><span></span>Terbuka untuk kolaborasi</p>
            <div class="hero-actions">
                <a class="button button-primary" href="#kontak">Hubungi saya <span aria-hidden="true">↗</span></a>
                <button type="button" class="text-button" data-surprise>Beri kejutan</button>
            </div>
            <p class="surprise-message" data-surprise-message aria-live="polite"></p>
        </div>
        <figure class="portrait">
            @if($profile['photo'])
                <img src="{{ $profile['photo'] }}" alt="Foto {{ $profile['name'] }}" width="240" height="284">
            @else
                <div class="portrait-placeholder" role="img" aria-label="Placeholder foto Wildan">
                    <span class="portrait-caption">WILDAN / RIWAYAT HIDUP</span>
                    <span class="portrait-initials">W.</span>
                    <span class="portrait-caption">SOFTWARE ENGINEER<br>SURABAYA, INDONESIA</span>
                </div>
            @endif
            <figcaption><span>01 — Profil</span><span>Surabaya, ID</span></figcaption>
        </figure>
    </section>
    <section class="section" id="keahlian">
        <x-section-heading eyebrow="01 / Keahlian" title="Keahlian teknis" />
        <div class="ruled-list">
            @forelse($skills as $skill)
                <article class="list-row">
                    <div class="row-title"><h3>{{ $skill->name }}</h3></div>
                    <p>{{ $skill->description }}</p>
                </article>
            @empty
                <p class="empty-state">Keahlian akan segera ditambahkan.</p>
            @endforelse
        </div>
    </section>
    <section class="section" id="profil">
        <x-section-heading eyebrow="02 / Latar belakang" title="Pendidikan" />
        <dl class="profile-list">
            @foreach($profile['education_history'] as $education)
                <div>
                    <dt>{{ $education['period'] }}</dt>
                    <dd>{{ $education['degree'] }}<small>{{ $education['school'] }}</small></dd>
                </div>
            @endforeach
        </dl>
    </section>
    <section class="section" id="pengalaman">
        <x-section-heading eyebrow="03 / Karier" title="Pengalaman profesional" />
        <div class="ruled-list">
            @forelse($experiences as $experience)
                <article class="experience-row">
                    <div class="experience-heading">
                        <h3>{{ $experience->title }}</h3>
                        <span class="level">{{ $experience->year }}</span>
                    </div>
                    <ul class="resume-bullets">
                        @foreach(explode("\n", $experience->description) as $bullet)
                            @if(trim($bullet) !== '')
                                <li>{{ $bullet }}</li>
                            @endif
                        @endforeach
                    </ul>
                </article>
            @empty
                <p class="empty-state">Proyek baru sedang disiapkan.</p>
            @endforelse
        </div>
    </section>
    <section class="section" id="proyek">
        <x-section-heading eyebrow="04 / Karya pilihan" title="Proyek" />
        <div class="ruled-list">
            @foreach($profile['projects'] as $project)
                <article class="experience-row">
                    <div class="experience-heading">
                        <h3>{{ $project['name'] }}</h3>
                        <span class="level">{{ $project['period'] }}</span>
                    </div>
                    <p class="project-stack">{{ $project['stack'] }}</p>
                    <p class="project-description">{{ $project['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
    <section class="section" id="achievements">
        <x-section-heading eyebrow="05 / Pencapaian" title="Prestasi & sertifikasi" />
        <div class="recognition-group">
            <h3>Prestasi</h3>
            <ul class="resume-bullets">
                @foreach($profile['achievements'] as $achievement)
                    <li>{{ $achievement }}</li>
                @endforeach
            </ul>
        </div>
        <div class="recognition-group">
            <h3>Sertifikasi</h3>
            <ul class="resume-bullets">
                @foreach($profile['certifications'] as $certification)
                    <li>{{ $certification }}</li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="section contact-section" id="kontak">
        <x-section-heading eyebrow="06 / Kontak" title="Mari bekerja bersama." />
        <p class="section-intro">Punya proyek atau pertanyaan? Tinggalkan pesan di bawah ini.</p>
        <form method="POST" action="{{ route('contact.store') }}" class="contact-form">
            @csrf
            <div class="form-grid">
                <x-field name="name" label="Nama" placeholder="Nama kamu" required maxlength="100" autocomplete="name" />
                <x-field name="email" label="Email" type="email" placeholder="kamu@email.com" required maxlength="255" autocomplete="email" />
            </div>
            <x-field name="subject" label="Subjek" placeholder="Tentang apa nih?" required maxlength="150" />
            <x-field name="message" label="Pesan" type="textarea" placeholder="Ceritakan idemu…" required maxlength="5000" />
            <p class="public-senders-note">Isi pesan akan tampil secara publik sebagai pengunjung anonim. Nama, email, dan subjek tidak ditampilkan. Jangan sertakan informasi pribadi dalam pesan.</p>
            <div class="honeypot" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" name="website" tabindex="-1" autocomplete="off">
            </div>
            <button class="button button-primary" type="submit">Kirim pesan <span aria-hidden="true">↗</span></button>
        </form>
        <div class="public-senders" aria-labelledby="public-senders-title">
            <h3 id="public-senders-title">Pengirim terbaru</h3>
            <p class="public-senders-note">Pesan terbaru dari pengunjung. Nama, email, dan subjek tidak ditampilkan.</p>
            <div class="sender-grid">
                @forelse($recentSenders as $sender)
                    <article class="sender-card">
                        <span class="sender-avatar" aria-hidden="true">?</span>
                        <div>
                            <h3>Pengunjung anonim</h3>
                            <p class="preserve-lines">{{ $sender->message }}</p>
                            <time datetime="{{ $sender->created_at->format('Y-m-d') }}">{{ $sender->created_at->format('d M Y') }}</time>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Belum ada pesan. Jadilah pengirim pertama.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layout>
