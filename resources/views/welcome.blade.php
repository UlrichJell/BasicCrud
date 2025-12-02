<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite('resources/css/app.css')
  <title>Basic CRUD Application</title>
</head>
<body> 
  <x-layout>
    <h1 class="text-3xl font-bold underline">    Hello world!  </h1>
    <br/>
            <a href="{{ route('costumers.index') }}">
                View all Costumers 
            </a>
  </x-layout>
</body>
</html>