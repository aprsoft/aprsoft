<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">           
            {{-- <x-heroicon-o-home class="w-6 h-6" /> --}}
            @if (isset($customer))
                Listado de documentos por pagar cliente : {{$customer->fullName}}
            @else (isset($customer))
                Listado de documentos por pagar medidor : {{$meter->numero_medidor}}
            @endif
            
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mt-4">                         
                        {{-- CONTAINER --}}

                            <div class="max-w-7xl mx-auto px-6 py-6">

                                {{-- HEADER --}}
                                <div class="border-b border-green-600 pb-6 mb-6">
                                   

                                    <div class="space-y-2 text-gray-600">
                                        

                                        <div class="flex items-center gap-3">
                                            <i class="fa-solid fa-user"></i>
                                            <span>{{ $meter->customer->first()->fullName }}</span>
                                        </div>

                                        <div class="flex items-center justify-between gap-3">
                                            <div id="email_medidor" class="flex items-center gap-3">
                                                <i class="fa-solid fa-envelope"></i>
                                                <span>{{ $meter->email_medidor ?? '' }}</span>
                                            </div>

                                            <button
                                                type="button"
                                                class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700"
                                                data-toggle="modal"
                                                data-target="#email_medidor_modal">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- FORM --}}
                                <form action="{{ route('payments.store') }}" id="frm_payment" method="POST">
                                    @csrf

                                    <div class="grid grid-cols-12 gap-6">

                                        {{-- TABLA DOCUMENTOS --}}
                                            <div class="col-span-12 lg:col-span-8">
                                                <div class="overflow-x-auto">
                                                    <table id="documentPaymentCustomer" class="min-w-full border border-gray-300 text-sm">
                                                        <thead class="bg-gray-100 text-gray-700">
                                                            <tr>
                                                                <th class="p-2">ID</th>
                                                                <th class="p-2">Medidor</th>
                                                                <th class="p-2">F. Emisión</th>
                                                                <th class="p-2">Estado</th>
                                                                <th class="p-2">Detalle</th>
                                                                <th class="p-2">Folio</th>
                                                                <th class="p-2">Total</th>
                                                                <th class="p-2 text-center">
                                                                    <div class="flex items-center justify-center gap-2">
                                                                        <input id="check_todos" type="checkbox">
                                                                        <span>Acciones</span>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="data"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        {{-- FIN TABLA DOCUMENTOS --}}

                                        {{-- COLUMNA PAGOS --}}
                                            <div class="col-span-12 lg:col-span-4 space-y-6">

                                                {{-- FORMA / FECHA --}}
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium">Forma de Pago</label>
                                                        <select id="selector_forma_pago" name="forma_pago"
                                                            class="w-full border rounded px-3 py-2">
                                                            <option value="1" selected>EFECTIVO</option>
                                                            <option value="6">TARJETA DÉBITO</option>
                                                            <option value="2">TRANSFERENCIA</option>
                                                            <option value="3">CRÉDITO</option>
                                                            <option value="4">CHEQUE</option>
                                                            <option value="5">DEPÓSITO</option>
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium">Fecha de Pago</label>
                                                        <input type="date" name="fecha"
                                                            value="{{ date('Y-m-d') }}"
                                                            class="w-full border rounded px-3 py-2">
                                                    </div>
                                                </div>

                                                {{-- DESCUENTO --}}
                                                <div class="grid grid-cols-2 gap-4 items-center">
                                                    <div class="flex items-center gap-2">
                                                        <input id="check_descuento" type="checkbox"
                                                            class="h-4 w-4 text-green-600">
                                                        <label>Descuento</label>
                                                    </div>

                                                    <input id="input_descuento" name="descuento"
                                                        class="border rounded px-3 py-2 hidden moneda descuento">
                                                </div>

                                                <input id="input_detalle" name="detalle"
                                                    class="border rounded px-3 py-2 hidden"
                                                    placeholder="Detalle del descuento">

                                                {{-- TOTAL --}}
                                                <div>
                                                    <label class="block text-sm font-medium">Total</label>
                                                    <input id="monto" readonly
                                                        class="w-full border rounded px-3 py-2 moneda">
                                                </div>

                                                {{-- EFECTIVO / VUELTO --}}
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label>Efectivo</label>
                                                        <input id="efectivo"
                                                            class="w-full border rounded px-3 py-2 moneda">
                                                    </div>

                                                    <div>
                                                        <label>Vuelto</label>
                                                        <input id="vuelto" readonly
                                                            class="w-full border rounded px-3 py-2 moneda">
                                                    </div>
                                                </div>

                                                {{-- TRANSACCIÓN --}}
                                                <div id="fila_transaccion" class="hidden">
                                                    <label>N° Transacción</label>
                                                    <input id="numero_comprobante" name="numero_comprobante"
                                                        class="w-full border rounded px-3 py-2">
                                                </div>

                                                {{-- PAGAR --}}
                                                <button type="submit"
                                                    class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700 flex items-center justify-center gap-2">
                                                    <i class="fa-solid fa-sack-dollar"></i>
                                                    Pagar
                                                </button>
                                            </div>
                                        {{-- FIN COLUMNA PAGOS --}}

                                    </div>
                                </form>
                            </div>

                        {{-- END CONTAINER --}}    
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- @push('scripts')

        <script>
            $(document).ready(function() {



                $('#documentPaymentCustomer').DataTable({
                    scrollY:        '500px',
                    scrollCollapse: true,
                    paging:         false,
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    dom: 'Btip',
                    ajax: "{{route('documents.payment.meter.index',$meter->id)}}",
                    dataType: 'json',
                    type: "GET",
                    lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
                    order: [0,"desc" ],
                    columns: [
                        {data: 'id',visible:false,className:'text-center'},
                        {data: 'numero_medidor',responsivePriority: 2, targets: 1,className:'text-center'},
                        {data: 'fecha_emision',className:'text-center'},
                        {data: 'estado'},
                        {data: 'detalle'},
                        {data: 'folio'},
                        {data: 'total',responsivePriority: 3, targets: 2,render: $.fn.dataTable.render.number( '.','.',0, '$' ),className:'text-center'},
                        {data: 'action',responsivePriority: 1, targets: 0, name: 'action', orderable: false, searchable: false,className:'text-center'},
                    ],
                });

                

                function limpiarFormatoMoneda()  {
                    $(".moneda").each(function(){
                    $(this).val($(this).val().replace(/[$.]/g,''));
                    });
                }

                function crearformatoMoneda() {
                    $(".moneda").each(function(){

                    $(this).val('$'+$(this).val().replace(/\D/g, "")
                    .replace(/([0-9])([0-9]{3})$/, '$1.$2')
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, "."));
                    });
                }

                function limpiarEfectivoVuelto() {
                    $('#efectivo').val('');
                    $('#vuelto').val('');
                }

                function calcular() {

                    limpiarFormatoMoneda();
                    let tot = $('#monto');
                    let descuento= parseInt( ($('.descuento').val()==='')? 0:$('.descuento').val());
                    tot.val(0);
                    $('.check_montos').each(function(){

                        if($(this).hasClass('check_montos')){
                        tot.val(($(this).is(':checked') ? parseFloat($(this).attr('monto')) : 0) + parseFloat(tot.val()) );
                            //+  $('#descuento').is(':checked')? parseFloat(descuento*-1):0
                            console.log(1);
                        }
                        else{
                            tot.val(parseFloat(tot.val()) + (isNaN(parseFloat($(this).val())) ? 0 : parseFloat($(this).val())));
                        }
                    });
                    tot.val(parseFloat(tot.val())-parseInt(descuento));
                    crearformatoMoneda();
                }

                $(document).on('keyup','#efectivo',function(e) {

                    limpiarFormatoMoneda();
                    let total=$('#monto').val();
                    let efectivo=$('#efectivo').val();
                    let vuelto=$('#vuelto').val(0);
                    vuelto.val(efectivo-total);
                    if(e.keyCode == 8) {
                    $('#vuelto').val('');
                    $('#efectivo').val('');
                    }
                    crearformatoMoneda();
                });

                $(document).on('click keyup','.check_montos,.descuento',function(){

                    if ($(".check_montos").length == $(".check_montos:checked").length){
                        $("#check_todos").prop("checked", true);
                    } else {
                        $("#check_todos").prop("checked", false);
                        // $('#check_descuento').prop("checked", false);
                    }

                    if ($(".check_montos:checked").length==0){
                        $('#check_descuento').prop("checked", false);
                        $('#input_descuento').prop("disabled", true);
                        $('#input_descuento').hide();
                        $('#input_descuento').val('');
                        $('#efectivo').val('');
                        $('#vuelto').val('');
                    }
                    limpiarEfectivoVuelto()
                    calcular();
                });

                $('#check_descuento').on('change',function(e){

                    if ($('.check_montos:checked').length === 0){
                        e.preventDefault();
                        Swal.fire({
                        icon:'error',
                        title:'Error',
                        text:'Debe elegir al menos un documento de pago para aplicar un descuento',
                        })
                        $('#check_descuento').prop('checked',false)
                    }else{
                        if (this.checked){
                            $("#input_descuento").show();
                            $('#input_descuento').prop("disabled", false);
                            $('#input_descuento').focus().select();
                            $("#input_detalle").show();
                            $('#input_detalle').prop("disabled", false);

                            calcular();
                        }
                        else{
                            $('#input_descuento').hide();
                            $('#input_descuento').val('');
                            $("#input_detalle").hide();
                            $('#input_detalle').prop("disabled", true);
                            $('#detalle').val('');
                            $('#monto').val(0);
                            $('#efectivo').val(0);
                            $('#vuelto').val(0);

                            calcular();
                        }
                    }
                });



                $('#frm_email_meter_update').submit(function(e){
                e.preventDefault();

                    $.ajax({
                    data: $('#frm_email_meter_update').serialize(),
                    url: "{{route('meters.email.update',$meter->id)}}",
                    type: "POST",
                    dataType: 'json',
                    success:function(response) {
                        $('#email_medidor').html('<i class="fa-solid fa-envelope  px-3"></i>'+response.mensaje);
                        $('#btn_cerrar_modal').trigger('click');
                            
                    },
                    error: function(xhr, status, error,message) {
                        // Código a ejecutar si ocurre un error
                        // alert('Error: ' + xhr.status + ' - ' + error);
                        $('#input_email_medidor').val('');
                        $('#alert').empty();
                        $('#alert').append("<p>El @mail ingresado es incorrecto, intentelo nuevamente.</p>");
                        $('#alert').show();
                        $("#input_email_medidor").focus();
                        // console.log('Error: ' + xhr.status + ' - ' + error+message);
                    }
                });

                });

                // $('#frm_payment').submit(function(e) {
                //     console.log(888);
                //     if ($('.check_montos:checked').length === 0) {
                //         e.preventDefault();
                //         Swal.fire({
                //         icon: 'error',
                //         title: 'Error',
                //         text: 'Debe elegir al menos un documento de pago',
                //         })
                //     }
                //     else{
                //         var indice_pago = $('#selector_forma_pago').val();
                //         var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                //         e.preventDefault();
                //         Swal.fire({
                //                 title: 'Esta seguro que desea Realizar el pago ?',
                //                 text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                //                 icon: 'warning',
                //                 showCancelButton: true,
                //                 cancelButtonText:'Cancelar',
                //                 confirmButtonColor: '#5cb85c',
                //                 cancelButtonColor: '#d33',
                //                 confirmButtonText: 'Si, Confirmar pago'
                //             }).then((result)=>{
                //             if (result.isConfirmed) {
                //                 // this.submit()
                //                  const formData = new FormData(document.getElementById('frm_payment'));
                //                 //  const formData = new FormData(this);

                //                 $.ajax({
                //                     url: "{{ route('payments.store') }}", // Asegúrate de usar la ruta correcta
                //                     method: "POST",
                //                     data: $('#frm_payment').serialize(),
                //                     // data: formData,
                //                     // processData: false,
                //                     // contentType: false,                         
                //                     success: function(response) {
                //                         console.log(response.payment_id);
                //                         // Abrir PDF en nueva pestaña                


                //                         window.open('/impresiones/' + response.payment_id + '/comprobante', '_blank');
                //                         //Redirigir o mostrar mensaje en la misma ventana
                //                         window.location.href = "{{ route('payments.index') }}";
                //                     },
                //                     error: function(xhr) {
                //                         alert("Ocurrió un error al guardar el pago.");
                //                     }
                //                 });
                //             }
                //         })
                //     }
                // });

                $('#frm_payment').submit(function(e){
                    if ($('.check_montos:checked').length === 0) {
                        e.preventDefault();
                        Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Debe elegir al menos un documento de pago',
                        })
                    }
                    else{
                        var indice_pago = $('#selector_forma_pago').val();
                        var metodo_pago = ["EFECTIVO", "TRANSFERENCIA BANCARIA", "CREDITO","CHEQUE","DEPOSITO"];
                        e.preventDefault();
                        Swal.fire({
                                title: 'Esta seguro que desea Realizar el pago ?',
                                text: "Metodo Pago:"+ metodo_pago[indice_pago - 1],
                                icon: 'warning',
                                showCancelButton: true,
                                cancelButtonText:'Cancelar',
                                confirmButtonColor: '#5cb85c',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Si, Confirmar pago'
                            }).then((result)=>{
                            if (result.value){
                                this.submit()
                            }
                        })
                    }
                });

                $("#check_todos").click(function(){
                    $(".check_montos").prop("checked", this.checked);

                        if(!(this.checked)){
                            $('#input_descuento').prop("disabled", true);
                            $('#input_descuento').hide();
                            $('#input_descuento').val('');
                            $('#check_descuento').prop('cheked',false);
                        }
                        calcular();
                });

                $("#selector_forma_pago").change(function(){

                    if ($(this).val()==='1') {

                        $("#fila_efectivo").css('visibility','visible');
                        $("#fila_vuelto").css('visibility','visible');
                        $("#fila_transaccion").hide();
                    }else if ($(this).val()==='6') {

                        $("#fila_efectivo").css('visibility','hidden');
                        $("#fila_vuelto").css('visibility','hidden');
                        $("#fila_transaccion").show();
                    }
                    else {
                        $("#fila_efectivo").css('visibility','hidden');
                        $("#fila_vuelto").css('visibility','hidden');
                        $("#fila_transaccion").hide()
                    }
                });

                $('.input_numero').keypress(function(tecla) {
                    if(tecla.charCode < 48 || tecla.charCode > 57) return false;
                });
            });
    </script>
        
    @endpush --}}
</x-app-layout>
