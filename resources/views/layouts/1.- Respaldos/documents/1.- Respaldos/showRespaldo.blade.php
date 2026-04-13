

@extends('adminlte::page')
@section('title', 'Mostrar | Documentos')

@section('content_header')


<div class="container">

  

 
  <div class="row d-block d-md-flex align-items-center nw_bg-grey">
    <div class="col-xs-12 col-md-6">
      <div class="w-100 py-5 px-5">
        <h1 class="font-weight-bold text-uppercase mb-2 p-0 text-primary">{{ $document->typedocument->name}}</h1>
        <h1 class="display-3 m-0 mb-2 p-0"><strong>Documento Nº {{ $document->id }}</strong></h1>
      </div>
    </div>   
  </div>

  {{-- <div class="row d-block d-md-flex align-items-center nw_bg-grey" style="background-color: #E5E7E9 
   ">  --}}  
   <div class="row" style="background-color: #E5E7E9"> 
    <div class="col-xs-12 col-md-6">
      <div class="w-100 py-5 px-5">       
          <table class="table table-nopadding table-borderless w-auto" id="">
            <tbody>
              <tr>
                <td><b>Cliente</b></td>
                <td>{{ $document->customer->getFullName() }}</td>
              </tr>
              <tr>
                <td><b>Rut</b></td>
                <td>{{ $document->customer->rut }}</td>
              </tr>
              
              <tr>
                <td><b>Giro</b></td>
                <td>{{ $document->customer->giro }}</td>
              </tr>
              <tr>
                @if(empty($document->meter->numero_medidor))
                
                @else
                <td><b>Medidor</b></td>
                <td>{{ $document->meter->numero_medidor }}</td>
                @endif
              </tr>
              <tr>
                <td><b>Total</b></td>
                 <td>$&nbsp;{{ number_format($document->sumaTotal(),0,',','.') }} </td>              
              </tr>
              <tr>
                <td><b>Saldo</b></td>
                <td>$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}</td>  
              </tr>
              <tr>
                <td><b>Abono</b></td>
                <td>$&nbsp;{{ number_format($document->abonos(),0,',','.') }}</td>  
              </tr>            
              
            </tbody>
          </table>
      </div>
    </div>

    <div class="col-xs-12 col-md-6">
      <div class="w-100 py-5 px-5">        
         <table class="table table-nopadding table-borderless w-auto" id="">
            <tbody>                       
              <tr>
                @if (empty($document->reading->lectura))
                @else
                <td><b>L. Anterior</b></td>
                {{-- <td>{{ $document->reading->infoLecturaAnteriorMeterId()->lectura }}</td> --}}
                @endif
              </tr>
              <tr>
                @if (empty($document->reading->lectura))
                @else
                <td><b>L. Actual</b></td>
                <td>{{ $document->reading->lectura}}</td>
                @endif              
              
              </tr>
              <tr>
                @if (empty($document->reading->lectura))
                @else
                  <td><b>(M3) Totales</b></td>
                 {{--  <td>{{ $document->reading->lectura - $document->reading->infoLecturaAnteriorMeterId()->lectura }}</td> --}}
                @endif                 
              </tr>
              <tr>
                @if (empty($document->reading->lectura))
                @else
                  <td><b>Consumo</b></td>
                  <td>{{ $document->reading->mes_cobro }}</td>
                @endif            
              </tr>
              <tr>
                <td><b>Fecha</b></td>
                <td>{{ $document->created_at->format('d-m- Y')}}</td>
              </tr>
              <tr>
                <td><b>Estado</b></td>
                <td><strong>{{ $document->documentstatu->name}}</strong></td>
              </tr>
              <tr>
                @if ($document->documentstatu_id == 1 )
                @else
                <td><b>Deuda Pendiente por Medidor:</b></td>                 
                <td>$&nbsp;{{ number_format($document->meter->deudaTotal(),0,',','.') }}</td>
                @endif
              </tr>              
            </tbody>
          </table>
      </div>
    </div>
   </div> 

    <div class="row d-block d-md-flex align-items-center nw_bg-grey">
      <div class="col-xs-12 col-md-12">
        <div class="w-100 py-5 px-5"> 

          @if ($document->documentstatu->id == 1)          
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Imprimir</a>
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Email</a>         
          @elseif ($document->documentstatu->id == 2)
            <a href="{{route('createPayments',$document->customer_id)}}" class="btn btn-primary" target="_blank">Pagar</a>
            <a href="{{route('createPartialPayments',$document->customer_id)}}" class="btn btn-primary" target="_blank">Abonar</a>            
            <a href="{{route('condonar',$document->id)}}" class="btn btn-primary" target="_blank">Condonar</a>
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#descuento">Ingresar Detalle</button>

            <a href="{{route('print',['document'=>$document->id])}}" class="btn btn-primary" target="_blank">Imprimir</a>
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Email</a> 
             <a href="{{route('destroyDocument',$document->id)}}" name="eliminar" onclick="pregunta()"  class="btn btn-danger" target="_blank">Eliminar</a> 
          @elseif ($document->documentstatu->id  == 3)
            <a href="{{route('createPayments',$document->customer_id)}}" class="btn btn-primary" target="_blank">Pagar</a>
            <a href="{{route('createPartialPayments',$document->customer_id)}}" class="btn btn-primary" target="_blank">Abonar</a>            
            <a href="{{route('condonar',$document->id)}}" class="btn btn-primary" target="_blank">Condonar</a>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#descuento">Ingresar Detalle</button>
            <a href="{{route('print',['document'=>$document->id])}}" class="btn btn-primary" target="_blank">Imprimir</a>
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Email</a> 
             <a href="{{route('destroyDocument',$document->id)}}" class="btn btn-danger" target="_blank">Eliminar</a>
          @elseif ($document->documentstatu->id  == 5)
            <a href="{{route('PaymentsCreate',$document->customer_id)}}" class="btn btn-primary" target="_blank">Pagar</a>
            <a href="{{route('createPartialPayments',$document->customer_id)}}" class="btn btn-primary" target="_blank">Abonar</a>
            <a href="{{route('condonar',$document->id)}}" class="btn btn-primary" target="_blank">Condonar</a>
            <a href="{{route('print',['document'=>$document->id])}}" class="btn btn-primary" target="_blank">Imprimir</a>
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Email</a> 
          @elseif ($document->documentstatu->id  == 4)
            <a href="{{route('print',['document'=>$document->id])}}" class="btn btn-primary" target="_blank">Imprimir</a>
          @elseif ($document->documentstatu->id  == 6)
            <a href="{{route('print',['document'=>$document->id])}}" class="btn btn-primary" target="_blank">Imprimir</a>
            <a href="{{route('print',$document->id)}}" class="btn btn-primary" target="_blank">Email</a> 
          @endif


       
      </div>
    </div>   
  </div>
</div>


 
@stop

@section('content')
<div class="container">
  @include('flash::message')
  @include('layouts._validation-errors')


  <div class="table-responsive">
    <table class="table table-hover" id="document">
      <thead>
          <tr>
            <th>Cantidad</th>
            <th>Detalle</th>
            <th>Valor</th>
            <th>Neto</th>
            <th>Iva</th>
            <th>Total</th>
            <th>@if ($document->documentstatu->id == 1 || $document->documentstatu->id == 6 || $document->documentstatu->id == 4 )
            @else
             Acciones
            @endif
           </th>
          </tr>
      </thead>
      <tbody>      
        @foreach ($document->details as $detail)

        <tr>
           <td>&nbsp;{{ number_format($detail->cantidad,0,',','.') }}</td>
           <td>{{$detail->detalle}}</td> 
           <td>$&nbsp;{{ number_format($detail->valor,0,',','.') }}</td> 
           <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td> 
           <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor)*$detail->service->taxe->porcentaje/100,0,',','.')}}</td> 
           <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor)*($detail->service->taxe->porcentaje/100)+($detail->cantidad*$detail->valor),0,',','.') }}</td> 
           <td>@if ($document->documentstatu->id == 1 || $document->documentstatu->id == 6 || $document->documentstatu->id == 4)
            @else
             <a href="{{ route('destroyDetail',['detail'=>$detail->id]) }}" class="btn btn-danger">Eliminar</a>
            @endif
           </td>   
       
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>


