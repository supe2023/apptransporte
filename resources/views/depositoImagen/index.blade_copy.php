@extends('appWeb')

@section('content')

<div class="container">

    <section class="content-header">
        <h3>
            ID internado N°- {{ $iteminternado  }} 
            <small></small>
        </h3>
    </section>

    @component('components.status')

    @endcomponent

    @component('components.errors')

    @endcomponent

    <div class="row">

        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    Registrar imagen
                </div>
                <div class="card-body">

                    <form method="POST" action="{{ route('depositoImagen.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-row">

                            <input type="hidden" class="form-control" name="iteminternado" value="{{ $iteminternado }}">

                            <div class="form-group col-md-3">
                                <label>Tipo imagen</label>
                                <select class="custom-select" name="cod_orden" value="{{ old('cod_orden') }}" required>
                                    <option value="">Seleccione</option>
                                    @foreach ($parametros as $parametro)
                                    <option value="{{ $parametro->itemgrupo }}"
                                        {{ ($parametro->itemgrupo==old('cod_orden'))?'selected':'' }}>
                                        {{ $parametro->itemgrupo .'-'. $parametro->descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Imagen</label>
                                <input type="file" class="form-control" name="imagen" accept="image/*" required>
                            </div>

                            <div class="form-group col-md-1">
                                <label>Acción</label>
                                <button type="submit" class="btn btn-primary btn-sm">Grabar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">

        <div class="col-12">

            <div class="card">
                <div class="card-header">
                    Listado
                </div>
                <div class="card-body">
                    @if(count($imagenes)>0)
                    <table class="table table-sm">
                        <thead>
                            <tr>                                
                                <th scope="col">ID imagen</th>
                                <th scope="col">Tipo imagen</th>
                                <th scope="col">Imagen</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acción</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($imagenes as $key => $item)
                            <tr>                                
                                <td>{{  $item->itemimagen }}</td>                                                           
                                <td> {{ $item->cod_orden }} {{  ($item->parametro)?$item->parametro->descripcion:'' }}</td>
                                <td>
                                    @if(Storage::disk('depositoImagen')->exists($item->nombreimagen))

                                    <a class="btn btn-primary btn-sm mr-1" href="{{ Storage::disk('depositoImagen')->url($item->nombreimagen) }}" target="_blank">
                                    <img src="{{ Storage::disk('depositoImagen')->url($item->nombreimagen) }}"
                                        width="150px" height="100px"></img></a>                               
                                    @else
                                    sin imagen
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ ($item->int_eliminar=='1')?'badge-success':'badge-danger' }}">
                                        {{  ($item->int_eliminar=='1')?'Activo':'Inactivo' }}</span>
                                </td>
                                <td class="d-inline-flex">
                                    <a class="btn btn-danger btn-sm"
                                        href="{{ route('depositoImagen.show',$item->itemimagen) }}">Eliminar</a>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                    @else
                    <div class="alert alert-primary mt-3" role="alert">
                        No hay registros.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@section('scripts')
{{-- <script type="text/javascript">
 window.setTimeout(function() {
        $(".alert").fadeTo(500, 0).slideUp(500, function() {
            $(this).hide();
        });
    }, 3000);
</script> --}}
@endsection
@endsection