<!DOCTYPE html> 
<html>
 <head>
    <meta charset="utf-8">
    <title>Login</title> 
	 <link href="https://fonts.googleapis.com/css?family=Bubblegum+Sans|Nova+Mono|Roboto+Condensed" rel="stylesheet">
	 <link href="https://fonts.googleapis.com/css?family=Parisienne&display=swap" rel="stylesheet">
   <link rel = "stylesheet" href = "{{asset('css/login/login2.css')}}">
 </head>
 <body>
	
	<div class="content">
	<section>
		<div class="register-wrapper">
		<div class="register-block">
		<h3>Login</h3>
			



			<form action="{{route('submit.form')}}" method = "POST">
            @csrf
			<input type="text" placeholder="Enter your username" name = "username"/>
			<input type="password" placeholder="Enter your password" name = "password" />
			<input type="submit" value="Login"/>
			</form>
		</div>
		</div>
	</section>
</div>

@if (session('message'))
    <script>
        alert("{{ session('message') }}");
    </script>
@endif

@if ($errors->any())
    <script>
        alert("{{ implode('\n', $errors->all()) }}");
    </script>
@endif

	<footer>
	<p>@Copyright all rights Reserved</p>
	</footer>
</body>
</html>