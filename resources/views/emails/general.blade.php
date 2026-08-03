@component('mail::message')

@foreach($email['ps'] as $p)
    <p> {!! $p !!} </p>
@endforeach

Thanks,<br>
{{ config('app.name') }}
@endcomponent
