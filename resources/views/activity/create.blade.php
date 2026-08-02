@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Tambah Kegiatan</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('activity.store') }}" method="POST">

                @csrf

                @include('activity._form')

            </form>

        </div>

    </div>

@endsection