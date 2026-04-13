
 <!DOCTYPE html>
<html>
<head>
{{-- <link rel="stylesheet" href="css/theme-print.css"/> --}}
<link rel="stylesheet" href="{{ asset('css/theme-print.css') }}">
{{-- <link rel="stylesheet" href="css/theme-modified.css<?php echo time(); ?>"> --}}


<style>
/* Font Text Arial */
body, html, h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, p { font-family: Arial, sans-serif!important; }
p, tr td { font-size: 12px!important; }
.table-condensed > thead > tr > th,
.table-condensed > tbody > tr > th,
.table-condensed > tfoot > tr > th,
.table-condensed > thead > tr > td,
.table-condensed > tbody > tr > td,
.table-condensed > tfoot > tr > td {
  padding: 2px 5px;
}
</style>



</head>
  <body> 
    <div class="container">
     
    {{--  // ABRE PRIMERA FILA --}}
   {{--    <div class="row mb-3" style="background-color: #1AB394">
        <div class="col-xs-12">
          <p class="m-0 py-3" style="color: white;"align="center"><b>APR</b>SOFT ©&nbsp;&nbsp;<?php echo date('Y')?></p> 
        </div>
      </div>  --}}
   

            {{-- // CIERRA PRIMERA FILA  --}}

     {{--  // ABRE SEGUNDA FILA --}}

    {{--   <div class="row d-block d-md-flex align-items-center nw_bg-grey"> --}}
        <div class="row mb-3">
            <div class="col-xs-6 col-md-6 ">
              <img src="img/gota4.png" width="50" height="50">
              <p><strong>Comite de Agua Potable Rural Ex. Hacienda Catapilco.</strong><br> 
              <b>Giro:</b> Captación, tratamiento y distribución de agua potable.<br>               
              <b>Direccion:</b> Camino int. s/n parcela 29, Catapilco.<br>
              <b>Comuna:</b> Zapallar.<br>
              <b>Telefono:</b> +56 33 2285109<br> 
              <b>Email:</b> exhacienda@aprsoft.cl.<br>               
              </p>
            </div>

            <div class="col-xs-6 col-md-6 "> 
            <div class=" encabezado-folio">       
              @if ($document->typefolio_id == 11)
                <div>{{ $document->typedocument->name }}</div>
                <div> Nº {{ $document->id }}</div> 
              @else
                  <div>R.U.T : 74.024.900-2</div>
                  <div>{{ $document->typefolio->name }} </div>
                  <div>Nº {{ $document->folio }} </div>
                 
              @endif
              </div>
               <div class="lugar-sii">S.I.I  -  LA LIGUA.</div>
               <div class= "indicador-servicio">Indicador de Servicio: Boleta de venta y servicios</div> 
                 
            </div>   
      </div>

     

    {{--  CIERRA SEGUNDA FILA --}}



      {{-- ABRE TERCERA FILA --}}

      <div class="row d-block d-md-flex align-items-center nw_bg-grey">              
        <div class="col-xs-6 col-md-6">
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
                   @if (empty($document->customer->giro))                  
                   @else
                    <tr>
                      <td><b>Giro</b></td>
                      <td>{{ $document->customer->giro }}</td>
                    </tr>
                    @endif 

                     
                    @if (empty($document->meter->addresses[0]->direccion)) 
                    
                   @else
                    <tr> 
                   
                      <td><b>Direccion</b></td>
                      <td>{{ $document->meter->addresses[0]->direccion }}</td>
                     </tr> 
                    @endif  
                   


                  <tr>
                    <td><b>Medidor</b></td>
                    <td>{{ $document->meter->numero_medidor }}</td>
                  </tr>
                 {{--  <tr>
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
                  </tr>  --}}            
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-xs-6 col-md-6">
              <div class="w-100 py-5 px-5">        
                 <table class="table table-nopadding table-borderless w-auto" id="">
                    <tbody> 
                    @if(is_null($document->reading))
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
                         <td>{{ $document->reading->lectura - $document->reading->objLecturaAnteriorMeterId()->lectura}}</td>
                      </tr>
                      <tr>
                        <td><b>Consumo</b></td>
                        <td>{{ $document->reading->mes_cobro }}</td>
                      </tr>
                      @endif
                      <tr>
                        <td><b>Fecha. Emision</b></td>
                        <td>{{ $document->created_at->format('d-m- Y')}}</td>
                      </tr>
                    {{--    <tr>
                        <td><b>Fecha. vencimiento</b></td>
                        <td><?php echo '20 - '.(date('m')+1).' -'.date('Y')  ?></td>
                      </tr> --}}
                      {{-- <tr>
                        <td><b>Estado</b></td>
                        <td><strong>{{ $document->documentstatu->name}}</strong></td>
                      </tr> --}}
                     {{--  <tr>
                        @if ($document->documentstatu_id == 1 || $document->documentstatu_id == 6 || $document->documentstatu_id == 4)
                        
                        @elseif($document->meter->latePaymentByMeter() == 0)
                        @elseif ($document->meter->latePaymentByMeter() > 0)
                        <!-- <td><b>Deuda Pendiente</b></td>  -->  
                         <td><b>Deuda Total a la Fecha</b></td>                 
                        <td>$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}</td>
                        @endif
                      </tr>  --}}
                    </tbody>
                  </table>
              </div>
            </div>
          </div>
          <br>

         {{--  CIERRA TERCERA FILA --}}

           {{--  <div class="row d-block d-md-flex align-items-center nw_bg-grey"> 
              <div class="container">             
                <h4 class="font-weight-bold text-uppercase mb-2 p-0 text-primary">Detalle</h4> 
                </div>    
            </div> --}}

            <div class="row ">                   
              <table class="table table-hover" id="document">
                <thead>
                  <tr>
                  <th>Cantidad</th>
                  <th>Detalle</th>
                  <th>Valor</th>
                  <th>Neto</th>
                  <th>Iva</th>
                  <th>Total</th>
                  </tr>
                </thead>
                <tbody>      
                  @foreach ($document->details as $detail)
                   <tr>
           <td>&nbsp;{{ number_format($detail->cantidad,0,',','.') }}</td>
           <td>{{$detail->detalle}}</td> 
           <td>$&nbsp;{{ number_format($detail->valor,0,',','.') }}</td> 
           <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td> 
           <td>0</td> 
           <td>$&nbsp;{{ number_format($detail->cantidad*$detail->valor,0,',','.') }}</td> 
         {{--   <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor)*$detail->service->taxe->porcentaje/100,0,',','.')}}</td> 
           <td>$&nbsp;{{ number_format(($detail->cantidad*$detail->valor)*($detail->service->taxe->porcentaje/100)+($detail->cantidad*$detail->valor),0,',','.') }}</td>  --}}
            
       
        </tr>
                  @endforeach
                </tbody>
              </table> 

            </div> 

        <div class="row ">     
            <div class="pull-right"> 

               <!--  <strong>Monto Exento:$&nbsp;{{ number_format($document->sumaTotal() ,0,',','.') }}
                        </strong><br>  -->

               <!-- <strong>Saldo Anterior :$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}
                        </strong><br> -->
                         <strong>Mes Actual :$&nbsp;{{ number_format($document->sumaTotal() ,0,',','.') }}
                        </strong><br> 

                        @if($document->meter->latePaymentByMeter()==0 || $document->documentstatu_id != 2 )
                        @else                         
                        <strong>Mes Anterior:$&nbsp;{{ number_format($document->meter->latePaymentByMeter(),0,',','.') }}
                        </strong><br>  
                        @endif




                      
                    <!--     <strong>Total Exento :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }} 
                        </strong><br>-->
                      <!--   <strong>Total a Pagar :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}
                        </strong><br> -->

                        @if($document->meter->latePaymentByMeter()==0 || $document->documentstatu_id != 2 )
                        @else                         
                        <strong>Total a Pagar:$&nbsp;{{ number_format($document->meter->latePaymentByMeter() + $document->sumaTotal(),0,',','.') }}
                        </strong><br>  
                        @endif                        
                        </strong> 


                <!-- @if($document->documentstatu_id==6 || $document->documentstatu_id==1 ||$document->documentstatu_id==4 ) 
                @else
                     @if ($document->documentstatu_id==3 || $document->documentstatu_id==5 )
                        <strong>Saldo Anterior :$&nbsp;{{ number_format( $document->meter->latePaymentByMeter()-($document->sumaTotal() - $document->abonos()),0,',','.') }}
                        </strong><br>

                        <strong>Saldo del Mes :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}
                        </strong><br>

                        <strong>Total a Pagar :$&nbsp;{{ number_format( $document->meter->latePaymentByMeter(),0,',','.') }}
                        </strong>

                    @elseif($document->documentstatu_id===2)
                   
                       <strong>Saldo Anterior :$&nbsp;{{ number_format( $document->meter->latePaymentByMeter(),0,',','.') }}
                        </strong><br> 

                       <strong>Saldo del Mes :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}
                        </strong><br> 
                          <strong>Total Exento :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}
                        </strong><br>
                        <strong>Total a Pagar :$&nbsp;{{ number_format($document->sumaTotal() - $document->abonos(),0,',','.') }}
                        </strong><br>

                        <strong>Total a Pagar :$&nbsp;{{ number_format( $document->meter->latePaymentByMeter()+($document->sumaTotal() - $document->abonos()),0,',','.') }}
                        </strong> 
                    @endif                      
                @endif -->
            </div>
        </div>  
            
          



           {{--  <div class="row ">
              <div class="col-xs-12">
              <hr>
              
              <p><strong>Obs :</strong><i> Este es un documento tributario no es válido como comprobante de pago. Fecha de vencimiento, dia 20 de cada mes.
             </i></p>
              </div>
            </div> --}}
            <br>
            <div class="row ">
            @if ($document->typefolio_id == 11)
            @else
              <div class="col-xs-3 "> 
                @if(is_null($document->caf))
                @elseif($document->caf->id !=1000)
                  <div> <img src="img/timbraje_2.JPG"  width="100" height="100"></div>
                  <div class="bitacora">SII - La Ligua</div>
                @elseif($document->caf->id ==1000)
                  <div class="centrado">
                  <div><img src="data:image/jpeg;base64,{{ $document->barcode->pdf }}" width="200" height="100" alt="A 50x50 image"></div>
                  <div class="bitacora">Timbraje Electronico</div>
                  <div class="bitacora">Res.{{$document->numero_resolucion  }} de <?php echo date('Y',strtotime($document->fecha_resolucion))  ?></div>
                  <div class="bitacora">Verifique documento: www.sii.cl</div>
                  </div>            
                @endif
              </div>
              @endif
            </div>

                   
 <div class="row ">
              <div class="col-xs-12">
              <hr>
              
              <p><strong>Obs :</strong><i> Este es un documento tributario no es válido como comprobante de pago. Fecha de vencimiento, dia 20 de cada mes.
             </i></p>
              </div>
            </div>
    </div> {{-- CONTAINER --}}
  </body>
</html>


