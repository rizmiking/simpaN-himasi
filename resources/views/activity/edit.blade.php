@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Edit Kegiatan</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('activity.update', $activity) }}" method="POST">

                @csrf

                @method('PUT')

                @include('activity._form')

            </form>

        </div>

    </div>

@endsection