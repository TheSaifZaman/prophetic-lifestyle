@component('mail::layout')
{{-- Header --}}
@slot('header')
@component('mail::header', ['url' => config('app.url')])
{{ config('app.name') }}
@endcomponent
@endslot

# New Contact Form Submission

You have received a new message from the contact form on {{ config('app.name') }}.

**Name:** {{ $name }}

**Email:** {{ $email }}

**Message:**  
{{ $messageText }}

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
@endcomponent
@endslot
@endcomponent
