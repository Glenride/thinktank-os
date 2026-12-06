<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use App\Models\Manuscript;
use App\Support\SiteConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * The Glenride institutional front door (glenride.com root).
     *
     * The Vanguard Library lives at /library; this page introduces the
     * institution, its research areas, its attestation proof layer, and
     * the latest published briefs.
     */
    public function index(Request $request): Response
    {
        // Homepage Organization + WebSite JSON-LD, from the same site
        // config as llms.txt and ai.txt (rendered by the Blade root view).
        View::share('pageJsonLd', SiteConfig::organizationJsonLdString());

        $attestationIssued = Attestation::count();
        $attestationInForce = Attestation::active()->count();
        $attestationAnchored = Attestation::whereNotNull('anchor_tx')->count();
        $publishedCount = Manuscript::published()->library()->count();

        // Plain-text homepage pitch for crawlers that don't run JS
        // (Blade <noscript>, same words as the interactive homepage).
        View::share('homeSeo', [
            'headline' => 'Make knowledge useful, verifiable, accessible, and valuable.',
            'principle' => 'Glenride is building the infrastructure through which knowledge becomes intelligence, intelligence becomes accessible, and knowledge creates lasting value.',
            'hero' => [
                'Knowledge is abundant. Technology is advancing. But turning what we know into meaningful progress remains one of our greatest challenges.',
                'Glenride is developing intelligence infrastructure designed to transform fragmented information into structured, persistent, verifiable, and actionable knowledge.',
            ],
            'areas' => [
                ['name' => 'SpinWave — Foundational Platform', 'line' => 'Information preservation, retrieval, provenance, verification, and exchange — supporting specialized intelligence frameworks and the licensing of intellectual works.'],
                ['name' => 'ShortageSignal — Pharmaceutical Supply Intelligence', 'line' => 'The first application of the Pearls framework, built on SpinWave. Evidence-based drug shortage intelligence that helps operators distinguish documented shortage information from assumptions.'],
                ['name' => 'ThinkTank OS — Research Infrastructure', 'line' => 'Tools and systems designed to organize research, structure knowledge, and support analytical workflows.'],
                ['name' => 'The Progress Problem — Independent Inquiry', 'line' => 'An intellectual publication examining the forces shaping human progress, technological development, and the systems that influence our lives.'],
            ],
            'proof' => "{$attestationIssued} attestations issued. {$attestationInForce} in force. {$attestationAnchored} anchored. Across {$publishedCount} published briefs in the Vanguard Library.",
            'scholars' => 'ThinkTank OS is the route for scholars: submit your work, and Glenride attests the record and anchors it to the blockchain.',
            'closing' => 'Make knowledge useful, verifiable, accessible, and valuable.',
        ]);

        $featuredBriefs = Manuscript::published()
            ->library()
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'title', 'abstract', 'published_at'])
            ->map(function (Manuscript $brief) {
                return [
                    'id' => $brief->id,
                    'title' => $brief->title,
                    'abstract' => $brief->abstract,
                    'published_at' => $brief->published_at,
                    'attestation_public_id' => $brief->activeAttestation()?->public_id,
                    'record_version' => $brief->latestRecord?->version,
                ];
            });

        return Inertia::render('Home/Landing', [
            'featuredBriefs' => $featuredBriefs,
            'publishedCount' => $publishedCount,
            'attestationCount' => $attestationInForce,
            'attestationIssuedCount' => $attestationIssued,
            'attestationAnchoredCount' => $attestationAnchored,
            'essayCount' => count(EssayController::publishedSlugs()),
        ]);
    }

    /**
     * The About page: who runs Glenride, how it is funded, and how to
     * reach it. Facts only, from the canonical About and the record.
     */
    public function about(): Response
    {
        return Inertia::render('About');
    }
}
