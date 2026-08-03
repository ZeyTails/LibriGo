<?php

namespace App\Http\Controllers;

use App\Enums\LicenceEnum;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookAccessController extends Controller
{
    /**
     * Page lecteur protégé: génère des URLs signées pour lecture/stream.
     */
    public function reader(Request $request, Book $book)
    {
        $this->ensureDigitalReady($book);

        $book->loadMissing('digital');
        $format = $this->resolveFormat($book);

        $streamUrl = URL::temporarySignedRoute(
            'books.stream',
            now()->addMinutes(10),
            ['book' => $book->id]
        );

        $downloadUrl = null;
        if ($book->digital->licence === LicenceEnum::NoDRM) {
            $downloadUrl = URL::temporarySignedRoute(
                'books.download',
                now()->addMinutes(10),
                ['book' => $book->id]
            );
        }

        $supportsInlineReader = in_array($format, ['pdf', 'epub'], true);
        $viewerUrl = null;

        return view('books.reader', [
            'book' => $book,
            'fileFormat' => $format,
            'streamUrl' => $streamUrl,
            'downloadUrl' => $downloadUrl,
            'supportsInlineReader' => $supportsInlineReader,
            'viewerUrl' => $viewerUrl,
        ]);
    }

    /**
     * Stream du fichier numérique avec support Range + URL signée.
     */
    public function stream(Request $request, Book $book)
    {
        $this->ensureDigitalReady($book);

        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $disk = Storage::disk('local');
        $relativePath = $this->resolveFilePath($book, $disk);
        if (! $disk->exists($relativePath)) {
            Log::warning('Digital file missing on stream', [
                'book_id' => $book->id,
                'path' => $relativePath,
                'disk' => 'local',
            ]);
            abort(404, 'Fichier numérique introuvable.');
        }

        $absolutePath = $disk->path($relativePath);
        $mime = $this->guessMime($book);
        $fileName = $this->downloadName($book);

        return $this->streamRangeFile($absolutePath, $mime, $fileName, $request);
    }

    /**
     * Téléchargement (URL signée) réservé aux livres NoDRM/gratuits.
     */
    public function download(Request $request, Book $book)
    {
        $this->ensureDigitalReady($book);

        if (! $request->hasValidSignature()) {
            abort(403);
        }

        if ($book->digital->licence !== LicenceEnum::NoDRM) {
            abort(403, 'Téléchargement non autorisé pour ce livre.');
        }

        $disk = Storage::disk('local');
        $relativePath = $this->resolveFilePath($book, $disk);
        if (! $disk->exists($relativePath)) {
            Log::warning('Digital file missing on download', [
                'book_id' => $book->id,
                'path' => $relativePath,
                'disk' => 'local',
            ]);
            abort(404, 'Fichier numérique introuvable.');
        }

        $headers = [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        return $disk->download($relativePath, $this->downloadName($book), $headers);
    }

    private function ensureDigitalReady(Book $book): void
    {
        if (! $book->digital || ! $book->digital->file_path) {
            Log::warning('Digital missing or path empty', [
                'book_id' => $book->id,
                'digital_id' => optional($book->digital)->id,
                'file_path' => optional($book->digital)->file_path,
            ]);
            abort(404, 'Livre numérique introuvable ou non prêt pour la lecture.');
        }
    }

    private function guessMime(Book $book): string
    {
        $format = $this->resolveFormat($book);
        return match ($format) {
            'epub' => 'application/epub+zip',
            'cbr' => 'application/vnd.comicbook-rar',
            default => 'application/pdf',
        };
    }

    private function downloadName(Book $book): string
    {
        $ext = $this->resolveFormat($book);
        $baseName = $book->digital->original_filename ?: $book->title;
        $safeName = preg_replace('/[\\\\\\/\\:\\*\\?\"\\<\\>\\|]+/', '-', (string) $baseName);
        return trim($safeName ?: 'livre') . '.' . $ext;
    }

    /**
     * Détermine le format à utiliser, en priorisant la colonne file_format,
     * sinon l'extension du file_path.
     */
    private function resolveFormat(Book $book): string
    {
        $declared = strtolower((string) optional($book->digital)->file_format);
        if ($declared !== '') {
            return $declared;
        }
        $path = $this->resolveFilePath($book);
        $ext = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        if ($ext !== '') {
            return $ext;
        }
        return 'pdf';
    }

    /**
     * Stream manuel avec prise en charge du header Range (meilleure UX PDF.js).
     */
    private function streamRangeFile(string $path, string $mime, string $downloadName, Request $request): StreamedResponse
    {
        if (! is_file($path)) {
            abort(404, 'Fichier numérique introuvable.');
        }

        $fileSize = filesize($path);
        if ($fileSize === false || $fileSize < 0) {
            abort(404, 'Fichier numérique introuvable.');
        }

        $start = 0;
        $end = $fileSize - 1;
        $status = 200;

        $range = $request->header('Range');
        if ($range && preg_match('/bytes=(\d+)-(\d*)/i', $range, $matches)) {
            $start = (int) $matches[1];
            if ($matches[2] !== '') {
                $end = (int) $matches[2];
            }
            if ($end >= $fileSize) {
                $end = $fileSize - 1;
            }
            if ($start > $end || $start >= $fileSize) {
                abort(416);
            }
            $status = 206;
        }

        $length = $end - $start + 1;

        $response = new StreamedResponse(function () use ($path, $start, $length) {
            $chunk = 1024 * 64;
            $handle = fopen($path, 'rb');
            if (! $handle) {
                return;
            }
            fseek($handle, $start);
            $bytesToOutput = $length;
            while ($bytesToOutput > 0 && ! feof($handle)) {
                $readLength = (int) min($chunk, $bytesToOutput);
                $buffer = fread($handle, $readLength);
                if ($buffer === false) {
                    break;
                }
                echo $buffer;
                flush();
                $bytesToOutput -= strlen($buffer);
            }
            fclose($handle);
        }, $status, [
            'Content-Type' => $mime,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $length,
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Headers' => 'Range, Accept-Encoding, Origin, Content-Type',
            'Content-Disposition' => HeaderUtils::makeDisposition('inline', $downloadName),
        ]);

        if ($status === 206) {
            $response->headers->set('Content-Range', "bytes {$start}-{$end}/{$fileSize}");
        }

        return $response;
    }

    private function normalizedFilePath(Book $book): string
    {
        $raw = (string) optional($book->digital)->file_path;
        // Keep path relative to storage/app even if an absolute or prefixed path was saved.
        $sanitized = ltrim($raw, "/\\");
        $prefixes = [
            'storage/app/',
            'app/',
            'storage/',
            'public/', // just in case a public path was stored
        ];
        foreach ($prefixes as $prefix) {
            if (str_starts_with($sanitized, $prefix)) {
                $sanitized = substr($sanitized, strlen($prefix));
                break;
            }
        }
        return $sanitized;
    }

    private function resolveFilePath(Book $book, $disk = null): string
    {
        $disk = $disk ?: Storage::disk('local');
        $primary = $this->normalizedFilePath($book);
        if ($primary !== '' && $disk->exists($primary)) {
            return $primary;
        }

        $base = basename($primary);
        $candidates = array_filter(array_unique([
            $primary,
            $primary !== '' ? "public/{$primary}" : null,
            $base ? "books/{$base}" : null,
            $base ? "public/books/{$base}" : null,
            $base ? "books/digital/{$base}" : null,
            $base ? "public/books/digital/{$base}" : null,
        ]));

        foreach ($candidates as $candidate) {
            if ($candidate !== $primary && $disk->exists($candidate)) {
                Log::info('Resolved digital path via fallback', [
                    'book_id' => $book->id,
                    'from' => $primary,
                    'resolved' => $candidate,
                    'disk' => 'local',
                ]);
                return $candidate;
            }
        }

        return $primary;
    }
}
