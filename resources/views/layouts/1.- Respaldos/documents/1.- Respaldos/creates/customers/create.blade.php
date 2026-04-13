@extends('adminlte::page')

@section('title', 'Aprsoft - servicios')

@section('content_header')

<div class="container">
    <div class="row">
        <div class="col-xs-12  col-sm-4">
            <div>Cliente: <strong>{{$customer->getFullname() }}</strong></div>
            <div>Rut: <strong>{{ $customer->rut }}</strong></div>
            {{-- <div>Giro: <strong>{{ $customer->giro }}</strong></div>
            <div>Direccion:<strong>{{ $customer->meter}}</strong></div> --}}
        </div>
        <div class="col-xs-12 col-sm-4">        
        
        </div> 
    
    </div>
</div>



@stop

@section('content')

@include('layouts._validation-errors')

<form id="frm_registrar" action="{{route('registrarDocumento')}}" method="POST">
    {{csrf_field()}}
    <div class="container">
        
        <div class=" row ">
            <div class="col-xs-12 col-md-8">
                <div class=" row pre-scrollable">
                    <table class="table table-hover  table-bordered" cellspacing="0" id="document">
                        <thead>
                            <tr>
                                <th>Servicio</th>
                                <th>Neto</th>
                                <th>accion</th>                                   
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
            </div>    
            <div class="col-xs-12 col-md-4">
                {{-- <div class="row d-flex justify-content-start">          --}}
                    <div class="p-1 row">
                        <div class="col">
                            <select class="custom-select form-control" name="meter_id"  id="dynamic_select">                          
                                <option value="1" >BOLETA EXENTA ELECTRONICA</option>
                                {{-- <option value="3" >BOLETA ELECTRONICA</option>
                                <option value="4" >FACTURA ELECTRONICA</option> --}}
                            </select>
                        </div>                   
                    </div>

                    <div class="p-1 row">
                        <div class="col-xs-12 col-md-6">
                            <select class="custom-select form-control" name="waytopay_id" size="1" id="dynamic_select_2" >
                                <option value="1" selected>EFECTIVO</option>
                                <option value="6">T.DEBITO</option>
                                <option value="7">T.CREDITO</option>
                                <option value="2">TRANSFERENCIA BANCARIA</option>            
                                <option value="4">CHEQUE</option>
                                <option value="5">DEPOSITO</option>          
                            </select>
                        </div>  
                        <div class="col-xs-12 col-md-6">
                            <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>> 
                        </div>     
                    </div>

                    <div class="p-2 row">
                        <div class="col">                    
                            <div class="form-check form-check-inline">
                            <!--  <input  class="form-check-input" type="checkbox" id="descuento_check" value="option1" unchecked> -->
                                <input  class="form-check-input formato-moneda" type="checkbox" id="descuento_check" unchecked>
                                <label class="form-check-label" for="inlineCheckbox1">Descuento</label>
                            </div>
                        </div>                   
                    </div>

                    <div class="p-2 row pt-4" id="descuento_row" style="display:none">
                        <div class="col-xs-12 col-md-6">
                            <input id="descuento" name="descuento" class="form-control input_numeric moneda descuento" type="text"  autocomplete="off">
                        </div>
                        {{-- <div class="col">  --}}
                            {{-- <input placeholder="Detalle ...." id="detalle" name="detalle" class="form-control" type="text"> --}}
                        {{-- </div> --}}
                    </div>  


                    <div class="p-2 form-group">
                        <label>Total </label>
                        <input id="monto" class="form-control  moneda" type="text" readonly />
                    </div>          
            {{-- </div> --}}
            </div>
        </div>

        <div class="modal-footer">
            {{-- <a href="{{route('editContract',$objMeter->contracts[0]->id)}}" class="btn btn-primary">Actualizar Datos</a> --}}
       
        <button id="btn_emitir_dte" type="submit" class="btn btn-success">Emitir DTE</button>
        </div>   
    </div>
</form> 
   

   
@stop

@section ('js')

<script type="text/javascript">

    $(document).ready(function() 
    {   
        $(document).on('click keyup','.mis-checkboxes,.mis-adicionales',function()
        {
            calcular();
        });        

        $('#descuento_check').on('change',function(e)
        {
            if ($('.mis-checkboxes:checked').length === 0) {
                e.preventDefault();

                Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Debe elegir al menos un documento de pago para aplicar un descuento', 
                }) 
                $('#descuento_check').prop('checked',false)        
                
            }else {
                if (this.checked) {
                $("#descuento_row").show();
                $('#descuento').focus().select();
                calcular();
                } 
                else {

                $('#descuento_row').hide();
                $('#descuento').val('');
                $('#detalle').val('');
                // $('#monto').val(0);
                calcular();
                } 
            }         
        });

        $('frm_registrar').submit(function(e)
        {
            if ($('.mis-checkboxes:checked').length === 0)
            {
                e.preventDefault();
                Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Debe elegir al menos un documento de pago', 
                })         
                
            }
            else {

                var indice_pago = $('#dynamic_select_2').val(); 
                var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                console.log('sweet');
                e.preventDefault();

                Swal.fire({
                    title: 'Esta seguro que desea Realizar el pago ?',
                    text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText:'Cancelar',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Si, Confirmar pago'
                }).then((result) => {
                if (result.value) {
                    console.log('send');
                    this.submit();
                
                }
                })       
            }       
        });

        $( "#descuento" ).keyup(function() 
        {
            calcular();
        });

        $("#checkTodos").change(function () 
        {
            $("input:checkbox").prop('checked', $(this).prop("checked"));
        });

        $("#dynamic_select_2").change(function()
        {        
            if ($(this).val()==='6') 
            {
                $("#transbank").show();
            }
            else
            {
                $("#transbank").hide();
            }
        });

        function limpiarFormatoMoneda() 
        {
            $(".moneda").each(function() {          
                $(this).val($(this).val().replace(/[$.]/g,''));         
            });     
        }

        function crearformatoMoneda()
        {       
            $(".moneda").each(function()
            {
                $(this).val('$'+$(this).val().replace(/\D/g, "")
                .replace(/([0-9])([0-9]{3})$/, '$1.$2')
                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, "."));
            });
        } 

        function calcular()
        {
            limpiarFormatoMoneda();
            let tot = $('#monto');     
            let descuento= parseInt( ($('.descuento').val()==='')? 0:$('.descuento').val());

            tot.val(0);

            $('.mis-checkboxes,.mis-adicionales').each(function() {
                if($(this).hasClass('mis-checkboxes')) {
                tot.val(($(this).is(':checked') ? parseFloat($(this).attr('tu-attr-precio')) : 0) + parseFloat(tot.val()) );
                
                //+  $('#descuento').is(':checked')? parseFloat(descuento*-1):0
                }
                else {
                tot.val(parseFloat(tot.val()) + (isNaN(parseFloat($(this).val())) ? 0 : parseFloat($(this).val())));
                }
            });  
                console.log(tot.val()-descuento) 

            tot.val(parseFloat(tot.val())-parseInt(descuento));
            crearformatoMoneda();
        }
    }); 

</script> 
  
  
@endsection
