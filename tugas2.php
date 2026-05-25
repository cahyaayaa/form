<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <style>
        body{
            font-family: Arial;
            background: #f3e8ff;
            display: flek;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box{
            width: 350px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2{
            text-align: center;
            color: #7e57c2;
            margin-bottom: 30px;

        }

        input{
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 2px solid #d1c4e9;
            border-radius: 10px;
            outline: none;
        }

        button{
            width: 100%;
            padding: 12px;
            background: #9575cd;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover{
            background: #7e57c2;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Form Login</h2>
        <form>
            <input type="text" placeholder="Masukkan Username">
            <input type="password" placeholder="Masukkan Password">

            <button type="submit">
                Login
            </button>
        </form>
    </div>
</body>
</html>