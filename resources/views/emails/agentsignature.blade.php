----------------------------------------
<div style="font-family: Arial, Helvetica, sans-serif; font-size:14px; color:#333333; line-height:1.5;">
    <p style="margin:0;">
        Regards,
    </p>

    <br>

    <p style="margin:0;">
        <strong>{{ $user->name }}</strong><br>
        Support Agent<br>
        {{ $appSetting->appname }}
    </p>

    <br>

    <p style="margin:0;">
        Email:
        <a href="mailto:{{ $appSetting->appemail }}">{{ $appSetting->appemail }}</a><br>

        @if($appSetting->website)
            Website:
            <a href="{{ $appSetting->website }}">{{ $appSetting->website }}</a>
        @endif
    </p>
</div>
----------------------------------------