<html>
    <head>
        <title>
            Register
        </title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    </head>
    <body>
        <h1>Registration page</h1>
        <form action="#" method="post" id="register-form">
            @csrf
            <label for="name">Name: </label>
            <input type="text" name="name" id="name" placeholder="Enter your name">
            <br>
            <label for="email">Email: </label>
            <input type="email" name="email" id="email" placeholder="Enter your email">
            <br>
            <label for="password">Password: </label>
            <input type="password" name="password" id="password" placeholder="Enter your password">
            <br>
            <label for="confirm_password">Confirm Password: </label>
            <input type="password" name="password_confirmation" id="confirm_password" placeholder="Confirm your password">
            <br>
            <button type="submit" id="register-btn">Register</button></br>
            <a href="{{ route('login-view') }}">Already have an account? Login here</a>
        </form>
    </body>
    
</html>


<script>
    $(document).ready(function(){
        $('#register-form').submit(function(e){
            e.preventDefault();
            let password = document.getElementById('password').value;
            let confirmPassword = document.getElementById('confirm_password').value;
            if(password !== confirmPassword){
                alert('password and confirm password not match');
                $('#password').val('');
                $('#confirm_password').val('');
                return;
            }
            $.ajax({
                url: "{{ route('register') }}",
                type: "POST",
                dataType: "json",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response){
                    alert(response.message);
                    $('#register-form')[0].reset();
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                    alert("Somthing went wrong");
                }
            })
        })
    })
</script>





{{-- e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: "{{ route('register') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response){
                    alert(response.message);
                    $('#register-form')[0].reset();
                },
                error: function(xhr, status, error){
                    alert("An error occurred: " + error);
                } --}}