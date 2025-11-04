<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Second View file for route testing.</h1>

    <h2>Categories</h2>
    <ul>
        @foreach($categories as $category)
            <li>{{$category->name}}</li> <span>{{$category->description}}</span>
        @endforeach
    </ul>
</body>
</html>