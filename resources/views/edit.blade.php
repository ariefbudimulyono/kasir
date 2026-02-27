@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Chatbot</h3>

    <form action="{{ route('chatbot.update', $item->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Pertanyaan:</label>
            <input type="text" name="question" class="form-control" value="{{ $item->question }}">
        </div>

        <div class="mb-3">
            <label>Jawaban:</label>
            <textarea name="answer" class="form-control">{{ $item->answer }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
