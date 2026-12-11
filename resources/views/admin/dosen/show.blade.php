@extends('layouts.app')
@section('title','Detail Dosen')
@section('content')
<div class="page-head"><h1>{{ $item->nama }}</h1>
@can('manage-academics')<x-button :href="route('admin.dosen.edit',$item)">Edit dosen dan relasi</x-button>
@endcan
</div><x-panel><p>NIDN: {{ $item->nidn }}</p><p>Email: {{ $item->email }}</p><p>Program studi: {{ $item->programStudi?->nama }}</p><p>Telepon: {{ $item->profil?->telepon ?? '—' }}</p><p>Alamat: {{ $item->profil?->alamat ?? '—' }}</p>@if($item->profil)
@can('manage-academics')<form method="POST" action="{{ route('admin.dosen.profil.destroy',$item) }}" onsubmit="return confirm('Hapus profil tambahan dosen?')">@csrf @method('DELETE')<button class="btn danger">Hapus profil saja</button></form>
@endcan
@endif</x-panel>
<x-panel><x-slot:header><h2>Keahlian</h2></x-slot:header><table><thead><tr><th>Nama</th><th>Level</th><th>Tahun mulai</th></tr></thead><tbody>@forelse($item->keahlians as $k)<tr><td>{{ $k->nama }}</td><td>{{ $k->pivot->level }}</td><td>{{ $k->pivot->tahun_mulai }}</td></tr>@empty<tr><td colspan="3">Belum ada keahlian.</td></tr>@endforelse</tbody></table></x-panel><div class="actions"><x-button variant="secondary" :href="route('admin.dosen.index')">Kembali</x-button>
@can('manage-academics')<form method="POST" action="{{ route('admin.dosen.destroy',$item) }}" onsubmit="return confirm('Hapus dosen, profil dan hubungan keahliannya?')">@csrf @method('DELETE')<button class="btn danger">Hapus dosen</button></form>
@endcan
</div>
@endsection
