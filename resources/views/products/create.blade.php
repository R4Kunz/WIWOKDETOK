<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Add New Products</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body> 
    <div class="container mt-5 mb-5"> 
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"> 
            @csrf 
  
            <div class="form-group mb-3"> 
                <label>IMAGE</label> 
                <input type="file" class="form-control" name="image"> 
                                @error('image') 
                    <div class="alert alert-danger mt-2">{{ $message }}</div> 
                @enderror 
            </div> 
  
            <div class="form-group mb-3"> 
                <label>TITLE</label> 
                <input type="text" class="form-control" name="title" value="{{ old('title') }}"> 
                @error('title') 
                    <div class="alert alert-danger mt-2">{{ $message }}</div> 
                @enderror 
            </div> 
  
            <div class="form-group mb-3"> 
                <label>DESCRIPTION</label> 
                <textarea class="form-control" name="description" rows="5">{{ old('description') }}</textarea> 
                @error('description') 
                    <div class="alert alert-danger mt-2">{{ $message }}</div> 
                @enderror 
            </div> 
  
            <div class="form-group mb-3"> 
                <label>PRICE</label> 
                <input type="number" class="form-control" name="price" value="{{ old('price') }}"> 
            </div> 
  
            <div class="form-group mb-3"> 
                <label>STOCK</label> 
                <input type="number" class="form-control" name="stock" value="{{ old('stock') }}"> 
            </div> 
  
            <button type="submit" class="btn btn-primary">SAVE</button> 
            <button type="reset" class="btn btn-warning">RESET</button> 
        </form> 
    </div> 
</body> 
</html>