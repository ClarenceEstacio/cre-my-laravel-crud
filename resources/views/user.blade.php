@dd(auth()->user());
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>User:  {{$name}}</title>
</head>
<body>
  <p>{{$id}}</p>  
  <h1>Name:  {{$name}}</h1>
  <p>{{$age}}</p>
  <p>{{$email}}</p>
  <h2>{{print_r($data)}}</h2>

  
</body>
</html>




