<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel</title>
</head>
<body>
    <h1>:: Home ::</h1>
    <p>Welcome {{ session('username') }}</p>

    <a href="/user/change-password">Change Password</a> |
    <a href="/user/logout">Logout</a>
</body>
</html>