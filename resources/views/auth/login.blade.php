<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        
        * {
            box-sizing: border-box;
        }

      
        body {
            font-family: 'Arial', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #d39e9e, #ffffff, #8e8eb4);
        }

    
        .box {
            width: 380px;
            padding: 35px 30px;
            background: rgba(227, 227, 238, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.1);
        }

        h3 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            color: #000000;
            letter-spacing: 1px;
        }

        input {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 10px;
            background: rgba(30,30,40,0.8);
            color: #e0e0ff;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        input::placeholder {
            color: #9999ff;
        }

        input:focus {
            border-color: #5a3ce0;
            box-shadow: 0 0 8px rgba(90, 60, 224, 0.7);
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(45deg, #82828f, #8378b3);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(45deg, #0000aa, #3b0a5a);
        }

        .error {
            color: #ff5c5c;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Login</h3>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="post" action="/login">
        @csrf
        <input type="text" name="username" placeholder="Username / NIS" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
