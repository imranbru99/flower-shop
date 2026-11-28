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

        return back()->with('success', 'Thanks! Bloomwright will follow up within one business day — sooner for same-day delivery.');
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
            'wedding-florals' => [
                'title' => 'Wedding Florals',
                'summary' => 'Ceremony and reception installs with stem budgets and teardown windows.',
                'body' => 'Bloomwright stores venue notes, palette boards, and crew call times on every wedding job.',
                'image' => 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1600&q=80',
            ],
            'daily-arrangements' => [
                'title' => 'Daily Arrangements',
                'summary' => 'Walk-in and phone bouquets pulled against cooler inventory.',
                'body' => 'Daily orders include substitution rules so drivers are not improvising at the door.',
                'image' => 'https://images.unsplash.com/photo-1487530811176-3780da1762ab?auto=format&fit=crop&w=1600&q=80',
            ],
            'bloom-subscriptions' => [
                'title' => 'Bloom Subscriptions',
                'summary' => 'Weekly or biweekly office and home deliveries with pause rules in writing.',
                'body' => 'Subscriptions renew with cooler capacity checks before the next pull.',
                'image' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?auto=format&fit=crop&w=1600&q=80',
            ],
            'sympathy-tributes' => [
                'title' => 'Sympathy Tributes',
                'summary' => 'Standing sprays and casket pieces coordinated with funeral homes.',
                'body' => 'Tribute jobs track delivery windows and card wording on the order record.',
                'image' => 'https://images.unsplash.com/photo-1455659817273-f96807726540?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-installs' => [
                'title' => 'Event Installs',
                'summary' => 'Corporate and private party florals with load-in and strike times.',
                'body' => 'Event packages include rental vessels and return checklists in ERP.',
                'image' => 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=1600&q=80',
            ],
            'same-day-delivery' => [
                'title' => 'Same-Day Delivery',
                'summary' => 'Charleston metro routes with photo confirmation on drop-off.',
                'body' => 'Delivery runs assign drivers and time blocks against the daily route board.',
                'image' => 'https://images.unsplash.com/photo-1468327768560-75b6307e5747?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
