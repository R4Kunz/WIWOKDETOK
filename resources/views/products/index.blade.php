<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5"> <a href="{{ route('products.create') }}" class="btn btn-success mb-3">ADD PRODUCT</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>IMAGE</th>
                    <th>TITLE</th>
                    <th>PRICE</th>
                    <th>STOCK</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody> @forelse ($products as $product) <tr>
                    <td><img src="{{ asset('/storage/products/'.$product->image) }}" width="100"></td>
                    <td>{{ $product->title }}</td>
                    <td>{{ "Rp " . number_format($product->price,2,',','.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td> <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">EDIT</a> </td>
                </tr> @empty <tr>
                    <td colspan="5">Data Products belum ada.</td>
                </tr> @endforelse </tbody>
        </table> {{ $products->links() }}
    </div>
</body>

</html>