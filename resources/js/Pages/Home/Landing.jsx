import ImageBandCarousel from '@/Components/ImageBandCarousel';
import InstitutionalHeader from '@/Components/InstitutionalHeader';
import SiteFooter from '@/Components/SiteFooter';
import { Head, Link } from '@inertiajs/react';
import { useCallback } from 'react';

// Body band carousel — the chain at work, below the opening sections.
const BODY_BAND_IMAGES = [
    '/images/heroes/hero-jit.webp',
    '/images/heroes/hero-retail.webp',
    '/images/heroes/hero-last-mile.webp',
    '/images/heroes/hero-resilience.webp',
];

const PROBLEM_STATS = [
    {
        figure: '80%',
        label: 'AI improves individual productivity.',
        line: 'But only 37% of organizations report positive operating earnings contributions from AI.',
        source: 'McKinsey, 2026',
    },
    {
        figure: '$5M+',
        label: 'Annual losses from poor data quality.',
        line: 'More than a quarter of surveyed organizations estimate losses above this threshold.',
        source: 'IBM Institute for Business Value, 2025',
    },
    {
        figure: '41%',
        label: 'Identify excessive costs as an innovation barrier.',
        line: 'Businesses face significant obstacles to turning opportunities into innovation.',
        source: 'NSF / NCSES',
    },
    {
        figure: '$765B',
        label: 'U.S. business domestic R&D investment.',
        line: 'Despite enormous investment, translating knowledge into practical results remains challenging.',
        source: 'NSF, 2024',
    },
];

const APPROACH_STEPS = [
    {
        number: '01',
        name: 'SpinWave — Foundational Platform',
        line: 'Persistent records, retrieval, provenance, verification, and knowledge licensing. The environment for organizing, preserving, retrieving, verifying, and exchanging structured information and intellectual works.',
    },
    {
        number: '02',
        name: 'Pearls — Intelligence Framework',
        line: 'Collecting, evaluating, structuring, and monitoring information across complex systems — transforming fragmented information into structured, traceable, independently verifiable intelligence.',
    },
    {
        number: '03',
        name: 'ShortageSignal — First Application',
        line: 'Pharmaceutical supply intelligence: monitoring publicly reported drug shortages, structuring information from authoritative sources, tracking changes, and preserving historical records.',
    },
    {
        number: '04',
        name: 'Witness — Verification',
        line: 'Cryptographic attestation and provenance, so records and where they came from stay independently examinable.',
    },
    {
        number: '05',
        name: 'Knowledge Exchange',
        line: 'Licensing, blockchain verification, and contributor rewards — the economic layer that lets knowledge producers participate in the value their work creates.',
    },
];

const AUDIENCES = [
    {
        name: 'Organizations',
        line: 'Better intelligence, decision-making, and operational capabilities.',
    },
    {
        name: 'Researchers and Institutions',
        line: 'Research infrastructure, analytical tools, and practical applications.',
    },
    {
        name: 'Entrepreneurs',
        line: 'Research, engineering, and development capabilities to bring ideas to life.',
    },
    {
        name: 'Innovators',
        line: 'Technology and interdisciplinary collaboration to solve difficult problems.',
    },
];

// Branding upgrade, Nov 24, 2026 — design retained, copy shortened,
// visuals inserted in place. Standalone visuals live in public/visuals/.
// The frame fits its content height on load and whenever the content
// changes size (same-origin), so no dead space sits below a visual.
function VisualFrame({ title, src, height = 720 }) {
    const fit = useCallback((frame) => {
        if (!frame) return;
        try {
            const doc = frame.contentDocument;
            if (!doc) return;
            const h = doc.documentElement.scrollHeight;
            if (h > 0) frame.style.height = `${h}px`;
        } catch (e) {
            // Cross-origin or not loaded yet: keep the set height.
        }
    }, []);

    const onLoad = useCallback(
        (event) => {
            const frame = event.currentTarget;
            fit(frame);
            try {
                const doc = frame.contentDocument;
                if (doc && doc.body && !frame._glenrideResizeObserver) {
                    frame._glenrideResizeObserver = new ResizeObserver(() =>
                        fit(frame),
                    );
                    frame._glenrideResizeObserver.observe(doc.body);
                }
            } catch (e) {
                // Keep the set height.
            }
        },
        [fit],
    );

    return (
        <iframe
            title={title}
            src={src}
            loading="lazy"
            onLoad={onLoad}
            style={{ height: `${height}px` }}
            className="mt-10 w-full overflow-hidden rounded border border-line bg-paper dark:border-line-dark dark:bg-night-card"
        />
    );
}

