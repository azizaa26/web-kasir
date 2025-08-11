<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Kasir Café</title>
    <style>
        /* Reset dan font */
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #A74C3C, #fceabb);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 320px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: 700;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 2px solid #A74C3Cv;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #A74C3C;
            box-shadow: 0 0 5px #A74C3C;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #A74C3C;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background: #A74C3C;
            color: #333;
        }
        .error-messages {
            background-color: #ffe1e1;
            border: 1px solid #ff8080;
            padding: 12px;
            border-radius: 8px;
            color: #b80000;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        ul {
            margin: 0;
            padding-left: 18px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login Kasir Café</h2>

    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="masukkan email..." />

        <label for="password">Password:</label>
        <input id="password" type="password" name="password" required placeholder="masukkan password..." />

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
