<!DOCTYPE html>
<html>
<head>Page1</head>
<body>

@auth 
<h1>Hello, {{ auth()->$user()->name}} </h1>

<form action="/logout" method ="POST">
@csrf
<button type="submit">Logout</button>
</form>

@else
<h2>No auth, return to <a href="/register">registration</a>?</h2>

</body>
</html>