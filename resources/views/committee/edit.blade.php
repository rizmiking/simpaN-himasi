@extends('layouts.app')

@section('title', 'Edit Panitia')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Edit Data Panitia</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('committee.update', $committee) }}" method="POST">

                @csrf
                @method('PUT')

                @include('committee._form')

            </form>

        </div>

    </div>

@endsection