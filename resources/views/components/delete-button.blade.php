@props(['action'])
<form method="POST" action="{{ $action }}" data-confirm="Hapus data ini? Tindakan ini tidak dapat dibatalkan.">
    @csrf
    @method('DELETE')
    <button class="button button-danger" type="submit">Hapus</button>
</form>
