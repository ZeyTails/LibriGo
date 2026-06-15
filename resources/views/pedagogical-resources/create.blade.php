<div x-data="{
    setDroppedFiles(refName, event) {
        const input = this.$refs[refName];

        if (!input || !event.dataTransfer || !event.dataTransfer.files || !event.dataTransfer.files.length) {
            return;
        }

        input.files = event.dataTransfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
}">
    @include('layouts.dashboard-navigation')

    <div class="bg-[#f7f8fb] min-h-screen py-6 sm:py-10">
        <div class="max-w-[95rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            <section class="rounded-[28px] border border-slate-100 bg-white shadow-sm overflow-hidden">
                <div class="px-5 py-5 sm:px-7 sm:py-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="inline-block h-[16px] w-[6px] sm:h-[20px] sm:w-[8px] bg-[#2d9cdb]"></span>
                            <h1 class="text-[#282773] text-lg sm:text-xl lg:text-2xl font-semibold">{{ $pageTitle ?? 'Créer un support pédagogique' }}</h1>
                        </div>

                        <a
                            href="{{ route('ebooks.index', ['tab' => 'pedagogique']) }}"
                            wire:navigate
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-[#d7ddea] px-4 py-2.5 text-sm font-semibold text-[#58627a] hover:bg-slate-50 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                            Retour
                        </a>
                    </div>
                </div>

                <form wire:submit="save" class="px-5 pb-5 sm:px-7 sm:pb-6">
                    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.18fr)_320px] xl:gap-7">
                        <div class="space-y-7">
                            <div class="grid gap-4 xl:grid-cols-[minmax(0,1.65fr)_minmax(260px,0.95fr)]">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Titre du cours / support</label>
                                    <input type="text" wire:model.defer="supportTitle" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                    @error('supportTitle') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Niveau</label>
                                    <select wire:model.defer="supportLevel" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        <option value="">Sélectionner</option>
                                        @foreach($supportLevelOptions as $levelOption)
                                            <option value="{{ $levelOption }}">{{ $levelOption }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportLevel') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-3">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Semestre</label>
                                    <select wire:model.defer="supportSemester" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        <option value="">Sélectionner</option>
                                        @foreach($supportSemesterOptions as $semesterOption)
                                            <option value="{{ $semesterOption }}">{{ $semesterOption }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportSemester') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Discipline / ECUE</label>
                                    <select wire:model.defer="supportSpecializationCode" @disabled(count($supportDisciplineOptions) === 1) class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] disabled:bg-slate-50 disabled:text-[#58627a] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        @if(count($supportDisciplineOptions) !== 1)
                                            <option value="">Sélectionner</option>
                                        @endif
                                        @foreach($supportDisciplineOptions as $disciplineOption)
                                            <option value="{{ $disciplineOption }}">{{ $disciplineOption }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportSpecializationCode') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Filière / Département</label>
                                    <select wire:model.defer="supportDepartmentCode" @disabled(count($supportDepartmentOptions) === 1) class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] disabled:bg-slate-50 disabled:text-[#58627a] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        @if(count($supportDepartmentOptions) !== 1)
                                            <option value="">Sélectionner</option>
                                        @endif
                                        @foreach($supportDepartmentOptions as $departmentOption)
                                            <option value="{{ $departmentOption }}">{{ $departmentOption }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportDepartmentCode') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_minmax(420px,0.98fr)]">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Description courte</label>
                                    <textarea wire:model.defer="supportDescription" rows="5" class="min-h-[140px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 py-3 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20"></textarea>
                                    @error('supportDescription') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Type de document</label>
                                    <div class="grid min-h-[140px] place-content-center gap-x-10 gap-y-6 rounded-[10px] border border-[#d7ddea] bg-white px-6 py-5 sm:grid-cols-2 xl:grid-cols-3">
                                        @foreach($supportTypeOptions as $value => $label)
                                            <label class="flex items-center gap-2.5 whitespace-nowrap text-[15px] font-semibold leading-5 text-[#2d2d7c]">
                                                <input type="radio" wire:model.defer="supportType" value="{{ $value }}" class="border-[#60aee3] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('supportType') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_minmax(420px,0.98fr)]">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Ressources annexes</label>
                                    <div
                                        x-data="{ dragging: false }"
                                        @dragenter.prevent="dragging = true"
                                        @dragover.prevent="dragging = true"
                                        @dragleave.prevent="dragging = false"
                                        @drop.prevent="dragging = false; $root.setDroppedFiles('supportAttachmentFilesInput', $event)"
                                        class="rounded-[10px] border border-[#d7ddea] bg-white transition-colors"
                                        :class="dragging ? 'border-[#2d9cdb] bg-[#eef8ff]' : ''"
                                    >
                                        <input x-ref="supportAttachmentFilesInput" id="support-attachment-files" type="file" wire:model="supportAttachmentFiles" multiple accept=".pdf,.epub,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.jpg,.jpeg,.png,.webp,.txt,.csv" class="sr-only">
                                        <label for="support-attachment-files" class="flex h-[86px] cursor-pointer items-center justify-around px-4 py-6 text-[#3FA4DB]">
                                            <span class="text-5xl font-light leading-none">+</span>
                                            <span class="h-12 w-px bg-[#d7ddea]"></span>
                                            <span class="text-5xl font-light leading-none">+</span>
                                            <span class="h-12 w-px bg-[#d7ddea]"></span>
                                            <span class="text-5xl font-light leading-none">+</span>
                                        </label>
                                    </div>
                                    <p class="mt-2 text-xs text-[#8B8BB3]">Ajoutez jusqu’à 3 annexes. PDF, documents Office, images et archives sont acceptés.</p>
                                    @if(($existingAttachments ?? collect())->isNotEmpty())
                                        <div class="mt-3 space-y-2">
                                            @foreach($existingAttachments as $attachment)
                                                <div class="flex items-center gap-3 rounded-[10px] bg-[#f2f5fa] px-3 py-2 text-sm text-[#58627a]">
                                                    <span class="inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-white text-[#3FA4DB]">+</span>
                                                    <span class="truncate font-medium">{{ $attachment->original_filename }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($supportAttachmentFiles !== [])
                                        <div class="mt-3 space-y-2">
                                            @foreach($supportAttachmentFiles as $attachmentFile)
                                                <div class="flex items-center gap-3 rounded-[10px] bg-[#f7f8fb] px-3 py-2 text-sm text-[#58627a]">
                                                    <span class="inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-white text-[#3FA4DB]">+</span>
                                                    <span class="truncate font-medium">{{ $attachmentFile->getClientOriginalName() }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @error('supportAttachmentFiles') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                    @error('supportAttachmentFiles.*') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Visibilité</label>
                                    <div class="grid min-h-[86px] content-start gap-x-8 gap-y-4 rounded-[10px] border border-[#d7ddea] bg-white px-5 py-4 sm:grid-cols-2">
                                        @foreach($supportVisibilityOptions as $value => $label)
                                            <label class="flex items-start gap-2.5 text-[15px] font-semibold leading-5 text-[#2d2d7c]">
                                                <input type="radio" wire:model.defer="supportVisibility" value="{{ $value }}" class="mt-0.5 border-[#60aee3] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('supportVisibility') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-3">
                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Langue</label>
                                    <select wire:model.defer="supportLanguage" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        @foreach($supportLanguageOptions as $languageValue => $languageLabel)
                                            <option value="{{ $languageValue }}">{{ $languageLabel }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportLanguage') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Année académique</label>
                                    <input type="text" wire:model.defer="supportAcademicYear" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20" placeholder="2025-2026">
                                    @error('supportAcademicYear') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-[15px] font-semibold text-[#2d2d7c]">Catégorie</label>
                                    <select wire:model.defer="supportCategoryId" class="h-[52px] w-full rounded-[10px] border border-[#d7ddea] bg-white px-4 text-sm text-[#282773] focus:border-[#3FA4DB] focus:outline-none focus:ring-2 focus:ring-[#3FA4DB]/20">
                                        <option value="">Aucune</option>
                                        @foreach($supportCategories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('supportCategoryId') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 xl:sticky xl:top-6">
                            <div>
                                <label class="block text-[15px] font-semibold text-[#2d2d7c]">Fichier principal</label>
                                <div
                                    x-data="{ dragging: false }"
                                    @dragenter.prevent="dragging = true"
                                    @dragover.prevent="dragging = true"
                                    @dragleave.prevent="dragging = false"
                                    @drop.prevent="dragging = false; $root.setDroppedFiles('supportResourceFileInput', $event)"
                                    @click="$refs.supportResourceFileInput.click()"
                                    class="mt-2 rounded-[14px] border-2 border-dashed bg-[#fcfeff] p-5 text-center transition-colors cursor-pointer"
                                    :class="dragging ? 'border-[#2d9cdb] bg-[#eef8ff]' : 'border-[#4ba3dd]'"
                                >
                                    <div class="space-y-4">
                                        <div class="relative mx-auto flex w-full items-center justify-center rounded-[12px] bg-[#f4f9fd] px-6 py-10 text-[#9cccf0] overflow-hidden">
                                            <div class="flex h-16 w-16 items-center justify-center rounded-[18px] border border-[#cce5f7] bg-white/70">
                                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15V7" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.5 10.5 12 7l3.5 3.5" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 17h10" />
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="mt-4 space-y-1.5">
                                            <p class="text-sm font-semibold text-[#7f93bc]">PDF</p>
                                            <p class="text-xs text-[#9aa8c9]">Taille maximale 50 Mo</p>
                                        </div>

                                        <div class="space-y-2">
                                            <input x-ref="supportResourceFileInput" id="support-resource-file" type="file" wire:model="supportResourceFile" accept=".pdf,.epub,.docx,.pptx,.zip" class="sr-only">
                                            <p class="mx-auto max-w-[240px] text-sm text-[#6d72b5] truncate">
                                                {{ $supportResourceFile?->getClientOriginalName() ?: ($existingMainFileName ?? 'Aucun fichier sélectionné.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @error('supportResourceFile') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div class="xl:pt-6">
                                <label class="block text-[15px] font-semibold text-[#2d2d7c]">Options d'accès</label>
                                <div class="mt-2 rounded-[14px] border border-[#d7ddea] bg-white p-4">
                                    <div class="grid gap-4">
                                        <label class="flex items-center gap-3 text-sm font-semibold text-[#2d2d7c]">
                                            <input type="checkbox" wire:model.defer="supportIsReadableOnline" class="rounded border-[#60aee3] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                            <span>Lecture en ligne</span>
                                        </label>

                                        <label class="flex items-center gap-3 text-sm font-semibold text-[#2d2d7c]">
                                            <input type="checkbox" wire:model.defer="supportIsDownloadable" class="rounded border-[#60aee3] text-[#3FA4DB] focus:ring-[#3FA4DB]/30">
                                            <span>Téléchargement autorisé</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a
                            href="{{ route('ebooks.index', ['tab' => 'pedagogique']) }}"
                            wire:navigate
                            class="inline-flex items-center justify-center rounded-full border border-[#d7ddea] px-5 py-2.5 text-sm font-semibold text-[#58627a] hover:bg-slate-50 transition"
                        >
                            Annuler
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-[#3FA4DB] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#2f89bb] transition disabled:opacity-60" wire:loading.attr="disabled" wire:target="save,supportResourceFile,supportAttachmentFiles">
                            <span wire:loading.remove wire:target="save">{{ $submitLabel ?? 'Créer le support' }}</span>
                            <span wire:loading wire:target="save">Enregistrement...</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
