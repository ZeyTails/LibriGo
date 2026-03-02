<footer class="bg-white">
    {{-- 1350px --}}
    <div class="mx-auto w-full xl:max-w-[1218px] 2xl:max-w-[1350px] px-4 sm:px-6 lg:px-8 2xl:px-0">
        <!-- Petite ligne de séparation en haut -->
        <div class="w-full h-px bg-[#d9d9d9] mt-[20px]"></div>

        <!-- Logo au centre avec petit bouton (mobile) -->
        <div class="relative flex items-center justify-center mt-[40px] mb-[10px]">
            <button id="footerToggle" type="button" aria-expanded="false" aria-label="Afficher plus"
                class="md:hidden absolute top-1/2 -translate-y-1/2 right-[calc(50%-108px)] inline-flex items-center justify-center w-9 h-9  text-[#333333]">
                <svg id="footerToggleIcon" class="w-4 h-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                </svg>
            </button>
            <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo" class="w-[123px] h-auto select-none" loading="lazy">
        </div>

        <!-- Colonnes : version mobile simple, extensible -->
        <div id="footerGrid" class=" footer-extra grid grid-cols-1 justify-items-center gap-x-6 gap-y-6 sm:gap-x-8 pt-[30px] sm:gap-y-8 md:grid-cols-5 md:justify-items-start md:gap-x-16 md:gap-y-10">
            <!-- Colonne 1 (toujours visible sur mobile) -->
            <div id="usefulLinksCol" class="text-center md:text-left mx-auto md:mx-0 footer-extra md:block">
                <h3 class="text-[16px] font-normal text-[#333333]">Liens utiles</h3>
                <ul id="usefulLinks" class="mt-2 flex flex-wrap justify-center gap-x-4 gap-y-2 md:block md:space-y-2">
                    <li><a href="/catalogue" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">Catalogue</a></li>
                    <li><a href="#" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">Mes favoris</a></li>
                    <li><a href="#" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">Mon historique</a></li>
                    <li><a href="#" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">Mes emprunts</a></li>
                    <li><a href="#" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">Mon compte</a></li>
                </ul>
            </div>

            <!-- Colonne 2 (cachée sur mobile) -->
            <div class="footer-extra hidden md:block">
                <h3 class="text-[16px] font-normal text-[#333333]">Découvrir</h3>
                <ul class="mt-2 space-y-2">
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Comment ça marche</a></li>
                    <li><a href="{{ route('about') }}" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">À propos de la bibliothèque</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">L’équipe projet</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Partenaires & éditeurs</a></li>
                </ul>
            </div>

            <!-- Colonne 3 (cachée sur mobile) -->
            <div class="footer-extra hidden md:block">
                <h3 class="text-[16px] font-normal text-[#333333]">Aide & support</h3>
                <ul class="mt-2 space-y-2">
                    <li><a href="{{ route('faq') }}" wire:navigate class="text-[14px] text-[#666666] hover:text-[#333333]">FAQ</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Contactez-nous</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Livraison / Retrait</a></li>
                </ul>
            </div>

            <!-- Colonne 4 (cachée sur mobile) -->
            <div class="footer-extra hidden md:block">
                <h3 class="text-[16px] font-normal text-[#333333]">Légal</h3>
                <ul class="mt-2 space-y-2">
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Conditions générales de location</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Politique de confidentialité</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Mentions légales</a></li>
                    <li><a href="#" class="text-[14px] text-[#666666] hover:text-[#333333]">Politique de téléchargement</a></li>
                </ul>
            </div>

            <!-- Colonne 5 : Newsletter (cachée sur mobile; prend 2 colonnes quand ouvert) -->
            <div class="footer-extra hidden md:block col-span-2 md:col-span-1">
                <h3 class="text-[16px] font-normal text-[#34343F]">Newsletters</h3>
                <p class="mt-[13px] text-[14px] font-normal text-[#666666]">
                    Recevez chaque semaine nos meilleures recommandations et les promotions sur nos livres
                </p>
                <form class="mt-[12px]" onsubmit="event.preventDefault();">
                    <div class="relative w-full sm:w-auto inline-block">
                        <input type="email" name="newsletter_email" placeholder="Entrez votre email"
                            class="w-full text-[14px] text-[#666666] placeholder-[#666666] bg-white border border-[#419ED1] rounded-[10px] py-[10px] pl-[20px] pr-[80px] focus:outline-none focus:ring-0 focus:border-[#419ED1] min-w-[240px]">
                        <!-- Icon button inside input (Telegram-like) -->
                        <button type="submit" aria-label="S’abonner"
                            class="absolute right-[0px] top-1/2 -translate-y-1/2 h-[45px] w-[45px] inline-flex items-center justify-center rounded-[10px] bg-[#419ED1] text-white hover:bg-[#2B82B2] transition-colors">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor" aria-hidden="true">
                                <path d="M21.944 2.513a1.2 1.2 0 0 0-1.27-.19L2.66 10.39a1.2 1.2 0 0 0 .09 2.24l4.9 1.67 1.87 5.98a1.2 1.2 0 0 0 2.03.44l3.02-3.37 4.73 3.45a1.2 1.2 0 0 0 1.9-.74l2.6-15.34a1.2 1.2 0 0 0-.85-1.36ZM8.2 12.61l9.86-6.09-7.68 7.53-.3 3.3-1.88-4.74Z"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toggle button (mobile only) -->
        

        <!-- Between columns and bottom separator -->
        <div class="footer-extra mt-[28px] hidden w-full h-px bg-[#d9d9d9]"></div>

        <!-- Bottom bar -->
        <div class="py-[20px] md:px-[130px]">
            <div class="grid items-center gap-y-4 md:grid-cols-3">
                <!-- Left: copyright -->
                <div class="md:justify-self-start justify-self-center">
                    <p class="text-[14px] text-[#333333]">© 2025 LibriGo. Tous droits réservés.</p>
                </div>

                <!-- Middle: bottom links -->
                <div class="flex items-center justify-center gap-8">
                    <a href="#" class="text-[14px] text-[#333333] hover:text-[#000]">Aide</a>
                    <a href="#" class="text-[14px] text-[#333333] hover:text-[#000]">Vie privée</a>
                    <a href="#" class="text-[14px] text-[#333333] hover:text-[#000]">Termes</a>
                </div>

                <!-- Right: social icons -->
                <div class="flex items-center justify-center md:justify-end gap-6 text-[#666666]">
                    <!-- Facebook -->
                    <a href="#" aria-label="Facebook" class="hover:text-[#333333]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5.01 3.66 9.17 8.44 9.93v-7.02H7.9v-2.91h2.54V9.41c0-2.5 1.49-3.88 3.77-3.88 1.09 0 2.23.2 2.23.2v2.45h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.93z"/>
                        </svg>
                    </a>
                    <!-- Twitter/X -->
                    <a href="#" aria-label="Twitter" class="hover:text-[#333333]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M3 3l7.29 9.93L3.42 21h2.32l5.85-6.63L15.69 21H21l-7.36-9.98L20.58 3h-2.32l-5.47 6.2L8.31 3H3z"/>
                        </svg>
                    </a>
                    <!-- Instagram -->
                    <a href="#" aria-label="Instagram" class="hover:text-[#333333]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h10zm-5 3.5A5.5 5.5 0 1 0 17.5 13 5.506 5.506 0 0 0 12 7.5zm0 2A3.5 3.5 0 1 1 8.5 13 3.5 3.5 0 0 1 12 9.5zM18 6.25a1.25 1.25 0 1 0 1.25 1.25A1.25 1.25 0 0 0 18 6.25z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    (function () {
        const btn = document.getElementById('footerToggle');
        const icon = document.getElementById('footerToggleIcon');
        const grid = document.getElementById('footerGrid');
        const extras = Array.from(document.querySelectorAll('.footer-extra'));
        const useful = document.getElementById('usefulLinks');
        const usefulCol = document.getElementById('usefulLinksCol');
        if (!btn || !grid) return;

        const setExpanded = (expanded) => {
            btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            btn.setAttribute('aria-label', expanded ? 'Réduire' : 'Afficher plus');
            icon.style.transform = expanded ? 'rotate(180deg)' : 'rotate(0deg)';
            extras.forEach(el => el.classList.toggle('hidden', !expanded));
            grid.classList.toggle('grid-cols-2', expanded);
            if (useful && usefulCol) {
                if (expanded) {
                    useful.classList.remove('flex','flex-wrap','justify-center','gap-x-4','gap-y-2');
                    useful.classList.add('block','space-y-2');
                    usefulCol.classList.remove('text-center');
                    usefulCol.classList.add('text-left');
                } else {
                    useful.classList.add('flex','flex-wrap','justify-center','gap-x-4','gap-y-2');
                    useful.classList.remove('block','space-y-2');
                    usefulCol.classList.add('text-center');
                    usefulCol.classList.remove('text-left');
                }
            }
        };

        let expanded = false;
        btn.addEventListener('click', () => {
            expanded = !expanded;
            setExpanded(expanded);
            // Petit défilement auto sur mobile quand on ouvre
            if (expanded && window.matchMedia('(max-width: 767px)').matches) {
                setTimeout(() => {
                    try {
                        const rect = grid.getBoundingClientRect();
                        const top = rect.top + window.pageYOffset - 24; // small offset
                        window.scrollTo({ top, behavior: 'smooth' });
                    } catch (_) { /* ignore */ }
                }, 60);
            }
        });

        // Sur ordi, on affiche tout tout le temps
        const mq = window.matchMedia('(min-width: 768px)');
        const handleMQ = () => {
            if (mq.matches) {
                extras.forEach(el => el.classList.remove('hidden'));
                grid.classList.remove('grid-cols-2');
                btn.style.display = 'none';
            } else {
                btn.style.display = '';
                setExpanded(expanded);
            }
        };
        handleMQ();
        mq.addEventListener('change', handleMQ);
    })();
</script>
