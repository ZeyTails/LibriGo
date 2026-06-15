@php
    $user = $user ?? auth()->user();
    $currentSession = $currentSession ?? null;
    $otherSessions = $otherSessions ?? collect();

    $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
    $displayName = $displayName !== '' ? $displayName : ($user->username ?? 'Utilisateur');

    $roleLabel = $user?->role === 'Teacher' ? 'Encadrant' : 'Lecteur';
    $genderLabel = match ($user->gender) {
        'Male' => 'Masculin',
        'Female' => 'Feminin',
        default => 'Non renseigne',
    };

    $studentMajor = $user?->student?->major;
    $studentLevel = $user?->student?->level;
    $teacherDepartments = collect($user?->teacher?->departments ?? [])->filter()->implode(', ');

    $toMediaUrl = function (?string $path): ?string {
        if (empty($path)) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/storage/')) {
            return $path;
        }
        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $avatarUrl = $toMediaUrl($user?->avatar);
    $bannerUrl = $toMediaUrl($user?->banner);
@endphp

<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    <div class="min-h-screen bg-[#f3f6fb] py-7 sm:py-8">
        <div class="mx-auto max-w-[95rem] space-y-5 px-4 sm:px-6 lg:px-8">
            <form method="post" action="{{ route('settings.media.update') }}" enctype="multipart/form-data" class="space-y-4"
                x-data="profileMediaEditor" data-has-avatar="{{ $avatarUrl ? '1' : '0' }}">
                @csrf
                @method('patch')

                <section class="relative h-[150px] overflow-hidden rounded-2xl bg-gradient-to-r from-[#7fc5eb] via-[#7bbbe3] to-[#8fd5f0]">
                    @if ($bannerUrl)
                        <img src="{{ $bannerUrl }}" alt="Arriere-plan du compte" class="absolute inset-0 h-full w-full object-cover">
                        <div class="absolute inset-0 bg-[#0d2f4f]/20"></div>
                    @endif

                    <label for="banner" class="absolute bottom-3 right-3 inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-white text-[#1f3f65] shadow-md transition hover:bg-[#f2f7ff]" aria-label="Changer l'arriere-plan">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 20H8L18 10L14 6L4 16V20Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M12 8L16 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </label>
                    <input id="banner" name="banner" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" x-ref="bannerInput" @change="handleBannerChange($event)">

                    <label class="absolute bottom-3 left-3 inline-flex items-center gap-2 rounded-lg bg-white/90 px-3 py-1.5 text-xs font-semibold text-[#1f3f65]">
                        <input type="checkbox" name="remove_banner" value="1" class="h-4 w-4 rounded border-[#c8d3e7] text-[#36a6de] focus:ring-[#36a6de]/30" x-ref="removeBannerInput" @change="handleBannerRemoval($event)">
                        Supprimer l'arriere-plan
                    </label>
                </section>

                <section class="-mt-8 rounded-2xl border border-[#e7ecf5] bg-white px-4 py-3 shadow-sm sm:px-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="relative h-16 w-16">
                                <div class="h-full w-full overflow-hidden rounded-2xl bg-[#d5d7dc]">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Photo de profil" class="h-full w-full object-cover" loading="lazy">
                                    @endif
                                </div>
                                <button type="button" @click="onAvatarActionClick" class="absolute bottom-1 right-1 inline-flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-white text-[#1f3f65] shadow" aria-label="Options de la photo de profil">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 20H8L18 10L14 6L4 16V20Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M12 8L16 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </button>

                                <div x-cloak x-show="showAvatarMenu" x-transition @click.outside="showAvatarMenu = false"
                                    class="absolute -right-2 top-8 z-30 w-44 rounded-xl border border-[#dde4f2] bg-white p-1.5 shadow-lg">
                                    <button type="button" @click="openAvatarPicker" class="flex w-full items-center rounded-lg px-3 py-2 text-left text-xs font-semibold text-[#31406f] transition hover:bg-[#f3f7ff]">
                                        Changer la photo
                                    </button>
                                    <button type="button" @click="removeAvatar" class="mt-1 flex w-full items-center rounded-lg px-3 py-2 text-left text-xs font-semibold text-[#d14343] transition hover:bg-[#fff3f3]">
                                        Supprimer la photo
                                    </button>
                                </div>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-[#111457]">{{ $displayName }}</p>
                                <p class="flex items-center gap-1.5 text-sm text-[#3b4570]">
                                    <span>{{ $user?->email }}</span>
                                    @if (!empty($user?->email_verified_at))
                                        <span class="inline-flex h-4 w-4 items-center justify-center text-[#39a4dd]" title="Email verifie">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 1.5a1 1 0 0 1 .707.293l1.362 1.361 1.908-.127a1 1 0 0 1 .87.446l1.032 1.61 1.72.829a1 1 0 0 1 .562.79l.255 1.895 1.243 1.455a1 1 0 0 1 .163.964l-.666 1.793.666 1.793a1 1 0 0 1-.163.964l-1.243 1.455-.255 1.895a1 1 0 0 1-.562.79l-1.72.829-1.032 1.61a1 1 0 0 1-.87.446l-1.908-.127-1.362 1.361a1 1 0 0 1-1.414 0l-1.362-1.361-1.908.127a1 1 0 0 1-.87-.446l-1.032-1.61-1.72-.829a1 1 0 0 1-.562-.79l-.255-1.895-1.243-1.455a1 1 0 0 1-.163-.964l.666-1.793-.666-1.793a1 1 0 0 1 .163-.964l1.243-1.455.255-1.895a1 1 0 0 1 .562-.79l1.72-.829 1.032-1.61a1 1 0 0 1 .87-.446l1.908.127L9.293 1.793A1 1 0 0 1 10 1.5Zm3.207 6.293a1 1 0 0 0-1.414 0L9 10.586 8.207 9.793a1 1 0 1 0-1.414 1.414l1.5 1.5a1 1 0 0 0 1.414 0l3.5-3.5a1 1 0 0 0 0-1.414Z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                    @endif
                                </p>
                                <p class="text-xs font-semibold text-[#8b92ab]">{{ $roleLabel }}</p>
                            </div>
                        </div>

                        <p class="text-xs font-medium text-[#5f6b90]">Cliquez sur l'icone crayon pour modifier la photo.</p>
                    </div>

                    <input type="hidden" name="remove_avatar" value="0" x-ref="removeAvatarInput">
                    <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only" x-ref="avatarInput" @change="onAvatarSelected($event)">

                    <div x-cloak x-show="showCropper" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/50 px-4" role="dialog" aria-modal="true">
                        <div @click.away="cancelCrop" class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-xl sm:p-6">
                            <h3 class="text-lg font-semibold text-[#1d2756]">Recadrer la photo de profil</h3>
                            <p class="mt-1 text-sm text-[#60698a]">Ajustez le cadre avant d'enregistrer.</p>

                            <div class="mt-4 flex justify-center">
                                <div class="h-64 w-64 overflow-hidden rounded-2xl border border-[#dce2ee] bg-[#f3f6fb] sm:h-72 sm:w-72">
                                    <canvas x-ref="cropCanvas" width="512" height="512" class="h-full w-full"></canvas>
                                </div>
                            </div>

                            <div class="mt-5 space-y-3">
                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[#68708f]">Zoom</span>
                                    <input type="range" min="1" max="3" step="0.01" x-model.number="cropZoom" @input="renderCropPreview" class="w-full accent-[#36a6de]">
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[#68708f]">Horizontal</span>
                                    <input type="range" min="-100" max="100" step="1" x-model.number="cropOffsetX" @input="renderCropPreview" class="w-full accent-[#36a6de]">
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-xs font-semibold uppercase tracking-wide text-[#68708f]">Vertical</span>
                                    <input type="range" min="-100" max="100" step="1" x-model.number="cropOffsetY" @input="renderCropPreview" class="w-full accent-[#36a6de]">
                                </label>
                            </div>

                            <p x-show="cropError" x-text="cropError" class="mt-3 text-sm font-medium text-[#d14343]"></p>

                            <div class="mt-5 flex items-center justify-end gap-3">
                                <button type="button" @click="cancelCrop" class="inline-flex items-center justify-center rounded-lg border border-[#d3d9e8] px-4 py-2 text-sm font-semibold text-[#52618f] transition hover:bg-[#f6f8fd]">Annuler</button>
                                <button type="button" @click="confirmCrop" class="inline-flex items-center justify-center rounded-lg bg-[#0f1e4d] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#132864]">Enregistrer</button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-3 text-xs">
                        @error('avatar')
                            <p class="font-medium text-[#d14343]">{{ $message }}</p>
                        @enderror
                        @error('banner')
                            <p class="font-medium text-[#d14343]">{{ $message }}</p>
                        @enderror
                        @if (session('status') === 'media-updated')
                            <p class="font-semibold text-[#159c52]">Photo de profil et arriere-plan mis a jour.</p>
                        @endif
                    </div>
                </section>
            </form>

            <div class="grid items-start gap-5 xl:grid-cols-2">
                <div class="space-y-5">
                    <section class="rounded-2xl border border-[#e7ecf5] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-2xl font-semibold text-[#1d2756]">Information de profil</h2>

                        <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                            @csrf
                            @method('patch')

                            <div>
                                <label for="username" class="mb-1 block text-sm font-semibold text-[#68708f]">Nom d'utilisateur</label>
                                <input id="username" name="username" type="text" value="{{ old('username', $user?->username) }}"
                                    class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                @error('username')
                                    <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="last_name" class="mb-1 block text-sm font-semibold text-[#68708f]">Nom</label>
                                    <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $user?->last_name) }}"
                                        class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                    @error('last_name')
                                        <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="first_name" class="mb-1 block text-sm font-semibold text-[#68708f]">Prenom</label>
                                    <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $user?->first_name) }}"
                                        class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                    @error('first_name')
                                        <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="mb-1 block text-sm font-semibold text-[#68708f]">Adresse email</label>
                                    <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}"
                                        class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                    @error('email')
                                        <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="mb-1 block text-sm font-semibold text-[#68708f]">Numero de telephone</label>
                                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user?->phone) }}"
                                        class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                    @error('phone')
                                        <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="gender" class="mb-1 block text-sm font-semibold text-[#68708f]">Genre</label>
                                <select id="gender" name="gender" class="h-11 w-full rounded-lg border border-[#dce2ee] bg-white px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                    <option value="">Non renseigne</option>
                                    <option value="Male" @selected(old('gender', $user?->gender) === 'Male')>Masculin</option>
                                    <option value="Female" @selected(old('gender', $user?->gender) === 'Female')>Feminin</option>
                                </select>
                                @error('gender')
                                    <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="border-t border-[#ebeff6] pt-4">
                                <div class="space-y-2 text-sm text-[#4d5a83]">
                                    <p><span class="font-semibold text-[#202b58]">Genre:</span> {{ $genderLabel }}</p>
                                    <p>
                                        <span class="font-semibold text-[#202b58]">Adresse email:</span> {{ $user?->email }}
                                        @if (!empty($user?->email_verified_at))
                                            <span class="inline-flex h-4 w-4 items-center justify-center text-[#39a4dd]" title="Email verifie">
                                                <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 1.5a1 1 0 0 1 .707.293l1.362 1.361 1.908-.127a1 1 0 0 1 .87.446l1.032 1.61 1.72.829a1 1 0 0 1 .562.79l.255 1.895 1.243 1.455a1 1 0 0 1 .163.964l-.666 1.793.666 1.793a1 1 0 0 1-.163.964l-1.243 1.455-.255 1.895a1 1 0 0 1-.562.79l-1.72.829-1.032 1.61a1 1 0 0 1-.87.446l-1.908-.127-1.362 1.361a1 1 0 0 1-1.414 0l-1.362-1.361-1.908.127a1 1 0 0 1-.87-.446l-1.032-1.61-1.72-.829a1 1 0 0 1-.562-.79l-.255-1.895-1.243-1.455a1 1 0 0 1-.163-.964l.666-1.793-.666-1.793a1 1 0 0 1 .163-.964l1.243-1.455.255-1.895a1 1 0 0 1 .562-.79l1.72-.829 1.032-1.61a1 1 0 0 1 .87-.446l1.908.127L9.293 1.793A1 1 0 0 1 10 1.5Zm3.207 6.293a1 1 0 0 0-1.414 0L9 10.586 8.207 9.793a1 1 0 1 0-1.414 1.414l1.5 1.5a1 1 0 0 0 1.414 0l3.5-3.5a1 1 0 0 0 0-1.414Z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                        @endif
                                    </p>
                                    <p><span class="font-semibold text-[#202b58]">Numero de telephone:</span> {{ $user?->phone ?: 'Non renseigne' }}</p>

                                    @if ($user?->isStudent())
                                        <p><span class="font-semibold text-[#202b58]">Filiere:</span> {{ $studentMajor ?: 'Non renseignee' }}</p>
                                        <p><span class="font-semibold text-[#202b58]">Niveau:</span> {{ $studentLevel ?: 'Non renseigne' }}</p>
                                    @elseif ($user?->isTeacher())
                                        <p><span class="font-semibold text-[#202b58]">Departement(s):</span> {{ $teacherDepartments ?: 'Non renseigne' }}</p>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-center justify-end gap-4">
                                    @if (session('status') === 'profile-updated')
                                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2200)" class="text-sm font-medium text-[#159c52]">Profil mis a jour.</p>
                                    @endif
                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#36a6de] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2d95c7]">Sauvegarder</button>
                                </div>
                            </div>
                        </form>
                    </section>

                    <section class="rounded-2xl border border-[#e7ecf5] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-2xl font-semibold text-[#1d2756]">Confidentialite & donnees</h2>
                        <div class="mt-5 space-y-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-sm text-[#616b8f]">Export des donnees: telecharger une copie de vos donnees personnelles.</p>
                                <button type="button" class="inline-flex items-center justify-center rounded-lg bg-[#35a6de] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#2d95c7]">Telecharger les donnees</button>
                            </div>

                            <div x-data="{ openDelete: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-sm text-[#616b8f]">Suppression de compte: procedure irreversible et consequences.</p>
                                <button type="button" @click="openDelete = true" class="inline-flex items-center justify-center rounded-lg bg-[#e65050] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#cf3c3c]">Supprimer mon compte</button>

                                <div x-cloak x-show="openDelete" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/45 px-4" role="dialog" aria-modal="true">
                                    <div @click.away="openDelete = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                                        <h3 class="text-lg font-semibold text-[#1d2756]">Confirmer la suppression</h3>
                                        <p class="mt-2 text-sm text-[#60698a]">Cette action est definitive. Entrez votre mot de passe pour confirmer.</p>

                                        <form method="post" action="{{ route('profile.destroy') }}" class="mt-5 space-y-4">
                                            @csrf
                                            @method('delete')
                                            <div>
                                                <label for="delete_password" class="mb-1 block text-sm font-semibold text-[#68708f]">Mot de passe</label>
                                                <input id="delete_password" name="password" type="password" class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                                @error('password', 'userDeletion')
                                                    <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="flex items-center justify-end gap-3">
                                                <button type="button" @click="openDelete = false" class="inline-flex items-center justify-center rounded-lg border border-[#d3d9e8] px-4 py-2 text-sm font-semibold text-[#52618f] transition hover:bg-[#f6f8fd]">Annuler</button>
                                                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#e65050] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#cf3c3c]">Supprimer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="space-y-5">
                    <section class="rounded-2xl border border-[#e7ecf5] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-2xl font-semibold text-[#1d2756]">Securite & connexion</h2>

                        <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                            @csrf
                            @method('put')

                            <div class="grid gap-3 sm:grid-cols-[1fr_auto] sm:items-end">
                                <div>
                                    <label for="update_password_current_password" class="mb-1 block text-sm font-semibold text-[#68708f]">Mot de passe actuel</label>
                                    <input id="update_password_current_password" name="current_password" type="password" class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25" placeholder="************">
                                    @error('current_password', 'updatePassword')
                                        <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="h-11 rounded-lg bg-[#36a6de] px-5 text-sm font-semibold text-white transition hover:bg-[#2d95c7]">Changer le mot de passe</button>
                            </div>

                            <div>
                                <label for="update_password_password" class="mb-1 block text-sm font-semibold text-[#68708f]">Nouveau mot de passe</label>
                                <input id="update_password_password" name="password" type="password" class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                @error('password', 'updatePassword')
                                    <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="update_password_password_confirmation" class="mb-1 block text-sm font-semibold text-[#68708f]">Confirmer le mot de passe</label>
                                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="h-11 w-full rounded-lg border border-[#dce2ee] px-4 text-sm text-[#1d2756] outline-none transition focus:border-[#39a4dd] focus:ring-2 focus:ring-[#39a4dd]/25">
                                @error('password_confirmation', 'updatePassword')
                                    <p class="mt-1 text-xs text-[#d14343]">{{ $message }}</p>
                                @enderror
                            </div>

                            @if (session('status') === 'password-updated')
                                <p class="text-sm font-medium text-[#159c52]">Mot de passe mis a jour.</p>
                            @endif
                        </form>

                        <div class="mt-6 border-t border-[#ebeff6] pt-4">
                            <p class="text-sm font-semibold text-[#68708f]">Sessions actives</p>

                            @if ($currentSession)
                                <div class="mt-3 rounded-xl border border-[#dce2ee] bg-[#f8fbff] p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-sm font-semibold text-[#223161]">{{ $currentSession['device'] }} | {{ $currentSession['browser'] }}</p>
                                        <span class="rounded-full bg-[#36a6de] px-3 py-1 text-xs font-semibold text-white">Cet appareil</span>
                                    </div>
                                    <div class="mt-2 space-y-1 text-sm text-[#5b6790]">
                                        <p><span class="font-medium text-[#243364]">Adresse IP:</span> {{ $currentSession['ip_address'] }}</p>
                                        <p><span class="font-medium text-[#243364]">Derniere activite:</span> {{ $currentSession['last_activity'] }}</p>
                                        <p class="break-all"><span class="font-medium text-[#243364]">User agent:</span> {{ $currentSession['user_agent'] }}</p>
                                    </div>
                                </div>
                            @endif

                            @if ($otherSessions->isNotEmpty())
                                <div class="mt-3 space-y-3">
                                    @foreach ($otherSessions as $session)
                                        <div class="rounded-xl border border-[#dce2ee] p-4">
                                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-[#223161]">{{ $session['device'] }} | {{ $session['browser'] }}</p>
                                                    <div class="mt-2 space-y-1 text-sm text-[#5b6790]">
                                                        <p><span class="font-medium text-[#243364]">Adresse IP:</span> {{ $session['ip_address'] }}</p>
                                                        <p><span class="font-medium text-[#243364]">Derniere activite:</span> {{ $session['last_activity'] }}</p>
                                                        <p class="break-all"><span class="font-medium text-[#243364]">User agent:</span> {{ $session['user_agent'] }}</p>
                                                    </div>
                                                </div>
                                                <form method="post" action="{{ route('settings.sessions.destroy', $session['id']) }}">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="h-10 rounded-lg bg-[#36a6de] px-4 text-sm font-semibold text-white transition hover:bg-[#2d95c7]">Deconnecter l'appareil</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-3 text-sm text-[#69759a]">Aucun autre appareil connecte a votre compte.</p>
                            @endif

                            @if (session('status') === 'session-disconnected')
                                <p class="mt-3 text-sm font-semibold text-[#159c52]">Session distante deconnectee.</p>
                            @endif
                            @if (session('status') === 'session-current')
                                <p class="mt-3 text-sm font-semibold text-[#d28b00]">Impossible de deconnecter la session courante.</p>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-2xl border border-[#e7ecf5] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-2xl font-semibold text-[#1d2756]">Notification</h2>
                        <div class="mt-5 space-y-6">
                            <div>
                                <p class="mb-3 text-sm font-semibold text-[#68708f]">Email</p>
                                <div class="space-y-3">
                                    @foreach ([
                                        ['label' => "Me rappeler 48 heures avant le retour d'un livre", 'enabled' => true],
                                        ['label' => "M'envoyer des suggestions personnalisees hebdomadaires", 'enabled' => false],
                                        ['label' => "M'envoyer des promotions et offres speciales", 'enabled' => true],
                                    ] as $item)
                                        <label class="flex cursor-pointer items-center gap-3 text-sm text-[#536089]">
                                            <input type="checkbox" class="peer sr-only" @checked($item['enabled'])>
                                            <span class="relative h-6 w-11 rounded-full transition {{ $item['enabled'] ? 'bg-[#3ca8df]' : 'bg-[#d7deed]' }}">
                                                <span class="absolute top-[2px] h-5 w-5 rounded-full bg-white shadow-sm transition {{ $item['enabled'] ? 'left-[22px]' : 'left-[2px]' }}"></span>
                                            </span>
                                            <span>{{ $item['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <p class="mb-3 text-sm font-semibold text-[#68708f]">Push</p>
                                <div class="space-y-3">
                                    @foreach ([
                                        ['label' => "Me rappeler 48 heures avant le retour d'un livre", 'enabled' => true],
                                        ['label' => "M'envoyer des suggestions personnalisees hebdomadaires", 'enabled' => false],
                                        ['label' => "M'envoyer des promotions et offres speciales", 'enabled' => true],
                                    ] as $item)
                                        <label class="flex cursor-pointer items-center gap-3 text-sm text-[#536089]">
                                            <input type="checkbox" class="peer sr-only" @checked($item['enabled'])>
                                            <span class="relative h-6 w-11 rounded-full transition {{ $item['enabled'] ? 'bg-[#3ca8df]' : 'bg-[#d7deed]' }}">
                                                <span class="absolute top-[2px] h-5 w-5 rounded-full bg-white shadow-sm transition {{ $item['enabled'] ? 'left-[22px]' : 'left-[2px]' }}"></span>
                                            </span>
                                            <span>{{ $item['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>
