<!DOCTYPE html>
<html>
<head>Register Page</head>

<h1>Want to register?</h1>

<form action ="/register" method ="POST" >
@csrf
<input type="text" name="email" placeholder="email" required>
<br>
<input type="text" name="name" placeholder="name" required>
<br>
<input type="password" name="password" placeholder="password" required>
<br>
<button type="submit">Login</button>
</form>

<p><a href="/register">Register Here</a></p>

<body>