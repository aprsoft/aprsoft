
@extends('adminlte::page')



@section('title', 'NuevoDetalle')



@section('content_header')

<div class="container">  
<h1><span class="label label-default">Nuevo Detalle</span></h1>
</div><br>

@stop


@section('content')

<div class="container"> 
<form action="/documents" method="POST" role='form'>



{{ csrf_field()}}  

@include('layouts._validation-errors')  
<table class="table table-hover" id="document">  
    <thead>                                   
        <tr> 
            <th>TipoDocumento</th> 
            <th>Nº Doc</th>                      
            <th>Cliente</th> 
            <th>Medidor</th>
            <th>Monto</th> 
            <th>Fecha</th>                       
        </tr>
    </thead>
    <tbody>
      <tr>
        <td>Aviso de cobranza</td>
        <td>{{ $documents[0]->id }}</td>
        <td>{{ $documents[0]->cliente }}</td>
        <td>{{ $documents[0]->numero_medidor }}</td>
        @php
          $monto=0;
          @endphp
        <td>@foreach ($documents as $document)
            @php
            $monto=(($document->valor * $document->cantidad)+$monto );
            @endphp               
            @endforeach
             {{ $monto}}
          </td>
        <td>{{ $document->created_at }}</td>       
      </tr>    
    </tbody>
{{-- </table>  --}}

</table>
<br><br>

    

<table class="table table-hover" id="document">  

  <thead> 

  <tr>   
  <th>Codigo</th> 
  <th>Servicio</th>                      
  <th>Valor</th>
  <th>Cantidad</th> 
  <th><input type="checkbox" name="checkTodos" value="">  </th>           

  </tr>
  </thead>
  <tbody>


  @foreach ($services as $service)

  <tr> 
  <td>                             
  {{ $service->id }}           
  </td>                                                  
  <td>                            
  {{ $service->nombre }}           
  </td>
  <td>
  {{ $service->valor }}   
  </td>
   <td>                            
   <input type="text" name="cantidad">          
  </td>
  <td><input type="checkbox" name="service_id" value={{$service->id}}><td>
 
 
  </tr>

  @endforeach
  </tbody>
</table>  

     



<div class="modal-footer">
<a href="/documents" class="btn btn-secondary"  ">Cerrar</a>
<button type="submit" class="btn btn-primary">Ingresar Nuevo Detalle</button>
</div>  


</form>
</div>
@stop

@section('css')

<link rel="stylesheet" href="/css/admin_custom.css">

@stop



@section('js')

<script> console.log('Hi!'); </script>

@stop