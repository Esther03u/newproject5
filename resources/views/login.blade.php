<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel</title>
</head>
<body>
    <h1>:: Login ::</h1>
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="color: red; margin-bottom: 10px;">{{ session('error') }}</div>
    @endif
    <form action="/user/login" method="post">
        Username : <input type="text" name="username"><br/>
        Password : <input type="password" name="password"><br/>

        <br/>
        @csrf
        <input type="submit" value="Login">
        <input type="reset" value="Clear">
        <br/><br/>
        <a href="/user/register">Register</a>
    </form>
</body>
</html>