@extends('emails.layout')

@section('content')
    <h1 style="font-size:22px;margin:0 0 16px;">You're subscribed ✅</h1>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 16px;">
        Thanks for joining the MykaelTech newsletter, <strong>{{ $email }}</strong>.
    </p>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 24px;">
        We'll send you occasional updates on community events, new learning content,
        and tech highlights. No spam — unsubscribe anytime.
    </p>
    <p style="text-align:center;margin:0 0 8px;">
        <a href="{{ route('home') }}" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:12px 28px;border-radius:10px;">Visit MykaelTech</a>
    </p>
@endsection
