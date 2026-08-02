@extends('layouts.app')

@section('title', 'Upload Dokumen')

@section('content')

    <div class="card shadow-sm">

        <div class="card-header">

            <h4>Upload Dokumen</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @include('document._form')

            </form>

        </div>

    </div>

@endsection