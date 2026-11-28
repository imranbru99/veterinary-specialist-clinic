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

        return back()->with('success', 'Thanks! Apexium will follow up within one business day.');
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
            'internal-medicine' => [
                'title' => 'Internal Medicine',
                'summary' => 'Complex medical workups with staged diagnostics and owner education.',
                'body' => 'Apexium sequences labs and imaging so differentials are tested, not guessed — then we send a clean plan back to the referring GP.',
                'image' => 'https://images.unsplash.com/photo-1628009363072-b4428ed2f1f8?auto=format&fit=crop&w=1600&q=80',
            ],
            'soft-tissue-surgery' => [
                'title' => 'Soft-Tissue Surgery',
                'summary' => 'Scheduled soft-tissue procedures with peri-op notes and discharge kits.',
                'body' => 'OR blocks include instrument trays, anesthesia notes, and owner call windows so recovery is not improvised.',
                'image' => 'https://images.unsplash.com/photo-1576201836106-db1758fd1c97?auto=format&fit=crop&w=1600&q=80',
            ],
            'advanced-imaging' => [
                'title' => 'Advanced Imaging',
                'summary' => 'Ultrasound, CT coordination, and radiology reads for referral cases.',
                'body' => 'Imaging slots are reserved with clinical questions attached so radiologists answer what the case needs.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
            'oncology-consult' => [
                'title' => 'Oncology Consult',
                'summary' => 'Staging discussions and treatment pathway options for referred oncology cases.',
                'body' => 'We present options with realistic timelines and cost ranges so owners decide with eyes open.',
                'image' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80',
            ],
            'cardiology-workup' => [
                'title' => 'Cardiology Workup',
                'summary' => 'Heart evaluation pathways with echo coordination and med titration notes.',
                'body' => 'Cardiology visits produce med schedules referring clinics can continue without decoding jargon.',
                'image' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-op-rehab' => [
                'title' => 'Post-Op Rehab Plan',
                'summary' => 'Structured rehab checklists handed to GP clinics and rehab partners.',
                'body' => 'Rehab plans live on the case record so follow-ups are measurable, not hopeful.',
                'image' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
