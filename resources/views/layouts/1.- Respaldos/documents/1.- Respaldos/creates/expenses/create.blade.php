


@extends('adminlte::page')

@section('title', 'Crear Documento')

@section('content_header')

    <div class="container">

      <div class="row">
          <h4>Ingresar Documento (PROVEEDOR)</h4>    
      </div>
       <br> 


      <div class="row">
        <div class="col-xs-12 col-sm-6">Proveedor: <strong>{{$expense->getFullname() }}</strong></div>
        <div class="col-xs-12 col-sm-6">Telefono Fijo: <strong>{{ $expense->Telefono_Fijo }}</strong></div>
       
      </div>

      <div class="row">     
        <div class="col-xs-12 col-sm-6">Rut: <strong>{{ $expense->rut }}</strong></div>
        <div class="col-xs-12 col-sm-6">Telefono Movil: <strong>{{ $expense->telefono_Movil }}</strong></div>
      </div>

       <div class="row">     
        <div class="col-xs-12 col-sm-6">Giro: <strong>{{ $expense->giro }}</strong></div>
        <div class="col-xs-12 col-sm-6">Correo: <strong>{{ $expense->email }}</strong></div>
      </div>

      <div class="row">     
        <div class="col-xs-12 col-sm-6">Direccion: <strong>{{ $expense->Direccion }}</strong></div>
      </div>

     
      <hr> 

    </div>

@stop
@section('content')

<div class="container">

    <form action="{{ route('storeDocumentExpense') }}" method="POST" role='form'>
    {{ csrf_field()}}
    @include('layouts._validation-errors')


 <input type="hidden" id="service_id" name="service_id" value="13" >
  <input type="hidden" id="expense_id" name="expense_id" value="{{ $expense->id }}" >

      <div class="row">
            <div class="col-xs-12 col-sm-3">
                <div class="form-group">
                    <label>Tipo Documento</label>  
                    <select class="custom-select form-control" name="tipo_documento"  id="dynamic_select">
                       <option value="13"selected>BOLETA NORMAL</option>
                        @foreach($tributarios as $tributario)
                      <option value= {{$tributario->id}}> {{ $tributario->name }}</option>
          @endforeach
                                 
                    </select>
                </div>
            </div>

             <div class="col-xs-12 col-sm-2">
                <div class="form-group">
                    <label>Folio</label>  
                    <input class="form-control" type="text" name="folio" autocomplete="off" required="cececed">
                </div>
            </div>


            <div class="col-xs-12 col-sm-2">
                <div class="form-group">
                    <label>Fecha</label>
                    <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>> 
                </div> 
            </div>

            <div class="col-xs-12 col-sm-3">
                <div class="form-group">
                    <label >Centro De Costo</label>
                    <select class="custom-select form-control" name="centro_costo"  id="dynamic_select">
                       <option value='1' selected>Operaciones</option>
                       <option value='2' >Administracion</option>
                       <option value='3' >Mantencion</option>
                       <option value='3' >Mejoramiento</option>
                       <option value='4' >Banco</option> 
                       <option value='5' >Otros</option>               
                    </select>
                </div>                
            </div> 

            <div class="col-xs-12 col-sm-2">
                <div class="form-group">
                    <label >Tipo de Pago (EGRESO)</label>
                    <select class="custom-select form-control" name="forma_pago"  id="dynamic_select">
                       <option value='1' selected>Efectivo</option>
                       <option value='2' >Transferencia</option>
                       <option value='5' >Deposito</option>
                       <option value='4' >Cheque</option>
                       <option value='6' >Tarjeta Debito</option>
                       <option value='7' >Tarjeta Credito</option>
                                   
                    </select>
                </div>                
            </div> 

      </div>    

      

     
            
      <div class="row">               
          <div class="col-xs-12 col-sm-6"> 
              <div class="form-group">
                  <label>Detalle </label>
                  <input id="detalle" onkeydown="upperCaseF(this)" style="text-transform: uppercase" name="detalle" class="form-control" type="text" autocomplete="off" />
              </div>
          </div>

           <div class="col-xs-12 col-sm-4"> 
              <div class="form-group">
                  <label>Obs: </label>
                  <input id="observaciones" onkeydown="upperCaseF(this)" style="text-transform: uppercase" name="observaciones" class="form-control" type="text" autocomplete="off" />
              </div>
          </div>

          <div class="col-xs-12 col-sm-2"> 
              <div class="form-group">
                  <label>Total </label>
                  <input id="number" name="total" onkeydown="upperCaseF(this)" style="text-transform: uppercase" class="form-control" type="text" autocomplete="off" />
              </div>
          </div>             

      </div>  
      <br>
       <br>
        <br>
      <div class="row" >       
        <div class="form-group">
           <a href="{{ route('showExpense',['expense'=>$expense->id]) }}" class="btn btn-dark">Cerrar</a>            
        </div>
        <div class="form-group">                      
          <button type="submit" class="btn btn-primary">Ingresar</button>            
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

{{-- <script type="text/javascript">
  $("#number").on({
    "focus": function (event) {
        $(event.target).select();
    },
    "keyup": function (event) {
        $(event.target).val(function (index,value ) {
            return value.replace(/\D/g, "")
                    
                        .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
        });
    }
});

</script> --}}
@stop





















