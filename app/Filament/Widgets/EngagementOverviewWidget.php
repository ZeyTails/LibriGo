<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\HandlesWidgetQueries;
use App\Models\BookReview;
use App\Models\PedagogicalResource;
use App\Models\ReadingProgress;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EngagementOverviewWidget extends StatsOverviewWidget
{
    use HandlesWidgetQueries;

    protected static ?int $sort = 3;

    protected ?string $heading = 'Engagement';

    protected ?string $description = 'Communaute, pedagogie et lecture';

    protected function getStats(): array
    {
        $metrics = $this->safely(function (): array {
            $users = User::count();
            $admins = User::where('role', 'Admin')->count();
            $teachers = User::where('role', 'Teacher')->count();
            $reviews = BookReview::count();
            $averageRating = round((float) (BookReview::avg('rating') ?? 0), 1);
            $pendingResources = PedagogicalResource::where('status', 'pending')->count();
            $approvedResources = PedagogicalResource::where('status', 'approved')->count();
            $activeReadings = ReadingProgress::where('status', '!=', 'completed')->count();
            $completedReadings = ReadingProgress::where('status', 'completed')->count();

            return compact(
                'users',
                'admins',
                'teachers',
                'reviews',
                'averageRating',
                'pendingResources',
                'approvedResources',
                'activeReadings',
                'completedReadings',
            );
        }, [
            'users' => 0,
            'admins' => 0,
            'teachers' => 0,
            'reviews' => 0,
            'averageRating' => 0.0,
            'pendingResources' => 0,
            'approvedResources' => 0,
            'activeReadings' => 0,
            'completedReadings' => 0,
        ]);

        return [
            Stat::make('Utilisateurs', $this->formatNumber($metrics['users']))
                ->description($this->formatNumber($metrics['admins']) . ' admins / ' . $this->formatNumber($metrics['teachers']) . ' enseignants')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary'),
            Stat::make('Avis', $this->formatNumber($metrics['reviews']))
                ->description('note moyenne ' . $this->formatNumber($metrics['averageRating'], 1) . '/5')
                ->icon(Heroicon::OutlinedStar)
                ->color('warning'),
            Stat::make('Supports en attente', $this->formatNumber($metrics['pendingResources']))
                ->description($this->formatNumber($metrics['approvedResources']) . ' approuves')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('danger'),
            Stat::make('Lectures actives', $this->formatNumber($metrics['activeReadings']))
                ->description($this->formatNumber($metrics['completedReadings']) . ' terminees')
                ->icon(Heroicon::OutlinedChartBar)
                ->color('success'),
        ];
    }
}
