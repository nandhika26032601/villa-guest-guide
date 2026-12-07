<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="refresh" content="3;url={{ $redirectUrl }}">

    <title>Connecting to Wi-Fi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f6ef;
            font-family: Arial, sans-serif;
            color: #304d39;
        }

        .connection-card {
            text-align: center;
            padding: 32px;
            max-width: 420px;
        }

        .spinner {
            width: 55px;
            height: 55px;
            border: 4px solid #dce4da;
            border-top-color: #41604b;
            border-radius: 50%;
            margin: 30px auto;
            animation: spin 1s linear infinite;
        }

        p {
            color: #657569;
            line-height: 1.6;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>

    <!-- Aruba authentication acknowledgement -->
    <div hidden>{{ $acknowledgement }}</div>

    <div class="connection-card">

        <small>Q R E S I D E N C E</small>

        <div class="spinner"></div>

        <h2>Connecting you...</h2>

        <p>
            Please wait while we prepare
            your internet connection.
        </p>

        <small>
            Redirecting to Villa Guest Guide automatically.
        </small>

        <p>
            <a href="{{ $redirectUrl }}">
                Continue to Guest Guide
            </a>
        </p>

    </div>

    <script>
        setTimeout(function() {

            window.location.replace(
                @json($redirectUrl)
            );

        }, 3000);
    </script>

</body>

</html>
