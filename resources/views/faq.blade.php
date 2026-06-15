<x-app-layout>
    <div class="bg-white min-h-screen pb-16">
        <!-- En-tête FAQ -->
        <section class="bg-gradient-to-br from-[#282773] to-[#419ED1] py-16 sm:py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                    Comment pouvons-nous vous aider ?
                </h1>
                <p class="text-lg text-white/80 max-w-2xl mx-auto">
                    Trouvez rapidement des réponses à vos questions sur LibriGo
                </p>

                <!-- Barre de recherche FAQ -->
                <div class="mt-8 max-w-xl mx-auto">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                            <x-heroicon-o-magnifying-glass class="w-5 h-5" />
                        </span>
                        <input type="search" id="faqSearch" placeholder="Rechercher une question..."
                            class="w-full h-12 pl-12 pr-4 rounded-full bg-white/95 text-gray-900 placeholder-gray-500 border-0 focus:ring-2 focus:ring-white/50" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Fil d'Ariane -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('accueil') }}" wire:navigate class="hover:text-[#282773]">Accueil</a></li>
                    <li>/</li>
                    <li class="text-[#282773] font-medium">FAQ</li>
                </ol>
            </nav>
        </div>

        <!-- Contenu FAQ -->
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <!-- Catégories -->
            <div class="flex flex-wrap justify-center gap-3 mb-10" id="faqCategories">
                <button type="button" data-category="all"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-[#419ED1] text-white">
                    Toutes les questions
                </button>
                <button type="button" data-category="general"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Général
                </button>
                <button type="button" data-category="emprunts"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Emprunts
                </button>
                <button type="button" data-category="numerique"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Livres numériques
                </button>
                <button type="button" data-category="compte"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Mon compte
                </button>
                <button type="button" data-category="paiement"
                    class="faq-category-btn px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Paiement
                </button>
            </div>

            <!-- Questions/Réponses -->
            <div class="space-y-4" id="faqAccordion">
                <!-- Général -->
                <div class="faq-item" data-category="general">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Qu'est-ce que LibriGo ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            LibriGo est une bibliothèque numérique qui vous permet d'accéder à des milliers de livres numériques et physiques. 
                            Vous pouvez emprunter des livres physiques, acheter des ebooks, ou lire gratuitement certains ouvrages en ligne. 
                            Notre plateforme est conçue pour offrir une expérience de lecture fluide et moderne.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="general">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Qui peut utiliser LibriGo ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            LibriGo est accessible à tous : étudiants, professionnels, chercheurs, amateurs de lecture. 
                            Certaines fonctionnalités sont spécialement conçues pour les étudiants et les enseignants avec des tarifs préférentiels. 
                            L'inscription est gratuite et ouverte à tous les âges.
                        </p>
                    </div>
                </div>

                <!-- Emprunts -->
                <div class="faq-item" data-category="emprunts">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Comment emprunter un livre physique ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Pour emprunter un livre physique, ajoutez-le à votre panier, choisissez la durée d'emprunt (minimum 3 jours), 
                            puis procédez au paiement. Une fois la commande validée, vous pouvez retirer le livre à notre bibliothèque 
                            ou choisir la livraison selon votre préférence. Des remises automatiques s'appliquent : 10% pour 14 jours, 25% pour 30 jours.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="emprunts">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Quelle est la durée maximale d'emprunt ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            La durée d'emprunt est flexible selon vos besoins, avec un minimum de 3 jours. 
                            Plus la durée est longue, plus vous bénéficiez d'avantages : 10% de remise à 14 jours et 25% à 30 jours. 
                            Passé le délai, des pénalités de retard peuvent s'appliquer.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="emprunts">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Que se passe-t-il si je retarde le retour d'un livre ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            En cas de retard, des pénalités journalières s'appliquent. Le montant varie selon le type d'ouvrage. 
                            Après un certain délai, votre compte peut être suspendu temporairement. 
                            Nous vous recommandons de renouveler votre emprunt avant la date d'échéance si vous en avez besoin plus longtemps.
                        </p>
                    </div>
                </div>

                <!-- Livres numériques -->
                <div class="faq-item" data-category="numerique">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Quelle est la différence entre DRM et NoDRM ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            <strong>DRM (Digital Rights Management)</strong> : Les livres sont protégés et doivent être lus via notre lecteur en ligne. 
                            Vous ne pouvez pas télécharger le fichier.<br><br>
                            <strong>NoDRM</strong> : Les livres sans DRM peuvent être téléchargés et lus sur n'importe quel appareil compatible. 
                            Les fichiers NoDRM sont généralement plus chers mais offrent plus de liberté d'utilisation.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="numerique">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Puis-je lire mes livres numériques hors ligne ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Pour les livres NoDRM, vous pouvez télécharger le fichier et le lire hors ligne sur n'importe quel lecteur compatible. 
                            Pour les livres avec DRM, une connexion internet est nécessaire pour accéder à notre lecteur en ligne. 
                            Nous travaillons sur une solution de lecture hors ligne pour les livres DRM.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="numerique">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Quels formats de livres numériques sont disponibles ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            LibriGo propose principalement des livres en formats PDF et EPUB. 
                            Le PDF préserve la mise en page originale du livre imprimé, idéal pour les ouvrages illustrés. 
                            L'EPUB offre un affichage adaptatif qui s'ajuste à la taille de votre écran, parfait pour les liseuses et smartphones.
                        </p>
                    </div>
                </div>

                <!-- Compte -->
                <div class="faq-item" data-category="compte">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Comment créer un compte LibriGo ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Cliquez sur "S'inscrire" en haut à droite de la page. Vous pouvez créer un compte avec votre email 
                            ou utiliser la connexion rapide via Google. Une fois inscrit, complétez votre profil selon votre statut 
                            (étudiant ou professeur) pour bénéficier d'avantages spécifiques. La vérification de votre email est obligatoire.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="compte">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            J'ai oublié mon mot de passe, que faire ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Sur la page de connexion, cliquez sur "Mot de passe oublié ?". Saisissez votre adresse email 
                            et nous vous enverrons un code de réinitialisation à 6 chiffres. Ce code est valable 60 minutes. 
                            Saisissez-le sur la page de réinitialisation pour définir votre nouveau mot de passe.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="compte">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Comment supprimer mon compte ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Vous pouvez supprimer votre compte depuis votre profil, section "Paramètres". 
                            Attention, cette action est irréversible. Toutes vos données personnelles seront supprimées, 
                            mais vos achats de livres numériques resteront accessibles si vous recréez un compte avec la même email. 
                            Assurez-vous d'avoir retourné tous les livres physiques avant la suppression.
                        </p>
                    </div>
                </div>

                <!-- Paiement -->
                <div class="faq-item" data-category="paiement">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Quels modes de paiement sont acceptés ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            LibriGo accepte plusieurs modes de paiement : carte bancaire (Visa, Mastercard), 
                            mobile money (Orange Money, MTN Mobile Money, Wave), et paiement à la livraison pour les livres physiques. 
                            Des frais de transaction peuvent s'appliquer selon le mode choisi. Toutes les transactions sont sécurisées.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="paiement">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Puis-je obtenir un remboursement ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Pour les livres numériques, aucun remboursement n'est possible une fois le fichier téléchargé ou lu. 
                            Pour les livres physiques non retirés, vous pouvez annuler votre commande dans les 24 heures. 
                            En cas de livre défectueux ou incorrect, contactez-nous dans les 7 jours pour un échange ou remboursement.
                        </p>
                    </div>
                </div>

                <div class="faq-item" data-category="paiement">
                    <button type="button" class="faq-question w-full flex items-center justify-between p-5 bg-white rounded-xl border border-gray-200 hover:border-[#419ED1]/30 transition-all duration-200 text-left group">
                        <span class="text-[16px] font-medium text-[#282773] group-hover:text-[#419ED1] transition-colors">
                            Comment fonctionnent les remises sur les emprunts ?
                        </span>
                        <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center group-hover:bg-[#419ED1]/10 transition-colors">
                            <x-heroicon-o-chevron-down class="faq-icon w-5 h-5 text-gray-500 group-hover:text-[#419ED1] transition-all duration-200" />
                        </span>
                    </button>
                    <div class="faq-answer hidden px-5 pb-5 pt-2">
                        <p class="text-gray-600 leading-relaxed">
                            Notre système de tarification progressif récompense les emprunts de longue durée : 
                            <strong>10% de remise</strong> pour 14 jours d'emprunt et <strong>25% de remise</strong> pour 30 jours. 
                            Ces remises sont appliquées automatiquement dans votre panier. Plus vous empruntez longtemps, plus vous économisez !
                        </p>
                    </div>
                </div>
            </div>

            <!-- Message si aucun résultat -->
            <div id="noResults" class="hidden text-center py-12">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <x-heroicon-o-magnifying-glass class="w-8 h-8 text-gray-400" />
                </div>
                <h3 class="text-lg font-medium text-[#282773]">Aucune question trouvée</h3>
                <p class="text-gray-500 mt-2">Essayez avec d'autres mots-clés ou contactez-nous directement.</p>
            </div>
        </section>

        <!-- Section Contact -->
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
            <div class="bg-gradient-to-r from-[#282773]/5 to-[#419ED1]/5 rounded-2xl p-8 sm:p-12 text-center border border-[#419ED1]/20">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-[#419ED1]/10 flex items-center justify-center">
                    <x-heroicon-o-envelope class="w-8 h-8 text-[#419ED1]" />
                </div>
                <h2 class="text-2xl font-bold text-[#282773] mb-3">
                    Vous ne trouvez pas votre réponse ?
                </h2>
                <p class="text-gray-600 mb-6 max-w-lg mx-auto">
                    Notre équipe est là pour vous aider. Envoyez-nous un message et nous vous répondrons dans les plus brefs délais.
                </p>
                <a href="mailto:support@librigo.com" 
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#419ED1] text-white font-medium hover:bg-[#2f89bb] transition-colors">
                    <x-heroicon-o-paper-airplane class="w-5 h-5" />
                    Contacter le support
                </a>
            </div>
        </section>
    </div>

    <script>
        (function() {
            // Gestion des accordéons
            const questions = document.querySelectorAll('.faq-question');
            questions.forEach(question => {
                question.addEventListener('click', () => {
                    const answer = question.nextElementSibling;
                    const icon = question.querySelector('.faq-icon');
                    const isOpen = !answer.classList.contains('hidden');

                    // Fermer tous les autres
                    document.querySelectorAll('.faq-answer').forEach(a => a.classList.add('hidden'));
                    document.querySelectorAll('.faq-icon').forEach(i => i.style.transform = 'rotate(0deg)');

                    // Ouvrir/Fermer celui-ci
                    if (!isOpen) {
                        answer.classList.remove('hidden');
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });

            // Filtres par catégorie
            const categoryBtns = document.querySelectorAll('.faq-category-btn');
            const faqItems = document.querySelectorAll('.faq-item');

            categoryBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const category = btn.dataset.category;

                    // Mettre à jour les boutons
                    categoryBtns.forEach(b => {
                        b.classList.remove('bg-[#419ED1]', 'text-white', 'shadow-md');
                        b.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    btn.classList.remove('bg-gray-100', 'text-gray-700');
                    btn.classList.add('bg-[#419ED1]', 'text-white', 'shadow-md');

                    // Filtrer les questions
                    faqItems.forEach(item => {
                        if (category === 'all' || item.dataset.category === category) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    // Réinitialiser la recherche
                    document.getElementById('faqSearch').value = '';
                    document.getElementById('noResults').classList.add('hidden');
                });
            });

            // Recherche
            const searchInput = document.getElementById('faqSearch');
            const noResults = document.getElementById('noResults');

            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                let hasResults = false;

                faqItems.forEach(item => {
                    const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                    const answer = item.querySelector('.faq-answer').textContent.toLowerCase();

                    if (question.includes(query) || answer.includes(query)) {
                        item.style.display = 'block';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                noResults.classList.toggle('hidden', hasResults);

                // Réinitialiser les boutons de catégorie si recherche active
                if (query) {
                    categoryBtns.forEach(b => {
                        b.classList.remove('bg-[#419ED1]', 'text-white', 'shadow-md');
                        b.classList.add('bg-gray-100', 'text-gray-700');
                    });
                    document.querySelector('[data-category="all"]').classList.remove('bg-gray-100', 'text-gray-700');
                    document.querySelector('[data-category="all"]').classList.add('bg-[#419ED1]', 'text-white', 'shadow-md');
                }
            });
        })();
    </script>
</x-app-layout>
