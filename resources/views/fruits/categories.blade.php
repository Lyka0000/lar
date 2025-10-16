<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>
    <h1>Categories & Fruits</h1>
    @foreach($categories as $category)
        <h2>{{ $category->name }}</h2>
        <ul>
            @foreach($category->fruits as $fruit)
                <li>{{ $fruit->name }} (Qty: {{ $fruit->quantity }}, Price: {{ $fruit->price }})</li>
            @endforeach
        </ul>
    @endforeach
</body>
</html>
