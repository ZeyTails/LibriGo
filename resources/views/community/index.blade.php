@php
    $user = $user ?? auth()->user();
    $search = $search ?? '';
    $communityFilters = $communityFilters ?? ['all' => 'Tous'];
    $activeFilter = $activeFilter ?? 'all';

    $toMediaUrl = function (?string $path): ?string {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/storage/')) {
            return $path;
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };
@endphp

<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    <div class="min-h-screen bg-[#f7f8fb] py-7 sm:py-8">
        <div class="mx-auto w-full max-w-[95rem] px-4 sm:px-6 lg:px-8">
            <section>
                <div class="flex flex-col gap-4">


                    <div class="bg-white rounded-xl sm:rounded-2xl border border-[#e6e9f2] shadow-sm px-3 sm:px-6 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex flex-wrap gap-2">
                            @foreach($communityFilters as $key => $label)
                                <a
                                    href="{{ route('community.index', array_filter(['q' => $search, 'filter' => $key !== 'all' ? $key : null])) }}"
                                    wire:navigate
                                    class="px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition border
                                        {{ $activeFilter === $key ? 'bg-[#3FA4DB] text-white border-[#3FA4DB]' : 'bg-white text-[#282773] border-[#d9deec] hover:border-[#3FA4DB]/60' }}"
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                            @if($activeFilter !== 'all' && isset($communityFilters[$activeFilter]))
                                <div class="rounded-full border border-[#d1d5db] bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-[#282773]">
                                    {{ $communityFilters[$activeFilter] }}
                                </div>
                            @endif

                            <div class="rounded-full border border-[#E2E7F2] bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-[#17195B] shadow-sm">
                                {{ $users->total() }} {{ $users->total() > 1 ? 'Resultats' : 'Resultat' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 lg:grid-cols-2 xl:grid-cols-3">
                    @forelse ($users as $communityUser)
                        @php
                            $displayName = trim(($communityUser->first_name ?? '') . ' ' . ($communityUser->last_name ?? ''));
                            $avatarUrl = $toMediaUrl($communityUser->avatar);
                            $initials = collect(preg_split('/\s+/', $displayName !== '' ? $displayName : ($communityUser->username ?? '')) ?: [])
                                ->filter()
                                ->map(fn (string $part) => strtoupper(substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');

                            $profileLine = match (true) {
                                $communityUser->isStudent() && $communityUser->student !== null
                                    => 'Etudiant ' . trim(($communityUser->student->level ?? '') . ' | ' . ($communityUser->student->major ?? ''), ' |'),
                                $communityUser->isTeacher() && $communityUser->teacher !== null
                                    => 'Professeur ' . collect($communityUser->teacher->departments ?? [])->filter()->join(' | '),
                                default => 'Membre LibriGo',
                            };

                            $roleLabel = match (true) {
                                $communityUser->isTeacher() => 'Encadrant',
                                $communityUser->isStudent() => 'Lecteur',
                                default => 'Utilisateur',
                            };
                        @endphp

                        <article class="rounded-[1.2rem] border border-[#E7EBF4] bg-white px-4 py-4 shadow-[0_10px_24px_rgba(20,35,80,0.05)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_30px_rgba(20,35,80,0.08)] sm:px-5 sm:py-[1.125rem]">
                            <div class="flex items-center gap-4">
                                <div class="h-[4.25rem] w-[4.25rem] shrink-0 overflow-hidden rounded-[1rem] bg-[#D9D9D9]">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Avatar de {{ $communityUser->username }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-[#D9D9D9] text-sm font-semibold text-white">
                                            {{ $initials !== '' ? $initials : 'LG' }}
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="truncate text-[1rem] font-semibold text-[#17195B] sm:text-[0.9rem]">
                                            {{ $communityUser->username }}
                                        </p>
                                        @if ($displayName !== '')
                                            <p class="truncate text-[0.84rem] text-[#7E85AE]">
                                                ( {{ $displayName }} )
                                            </p>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-[0.9rem] font-regular text-[#17195B]">
                                        {{ $profileLine }}
                                    </p>

                                    <span class="mt-2 inline-flex items-center rounded-full bg-[#EEF3FB] px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#476A8E]">
                                        {{ $roleLabel }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="md:col-span-2 xl:col-span-3">
                            <div class="rounded-[1.4rem] border border-dashed border-[#CFD5EA] bg-white px-6 py-14 text-center">
                                <p class="text-xl font-semibold text-[#17195B]">Aucun utilisateur correspondant</p>
                                <p class="mt-2 text-[0.95rem] text-[#7E85AE]">
                                    Essaie un autre username dans la barre de recherche ou change de filtre.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($users->hasPages())
                    <div class="mt-8">
                        {{ $users->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
