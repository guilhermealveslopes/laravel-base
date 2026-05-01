@extends('layouts.admin')

@section('title', 'Editar usuário')

@section('content')
<div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 max-w-2xl">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @method('PUT')
        @include('admin.users._form')
    </form>
</div>
@endsection
