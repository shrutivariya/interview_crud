<!DOCTYPE html>
<html>
    <head>
        <style>
            table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            }

            td, th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
            }

            tr:nth-child(even) {
            background-color: #dddddd;
            }
        </style>
    </head>
<body>
    <h1>Welcome to dashboard, {{ $user->name }}</h1>
    <h2>Product Table</h2>
    <div><button><a href="{{ route('logout') }}">Logout</a></button></div>
    @can('create product')<div><button><a href="{{ route('add-product') }}">Add Product</a></button></div>@endcan
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Colors</th>
            @can(['update product', 'delete product'])
                <th>Actions</th>
            @endcan
        </tr>
        @foreach ($products as $product)
        <tr>
            <td> <img src="storage/{{ $product->image }}" alt="not found" height="10%" width="10%" /></td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->description }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>
            <td>
                @foreach ($product->colors as $color)
                    {{ $color . ',' }}
                @endforeach
            </td>
            @can(['update product', 'delete product'])
                <td>
                    <a href="{{ route('edit-product', $product->id)}}">Edit</a>
                &nbsp;&nbsp;
                    <a href="{{ route('delete-product', $product->id) }}">Delete</a>
                </td>
            @endcan
        </tr>
        @endforeach
    </table>

</body>
</html>

<script>
</script>

