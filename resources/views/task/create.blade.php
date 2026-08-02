@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Tambah Data Tugas</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('task.store') }}" method="POST">

                @csrf

                @include('task._form')

            </form>

        </div>

    </div>

@endsection