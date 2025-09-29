@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 class="text-2xl font-bold mb-6">Your Prophetic Daily Routine</h2>
        
        <div class="response-area">
            {!! nl2br(e($routine)) !!}
        </div>
        
        <div class="mt-6">
            <a href="{{ route('home') }}" class="btn">Back to Home</a>
        </div>
    </div>
@endsection
