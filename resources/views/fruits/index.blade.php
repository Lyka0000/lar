<!DOCTYPE html>
<html>
<head>
    <title>All Fruits</title>
</head>
<body>
    <h1>Fruits List</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Category</th>
            <th>Supplier</th>
            <th>Phone</th>
        </tr>
        @foreach($fruits as $fruit)
        <tr>
            <td>{{ $fruit->name }}</td>
            <td>{{ $fruit->quantity }}</td>
            <td>{{ $fruit->price }}</td>
            <td>{{ $fruit->category->name }}</td>
            <td>{{ $fruit->supplier->name ?? 'N/A' }}</td>
            <td>{{ $fruit->supplier->phone ?? 'N/A' }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
