<div class="segundo_footer">
    <hr>
    <p class="parrafo_footer" style="text-align: justify; margin-bottom: 0;">
        <sup>1</sup>Hoy – {{ $remito->getNombreSubGerenciaByFecha($remito->fecha, 0) }}, conforme a lo dispuesto en la
        Ordenanza Municipal N°{{ $remito->getOrdenanzaMunicipalByFecha($remito->fecha) }},
        @if ($remito->getOrdenanzaMunicipalByFecha($remito->fecha) == '015-2023/MPC')
            publicada el 30 de agosto del 2023,
        @else
            &nbsp;
        @endif que aprueba el Manual de Operaciones del Programa del Órgano Desconcentrado del
        Sistema de Servicio de Tránsito, Transporte y Movilidad Urbana y
        Funciones (ROF de la Municipalidad Provincial del Callao), y Decreto de Alcaldía
        N°{{ $remito->getDecretoAlcaldiaByFecha($remito->fecha) }}, @if ($remito->getOrdenanzaMunicipalByFecha($remito->fecha) == '015-2023/MPC')
            publicado el
            30 de agosto del 2023
        @else
            &nbsp;
        @endif que aprueba el Manual de Operaciones del Programa del Órgano Desconcentrado del
        Sistema
        de Servicio de Tránsito, Transporte y Movilidad Urbana.

    </p>
</div>
