<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Welcome to {{ $appName }}</title>
    </head>
    <body style="font-family: Arial, Helvetica, sans-serif; font-size:14px; color:#333; line-height:1.6;">

        <h2>Welcome to {{ $appName }}</h2>

        <p>Hello {{ $user->name }},</p>

        <p>
            A new account has been created for you in <strong>{{ $appName }}</strong>.
        </p>

        <p>
            <strong>Email:</strong><br>
            {{ $user->email }}
        </p>

        <p>
            You can access the customer portal here: <a href="{{ $appUrl }}">{{ $appUrl }}</a>
        </p>

        <hr>

        <h3>First time signing in?</h3>

        <p>
            No password has been set for your account yet.
        </p>

        <p>
            On the login page, click <strong>Forgot Password?</strong>, enter your email address, and follow the instructions in the password reset email to create your password.
        </p>

        <p>
            Once your password is set, you can sign in and access your tickets.
        </p>

        <hr>

        <p>
            If you did not expect this email, you can safely ignore it or contact our support team <a href="{{ $appUrl }}">Contact</a>
        </p>

        <p>
            Kind regards,<br>
            <strong>{{ $appName }}</strong>
        </p>

    </body>
</html>