<x-app-layout>
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <nav class="text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773] transition">Accueil</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">À propos</li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-3 gap-8 items-start">
                <div>
                    <p class="inline-flex items-center rounded-full border border-[#419ED1]/30 bg-[#419ED1]/5 px-3 py-1 text-xs font-semibold tracking-wide text-[#419ED1]">
                        PROJET TUTORÉ • L3 ESGIS
                    </p>
                    <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-[#282773] leading-tight">
                        À propos de LibriGo
                    </h1>
                    <p class="mt-5 text-base text-gray-700 leading-relaxed">
                        LibriGo est une application web de gestion et de lecture de livres, développée avec Laravel.
                        Le projet a été réalisé dans le cadre d'un projet tutoré en L3 à l'ESGIS, pour matérialiser
                        les compétences acquises pendant notre cursus.
                    </p>
                    <p class="mt-3 text-base text-gray-700 leading-relaxed">
                        L'objectif est simple: proposer une plateforme unique pour consulter, emprunter et lire des livres
                        physiques et numériques, avec une expérience fluide.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3 lg:col-span-3">
                        <a href="{{ route('catalogue') }}" wire:navigate class="inline-flex items-center gap-2 rounded-lg bg-[#282773] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1f1f5d] transition">
                            Explorer le catalogue
                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                        </a>
                        <a href="{{ route('faq') }}" wire:navigate class="inline-flex items-center gap-2 rounded-lg border border-[#419ED1]/40 bg-white px-5 py-3 text-sm font-semibold text-[#419ED1] hover:bg-[#419ED1]/10 transition">
                            Voir la FAQ
                            <x-heroicon-o-question-mark-circle class="w-4 h-4" />
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2 grid sm:grid-cols-2 gap-5">
                    <div class="rounded-2xl border border-[#419ED1]/20 bg-[#f8fbff] p-6">
                        <h2 class="text-lg font-bold text-[#282773]">Pourquoi LibriGo ?</h2>
                        <p class="mt-3 text-sm text-gray-700 leading-relaxed">
                            Faciliter l'accès aux livres en combinant achat numérique et emprunt physique sur une même plateforme.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-[#419ED1]/20 bg-white p-6">
                        <h2 class="text-lg font-bold text-[#282773]">Orientation pédagogique</h2>
                        <p class="mt-3 text-sm text-gray-700 leading-relaxed">
                            Projet étudiant à vocation personnelle et pédagogique, conçu et amélioré progressivement.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <h2 class="text-2xl sm:text-3xl font-bold text-[#282773]">Fonctionnalités principales</h2>
            <p class="mt-3 text-gray-600 max-w-3xl">
                LibriGo propose une base solide pour la lecture numérique et la gestion d'un catalogue moderne.
            </p>

            <div class="mt-8 grid md:grid-cols-2 gap-5">
                <article class="rounded-2xl border border-gray-100 bg-[#f8fbff] p-6">
                    <h3 class="text-base font-bold text-[#282773]">Authentification et compte</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Connexion classique, Google OAuth et gestion du profil utilisateur.</p>
                </article>
                <article class="rounded-2xl border border-gray-100 bg-white p-6">
                    <h3 class="text-base font-bold text-[#282773]">Catalogue et recherche</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Parcours des livres avec filtres, détails et navigation fluide sans rechargement.</p>
                </article>
                <article class="rounded-2xl border border-gray-100 bg-white p-6">
                    <h3 class="text-base font-bold text-[#282773]">Lecture intégrée</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Lecteur PDF et EPUB directement dans le navigateur avec suivi de progression.</p>
                </article>
                <article class="rounded-2xl border border-gray-100 bg-[#f8fbff] p-6">
                    <h3 class="text-base font-bold text-[#282773]">Notifications et e-mails</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">Système in-app (cloche) et notifications e-mail pour le suivi des actions importantes.</p>
                </article>
            </div>

            <div class="mt-14">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#282773]">Comment LibriGo fonctionne</h2>
                <p class="mt-3 text-gray-600 max-w-3xl">Un parcours simple, de la découverte à la lecture.</p>

                <div class="mt-8 grid md:grid-cols-3 gap-6">
                    <div class="relative rounded-2xl border border-[#419ED1]/20 bg-white p-6">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#282773] text-white text-sm font-bold">1</span>
                        <h3 class="mt-4 font-semibold text-[#282773]">Découvrir</h3>
                        <p class="mt-2 text-sm text-gray-600">Parcourez le catalogue par catégorie, recherche ou suggestions.</p>
                    </div>
                    <div class="relative rounded-2xl border border-[#419ED1]/20 bg-white p-6">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#282773] text-white text-sm font-bold">2</span>
                        <h3 class="mt-4 font-semibold text-[#282773]">Choisir</h3>
                        <p class="mt-2 text-sm text-gray-600">Empruntez un livre physique ou achetez sa version numérique selon votre besoin.</p>
                    </div>
                    <div class="relative rounded-2xl border border-[#419ED1]/20 bg-white p-6">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#282773] text-white text-sm font-bold">3</span>
                        <h3 class="mt-4 font-semibold text-[#282773]">Lire partout</h3>
                        <p class="mt-2 text-sm text-gray-600">Retrouvez votre progression automatiquement sur mobile et ordinateur.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#282773] text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid lg:grid-cols-3 gap-8 items-start">
                <div class="lg:col-span-2">
                    <h2 class="text-2xl sm:text-3xl font-bold">Un projet en évolution continue</h2>
                    <p class="mt-4 text-white/85 leading-relaxed max-w-3xl">
                        LibriGo continue d'évoluer à partir des retours utilisateurs et des objectifs pédagogiques du projet tutoré.
                        Nous améliorons progressivement l'expérience de lecture, la performance et les fonctionnalités disponibles.
                    </p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 p-6">
                    <h3 class="text-lg font-semibold">Nous contacter</h3>
                    <p class="mt-3 text-sm text-white/85">Une question, une idée ou un bug ? Écrivez-nous.</p>
                    <a href="mailto:contact@librigo.com" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#419ED1] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#2d8dbf] transition">
                        <x-heroicon-o-envelope class="w-4 h-4" />
                        contact@librigo.com
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
