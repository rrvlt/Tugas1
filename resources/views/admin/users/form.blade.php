@extends('layouts.app')
@section('title',$item->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="page-head"><h1>@yield('title')</h1><x-button variant="secondary" :href="route('admin.users.index')">Kembali</x-button></div>
<x-panel><form class="account-form" method="POST" action="{{ $item->exists ? route('admin.users.update',$item) : route('admin.users.store') }}">@csrf @if($item->exists) @method('PUT') @endif
<label for="name">Nama</label><input id="name" name="name" value="{{ old('name',$item->name) }}" required maxlength="255">
<label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email',$item->email) }}" required maxlength="255" autocomplete="off">
<label for="role">Peran</label><select id="role" name="role">@foreach(\App\Models\User::ROLES as $role)<option value="{{ $role }}" @selected(old('role',$item->role ?? 'viewer')===$role)>{{ ucfirst($role) }}</option>@endforeach</select>
<p class="muted">Admin: seluruh data dan akun. Operator: kelola akademik. Viewer: lihat seluruh data akademik.</p>
<label for="is_active">Status akun</label><select id="is_active" name="is_active"><option value="1" @selected(old('is_active',$item->is_active)==1)>Aktif</option><option value="0" @selected(old('is_active',$item->is_active)==0)>Nonaktif</option></select>
<label for="password">{{ $item->exists ? 'Password baru (kosongkan jika tidak diganti)' : 'Password' }}</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="12" maxlength="255" @required(!$item->exists)><p class="muted">Minimal 12 karakter, huruf besar, huruf kecil, dan angka.</p>
<label for="password_confirmation">Konfirmasi password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(!$item->exists)>
<button class="btn" type="submit">Simpan pengguna</button></form></x-panel>
@endsection
