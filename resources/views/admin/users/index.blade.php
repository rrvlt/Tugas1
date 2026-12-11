@extends('layouts.app')
@section('title','Pengguna')
@section('content')
<div class="page-head"><div><p class="eyebrow">KONTROL AKSES</p><h1>Pengguna</h1><p>Akun dinonaktifkan agar riwayat pengguna tetap tersimpan.</p></div><x-button :href="route('admin.users.create')">Tambah pengguna</x-button></div>
<x-panel><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td><td>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td><td><a href="{{ route('admin.users.edit',$user) }}">Edit akun</a></td></tr>@endforeach</tbody></table></div>{{ $users->links() }}</x-panel>
@endsection
