<html>
    <head>
        <title>
            Login
        </title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    </head>
    <body>
        <h1>Login page</h1>
        <form action="#" method="post" id="login-form">
            @csrf
            <label for="email">Email: </label>
            <input type="email" name="email" id="email" placeholder="Enter your email">
            <br>
            <label for="password">Password: </label>
            <input type="password" name="password" id="password" placeholder="Enter your password">
            <br>
            <button type="submit" id="login-btn">Login</button>
        </form>
    </body>
    
</html>


<script>
    $(document).ready(function(){
        $('#login-form').submit(function(e){
            e.preventDefault();
           
            $.ajax({
                url: "{{ route('login') }}",
                type: "POST",
                dataType: "json",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response){
                    alert(response.message);
                    $('#login-form')[0].reset();
                    if(response.status === "success"){ 
                        window.location.href = "/dashboard";
                    }
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                    alert("Somthing went wrong");
                }
            })
        })
    })
</script>