<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $member->user?->name }} — CV</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', 'Segoe UI', Arial, Helvetica, sans-serif; color: #1e293b; background: #eef2f7; font-size: 13px; line-height: 1.6; }
        .page { max-width: 820px; margin: 0 auto; background: #ffffff; }
        @media print { body { background: #fff; } .no-print { display: none !important; } .page { box-shadow: none; } }

        /* ---------- Header ---------- */
        .hero { background-color: #1e1b4b; color: #ffffff; padding: 40px 48px 34px; }
        .hero td { vertical-align: top; }
        .hero h1 { font-size: 28px; letter-spacing: -0.5px; color: #ffffff; }
        .hero .headline { color: #a5b4fc; font-weight: 600; margin-top: 3px; font-size: 14px; }
        .hero .contact { margin-top: 12px; font-size: 11.5px; color: #c7d2fe; }
        .hero .contact span { display: inline-block; margin-right: 16px; white-space: nowrap; }
        .hero .badge-cell { text-align: right; width: 150px; }
        .badge { display: inline-block; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.25); border-radius: 999px; padding: 4px 14px; font-size: 10.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: #e0e7ff; }

        /* ---------- Body ---------- */
        .body { padding: 32px 48px 44px; }
        .section { margin-bottom: 26px; }
        .section h2 {
            font-size: 11.5px; text-transform: uppercase; letter-spacing: 2px; color: #4f46e5;
            border-bottom: 2px solid #e0e7ff; padding-bottom: 5px; margin-bottom: 14px;
        }
        .bio { color: #475569; font-size: 13px; }

        /* ---------- Items (experience / education / certs) ---------- */
        .item { margin-bottom: 15px; }
        .item:last-child { margin-bottom: 0; }
        .item table { width: 100%; border-collapse: collapse; }
        .item .left { padding-right: 16px; }
        .item-title { font-weight: 700; font-size: 14px; color: #0f172a; }
        .item-sub { color: #4f46e5; font-weight: 600; font-size: 12.5px; margin-top: 1px; }
        .item-meta { color: #64748b; font-size: 11.5px; white-space: nowrap; text-align: right; vertical-align: top; }
        .item-desc { color: #475569; margin-top: 4px; font-size: 12.5px; }
        .item-desc li { margin-left: 16px; margin-bottom: 2px; }

        /* ---------- Skills ---------- */
        .skills-table { width: 100%; border-collapse: collapse; }
        .skills-table td { padding: 3px 6px 3px 0; width: 25%; }
        .skill { display: inline-block; background: #eef2ff; color: #4338ca; border: 1px solid #e0e7ff; border-radius: 999px; padding: 3px 12px; font-size: 11.5px; font-weight: 600; }

        /* ---------- Links ---------- */
        .links a { color: #4f46e5; text-decoration: none; font-weight: 600; }
        .links span { color: #94a3b8; margin: 0 6px; }

        /* ---------- Toolbar (screen only) ---------- */
        .toolbar { max-width: 820px; margin: 20px auto; display: table; width: 100%; }
        .toolbar .left, .toolbar .right { display: table-cell; vertical-align: middle; }
        .toolbar .right { text-align: right; }
        .toolbar a, .toolbar button { display: inline-block; background: #4f46e5; color: #ffffff; border: 0; padding: 10px 22px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: none; margin-left: 8px; }
        .toolbar .ghost { background: transparent; color: #4f46e5; border: 1px solid #c7d2fe; }
    </style>
</head>
<body>
    <div class="page">
        <div class="hero">
            <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td>
                        <h1>{{ $member->user?->name }}</h1>
                        @if ($member->headline)<div class="headline">{{ $member->headline }}</div>@endif
                        <div class="contact">
                            @if ($member->user?->email)<span>&#9993; {{ $member->user->email }}</span>@endif
                            @if ($member->phone)<span>&#9742; {{ $member->phone }}</span>@endif
                            @if ($member->location)<span>&#128205; {{ $member->location }}</span>@endif
                            @if ($member->company)<span>&#127970; {{ $member->company }}</span>@endif
                        </div>
                    </td>
                    <td class="badge-cell"><span class="badge">MykaelTech CV</span></td>
                </tr>
            </table>
        </div>

        <div class="body">
            @if ($member->bio)
                <div class="section">
                    <h2>Profile</h2>
                    <p class="bio">{{ $member->bio }}</p>
                </div>
            @endif

            @if ($member->experiences->isNotEmpty())
                <div class="section">
                    <h2>Experience</h2>
                    @foreach ($member->experiences as $exp)
                        <div class="item">
                            <table cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="left">
                                        <div class="item-title">{{ $exp->position }}</div>
                                        <div class="item-sub">{{ $exp->company }}</div>
                                    </td>
                                    <td class="item-meta" style="width:110px;">
                                        @if ($exp->start_date){{ optional($exp->start_date)->format('M Y') }}@endif
                                        @if ($exp->start_date && ($exp->end_date || $exp->is_current)) &ndash; @endif
                                        @if ($exp->is_current) Present @elseif($exp->end_date) {{ optional($exp->end_date)->format('M Y') }} @endif
                                    </td>
                                </tr>
                            </table>
                            @if ($exp->description)
                                <div class="item-desc">{!! nl2br(e($exp->description)) !!}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($member->educations->isNotEmpty())
                <div class="section">
                    <h2>Education</h2>
                    @foreach ($member->educations as $edu)
                        <div class="item">
                            <table cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="left">
                                        <div class="item-title">{{ $edu->degree }}@if($edu->field) &mdash; {{ $edu->field }}@endif</div>
                                        <div class="item-sub">{{ $edu->institution }}</div>
                                    </td>
                                    <td class="item-meta" style="width:110px;">
                                        @if ($edu->start_year || $edu->is_current || $edu->end_year)
                                            {{ $edu->start_year ?? '' }}@if($edu->start_year && ($edu->end_year || $edu->is_current)) &ndash; @endif{{ $edu->is_current ? 'Present' : ($edu->end_year ?? '') }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @if ($edu->description)
                                <div class="item-desc">{!! nl2br(e($edu->description)) !!}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($member->certifications->isNotEmpty())
                <div class="section">
                    <h2>Certifications</h2>
                    @foreach ($member->certifications as $cert)
                        <div class="item">
                            <table cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="left">
                                        <div class="item-title">{{ $cert->name }}</div>
                                        @if ($cert->issuer)<div class="item-sub">{{ $cert->issuer }}</div>@endif
                                        @if ($cert->credential_url)<div class="item-desc"><a href="{{ $cert->credential_url }}" style="color:#4f46e5;">Verify credential &#8599;</a></div>@endif
                                    </td>
                                    <td class="item-meta" style="width:110px;">@if($cert->issue_date){{ optional($cert->issue_date)->format('M Y') }}@endif</td>
                                </tr>
                            </table>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($member->skills)
                <div class="section">
                    <h2>Skills</h2>
                    <table class="skills-table" cellpadding="0" cellspacing="0">
                        @foreach (collect($member->skills)->chunk(4) as $row)
                            <tr>
                                @foreach ($row as $skill)
                                    <td><span class="skill">{{ $skill }}</span></td>
                                @endforeach
                                @for ($i = $row->count(); $i < 4; $i++)<td></td>@endfor
                            </tr>
                        @endforeach
                    </table>
                </div>
            @endif

            @if ($member->linkedin_url || $member->github_url || $member->twitter_url || $member->website_url)
                <div class="section">
                    <h2>Links</h2>
                    <p class="links">
                        @if ($member->linkedin_url)<a href="{{ $member->linkedin_url }}">LinkedIn</a><span>|</span>@endif
                        @if ($member->github_url)<a href="{{ $member->github_url }}">GitHub</a><span>|</span>@endif
                        @if ($member->twitter_url)<a href="{{ $member->twitter_url }}">X / Twitter</a><span>|</span>@endif
                        @if ($member->website_url)<a href="{{ $member->website_url }}">Website</a>@endif
                    </p>
                </div>
            @endif

        </div>
    </div>

    @if (! ($printable ?? false))
    <div class="toolbar no-print">
        <div class="left"><a class="ghost" href="{{ url('/') }}">&larr; mykaeltech</a></div>
        <div class="right">
            @auth
                @if (auth()->user()->communityMember?->username === $member->username)
                    <a href="{{ route('dashboard.cv') }}">Edit my CV</a>
                @endif
            @endauth
            <a href="{{ route('cv.download', $member->username) }}">&#11015; Download PDF</a>
            <button onclick="window.print()">&#128424; Print</button>
        </div>
    </div>
    @endif
</body>
</html>
