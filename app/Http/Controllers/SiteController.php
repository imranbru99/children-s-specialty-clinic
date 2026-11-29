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

        return back()->with('success', 'Thanks! Brightspine will follow up within one business day.');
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
            'specialty-consult' => [
                'title' => 'Specialty Consult',
                'summary' => 'Multi-specialty pediatrics with referral notes.',
                'body' => 'Brightspine logs referring clinic on the consult job.',
                'image' => 'https://images.unsplash.com/photo-1583912267550-d82489f0c261?auto=format&fit=crop&w=1600&q=80',
            ],
            'infusion-therapy' => [
                'title' => 'Infusion Therapy',
                'summary' => 'Chair-time infusions with lot checks.',
                'body' => 'Infusion jobs verify drug lots before start.',
                'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d08?auto=format&fit=crop&w=1600&q=80',
            ],
            'diagnostic-coord' => [
                'title' => 'Diagnostic Coord',
                'summary' => 'Labs and imaging with prep boards.',
                'body' => 'Diagnostic slots publish NPO and arrival windows.',
                'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1600&q=80',
            ],
            'allergy-immunology' => [
                'title' => 'Allergy / Immunology',
                'summary' => 'Testing and immunotherapy pathways.',
                'body' => 'Allergy visits store vial inventory on the file.',
                'image' => 'https://images.unsplash.com/photo-1542744173-8e2bd53731be?auto=format&fit=crop&w=1600&q=80',
            ],
            'gi-specialty-clinic' => [
                'title' => 'GI Specialty Clinic',
                'summary' => 'Pediatric GI with diet notes.',
                'body' => 'GI jobs attach growth charts and diet plans.',
                'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80',
            ],
            'sibling-scheduling-block' => [
                'title' => 'Sibling Scheduling Block',
                'summary' => 'Same-day multi-child visit windows.',
                'body' => 'Sibling blocks publish prep tips for each child.',
                'image' => 'https://images.unsplash.com/photo-1478144592103-22e98bdde893?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
