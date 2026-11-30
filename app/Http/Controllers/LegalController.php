<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

/**
 * Public Glenride legal documents (canonical home: glenride.com).
 *
 * Text published from the Glenride compliance baseline v1.0
 * (~/workspace/your_files/glenride/compliance/), effective
 * November 29, 2026. To change wording, update the source document
 * and re-port it here.
 */
class LegalController extends Controller
{

    public function terms(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Terms of Service',
                'updated' => 'November 29, 2026',
                'intro' => 'Operator: Glenride is operated by D\'Vaughn House, a sole proprietorship based in Cincinnati, Ohio ("Glenride," "we," "us"). References to Glenride include any successor entity (including a future Wyoming LLC or trust-owned entity) to which this business is assigned.',
                'sections' => [
                    [
                        'heading' => '1. What these terms cover',
                        'body' => 'These Terms govern your use of Glenride websites, software products, research publications, and services, including glenride.com, dvaughnhouse.com, and Glenride product subdomains (together, the "Services"). Product-specific terms (for example, the Pearls Terms of Use) supplement these Terms; if they conflict, the product terms control for that product. Paid B2B engagements may also be governed by a Master Services Agreement and Statement of Work, which control over these Terms for that engagement.',
                    ],
                    [
                        'heading' => '2. Use of the Services',
                        'body' => 'You may read, share, and link to public content. You may not scrape at abusive volume, misrepresent content as your own, attempt unauthorized access, interfere with the Services, or use the Services to break the law. The Acceptable Use Policy (https://glenride.com/legal/aup) is part of these Terms.',
                    ],
                    [
                        'heading' => '3. Accounts',
                        'body' => 'Where a Service offers accounts, sign-in is provided through Albert Pass by Glenride. You are responsible for activity under your account and for keeping your credentials secure. Notify us promptly of unauthorized use.',
                    ],
                    [
                        'heading' => '4. Intellectual property',
                        'body' => 'Glenride owns its software, frameworks, research methods, publications, artwork, and brand marks, except where credited otherwise. You may quote brief passages with attribution; any other reproduction needs written permission. For client work: the client owns its inputs (data, documents, and materials it provides) and the deliverable outputs produced for that client under its engagement. Glenride retains ownership of its underlying software, frameworks, tools, models, prompts, and general know-how, including improvements that do not contain client confidential information. Unless an engagement states otherwise in writing, the client receives a non-exclusive license to use Glenride software embedded in its deliverables for its internal business purposes.',
                    ],
                    [
                        'heading' => '5. Purchases and subscriptions',
                        'body' => 'Products and subscriptions are sold as described at checkout: what you get, the license scope, price, and refund terms are stated before payment is accepted. Payments are processed by Stripe. Nothing takes payment before its price and terms are published.',
                    ],
                    [
                        'heading' => '6. AI-assisted work',
                        'body' => 'Some Services use artificial intelligence. How AI is used, and where human verification occurs, is described in the AI Governance Standard (https://glenride.com/legal/ai-governance). Client data is never used to train foundation models. AI outputs may contain errors; you are responsible for reviewing outputs before relying on them for consequential decisions.',
                    ],
                    [
                        'heading' => '7. No professional advice',
                        'body' => 'Nothing in the Services is financial, legal, investment, tax, or medical advice. Research, token, and market content is educational. Pharmaceutical and drug-shortage information is for research and informational purposes only and is not clinical guidance. You are responsible for your own decisions.',
                    ],
                    [
                        'heading' => '8. Data and privacy',
                        'body' => 'Our handling of personal information is described in the Privacy Policy (https://glenride.com/privacy). Where Glenride processes personal data on behalf of a B2B client, the Data Processing Addendum (https://glenride.com/legal/dpa) applies. Our infrastructure providers are listed in the Subprocessor Registry (https://glenride.com/legal/subprocessors).',
                    ],
                    [
                        'heading' => '9. Disclaimer of warranties',
                        'body' => 'THE SERVICES ARE PROVIDED "AS IS" AND "AS AVAILABLE." TO THE MAXIMUM EXTENT PERMITTED BY LAW, WE DISCLAIM ALL WARRANTIES, EXPRESS OR IMPLIED, INCLUDING MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, TITLE, AND NON-INFRINGEMENT. WE DO NOT WARRANT THAT THE SERVICES WILL BE UNINTERRUPTED, SECURE, OR ERROR-FREE.',
                    ],
                    [
                        'heading' => '10. Limitation of liability',
                        'body' => 'TO THE MAXIMUM EXTENT PERMITTED BY LAW, WE WILL NOT BE LIABLE FOR INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, EXEMPLARY, OR PUNITIVE DAMAGES, OR FOR LOSS OF PROFITS, REVENUE, DATA, GOODWILL, OR BUSINESS OPPORTUNITY. OUR TOTAL LIABILITY FOR ANY CLAIM ARISING OUT OF OR RELATING TO THE SERVICES OR THESE TERMS WILL NOT EXCEED THE GREATER OF (A) THE FEES YOU PAID US FOR THE SERVICE AT ISSUE IN THE TWELVE (12) MONTHS BEFORE THE CLAIM AROSE, OR (B) USD $100.',
                    ],
                    [
                        'heading' => '11. Indemnity',
                        'body' => 'You agree to defend, indemnify, and hold harmless Glenride and its operator, affiliates, and service providers from claims, liabilities, damages, losses, and expenses arising out of your misuse of the Services, your violation of these Terms, or your violation of any law or third-party right.',
                    ],
                    [
                        'heading' => '12. Changes',
                        'body' => 'We may update these Terms from time to time. The current version always lives at this address with its version and last-updated date shown. Continued use after updated Terms are posted constitutes acceptance. Material changes to paid engagements apply as stated in the governing agreement.',
                    ],
                    [
                        'heading' => '13. Governing law',
                        'body' => 'These Terms are governed by the laws of the State of Ohio, without regard to conflict-of-laws principles. Exclusive venue for disputes is the state and federal courts located in Hamilton County, Ohio, and you consent to personal jurisdiction there.',
                    ],
                    [
                        'heading' => '14. Contact',
                        'body' => 'Glenride — Email: dvaughn@glenride.com',
                    ],
                ],
            ],
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Privacy Policy',
                'updated' => 'November 29, 2026',
                'intro' => 'Operator: Glenride is operated by D\'Vaughn House, a sole proprietorship based in Cincinnati, Ohio ("Glenride," "we," "us"). References to Glenride include any successor entity to which this business is assigned. This policy covers Glenride websites, software products, research publications, and services, including glenride.com, dvaughnhouse.com, and Glenride product subdomains. Product-specific privacy notices (for example, the Pearls Privacy Policy) supplement this policy for that product. This policy is written to satisfy U.S. state privacy laws (including the California Consumer Privacy Act as amended by the CPRA, and equivalent state laws) and the EU General Data Protection Regulation (GDPR) and UK GDPR in one document.',
                'sections' => [
                    [
                        'heading' => '1. What we collect',
                        'body' => 'We collect the minimum needed to run the Services: Contact information you send us: name, email address, and message content when you use a contact form or email us. Account information where a Service offers accounts: sign-in identifiers provided through Albert Pass by Glenride (authentication is handled by our identity provider; we do not store your password). Transaction information for purchases: order details and billing status. Payment card details are handled by Stripe; we do not receive or store full card numbers. Client engagement data: materials a client provides for a project, handled under the client\'s agreement and the Data Processing Addendum. Technical logs: standard server logs (IP address, browser type, pages requested, timestamps) used for security, reliability, and abuse prevention. We do not run third-party advertising trackers, and we do not sell personal information.',
                    ],
                    [
                        'heading' => '2. How we use it',
                        'body' => 'We use personal information only to: reply to you; provide and secure the Services; process transactions; deliver client engagements; maintain records required for tax and legal compliance; and improve reliability. We do not use client prompts, documents, or proprietary data to train foundation models, locally or through any API (see the AI Governance Standard).',
                    ],
                    [
                        'heading' => '3. Legal bases (GDPR/UK GDPR)',
                        'body' => 'Where GDPR or UK GDPR applies, we process personal data on these bases: performance of a contract (providing Services you requested); legitimate interests (security, reliability, and responding to inquiries); consent (where we ask for it, such as optional communications); and legal obligation (tax and record-keeping).',
                    ],
                    [
                        'heading' => '4. Sharing and subprocessors',
                        'body' => 'We share personal information only with the infrastructure providers needed to run the Services, listed in the Subprocessor Registry (https://glenride.com/legal/subprocessors). Categories include: cloud hosting and content delivery, identity/authentication, payment processing, email delivery, and AI model APIs where a Service uses them. Where an AI API is used, we enable zero-data-retention or equivalent no-training settings where the provider offers them, and sensitive client files are routed to local-only processing on Glenride hardware instead of third-party APIs. We never sell or rent personal information to marketers. We may disclose information if required by law or to protect rights, safety, or the integrity of the Services.',
                    ],
                    [
                        'heading' => '5. Cookies and tracking',
                        'body' => 'We do not set advertising cookies. Basic functional storage may be used for preferences such as display theme and sign-in sessions. See the Cookie Notice (https://glenride.com/legal/cookies).',
                    ],
                    [
                        'heading' => '6. Retention',
                        'body' => 'Contact messages are kept as long as needed to respond and for legitimate record-keeping, then deleted on request. Transaction and tax records are retained as required by law. Technical logs are retained for security and reliability, then deleted or anonymized. Client engagement data is retained and deleted per the engagement agreement and Data Processing Addendum. Details: Data Retention Schedule (internal; summary available to B2B clients on request).',
                    ],
                    [
                        'heading' => '7. Security',
                        'body' => 'We protect personal information with the controls described in our Security & Compliance baseline (https://glenride.com/legal/security): encryption in transit (TLS 1.2/1.3) and at rest (AES-256), multi-factor authentication on administrative accounts, tenant isolation, encrypted backups with tested restores, and audit logging. No system is perfectly secure; we will notify affected users and regulators of a personal-data breach as required by law.',
                    ],
                    [
                        'heading' => '8. Your rights',
                        'body' => 'Depending on where you live, you may have rights to: know what personal information we hold about you; access or receive a copy; correct inaccuracies; request deletion; restrict or object to processing; port your data; and opt out of sale or sharing (we do neither). California residents have these rights under the CCPA/CPRA; EEA/UK residents have them under GDPR/UK GDPR. To exercise any right, email dvaughn@glenride.com. Requests are answered personally, within the timeframe the applicable law requires. We will not discriminate against you for exercising your rights. If we deny a request, we will explain why and how to appeal.',
                    ],
                    [
                        'heading' => '9. International transfers',
                        'body' => 'We operate from the United States. Where personal data is transferred from the EEA or UK to the U.S., we rely on appropriate safeguards, including the EU Standard Contractual Clauses and the UK International Data Transfer Addendum where required, as set out in the Data Processing Addendum.',
                    ],
                    [
                        'heading' => '10. Children',
                        'body' => 'The Services are not designed for children under 16, and we do not knowingly collect personal information from children. If you believe a child has provided personal information, contact us and we will delete it.',
                    ],
                    [
                        'heading' => '11. Changes',
                        'body' => 'We may update this policy from time to time. The current version always lives at this address with its version and last-updated date shown. Material changes will be noted here and, where required, communicated directly.',
                    ],
                    [
                        'heading' => '12. Contact',
                        'body' => 'Glenride — Email: dvaughn@glenride.com. EEA/UK residents may also lodge a complaint with their local supervisory authority.',
                    ],
                ],
            ],
        ]);
    }

    public function aup(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Acceptable Use Policy',
                'updated' => 'November 29, 2026',
                'intro' => 'This policy is part of the Glenride Terms of Service and applies to every Glenride website, product, and service. Violations may result in suspension or termination of access, removal of content, and referral to authorities where required.',
                'sections' => [
                    [
                        'heading' => '1. Illegal content and conduct',
                        'body' => 'You may not use the Services to create, store, transmit, or facilitate content or conduct that is illegal, including fraud, theft, harassment, defamation, or infringement of intellectual-property or privacy rights. You may not upload content you do not have the right to use.',
                    ],
                    [
                        'heading' => '2. Regulated data',
                        'body' => 'You may not submit protected health information (PHI) under HIPAA, regulated financial account data, government-issued identifiers, or other specially regulated data unless a separate written agreement expressly authorizes it (including a Business Associate Agreement where applicable). If regulated data is submitted without such an agreement, we may delete it and suspend the account.',
                    ],
                    [
                        'heading' => '3. Abusive automation',
                        'body' => 'You may not use the Services for abusive automation, including spam, unsolicited bulk messaging, credential stuffing, scraping at abusive volume, denial-of-service activity, or automated generation of deceptive content at scale. Automated access must respect published rate limits and robots directives.',
                    ],
                    [
                        'heading' => '4. Security abuse',
                        'body' => 'You may not probe, scan, or test the vulnerability of the Services without written authorization; attempt unauthorized access to any account, system, or data; or interfere with the integrity or availability of the Services or any third party\'s systems.',
                    ],
                    [
                        'heading' => '5. Misrepresentation',
                        'body' => 'You may not misrepresent AI-generated or AI-assisted output as human-verified where the Services disclose otherwise; present research or informational output as professional advice (medical, legal, financial, or otherwise); or imply Glenride endorsement where none exists.',
                    ],
                    [
                        'heading' => '6. Resource abuse',
                        'body' => 'You may not consume resources in a way that degrades the Services for others, circumvent usage limits or payment, or resell access except as your agreement allows.',
                    ],
                    [
                        'heading' => '7. Enforcement',
                        'body' => 'We may investigate suspected violations, remove content, throttle or suspend access, and terminate accounts. Where feasible we will give notice and a chance to cure, except where immediate action is needed to protect the Services, other users, or legal compliance.',
                    ],
                    [
                        'heading' => '8. Reporting',
                        'body' => 'Report abuse to dvaughn@glenride.com.',
                    ],
                ],
            ],
        ]);
    }

    public function aiGovernance(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'AI Governance & Acceptable Use Standard',
                'updated' => 'November 29, 2026',
                'intro' => 'Glenride builds AI pipelines and software. This standard governs how AI is used across Glenride products and client work. It follows the structure of the NIST AI Risk Management Framework (AI RMF): Govern, Map, Measure, Manage. Our operating principle: machines propose, but humans are the source of all decisions.',
                'sections' => [
                    [
                        'heading' => '1. No training on client data',
                        'body' => 'Client prompts, documents, and proprietary data are never used to train foundation models or any model shared across clients. This applies to local inference on Glenride hardware (Mac Studio and iMac) and to every third-party AI API. Where an AI API is used, zero-data-retention or equivalent no-training settings are enabled where the provider offers them. Sensitive client files are routed to local-only processing on Glenride hardware instead of third-party APIs.',
                    ],
                    [
                        'heading' => '2. Human in the loop',
                        'body' => 'AI assists; humans decide. Glenride documents, for each workflow, where AI generates or transforms content and where a human verifies it before delivery or publication. Consequential outputs (client deliverables, published research, attestations) receive human review before release. Attestations cover only what Glenride retrieved, recorded, validated, and can substantiate — never absolute real-world truth — and every number is traceable to a retrieved source, with gaps disclosed.',
                    ],
                    [
                        'heading' => '3. Disclosure and truthfulness',
                        'body' => 'Where content is AI-generated or materially AI-assisted and presented publicly, Glenride discloses that fact in a manner consistent with FTC truthfulness guidelines. AI output is never presented as human-verified when it is not, and research or informational output is never presented as professional advice.',
                    ],
                    [
                        'heading' => '4. Data handling for AI workflows',
                        'body' => 'AI workflows follow the same blanket controls as the rest of Glenride: encryption in transit and at rest, logical tenant separation, least-privilege API keys unique per service, audit logging, and the retention rules in the Privacy Policy and Data Processing Addendum. Client data submitted to an AI workflow is processed only for that client\'s engagement.',
                    ],
                    [
                        'heading' => '5. Model and provider transparency',
                        'body' => 'The AI providers and core infrastructure providers Glenride uses are listed in the Subprocessor Registry (https://glenride.com/legal/subprocessors). Glenride does not have to list vendors manually on individual security questionnaires; the registry is the standing answer, and it is updated when providers change.',
                    ],
                    [
                        'heading' => '6. Risk management (NIST AI RMF)',
                        'body' => 'Govern: This standard is the governing policy. Deviations require written approval from D\'Vaughn House and are recorded. Map: Each new AI workflow is mapped before launch: purpose, data inputs, providers, human review points, and failure modes. Measure: Outputs are checked against sources and acceptance criteria; error and hallucination risks are tested on representative inputs before client delivery. Manage: Known limitations are disclosed to clients; incidents involving AI output are handled under the Incident Response Plan, corrected publicly where published content is affected, and fed back into workflow design.',
                    ],
                    [
                        'heading' => '7. Prohibited AI uses',
                        'body' => 'Glenride tools and services may not be used to generate deceptive content at scale, impersonate real people without disclosure, produce illegal content, or automate decisions about individuals in regulated contexts (employment, credit, housing, healthcare) without a separate written agreement and human review. See the Acceptable Use Policy.',
                    ],
                    [
                        'heading' => '8. Contact',
                        'body' => 'Questions about AI use in a Glenride product or engagement: dvaughn@glenride.com.',
                    ],
                ],
            ],
        ]);
    }

    public function dpa(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Data Processing Addendum',
                'updated' => 'November 29, 2026',
                'intro' => 'Operator: Glenride is operated by D\'Vaughn House, a sole proprietorship based in Cincinnati, Ohio ("Glenride," "Processor"). References include any successor entity to which this business is assigned. This DPA is incorporated into the Glenride Terms of Service and any Master Services Agreement or Statement of Work between Glenride and a business client ("Client," "Controller"). It applies where Glenride processes personal data on the Client\'s behalf. It is designed to satisfy GDPR Article 28, UK GDPR, and U.S. state privacy-law processor requirements (including CCPA/CPRA service-provider terms) without client-specific redlines. If the Client\'s own DPA is required by law, the parties will execute it in place of this one.',
                'sections' => [
                    [
                        'heading' => '1. Roles',
                        'body' => 'The Client is the Controller (or, under U.S. law, the Business) and determines the purposes and means of processing. Glenride is the Processor (or Service Provider/Contractor) and processes personal data only on the Client\'s documented instructions, including as set out in the governing agreement and this DPA.',
                    ],
                    [
                        'heading' => '2. Subject matter, duration, nature, and purpose',
                        'body' => 'Subject matter: personal data the Client provides or makes available in connection with the Services. Duration: the term of the governing agreement. Nature and purpose: providing, securing, and supporting the Services described in the governing agreement. Categories of data subjects and personal data are as described in the governing agreement or Statement of Work; by default they are limited to Client personnel contact details and the content the Client submits.',
                    ],
                    [
                        'heading' => '3. Processor obligations',
                        'body' => 'Glenride will: (a) process personal data only on documented instructions, and inform the Client if an instruction would infringe applicable law; (b) ensure persons authorized to process the data are bound by confidentiality; (c) implement the technical and organizational measures in Section 6; (d) assist the Client, taking into account the nature of processing, with data-subject requests and with security, breach-notification, and impact-assessment obligations; (e) at the Client\'s choice, delete or return all personal data at the end of the Services and delete existing copies, unless law requires retention; and (f) make available information reasonably necessary to demonstrate compliance and allow for audits as described in Section 8.',
                    ],
                    [
                        'heading' => '4. U.S. state privacy terms',
                        'body' => 'Glenride will not sell or share personal information, will not retain, use, or disclose it outside the direct business relationship with the Client or for any purpose other than the business purposes in the governing agreement, and will not combine it with personal information from other sources except as permitted by law. Glenride will notify the Client if it can no longer meet these obligations.',
                    ],
                    [
                        'heading' => '5. Subprocessors',
                        'body' => 'The Client authorizes Glenride to engage the subprocessors listed in the Subprocessor Registry (https://glenride.com/legal/subprocessors). Glenride will give notice of additions or replacements by updating the registry, and the Client may object on reasonable data-protection grounds within 14 days. Glenride imposes data-protection obligations on each subprocessor no less protective than this DPA and remains liable for each subprocessor\'s performance.',
                    ],
                    [
                        'heading' => '6. Security measures',
                        'body' => 'Glenride maintains the controls in its Security Controls Baseline (aligned to CIS Controls v8 Implementation Group 1 and NIST CSF 2.0), including: multi-factor authentication on administrative, cloud, database, and code-hosting accounts; encryption in transit (TLS 1.2/1.3) and at rest (AES-256); logical tenant separation; zero-data-retention settings on third-party AI APIs where offered, with local-only routing for sensitive client files; daily encrypted off-site backups with tested restores; and immutable access/audit logs retained 90 to 365 days.',
                    ],
                    [
                        'heading' => '7. Personal-data breach',
                        'body' => 'Glenride will notify the Client without undue delay, and in any event within 72 hours after becoming aware of a personal-data breach affecting Client data, and will provide information reasonably available to help the Client meet its own notification obligations. Notification is not an acknowledgment of fault.',
                    ],
                    [
                        'heading' => '8. Audits',
                        'body' => 'On reasonable notice and no more than once per year (except after a breach), Glenride will provide its current security documentation and, if needed, permit an audit by the Client or its designated auditor under confidentiality, during business hours, without unreasonable disruption. Glenride may satisfy audit requests with third-party reports or certifications if available.',
                    ],
                    [
                        'heading' => '9. International transfers',
                        'body' => 'Where personal data is transferred from the EEA or UK to the United States, the EU Standard Contractual Clauses (Module Two, Controller to Processor, or Module Three where applicable) and the UK International Data Transfer Addendum are incorporated by reference, with Glenride as data importer and the Client as data exporter. Annex details (parties, subject matter, security measures) are as stated in this DPA and the governing agreement.',
                    ],
                    [
                        'heading' => '10. No training on Client data',
                        'body' => 'Glenride will not use Client personal data, prompts, documents, or proprietary materials to train foundation models or any model shared across clients, locally or through any API. See the AI Governance Standard.',
                    ],
                    [
                        'heading' => '11. Regulated data',
                        'body' => 'This DPA does not authorize processing of protected health information under HIPAA or regulated financial data. Such processing requires a separate written agreement (including a Business Associate Agreement where applicable) before any such data is submitted. See the Acceptable Use Policy.',
                    ],
                    [
                        'heading' => '12. Liability and order of precedence',
                        'body' => 'Liability under this DPA is subject to the limitations in the governing agreement. If this DPA conflicts with the governing agreement on data-protection matters, this DPA controls. Governing law is Ohio, as in the governing agreement, except that the Standard Contractual Clauses are governed as stated therein.',
                    ],
                    [
                        'heading' => '13. Contact',
                        'body' => 'Glenride — Email: dvaughn@glenride.com',
                    ],
                ],
            ],
        ]);
    }

    public function subprocessors(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Subprocessor Registry',
                'updated' => 'November 29, 2026',
                'intro' => 'This registry lists the core infrastructure providers ("subprocessors") Glenride uses to run its websites, products, and services. It is the standing answer to vendor questions on security questionnaires. Glenride gives notice of additions or replacements by updating this page; B2B clients may object on reasonable data-protection grounds within 14 days of an update, as stated in the Data Processing Addendum. Cloudflare — DNS, content delivery, tunnels, static hosting, email routing. Data involved: Network traffic, IP addresses, request metadata. Stripe — Payment processing and subscriptions. Data involved: Transaction details; card data handled by Stripe, never stored by Glenride. WorkOS — Identity and authentication (Albert Pass by Glenride). Data involved: Sign-in identifiers, session data. Resend — Transactional email delivery. Data involved: Email addresses, message content for delivery. GitHub — Source code hosting and collaboration. Data involved: Code and project records; no end-user personal data by design. OpenAI — AI model API for designated workflows. Data involved: Prompts submitted to those workflows; zero-data-retention settings enabled where offered; client data only as permitted by the AI Governance Standard. Glenride-operated hardware (Mac Studio, iMac, Cincinnati, Ohio) — Self-hosted application servers, databases, and local AI inference. Data involved: Service data and local-only client processing. Notes: Reynard\'s Shopify store runs independently on Shopify\'s own billing and infrastructure and is not covered by this registry. Glenride does not sell personal information and does not use advertising trackers. Providers are used only for the purposes listed. Each is bound by its own data-processing terms; Glenride remains responsible for its subprocessors under the Data Processing Addendum. Contact: dvaughn@glenride.com',
                'sections' => [
                ],
            ],
        ]);
    }

    public function cookies(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Cookie Notice',
                'updated' => 'November 29, 2026',
                'intro' => 'Glenride websites do not set advertising cookies and do not run third-party advertising trackers. We use only functional storage: Session cookies to keep you signed in where a Service offers accounts (Albert Pass by Glenride). Preference storage in your browser, such as display theme. Security cookies set by our content-delivery provider (Cloudflare) to distinguish legitimate traffic from abuse. Because these are strictly necessary or functional, no consent banner is shown. You can clear cookies and site data in your browser settings at any time; doing so may sign you out and reset preferences. Questions: dvaughn@glenride.com. See also the Privacy Policy (https://glenride.com/privacy).',
                'sections' => [
                ],
            ],
        ]);
    }

    public function security(): Response
    {
        return Inertia::render('Legal/Show', [
            'document' => [
                'title' => 'Security & Compliance',
                'updated' => 'November 29, 2026',
                'intro' => 'Glenride runs one vendor-agnostic security baseline across every client, cloud provider, and software product, instead of custom-building compliance per vendor. The baseline aligns to CIS Controls v8 (Implementation Group 1) and the NIST Cybersecurity Framework 2.0 — universal standards that map to SOC 2, ISO 27001, and HIPAA control families if a client ever requires them.',
                'sections' => [
                    [
                        'heading' => 'Identity and access',
                        'body' => 'Multi-factor authentication is enforced on every root, cloud, database, and code-hosting/registrar account. Administrative access uses unique credentials per service, stored in a password manager, with least-privilege scoping. API keys are unique per service and rotated on exposure or personnel change.',
                    ],
                    [
                        'heading' => 'Encryption everywhere',
                        'body' => 'All web applications and APIs use TLS 1.2/1.3 in transit. Data at rest — PostgreSQL volumes, backups, and object storage — is encrypted with AES-256. Signing keys for Glenride attestations are encrypted at rest and delivered to services as secrets, never stored in plaintext configuration.',
                    ],
                    [
                        'heading' => 'Data isolation and retention',
                        'body' => 'Client data is logically separated by tenant in the database. Third-party AI APIs are used with zero-data-retention settings where offered, and sensitive client files are processed locally on Glenride hardware only. Client data is never used to train foundation models. Retention and deletion follow the Privacy Policy and Data Processing Addendum.',
                    ],
                    [
                        'heading' => 'Backups and logging',
                        'body' => 'Databases are backed up daily to encrypted off-site snapshots, with restore procedures tested on a schedule. Access and audit logs are retained for 90 to 365 days and protected from modification.',
                    ],
                    [
                        'heading' => 'AI governance',
                        'body' => 'AI workflows follow the AI Governance Standard (https://glenride.com/legal/ai-governance), based on the NIST AI Risk Management Framework: no training on client data, documented human review, and public subprocessor transparency.',
                    ],
                    [
                        'heading' => 'Providers',
                        'body' => 'Core infrastructure providers are listed in the Subprocessor Registry (https://glenride.com/legal/subprocessors).',
                    ],
                    [
                        'heading' => 'Reporting a vulnerability',
                        'body' => 'Email dvaughn@glenride.com with details. We will acknowledge, investigate, and keep you updated. Please do not access data that is not yours or disrupt the Services while testing.',
                    ],
                ],
            ],
        ]);
    }
}
