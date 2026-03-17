<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
</head>
<body>
    <h1>:: Change Password ::</h1>
    @if(session('error'))
        <div style="color: red; margin-bottom: 10px;">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif
    <form action="/user/change-password" method="post">
        @csrf
        Old Password : <input type="password" name="old_password" required><br/>
        New Password : <input type="password" name="new_password" required><br/>
        Confirm Password : <input type="password" name="confirm_password" required><br/>

        <input type="submit" value="Change Password">
        <input type="reset" value="Clear">
    </form>
    <br/>
    <a href="/user/home">Back to Home</a>
</body>
</html>
