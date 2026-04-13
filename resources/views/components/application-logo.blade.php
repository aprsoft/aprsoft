
@if(tenant())
    <div class="flex flex-col items-center gap-1 ">
        <img
            src="/imagenes/gota-de-agua.png"
            alt="Logo"
            class="w-12 h-12  mt-2"
        >

        <span class="text-[14px] font-semibold text-gray-600 tracking-wide uppercase">
            {{ tenant()->id }}
        </span>
    </div>
@endif


