<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    p {
        font-family: Arial;
    }
</style>

<body>
    <div style="width:100%">
        <div>
            <p>                                                
                <strong>Mensaje :</strong> La papeleta <strong>{{ $papeleta->NRO_PAPELETA }}</strong> seleccionada no cumple requisitos para ser fraccionada.<strong> {{ $mensaje }} </strong><br>
            </p>
        </div>
    </div>

</body>

</html>