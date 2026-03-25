<!DOCTYPE html>
<html>
    <head>
       <title>
            Add Product
        </title>
    </head>
<body>
   
    <form action="#" method="POST" enctype="multipart/form-data" id="edit_product_form">
        @csrf
        <h2>Edit Product</h2>
        <p><label>Product Name: <input type="text" name="name" value="{{ ($product->name) }}" required></label></p>
        <p><label>Price ($): <input type="number" name="price" value="{{ ($product->price) }}" step="0.01" min="0" required></label></p>
        <p><label>Description: <textarea name="description">{{ ($product->description) }}</textarea></label></p>
        <p><label>Stock: <input type="text" name="stock" value="{{ ($product->stock) }}" required></label></p>
        <p>Color: 
            </label>    <input type="checkbox" name="colors[]" @if(in_array('red', $product->colors ?? [])) checked
                
            @endif value="red"> Red</label>
            </label>    <input type="checkbox" name="colors[]" @if(in_array('blue', $product->colors ?? [])) checked
                
            @endif value="blue"> Blue</label>
            </label>    <input type="checkbox" name="colors[]" @if(in_array('yellow', $product->colors ?? [])) checked
                
            @endif value="yellow"> Yellow</label>
            </label>    <input type="checkbox" name="colors[]" @if(in_array('black', $product->colors ?? [])) checked
                
            @endif value="black"> Black</label>
    
        <p><label>Image: <input type="file" name="image" accept="image/*">
            <img src="{{ asset('storage/' .$product->image) }}" alt="not found"></img>
            </label></p>
        <button type="submit">Edit Product</button>
    </form>

</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#edit_product_form').submit(function(e){
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('update-product', $product->id) }}",
                method: "POST",
                data: formData,
                // _token: "{{csrf_token()}}",
                processData: false,
                contentType: false,
                success: function(response)
                {
                    if(response.status == 'success'){
                        alert(response.message);
                        $('#edit_product_form')[0].reset();
                        window.location.href = "{{ route('dashboard') }}";
                    }
                },
                error: function(xhr)
                {
                    alert('not found');
                }
            })
        })
    })
</script>