const SECTION_HEADING =
    'font-display text-3xl font-bold tracking-tight text-ink dark:text-cream sm:text-4xl';

const BODY_TEXT =
    'text-lg leading-relaxed text-ink-soft dark:text-cream-soft';

const SUMMARY_CLS =
    'mt-6 inline-flex cursor-pointer items-center gap-2 font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream [&::-webkit-details-marker]:hidden';

export default function Landing({ auth }) {
    return (
        <div className="min-h-screen bg-paper font-serif text-ink selection:bg-sienna selection:text-ink dark:bg-night dark:text-cream">
            <Head title="Make knowledge useful, verifiable, accessible, and valuable.">
                <meta
                    name="description"
                    content="Glenride is developing intelligence infrastructure designed to transform fragmented information into structured, persistent, verifiable, and actionable knowledge."
                />
            </Head>

            <InstitutionalHeader
                auth={auth}
                active="home"
                navVariant="institutional"
                subtitle="Intelligence Infrastructure"
            />

            {/* Hero — the central idea, in the first screen. */}
            <section className="relative overflow-hidden bg-ink">
                <img
                    src="/images/heroes/hero-port-sunset.webp"
                    alt=""
                    fetchPriority="high"
                    className="absolute inset-0 h-full w-full object-cover"
                />
                <div className="absolute inset-0 bg-ink/65" />
                <div className="relative mx-auto max-w-7xl px-6 py-16 sm:py-24 lg:px-8 lg:py-32">
                    <h1 className="max-w-3xl font-display text-4xl font-bold leading-tight tracking-tight text-paper sm:text-6xl">
                        Make knowledge useful, verifiable, accessible, and
                        valuable.
                    </h1>
                    <p className="mt-5 max-w-2xl text-base font-medium text-paper/85 sm:text-lg">
                        Glenride is building the infrastructure through which
                        knowledge becomes intelligence, intelligence becomes
                        accessible, and knowledge creates lasting value.
                    </p>
                    <div className="mt-8 flex flex-wrap gap-4">
                        <a
                            href="#work"
                            className="rounded-full bg-sienna px-6 py-3 text-sm font-semibold text-ink transition hover:bg-sienna-deep hover:text-paper"
                        >
                            Explore Our Work
                        </a>
                        <a
                            href="#approach"
                            className="rounded-full border border-paper/60 px-6 py-3 text-sm font-semibold text-paper transition hover:border-paper hover:bg-paper/10"
                        >
                            The Architecture
                        </a>
                    </div>
                </div>
            </section>

            {/* The problem — the evidence, up front. */}
            <section
                id="problem"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className={SECTION_HEADING}>
                            We&apos;re advancing faster than we&apos;re learning
                            to put our capabilities to work.
                        </h2>
                        <p className={`mt-6 ${BODY_TEXT}`}>
                            Knowledge is abundant. Technology is advancing.
                        </p>
                        <p className={`mt-4 ${BODY_TEXT}`}>
                            But turning what we know into meaningful progress
                            remains one of our greatest challenges.
                        </p>
                        <p className={`mt-4 ${BODY_TEXT}`}>
                            The world isn&apos;t short on information,
                            research, or technology.
                        </p>
                        <p className={`mt-4 ${BODY_TEXT}`}>
                            What&apos;s missing is the ability to connect these
                            resources and translate them into meaningful
                            results.
                        </p>
                    </div>

                    <div className="mt-14 grid gap-x-12 gap-y-12 sm:grid-cols-2">
                        {PROBLEM_STATS.map((stat) => (
                            <div
                                key={stat.figure}
                                className="border-t-2 border-ink pt-6 dark:border-cream"
                            >
                                <p className="font-display text-6xl font-bold tracking-tight text-sienna-deep dark:text-sienna">
                                    {stat.figure}
                                </p>
                                <p className="mt-4 font-display text-xl font-bold text-ink dark:text-cream">
                                    {stat.label}
                                </p>
                                <p className="mt-2 leading-relaxed text-ink-soft dark:text-cream-soft">
                                    {stat.line}
                                </p>
                                <p className="mt-3 font-mono text-xs uppercase tracking-widest text-ink-soft dark:text-cream-soft">
                                    {stat.source}
                                </p>
                            </div>
                        ))}
                    </div>

                    <p className="mt-10 max-w-3xl text-sm leading-relaxed text-ink-soft dark:text-cream-soft">
                        Statistics reflect different surveys, populations, and
                        reporting periods.
                    </p>
                    <p className="mt-2 max-w-3xl text-sm leading-relaxed text-ink-soft dark:text-cream-soft">
                        See the underlying research for definitions and
                        methodology.
                    </p>
                    <p className={`mt-6 max-w-3xl ${BODY_TEXT}`}>
                        The evidence points to a common problem: our ability
                        to generate knowledge and technological capabilities is
                        advancing faster than our ability to put them to
                        effective use.
                    </p>

                    <VisualFrame
                        title="Power and wisdom"
                        src="/visuals/power-wisdom.html"
                        height={720}
                    />
                </div>
            </section>

            {/* The thesis — progress requires application. */}
            <section
                id="thesis"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className={SECTION_HEADING}>
                            Knowledge should not disappear into disconnected
                            systems.
                        </h2>
                        <div className="mt-10 divide-y divide-line border-y border-line dark:divide-line-dark dark:border-line-dark">
                            <p className="py-5 font-display text-2xl font-bold leading-snug text-ink dark:text-cream">
                                Valuable knowledge should remain attributable,
                                verifiable, discoverable, and useful.
                            </p>
                            <p className="py-5 font-display text-2xl font-bold leading-snug text-ink dark:text-cream">
                                Fragmented information becomes intelligence
                                when it is structured, persistent, and
                                traceable.
                            </p>
                            <p className="py-5 font-display text-2xl font-bold leading-snug text-ink dark:text-cream">
                                The people who produce knowledge should
                                participate in the value it creates.
                            </p>
                        </div>
                        <p className="mt-8 font-display text-2xl font-bold text-sienna-deep dark:text-sienna">
                            Glenride builds the infrastructure that connects
                            them.
                        </p>
                        <details>
                            <summary className={SUMMARY_CLS}>
                                Continue reading
                            </summary>
                            <div className="mt-5 space-y-5">
                                <p className={BODY_TEXT}>
                                    We believe the greatest opportunities for
                                    progress exist at the intersection of human
                                    intelligence, scientific inquiry, and
                                    technological innovation.
                                </p>
                            </div>
                        </details>
                    </div>
                </div>
            </section>

            {/* Our approach — five capabilities, one continuous process. */}
            <section
                id="approach"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className={SECTION_HEADING}>
                            One platform. Specialized intelligence. A
                            knowledge economy.
                        </h2>
                        <p className={`mt-6 ${BODY_TEXT}`}>
                            SpinWave is the foundational platform. Pearls is
                            the intelligence framework. ShortageSignal is the
                            first application — with Witness verification and
                            a knowledge exchange layer across all of it.
                        </p>
                    </div>

                    <ol className="mt-12 border-t border-line dark:border-line-dark">
                        {APPROACH_STEPS.map((step) => (
                            <li
                                key={step.number}
                                className="grid gap-2 border-b border-line py-7 dark:border-line-dark sm:grid-cols-[5rem_1fr] sm:gap-8"
                            >
                                <span className="font-mono text-sm font-semibold tracking-widest text-sienna-deep dark:text-sienna">
                                    {step.number}
                                </span>
                                <div>
                                    <h3 className="font-display text-xl font-bold text-ink dark:text-cream">
                                        {step.name}
                                    </h3>
                                    <p className="mt-2 max-w-2xl leading-relaxed text-ink-soft dark:text-cream-soft">
                                        {step.line}
                                    </p>
                                </div>
                            </li>
                        ))}
                    </ol>

                    <VisualFrame
                        title="Human and AI collaboration"
                        src="/visuals/human-ai.html"
                        height={720}
                    />
                </div>
            </section>

            {/* The chain, end to end — rotating body band */}
            <ImageBandCarousel
                images={BODY_BAND_IMAGES}
                label="The supply chain, end to end"
            />

            {/* Our work — intelligence in practice. */}
            <section
                id="work"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <h2 className={SECTION_HEADING}>
                        Intelligence in practice.
                    </h2>

                    <VisualFrame
                        title="The chain, end to end"
                        src="/visuals/chain-journey.html"
                        height={720}
                    />

                    <div className="mt-14 border-t border-line dark:border-line-dark">
                        <article className="border-b border-line py-10 dark:border-line-dark">
                            <h3 className="font-display text-2xl font-bold text-ink dark:text-cream">
                                SpinWave — Foundational Platform
                            </h3>
                            <p className={`mt-3 max-w-3xl ${BODY_TEXT}`}>
                                The platform at the center of Glenride:
                                information preservation, retrieval, provenance,
                                verification, and exchange — supporting
                                specialized intelligence frameworks and the
                                licensing of intellectual works.
                            </p>
                            <p className="mt-4 font-mono text-xs uppercase tracking-widest text-ink-soft dark:text-cream-soft">
                                Platform · Records · Verification
                            </p>
                            <a
                                href="https://spinwave.tech"
                                className="mt-5 inline-flex items-center font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                            >
                                Explore applications →
                            </a>
                        </article>

                        <article className="border-b border-line py-10 dark:border-line-dark">
                            <h3 className="font-display text-2xl font-bold text-ink dark:text-cream">
                                ShortageSignal — Pharmaceutical Supply
                                Intelligence
                            </h3>
                            <p className={`mt-3 max-w-3xl ${BODY_TEXT}`}>
                                The first application of the Pearls framework,
                                built on SpinWave. Evidence-based drug shortage
                                intelligence that helps operators distinguish
                                documented shortage information from
                                assumptions.
                            </p>
                            <p className="mt-4 font-mono text-xs uppercase tracking-widest text-ink-soft dark:text-cream-soft">
                                Research · Data Intelligence · Healthcare
                            </p>
                            <a
                                href="https://pearls.glenride.com"
                                className="mt-5 inline-flex items-center font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                            >
                                Explore applications →
                            </a>
                            <VisualFrame
                                title="Pharmaceutical data evaluation"
                                src="/visuals/pharma-dashboard.html"
                                height={800}
                            />
                        </article>

                        <article className="border-b border-line py-10 dark:border-line-dark">
                            <h3 className="font-display text-2xl font-bold text-ink dark:text-cream">
                                ThinkTank OS — Research Infrastructure
                            </h3>
                            <p className={`mt-3 max-w-3xl ${BODY_TEXT}`}>
                                Tools and systems designed to organize research,
                                structure knowledge, and support analytical
                                workflows.
                            </p>
                            <p className="mt-4 font-mono text-xs uppercase tracking-widest text-ink-soft dark:text-cream-soft">
                                Research · Intelligence · AI
                            </p>
                            <a
                                href="https://thinktank.glenride.com"
                                className="mt-5 inline-flex items-center font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                            >
                                Explore applications →
                            </a>
                            <VisualFrame
                                title="Applied AI and enterprise software"
                                src="/visuals/applied-ai.html"
                                height={900}
                            />
                        </article>

                        <article className="py-10">
                            <h3 className="font-display text-2xl font-bold text-ink dark:text-cream">
                                The Progress Problem — Independent Inquiry
                            </h3>
                            <p className={`mt-3 max-w-3xl ${BODY_TEXT}`}>
                                An intellectual publication examining the forces
                                shaping human progress, technological
                                development, and the systems that influence our
                                lives.
                            </p>
                            <p className="mt-4 font-mono text-xs uppercase tracking-widest text-ink-soft dark:text-cream-soft">
                                Publishing · Philosophy · Research
                            </p>
                            <a
                                href="https://glenride.com/progress-problem"
                                className="mt-5 inline-flex items-center font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                            >
                                Explore applications →
                            </a>
                        </article>
                    </div>
                </div>
            </section>

            {/* Who we serve — better capabilities for people solving
                important problems. */}
            <section
                id="serve"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className={SECTION_HEADING}>
                            Better capabilities for people solving important
                            problems.
                        </h2>
                        <p className={`mt-6 ${BODY_TEXT}`}>
                            We work with people and organizations that need to
                            understand complex environments, develop new
                            capabilities, or turn promising ideas into
                            practical results.
                        </p>
                    </div>

                    <dl className="mt-12 border-t border-line dark:border-line-dark">
                        {AUDIENCES.map((audience) => (
                            <div
                                key={audience.name}
                                className="grid gap-2 border-b border-line py-7 dark:border-line-dark sm:grid-cols-3 sm:gap-8"
                            >
                                <dt className="font-display text-xl font-bold text-ink dark:text-cream">
                                    {audience.name}
                                </dt>
                                <dd className="text-base leading-relaxed text-ink-soft dark:text-cream-soft sm:col-span-2">
                                    {audience.line}
                                </dd>
                            </div>
                        ))}
                    </dl>

                    <VisualFrame
                        title="Proof, not promises"
                        src="/visuals/proof.html"
                        height={800}
                    />
                </div>
            </section>

            {/* The institution — built around the possibilities of
                progress. */}
            <section
                id="institution"
                className="border-b border-line dark:border-line-dark"
            >
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className={SECTION_HEADING}>
                            Intelligence infrastructure for a more accessible,
                            verifiable, interconnected knowledge economy.
                        </h2>
                        <div className="mt-10 space-y-6">
                            <p className="font-display text-xl font-bold leading-snug text-ink dark:text-cream">
                                Glenride is developing intelligence
                                infrastructure designed to transform fragmented
                                information into structured, persistent,
                                verifiable, and actionable knowledge.
                            </p>
                            <p className="font-display text-xl font-bold leading-snug text-ink dark:text-cream">
                                At the center is SpinWave, a foundational
                                platform for information preservation,
                                retrieval, provenance, verification, and
                                exchange.
                            </p>
                            <p className="font-display text-xl font-bold leading-snug text-ink dark:text-cream">
                                Pearls is the framework. ShortageSignal is its
                                first application.
                            </p>
                            <p className="font-display text-xl font-bold leading-snug text-ink dark:text-cream">
                                Valuable knowledge should not disappear into
                                disconnected databases and fragmented systems.
                            </p>
                            <p className="font-display text-xl font-bold leading-snug text-ink dark:text-cream">
                                It should remain attributable, verifiable,
                                discoverable, and useful.
                            </p>
                        </div>
                        <details>
                            <summary className={SUMMARY_CLS}>
                                Continue reading
                            </summary>
                            <div className="mt-5 space-y-5">
                                <p className={BODY_TEXT}>
                                    We are building an independent institution
                                    that brings together human intelligence,
                                    emerging technologies, and entrepreneurial
                                    initiative to address problems worth
                                    solving.
                                </p>
                                <p className={BODY_TEXT}>
                                    Our ambition is to create an environment
                                    where research informs innovation,
                                    innovation produces practical applications,
                                    and successful solutions create
                                    opportunities for further discovery.
                                </p>
                            </div>
                        </details>
                    </div>

                    <VisualFrame
                        title="Vanguard Library"
                        src="/visuals/library.html"
                        height={900}
                    />
                    <VisualFrame
                        title="Innovation flywheel"
                        src="/visuals/flywheel.html"
                        height={720}
                    />
                </div>
            </section>

            {/* Final call to action */}
            <section className="border-b border-line bg-ink dark:border-line-dark">
                <div className="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div className="max-w-3xl">
                        <h2 className="font-display text-3xl font-bold tracking-tight text-paper sm:text-4xl">
                            What becomes possible when knowledge stays useful,
                            verifiable, and accessible?
                        </h2>
                        <p className="mt-6 text-lg leading-relaxed text-paper/85">
                            We invite researchers, entrepreneurs,
                            organizations, and forward-thinking individuals to
                            explore what becomes possible when knowledge can
                            be preserved, independently verified, discovered,
                            licensed, and exchanged.
                        </p>
                        <p className="mt-8 font-display text-2xl font-bold text-sienna">
                            Make knowledge useful, verifiable, accessible, and
                            valuable.
                        </p>
                        <div className="mt-8 flex flex-wrap gap-4">
                            <Link
                                href={route('about')}
                                className="rounded-full bg-sienna px-6 py-3 text-sm font-semibold text-ink transition hover:bg-sienna-deep hover:text-paper"
                            >
                                Discover Glenride
                            </Link>
                        </div>
                    </div>
                </div>
            </section>

            {/* Doors — the rest of the institution, one click away. */}
            <section>
                <div className="mx-auto max-w-7xl px-6 py-14 lg:px-8">
                    <nav
                        className="flex flex-wrap gap-x-8 gap-y-3"
                        aria-label="More from Glenride"
                    >
                        <Link
                            href={route('essays.index')}
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Essays →
                        </Link>
                        <Link
                            href={route('standards.show')}
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Standards →
                        </Link>
                        <Link
                            href={route('store.index')}
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Store →
                        </Link>
                        <Link
                            href={route('research.index')}
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Research →
                        </Link>
                        <Link
                            href={route('attestations.index')}
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Attestations →
                        </Link>
                        <a
                            id="contact"
                            href="mailto:dvaughn@glenride.com"
                            className="font-mono text-sm font-semibold text-sienna-deep transition hover:text-ink dark:text-sienna dark:hover:text-cream"
                        >
                            Contact — dvaughn@glenride.com →
                        </a>
                    </nav>
                </div>
            </section>

            <SiteFooter />
        </div>
    );
}
