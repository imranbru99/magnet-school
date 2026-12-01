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

        return back()->with('success', 'Thanks! Polaris will follow up within one business day.');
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
            'magnet-application' => [
                'title' => 'Magnet Application',
                'summary' => 'Magnet Application intake with ERP tracking.',
                'body' => 'Polaris magnet application desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'specialty-track-enrollment' => [
                'title' => 'Specialty Track Enrollment',
                'summary' => 'Specialty Track Enrollment intake with ERP tracking.',
                'body' => 'Polaris specialty track enrollment desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
            'stem-lab-block' => [
                'title' => 'STEM Lab Block',
                'summary' => 'STEM Lab Block intake with ERP tracking.',
                'body' => 'Polaris stem lab block desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
            'parent-progress-conference' => [
                'title' => 'Parent Progress Conference',
                'summary' => 'Parent Progress Conference intake with ERP tracking.',
                'body' => 'Polaris parent progress conference desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80',
            ],
            'after-school-lab' => [
                'title' => 'After-School Lab',
                'summary' => 'After-School Lab intake with ERP tracking.',
                'body' => 'Polaris after-school lab desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-magnet-intensive' => [
                'title' => 'Summer Magnet Intensive',
                'summary' => 'Summer Magnet Intensive intake with ERP tracking.',
                'body' => 'Polaris summer magnet intensive desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
