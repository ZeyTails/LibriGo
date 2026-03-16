<x-app-layout>
    @php
        $metaLine = collect([
            'Support pédagogique',
            $supportTypeLabel,
            $resource->category?->name,
        ])->filter()->implode(' · ');
    @endphp

    <div class="bg-white">
        <section class="max-w-[106rem] mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10">
            <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 flex-wrap">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                    <li>/</li>
                    <li><a href="{{ route('catalogue', ['content_type' => 'pedagogical']) }}" wire:navigate class="hover:text-[#282773]">Catalogue</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">{{ $resource->title }}</li>
                </ol>
            </nav>

            <div class="mt-10 mb-[5%] mx-0 lg:mx-[100px] grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-3">
                    <div class="border rounded-xl p-3 bg-white shadow-sm">
                        <div class="w-full aspect-[4/5] bg-[#e6eaf2] overflow-hidden flex items-center justify-center rounded text-slate-400">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-9">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div class="min-w-0">
                            <div class="text-[16px] text-[#419ED1] truncate">{{ $metaLine }}</div>
                            <h1 class="mt-[10px] text-[20px] sm:text-[24px] font-semibold text-[#282773] line-clamp-2">{{ $displayTitle }}</h1>
                            <p class="mt-[15px] text-[13px] text-[#28277380]">
                                {{ $resource->department_code ?: 'Support mis à disposition par l’enseignant.' }}
                            </p>
                        </div>

                        <div class="shrink-0 relative flex items-center gap-2 md:gap-4 flex-nowrap w-full md:w-auto justify-between ml-0 md:ml-auto">
                            <livewire:toggle-pedagogical-list :resource="$resource" :floating="true" wire:key="pedagogical-{{ $resource->id }}" />
                            <button type="button" data-copy-link="{{ $selfUrl }}"
                                class="inline-flex lg:absolute lg:right-0 lg:top-full lg:translate-y-[20px] items-center justify-center w-10 h-10 rounded-full bg-[#F8F8F8] text-[#282773] opacity-50 hover:opacity-80"
                                title="Copier le lien du support" aria-label="Copier le lien du support">
                                <x-heroicon-o-link class="w-[22px] h-[22px]" aria-hidden="true" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-[15px] space-y-[6px]">
                        <p class="text-[14px] text-[#28277380] w-full md:w-[75%]">
                            {{ $resource->description ?: 'Ce support pédagogique est accessible gratuitement dans sa version numérique.' }}
                        </p>
                        <p class="text-[14px] w-full md:w-[75%] text-[#28277380]">
                            Rédigé par {{ $authorName }}, ce document est proposé dans le cadre de votre espace pédagogique.
                        </p>
                    </div>

                    <div class="mt-[28px] flex flex-col md:flex-row md:items-center md:gap-[245px] md:justify-between">
                        <dl class="grid grid-cols-3 gap-x-6 gap-y-3 text-[14px] text-[#282773]">
                            <div>
                                <dt class="text-[#28277380]">Auteur</dt>
                                <dd class="text-[#282773]">{{ $authorName }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#28277380]">Année</dt>
                                <dd class="text-[#282773]">{{ $displayYear ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#28277380]">Format</dt>
                                <dd class="text-[#282773]">Numérique</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-6 h-[2px] bg-[#C0BED580] w-full"></div>

                    <div class="mt-0 pt-6">
                        <div class="flex flex-row flex-nowrap items-start justify-between gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="flex items-start gap-3">
                                <div>
                                    <div class="text-[22px] font-bold text-[#282773]">Gratuit</div>
                                    <div class="mt-1 flex items-center gap-2 text-[13px] text-[#28277380]">
                                        <span>Support numérique</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 sm:gap-4">
                                @if ($resource->is_downloadable && $resourceUrl)
                                    <a href="{{ $resourceUrl }}" download
                                        class="px-6 py-3 rounded-full border border-[#282773] text-[#282773] text-[14px] sm:text-[16px] font-medium hover:bg-gray-50">
                                        Télécharger
                                    </a>
                                @endif

                                @if ($resource->is_readable_online && $resourceUrl)
                                    <a href="{{ $resourceUrl }}" target="_blank" rel="noopener"
                                        class="px-6 py-3 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium hover:bg-[#2f89bb]">
                                        Consulter le support
                                    </a>
                                @elseif (! $resource->is_downloadable || ! $resourceUrl)
                                    <button type="button" disabled
                                        class="px-6 py-3 rounded-[99px] bg-[#419ED1] text-white text-[16px] font-medium opacity-60 cursor-not-allowed">
                                        Support indisponible
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 mb-[2%] md:mx-[10%]">
                <section class="bg-[#F8F8F9] rounded-xl">
                    <div class="px-6 sm:px-8 pt-[40px]">
                        <nav class="flex items-center justify-center gap-6 sm:gap-[100px] text-[16px] font-semibold" data-tabs-nav>
                            <button type="button" data-tab-btn="description"
                                class="py-3 text-[#282773] text-[16px] sm:text-[18px] font-semibold">Description</button>
                            <button type="button" data-tab-btn="product"
                                class="py-3 text-[#28277380] text-[16px] sm:text-[18px] font-semibold">Produit</button>
                            <button type="button" data-tab-btn="attachments"
                                class="py-3 text-[#28277380] text-[16px] sm:text-[18px] font-semibold">Annexes</button>
                        </nav>
                        <div class="mx-auto w-[80%] h-[2px] bg-[#C0BED580] mt-[30px]"></div>
                    </div>

                    <div class="px-6 sm:px-8 pb-16">
                        <div class="flex flex-col items-center text-[#282773]" data-tab-panel="description">
                            <p class="mt-[40px] w-full md:w-[60%] text-[15px]">
                                {{ $resource->description ?: 'Aucune description détaillée n’a encore été ajoutée pour ce support pédagogique.' }}
                            </p>
                            <p class="mt-[20px] w-full md:w-[60%] text-[15px] font-medium text-[#282773]">
                                Enseignant responsable : {{ $authorName }}
                            </p>
                        </div>

                        <div class="hidden" data-tab-panel="product">
                            <div class="mt-[40px] flex justify-center">
                                <div class="grid grid-cols-1 text-[14px] md:text-[15px] text-[#282773] w-full md:w-[60%]">
                                    <dl class="space-y-4">
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Type de document</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $supportTypeLabel }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Format du support</dt>
                                            <dd class="font-medium break-words text-right md:text-left">
                                                Numérique
                                                @if ($resource->page_count)
                                                    | {{ $resource->page_count }} pages
                                                @endif
                                            </dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Taille et extension</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $fileSizeLabel }} & {{ $fileFormatLabel }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Date de publication</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ optional($publishedAt)->format('d/m/Y') ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Langue</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $languageLabel }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Catégorie</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $resource->category?->name ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Filière / Département</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $resource->department_code ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Discipline / ECUE</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $resource->specialization_code ?: '—' }}</dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Niveau / Semestre</dt>
                                            <dd class="font-medium break-words text-right md:text-left">
                                                {{ $resource->level ?: '—' }} / {{ $resource->semester ?: '—' }}
                                            </dd>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 items-start md:flex md:items-center md:justify-between">
                                            <dt class="text-[#282773] font-medium">Nom du fichier</dt>
                                            <dd class="font-medium break-words text-right md:text-left">{{ $resource->original_filename ?: '—' }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <div class="hidden" data-tab-panel="attachments">
                            <div class="mt-[40px] flex justify-center">
                                <div class="w-full md:w-[60%]">
                                    @if ($attachmentItems->isNotEmpty())
                                        <div class="space-y-3">
                                            @foreach ($attachmentItems as $attachment)
                                                <a href="{{ $attachment['url'] ?: '#' }}" @if($attachment['url']) download @endif
                                                    class="flex items-center justify-between gap-4 rounded-xl border border-[#dcdbe7] bg-white px-4 py-4 text-[#282773] hover:border-[#419ED1]">
                                                    <div class="min-w-0">
                                                        <div class="font-medium truncate">{{ $attachment['name'] }}</div>
                                                        <div class="mt-1 text-sm text-[#28277380]">{{ $attachment['format'] }} | {{ $attachment['size'] }}</div>
                                                    </div>
                                                    <span class="text-sm font-medium text-[#419ED1]">Télécharger</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-[15px] text-[#28277380]">Aucune annexe n’est disponible pour ce support.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>
</x-app-layout>

<script>
(() => {
    const initSupportTabs = () => {
        const nav = document.querySelector('[data-tabs-nav]');
        const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));
        if (!nav || panels.length === 0) return;

        const buttons = Array.from(nav.querySelectorAll('[data-tab-btn]'));

        const activate = (key) => {
            buttons.forEach((button) => {
                const isActive = button.getAttribute('data-tab-btn') === key;
                button.classList.toggle('text-[#282773]', isActive);
                button.classList.toggle('text-[#28277380]', !isActive);
            });

            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-tab-panel') !== key);
            });
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => activate(button.getAttribute('data-tab-btn')));
        });

        activate('description');
    };

    const initCopyLink = () => {
        document.querySelectorAll('[data-copy-link]').forEach((button) => {
            button.addEventListener('click', async () => {
                const link = button.getAttribute('data-copy-link');
                if (!link || !navigator.clipboard) return;

                try {
                    await navigator.clipboard.writeText(link);
                    button.classList.add('opacity-100');
                    setTimeout(() => button.classList.remove('opacity-100'), 1200);
                } catch (error) {
                    // Ignore clipboard errors.
                }
            });
        });
    };

    // Popover "Connexion requise" pour le bouton liste pédagogique (invité)
    const initPedagogicalAuthPopover = () => {
        const btn = document.querySelector('[data-requires-auth-pedagogical]');
        const pop = document.getElementById('authPedagogicalPopover');
        if (!btn || !pop) return;

        let open = false;
        let hideTimer = null;

        const show = () => {
            pop.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
            open = true;
            // Positionner correctement en mobile
            const isDesktop = window.matchMedia('(min-width: 1024px)').matches; // lg
            if (!isDesktop) {
                const rect = btn.getBoundingClientRect();
                const viewportW = window.innerWidth || document.documentElement.clientWidth;
                const pad = 8; // marge écran
                const width = 260; // w-[260px]
                let left = rect.right - width;
                left = Math.max(pad, Math.min(viewportW - pad - width, left));
                pop.style.position = 'fixed';
                pop.style.top = `${Math.round(rect.bottom + 12)}px`;
                pop.style.left = `${Math.round(left)}px`;
                pop.style.right = 'auto';
                pop.style.transform = 'none';
            }
            clearTimeout(hideTimer);
            hideTimer = setTimeout(hide, 2500);
        };
        const hide = () => {
            pop.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            open = false;
            pop.style.position = '';
            pop.style.top = '';
            pop.style.left = '';
            pop.style.right = '';
            pop.style.transform = '';
        };

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            open ? hide() : show();
        });
        document.addEventListener('click', (e) => {
            if (!open) return;
            const t = e.target;
            if (t && t.closest && (t.closest('[data-requires-auth-pedagogical]') || t.closest('[data-auth-popover-pedagogical]')))
                return;
            hide();
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initSupportTabs();
            initCopyLink();
            initPedagogicalAuthPopover();
        });
    } else {
        initSupportTabs();
        initCopyLink();
        initPedagogicalAuthPopover();
    }
})();
</script>
