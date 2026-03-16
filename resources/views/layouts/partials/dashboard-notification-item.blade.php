@php
    $extraClasses = $extraClasses ?? '';
@endphp

<a
    href="{{ $notification['href'] }}"
    wire:navigate
    class="dashboard-notification-item block px-5 py-4 transition hover:bg-[#F8FBFF] {{ $extraClasses }}"
    data-dashboard-notification-id="{{ $notification['id'] }}"
    data-read="0"
>
    <div class="flex gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[#C9CEDD] bg-white text-[#8688A5]">
            @switch($notification['kind'])
                @case('loan')
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M10 5.833V10L12.917 11.667M17.5 10A7.5 7.5 0 115 3.505" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @break
                @case('payment')
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <rect x="2.5" y="4.167" width="15" height="11.667" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M2.5 8.333H17.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    @break
                @case('ebook')
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M5.833 3.333h6.25a2.917 2.917 0 012.917 2.917v9.584a.833.833 0 01-1.213.74 4.264 4.264 0 00-3.954 0 .833.833 0 01-.666 0 4.264 4.264 0 00-3.954 0A.833.833 0 014 15.834V5.167a1.834 1.834 0 011.833-1.834Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M7.083 7.083h4.584M7.083 9.583h4.584" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    @break
                @case('availability')
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4.167 5A1.667 1.667 0 015.833 3.333h8.334A1.667 1.667 0 0115.833 5v10a1.667 1.667 0 01-1.666 1.667H5.833A1.667 1.667 0 014.167 15V5Z" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M7.083 6.667h5.834M7.083 10h5.834M7.083 13.333h3.334" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    @break
                @default
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M10 2.917a4.583 4.583 0 00-4.583 4.583v2.158c0 .458-.182.897-.505 1.221L3.75 12.042h12.5l-1.162-1.163a1.726 1.726 0 01-.505-1.22V7.5A4.583 4.583 0 0010 2.917Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M7.917 15.417a2.083 2.083 0 004.166 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
            @endswitch
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="flex items-center gap-2 text-[0.97rem] font-semibold text-[#17195B]">
                        <span class="dashboard-notification-dot h-1.5 w-1.5 rounded-full bg-[#3FA4DB]"></span>
                        <span class="truncate">{{ $notification['title'] }}</span>
                    </p>
                </div>
                <span class="shrink-0 text-xs text-[#8B8FB0]">{{ $notification['time_label'] }}</span>
            </div>

            <p class="mt-2 text-[0.92rem] leading-5 text-[#707596]">
                {{ $notification['message'] }}
            </p>
        </div>
    </div>
</a>
