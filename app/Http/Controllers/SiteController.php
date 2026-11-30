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
    public function workspace(): View
    {
        return view('pages.workspace');
    }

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

        return back()->with('success', 'Thanks! VectorPilot will follow up within one business day.');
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
            'contract-generator-workspace' => [
                'title' => 'Contract Generator Workspace',
                'summary' => 'Primary visual tool screen with guided steps.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1200&q=80',
            ],
            'contract-generator-batch' => [
                'title' => 'Batch Queue',
                'summary' => 'Stack multiple jobs and watch progress.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
            ],
            'contract-generator-presets' => [
                'title' => 'Presets Library',
                'summary' => 'Saved defaults for repeatable outcomes.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
            ],
            'contract-generator-export' => [
                'title' => 'Export Center',
                'summary' => 'Download, share links, and retention windows.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1600&q=80',
            ],
            'contract-generator-analytics' => [
                'title' => 'Usage Analytics',
                'summary' => 'Admin overview metrics for every run.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1400&q=80',
            ],
            'contract-generator-support' => [
                'title' => 'Guided Support',
                'summary' => 'KB articles and AI FAQ for common blockers.',
                'body' => 'VectorPilot Contra keeps Contract Generator work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1400&q=80',
            ],
        ];
    }
}
