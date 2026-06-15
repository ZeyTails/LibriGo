<?php

namespace App\Livewire;

use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Enums\SpecializationEnum;
use App\Models\Category;
use App\Models\PedagogicalResource;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class PedagogicalResourceEdit extends Component
{
    use WithFileUploads;

    public PedagogicalResource $resource;
    public string $supportTitle = '';
    public string $supportType = 'cours-magistral';
    public string $supportDescription = '';
    public string $supportLanguage = 'fr';
    public $supportPageCount = null;
    public ?string $supportDepartmentCode = null;
    public ?string $supportSpecializationCode = null;
    public ?string $supportAcademicYear = null;
    public ?string $supportSemester = null;
    public ?string $supportLevel = null;
    public $supportCategoryId = null;
    public string $supportVisibility = 'teachers';
    public bool $supportIsDownloadable = true;
    public bool $supportIsReadableOnline = true;
    public $supportResourceFile = null;
    public array $supportAttachmentFiles = [];
    public array $supportDepartmentOptions = [];
    public array $supportSpecializationOptions = [];

    public function mount(PedagogicalResource $resource): void
    {
        $user = Auth::user();
        abort_unless($user?->isTeacher(), 403);
        abort_unless($resource->uploaded_by_user_id === $user->id, 403);

        $this->resource = $resource->load(['attachments', 'category']);
        $this->supportDepartmentOptions = $this->resolveTeacherDepartments($user?->teacher);
        $this->supportSpecializationOptions = $this->resolveTeacherSpecializations($user?->teacher);

        if (count($this->supportDepartmentOptions) === 1) {
            $this->supportDepartmentCode = $this->supportDepartmentOptions[0];
        }

        if (count($this->supportSpecializationOptions) === 1) {
            $this->supportSpecializationCode = $this->supportSpecializationOptions[0];
        }

        $this->fill([
            'supportTitle' => $resource->title,
            'supportType' => $resource->type,
            'supportDescription' => (string) ($resource->description ?? ''),
            'supportLanguage' => (string) ($resource->language ?? 'fr'),
            'supportPageCount' => $resource->page_count,
            'supportDepartmentCode' => $resource->department_code,
            'supportSpecializationCode' => $resource->specialization_code,
            'supportAcademicYear' => $resource->academic_year,
            'supportSemester' => $resource->semester,
            'supportLevel' => $resource->level,
            'supportCategoryId' => $resource->category_id,
            'supportVisibility' => $resource->visibility,
            'supportIsDownloadable' => (bool) $resource->is_downloadable,
            'supportIsReadableOnline' => (bool) $resource->is_readable_online,
        ]);
    }

    public function updatedSupportResourceFile(): void
    {
        if (! $this->supportResourceFile instanceof TemporaryUploadedFile) {
            return;
        }

        $extension = strtolower($this->supportResourceFile->getClientOriginalExtension());

        if ($extension !== 'pdf') {
            return;
        }

        $pageCount = $this->extractPdfPageCount($this->supportResourceFile->getRealPath());

        if ($pageCount !== null) {
            $this->supportPageCount = $pageCount;
        }
    }

    public function save(): mixed
    {
        $user = Auth::user();
        abort_unless($user?->isTeacher(), 403);
        abort_unless($this->resource->uploaded_by_user_id === $user->id, 403);

        $validated = $this->validate($this->rules(), [], $this->validationAttributes());

        $resourceData = [
            'title' => $validated['supportTitle'],
            'type' => $validated['supportType'],
            'description' => $validated['supportDescription'] ?: null,
            'language' => $validated['supportLanguage'] ?: null,
            'page_count' => $validated['supportPageCount'] ?: null,
            'category_id' => $validated['supportCategoryId'] ?: null,
            'department_code' => $validated['supportDepartmentCode'] ?: null,
            'specialization_code' => $validated['supportSpecializationCode'] ?: null,
            'academic_year' => $validated['supportAcademicYear'] ?: null,
            'semester' => $validated['supportSemester'] ?: null,
            'level' => $validated['supportLevel'] ?: null,
            'visibility' => $validated['supportVisibility'],
            'is_downloadable' => (bool) $validated['supportIsDownloadable'],
            'is_readable_online' => (bool) $validated['supportIsReadableOnline'],
        ];

        if ($validated['supportResourceFile'] instanceof TemporaryUploadedFile) {
            $resourceFile = $validated['supportResourceFile'];
            $extension = strtolower($resourceFile->getClientOriginalExtension());
            $pageCount = $validated['supportPageCount'] ?: null;

            if ($pageCount === null && $extension === 'pdf') {
                $pageCount = $this->extractPdfPageCount($resourceFile->getRealPath());
            }

            if ($this->resource->file_path) {
                Storage::disk('public')->delete($this->resource->file_path);
            }

            $resourceData['page_count'] = $pageCount;
            $resourceData['file_format'] = $extension;
            $resourceData['file_path'] = $resourceFile->store('pedagogical-resources/files', 'public');
            $resourceData['original_filename'] = $resourceFile->getClientOriginalName();
            $resourceData['mime_type'] = $resourceFile->getMimeType();
            $resourceData['file_size_bytes'] = $resourceFile->getSize();
        }

        $this->resource->update($resourceData);

        foreach ($validated['supportAttachmentFiles'] ?? [] as $index => $attachmentFile) {
            if (! $attachmentFile instanceof TemporaryUploadedFile) {
                continue;
            }

            $this->resource->attachments()->create([
                'file_path' => $attachmentFile->store('pedagogical-resources/attachments', 'public'),
                'original_filename' => $attachmentFile->getClientOriginalName(),
                'file_format' => strtolower($attachmentFile->getClientOriginalExtension()),
                'mime_type' => $attachmentFile->getMimeType(),
                'file_size_bytes' => $attachmentFile->getSize(),
                'display_order' => $this->resource->attachments()->count() + $index + 1,
            ]);
        }

        session()->flash('pedagogicalSupportSuccess', 'Le support pédagogique a été mis à jour.');

        return redirect()->route('ebooks.index', ['tab' => 'pedagogique']);
    }

    public function render()
    {
        return view('pedagogical-resources.create', [
            'pageTitle' => 'Modifier un support pédagogique',
            'submitLabel' => 'Mettre à jour',
            'existingMainFileName' => $this->resource->original_filename,
            'existingAttachments' => $this->resource->attachments()->orderBy('display_order')->get(['id', 'original_filename']),
            'supportCategories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'supportLevelOptions' => array_column(LevelEnum::cases(), 'value'),
            'supportDepartmentOptions' => $this->supportDepartmentOptions,
            'supportSemesterOptions' => ['S1', 'S2'],
            'supportLanguageOptions' => ['fr' => 'Français', 'en' => 'Anglais'],
            'supportDisciplineOptions' => $this->supportSpecializationOptions,
            'supportTypeOptions' => $this->supportTypeOptions(),
            'supportVisibilityOptions' => $this->supportVisibilityOptions(),
        ])->layout('layouts.app', [
            'showNavigation' => false,
            'showFooter' => false,
            'fullWidthHeader' => true,
        ]);
    }

    protected function rules(): array
    {
        return [
            'supportTitle' => ['required', 'string', 'max:255'],
            'supportType' => ['required', 'string', 'max:50'],
            'supportDescription' => ['nullable', 'string', 'max:5000'],
            'supportLanguage' => ['nullable', 'in:fr,en'],
            'supportPageCount' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'supportDepartmentCode' => ['nullable', 'required_if:supportVisibility,students,teachers', 'in:' . $this->implodeRuleValues($this->supportDepartmentOptions)],
            'supportSpecializationCode' => ['nullable', 'in:' . $this->implodeRuleValues($this->supportSpecializationOptions)],
            'supportAcademicYear' => ['nullable', 'string', 'max:16'],
            'supportSemester' => ['nullable', 'in:S1,S2'],
            'supportLevel' => ['nullable', 'required_if:supportVisibility,teachers', 'in:' . implode(',', array_column(LevelEnum::cases(), 'value'))],
            'supportCategoryId' => ['nullable', 'exists:categories,id'],
            'supportVisibility' => ['required', 'in:' . implode(',', array_keys($this->supportVisibilityOptions()))],
            'supportIsDownloadable' => ['boolean'],
            'supportIsReadableOnline' => ['boolean'],
            'supportResourceFile' => ['nullable', 'file', 'mimes:pdf,epub,docx,pptx,zip', 'max:51200'],
            'supportAttachmentFiles' => ['nullable', 'array', 'max:3'],
            'supportAttachmentFiles.*' => ['file', 'mimes:pdf,epub,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png,webp,txt,csv', 'max:20480'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'supportTitle' => 'titre',
            'supportType' => 'type de support',
            'supportDescription' => 'description',
            'supportLanguage' => 'langue',
            'supportPageCount' => 'nombre de pages',
            'supportDepartmentCode' => 'département',
            'supportSpecializationCode' => 'spécialisation',
            'supportAcademicYear' => 'année académique',
            'supportSemester' => 'semestre',
            'supportLevel' => 'niveau',
            'supportCategoryId' => 'catégorie',
            'supportVisibility' => 'visibilité',
            'supportResourceFile' => 'fichier',
            'supportAttachmentFiles' => 'annexes',
            'supportAttachmentFiles.*' => 'fichier annexe',
        ];
    }

    private function supportTypeOptions(): array
    {
        return [
            'cours-magistral' => 'Cours magistral',
            'td' => 'TD',
            'tp' => 'TP',
            'annales' => 'Annales',
            'polycopie' => 'Polycopié',
        ];
    }

    private function supportVisibilityOptions(): array
    {
        return [
            'public' => 'Public (tous)',
            'students' => 'Étudiants du département',
            'teachers' => 'Étudiants inscrits aux cours',
            'private' => 'Privé (brouillon)',
        ];
    }

    private function resolveTeacherDepartments(?Teacher $teacher): array
    {
        $departments = array_values(array_filter($teacher?->departments ?? []));

        if ($departments !== []) {
            return $departments;
        }

        return array_column(DepartmentEnum::cases(), 'value');
    }

    private function resolveTeacherSpecializations(?Teacher $teacher): array
    {
        $specializations = array_values(array_filter($teacher?->specializations ?? []));

        if ($specializations !== []) {
            return $specializations;
        }

        return array_column(SpecializationEnum::cases(), 'value');
    }

    private function implodeRuleValues(array $values): string
    {
        return implode(',', array_map(static fn (string $value) => str_replace(',', '\,', $value), $values));
    }

    private function extractPdfPageCount(string $path): ?int
    {
        $contents = @file_get_contents($path);

        if ($contents === false) {
            return null;
        }

        preg_match_all('/\/Type\s*\/Page\b/', $contents, $matches);
        $count = count($matches[0] ?? []);

        return $count > 0 ? $count : null;
    }
}
