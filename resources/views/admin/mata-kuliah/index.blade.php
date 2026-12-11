@extends('layouts.admin')
@section('title', 'Mata Kuliah')
@section('content')
<div class="page-head"><div><p class="eyebrow">MASTER DATA</p><h1>Mata Kuliah</h1><p class="muted">{{ $items->total() }} data{{ $q !== '' ? ' cocok dengan pencarian' : ' tersimpan' }}</p></div>
@can('manage-academics')<a class="btn" href="{{ route('admin.mata-kuliah.create') }}">+ Tambah Mata Kuliah</a>
@endcan
</div><section class="card"><form class="search" method="GET" action="{{ route('admin.mata-kuliah.index') }}"><label for="q">Cari kode atau nama</label><input id="q" name="q" value="{{ $q }}" maxlength="100" placeholder="Ketik pencarian..."><button class="btn">Cari</button><a href="{{ route('admin.mata-kuliah.index') }}">Reset</a></form><div class="table-wrap"><table><thead><tr><th>Kode mata kuliah</th><th>Nama mata kuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr></thead><tbody>@forelse($items as $item)<tr><td>{{ $item->kode }}</td><td>{{ $item->nama }}</td><td>{{ $item->sks }}</td><td>{{ $item->semester }}</td><td><div class="actions"><a href="{{ route('admin.mata-kuliah.show', $item) }}">Detail</a>
@can('manage-academics')<a href="{{ route('admin.mata-kuliah.edit', $item) }}">Edit</a>
@endcan

@can('manage-academics')<form method="POST" action="{{ route('admin.mata-kuliah.destroy', $item) }}" onsubmit="return confirm('Hapus data ini? Data yang dihapus tidak dapat dikembalikan.')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
@endcan
</div></td></tr>@empty<tr><td colspan="6" class="empty">Belum ada data{{ $q !== '' ? ' yang sesuai pencarian' : '' }}.</td></tr>@endforelse</tbody></table></div><div class="pagination"><span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">← Sebelumnya</a>@endif @if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Berikutnya →</a>@endif</div></section>
@endsection