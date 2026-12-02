<h1>Profil Publik Narasumber</h1>

<div style="border: 1px solid #ddd; padding: 16px; border-radius: 8px; max-width: 520px;">
    @if(!empty($speaker['avatar']))
        <img src="{{ $speaker['avatar'] }}" alt="Foto {{ $speaker['nama'] }}" width="80" style="border-radius: 50%;">
    @endif

    <p><strong>Nama Narasumber:</strong> {{ $speaker['nama'] }}</p>
    <p><strong>Profil Keahlian / Bio:</strong> {{ $speaker['keahlian'] }}</p>
    <p><strong>Riwayat Institusi:</strong> {{ $speaker['institusi'] }}</p>
    <p><strong>Tautan Portofolio:</strong> {{ $speaker['portofolio'] }}</p>
</div>