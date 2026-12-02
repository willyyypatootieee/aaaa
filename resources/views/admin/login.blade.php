<x-layout title="Login Admin">
    <section class="section login-section">
        <x-section-heading eyebrow="Admin / Login" title="Login Admin" />
        <p class="section-intro">Masuk untuk mengelola data Keahlian, Pengalaman, dan pesan kontak.</p>
        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <x-field name="username" label="Username" placeholder="Masukkan username" required autocomplete="username" autofocus />
            <x-field name="password" type="password" label="Password" placeholder="Masukkan password" required autocomplete="current-password" />
            <div class="actions">
                <button class="button button-primary" type="submit">Masuk</button>
                <a class="button" href="{{ route('home') }}">Kembali ke CV</a>
            </div>
        </form>
    </section>
</x-layout>
