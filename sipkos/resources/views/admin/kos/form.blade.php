@php
    $editing = isset($kos);
    $selectedFasilitas = old('fasilitas', $editing ? $kos->fasilitas->pluck('id')->toArray() : []);
    if (!is_array($selectedFasilitas)) {
        $selectedFasilitas = [];
    }
@endphp

<div class="space-y-6 rounded-[28px] border border-slate-200 bg-white p-8 shadow-sm">
    <div class="grid gap-6 lg:grid-cols-2">
        <div>
            <label class="text-sm font-medium text-slate-700">Nama Kos</label>
            <input name="nama_kos" type="text" value="{{ old('nama_kos', $kos->nama_kos ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('nama_kos')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Tipe Kos</label>
            <select name="tipe_kos" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required>
                <option value="putra" {{ old('tipe_kos', $kos->tipe_kos ?? '') === 'putra' ? 'selected' : '' }}>Putra</option>
                <option value="putri" {{ old('tipe_kos', $kos->tipe_kos ?? '') === 'putri' ? 'selected' : '' }}>Putri</option>
                <option value="campur" {{ old('tipe_kos', $kos->tipe_kos ?? '') === 'campur' ? 'selected' : '' }}>Campur</option>
            </select>
            @error('tipe_kos')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Kota</label>
            <input name="kota" type="text" value="{{ old('kota', $kos->kota ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('kota')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Provinsi</label>
            <input name="provinsi" type="text" value="{{ old('provinsi', $kos->provinsi ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('provinsi')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Nomor Telepon</label>
            <input name="nomor_telepon" type="text" value="{{ old('nomor_telepon', $kos->nomor_telepon ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('nomor_telepon')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Email</label>
            <input name="email" type="email" value="{{ old('email', $kos->email ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            @error('email')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Harga per Bulan</label>
            <input name="harga_perbulan" type="number" min="0" value="{{ old('harga_perbulan', $kos->harga_perbulan ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('harga_perbulan')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Harga per Tahun</label>
            <input name="harga_per_tahun" type="number" min="0" value="{{ old('harga_per_tahun', $kos->harga_per_tahun ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            @error('harga_per_tahun')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Jumlah Kamar</label>
            <input name="jumlah_kamar" type="number" min="1" value="{{ old('jumlah_kamar', $kos->jumlah_kamar ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('jumlah_kamar')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Latitude</label>
            <input name="latitude" type="text" value="{{ old('latitude', $kos->latitude ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('latitude')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Longitude</label>
            <input name="longitude" type="text" value="{{ old('longitude', $kos->longitude ?? '') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('longitude')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-medium text-slate-700">Status</label>
            <select name="status" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required>
                <option value="tersedia" {{ old('status', $kos->status ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="penuh" {{ old('status', $kos->status ?? '') === 'penuh' ? 'selected' : '' }}>Penuh</option>
                <option value="maintenance" {{ old('status', $kos->status ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
            @error('status')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Image Cover</label>
        <input name="image" type="file" accept="image/*" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
        @if(isset($kos) && $kos->image)
            <p class="mt-2 text-sm text-slate-500">Gambar saat ini: {{ $kos->image }}</p>
        @endif
        @error('image')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Deskripsi</label>
        <textarea name="deskripsi" rows="4" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required>{{ old('deskripsi', $kos->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Fasilitas</label>
        <div class="mt-3 grid gap-3 md:grid-cols-2">
            @foreach($fasilitas as $fasilitasItem)
                <label class="inline-flex items-center gap-2 rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition hover:border-primary-300">
                    <input type="checkbox" name="fasilitas[]" value="{{ $fasilitasItem->id }}" {{ in_array($fasilitasItem->id, $selectedFasilitas) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500" />
                    {{ $fasilitasItem->nama_fasilitas }}
                </label>
            @endforeach
        </div>
        @error('fasilitas')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>
</div>