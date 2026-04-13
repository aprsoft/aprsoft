{{-- <!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>PDF - Aviso de Cobranza</title>
  </head>
<body> --}}

<!-- Theme modified style -->
<link rel="stylesheet" href="{{ asset('css/theme-print.css') }}">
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

<div class="container w-100">

  <div class="row mb-3" style="background-color: #1AB394">
    <div class="col-xs-12">
      <p class="m-0 py-3" style="color: white;"align="center"><b>APR</b>SOFT</p>
    </div>
  </div>

  <div class="row">
    <div class="col-xs-6">
      <p>APR - La Hacienda<br>
        COMITE DE AGUA POTABLE RURAL<br>
        Ex. Hacienda Catapilco<br>
        RUT: 74.024.900-2<br>
        Camino int. s/n parcela 29,<br>
        Catapilco, Comuna Zapallar.<br>
        Teléfono: +56 33 2285109
      </p>
    </div>
    <!-- <div class="col-xs-6">
      <p>Codigo de Barras</p>
    </div> -->
  </div>

  <div class="row my-3">
    <div class="col-xs-12">
      <div class="well py-2 px-4 m-0 mb-3">
        <h4 class="text-center py-3 m-0 font-weight-bold">AVISO DE COBRANZA Nº {{ $documents[0]->id}}</h4>
        <table class="table table-condensed table-borderless text-left" style="width: auto;">
          <tr>
            <td><b>Cliente:</b></td>
            <td>{{ $documents[0]->cliente }}</td>
          </tr>
           <tr>
            <td><b>Rut:</b></td>
            <td>{{ $documents[0]->rut }}</td>
          </tr>
           <tr>
            <td><b>Giro:</b></td>
            <td>{{ $documents[0]->giro }}</td>
          </tr>
          <tr>
            <td><b>Medidor:</b></td>
            <td>{{ $documents[0]->numero_medidor }}</td>
          </tr>
          <tr>
            <td><b>Fecha de emisión:</b></td>
            <td>{{ $documents[0]->fecha }}</td>
          </tr>
          <tr>
            <td><b>Consumo:</b></td>
            <td>{{ $documents[0]->mes_cobro }}</td>
          </tr>
          <tr>
            <td><b>Lectura anterior:</b></td>
            <td>{{ $documents[0]->lecturaanterior }} (M3)</td>
          </tr>
          <tr>
            <td><b>Lectura actual:</b></td>
            <td>{{ $documents[0]->lecturaactual }} (M3)</td>
          </tr>
           <tr>
              <td><b>(M3) del periodo</b></td>
              <td>{{ $document->lecturaactual -$document->lecturaanterior }} (M3)</td>
            </tr>
             <tr>
            <td><b>Deuda Pendiente</b></td>
            <td>${{$saldo}}</td>
          </tr>
        </table>
      </div><br>

      <!-- <span>Cliente :</span>
      <strong>{{ $documents[0]->cliente }}</strong><br>
      <span>Medidor :</span>
      <strong>{{ $documents[0]->numero_medidor }}</strong>
      <span>Fecha de emision :</span>
      <strong>{{ $documents[0]->fecha }}</strong>
      <span>Consumo :</span><strong>{{ $documents[0]->mes_cobro }}</strong> <br>
      <span>Lectura Anterior :</span>
      <strong>{{ $documents[0]->lecturaanterior }} (M3)</strong>
      <span>Lectura Actual :</span>
      <strong>{{ $documents[0]->lecturaactual }} (M3)</strong><br> -->
      {{-- <span>Deuda Pendiente :</span> <strong>saldo</strong><br>  --}}
    </div>
  </div>

  <div class="row">
    <div class="col-xs-12">
      <table class="table table-condensed dataTables-details mb-0" style="border: 1px solid #E9E9E9;">
        <thead>
          <tr>
            <th class='text-right'>Cantidad</th>
          <!--   <th class='text-right'>Servicio</th> -->
            <th class='text-right'>Detalle</th>
            <th class='text-right'>Valor</th>
            <th class='text-right'>Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($documents as $document)
          <tr>
            <td class="text-right">{{ $document->cantidad }}</td>
            <!-- <td class="text-right">{{ $document->nombre }}</td> -->
            <td class="text-right">{{ $document->detalle }}</td>
            <td class="text-right">${{ $document->valor }}</td>
            <td class="text-right">${{ $document->neto }}</td>
          </tr>
          @endforeach
        </tbody>
      </table><br>
      <div class="well p-0 m-0 mb-5">
        <table class="table table-borderless p-0 m-0 invoice-total">
        <tbody>
          <tr>
            <td class="text-right" ><strong>TOTAL A PAGAR: ${{ $documents[0]->totalDocument }}</strong></td>
          </tr>
        </tbody>
      </table>
      </div>
    </div>
  </div>
  
  <div class="row py-3">
    <div class="col-xs-12">
      <hr>
      <strong>Observaciones</strong><br>
      <p><i>Este aviso no es válido como comprobante de cancelación.<br>
      Fecha de vencimiento, dia 20 de cada mes. <br>
      ESTIMADO CLIENTE, SI USTED TIENE SU CUENTA PAGADA, FAVOR OMITIR ESTE AVISO DE COBRANZA<br>
      ATTE. COMINTE DE AGUA POTABLE</i></p>
    </div>
  </div>
   <div class="row mb-3" style="background-color: #1AB394">
    <div class="col-xs-12">
      <p class="m-0 py-3 " style="color: white;" align="center">www.aprsoft.cl</p>
    </div>
  </div>
</div>



{{--  <div style="page-break-after:always;"></div>
</body>
</html> --}}
