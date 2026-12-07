import InstitutionalHeader from '@/Components/InstitutionalHeader';
import SiteFooter from '@/Components/SiteFooter';
import { Head, Link } from '@inertiajs/react';

const SUMMARY_CLS =
    'mt-14 flex cursor-pointer items-baseline justify-between gap-4 font-display text-2xl font-bold text-ink dark:text-cream [&::-webkit-details-marker]:hidden';

const BODY_CLS = 'leading-relaxed text-ink-soft dark:text-cream-soft';

export default function About({ auth }) {
    return (
        <div className="min-h-screen bg-paper text-ink dark:bg-night dark:text-cream font-serif selection:bg-sienna selection:text-ink">
            <Head title="About">
                <meta
                    name="description"
                    content="Glenride is developing intelligence infrastructure designed to transform fragmented information into structured, persistent, verifiable, and actionable knowledge."
                />
            </Head>
            <InstitutionalHeader auth={auth} active="about" subtitle="About Glenride" />

            <main className="mx-auto max-w-3xl px-6 py-16 sm:py-20 lg:px-8">
                <h1 className="font-display text-4xl font-bold tracking-tight text-ink dark:text-cream sm:text-5xl">
                    Independent thinking. Verifiable work.
                </h1>

                <p className="mt-6 text-lg leading-relaxed text-ink-soft dark:text-cream-soft">
                    Glenride is developing intelligence infrastructure
                    designed to transform fragmented information into
                    structured, persistent, verifiable, and actionable
                    knowledge.
                </p>
                <p className="mt-5 text-lg leading-relaxed text-ink-soft dark:text-cream-soft">
                    At the center of this effort is SpinWave, a foundational
                    platform that supports information preservation,
                    retrieval, provenance, verification, and exchange.
                    SpinWave provides the infrastructure for specialized
                    intelligence frameworks and applications while
                    supporting the licensing and distribution of
                    intellectual works.
                </p>
                <p className="mt-5 text-lg leading-relaxed text-ink-soft dark:text-cream-soft">
                    Its Pearls framework establishes a methodology for
                    collecting, evaluating, structuring, and monitoring
                    information across complex systems. Pearls&apos; first
                    application, ShortageSignal, demonstrates this approach
                    through pharmaceutical supply intelligence.
                </p>
                <p className="mt-5 text-lg leading-relaxed text-ink-soft dark:text-cream-soft">
                    Additional capabilities, including Witness and blockchain
                    integration, extend the platform&apos;s ability to
                    establish cryptographic attestations, support cross-chain
                    transactions, and facilitate trusted information
                    exchange. Its existing licensing workflow supports
                    conventional payments, document delivery, and contributor
                    rewards, with cross-chain Stanza rewards demonstrated on
                    testnet.
                </p>
                <p className="mt-5 text-lg leading-relaxed text-ink-soft dark:text-cream-soft">
                    Glenride&apos;s long-term vision is to build
                    infrastructure for a more accessible and interconnected
                    knowledge economy, where valuable information can be
                    preserved, independently verified, discovered, licensed,
                    and exchanged, creating opportunities for both individuals
                    and institutions to benefit from the knowledge they
                    produce and use.
                </p>
                <p className="mt-5 font-display text-xl font-bold text-sienna-deep dark:text-sienna">
                    Make knowledge useful, verifiable, accessible, and
                    valuable.
                </p>
                <p className="mt-5 font-mono text-sm text-ink-soft dark:text-cream-soft">
                    — D&apos;Vaughn House, Founder
                </p>

                <details>
                    <summary className={SUMMARY_CLS}>
                        Why Glenride Exists
                    </summary>
                    <div className="mt-4 space-y-4">
                        <p className={BODY_CLS}>
                            Glenride is building infrastructure for a more
                            accessible, verifiable, and interconnected
                            knowledge economy — connecting the production,
                            preservation, verification, discovery,
                            distribution, and economic exchange of knowledge.
                        </p>
                        <p className={BODY_CLS}>
                            We bring together independent research, critical
                            analysis, artificial intelligence, data
                            intelligence, and engineering to investigate complex
                            problems and develop practical solutions.
                        </p>
                        <p className={BODY_CLS}>
                            We help businesses and institutions make better
                            decisions, researchers and professionals translate
                            knowledge into application, and entrepreneurs and
                            innovators turn promising ideas into viable products
                            and ventures.
                        </p>
                        <p className={BODY_CLS}>
                            Our work encompasses investigating problems,
                            verifying information, developing intelligence
                            systems, engineering new technologies, and building
                            solutions that address unmet needs.
                        </p>
                        <p className={BODY_CLS}>
                            We don&apos;t simply study problems or recommend
                            what others should build. We develop the
                            intellectual, technical, and operational
                            capabilities to help make solutions possible.
                        </p>
                    </div>
                </details>

                <details>
                    <summary className={SUMMARY_CLS}>How We Work</summary>
                    <div className="mt-4 space-y-4">
                        <p className={BODY_CLS}>
                            Our approach connects five essential capabilities:
                        </p>
                        <ul className="space-y-3">
                            <li className={BODY_CLS}>
                                <strong className="text-ink dark:text-cream">
                                    Research:
                                </strong>{' '}
                                Investigating complex problems, examining
                                evidence, and challenging assumptions.
                            </li>
                            <li className={BODY_CLS}>
                                <strong className="text-ink dark:text-cream">
                                    Intelligence:
                                </strong>{' '}
                                Transforming fragmented information into
                                reliable, actionable knowledge.
                            </li>
                            <li className={BODY_CLS}>
                                <strong className="text-ink dark:text-cream">
                                    Technology:
                                </strong>{' '}
                                Developing artificial intelligence, software,
                                and digital infrastructure that expand human
                                capabilities.
                            </li>
                            <li className={BODY_CLS}>
                                <strong className="text-ink dark:text-cream">
                                    Innovation:
                                </strong>{' '}
                                Identifying opportunities and creating products,
                                services, and new ventures.
                            </li>
                            <li className={BODY_CLS}>
                                <strong className="text-ink dark:text-cream">
                                    Implementation:
                                </strong>{' '}
                                Putting ideas into practice, testing solutions,
                                measuring results, and continuously improving
                                them.
                            </li>
                        </ul>
                        <p className={BODY_CLS}>
                            Together, these capabilities create a continuous
                            process of discovery, understanding, development,
                            and application.
                        </p>
                    </div>
                </details>

                <details>
                    <summary className={SUMMARY_CLS}>Our Vision</summary>
                    <div className="mt-4 space-y-4">
                        <p className={BODY_CLS}>
                            We believe some of humanity&apos;s greatest
                            opportunities for progress exist in the space
                            between what we know, what we can do, and what we
                            have yet to accomplish.
                        </p>
                        <p className={BODY_CLS}>
                            The next great advances will not come from
                            technology alone, but from our ability to combine
                            human intelligence, scientific inquiry,
                            technological innovation, and purposeful action.
                        </p>
                        <p className={BODY_CLS}>
                            Glenride exists to help make that possible.
                        </p>
                        <p className={BODY_CLS}>
                            We are building an institution where ideas become
                            investigations, investigations become intelligence,
                            intelligence informs innovation, and innovation
                            becomes practical progress.
                        </p>
                        <p className="font-semibold text-ink dark:text-cream">
                            Our ambition is not simply to create more technology
                            or produce more information. It is to put human and
                            technological capabilities to work solving problems
                            that matter.
                        </p>
                        <p className={BODY_CLS}>
                            Glenride. Make knowledge useful, verifiable,
                            accessible, and valuable.
                        </p>
                    </div>
                </details>

                <h2 className="mt-14 font-display text-2xl font-bold text-ink dark:text-cream">
                    Who runs it
                </h2>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    Glenride was founded in 2017 by D&apos;Vaughn House, an
                    Independent AI Orchestrator. He is the founder and the
                    author of the briefs in the Vanguard Library.
                </p>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    There is no outside ownership and no venture funding.
                </p>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    The Glenride Council on AI &amp; Supply-Chain Resilience
                    is a roundtable of operators. Three of twenty seats are
                    filled, and Session 01 meets in January 2027.
                </p>

                <h2 className="mt-14 font-display text-2xl font-bold text-ink dark:text-cream">
                    How it is funded
                </h2>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    Glenride is self-funded. The store, executive briefings,
                    and salons fund the work.
                </p>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    There are no sponsors, and no buyer or funder shapes the
                    findings.
                </p>

                <h2 className="mt-14 font-display text-2xl font-bold text-ink dark:text-cream">
                    What it studies
                </h2>
                <ul className="mt-4 space-y-3 leading-relaxed text-ink-soft dark:text-cream-soft">
                    <li>
                        <strong className="text-ink dark:text-cream">
                            Supply-Chain Resilience:
                        </strong>{' '}
                        the systems behind essential goods, their
                        vulnerabilities, and what happens when critical links
                        fail.
                    </li>
                    <li>
                        <strong className="text-ink dark:text-cream">
                            Pharmaceutical Intelligence:
                        </strong>{' '}
                        drug shortage information and pharmaceutical data,
                        evaluated with sources attached.
                    </li>
                    <li>
                        <strong className="text-ink dark:text-cream">
                            Applied AI and Enterprise Software:
                        </strong>{' '}
                        practical software that turns research, data, and
                        institutional knowledge into useful capabilities.
                    </li>
                </ul>

                <h2 className="mt-14 font-display text-2xl font-bold text-ink dark:text-cream">
                    Contact
                </h2>
                <p className="mt-4 leading-relaxed text-ink-soft dark:text-cream-soft">
                    Reach Glenride directly at{' '}
                    <a
                        href="mailto:dvaughn@glenride.com"
                        className="font-semibold text-sienna-deep underline underline-offset-4 dark:text-sienna"
                    >
                        dvaughn@glenride.com
                    </a>
                    . The research is at{' '}
                    <Link
                        href={route('research.index')}
                        className="font-semibold text-sienna-deep underline underline-offset-4 dark:text-sienna"
                    >
                        glenride.com/research
                    </Link>
                    , and the briefs are in{' '}
                    <Link
                        href={route('library.index')}
                        className="font-semibold text-sienna-deep underline underline-offset-4 dark:text-sienna"
                    >
                        the Vanguard Library
                    </Link>
                    .
                </p>
            </main>

            <SiteFooter />
        </div>
    );
}
