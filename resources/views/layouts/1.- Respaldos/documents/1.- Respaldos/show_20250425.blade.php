@extends('adminlte::page')

@section('title', 'Documento')

@section('content')
    <div class="container">
        <div id="fila_encabezado" class="row py-4 border-bottom border-success">
            <div id="columna_tipo_folio" class="col-xs-12 col-md-4">{{$document->typedocument->name}} N° :&nbsp;&nbsp;<strong>{{$document->folio}} </strong></div>
            <div id="columna_fecha_emision" class="col-xs-12 col-md-4">F.Emision:&nbsp;&nbsp;{{$document->fecha}}&nbsp;&nbsp;F.Pago:&nbsp;&nbsp;{{(!empty($document->payment->fecha))?$document->payment->fecha:''}}</div>
            <div id="columna_condicion_documento" class="col-xs-12 col-md-4 text-success">{{$document->condicion_documento}}</div>
        </div>
        <div id="fila_resumen_documento" class="row p-2 border-bottom border-success">
            <div id="columna_1" class="col-xs-12 col-md-4">
                <div>Nombre: {{$document->customer->fullName}}</div>
                <div>Rut: {{$document->customer->rol}}</div>
                <div>Direccion Cliente: {{$document->customer->direccion_cliente}}</div>
                <div>Email Cliente: {{$document->customer->email_cliente}}</div>
                <div>Telefono Fijo: {{$document->customer->telefono_fijo}} Telefono Movil: {{$document->customer->telefono_movil}}</div>
            </div>
            <div id="columna_2" class="col-xs-12 col-md-4">
                <div>Medidor: {{$document->meter->numero_medidor}}</div>
                <div>Tipo: {{$document->meter->tipo_medidor}}</div>
                <div>Direccion: {{$document->meter->direccion_medidor}}</div>
                <div>Email Facturacion: {{$document->meter->email_medidor}}</div>
            </div>
            <div id="columna_3" class="col-xs-12 col-md-2">
                <div>Total Mes:&nbsp;&nbsp;$&nbsp;{{number_format($document->sumaTotal(),0,',','.')}}</div>
                <div>Total Moroso. Anterior:&nbsp;&nbsp;$&nbsp;{{number_format($document->meter->saldoPendiente(),0,',','.')}}</div>

            </div>
            <div id="columna_3" class="col-xs-12 col-md-2">
                <a href="{{route('emails.document.send',$document->id)}}" class=" btn btn-success btn-small" data-toggle="tooltip" data-placement="bottom" title="Envio Email"><i class="fa-solid fa-envelope"></i></a>
                <a href="{{route('prints.document.tax',$document->id)}}" class=" btn btn-primary btn-small" data-toggle="tooltip" data-placement="bottom" title="Imprimir"><i class="fa-solid fa-print"></i></a>
                <a href="" class=" btn btn-danger btn-small" data-toggle="tooltip" data-placement="bottom" title="Emitir N.Credito"><i class="fa-solid fa-file-invoice"></i></a>
            </div>
        </div>
        <div id="fila_detalle_documento" class="row w-100 py-3">
            <table class="table table-hover  table-bordered"  id="document">
                <thead>
                    <tr>
                        <th>Cantidad</th>
                        <th>Valor</th>
                        <th>Detalle</th>
                        <th>Neto</th>
                        <th>Iva</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($document->details as $detail)
                    <tr>
                        <td>{{number_format($detail->cantidad,0,',','.')}}</td>
                        <td>${{number_format($detail->valor,0,',','.') }}</td>
                        <td>{{$detail->detalle}}</td>
                        <td>${{number_format($detail->cantidad*$detail->valor,0,',','.')}}</td>
                        <td>$0</td>
                        {{-- <td$>${{number_format((($detail->cantidad*$detail->valor)*0),0,',','.')}}</td> --}}
                        <td>${{number_format($detail->cantidad*$detail->valor,0,',','.')}}</td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
            // $('[data-toggle="ver"]').tooltip()
        });
    </script>
@stop


