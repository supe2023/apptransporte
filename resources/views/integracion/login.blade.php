@extends('appWeb')

@section('content')

Cargando...........

@section('scripts')

<script>        
        

    window.onload = function() {

        var username = {!! json_encode($username) !!};
        var password = {!! json_encode($password) !!};
        var baseURL =   document.getElementById('baseURL').value;
                
        let data = {
            username: username,
            password: password
        }
        
        $.ajax({
            url     : `${baseURL}/api/auth/login`,
            data    : data,
            type    : "POST",
            beforeSend: function () {                
            },
            error: function (json, textStatus, errorThrown) {
                alert("Error: " + errorThrown);
            },
            success: function (data) {
                localStorage.setItem('access_token', data.token)

                let params = {
                    username: username,
                    password: password                   
                }

                $.ajax({
                    url     : `${baseURL}/api/auth/user`,
                    data    : params,
                    type    : "POST",
                    beforeSend: function (xhr) {  
                        xhr.setRequestHeader ("Authorization", "Bearer "+ data.token)            
                    },
                    error: function (json, textStatus, errorThrown) {
                        alert("Error: " + errorThrown);
                    },
                    success: function (data) {
                        localStorage.setItem('user', data.name)
                        localStorage.setItem('rol', data.role)
                        window.location.href = baseURL;
                    }		                    
                });
            }		                    
        });
    }
            
</script>
@endsection

@endsection