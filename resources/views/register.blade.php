<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>:: Register ::</h1>
    @if(session('error'))
        <div style="color: red; margin-bottom: 10px;">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif
    <form action="/user/register" method="post">
        @csrf
        Username : <input type="text" name="username" required><br/>
        Password : <input type="password" name="password" required><br/>
        Confirm Password : <input type="password" name="confirm_password" required><br/>
        First Name : <input type="text" name="firstname" required><br/>
        Last Name : <input type="text" name="lastname" required><br/>

        <input type="submit" value="Register">
        <input type="reset" value="Clear">
    </form>
    <br/>
    <a href="/user">Back to Login</a>
</body>
</html>
