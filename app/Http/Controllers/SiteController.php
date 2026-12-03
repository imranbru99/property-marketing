<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'record' => [
                'title' => 'Property Marketing',
                'category' => 'Real estate',
                'blurb' => 'Property code, Address, Available, Keys ready, Quantity, Window end',
                'body' => 'Orchardtable records Property Marketing for Property Marketing in Doha.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Property Marketing',
                'category' => 'Real estate',
                'blurb' => 'Account, Contact, Customer since, Balance, Condition, Sequence',
                'body' => 'Orchardtable records Accounts · Property Marketing for Property Marketing in Doha.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Orchardtable',
                'category' => 'Real estate',
                'blurb' => 'Reference, Chase on, Receipt sent, Currency, Tax, Money state',
                'body' => 'Orchardtable records Money · Orchardtable for Property Marketing in Doha.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Doha',
                'category' => 'Real estate',
                'blurb' => 'Station, Skill, Review, Badge, Emergency contact, Hours this week',
                'body' => 'Orchardtable records Crew · Doha for Property Marketing in Doha.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Property Marketing',
                'category' => 'Real estate',
                'blurb' => 'Tax number, Currency, Minimum order, Contract until, Quality ok, Supply note',
                'body' => 'Orchardtable records Suppliers · Property Marketing for Property Marketing in Doha.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Orchardtable',
                'category' => 'Real estate',
                'blurb' => 'Entry, Happened, Time, Follow up, Closed, Visible to the team',
                'body' => 'Orchardtable records Diary · Orchardtable for Property Marketing in Doha.',
                'image' => '',
            ],
        ];
    }
}
