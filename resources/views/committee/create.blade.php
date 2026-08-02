@extends('layouts.app')

@section('title', 'Tambah Panitia')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Tambah Data Panitia</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('committee.store') }}" method="POST">

                @csrf

                @include('committee._form')

            </form>

        </div>

    </div>

@endsection