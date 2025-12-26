<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->name }} - {{ __('lang.client') }}</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .print-button {
                display: none;
            }
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-header img {
            max-width: 150px;
            margin-bottom: 20px;
        }

        .profile-details {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .profile-photo img {
            max-width: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        .print-button {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>

<body dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="container mt-5">
        <div class="profile-header">
            <img src="{{ asset('logo.png') }}" alt="Company Logo">
            <h1>SSA</h1>
        </div>
        <div class="row profile-details">
            <div class="col-md-4 profile-photo text-center">
                <img src="{{ $client->image }}" alt="{{ $client->name }}">
            </div>
            <div class="col-md-8">
                <h2>{{ __('lang.client') }}</h2>
                <p><strong>{{ __('lang.name') }}:</strong> {{ $client->name }}</p>
                <p><strong> {{ __('lang.job_title') }}:</strong> {{ $client->job_title }}</p>
                <p><strong>{{ __('lang.main_id') }}:</strong> {{ $client->main_id }}</p>
                <p><strong>{{ __('lang.email') }}:</strong> {{ $client->email }}</p>
                <p><strong>{{ __('lang.phone') }}:</strong> {{ $client->phone }}</p>
                <p><strong>{{ __('lang.code') }}:</strong> {{ $client->code }}</p>
                <p><strong>{{ __('lang.first_password') }}:</strong> SSA@2024</p>
            </div>
        </div>
        <div class="print-button">
            <button class="btn btn-primary" onclick="window.print()">{{ __('lang.print') }}</button>
        </div>
    </div>
</body>

</html>
