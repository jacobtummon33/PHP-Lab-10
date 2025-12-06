<!DOCTYPE html>
<html>
<head>Login Page</head>
<body>
<h1>Login?</h1>

<form action ="/login" method ="POST" >
@csrf

<input type="text" name="name" placeholder="name" required>
<br>
<input type="password" name="password" placeholder="password" required>
<br>
<button type="submit">Login</button>
</form>

<p><a href="/register">Register Here</a></p>

</body>
</html>