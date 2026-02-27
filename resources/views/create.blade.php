@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Chatbot Response</h3>

    <form action="{{ route('chatbot.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Pertanyaan:</label>
            <input type="text" name="question" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jawaban:</label>
            <textarea name="answer" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