<!-- Modal -->
<div class="modal fade" id="descuento" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h2 d-inline-block m-0 p-0" id="exampleModalLongTitle">Nuevo Detalle</h2>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h3 class="h2 mt-2 mb-4 p-0">Documento Nº {{ $document->id }}</h3>
          <form action="{{ route('storeDetail') }}" method="POST" role='form'>
            {{ csrf_field()}}
            @include('layouts._validation-errors')
            <input type="hidden" class="form-control" name="document_id" id="{{ $document->id }}" value="{{ $document->id }}" placeholder="">

            <div class="form-group">
              <label for="id_monto" class="">Monto</label>
              <input type="text" class="form-control" name="valor" id="id_monto" required>
            </div>

            <div class="form-group">
              <label for="id_cantidad">Cantidad</label>
              <input type="text" class="form-control" name="cantidad" id="id_cantidad" required>
            </div>

            <div class="form-group">
              <label for="id_detalle">Detalle (opcional)</label>
              <input type="text" class="form-control" onkeydown="upperCaseF(this)" id="id_detalle" style="text-transform: uppercase" name="detalle">
            </div>

            <select class="custom-select" name="service_id" size="1" id="dynamic_select">
              <option value="10" selected>DESCUENTO</option>
              <option  selected>Escoger Detalle</option>
              @foreach ($services as $service)
              <option value="{{ $service->id }}">{{ $service->nombre }}</option>
              @endforeach
            </select>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Agregar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

@stop
@section('css')
  <link rel="stylesheet" href="/css/modal2.css">
@stop
@section('js')
<script type="text/javascript">
  function upperCaseF(a){
    setTimeout(function(){
        a.value = a.value.toUpperCase();
    }, 1);
  }
</script>
<script language="JavaScript">
  function pregunta(){
    if (confirm('¿Estas seguro de realizar el pago')){
   // if (swal('¿Estas seguro de realizar el pago')){
      document.getElementById("eliminar")()
    }
  };
  </script>

@stop