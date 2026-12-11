{{--
    Site header, shared by every page.
    Below the lg breakpoint (1024px) the links fold into a menu opened by the button.
    Works without JavaScript too: the menu is a <details> element.
--}}
@php
    $links = [
        ['href' => './guidelines',       'label' => 'Submission Guidelines',   'match' => 'guidelines'],
        ['href' => './registration',     'label' => 'Registration Guidelines', 'match' => 'registration'],
        ['href' => './program-schedule', 'label' => 'Program Schedule',        'match' => 'program-schedule'],
        ['href' => './committee',        'label' => 'Committees',              'match' => 'committee'],
    ];
@endphp
<nav class="sticky top-0 z-50 w-full bg-primary shadow-lg rounded-b-3xl" aria-label="Main">
    <div class="mx-auto flex items-center justify-between px-5 py-3 sm:px-8 lg:max-w-7xl lg:px-4 lg:py-4">
        <a href="./" class="shrink-0">
            <img class="h-14 w-auto transition-transform duration-300 hover:scale-105" src="./assets/img/logo-icts-2027.png" alt="ICTS 2027 home" width="56" height="56" />
        </a>

        {{-- Desktop links --}}
        <ul class="hidden lg:flex lg:items-center lg:space-x-12 xl:space-x-16">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link['href'] }}"
                       @if (request()->is($link['match'])) aria-current="page" @endif
                       class="font-space text-lg font-bold transition-colors duration-200 {{ request()->is($link['match']) ? 'text-secondary' : 'text-white hover:text-secondary' }}">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Mobile menu --}}
        <details class="group lg:hidden" id="site-menu">
            <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-xl text-white ring-1 ring-white/30 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary [&::-webkit-details-marker]:hidden"
                     aria-label="Open menu">
                <svg class="h-6 w-6 group-open:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg class="hidden h-6 w-6 group-open:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </summary>
            <ul class="absolute inset-x-0 top-full mx-4 mt-2 space-y-1 rounded-2xl bg-primary p-3 shadow-xl ring-1 ring-white/10">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ $link['href'] }}"
                           @if (request()->is($link['match'])) aria-current="page" @endif
                           class="block rounded-xl px-4 py-3 font-space text-base font-bold {{ request()->is($link['match']) ? 'bg-white/10 text-secondary' : 'text-white hover:bg-white/10' }}">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </details>
    </div>
</nav>
<script>
    // Close the mobile menu after a tap outside it or a resize to desktop width.
    (function () {
        var menu = document.getElementById('site-menu');
        if (!menu) return;
        document.addEventListener('click', function (e) { if (menu.open && !menu.contains(e.target)) menu.open = false; });
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (e) { if (e.matches) menu.open = false; });
    })();
</script>
