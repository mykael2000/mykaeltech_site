@extends('emails.layout')

@section('content')
    <div style="font-size:15px;line-height:1.7;color:#334155;">
        {!! nl2br(e($mailBody)) !!}
    </div>
@endsection
