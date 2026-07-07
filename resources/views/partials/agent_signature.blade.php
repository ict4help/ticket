@php
    $user = auth()->user();
@endphp

<hr style="margin:20px 0;border:none;border-top:1px solid #ddd;">

<table cellpadding="0" cellspacing="0" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#333;">
    <tr>
        <td>
            <strong style="font-size:16px;">
                {{ $user->name }}
            </strong>

            @if($user->job_title)
                <br>{{ $user->job_title }}
            @endif

            @if(config('app.name'))
                <br>{{ config('app.name') }}
            @endif

            <br><br>

            @if($user->phone)
                <strong>Phone:</strong> {{ $user->phone }}<br>
            @endif

            @if($user->mobile)
                <strong>Mobile:</strong> {{ $user->mobile }}<br>
            @endif

            <strong>Email:</strong>
            <a href="mailto:{{ $user->email }}">
                {{ $user->email }}
            </a>

            @if(config('app.url'))
                <br>
                <strong>Website:</strong>
                <a href="{{ config('app.url') }}">
                    {{ config('app.url') }}
                </a>
            @endif
        </td>
    </tr>
</table>