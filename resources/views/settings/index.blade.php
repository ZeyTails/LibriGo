@php
    $user = $user ?? auth()->user();
    $currentSession = $currentSession ?? null;
    $otherSessions = $otherSessions ?? collect();

    if (!($otherSessions instanceof \Illuminate\Support\Collection)) {
        $otherSessions = collect($otherSessions);
    }

    $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->username ?? 'Client');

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
    $roleLabel = $user?->isTeacher() ? 'Professeur' : ($user?->isStudent() ? 'Etudiant' : 'Utilisateur');
    $genderLabel = match ($user?->gender) {
        'Male' => 'Masculin',
        'Female' => 'Feminin',
        default => 'Non renseigne',
    };
    $departmentOptions = array_column(\App\Enums\DepartmentEnum::cases(), 'value');
    $levelOptions = array_column(\App\Enums\LevelEnum::cases(), 'value');
    $specializationOptions = array_column(\App\Enums\SpecializationEnum::cases(), 'value');
    $selectedTeacherDepartments = old('teacher_departments', $user->teacher?->departments ?? []);
    $selectedTeacherSpecializations = old('teacher_specializations', $user->teacher?->specializations ?? []);

    $activeSessions = collect();
    if (!empty($currentSession)) {
        $activeSessions->push($currentSession);
    }
    $activeSessions = $activeSessions->merge($otherSessions);
@endphp

