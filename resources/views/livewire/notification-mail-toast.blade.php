
<div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (!window.Livewire) {
            console.error('Livewire no está cargado');
            return;
        }else{
            console.log('Livewire si no está cargado');
        }
        console.log('Echo JS cargado');
        Echo.channel('user-channel')
            .listen('.user-email-sent', (e) => {
                console.log('Evento recibido por Echo:', e);
                Livewire.dispatch('user-email-sent', { message: e.message });
            });
    });
</script>
