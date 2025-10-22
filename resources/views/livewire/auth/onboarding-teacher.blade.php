<section class="min-h-screen bg-white md:bg-[#F8F8F8] pt-10 pb-16 md:pt-[136px] md:pb-[150px]">
    <div class="min-h-[calc(100svh-40px-64px)] md:min-h-[calc(100svh-136px-150px)] grid place-items-center px-4">
        <div x-data="{ phase: @entangle('phase') }"
            class="relative mx-auto w-full max-w-[984px] bg-transparent md:bg-white rounded-none md:rounded-[16px] overflow-visible md:overflow-hidden md:transition-[height] md:duration-500 md:ease-in-out motion-reduce:transition-none"
            :class="phase === 1 ? 'md:h-[620px]' : 'md:h-[640px]'">
            <img src="{{ asset('storage/img/Register - haut.svg') }}" alt=""
                class="absolute top-0 left-0 select-none pointer-events-none hidden md:block" loading="lazy" />
            <img src="{{ asset('storage/img/Register - bas.svg') }}" alt=""
                class="absolute bottom-0 right-0 select-none pointer-events-none hidden md:block" loading="lazy" />

            <img src="{{ asset('storage/img/Librigo.svg') }}" alt="LibriGo"
                class="absolute w-[140px] md:w-[181px] h-auto top-6 md:top-[50px] left-1/2 -translate-x-1/2 select-none"
                loading="lazy" />

            <div class="relative h-full w-full px-4 md:px-8 pt-24 md:pt-[119px] pb-10">
                <h1 class="text-2xl md:text-[32px] leading-tight font-medium text-[#03043A] text-center">Finaliser votre
                    profil Professeur</h1>
                <p class="mt-2 text-[14px] md:text-[16px] font-normal text-[#03043A] text-center">Connecté via Google
                </p>

                <!-- Phase 1: username, genre, phone, matricule -->
                <div class="mt-8 w-full max-w-[840px] px-4 md:px-0 mx-auto" x-data="{ phase: @entangle('phase') }">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6" x-show="phase===1"
                        x-transition:enter="md:transform md:ease-out md:duration-300"
                        x-transition:enter-start="md:opacity-0 md:translate-y-2"
                        x-transition:enter-end="md:opacity-100 md:translate-y-0"
                        x-transition:leave="md:transform md:ease-in md:duration-200"
                        x-transition:leave-start="md:opacity-100 md:translate-y-0"
                        x-transition:leave-end="md:opacity-0 md:-translate-y-2">
                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre nom d’utilisateur ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <input type="text" wire:model.live.debounce.400ms="username" minlength="3"
                                maxlength="50"
                                class="mt-2 block w-full rounded-[10px] border @error('username') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                placeholder="Entrez votre nom d’utilisateur" />
                            @error('username')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                            @if ($username !== '')
                                @if ($usernameStatus === 'available')
                                    <div class="text-emerald-600 text-sm">Disponible</div>
                                @elseif ($usernameStatus === 'taken')
                                    <div class="text-rose-600 text-sm">Déjà pris</div>
                                @endif
                            @endif
                        </div>

                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre genre ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <select wire:model.live="gender"
                                class="mt-2 w-full rounded-[10px] border @error('gender') border-red-400 @else border-[#E5E5E5] @enderror px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]">
                                <option value="">–</option>
                                <option value="Male">Homme</option>
                                <option value="Female">Femme</option>
                            </select>
                            @error('gender')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[16px] text-[#666]">Quel est votre numéro ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <input type="tel" wire:model.live="phone" inputmode="numeric" maxlength="10"
                                class="mt-2 w-full rounded-[10px] border border-[#E5E5E5] px-4 py-3 text-[16px] text-[#666] placeholder-[#666] focus:outline-none focus:border-[#66A5C9]"
                                placeholder="Entrez votre numéro" />
                        </div>

                        <div class="md:col-span-3 pb-[20px]">
                            <label class="block text-[16px] text-[#666]">Quel est votre matricule ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <div class="mt-2 flex">
                                <span
                                    class="inline-flex items-center px-3 rounded-l-[10px] border border-r-0 border-[#E5E5E5] bg-gray-50 text-[#333] select-none">UTT-</span>
                                <input type="text" wire:model.live.debounce.300ms="matriculeSuffix"
                                    autocomplete="off" maxlength="9"
                                    class="flex-1 rounded-r-[10px] border @if ($matriculeError) border-red-400 @else border-[#E5E5E5] @endif px-4 py-3 text-[16px] text-[#666] focus:outline-none focus:border-[#66A5C9]" />
                            </div>
                            @if ($matriculeError)
                                <p class="mt-2 text-sm text-rose-600">{{ $matriculeError }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Phase 2: départements & filières -->
                    <div class="grid grid-cols-1 gap-4 md:gap-6" x-show="phase===2"
                        x-transition:enter="md:transform md:ease-out md:duration-300"
                        x-transition:enter-start="md:opacity-0 md:translate-y-2"
                        x-transition:enter-end="md:opacity-100 md:translate-y-0"
                        x-transition:leave="md:transform md:ease-in md:duration-200"
                        x-transition:leave-start="md:opacity-100 md:translate-y-0"
                        x-transition:leave-end="md:opacity-0 md:-translate-y-2">
                        <div>
                            <label class="block text-[16px] text-[#666]">Quels sont vos départements ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <div x-data="multiSelect({ allOptions: @js($departmentOptions), selected: @entangle('departments'), onChange: (sel) => $wire.set('departments', sel) })" x-init="init()" x-cloak class="mt-2">
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="(tag, idx) in selected" :key="'dep-' + idx">
                                        <span
                                            class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
                                            <span x-text="tag"></span>
                                            <button type="button" @click="remove(idx)"
                                                class="text-gray-500 hover:text-gray-800">×</button>
                                        </span>
                                    </template>
                                </div>
                                <input type="text" x-model="query" @input="filter()"
                                    class="mt-2 block w-full border rounded-md px-3 py-2"
                                    placeholder="Entrez vos départements" />
                                <ul x-show="isOpen" @click.outside="isOpen=false"
                                    class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
                                    <template x-for="(opt, i) in filtered" :key="'dep-opt-' + i">
                                        <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)"
                                            x-text="opt"></li>
                                    </template>
                                    <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun résultat
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[16px] text-[#666]">Quels sont vos filières ? <span
                                    class="text-[#66A5C9]">*</span></label>
                            <div x-data="multiSelect({ allOptions: @js($specializationOptions), selected: @entangle('specializations'), onChange: (sel) => $wire.set('specializations', sel) })" x-init="init()" x-cloak class="mt-2">
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="(tag, idx) in selected" :key="'spec-' + idx">
                                        <span
                                            class="inline-flex items-center gap-2 px-2 py-1 text-sm bg-gray-100 rounded">
                                            <span x-text="tag"></span>
                                            <button type="button" @click="remove(idx)"
                                                class="text-gray-500 hover:text-gray-800">×</button>
                                        </span>
                                    </template>
                                </div>
                                <input type="text" x-model="query" @input="filter()"
                                    class="mt-2 block w-full border rounded-md px-3 py-2"
                                    placeholder="Entrez vos filières" />
                                <ul x-show="isOpen" @click.outside="isOpen=false"
                                    class="mt-1 border rounded-md max-h-40 overflow-auto bg-white">
                                    <template x-for="(opt, i) in filtered" :key="'spec-opt-' + i">
                                        <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" @click="add(opt)"
                                            x-text="opt"></li>
                                    </template>
                                    <li x-show="filtered.length===0" class="px-3 py-2 text-gray-500">Aucun résultat
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <button type="button" x-show="phase===1" wire:click="next"
                        class="mt-6 w-full h-[56px] rounded-full text-white text-[22px] font-medium transition {{ $this->phase1Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                        @disabled(!$this->phase1Ready)>Suivant</button>

                    <div class="mt-8 grid md:grid-cols-2 gap-3">
                        <button type="button" x-show="phase===2" wire:click="back"
                            class="h-[56px] rounded-full border border-[#E5E5E5] text-[#03043A] font-medium hover:bg-gray-50">Retour</button>
                        <button type="button" x-show="phase===2" wire:click="submit"
                            class="h-[56px] rounded-full text-white text-[20px] font-medium transition {{ $this->phase2Ready ? 'bg-[#66A5C9] hover:opacity-95' : 'bg-[#C9C9C9] cursor-not-allowed' }}"
                            @disabled(!$this->phase2Ready)>Continuer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('multiSelect', ({
            allOptions,
            selected,
            onChange
        }) => ({
            all: Array.isArray(allOptions) ? allOptions : [],
            selected: Array.isArray(selected) ? selected : [],
            query: '',
            filtered: [],
            isOpen: false,
            init() {
                this.filtered = this.all.filter(o => !this.selected.includes(o));
            },
            filter() {
                const q = (this.query || '').toLowerCase();
                this.filtered = this.all.filter(o => o.toLowerCase().includes(q)).filter(o => !this
                    .selected.includes(o));
                this.isOpen = true;
            },
            add(opt) {
                if (!this.selected.includes(opt)) {
                    this.selected.push(opt);
                    if (onChange) onChange(this.selected);
                }
                this.query = '';
                this.filtered = this.all.filter(o => !this.selected.includes(o));
                this.isOpen = false;
            },
            remove(i) {
                this.selected.splice(i, 1);
                this.filtered = this.all.filter(o => !this.selected.includes(o));
                if (onChange) onChange(this.selected);
            }
        }));
    });
</script>
