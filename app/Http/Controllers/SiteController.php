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

        return back()->with('success', 'Thanks. Nisabcalc has your note.');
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
            'asbestos-survey' => [
                'title' => 'Building Asbestos Survey',
                'summary' => 'Room-by-room inspections with documented homogeneous areas and sampling plans.',
                'body' => 'Slatepeak inspectors walk commercial and residential properties to identify suspect materials, group homogeneous areas, and collect bulk samples under documented chain of custody. Ideal for Denver rehabs, school renovations, and facility managers who need a clear ACM inventory before work begins.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
            ],
            'air-monitoring' => [
                'title' => 'Air Monitoring & Clearance',
                'summary' => 'PCM/TEM air sampling during abatement and final clearance before re-occupancy.',
                'body' => 'We place cassettes, run calibrated pumps, and deliver clearance documentation so abatement contractors and building owners can reopen spaces with confidence. Front Range projects typically include background, work-area, and final clearance sets.',
                'image' => 'https://images.unsplash.com/photo-1581093458791-9d42e3eabb1f?auto=format&fit=crop&w=1600&q=80',
            ],
            'bulk-plm-analysis' => [
                'title' => 'Bulk PLM Analysis',
                'summary' => 'Polarized light microscopy on suspect materials with chain-of-custody tracking.',
                'body' => 'Bulk samples are analyzed by polarized light microscopy to identify asbestos type and approximate percentage. Results feed directly into your survey report with sample IDs that match field labels.',
                'image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80',
            ],
            'tem-analysis' => [
                'title' => 'TEM Fiber Analysis',
                'summary' => 'Transmission electron microscopy for low-level or regulatory-required fiber counting.',
                'body' => 'When PLM is inconclusive or a project requires TEM (common for certain flooring and clearance scenarios), Slatepeak coordinates TEM analysis and integrates results into the same project record.',
                'image' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1600&q=80',
            ],
            'pre-demolition-survey' => [
                'title' => 'Pre-Demolition Survey',
                'summary' => 'Neshap-oriented surveys before tear-down so ACM is identified before the excavator rolls.',
                'body' => 'Colorado demolitions need asbestos awareness before structural work. We survey accessible and reasonably accessible materials, flag friable ACM, and deliver a report GCs can attach to permit packages.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'residential-testing' => [
                'title' => 'Residential Asbestos Testing',
                'summary' => 'Homeowner-friendly sampling for floors, popcorn ceilings, pipe wrap, and mastic before remodel.',
                'body' => 'Thinking about removing flooring, scraping texture, or opening walls in a pre-1980s Denver home? We sample discreetly, explain results in plain language, and outline next steps if ACM is confirmed.',
                'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
