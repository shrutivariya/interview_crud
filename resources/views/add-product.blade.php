<!DOCTYPE html>
<html>
    <head>
       <title>
            Add Product
        </title>
    </head>
<body>
   
    <form action="#" method="POST" enctype="multipart/form-data" id="add_product_form">
        @csrf
        <h2>Add New Product</h2>
        <p><label>Product Name: <input type="text" name="name" required></label></p>
        <p><label>Price ($): <input type="number" name="price" step="0.01" min="0" required></label></p>
        <p><label>Description: <textarea name="description"></textarea></label></p>
        <p><label>Stock: <input type="text" name="stock" required></label></p>
        <p>Color: 
            </label>    <input type="checkbox" name="colors[]" value="red" checked> Red</label>
            </label>    <input type="checkbox" name="colors[]" value="blue"> Blue</label>
            </label>    <input type="checkbox" name="colors[]" value="yellow"> Yellow</label>
            </label>    <input type="checkbox" name="colors[]" value="black"> Black</label>
    
        <p><label>Image: <input type="file" name="image" accept="image/*"></label></p>
        <button type="submit">Add Product</button>
    </form>

</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('#add_product_form').submit(function(e){
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('store-product') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response){
                    console.log(response);
                    alert(response.message);
                    $('#add_product_form')[0].reset();
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                    alert("Something went wrong");
                }

            })
        })
    })
</script>
