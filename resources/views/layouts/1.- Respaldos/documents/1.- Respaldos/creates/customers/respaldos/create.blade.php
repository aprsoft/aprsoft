<!-- Modal -->
<div class="modal fade" id="crearDocumento" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-lg" role="document">
    <div class="modal-content">
          <form action="{{ route('storeDocument') }}" method="POST" role="form" class="confirmarPago">
            <input type="hidden" id="customer_id" value="{{$customer->id}}">
    {{ csrf_field()}}
    @include('layouts._validation-errors')
      <div class="modal-header">       
        <div class="row">
          <div class="col-xs-12 col-sm-6">
            <h5 class="modal-title" id="exampleModsalLabel"><strong>Nuevo Documento</strong></h5>
          </div>
          <div class="col-xs-12 col-sm-6">
              <div class="form-group">                                
                  <select class="custom-select form-control" name="typefolio_id"  id="dynamic_select">
                  <option value="1" selected>BOLETA EXENTA ELECTRONICA</option>
                
                    
                    <!-- <option value="3" >BOLETA ELECTRONICA</option>
                    <option value="4" >FACTURA ELECTRONICA</option>                              -->
                  </select>
              </div>
          </div>                        
        </div>                                
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
         <input type="hidden" id="customer_id" name="customer_id" value="{{ $customer->id }}" >
               <!--    <input type="hidden" id="meter_id" name="meter_id" value="{{$objMeter->id }}" > -->
               <!--    <input  type="hidden" id="documentstate_id" name="documentstate_id" value="2">
                  <input  type="hidden" id="documentstatu_id" name="documentstatu_id" value="1">   -->  
             
                  {{-- <div class="row">
                        <div class="col-xs-12 col-sm-5">
                            <div class="form-group">
                                <label>Tipo Documento</label>  
                                <select class="custom-select form-control" name="meter_id"  id="dynamic_select">
                                  <option value="2" selected>BOLETA EXENTA2</option>
                                  <option value="1" >BOLETA EXENTA ELECTRONICA</option>
                                  <!-- <option value="3" >BOLETA ELECTRONICA</option>
                                  <option value="4" >FACTURA ELECTRONICA</option>                              -->
                                </select>
                            </div>
                        </div>                        
                  </div> --}}

                  <div class="row">
                    <div class="col-xs-12 col-sm-3">
                      <div class="form-group">
                        <label >Medidor</label>
                        <select class="custom-select form-control" name="meter_id"  id="dynamic_select">
                        <option value={{ $objMeter->id }} selected>{{ $objMeter->numero_medidor }}</option>
                    <!--     @foreach($meters as $key => $meter)
                        <option value= "{{route('createDocument',['type'=>1,'id'=>$customer->id,'index'=>$key])}}"> {{ $meter->numero_medidor}}</option>
                        @endforeach -->
                   


                           <!--@foreach($customer->meters as $objMeter)
                              <option value= "{{ $objMeter->id}}">{{$objMeter->numero_medidor}}</option>
                            @endforeach-->

                              @foreach($meters as $meter)
                              <option value= "{{ $meter->id}}">{{$meter->numero_medidor}}</option>
                            @endforeach


                        </select>
                      </div>                
                    </div>  
                    <div class="col-xs-12 col-sm-3">
                      <div class="form-group">
                        <label>Forma de Pago</label>
                        <select class="custom-select form-control" name="waytopay_id" size="1" id="dynamic_select_2" >
                        <option value="1" selected>EFECTIVO</option>
                            <option value="6">PENDIENTE</option>
                        <option value="2">TRANSFERENCIA BANCARIA</option>
                        <option value="3">CREDITO</option>
                        <option value="4">CHEQUE</option>
                        <option value="5" >DEPOSITO</option>
                        <option value="6" >DEBITO</option>
                        </select>
                      </div>
                    </div> 
                    <div class="col-xs-12 col-sm-3">
                        <div class="form-group">
                            <label>Fecha</label>
                            <input id="fecha_encargo" class="form-control" style="line-height: inherit;" type="date" name="fecha" value=<?php echo date("Y-m-d");?>> 
                        </div> 
                    </div>

                  </div>
                 

                  <div class="row">
                    <div class="col-xs-12 col-sm-6">Cliente: <strong>{{$customer->getFullname() }}</strong></div>
                    <div class="col-xs-12 col-sm-6">Rut: <strong>{{ $customer->rut }}</strong></div>
                  </div>
                    <div class="row">
                    {{-- <div class="col-xs-12 col-sm-12">Cliente: <strong>{{$customer->getFullname() }}</strong></div> --}}
                {{--     <div class="col-xs-12 col-sm-6">Rut: <strong>{{ $customer->rut }}</strong></div> --}}
                    <div class="col-xs-12 col-sm-6">Giro: <strong>{{ $customer->giro }}</strong></div>
                   {{--  <div class="col-xs-12 col-sm-6">Direccion:<strong>{{ $objMeter->addresses[0]->direccion }}</strong></div> --}}
                  </div>

                  <div class="row">
                    {{-- <div class="col-xs-12 col-sm-6">Giro: <strong>{{ $customer->giro }}</strong></div> --}}
                    <div class="col-xs-12 col-sm-12">Direccion:<strong>{{ $objMeter->addresses[0]->direccion }}</strong></div>

                  </div>

                  <div class="row">
                    <div class="col-xs-12 col-sm-6">Ciudad o localidad:<strong>{{ $customer->ciudad }}</strong></div>
                    <div class="col-xs-12 col-sm-6">Comuna:<strong>{{ $customer->comuna }}</strong></div>
                  </div> 

                  <div class="row">
                    <div class="col-xs-12 col-sm-6">Telefono Fijo:<strong>{{ $objMeter->addresses[0]->telefono_fijo}}</strong></div>
                    <div class="col-xs-12 col-sm-6">Telefono Movil:<strong>{{ $objMeter->addresses[0]->telefono_movil}}</strong></div>
                  </div>
                  <hr>
       
                  <div class=" row pre-scrollable">
                    <table class="table table-hover  table-bordered" cellspacing="0" id="document">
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
             

                   <div class="row d-flex justify-content-end">               
                  
                      <div class="form-group">
                          <label>Total </label>
                          <input id="monto" class="form-control" type="text" readonly />
                      </div>
                 
                </div>

                  
        
      </div> {{-- fin modal body --}}
      <div class="modal-footer">
          <a href="{{route('editContract',$objMeter->contracts[0]->id)}}" class="btn btn-primary">Actualizar Datos</a>
        <a href="{{route('createService')}}" class="btn btn-primary">Agregar Servicio</a>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Emitir Documento</button>
      </div>
    </form>
    </div>
  </div>
</div>

