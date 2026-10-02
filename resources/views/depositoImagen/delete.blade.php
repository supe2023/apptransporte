@extends('appWeb')

@section('content') 

<div class="container">

    @component('components.errors')
        
    @endcomponent     

    <section class="content-header">
        <h1>
            Deposito imagen
            <small>Eliminar</small>
        </h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-user"></i> Deposito imagen</li>
            <li class="breadcrumb-item active">Eliminar</li>
        </ol>
    </section>

    <div class="row">
        <div class="col-12 col-md-6 offset-md-3">
            <div class="alert alert-danger" role="alert">
                Esta seguro de eliminar este registro ?
            </div>

            <img width="100%" src="{{ Storage::disk('depositoImagen')->url($depositoImagen->nombreimagen) }}" alt="">

            <center>

            <div class="d-inline-flex mt-2">
                <form class="mr-1" method="POST" action="{{ route('depositoImagen.destroy',$depositoImagen->itemimagen) }}">
                    @csrf
                    @method('DELETE')
               
                    <button type="submit" class="btn btn-danger btn-sm">Confirmar</button>
                </form>
    
                <a class="btn btn-light btn-sm" href="{{ url('depositoImagenCtc/'.$depositoImagen->id_deposito) }}">Cancelar</a>
            </div>    
            
            </center>
        </div>
        
    </div>     

</div>

@endsection