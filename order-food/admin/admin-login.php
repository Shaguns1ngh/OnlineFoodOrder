<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            font-family: Poppins, Arial, sans-serif;
        }

        body{
            background: url('https://images.unsplash.com/photo-1551218808-94e220e084d2?auto=format&fit=crop&w=1400&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
        }

        h1.title {
            position: absolute;
            top: 20px;
            width: 100%;
            text-align: center;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            text-shadow: 2px 2px 10px #000;
        }

        .login-box{
            position: relative;
            z-index: 10;
            width: 360px;
            background: rgba(255,255,255,0.95);
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 0 18px rgba(0,0,0,0.4);
            text-align: center;
            border: 2px solid #ff4757;
            animation: fadeUp 0.7s ease-in-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2{
            color: #ff4757;
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        input{
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            font-size: 1rem;
            border-radius: 8px;
            border: 1px solid #aaa;
            outline: none;
            transition: 0.3s;
        }

        input:focus{
            border-color: #ff4757;
            box-shadow: 0 0 8px rgba(255,71,87,0.4);
        }

        .btn{
            width: 95%;
            background: #ff4757;
            color: #fff;
            cursor: pointer;
            font-size: 18px;
            border: none;
            margin-top: 10px;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.4s;
        }

        .btn:hover{
            background: #e84118;
            transform: scale(1.05);
        }

        .error{
            color: red;
            font-size: 15px;
            font-weight: bold;
            margin-top: 10px;
        }

    </style>
</head>

<body>

<div class="overlay"></div>

<h1 class="title"> Admin Control Panel</h1>

<div class="login-box">
    <form action="login-check.php" method="POST">
        <h2>Login</h2>

        <input type="text" name="username" placeholder="Admin ID" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="submit" name="login" value="Login" class="btn">

        <?php 
        if(isset($_SESSION['login_error'])){
            echo "<p class='error'>".$_SESSION['login_error']."</p>";
            unset($_SESSION['login_error']);
        }
        ?>
    </form>
</div>

</body>
</html>