<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    <div class="min-h-screen bg-[#f4f6fb] py-8 sm:py-10">
        <div class="mx-auto w-full max-w-[96rem] px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#6ca8c9] via-[#86b7d3] to-[#77aeca] px-5 py-6 text-white shadow-sm sm:px-8">
                <div class="pointer-events-none absolute -right-10 -top-8 h-40 w-40 rounded-full bg-white/15 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-14 left-32 h-40 w-40 rounded-full bg-[#c6e4f4]/30 blur-3xl"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="h-16 w-16 overflow-hidden rounded-xl bg-white/30 flex items-center justify-center">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="Avatar de {{ $displayName }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-xs font-semibold text-white/85">Photo</span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-lg font-semibold">{{ $displayName }}</p>
                            <p class="truncate text-sm text-white/90 inline-flex items-center gap-2">
                                <span>{{ $user->email }}</span>
                                <span class="rounded-full bg-white/15 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-white">
                                    {{ $roleLabel }}
                                </span>
                                @if (!empty($user->email_verified_at))
                                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-white/20">
                                        <svg width="12" height="12" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M16.6667 5L7.5 14.1667L3.33333 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <form method="post" action="{{ route('settings.media.update') }}" enctype="multipart/form-data" class="relative">
                        @csrf
                        @method('patch')
                        <label class="inline-flex cursor-pointer items-center rounded-md bg-white/90 px-3 py-2 text-xs font-semibold text-[#1f3f65] hover:bg-white transition">
                            Changer la photo
                            <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp" class="sr-only" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>

                <div class="relative mt-3 flex flex-wrap gap-3 text-xs text-white/90">
                    @if ($avatarUrl)
                        <form method="post" action="{{ route('settings.media.update') }}">
                            @csrf
                            @method('patch')
                            <button type="submit" name="remove_avatar" value="1" class="rounded-md bg-white/20 px-3 py-1.5 font-semibold hover:bg-white/30 transition">
                                Supprimer la photo
                            </button>
                        </form>
                    @endif

                    @error('avatar')
                        <p class="font-semibold text-[#ffe4e4]">{{ $message }}</p>
                    @enderror

                    @if (session('status') === 'media-updated')
                        <p class="font-semibold text-[#e2fff0]">Photo de profil mise a jour.</p>
                    @endif
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
                <div class="space-y-6 min-w-0">
                    <article class="rounded-2xl border border-[#e6ebf3] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-xl font-semibold text-[#101241]">Information de profil</h2>
                        <p class="mt-1 text-sm text-[#6b7280]">
                            Mettez a jour vos informations utilisateur.
                        </p>

                        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                            @csrf
                        </form>

                        <form method="post" action="{{ route('settings.update') }}" class="mt-5 space-y-4">
                            @csrf
                            @method('patch')

                            <div>
                                <label for="username" class="block text-sm font-medium text-[#253D4E]">Nom d'utilisateur</label>
                                <input
                                    id="username"
                                    name="username"
                                    type="text"
                                    value="{{ old('username', $user->username) }}"
                                    class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                />
                                @error('username')
                                    <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-[#253D4E]">Prenom</label>
                                    <input
                                        id="first_name"
                                        name="first_name"
                                        type="text"
                                        value="{{ old('first_name', $user->first_name) }}"
                                        readonly
                                        aria-readonly="true"
                                        class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                    />
                                    @error('first_name')
                                        <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-[#253D4E]">Nom</label>
                                    <input
                                        id="last_name"
                                        name="last_name"
                                        type="text"
                                        value="{{ old('last_name', $user->last_name) }}"
                                        readonly
                                        aria-readonly="true"
                                        class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                    />
                                    @error('last_name')
                                        <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-[#253D4E]">Adresse email</label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                        autocomplete="username"
                                        class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                    />
                                    @error('email')
                                        <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-[#253D4E]">Telephone</label>
                                    <input
                                        id="phone"
                                        name="phone"
                                        type="tel"
                                        value="{{ old('phone', $user->phone) }}"
                                        inputmode="numeric"
                                        maxlength="10"
                                        pattern="[0-9]{0,10}"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                        class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                    />                                    @error('phone')
                                        <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            @if ($user->isStudent() && $user->student)
                                <div class="grid gap-4 sm:grid-cols-3">
                                    <div>
                                        <label for="student_gender" class="block text-sm font-medium text-[#253D4E]">Genre</label>
                                        <input
                                            id="student_gender"
                                            type="text"
                                            value="{{ $genderLabel }}"
                                            readonly
                                            aria-readonly="true"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                        />
                                        <input type="hidden" name="gender" value="{{ old('gender', $user->gender) }}">
                                    </div>

                                    <div>
                                        <label for="student_major_display" class="block text-sm font-medium text-[#253D4E]">Filiere</label>
                                        <input
                                            id="student_major_display"
                                            type="text"
                                            value="{{ $user->student->major }}"
                                            readonly
                                            aria-readonly="true"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                        />
                                    </div>

                                    <div>
                                        <label for="student_level_display" class="block text-sm font-medium text-[#253D4E]">Niveau</label>
                                        <input
                                            id="student_level_display"
                                            type="text"
                                            value="{{ $user->student->level }}"
                                            readonly
                                            aria-readonly="true"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                        />
                                    </div>
                                </div>
                            @else
                                <div class="max-w-sm">
                                    <label for="gender" class="block text-sm font-medium text-[#253D4E]">Genre</label>
                                    <select
                                        id="gender"
                                        name="gender"
                                        disabled
                                        aria-disabled="true"
                                        class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                    >
                                        <option value="">Selectionner</option>
                                        <option value="Male" @selected(old('gender', $user->gender) === 'Male')>Masculin</option>
                                        <option value="Female" @selected(old('gender', $user->gender) === 'Female')>Feminin</option>
                                    </select>
                                    <input type="hidden" name="gender" value="{{ old('gender', $user->gender) }}">
                                    @error('gender')
                                        <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <div>
                                <label for="bio" class="block text-sm font-medium text-[#253D4E]">Bio</label>
                                <textarea
                                    id="bio"
                                    name="bio"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Ajoutez une courte presentation de votre profil."
                                    class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                >{{ old('bio', $user->bio) }}</textarea>
                                <p class="mt-1 text-xs text-[#6b7280]">Visible dans votre compte, jusqu'a 1000 caracteres.</p>
                                @error('bio')
                                    <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                @enderror
                            </div>

                            @if ($user->isTeacher() && $user->teacher)
                                <div class="space-y-4 rounded-xl border border-[#e6ebf3] bg-[#f9fbff] p-4">
                                    <div>
                                        <p class="text-sm font-semibold text-[#101241]">Informations professeur</p>
                                        <p class="mt-1 text-xs text-[#6b7280]">Departements, specialites et identifiant enseignant.</p>
                                    </div>

                                    <div>
                                        <label for="teacher_matricule" class="block text-sm font-medium text-[#253D4E]">Matricule</label>
                                        <input
                                            id="teacher_matricule"
                                            type="text"
                                            value="{{ $user->teacher->matricule }}"
                                            readonly
                                            aria-readonly="true"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] bg-[#f3f4f6] px-3 py-2.5 text-sm text-[#101241] focus:outline-none"
                                        />
                                    </div>

                                    <div>
                                        <span class="block text-sm font-medium text-[#253D4E]">Departements</span>
                                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                            @foreach ($departmentOptions as $departmentOption)
                                                <label class="flex items-center gap-2 rounded-md border border-[#dbe2ef] bg-white px-3 py-2 text-sm text-[#253D4E]">
                                                    <input
                                                        type="checkbox"
                                                        name="teacher_departments[]"
                                                        value="{{ $departmentOption }}"
                                                        @checked(in_array($departmentOption, $selectedTeacherDepartments, true))
                                                        class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30"
                                                    >
                                                    <span>{{ $departmentOption }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('teacher_departments')
                                            <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="teacher_specializations" class="block text-sm font-medium text-[#253D4E]">Specialites</label>
                                        <select
                                            id="teacher_specializations"
                                            name="teacher_specializations[]"
                                            multiple
                                            size="8"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                        >
                                            @foreach ($specializationOptions as $specializationOption)
                                                <option value="{{ $specializationOption }}" @selected(in_array($specializationOption, $selectedTeacherSpecializations, true))>
                                                    {{ $specializationOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="mt-1 text-xs text-[#6b7280]">Maintenez Ctrl (ou Cmd sur Mac) pour selectionner plusieurs specialites.</p>
                                        @error('teacher_specializations')
                                            <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="rounded-lg border border-[#fde68a] bg-[#fffbea] px-3 py-2 text-sm text-[#92400e]">
                                    <p>
                                        Votre email n'est pas encore verifie.
                                        <button form="send-verification" class="underline font-medium hover:no-underline">
                                            Renvoyer le lien de verification
                                        </button>
                                    </p>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="mt-1 text-[#15803d]">Un nouveau lien a ete envoye.</p>
                                    @endif
                                </div>
                            @endif

                            <div class="flex items-center gap-4">
                                <button type="submit" class="inline-flex items-center rounded-md bg-[#3FA4DB] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2f92c8] transition">
                                    Sauvegarder
                                </button>

                                @if (session('status') === 'profile-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2200)"
                                        class="text-sm text-[#1f9d67]"
                                    >Profil mis a jour.</p>
                                @endif
                            </div>
                        </form>
                    </article>

                    <article class="rounded-2xl border border-[#e6ebf3] bg-white p-5 shadow-sm sm:p-6" x-data="{ openDelete: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
                        <h2 class="text-xl font-semibold text-[#101241]">Confidentialite & donnees</h2>
                        <p class="mt-1 text-sm text-[#6b7280]">
                            Gerez vos donnees personnelles liees a votre compte.
                        </p>

                        <div class="mt-5 grid gap-3 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div class="text-sm text-[#5b6478]">
                                <p>Export de donnees: telechargez une copie de vos informations de compte.</p>
                                <p class="mt-1">Suppression de compte: action irreversible.</p>
                            </div>

                            <div class="flex gap-2 sm:flex-col">
                                <button type="button" class="inline-flex items-center rounded-md bg-[#3FA4DB] px-3 py-2 text-xs font-semibold text-white opacity-80 cursor-not-allowed">
                                    Telecharger mes donnees
                                </button>
                                <button
                                    type="button"
                                    @click="openDelete = true"
                                    class="inline-flex items-center rounded-md bg-[#e25555] px-3 py-2 text-xs font-semibold text-white hover:bg-[#cf4646] transition"
                                >
                                    Supprimer mon compte
                                </button>
                            </div>
                        </div>

                        <div x-cloak x-show="openDelete" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/45 px-4" role="dialog" aria-modal="true">
                            <div @click.away="openDelete = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                                <h3 class="text-lg font-semibold text-[#101241]">Confirmer la suppression du compte ?</h3>
                                <p class="mt-1 text-sm text-[#6b7280]">
                                    Cette action supprime definitivement votre compte. Entrez votre mot de passe pour confirmer.
                                </p>

                                <form method="post" action="{{ route('settings.destroy') }}" class="mt-5 space-y-4">
                                    @csrf
                                    @method('delete')

                                    <div>
                                        <label for="delete_password" class="block text-sm font-medium text-[#253D4E]">Mot de passe</label>
                                        <input
                                            id="delete_password"
                                            name="password"
                                            type="password"
                                            class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                        />
                                        @error('password', 'userDeletion')
                                            <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex items-center justify-end gap-3">
                                        <button type="button" @click="openDelete = false" class="rounded-md border border-[#d1d5db] px-3 py-2 text-sm text-[#101241] hover:bg-[#f8fafc] transition">
                                            Annuler
                                        </button>
                                        <button type="submit" class="rounded-md bg-[#e25555] px-3 py-2 text-sm font-semibold text-white hover:bg-[#cf4646] transition">
                                            Supprimer definitivement
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="space-y-6 min-w-0">
                    <article class="rounded-2xl border border-[#e6ebf3] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-xl font-semibold text-[#101241]">Securite & connexion</h2>
                        <p class="mt-1 text-sm text-[#6b7280]">
                            Protegez votre compte et gerez vos sessions actives.
                        </p>

                        <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                            @csrf
                            @method('put')

                            <div>
                                <label for="update_password_current_password" class="block text-sm font-medium text-[#253D4E]">Mot de passe actuel</label>
                                <input
                                    id="update_password_current_password"
                                    name="current_password"
                                    type="password"
                                    autocomplete="current-password"
                                    class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
                            </div>

                            <div>
                                <label for="update_password_password" class="block text-sm font-medium text-[#253D4E]">Nouveau mot de passe</label>
                                <input
                                    id="update_password_password"
                                    name="password"
                                    type="password"
                                    autocomplete="new-password"
                                    class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
                            </div>

                            <div>
                                <label for="update_password_password_confirmation" class="block text-sm font-medium text-[#253D4E]">Confirmer le mot de passe</label>
                                <input
                                    id="update_password_password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    class="mt-1.5 w-full rounded-md border border-[#d1d5db] px-3 py-2.5 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
                            </div>

                            <div class="flex items-center gap-4">
                                <button type="submit" class="inline-flex items-center rounded-md bg-[#3FA4DB] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2f92c8] transition">
                                    Changer le mot de passe
                                </button>

                                @if (session('status') === 'password-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2200)"
                                        class="text-sm text-[#1f9d67]"
                                    >Mot de passe mis a jour.</p>
                                @endif
                            </div>
                        </form>

                        <div class="mt-6 rounded-xl border border-[#e5e7eb] bg-[#f9fbff] p-4">
                            <p class="text-sm font-semibold text-[#101241]">Sessions actives</p>
                            @if (config('session.driver') !== 'database')
                                <p class="mt-1 text-xs text-[#6b7280]">
                                    Le suivi multi-appareils complet necessite le driver de session `database`.
                                </p>
                            @endif

                            <div class="mt-3 space-y-2 text-sm text-[#5b6478]">
                                @forelse ($activeSessions as $session)
                                    <div class="flex items-center justify-between gap-3 rounded-md border border-[#dbe2ef] bg-white px-3 py-2">
                                        <div class="min-w-0">
                                            <p class="truncate text-[#253D4E]">{{ $session['device'] }} | {{ $session['browser'] }}</p>
                                            <p class="text-xs text-[#6b7280]">
                                                {{ $session['last_activity'] }}
                                                @if (!empty($session['ip_address']))
                                                    · IP {{ $session['ip_address'] }}
                                                @endif
                                            </p>
                                        </div>

                                        @if (!empty($session['is_current']))
                                            <span class="text-[#1f9d67] font-medium shrink-0">Cet appareil</span>
                                        @else
                                            <form method="POST" action="{{ route('settings.sessions.destroy', ['sessionId' => $session['id']]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md bg-[#3FA4DB] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#2f92c8] transition">
                                                    Deconnecter
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-[#6b7280]">Aucune session active detectee.</p>
                                @endforelse
                            </div>
                        </div>

                        @if (session('status') === 'session-disconnected')
                            <p class="mt-2 text-sm text-[#1f9d67]">Session deconnectee avec succes.</p>
                        @elseif (session('status') === 'session-current')
                            <p class="mt-2 text-sm text-[#d64545]">Impossible de deconnecter la session courante.</p>
                        @endif
                    </article>

                    <article class="rounded-2xl border border-[#e6ebf3] bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-xl font-semibold text-[#101241]">Notifications</h2>
                        <p class="mt-1 text-sm text-[#6b7280]">
                            Choisissez les alertes utiles pour vos activites LibriGo.
                        </p>

                        <form method="post" action="{{ route('settings.update') }}" class="mt-5 space-y-5">
                            @csrf
                            @method('patch')

                            <input type="hidden" name="notifications_form" value="1">
                            <input type="hidden" name="name" value="{{ $displayName }}">
                            <input type="hidden" name="email" value="{{ $user->email }}">

                            <div>
                                <p class="text-sm font-semibold text-[#253D4E]">Email</p>
                                <div class="mt-2 space-y-2 text-sm text-[#5b6478]">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_due_date" checked class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>M'informer avant l'echeance d'un pret</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_promotions" checked class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>M'envoyer les promotions et offres speciales</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-[#253D4E]">In-app</p>
                                <div class="mt-2 space-y-2 text-sm text-[#5b6478]">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_recommendations" checked class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>Recevoir des recommandations personnalisees</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_new_books" class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>Etre averti des nouveaux livres</span>
                                    </label>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <button type="submit" class="inline-flex items-center rounded-md bg-[#3FA4DB] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2f92c8] transition">
                                    Sauvegarder les notifications
                                </button>
                                @if (session('status') === 'notifications-updated')
                                    <p class="text-sm text-[#1f9d67]">Preferences notifications mises a jour.</p>
                                @endif
                            </div>
                        </form>
                    </article>
                </div>
            </section>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</x-app-layout>
