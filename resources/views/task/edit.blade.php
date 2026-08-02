@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Edit Data Tugas</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('task.update', $task) }}" method="POST">

                @csrf
                @method('PUT')

                @include('task._form')

            </form>

        </div>

    </div>

@endsection