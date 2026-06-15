<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Sistem Kursus Privat</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    overflow:hidden;
}

/* Background */

.bg-circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
}

.circle1{
    width:300px;
    height:300px;
    top:-100px;
    left:-100px;
}

.circle2{
    width:400px;
    height:400px;
    bottom:-150px;
    right:-150px;
}

.circle3{
    width:180px;
    height:180px;
    top:15%;
    right:15%;
}

/* Login Box */

.login-container{
    width:420px;
    background:white;
    border-radius:25px;
    padding:40px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
    position:relative;
    z-index:10;
}

.logo{
    text-align:center;
    margin-bottom:30px;
}

.logo i{
    font-size:70px;
    color:#4f46e5;
    margin-bottom:10px;
}

.logo h1{
    color:#1e293b;
    font-size:28px;
}

.logo p{
    color:#64748b;
    margin-top:5px;
}

/* Alert */

.alert{
    background:#fee2e2;
    color:#dc2626;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

/* Form */

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    color:#334155;
    font-weight:600;
}

.input-box{
    position:relative;
}

.input-box i{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#64748b;
}

.input-box input{
    width:100%;
    padding:14px 15px 14px 45px;
    border:1px solid #cbd5e1;
    border-radius:12px;
    outline:none;
    transition:.3s;
}

.input-box input:focus{
    border-color:#4f46e5;
    box-shadow:0 0 10px rgba(79,70,229,.2);
}

/* Button */

.btn-login{
    width:100%;
    border:none;
    padding:14px;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-3px);
}

/* Footer */

.footer{
    text-align:center;
    margin-top:20px;
    color:#64748b;
    font-size:14px;
}

/* Responsive */

@media(max-width:500px){

.login-container{
    width:90%;
    padding:30px;
}

.logo h1{
    font-size:24px;
}

}

</style>
</head>
<body>

<div class="bg-circle circle1"></div>
<div class="bg-circle circle2"></div>
<div class="bg-circle circle3"></div>

<div class="login-container">

    <div class="logo">
        <i class="fas fa-graduation-cap"></i>
        <h1>Kursus Privat</h1>
        <p>Sistem Pengelolaan Kursus Privat</p>
    </div>

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan Email"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-box">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan Password"
                    required>
            </div>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i>
            Login
        </button>

    </form>

    <div class="footer">
        © 2026 Sistem Pengelolaan Kursus Privat
    </div>

</div>

</body>
</html>