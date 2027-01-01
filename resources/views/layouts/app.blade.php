<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookShelf')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #252b36;
        }

        nav {
            background: #252b36;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: #3949ab;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-danger {
            background: #d64545;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 16px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        label {
            font-weight: bold;
        }

        .success {
            background: #d9f5df;
            padding: 12px;
            border-radius: 6px;
        }

        .error {
            color: #c62828;
            font-size: 14px;
        }

        .muted {
            color: #777;
        }

        @media(max-width: 600px) {
            nav {
                padding: 16px 5%;
                flex-wrap: wrap;
                gap: 12px;
            }

            nav a {
                margin-left: 8px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <strong>📚 BookShelf</strong>

        <div>
            @auth
            <span>{{ Auth::user()->name }}</span>
            <a href="{{ route('books.index') }}">My Books</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
            @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>


    <main class="container">
        @if(session('success'))
        <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>

</html>