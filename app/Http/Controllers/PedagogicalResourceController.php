<?php

namespace App\Http\Controllers;

use App\Models\PedagogicalResource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PedagogicalResourceController extends Controller
{
    public function show(PedagogicalResource $resource, string $slug): View|RedirectResponse
    {
        abort_unless($resource->isAccessibleTo(request()->user()), 404);

        $resource->load(['category', 'uploader', 'attachments']);

        $canonicalSlug = $resource->slug ?: Str::slug($resource->title);
        if ($slug !== $canonicalSlug) {
            return redirect()->route('pedagogical-resources.show', [
                'resource' => $resource->id,
                'slug' => $canonicalSlug,
            ], 301);
        }

        $publishedAt = $resource->published_at ?? $resource->created_at;
        $resourceUrl = $resource->file_path ? asset('storage/' . ltrim($resource->file_path, '/')) : null;
        $selfUrl = route('pedagogical-resources.show', [
            'resource' => $resource->id,
            'slug' => $canonicalSlug,
        ]);

        return view('pedagogical-resources.show', [
            'resource' => $resource,
            'authorName' => $this->authorName($resource->uploader),
            'displayTitle' => 'Support pédagogique - ' . $resource->title,
            'supportTypeLabel' => $this->supportTypeLabel($resource->type),
            'languageLabel' => $this->languageLabel($resource->language),
            'publishedAt' => $publishedAt,
            'displayYear' => optional($publishedAt)->format('Y'),
            'resourceUrl' => $resourceUrl,
            'selfUrl' => $selfUrl,
            'fileFormatLabel' => strtoupper((string) $resource->file_format),
            'fileSizeLabel' => $this->formatBytes($resource->file_size_bytes),
            'attachmentItems' => $resource->attachments->map(function ($attachment) {
                return [
                    'name' => $attachment->original_filename,
                    'format' => strtoupper((string) $attachment->file_format),
                    'size' => $this->formatBytes($attachment->file_size_bytes),
                    'url' => $attachment->file_path ? asset('storage/' . ltrim($attachment->file_path, '/')) : null,
                ];
            })->values(),
        ]);
    }

    private function authorName(?User $user): string
    {
        $fullName = trim((string) ($user?->full_name ?? ''));

        if ($fullName !== '') {
            return $fullName;
        }

        return trim((string) ($user?->username ?: $user?->email ?: 'Professeur'));
    }

    private function supportTypeLabel(?string $type): string
    {
        return match ($type) {
            'cours-magistral' => 'Cours magistral',
            'td' => 'TD',
            'tp' => 'TP',
            'annales' => 'Annales',
            'polycopie' => 'Polycopié',
            default => Str::headline(str_replace('-', ' ', (string) $type)),
        };
    }

    private function languageLabel(?string $language): string
    {
        return match ($language) {
            'fr' => 'Français',
            'en' => 'Anglais',
            default => $language ?: '—',
        };
    }

    private function formatBytes(?int $bytes): string
    {
        if (! $bytes) {
            return '—';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = (float) $bytes;
        $index = 0;

        while ($size >= 1024 && $index < count($units) - 1) {
            $size /= 1024;
            $index++;
        }

        $precision = $index === 0 ? 0 : 1;

        return number_format($size, $precision, ',', ' ') . ' ' . $units[$index];
    }
}
