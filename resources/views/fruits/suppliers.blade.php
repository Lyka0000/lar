<!DOCTYPE html>
<html>
<head>
    <title>Suppliers</title>
</head>
<body>
    <h1>Suppliers & Fruits</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>Supplier Name</th>
            <th>Phone</th>
            <th>Fruit</th>
        </tr>
        @foreach($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->name }}</td>
            <td>{{ $supplier->phone }}</td>
            <td>{{ $supplier->fruit->name ?? 'N/A' }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
