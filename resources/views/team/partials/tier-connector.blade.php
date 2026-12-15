@php
    $hasBranches = $hasBranches ?? false;
@endphp

<div class="my-5 flex w-full flex-col items-center" aria-hidden="true">
    <span class="h-6 w-0.5 rounded-t-full bg-[#0B2559]/25"></span>

    @if($hasBranches)
        <div class="relative flex h-2.5 w-full items-center justify-center">
            <span class="hidden h-0.5 w-2/3 max-w-xl rounded-full bg-gradient-to-r from-transparent via-[#0B2559]/25 to-transparent sm:block"></span>
            <span class="relative z-10 h-2.5 w-2.5 rounded-full bg-[#FED804] ring-4 ring-[#0B2559]/10"></span>
        </div>
        <span class="h-6 w-0.5 rounded-b-full bg-[#0B2559]/25"></span>
    @else
        <span class="h-2.5 w-2.5 rounded-full bg-[#FED804] ring-4 ring-[#0B2559]/10"></span>
        <span class="h-4 w-0.5 rounded-b-full bg-[#0B2559]/25"></span>
    @endif
</div>
