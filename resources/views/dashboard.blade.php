<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm border border-slate-100 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-slate-800">Bienvenue sur votre dashboard</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Ici tu retrouveras bientôt tes statistiques de lecture, ta progression sur chaque livre et les insights
                    qui t’aideront à suivre tes objectifs.
                </p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                    <div class="text-sm text-slate-500">Livres en cours</div>
                    <div class="mt-3 text-3xl font-semibold text-slate-900">—</div>
                    <p class="mt-2 text-xs text-slate-400">Synchronisé avec ton lecteur.</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                    <div class="text-sm text-slate-500">Livres terminés</div>
                    <div class="mt-3 text-3xl font-semibold text-slate-900">—</div>
                    <p class="mt-2 text-xs text-slate-400">Mise à jour automatique.</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                    <div class="text-sm text-slate-500">Temps de lecture</div>
                    <div class="mt-3 text-3xl font-semibold text-slate-900">—</div>
                    <p class="mt-2 text-xs text-slate-400">Total cumulé sur les 30 derniers jours.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
