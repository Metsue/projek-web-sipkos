@extends('layouts.app')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1.6fr,0.9fr]">
    <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
        @php
            $imageUrl = $kos->image ? (\Illuminate\Support\Str::startsWith($kos->image, ['http://','https://']) ? $kos->image : asset('storage/'.$kos->image)) : 'https://via.placeholder.com/1200x800?text=Kos+Tanpa+Gambar';
        @endphp
        <div class="overflow-hidden rounded-[28px] border border-slate-200">
            <img src="{{ $imageUrl }}" alt="{{ $kos->nama_kos }}" class="h-96 w-full object-cover" />
        </div>

        <div class="mt-8">
            <div class="grid gap-4 lg:grid-cols-2">
                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Lokasi Kos</h2>
                    <p class="mt-3 text-sm text-slate-600">{{ $kos->alamat }}, {{ $kos->kota }}, {{ $kos->provinsi }}</p>
                    <p class="mt-3 text-sm text-slate-500"><strong>Telp:</strong> {{ $kos->nomor_telepon }}</p>
                    <p class="mt-2 text-sm text-slate-500"><strong>Email:</strong> {{ $kos->email ?? '-' }}</p>
                </div>
                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Detail Ringkas</h2>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li><strong>Jumlah kamar:</strong> {{ $kos->jumlah_kamar }}</li>
                        <li><strong>Kamar terisi:</strong> {{ $kos->kamar_terisi }}</li>
                        <li><strong>Tipe kos:</strong> {{ ucfirst($kos->tipe_kos) }}</li>
                        <li><strong>Status:</strong> {{ ucfirst($kos->status) }}</li>
                        <li><strong>Harga:</strong> Rp{{ number_format($kos->harga_perbulan,0,',','.') }}/bulan</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr,0.9fr]">
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-lg font-semibold text-slate-900">Deskripsi</h2>
                <p class="mt-4 text-sm leading-7 text-slate-600">{{ $kos->deskripsi }}</p>
            </div>
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-lg font-semibold text-slate-900">Fasilitas</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach($kos->fasilitas as $facility)
                        <div class="rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">{{ $facility->nama_fasilitas }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-8 rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Peta Lokasi</h2>
            <div id="map" class="mt-4 h-96 rounded-3xl border border-slate-200"></div>
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button id="detectLocation" class="btn btn-outline-primary rounded-full px-5 py-3 text-sm text-primary-600">Gunakan Lokasi Saya</button>
                <p id="distanceInfo" class="text-sm font-semibold text-slate-600"></p>
            </div>
        </div>
    </section>

    <aside class="space-y-6 rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="space-y-3">
            <span class="inline-flex rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-primary-700">{{ ucfirst($kos->tipe_kos) }}</span>
            <h1 class="text-3xl font-semibold text-slate-900">{{ $kos->nama_kos }}</h1>
            <p class="text-sm text-slate-500">{{ $kos->alamat }}, {{ $kos->kota }}</p>
            <p class="text-3xl font-semibold text-slate-900">Rp{{ number_format($kos->harga_perbulan,0,',','.') }}/bln</p>
        </div>

        <div class="rounded-[28px] bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Fasilitas Utama</h2>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                @foreach($kos->fasilitas as $facility)
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-3">{{ $facility->nama_fasilitas }}</div>
                @endforeach
            </div>
        </div>

        <div class="rounded-[28px] bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Aturan Kos</h2>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                @foreach($kos->rules ?? [] as $rule)
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-3">{{ $rule }}</div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('booking.create', $kos->slug) }}" class="btn-primary w-full text-center">Booking Sekarang</a>
    </aside>
</div>
@endsection

@push('js')
<script>
    function initMap() {
        const location = { lat: parseFloat({{ $kos->latitude }}), lng: parseFloat({{ $kos->longitude }}) };
        const map = new google.maps.Map(document.getElementById('map'), {
            center: location,
            zoom: 15,
        });

        const marker = new google.maps.Marker({
            position: location,
            map,
            title: '{{ $kos->nama_kos }}',
        });

        const infoWindow = new google.maps.InfoWindow({
            content: `<strong>{{ addslashes($kos->nama_kos) }}</strong><br>{{ addslashes($kos->alamat) }}`
        });

        marker.addListener('click', () => infoWindow.open(map, marker));
    }

    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    window.addEventListener('load', function() {
        initMap();
        document.getElementById('detectLocation').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    const distance = calculateDistance(userLat, userLng, {{ $kos->latitude }}, {{ $kos->longitude }});
                    document.getElementById('distanceInfo').textContent = `Jarak Anda ke kos sekitar ${distance.toFixed(2)} km.`;
                }, function() {
                    document.getElementById('distanceInfo').textContent = 'Lokasi tidak dapat diakses.';
                });
            } else {
                document.getElementById('distanceInfo').textContent = 'Geolocation tidak didukung oleh browser Anda.';
            }
        });
    });
</script>
@endpush
