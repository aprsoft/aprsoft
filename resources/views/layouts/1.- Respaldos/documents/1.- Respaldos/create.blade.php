


 @extends('adminlte::page')

 @section('title', 'Crear Documento')

@section('content_header')





@stop
@section('content')



  <form action="{{ route('storeDocument') }}" method="POST" role='form'>


{{ csrf_field()}}

@include('layouts._validation-errors')



<div  class="modal fade" data-backdrop=”static” data-keyboard=”false” id="createDocument" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

      <div class="modal-content">

        <div class="modal-header">
           @include('flash::message')
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button><br>
          <h1 class="modal-title h2 d-inline-block m-0 p-0" id="exampleModalLongTitle">Nuevo Documento</h1><br><br>    
          <div class="row"> 
                      
            <div class="col-xs-12 col-sm-6">
            Tipo de Documento  
              <select class="custom-select form-control" name="typedocument_id" size="1" id="typedocument_id">
                <option value="2" selected>NOTA DE VENTA</option>
                    @foreach($typedocuments as $typedocument)
                      <option value= {{$typedocument->id}}>{{ $typedocument->name }}</option>
                     @endforeach
                </select>
            </div>

             <div class="col-xs-12 col-sm-6">
               Orden de Compra
                 <input  class="form-control" type="text" name="numero_orden" id="numero_orden"  placeholder="Nº Orden">    
            </div>                          
          </div><br>        
          

         <div class="row">          
            <div class="col-xs-12 col-sm-6">
                Fecha de Emision
                <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>>
            </div>
            <div class="col-xs-12 col-sm-6">
               Fecha de pago
               <input id="fecha_pago" class="form-control" style="line-height: inherit;" type="date" name="fecha_pago" value=<?php echo date("Y-m-d");?>>
            </div>        
        </div> 
               
          
        </div>
        <div class="modal-body">
         
        
              <input type="hidden" id="typedocument_id" name="typedocument_id" value="7" >
              <input type="hidden" id="customer_id" name="customer_id" value="{{ $customer->id }}" >
          

              <div class="row">
                <div class="col-xs-12 col-sm-6">Cliente:<strong>{{$customer->getFullname() }}</strong></div>
                <div class="col-xs-12 col-sm-6">rut: <strong>{{ $customer->rut }}</strong></div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-6">Giro: <strong>{{ $customer->giro }}</strong></div>
                <div class="col-xs-12 col-sm-6">Direccion:<strong>{{ $customer->direccion_cliente }}</strong></div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-6">telefono Fijo:<strong>{{ $customer->telefono_fijo}}</strong></div>
                <div class="col-xs-12 col-sm-6">telefono Movil:<strong>{{ $customer->telefono_movil}}</strong></div>
              </div>
              <div class="row">
                <div class="col-xs-12 col-sm-6">Ciudad:<strong>{{ $customer->ciudad }}</strong></div>
                <div class="col-xs-12 col-sm-6">Comuna:<strong>{{ $customer->comuna }}</strong></div>
              </div>
              <hr>

              <div class="pre-scrollable">
                <table class="table table-hover w-100" id="document">
                  <thead>
                    <tr>
                      <th>Servicio</th>
                      <th>Cantidad</th>
                      <th>Neto</th>
                       <th>Iva</th>                      
                      <th>Total</th>   
                     {{--   <th>Detalle</th>  --}}
                                      
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($services as $service)
                  
                    <input  type="hidden" id="service_id" name="service_id[]" value="{{ $service->id }}" >
                     <input  type="hidden" id="customer_id" name="customer_id" value="{{ $customer->id }}" >
                     <input  type="hidden" id="service_name" name="service_name[]" value="{{ $service->nombre }}" >
                   

                      <tr>                      
                        <td>{{ $service->nombre }}</td>
                        <td><input  type="text" id="cantidad" name="cantidad[]"  class="cantidad" size="1"  onkeyup="sumar()" autocomplete="off" ></td> 
                        <td><input  type="text" name="valor[]"  id="valor"   size="8" ></td>
                        <td><input  type="text"  name="iva[]" readonly size="1" placeholder="{{ $service->taxe->porcentaje}}%" value="{{ $service->taxe->porcentaje}}"></td>      
                        <td><input  type="text" name="subTotal" id="subTotal" disabled size="8"  autocomplete="off" ></td> 
                        {{-- <td><input  type="text" name="detalle[]" id="detalle"  size="8"   autocomplete="off"  onkeydown="upperCaseF(this)" style="text-transform: uppercase"></td>  --}} 
                      {{--   <td><textarea name="detalle[]"  autocomplete="off"  onkeydown="upperCaseF(this)" style="text-transform: uppercase"></textarea>  </td> 
                        <td><input  type="text" name="medios[]" id="medios"    autocomplete="off"  onkeydown="upperCaseF(this)" style="text-transform: uppercase"></td>  --}}    
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <hr>

              <div class="row">
                <div class="col-xs-12 col-sm-6"></div>
                <div class="col-xs-12 col-sm-6">TOTAL A PAGAR:&nbsp;&nbsp;&nbsp;<input type="text" id="total"  size="20"></div>
              </div>
              <div class="modal-footer">
                <a href={{ route('showCustomer',['customer'=>$customer->id]) }} class="btn btn-dark">Cerrar</a>
                {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button> --}}
                <button type="submit" class="btn btn-primary">Guardar</button>
              </div>
          
        </div>
      </div>
    </div>
  </div>
  </form>
@stop


@section('js')




<script type="text/javascript">

$('#createDocument').modal('show');



  function upperCaseF(a){
    setTimeout(function(){
        a.value = a.value.toUpperCase();
    }, 1);
}
</script>
@stop





















