

@extends('adminlte::page')
@section('title', 'Mostrar | Documentos')

@section('content_header')

<div class="container">


  

{{--   <div class="row">
 
    <div class="col-xs-6 col-md-6">
          <div class="w-100 py-5 px-5">
           <h1 class="font-weight-bold text-uppercase mb-2 p-0 text-primary text-left">
            @if ($document->typefolio_id == 11)
              {{ $document->typedocument->name }} 
              <h4 > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nº {{ $document->id }}</h4> 
              @else{{ $document->typefolio->name }} 
              <h4 > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nº {{ $document->folio }}</h4>  
              @endif
            </h1>         
          </div>
  </div> --}}

  {{-- <div class="row d-block d-md-flex align-items-center nw_bg-grey" style="background-color: #E5E7E9 
   ">  --}} 


  {{-- <div class="row  d-block d-md-flex align-items-center nw_bg-grey"style="background-color: #E5E7E9 
   " > 

    <div class="col-xs-12 col-md-6  ">
      <div class="w-100 py-5 px-5">       
          <table class="tam table table-nopadding table-borderless w-auto" id="">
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
                @if (empty($document->customer->giro))
                @else
                <td><b>Giro</b></td>
                <td>{{ $document->customer->giro }}</td>
                @endif
              </tr>
              <tr>
                @if(empty($document->meter->numero_medidor))
                
                @else
                <td><b>Medidor</b></td>
                <td>{{ $document->meter->numero_medidor }}</td>
                @endif
              </tr>

                @if (empty($document->meter->addresses[0]->direccion)) 
                    
                   @else
                    <tr> 
                   
                      <td><b>Direccion</b></td>
                      <td>{{ $document->meter->addresses[0]->direccion }}</td>
                     </tr> 
                    @endif  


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
              @if (is_null($document->reading))
              @else                     
              <tr>                
                <td><b>L. Anterior</b></td>
                <td>{{ $document->reading->objLecturaAnteriorMeterId()->lectura }}</td>           
              </tr>
              <tr>             
                <td><b>L. Actual</b></td>
                <td>{{ $document->reading->lectura}}</td>            
              </tr>
              <tr>               
                  <td><b>(M3) Totales</b></td>
                  <td>{{ $document->reading->lectura - $document->reading->objLecturaAnteriorMeterId()->lectura }}</td>                    
              </tr>
              <tr>              
                  <td><b>Consumo</b></td>
                  <td>{{ $document->reading->mes_cobro }}</td>                         
              </tr>
              @endif
              <tr>
                <td><b>Fecha</b></td>
                <td>{{ $document->created_at->format('d-m- Y')}}</td>
              </tr>
              <tr>
                <td><b>Estado</b></td>
                <td><strong>{{ $document->documentstatu->name}}</strong></td>
              </tr>
              <tr>
                @if ($document->documentstatu_id == 1 || $document->documentstatu_id == 6 || $document->documentstatu_id == 4)
                @else
                <td><b>Saldo(s) anterior:</b></td>                 
                <td>$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}</td>
                @endif
              </tr>              
            </tbody>
          </table>
      </div>
  </div> --}}



{{--     <div class="row ">
      <div class="col-xs-12 col-md-12 ">
        <div class="w-100 py-5 px-5"> 
              @if ($document->documentstatu_id == 1 || $document->documentstatu_id ==4 || $document->documentstatu_id == 6)
              <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary" target="_blank">Imprimir</a>
              
              @elseif ($document->documentstatu_id == 2 || $document->documentstatu_id == 3 || $document->documentstatu_id == 5)
              <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary btn-color" target="_blank">Imprimir</a>
              <a href="{{route('createPayments',['option'=>2,'id'=>$document->meter_id])}}" class="boton2 btn btn-primary btn-color" target="_blank">Pagar</a>
              <a href="{{route('createPartialPayments',['option'=>2,'id'=>$document->meter_id])}}" class="boton2 btn btn-primary btn-color" target="_blank">Abonar</a>            
              <a href="{{route('condonar',$document->id)}}" class="boton2 btn btn-primary btn-color" target="_blank">Condonar</a>
              <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary btn-color" target="_blank">Imprimir</a>
                      @if($document->typedocument_id == 11)
                      <a href="{{route('destroyDocument',$document->id)}}" class="boton2 btn btn-danger" target="_blank">Anular</a>                         
                  @else                          
                      <a data-target="#descuento" data-toggle="modal" class="boton2 btn btn-primary btn-color btn-color" href="#descuento">Ingresar Detalle</a>
                      <a href="{{route('destroyDocument',$document->id)}}" class="boton2 btn btn-danger" target="_blank">Eliminar</a>
                  @endif 
              @endif
        </div>
      </div>   
    </div> --}}

</div>


 
@stop

@section('content')
<div class="container">
    @include('flash::message')
    @include('layouts._validation-errors')



        <div class="row ">
          <div class="col-xs-12 col-md-7  text-left">            
            @if ($document->typefolio_id == 11)
             
              <h4> {{ $document->typedocument->name }}  Nº {{ $document->id }} </h4> 
            @else

              <h4><strong>{{ $document->typefolio->name }} &nbsp;&nbsp;&nbsp;Nº {{ $document->folio }} </strong> </h4> 
            @endif
          </div>
          <div class="col-xs-12 col-md-5  text-right">  
          <h4><strong>{{ $document->documentstatu->name}}</strong></h4>   
          </div> 
        </div>

        <hr>

        <div class="row">
            <div class="col-xs-12 col-md-4">
                <table class="tam table table-nopadding table-borderless w-auto" id="">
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
                        @if (empty($document->customer->giro))
                        @else
                        <td><b>Giro</b></td>
                        <td>{{ $document->customer->giro }}</td>
                        @endif
                        </tr>
                        <tr>
                        @if(empty($document->meter->numero_medidor))

                        @else
                        <td><b>Medidor</b></td>
                        <td>{{ $document->meter->numero_medidor }}</td>
                        @endif
                        </tr>

                        @if (empty($document->meter->addresses[0]->direccion)) 

                        @else
                        <tr> 

                        <td><b>Direccion</b></td>
                        <td>{{ $document->meter->addresses[0]->direccion }}</td>
                        </tr> 
                        @endif 
                         <tr> 

                        <td><b>Email de Facturacion</b></td>
                        <td>{{ $document->meter->addresses[0]->email }}</td>
                        </tr>  
           

                    </tbody>
                </table>
            </div>

            <div class="col-xs-12 col-md-4">
                <table class="table table-nopadding table-borderless w-auto" id="">
                  <tbody>  
                  @if (is_null($document->reading))
                  @else                     
                  <tr>                
                  <td><b>L. Anterior</b></td>
                  <td>{{ $document->reading->objLecturaAnteriorMeterId()->lectura }}</td>           
                  </tr>
                  <tr>             
                  <td><b>L. Actual</b></td>
                  <td>{{ $document->reading->lectura}}</td>            
                  </tr>
                  <tr>               
                  <td><b>(M3) Totales</b></td>
                  <td>{{ $document->reading->lectura - $document->reading->objLecturaAnteriorMeterId()->lectura }}</td>                    
                  </tr>
                  <tr>              
                  <td><b>Consumo</b></td>
                  <td>{{ $document->reading->mes_cobro }}</td>                         
                  </tr>
                  @endif
                  <tr>
                  <td><b>Fecha</b></td>
                  <td>{{ $document->created_at->format('d-m- Y')}}</td>
                  </tr>
                {{--   <tr>
                  <td><b>Estado</b></td>
                  <td><strong>{{ $document->documentstatu->name}}</strong></td>
                  </tr> --}}
                          
                  </tbody>
                </table>
            </div> 

             <div class="col-xs-12 col-md-4">
                <table class="table table-nopadding table-borderless w-auto" id="">
                  <tbody>  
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
                  <tr>
                  @if ($document->documentstatu_id == 1 || $document->documentstatu_id == 6 || $document->documentstatu_id == 4)
                  @else
                  <td><b>Saldo(s) anterior:</b></td>                 
                  <td>$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}</td>
                  @endif
                  </tr>              
                  </tbody>
                </table>
            </div>    
        </div>

        <hr>

        <div class="row">       
       
             
              @if ($document->documentstatu_id == 1 || $document->documentstatu_id ==4 || $document->documentstatu_id == 6 || $document->documentstatu_id == 9 || $document->documentstatu_id == 7)

              @if ($document->documentstatu_id == 1)
                  <a href="{{route('sendEmail',$document->id)}}" class="boton2 btn btn-success " >Enviar @</a>
                  <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary" target="_blank">Imprimir</a>
                  <a href="{{route('cancelPayment',$document->payments[0]->id)}}" class="boton2 btn btn-danger" target="_blank">Anular Pago</a>   
              @else    

                  <a href="{{route('sendEmail',$document->id)}}" class="boton2 btn btn-success " >Enviar @</a>
                  <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary" target="_blank">Imprimir</a>
                  {{--  <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary" target="_blank">Email</a>  --}}  

              @endif         
              @elseif ($document->documentstatu_id == 2 || $document->documentstatu_id == 3 || $document->documentstatu_id == 5)
                  
                  <a href="{{route('createPayments',['option'=>2,'id'=>$document->meter_id])}}" class="boton2 btn btn-primary btn-color">Pagar</a>
                  <a href="{{route('createPartialPayments',['option'=>2,'id'=>$document->meter_id])}}" class="boton2 btn btn-primary btn-color" >Abonar</a>
                  <a href="{{route('condonar',$document->id)}}" class="boton2 btn btn-primary btn-color" >Condonar</a>
                  <a href="{{route('print',$document->id)}}" class="boton2 btn btn-primary btn-color" >Imprimir</a>
                  <a href="{{route('sendEmail',$document->id)}}"class="boton2 btn btn-success " >Enviar @</a>
              @if($document->typedocument_id == 11)
                  <a href="{{route('destroyDocument',$document->id)}}" class="boton2 btn btn-danger" >Anular</a>                         
              @else                          
                  <a data-target="#descuento" data-toggle="modal" class="boton2 btn btn-primary btn-color btn-color" href="#descuento">Ingresar Detalle</a>
                  <a href="{{route('destroyDocument',$document->id)}}" class="boton2 btn btn-danger" >Eliminar</a>
              @endif 
              @endif
               
      
        </div> 
          
   

        <div class="row ">
            <div class="w-100 py-5 ">     
           <table class="table table-hover  table-bordered" cellspacing="0" id="document">
                  <thead>
                      <tr>
                      <th>Cantidad</th>
                      <th>Detalle</th>
                      <th>Valor</th>
                      <th>Neto</th>
                      <th>Iva</th>
                      <th>Total</th>
                      {{--   <th>@if ($document->documentstatu->id == 1 || $document->documentstatu->id == 6 || $document->documentstatu->id == 4 || $document->documentstatu->id == 5 || $document->typedocument_id == 11)
                      @else
                      Acciones
                      @endif
                      </th> --}}
                      </tr>
                  </thead>


                  <tbody>      
                      @foreach ($document->details as $detail)

                      <tr>
                      <td>&nbsp;{{ number_format($detail->cantidad,0,',','.') }}</td>
                      <td>{{$detail->detalle}}</td> 
                      <td>$&nbsp;{{ number_format($detail->valor,0,',','.') }}</td> 
                      <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td> 
                      <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor)*0,0,',','.')}}</td> 
                      <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor),0,',','.') }}</td> 
                      {{--  <td>@if ($document->documentstatu->id == 1 || $document->documentstatu->id == 6 || $document->documentstatu->id == 4)
                      @else
                      <a href="{{ route('destroyDetail',['detail'=>$detail->id]) }}" class="btn btn-danger">Eliminar</a>
                      @endif
                      </td>  --}}  

                      </tr>
                      @endforeach
                  </tbody>          
              </table> 
              </div> 
        </div>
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
              <input type="text" class="form-control" name="valor" id="id_monto" required autocomplete="off">
            </div>

            <div class="form-group">
              <label for="id_cantidad">Cantidad</label>
              <input type="text" class="form-control" name="cantidad" id="id_cantidad" required autocomplete="off">
            </div>

            <div class="form-group">
              <label for="id_detalle">Detalle (opcional)</label>
              <input type="text" class="form-control" onkeydown="upperCaseF(this)" id="id_detalle" style="text-transform: uppercase" name="detalle" autocomplete="off">
            </div>

            <select class="custom-select" name="service_id" size="1" id="dynamic_select">
             
              <option  selected>Escoger Servicio</option>
              @foreach ($services as $service)
              <option value="{{ $service->id }}">{{ $service->name }}</option>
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
{{-- <link rel="stylesheet" href="{{ asset('css/theme-print.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('css/general.css') }}">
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