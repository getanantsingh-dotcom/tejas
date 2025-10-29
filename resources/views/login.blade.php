<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Tejas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Nunito', sans-serif;
        position: relative;
        overflow-x: hidden;
    }

    /* Preloader Styles */
    #preloader {
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background: #111;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader {
        width: 80px;
        height: 80px;
        border: 8px solid #f3f3f3;
        border-top: 8px solid #ff0057;
        border-right: 8px solid #00ff99;
        border-bottom: 8px solid #00bfff;
        border-left: 8px solid #fffd00;
        border-radius: 50%;
        animation: spin 1.5s linear infinite, colorShift 3s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg);}
        100% { transform: rotate(360deg);}
    }

    @keyframes colorShift {
        0% { border-color: #ff0057 #00ff99 #00bfff #fffd00; }
        25% { border-color: #00ff99 #00bfff #fffd00 #ff0057; }
        50% { border-color: #00bfff #fffd00 #ff0057 #00ff99; }
        75% { border-color: #fffd00 #ff0057 #00ff99 #00bfff; }
        100% { border-color: #ff0057 #00ff99 #00bfff #fffd00; }
    }

    /* Login Card */
    .login-card {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.5);
        width: 100%;
        max-width: 400px;
        text-align: center;
        color: #fff;
        position: relative;
        z-index: 1;
        animation: fadeIn 1s ease forwards;
    }

    .login-card h2 {
        margin-bottom: 25px;
        font-weight: 700;
        text-shadow: 1px 1px 8px rgba(0,0,0,0.5);
    }

    .btn-animated {
        background: linear-gradient(45deg, #ff0057, #fffd00, #00ff99, #00bfff);
        background-size: 400% 400%;
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: bold;
        transition: all 0.5s ease;
        animation: gradientBG 6s linear infinite;
        margin-top: 10px;
    }

    .btn-animated:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    }

    @keyframes gradientBG {
        0%{background-position:0% 50%}
        50%{background-position:100% 50%}
        100%{background-position:0% 50%}
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(30px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>

<!-- Preloader -->
<div id="preloader">
    <div class="loader"></div>
</div>

<div class="login-card">
    <h2>Login</h2>
    <a href="{{ url('/') }}" class="btn btn-danger mb-3">Home</a>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3 text-start">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-animated w-100">Login</button>
    </form>
</div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Preloader fade out
    $(window).on('load', function(){
        $('#preloader').fadeOut('slow');
    });
</script>
</body>
</html>
