


 @extends('adminlte::page')

 @section('title', 'Crear Documento')

@section('content_header')

<div class="container-fluid">

  <div class="row">
      <h4>Crear Documento</h4>    
  </div>
  <hr>



</div>






@stop
@section('content')


<div class="container-fluid"></div>


    <form action="{{ route('storeDocument') }}" method="POST" role='form'>
    {{ csrf_field()}}
    @include('layouts._validation-errors')



                  <input type="hidden" id="customer_id" name="customer_id" value="{{ $customer->id }}" >
                  <input type="hidden" id="meter_id" name="meter_id" value="{{ $objMeter->id }}" >
                  <input  type="hidden" id="documentstate_id" name="documentstate_id" value="2">
                  <input  type="hidden" id="documentstatu_id" name="documentstatu_id" value="1"> 

                    <div class="row">
                      <div class="col-xs-12 col-sm-2">
                          <div class="form-group">
                              <label>Tipo Documento</label>  
                              <select class="custom-select form-control" name="meter_id"  id="dynamic_select">
                                <option value="2" selected>BOLETA EXENTA</option>
                                <option value="1" >BOLETA EXENTA ELECTRONICA</option>
                                <option value="3" >BOLETA ELECTRONICA</option>
                                <option value="4" >FACTURA ELECTRONICA</option>                             
                              </select>
                          </div>
                      </div>

                      <div class="col-xs-12 col-sm-2">
                          <div class="form-group">
                              <label>Fecha</label>
                              <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>> 
                          </div> 
                      </div>

                      <div class="col-xs-12 col-sm-2">
                          <div class="form-group">
                              <label >Medidor</label>
                              <select class="custom-select form-control" name="meter_id"  id="dynamic_select">
                               <option value={{ $objMeter->id }} selected>{{ $objMeter->numero_medidor }}</option>
                              @foreach($meters as $key => $meter)
                              <option value= "{{route('createDocument',['type'=>1,'id'=>$customer->id,'index'=>$key])}}"> {{ $meter->numero_medidor}}</option>
                              @endforeach
                              </select>
                          </div>                
                      </div>

                  </div>          

                  <div class="row">
                    <div class="col-xs-12 col-sm-3">Cliente: <strong>{{$customer->getFullname() }}</strong></div>
                    <div class="col-xs-12 col-sm-3">Rut: <strong>{{ $customer->rut }}</strong></div>
                  </div>

                  <div class="row">
                    <div class="col-xs-12 col-sm-3">Giro: <strong>{{ $customer->giro }}</strong></div>
                    <div class="col-xs-12 col-sm-3">Direccion:<strong>{{ $objMeter->addresses[0]->direccion }}</strong></div>
                  </div>

                  <div class="row">
                    <div class="col-xs-12 col-sm-3">Telefono Fijo:<strong>{{ $objMeter->addresses[0]->telefono_fijo}}</strong></div>
                    <div class="col-xs-12 col-sm-3">Telefono Movil:<strong>{{ $objMeter->addresses[0]->telefono_movil}}</strong></div>
                  </div>

                  <div class="row">
                    <div class="col-xs-12 col-sm-3">Ciudad o localidad:<strong>{{ $customer->ciudad }}</strong></div>
                    <div class="col-xs-12 col-sm-3">Comuna:<strong>{{ $customer->comuna }}</strong></div>

                  </div> 
                  <br>
                  <div class="row">
                    {{--   <div class="col-xs-12 col-sm-3">
                    <a href="{{route('createService')}}" class="btn btn-primary">+ Servicio</a>
                  </div> --}}
                     <div class="col-xs-12 col-sm-3">
                    <a href="{{route('editContract',$objMeter->contracts[0]->id)}}" class="btn btn-primary">Actualizar Datos</a>
                    <a href="{{route('createService')}}" class="btn btn-primary">Agregar Servicio</a>
                  </div>
                  </div>
                               
                <br>

                  <div class=" row pre-scrollable">
                    <table class="table table-hover w-100" id="document">
                      <thead>
                        <tr>
                          <th>Servicio</th>
                          <th>Neto</th>
                          <th></th>                                   
                        </tr>
                      </thead>

                      <tbody>
                        @foreach ($services as $service)                        
                          <tr>                      
                            <td>{{ $service->name}}</td>                        
                            <td>$ {{number_format( $service->valor,0,',','.')}}</td>                          
                            <td><input type="checkbox" name="service_id[]"  tu-attr-precio="{{$service->valor}}" class="mis-checkboxes" value={{$service->id}}></td>                            
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                 

                  <div class="row">               
                    <div class="col-xs-12 col-sm-6 d-flex justify-content-end"> 
                      <div class="form-group">
                          <label>Total </label>
                          <input id="monto" class="form-control" type="text" readonly />
                      </div>
                  </div>

               
                  <div class="modal-footer">
                     <div class="form-group">
                    <a href="{{ route('showCustomer',['customer'=>$customer->id]) }}" class="btn btn-dark">Cerrar</a>             
                    <button type="submit" class="btn btn-primary">Pagar</button>
                  </div>
                  </div>
              
         
      
      </form>
</div>
@stop


@section('js')

<script>
$(function(){
  // bind change event to select
  $('#dynamic_select').on('change', function () {
   var url = $(this).val(); // get selected value
    if (url) { // require a URL
      window.location = url; // redirect
    }
    return false;
  });
});
</script>

<script type="text/javascript">
  $("#dynamic_select").select2({
    tags: true,
    width: '100%'
  });

</script>


<script type="text/javascript">

  function upperCaseF(a){
    setTimeout(function(){
        a.value = a.value.toUpperCase();
    }, 1);
}
</script>

<script type="text/javascript">
  $(document).ready(function() {
   $(document).on('click keyup','.mis-checkboxes,.mis-adicionales',function() {
     calcular();
   });
  });
  function calcular() {
  var tot = $('#monto');
  tot.val(0);
  $('.mis-checkboxes,.mis-adicionales').each(function() {
    if($(this).hasClass('mis-checkboxes')) {
      tot.val(($(this).is(':checked') ? parseFloat($(this).attr('tu-attr-precio')) : 0) + parseFloat(tot.val()));
    }
    else {
      tot.val(parseFloat(tot.val()) + (isNaN(parseFloat($(this).val())) ? 0 : parseFloat($(this).val())));
    }
  });
  var totalParts = parseFloat(tot.val()).split('.');
  tot.val('$' + totalParts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '.' +  (totalParts.length > 1 ? totalParts[1] : '00'));
}
</script>  
@stop





















