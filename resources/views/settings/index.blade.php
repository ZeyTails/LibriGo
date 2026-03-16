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
    $bannerUrl = $toMediaUrl($user?->banner);
    $initials = collect(preg_split('/\s+/', $displayName) ?: [])
        ->filter()
        ->map(fn (string $part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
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
    $subscriptions = (array) ($user->subscriptions ?? []);
    $emailSubscriptions = (array) ($subscriptions['email'] ?? []);
    $inAppSubscriptions = (array) ($subscriptions['in_app'] ?? []);
@endphp

<x-app-layout :show-navigation="false" :show-footer="false" :full-width-header="true">
    <x-slot name="header">
        @include('layouts.dashboard-navigation')
    </x-slot>

    <div class="min-h-screen bg-[#f4f6fb] py-8 sm:py-10">
        <div class="mx-auto w-full max-w-[96rem] px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="relative">
                <div class="relative overflow-hidden rounded-[1.75rem] bg-[#89b7d5] shadow-sm">
                    @if ($bannerUrl)
                        <img src="{{ $bannerUrl }}" alt="Banniere de {{ $displayName }}" class="h-[210px] w-full object-cover sm:h-[255px] lg:h-[280px]">
                        <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(107,160,193,0.52),rgba(154,201,228,0.14),rgba(94,149,183,0.34))]"></div>
                    @else
                        <div class="h-[210px] w-full bg-[linear-gradient(135deg,#87b8d7_0%,#91c1dc_48%,#7eafd1_100%)] sm:h-[255px] lg:h-[280px]"></div>
                    @endif

                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(255,255,255,0.26),transparent_30%),radial-gradient(circle_at_85%_18%,rgba(255,255,255,0.18),transparent_24%),linear-gradient(180deg,rgba(255,255,255,0.08),rgba(255,255,255,0))]"></div>

                    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-40" viewBox="0 0 1440 360" preserveAspectRatio="none" fill="none" aria-hidden="true">
                        <path d="M-140 210C70 120 250 70 430 95C615 120 786 220 1010 190C1178 168 1292 104 1498 122" stroke="white" stroke-width="1.5"/>
                        <path d="M-120 236C110 154 274 98 454 117C633 136 783 232 985 215C1172 199 1311 119 1510 139" stroke="white" stroke-opacity="0.9" stroke-width="1.5"/>
                        <path d="M-90 264C141 183 320 130 498 145C677 160 824 252 1035 240C1221 228 1362 146 1544 164" stroke="white" stroke-opacity="0.75" stroke-width="1.5"/>
                        <path d="M1040 58C1128 68 1229 91 1314 136C1386 174 1452 230 1510 281" stroke="white" stroke-opacity="0.55" stroke-width="1.2"/>
                        <path d="M1000 72C1102 82 1215 111 1298 158C1370 198 1430 249 1496 310" stroke="white" stroke-opacity="0.45" stroke-width="1.2"/>
                    </svg>

                    <form method="post" action="{{ route('settings.media.update') }}" enctype="multipart/form-data" class="absolute right-4 top-4 sm:right-5 sm:top-5" data-media-form data-turbo="false" x-data="{ open: false }">
                        @csrf
                        @method('patch')
                        <input id="banner-input" type="file" name="banner" accept="image/png,image/jpeg,image/webp" class="sr-only" onchange="this.form.requestSubmit()">
                        <button type="button" @click="open = !open" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/95 text-[#3FA4DB] shadow-lg shadow-black/10 ring-1 ring-white/50 transition hover:bg-white sm:h-10 sm:w-10" title="Options de la banniere">
                            <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                        </button>
                        <div x-cloak x-show="open" @click.outside="open = false" class="absolute right-0 top-12 z-20 w-48 overflow-hidden rounded-2xl border border-[#E2E8F3] bg-white p-1.5 shadow-[0_18px_40px_rgba(15,35,70,0.16)]">
                            <label for="banner-input" @click="open = false" class="flex cursor-pointer items-center rounded-xl px-3 py-2 text-sm font-medium text-[#253D4E] transition hover:bg-[#F5F8FC]">
                                {{ $bannerUrl ? 'Modifier la banniere' : 'Ajouter une banniere' }}
                            </label>
                            @if ($bannerUrl)
                                <button type="submit" name="remove_banner" value="1" @click="open = false" class="flex w-full items-center rounded-xl px-3 py-2 text-left text-sm font-medium text-[#d64545] transition hover:bg-[#FFF4F4]">
                                    Supprimer la banniere
                                </button>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="relative z-10 -mt-14 px-4 sm:-mt-[4.5rem] sm:px-8">
                    <div class="rounded-[1.75rem] border border-white/70 bg-[#f7f7f8]/95 px-5 py-4 shadow-[0_18px_45px_rgba(15,35,70,0.08)] backdrop-blur sm:px-6 sm:py-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-5">
                            <div class="relative shrink-0">
                                <div class="h-[5.4rem] w-[5.4rem] overflow-hidden rounded-[1rem] bg-[#d1d5db] sm:h-[4.9rem] sm:w-[4.9rem]">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Avatar de {{ $displayName }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-base font-semibold text-white/80">
                                            {{ $initials !== '' ? $initials : 'LG' }}
                                        </div>
                                    @endif
                                </div>

                                <form method="post" action="{{ route('settings.media.update') }}" enctype="multipart/form-data" class="absolute -bottom-1 -right-1" data-media-form data-turbo="false" x-data="{ open: false }">
                                    @csrf
                                    @method('patch')
                                    <input id="avatar-input" type="file" name="avatar" accept="image/png,image/jpeg,image/webp" class="sr-only" onchange="this.form.requestSubmit()">
                                    <button type="button" @click="open = !open" class="inline-flex h-8 w-8 items-center justify-center rounded-[0.5rem] bg-white text-[#3FA4DB] shadow-md shadow-black/10 ring-1 ring-gray-200 transition hover:bg-gray-50" title="Options de la photo">
                                        <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                        </svg>
                                    </button>
                                    <div x-cloak x-show="open" @click.outside="open = false" class="absolute -right-1 top-10 z-20 w-44 overflow-hidden rounded-2xl border border-[#E2E8F3] bg-white p-1.5 shadow-[0_18px_40px_rgba(15,35,70,0.16)]">
                                        <label for="avatar-input" @click="open = false" class="flex cursor-pointer items-center rounded-xl px-3 py-2 text-sm font-medium text-[#253D4E] transition hover:bg-[#F5F8FC]">
                                            {{ $avatarUrl ? 'Modifier la photo' : 'Ajouter une photo' }}
                                        </label>
                                        @if ($avatarUrl)
                                            <button type="submit" name="remove_avatar" value="1" @click="open = false" class="flex w-full items-center rounded-xl px-3 py-2 text-left text-sm font-medium text-[#d64545] transition hover:bg-[#FFF4F4]">
                                                Supprimer la photo
                                            </button>
                                        @endif
                                    </div>
                                </form>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate text-[1.02rem] font-semibold leading-tight text-[#17195b] sm:text-[1.20rem]">{{ $displayName }}</p>
                                        <p class="mt-1 truncate text-[0.84rem] text-[#1f245e] sm:text-[0.85rem]">{{ $user->email }}</p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold sm:justify-end">
                                        <span class="rounded-full bg-[#edf4fb] px-2.5 py-1 uppercase tracking-[0.13em] text-[#476a8e]">
                                            {{ $roleLabel }}
                                        </span>

                                        @if (!empty($user->email_verified_at))
                                            <span class="inline-flex items-center gap-1 rounded-full bg-[#e8f8ef] px-2.5 py-1 text-[#1d8d58]">
                                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <path d="M16.667 5L7.5 14.167 3.333 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Verifie
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-3 px-1 text-xs sm:px-2">
                    @error('avatar')
                        <p class="font-semibold text-[#d64545]">{{ $message }}</p>
                    @enderror

                    @error('banner')
                        <p class="font-semibold text-[#d64545]">{{ $message }}</p>
                    @enderror

                    @if (session('status') === 'media-updated')
                        <p class="font-semibold text-[#1f9d67]">Photo de profil ou banniere mise a jour.</p>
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
                                    <div class="flex items-center gap-2">
                                        <label for="email" class="block text-sm font-medium text-[#253D4E]">Adresse email</label>
                                        @if (!empty($user->email_verified_at))
                                            <span class="inline-flex items-center gap-1 rounded-full bg-[#e8f8ef] px-2 py-0.5 text-[10px] font-semibold text-[#1d8d58]">
                                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                    <path d="M16.667 5L7.5 14.167 3.333 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                Verifie
                                            </span>
                                        @endif
                                    </div>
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
                                @if ($user->isTeacher() && $user->teacher)
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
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
                                <div
                                    x-data="teacherSelection({
                                        initialDepartments: @js(array_values($selectedTeacherDepartments)),
                                        initialSpecializations: @js(array_values($selectedTeacherSpecializations)),
                                        departmentOptions: @js($departmentOptions),
                                        specializationOptions: @js($specializationOptions),
                                    })"
                                    class="grid gap-4 lg:grid-cols-2"
                                >
                                    <div>
                                        <div class="flex items-center justify-between gap-3">
                                            <label class="block text-sm font-medium text-[#253D4E]">Departements</label>
                                            <button
                                                type="button"
                                                @click="open('departments')"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#3FA4DB] text-white transition hover:bg-[#2f92c8]"
                                                aria-label="Ajouter un departement"
                                            >
                                                <span class="text-lg leading-none">+</span>
                                            </button>
                                        </div>

                                        <div class="mt-1.5 min-h-[44px] rounded-md border border-[#d1d5db] bg-white px-3 py-2">
                                            <div class="flex flex-wrap gap-2" x-show="departments.length > 0">
                                                <template x-for="(department, index) in departments" :key="'department-' + index">
                                                    <span class="inline-flex items-center gap-2 rounded-full bg-[#edf4fb] px-3 py-1 text-xs font-semibold text-[#476a8e]">
                                                        <span x-text="department"></span>
                                                        <button type="button" @click="remove('departments', index)" class="text-[#476a8e] hover:text-[#253D4E]">×</button>
                                                    </span>
                                                </template>
                                            </div>
                                            <p x-show="departments.length === 0" class="text-sm text-[#8a94a6]">Aucun departement selectionne.</p>
                                        </div>

                                        <template x-for="(department, index) in departments" :key="'department-input-' + index">
                                            <input type="hidden" name="teacher_departments[]" :value="department">
                                        </template>

                                        @error('teacher_departments')
                                            <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between gap-3">
                                            <label class="block text-sm font-medium text-[#253D4E]">Matieres</label>
                                            <button
                                                type="button"
                                                @click="open('specializations')"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#3FA4DB] text-white transition hover:bg-[#2f92c8]"
                                                aria-label="Ajouter une matiere"
                                            >
                                                <span class="text-lg leading-none">+</span>
                                            </button>
                                        </div>

                                        <div class="mt-1.5 min-h-[44px] rounded-md border border-[#d1d5db] bg-white px-3 py-2">
                                            <div class="flex flex-wrap gap-2" x-show="specializations.length > 0">
                                                <template x-for="(specialization, index) in specializations" :key="'specialization-' + index">
                                                    <span class="inline-flex items-center gap-2 rounded-full bg-[#edf4fb] px-3 py-1 text-xs font-semibold text-[#476a8e]">
                                                        <span x-text="specialization"></span>
                                                        <button type="button" @click="remove('specializations', index)" class="text-[#476a8e] hover:text-[#253D4E]">×</button>
                                                    </span>
                                                </template>
                                            </div>
                                            <p x-show="specializations.length === 0" class="text-sm text-[#8a94a6]">Aucune matiere selectionnee.</p>
                                        </div>

                                        <template x-for="(specialization, index) in specializations" :key="'specialization-input-' + index">
                                            <input type="hidden" name="teacher_specializations[]" :value="specialization">
                                        </template>

                                        @error('teacher_specializations')
                                            <p class="mt-1 text-xs text-[#d64545]">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div
                                        x-cloak
                                        x-show="showModal"
                                        class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/45 px-4"
                                        role="dialog"
                                        aria-modal="true"
                                    >
                                        <div @click.away="close()" class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-xl">
                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <h3 class="text-lg font-semibold text-[#101241]" x-text="modalTitle"></h3>
                                                    <p class="mt-1 text-sm text-[#6b7280]" x-text="modalHint"></p>
                                                </div>
                                                <button type="button" @click="close()" class="rounded-full p-2 text-[#6b7280] transition hover:bg-[#f3f6fb] hover:text-[#253D4E]">
                                                    <x-heroicon-o-x-mark class="h-5 w-5" />
                                                </button>
                                            </div>

                                            <div class="mt-4">
                                                <input
                                                    type="text"
                                                    x-model="query"
                                                    @input="filter()"
                                                    :placeholder="modalPlaceholder"
                                                    class="w-full rounded-xl border border-[#d1d5db] px-4 py-3 text-sm text-[#101241] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/25"
                                                />
                                            </div>

                                            <div class="mt-4 max-h-[320px] overflow-y-auto rounded-xl border border-[#e6ebf3]">
                                                <template x-if="filteredOptions.length > 0">
                                                    <div class="divide-y divide-[#eef2f7]">
                                                        <template x-for="option in filteredOptions" :key="activeType + '-' + option">
                                                            <button
                                                                type="button"
                                                                @click="toggle(option)"
                                                                class="flex w-full items-center justify-between px-4 py-3 text-left text-sm text-[#253D4E] transition hover:bg-[#f7fbff]"
                                                            >
                                                                <span x-text="option"></span>
                                                                <span x-show="isSelected(option)" class="text-[#3FA4DB]">
                                                                    <x-heroicon-o-check class="h-5 w-5" />
                                                                </span>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="filteredOptions.length === 0">
                                                    <div class="px-4 py-6 text-sm text-[#8a94a6]">
                                                        Aucun resultat.
                                                    </div>
                                                </template>
                                            </div>

                                            <div class="mt-5 flex items-center justify-end gap-3">
                                                <button type="button" @click="close()" class="rounded-md border border-[#d1d5db] px-4 py-2 text-sm text-[#101241] transition hover:bg-[#f8fafc]">
                                                    Fermer
                                                </button>
                                            </div>
                                        </div>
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
                    <article id="notifications-settings" class="rounded-2xl border border-[#e6ebf3] bg-white p-5 shadow-sm sm:p-6">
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
                                        <input type="checkbox" value="1" name="notif_due_date" {{ old('notif_due_date', $emailSubscriptions['due_date'] ?? true) ? 'checked' : '' }} class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>M'informer avant l'echeance d'un pret</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_promotions" {{ old('notif_promotions', $emailSubscriptions['promotions'] ?? true) ? 'checked' : '' }} class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>M'envoyer les promotions et offres speciales</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_password_changed" {{ old('notif_password_changed', $emailSubscriptions['password_changed'] ?? true) ? 'checked' : '' }} class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>M'avertir quand mon mot de passe est modifie</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-[#253D4E]">In-app</p>
                                <div class="mt-2 space-y-2 text-sm text-[#5b6478]">
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_recommendations" {{ old('notif_recommendations', $inAppSubscriptions['recommendations'] ?? true) ? 'checked' : '' }} class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                        <span>Recevoir des recommandations personnalisees</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="checkbox" value="1" name="notif_new_books" {{ old('notif_new_books', $inAppSubscriptions['new_books'] ?? false) ? 'checked' : '' }} class="rounded border-[#d1d5db] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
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

    <script>
        window.teacherSelection = ({
            initialDepartments = [],
            initialSpecializations = [],
            departmentOptions = [],
            specializationOptions = [],
        }) => ({
            departments: Array.isArray(initialDepartments) ? [...initialDepartments] : [],
            specializations: Array.isArray(initialSpecializations) ? [...initialSpecializations] : [],
            departmentOptions: Array.isArray(departmentOptions) ? departmentOptions : [],
            specializationOptions: Array.isArray(specializationOptions) ? specializationOptions : [],
            activeType: null,
            showModal: false,
            query: '',
            filteredOptions: [],
            get modalTitle() {
                return this.activeType === 'departments' ? 'Selectionner des departements' : 'Selectionner des matieres';
            },
            get modalHint() {
                return this.activeType === 'departments'
                    ? 'Choisissez un ou plusieurs departements a rattacher a votre profil.'
                    : 'Choisissez les matieres que vous enseignez.';
            },
            get modalPlaceholder() {
                return this.activeType === 'departments'
                    ? 'Rechercher un departement'
                    : 'Rechercher une matiere';
            },
            get activeOptions() {
                return this.activeType === 'departments' ? this.departmentOptions : this.specializationOptions;
            },
            get activeSelected() {
                return this.activeType === 'departments' ? this.departments : this.specializations;
            },
            open(type) {
                this.activeType = type;
                this.showModal = true;
                this.query = '';
                this.filter();
            },
            close() {
                this.showModal = false;
                this.activeType = null;
                this.query = '';
                this.filteredOptions = [];
            },
            filter() {
                const q = (this.query || '').toLowerCase();
                this.filteredOptions = this.activeOptions.filter((option) => option.toLowerCase().includes(q));
            },
            isSelected(option) {
                return this.activeSelected.includes(option);
            },
            toggle(option) {
                const key = this.activeType === 'departments' ? 'departments' : 'specializations';
                if (this[key].includes(option)) {
                    this[key] = this[key].filter((item) => item !== option);
                } else {
                    this[key] = [...this[key], option];
                }
                this.filter();
            },
            remove(type, index) {
                if (type === 'departments') {
                    this.departments.splice(index, 1);
                    return;
                }
                this.specializations.splice(index, 1);
            },
        });

        (() => {
            const bindMediaForms = () => {
                document.querySelectorAll('form[data-media-form]').forEach((form) => {
                    if (form.dataset.mediaFormBound === '1') {
                        return;
                    }

                    form.dataset.mediaFormBound = '1';

                    form.addEventListener('submit', async (event) => {
                        event.preventDefault();

                        const payload = new FormData(form);
                        const submitter = event.submitter;

                        if (submitter instanceof HTMLButtonElement && submitter.name) {
                            payload.append(submitter.name, submitter.value);
                        }

                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                body: payload,
                                credentials: 'same-origin',
                                headers: {
                                    'Accept': 'text/html',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });

                            if (response.redirected && response.url) {
                                window.location.assign(response.url);
                                return;
                            }

                            window.location.reload();
                        } catch (_) {
                            form.submit();
                        }
                    });
                });
            };

            bindMediaForms();
            document.addEventListener('DOMContentLoaded', bindMediaForms, { once: true });
            document.addEventListener('livewire:navigated', bindMediaForms);
        })();
    </script>
</x-app-layout>
