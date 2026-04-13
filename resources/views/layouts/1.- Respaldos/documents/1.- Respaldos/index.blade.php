@extends('adminlte::page')
@section('title', 'Documentos')
@section('content_header')
<div class="container-fluid">
  <div class="row py-4 d-block d-md-flex align-items-center">
    <div class="col-xs-12 col-md-6">
      <h1 class="display-3 m-0 mb-2 p-0"><strong>Documentos</strong></h1>  
      {{-- <h3 >Total Pendientes :&nbsp;$&nbsp;&nbsp;{{ number_format($totalPendientes,0,',','.') }}</h3>
      <h3 >Total Morosidad  :&nbsp;$&nbsp;&nbsp;{{ number_format($totalMorosidad,0,',','.') }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(* Sin montos de convenios pendientes)</h3>   --}}    
    </div>
      <div class="col-xs-12 col-md-6 text-right">     
       {{-- <a href={{route('prints')}} class="btn btn-primary">Descargar Avisos Pendientes</a> --}}
      {{--  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#download">Descargar Avisos de Cobro</button> --}}
{{--  <form action="{{ route('createPdfs') }}" method="GET" role='form'>
        <button type="submit" class="btn btn-primary">Descargar</button>
     </form> --}}
    </div>
  </div>    
</div> 
<hr>



@stop
@section('content')
@include('layouts._validation-errors') 
@include('flash::message')

<div class="container-fluid">
  <div class="row">
    <div class="col-xs-12">
      <div class="table-responsive">
       {{--  <table class="table table-hover w-100" id="documents"> --}}
            <table class="table table-hover  table-bordered" cellspacing="0" id="documents">  
          <thead>
            <tr>
                {{-- <th>TipoDocumento</th>  --}}
                <th>Nº Doc</th>
                <th>Tipo Documento</th>
                <th>Cliente</th>
                <th>Medidor</th>
                <th>Emision</th>
               {{--  <th>Consumo</th> --}}
                <th>Monto</th>
                <th>saldo</th>
                <th>Abono</th>
             {{--    <th>Lectura Anterior</th>
                <th>Lectura Actual</th> --}}
                <th>Consumo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{------------------------MODAL--------------------------- --}}


<div class="modal fade" id="download" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
   {{-- <form action="{{ route('prints') }}" method="GET" role='form'> --}}
     <form action="{{ route('createPdfs') }}" method="GET" role='form'>
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h2 d-inline-block m-0 p-0" id="exampleModalLongTitle">Descargar aviso De Cobro</h2>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
       {{--    <h3 class="h2 mt-2 mb-4 p-0">Documento Nº {{ $document->id }}</h3> --}}
          
          {{--   <input type="hidden" class="form-control" name="document_id" id="{{ $document->id }}" value="{{ $document->id }}" > --}}


        <div class="form-group">
        <?php
        $meses = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
        ?>
        <label for="">Mes de Consumo</label><br>
        <select class="custom-select form-control" name="mes_cobro" size="1" id="mes_cobro" >
          <option value= {{ $meses[date('n')-1] }} selected>{{ $meses[date('n')-1] }}</option>
          @foreach($meses as $mes)
          <option value= {{$mes}}>{{ $mes }}</option>
          @endforeach
        </select>
      </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Descargar</button>
            </div>
         
        </div>
      </div>
    </div>
  </form>
  </div>


@stop
@section('css')
{{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop
@section('js')
<script>
  $(document).ready(function()
  {
    $.fn.dataTable.ext.errMode = 'throw';
    $('#documents').DataTable
    (
      {
        language: {
        "decimal": "",
        "emptyTable": "No hay información",
        "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
        "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
        "infoFiltered": "(Filtrado de _MAX_ total entradas)",
        "infoPostFix": "",
        "thousands": ",",
        "lengthMenu": "Mostrar _MENU_ Entradas",
        "loadingRecords": "Cargando...",
        "processing": "Procesando...",
        "search": "Buscar:",
        "zeroRecords": "Sin resultados encontrados",
        "paginate": {
            "first": "Primero",
            "last": "Ultimo",
            "next": "Siguiente",
            "previous": "Anterior"
        }
    },
        "order": [[0 , "desc" ]],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "TODOS"]],
        "processing": true,
        "serverSide": true,
        "ajax": "{!! route('apiDocuments') !!}",
        "deferRender": true,
        "columns":
            [

             {data:'id'},
             {data:'tipo'},
             {data:'cliente'},
             {data:'numero_medidor'},
             {data:'fecha'},
             // {data:'fecha'},
             {data:'total',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
             {data:'saldo',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
             {data:'abono',render: $.fn.dataTable.render.number( '.','.',0, '$' )},
           

             // {data:'lecturaanterior'},
             // {data:'lecturaactual'},
              {data:'mes_cobro'},

             {data:'estado'},

            {data: 'action', name: 'action', orderable: false, searchable: false},
            ]

      })
  });
</script>

<script type="text/javascript">
  $("#dynamic_select").select2({
    tags: true,
    width: '100%'
  });

  $("#mes_cobro").select2({
    tags: true,
    width: '100%'
  });
</script>
@stop
