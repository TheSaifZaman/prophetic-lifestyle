@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-2xl font-bold mb-4">Your Question</h2>
        <p class="mb-6 p-4 bg-gray-100 rounded">{{ $question }}</p>
        
        <h2 class="text-2xl font-bold mb-4">Answer</h2>
        <div class="response-area">
            {!! nl2br(e($response)) !!}
        </div>
        
        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn">Ask Another Question</a>
        </div>
    </div>
@endsection
