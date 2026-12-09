<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class PageController extends Controller
{
    /**
     * Display the municipal homepage.
     */
    public function home(): View
    {
        return view('pages.home', [
            'slides' => config('content.slides'),
            'mayor' => config('content.mayor'),
            'announcements' => $this->latest('announcements', 3),
            'events' => collect(config('content.events'))->sortBy('date')->take(3)->values(),
            'news' => $this->latest('news', 3),
            'hotlines' => config('content.emergency_hotlines'),
            'hotlineNote' => config('content.hotline_note'),
        ]);
    }

    /**
     * Display the Town Profile page.
     */
    public function townProfile(): View
    {
        return view('pages.town-profile', [
            'profile' => config('content.town_profile'),
        ]);
    }

    /**
     * Display the History page.
     */
    public function history(): View
    {
        return view('pages.history', [
            'history' => config('content.history'),
        ]);
    }

    /**
     * Display the Mission & Vision page.
     */
    public function missionVision(): View
    {
        return view('pages.mission-vision', [
            'missionVision' => config('content.mission_vision'),
        ]);
    }

    /**
     * Display the Attractions page.
     */
    public function attractions(): View
    {
        return view('pages.attractions', [
            'attractions' => config('content.attractions'),
        ]);
    }

    /**
     * Display all municipal news, announcements, and events.
     */
    public function newsEvents(): View
    {
        return view('pages.news-events', [
            'news' => $this->latest('news'),
            'announcements' => $this->latest('announcements'),
            'events' => collect(config('content.events'))->sortBy('date')->values(),
        ]);
    }

    /**
     * Display the Services page.
     */
    public function services(): View
    {
        return view('pages.services');
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Display a single news article placeholder.
     */
    public function showNews(string $slug): View
    {
        return $this->showContent('news', $slug);
    }

    /**
     * Display a single announcement placeholder.
     */
    public function showAnnouncement(string $slug): View
    {
        return $this->showContent('announcements', $slug);
    }

    /**
     * Display a single event placeholder.
     */
    public function showEvent(string $slug): View
    {
        return $this->showContent('events', $slug);
    }

    /**
     * Resolve a single content item from the configured sample data.
     */
    private function showContent(string $section, string $slug): View
    {
        $item = collect(config("content.{$section}"))->firstWhere('slug', $slug);

        abort_if($item === null, 404);

        return view('pages.content-detail', [
            'contentType' => match ($section) {
                'news' => 'news',
                'announcements' => 'announcement',
                'events' => 'event',
            },
            'item' => $item,
        ]);
    }

    /**
     * Return the latest items for a content section.
     */
    private function latest(string $section, ?int $limit = null): Collection
    {
        $items = collect(config("content.{$section}"))
            ->sortByDesc(fn (array $item): string => $item['date'])
            ->values();

        return $limit === null ? $items : $items->take($limit)->values();
    }
}
