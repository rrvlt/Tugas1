@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('content')
<div class="page-head"><div><p class="eyebrow">DETAIL RELASIONAL</p><h1>{{ $item->nama }}</h1><p>{{ $item->nim }} · {{ $item->programStudi?->nama }}</p></div><div class="actions">
@can('manage-academics')<x-button :href="route('admin.mahasiswa.edit', array_merge(['mahasiswa'=>$item->id], $period))">Edit mahasiswa, profil & KRS</x-button>
@endcan
<x-button variant="secondary" :href="route('admin.mahasiswa.index')">Kembali</x-button></div></div>
<x-panel><x-slot:header><h2>Data mahasiswa dan profil</h2></x-slot:header><dl class="details"><div><dt>Email</dt><dd>{{ $item->email }}</dd></div><div><dt>Angkatan / status</dt><dd>{{ $item->angkatan }} · <x-badge :status="$item->status" /></dd></div><div><dt>Tempat / tanggal lahir</dt><dd>{{ $item->profil?->tempat_lahir ?? '—' }} / {{ $item->profil?->tanggal_lahir?->format('d-m-Y') ?? '—' }}</dd></div><div><dt>Telepon</dt><dd>{{ $item->profil?->telepon ?? '—' }}</dd></div><div><dt>Alamat</dt><dd>{{ $item->profil?->alamat ?? '—' }}</dd></div></dl>
@if($item->profil)
@can('manage-academics')<form method="POST" action="{{ route('admin.mahasiswa.profil.destroy',$item) }}" onsubmit="return confirm('Hapus profil tambahan? Data mahasiswa dan KRS tetap ada.')">@csrf @method('DELETE')<button class="btn danger">Hapus profil saja</button></form>
@endcan
@endif
</x-panel>
<x-panel><x-slot:header><h2>Kartu Rencana Studi</h2><p class="muted">Total SKS periode ini: <strong>{{ $item->mataKuliahs->sum('sks') }}</strong></p></x-slot:header>
<form method="GET" class="search" action="{{ route('admin.mahasiswa.show',$item) }}"><label for="period-year">Tahun akademik</label><input id="period-year" name="tahun_akademik" value="{{ $period['tahun_akademik'] }}" required><label for="period-term">Semester</label><select id="period-term" name="semester_krs">@foreach(['ganjil','genap'] as $term)<option @selected($period['semester_krs']===$term)>{{ $term }}</option>@endforeach</select><x-button type="submit">Tampilkan</x-button></form>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Mata kuliah</th><th>SKS</th><th>Periode</th><th>Status / tindakan</th></tr></thead><tbody>@forelse($item->mataKuliahs as $mk)<tr><td>{{ $mk->kode }}</td><td>{{ $mk->nama }}</td><td>{{ $mk->sks }}</td><td>{{ $mk->pivot->tahun_akademik }} {{ $mk->pivot->semester }}</td><td><span>{{ $mk->pivot->status }}</span><div class="actions">
@can('manage-academics')<form method="POST" action="{{ route('admin.mahasiswa.krs.pivot',[$item,$mk]) }}">@csrf @method('PATCH')<input type="hidden" name="tahun_akademik" value="{{ $period['tahun_akademik'] }}"><input type="hidden" name="semester_krs" value="{{ $period['semester_krs'] }}"><select name="status" aria-label="Status KRS {{ $mk->kode }}">@foreach(['draft','disetujui'] as $status)<option @selected($mk->pivot->status===$status)>{{ $status }}</option>@endforeach</select><button class="btn secondary">Simpan status</button></form>
@endcan

@can('manage-academics')<form method="POST" action="{{ route('admin.mahasiswa.krs.pivot',[$item,$mk]) }}" onsubmit="return confirm('Lepas mata kuliah dari periode ini?')">@csrf @method('DELETE')<input type="hidden" name="tahun_akademik" value="{{ $period['tahun_akademik'] }}"><input type="hidden" name="semester_krs" value="{{ $period['semester_krs'] }}"><button class="btn danger">Lepas</button></form>
@endcan
</div></td></tr>@empty<tr><td colspan="5"><x-empty-state title="Belum ada KRS pada periode ini" description="Tambahkan mata kuliah atau pilih periode lain." /></td></tr>@endforelse</tbody></table></div>

@can('manage-academics')<form class="search mt-4" method="POST" action="{{ route('admin.mahasiswa.krs.store',$item) }}">@csrf<input type="hidden" name="tahun_akademik" value="{{ $period['tahun_akademik'] }}"><input type="hidden" name="semester_krs" value="{{ $period['semester_krs'] }}"><label for="attach-course">Tambah mata kuliah</label><select id="attach-course" name="mata_kuliah_id" required><option value="">Pilih mata kuliah</option>@foreach($mataKuliahs as $mk)<option value="{{ $mk->id }}">{{ $mk->kode }} — {{ $mk->nama }}</option>@endforeach</select><x-button type="submit">Tambah ke KRS</x-button></form>
@endcan

</x-panel>
@endsection
