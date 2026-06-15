<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the dashboard settings page.
     */
    public function settings(Request $request): View
    {
        $user = $request->user()->loadMissing(['student', 'teacher']);
        $currentSessionId = $request->session()->getId();
        $sessions = collect();

        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            $sessions = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get()
                ->map(fn ($session) => $this->mapSessionRow($session, $currentSessionId));
        }

        if ($sessions->isEmpty()) {
            $ua = (string) ($request->userAgent() ?? '');
            $sessions = collect([
                [
                    'id' => $currentSessionId,
                    'is_current' => true,
                    'ip_address' => $request->ip() ?: 'IP inconnue',
                    'device' => $this->resolveDevice($ua),
                    'browser' => $this->resolveBrowser($ua),
                    'user_agent' => $ua !== '' ? $ua : 'Non disponible',
                    'last_activity' => now()->format('d/m/Y - H:i'),
                ],
            ]);
        }

        $currentSession = $sessions->firstWhere('is_current', true) ?? $sessions->first();
        $otherSessions = $sessions
            ->reject(fn (array $session) => $session['id'] === ($currentSession['id'] ?? null))
            ->values();

        return view('settings.index', [
            'user' => $user,
            'currentSession' => $currentSession,
            'otherSessions' => $otherSessions,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isNotificationsForm = $request->boolean('notifications_form');
        $user = $request->user()->loadMissing(['student', 'teacher']);

        if ($isNotificationsForm) {
            return Redirect::back()->with('status', 'notifications-updated');
        }

        // Backward compatibility with legacy "name" input.
        if (!empty($validated['name']) && empty($validated['first_name'])) {
            $parts = preg_split('/\s+/', trim((string) $validated['name'])) ?: [];
            $validated['first_name'] = $parts[0] ?? '';
            $validated['last_name'] = trim(implode(' ', array_slice($parts, 1))) ?: ($validated['last_name'] ?? '');
        }

        unset($validated['name']);

        $studentData = Arr::only($validated, ['student_major', 'student_level']);
        $teacherData = Arr::only($validated, ['teacher_departments', 'teacher_specializations']);
        $userData = Arr::only($validated, ['username', 'first_name', 'last_name', 'email', 'phone', 'gender', 'bio']);

        $user->fill($userData);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($user->isStudent() && $user->student) {
            $user->student->update([
                'major' => $studentData['student_major'] ?? $user->student->major,
                'level' => $studentData['student_level'] ?? $user->student->level,
            ]);
        }

        if ($user->isTeacher() && $user->teacher instanceof Teacher) {
            $user->teacher->update([
                'departments' => array_values(array_unique($teacherData['teacher_departments'] ?? $user->teacher->departments ?? [])),
                'specializations' => array_values(array_unique($teacherData['teacher_specializations'] ?? $user->teacher->specializations ?? [])),
            ]);
        }

        return Redirect::back()->with('status', 'profile-updated');
    }

    /**
     * Update profile media (avatar and banner).
     */
    public function updateMedia(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_avatar' => ['nullable', 'boolean'],
            'remove_banner' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        if ($request->boolean('remove_avatar')) {
            $this->deletePublicFile($user->avatar);
            $user->avatar = null;
        }

        if ($request->boolean('remove_banner')) {
            $this->deletePublicFile($user->banner);
            $user->banner = null;
        }

        if ($request->hasFile('avatar')) {
            $this->deletePublicFile($user->avatar);
            $user->avatar = $request->file('avatar')->store('profiles/avatars', 'public');
        }

        if ($request->hasFile('banner')) {
            $this->deletePublicFile($user->banner);
            $user->banner = $request->file('banner')->store('profiles/banners', 'public');
        }

        $user->save();

        return Redirect::back()->with('status', 'media-updated');
    }

    /**
     * Disconnect an active session of the current user.
     */
    public function destroySession(Request $request, string $sessionId): RedirectResponse
    {
        if (config('session.driver') !== 'database' || !Schema::hasTable('sessions')) {
            return Redirect::back();
        }

        if ($sessionId === $request->session()->getId()) {
            return Redirect::back()->with('status', 'session-current');
        }

        DB::table('sessions')
            ->where('id', $sessionId)
            ->where('user_id', $request->user()->id)
            ->delete();

        return Redirect::back()->with('status', 'session-disconnected');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Normalize one DB session row for display.
     *
     * @param  object{ id:string, ip_address:?string, user_agent:?string, last_activity:int|string|null }  $session
     * @return array{
     *   id:string,
     *   is_current:bool,
     *   ip_address:string,
     *   device:string,
     *   browser:string,
     *   user_agent:string,
     *   last_activity:string
     * }
     */
    private function mapSessionRow(object $session, string $currentSessionId): array
    {
        $ua = (string) ($session->user_agent ?? '');
        $lastActivity = !empty($session->last_activity)
            ? Carbon::createFromTimestamp((int) $session->last_activity)->format('d/m/Y - H:i')
            : 'Non disponible';

        return [
            'id' => (string) $session->id,
            'is_current' => (string) $session->id === $currentSessionId,
            'ip_address' => (string) ($session->ip_address ?: 'IP inconnue'),
            'device' => $this->resolveDevice($ua),
            'browser' => $this->resolveBrowser($ua),
            'user_agent' => $ua !== '' ? $ua : 'Non disponible',
            'last_activity' => $lastActivity,
        ];
    }

    private function resolveBrowser(string $ua): string
    {
        if ($ua === '') {
            return 'Navigateur inconnu';
        }

        if (str_contains($ua, 'Edg/')) {
            return 'Edge';
        }

        if (str_contains($ua, 'Chrome/')) {
            return 'Chrome';
        }

        if (str_contains($ua, 'Firefox/')) {
            return 'Firefox';
        }

        if (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/')) {
            return 'Safari';
        }

        return 'Navigateur inconnu';
    }

    private function resolveDevice(string $ua): string
    {
        if ($ua === '') {
            return 'Appareil inconnu';
        }

        if (str_contains($ua, 'Windows')) {
            return 'Windows';
        }

        if (str_contains($ua, 'Android')) {
            return 'Android';
        }

        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') || str_contains($ua, 'iOS')) {
            return 'iOS';
        }

        if (str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS')) {
            return 'MacOS';
        }

        if (str_contains($ua, 'Linux')) {
            return 'Linux';
        }

        return 'Appareil inconnu';
    }

    private function deletePublicFile(?string $file): void
    {
        if (empty($file)) {
            return;
        }

        $normalized = $this->normalizePublicPath($file);
        if (!$normalized) {
            return;
        }

        Storage::disk('public')->delete($normalized);
    }

    private function normalizePublicPath(string $path): ?string
    {
        $candidate = $path;

        if (filter_var($candidate, FILTER_VALIDATE_URL)) {
            $urlPath = parse_url($candidate, PHP_URL_PATH);
            if (!is_string($urlPath) || !str_starts_with($urlPath, '/storage/')) {
                return null;
            }
            $candidate = $urlPath;
        }

        if (str_starts_with($candidate, '/storage/')) {
            return ltrim(substr($candidate, strlen('/storage/')), '/');
        }

        if (str_starts_with($candidate, 'storage/')) {
            return ltrim(substr($candidate, strlen('storage/')), '/');
        }

        if (str_starts_with($candidate, 'http://') || str_starts_with($candidate, 'https://')) {
            return null;
        }

        return ltrim($candidate, '/');
    }
}
