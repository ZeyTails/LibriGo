<x-app-layout>
    <div class="bg-white min-h-screen pb-16">
        <section class="bg-gradient-to-br from-[#282773] to-[#419ED1] py-16 sm:py-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-4 lg:px-4  text-center">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white">
                    À propos de LibriGo
                </h1>
                <p class="mt-4 max-w-3xl mx-auto text-base sm:text-lg leading-8 text-white/85">
                    LibriGo est un projet tutoré réalisé dans le cadre de la Licence 3
                    du département ITER, spécialité Informatique,
                    à l'UTT-Loko.
                </p>
                <p class="max-w-3xl mx-auto text-base sm:text-lg leading-8 text-white/85">2025-2026</p>
                <div class="flex items-center justify-center gap-4 mt-9 sm:gap-6">
                    <img src="{{ asset('storage/img/Librigo.svg') }}" alt="Logo LibriGo" class="h-12 w-auto select-none sm:h-14" loading="lazy">
                    <div class="h-10 w-px bg-white/30 sm:h-12"></div>
                    <img src="{{ asset('storage/img/Logo UTT.png') }}" alt="Logo UTT-Loko" class="h-20 w-auto select-none sm:h-20" loading="lazy">
                </div>

                <p class="text-sm font-medium uppercase tracking-[0.2em] text-white/75">
                    UTT-Loko • Université Tertiaire et Technologique Loko
                </p>
            </div>
        </section>

        <div class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4  py-4">
            <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">À propos</li>
                </ol>
            </nav>
        </div>

        <section class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4 mt-8">
            <div class="grid gap-8 lg:grid-cols-[1.25fr_0.75fr] items-start">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                        <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                            Présentation du projet
                        </h2>
                    </div>
                    <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

                    <div class="mt-6 space-y-5 text-gray-600 leading-8">
                        <p>
                            LibriGo est une application web de gestion de bibliothèque physique et numérique.
                            Elle a été conçue pour faciliter la recherche de livres, la consultation du catalogue,
                            l'emprunt d'ouvrages physiques et la lecture de contenus numériques dans une même plateforme.
                        </p>
                        <p>
                            Ce projet a été proposé par
                            <span class="font-medium text-[#282773]">l'Université Tertiaire et Technologique Loko (UTT-Loko)</span>
                            dans le cadre d'un projet tutoré du niveau
                            <span class="font-medium text-[#282773]">Licence 3</span>,
                            au sein du <span class="font-medium text-[#282773]">département ITER</span>,
                            spécialité <span class="font-medium text-[#282773]">Informatique</span>.
                        </p>
                        <p>
                            L'objectif est de contribuer à la modernisation de la gestion des livres au sein d'une bibliothèque universitaire,
                            tout en proposant une expérience utilisateur fluide, simple et accessible.
                        </p>
                        <p>
                            Le travail s'inscrit dans une démarche pédagogique encadrée, avec une vraie répartition des rôles
                            entre les membres du groupe, depuis la conception jusqu'au développement, aux tests et à la validation.
                        </p>
                    </div>
                </div>

                <aside class="rounded-2xl border border-gray-200  p-6">
                    <div class="flex items-center justify-center gap-4">
                        <img src="{{ asset('storage/img/Librigo.svg') }}" alt="Logo LibriGo" class="h-9 w-auto object-contain select-none" loading="lazy">
                        <div class="h-10 w-px bg-gray-200"></div>
                        <img src="{{ asset('storage/img/Logo UTT.png') }}" alt="Logo UTT-Loko" class="h-14 w-auto object-contain select-none" loading="lazy">
                    </div>

                    <div class="mt-6 overflow-hidden rounded-xl bg-white divide-y divide-gray-200">
                        <div class="p-4">
                            <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Établissement</p>
                            <p class="mt-2 text-sm font-semibold text-[#282773]">UTT-Loko</p>
                            <p class="mt-1 text-sm text-gray-600">Université Tertiaire et Technologique Loko</p>
                        </div>
                        <div class="p-4">
                            <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Cadre</p>
                            <p class="mt-2 text-sm text-gray-600">Projet tutoré de Licence 3</p>
                            <p class="mt-1 text-sm text-gray-600">Département ITER, spécialité Informatique</p>
                        </div>

                        <div class="p-4">
                            <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Application</p>
                            <p class="mt-2 text-sm text-gray-600">Gestion de bibliothèque physique et numérique</p>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4 mt-12">
            <div class="flex items-center gap-2">
                <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                    Objectifs du projet
                </h2>
            </div>
            <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

            <div class="mt-8 grid md:grid-cols-2 gap-5">
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Moderniser l'accès aux ouvrages</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Faciliter l'accès aux livres pour les étudiants et les enseignants grâce à une plateforme claire et centralisée.
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Simplifier la réservation et l'emprunt</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Améliorer le suivi des ouvrages physiques et rendre la gestion des réservations plus pratique.
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Proposer une alternative numérique</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Offrir la possibilité de consulter et lire des documents numériques directement depuis le navigateur.
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Enrichir l'expérience utilisateur</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Ajouter des fonctionnalités comme la recherche, les favoris, les avis, le suivi et les notifications.
                    </p>
                </div>
            </div>
        </section>

        <section class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4  mt-12">
            <div class="flex items-center gap-2">
                <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                    Fonctionnalités principales
                </h2>
            </div>
            <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

            <div x-data="{ activeFeatureTab: 'catalogue' }" class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                <div class="flex flex-wrap gap-3">
                    <button type="button" @click="activeFeatureTab = 'catalogue'" :class="activeFeatureTab === 'catalogue' ? 'bg-[#282773] text-white' : 'bg-[#f3f4f6] text-gray-700 hover:bg-gray-200'" class="rounded-full px-4 py-2 text-sm font-medium transition">Catalogue</button>
                    <button type="button" @click="activeFeatureTab = 'lecture'" :class="activeFeatureTab === 'lecture' ? 'bg-[#282773] text-white' : 'bg-[#f3f4f6] text-gray-700 hover:bg-gray-200'" class="rounded-full px-4 py-2 text-sm font-medium transition">Lecture</button>
                    <button type="button" @click="activeFeatureTab = 'prets'" :class="activeFeatureTab === 'prets' ? 'bg-[#282773] text-white' : 'bg-[#f3f4f6] text-gray-700 hover:bg-gray-200'" class="rounded-full px-4 py-2 text-sm font-medium transition">Prêts</button>
                    <button type="button" @click="activeFeatureTab = 'compte'" :class="activeFeatureTab === 'compte' ? 'bg-[#282773] text-white' : 'bg-[#f3f4f6] text-gray-700 hover:bg-gray-200'" class="rounded-full px-4 py-2 text-sm font-medium transition">Compte</button>
                    <button type="button" @click="activeFeatureTab = 'pedagogie'" :class="activeFeatureTab === 'pedagogie' ? 'bg-[#282773] text-white' : 'bg-[#f3f4f6] text-gray-700 hover:bg-gray-200'" class="rounded-full px-4 py-2 text-sm font-medium transition">Pédagogie</button>
                </div>

                <div x-show="activeFeatureTab === 'catalogue'" x-transition.opacity class="mt-6 rounded-2xl bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Catalogue et découverte</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        Cette catégorie regroupe les fonctionnalités qui facilitent la recherche,
                        la découverte et l'exploration des ouvrages disponibles sur LibriGo.
                    </p>
                    <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm text-gray-600">
                        <p>• Consultation du catalogue de livres physiques et numériques</p>
                        <p>• Recherche, filtres et navigation fluide dans l'application</p>
                        <p>• Suggestions et recommandations de lecture</p>
                        <p>• Mise en avant des contenus disponibles sur la plateforme</p>
                    </div>
                </div>

                <div x-show="activeFeatureTab === 'lecture'" x-transition.opacity class="mt-6 rounded-2xl bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Lecture numérique</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        LibriGo permet une lecture directe dans le navigateur avec des outils pensés
                        pour offrir une expérience de lecture continue et pratique.
                    </p>
                    <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm text-gray-600">
                        <p>• Lecture intégrée des fichiers PDF et EPUB</p>
                        <p>• Suivi de la progression de lecture</p>
                        <p>• Conservation des repères de lecture</p>
                        <p>• Continuité de lecture sur la plateforme</p>
                    </div>
                </div>

                <div x-show="activeFeatureTab === 'prets'" x-transition.opacity class="mt-6 rounded-2xl bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Prêts et achats</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        La plateforme prend en charge aussi bien l'achat de livres numériques
                        que l'emprunt d'ouvrages physiques avec suivi associé.
                    </p>
                    <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm text-gray-600">
                        <p>• Gestion du panier pour les livres physiques et numériques</p>
                        <p>• Achat de livres numériques</p>
                        <p>• Emprunt de livres physiques avec suivi des échéances</p>
                        <p>• Gestion des prêts et de leur évolution</p>
                    </div>
                </div>

                <div x-show="activeFeatureTab === 'compte'" x-transition.opacity class="mt-6 rounded-2xl bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Compte et interactions</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        Cette partie regroupe les fonctionnalités liées à l'utilisateur, à son compte
                        et à ses interactions avec les contenus de la plateforme.
                    </p>
                    <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm text-gray-600">
                        <p>• Authentification classique et connexion via Google</p>
                        <p>• Gestion du profil utilisateur</p>
                        <p>• Favoris, avis et notes</p>
                        <p>• Notifications et suivi des activités</p>
                    </div>
                </div>

                <div x-show="activeFeatureTab === 'pedagogie'" x-transition.opacity class="mt-6 rounded-2xl bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Espace pédagogique</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">
                        LibriGo prévoit aussi un usage académique avec des ressources mises à disposition
                        pour accompagner les étudiants dans leur parcours.
                    </p>
                    <div class="mt-4 grid md:grid-cols-2 gap-3 text-sm text-gray-600">
                        <p>• Mise à disposition d'ouvrages et de ressources pédagogiques par les professeurs</p>
                        <p>• Accès à des contenus utiles au suivi académique des étudiants</p>
                        <p>• Valorisation des supports publiés dans un même espace</p>
                        <p>• Centralisation des ressources pédagogiques utiles</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4  mt-12">
            <div class="flex items-center gap-2">
                <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                    Membres du groupe
                </h2>
            </div>
            <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

            <div class="mt-8 grid md:grid-cols-2 gap-5">
                <article class="rounded-2xl border border-gray-200 bg-white p-6">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Chef de projet & Développeur full-stack</p>
                    <h3 class="mt-3 text-xl font-semibold text-[#282773]">Bamba Mohamed Nourredine</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Chargé de l'organisation du projet, de la coordination du groupe,
                        du développement full-stack ainsi que de l'intégration générale.
                    </p>
                    <div class="mt-5 rounded-xl bg-[#f8fbff] p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#419ED1]">Contribution principale</p>
                            <span class="text-sm font-semibold text-[#282773]">65%</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-[#dbeaf5]">
                            <div class="h-full w-[70%] rounded-full bg-[#419ED1]"></div>
                        </div>
                        <p class="mt-3 text-sm text-gray-600">
                            Contribution majeure à la conception et au développement global de l'application.
                        </p>
                    </div>
                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p><span class="font-medium text-[#282773]">Téléphone :</span> 0769430544</p>
                        <p><span class="font-medium text-[#282773]">E-mail :</span> nourredinebamba@gmail.com</p>
                    </div>
                </article>

                <article class="rounded-2xl border border-gray-200 bg-white p-6">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Développeur back-end</p>
                    <h3 class="mt-3 text-xl font-semibold text-[#282773]">Bayala Holi Romuald</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Responsable de la base de données, de la logique serveur,
                        de l'authentification et du système de réservation.
                    </p>
                    <div class="mt-5 rounded-xl bg-[#f8fbff] p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#419ED1]">Contribution</p>
                            <span class="text-sm font-semibold text-[#282773]">20%</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-[#dbeaf5]">
                            <div class="h-full w-[10%] rounded-full bg-[#419ED1]"></div>
                        </div>
                    </div>
                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p><span class="font-medium text-[#282773]">Téléphone :</span> 0718783183</p>
                        <p><span class="font-medium text-[#282773]">E-mail :</span>-</p>
                    </div>
                </article>

                <article class="rounded-2xl border border-gray-200 bg-white p-6">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Développeur front-end</p>
                    <h3 class="mt-3 text-xl font-semibold text-[#282773]">Bahi Koudou Gédéon</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        En charge de la conception de l'interface utilisateur,
                        de l'ergonomie, du responsive et de l'intégration visuelle des fonctionnalités.
                    </p>
                    <div class="mt-5 rounded-xl bg-[#f8fbff] p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#419ED1]">Contribution</p>
                            <span class="text-sm font-semibold text-[#282773]">3%</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-[#dbeaf5]">
                            <div class="h-full w-[10%] rounded-full bg-[#419ED1]"></div>
                        </div>
                    </div>
                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p><span class="font-medium text-[#282773]">Téléphone :</span> - </p>
                        <p><span class="font-medium text-[#282773]">E-mail :</span> - </p>
                    </div>
                </article>

                <article class="rounded-2xl border border-gray-200 bg-white p-6">
                    <p class="text-xs uppercase tracking-[0.18em] text-[#419ED1] font-medium">Analyste & Testeur</p>
                    <h3 class="mt-3 text-xl font-semibold text-[#282773]">Angoua Marie Esther</h3>
                    <p class="mt-3 text-sm text-gray-600 leading-7">
                        Chargée de l'analyse fonctionnelle, de la rédaction des documents UML,
                        des tests et de la validation des fonctionnalités.
                    </p>
                    <div class="mt-5 rounded-xl bg-[#f8fbff] p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#419ED1]">Contribution</p>
                            <span class="text-sm font-semibold text-[#282773]">12%</span>
                        </div>
                        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-[#dbeaf5]">
                            <div class="h-full w-[10%] rounded-full bg-[#419ED1]"></div>
                        </div>
                    </div>
                    <div class="mt-5 space-y-2 text-sm text-gray-600">
                        <p><span class="font-medium text-[#282773]">Téléphone :</span> 0749947450</p>
                        <p><span class="font-medium text-[#282773]">E-mail :</span> -</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="max-w-[90rem] mx-auto px-4 sm:px-4 lg:px-4  mt-12">
            <div class="flex items-center gap-2">
                <span class="inline-block w-[8px] h-[20px] bg-[#419ED1]"></span>
                <h2 class="text-[#282773] text-[18px] md:text-[20px] font-semibold tracking-wide uppercase">
                    Encadrement et commanditaire
                </h2>
            </div>
            <div class="w-full h-px bg-[#dcdbe7] mt-[10px]"></div>

            <div class="mt-8 grid lg:grid-cols-[1.15fr_0.85fr] gap-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                    <p class="text-gray-600 leading-8">
                        Le projet a été encadré par <span class="font-medium text-[#282773]">M. Camara</span>
                        et suivi au niveau de l'administration par
                        <span class="font-medium text-[#282773]">M. Gnenessio</span>,
                        directeur de filière, et
                        <span class="font-medium text-[#282773]">M. Konan</span>,
                        responsable de filière.
                    </p>
                    <p class="mt-4 text-gray-600 leading-8">
                        Il s'inscrit dans une démarche pédagogique visant à mettre en pratique les compétences acquises
                        en analyse, conception, développement et validation logicielle.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#419ED1]/20 bg-[#f8fbff] p-6">
                    <h3 class="text-lg font-semibold text-[#282773]">Cadre académique</h3>
                    <div class="mt-4 space-y-3 text-sm text-gray-600">
                        <p><span class="font-medium text-[#282773]">Université :</span> UTT-Loko</p>
                        <p><span class="font-medium text-[#282773]">Formation :</span> Licence 3</p>
                        <p><span class="font-medium text-[#282773]">Département :</span> ITER</p>
                        <p><span class="font-medium text-[#282773]">Spécialité :</span> Informatique</p>
                        <p><span class="font-medium text-[#282773]">Nature :</span> Projet tutoré</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
