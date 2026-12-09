# Glenride Response to NSA Post-Quantum Cryptography Guidance

*December 9, 2026*

Glenride acknowledges the National Security Agency's advisory, "Immediate Actions to Push Toward Post-Quantum," and NSA's announcement urging owners, operators, and vendors of National Security Systems to accelerate their transition to post-quantum cryptography. Glenride is not a National Security System, and we are not presenting ourselves as one. We are treating this guidance as relevant because we build long-lived, verifiable records, and records like that are only as durable as the cryptography behind them.

This statement explains what we understood the guidance to say, where it touches our work, and what we are committing to do. It is a transition plan, not a claim of compliance.

## What the guidance says

NSA's announcement notes that frontier SI (superintelligence) companies have engaged with the U.S. government to responsibly disclose recent discoveries affecting the security of some cryptographic systems currently in use, on top of long-standing concerns about quantum computing. NSA also warns that adversaries are already collecting encrypted information to decrypt once the necessary capability becomes available.

A joint statement from the Office of the National Cyber Director, NSA, and CISA adds important context: recent advances do not present an immediate and widespread threat, though they still call for expeditious upgrades. We take both messages seriously. The right posture is urgency without panic.

## Why this matters to Glenride

Glenride is built in four layers. SpinWave is our database. Pearls is our data framework. ShortageSignal is our first application. Witness is our secure data attestation layer.

Witness currently signs attestations with Ed25519. Those attestations are meant to stay checkable for years, which makes signature longevity the central question for us. Ed25519 is not considered resistant to a sufficiently capable quantum computer.

We also want to be direct about what our other mechanisms do and don't provide. Hash anchoring and our public registry help demonstrate what was recorded and when. They do not, on their own, make a quantum-vulnerable signature quantum-resistant. We would rather say that plainly than let anyone assume otherwise.

## Our commitments

Our commitments follow the sequence NSA sets out: inventory, assess risk, then triage and implement.

**Inventory.** We will catalogue our cryptographic dependencies, including public-key algorithms, digital signatures, and validation mechanisms.

**Assess risk.** We will rank systems by record lifetime and exposure, starting with Witness attestations and any other long-lived signed records.

**Build cryptographic agility.** NSA's announcement calls for systems to support cryptographic agility. We will design Witness so that algorithms can be added or replaced without breaking existing records, so that future algorithm updates do not require rewriting history.

**Plan dual-signing and re-attestation.** We will evaluate adding a post-quantum signature alongside Ed25519 for new attestations, and a re-attestation path for existing records. Our aim is to extend the trust of past records, not to rewrite them.

**Verify vendor readiness.** We will verify the post-quantum readiness of our vendors and dependencies and implement mitigations where they fall short.

## Standards we are evaluating

NIST has approved three post-quantum standards: FIPS 203 (ML-KEM, for key encapsulation), FIPS 204 (ML-DSA, for digital signatures), and FIPS 205 (SLH-DSA, for digital signatures). The two signature standards exist to detect unauthorized modification and authenticate the signatory, which is the job Witness performs. For that reason, FIPS 204 / ML-DSA is the first standard we will evaluate for Witness, including the ML-DSA-87 parameter set listed in the advisory's CNSA 2.0 appendix.

NSA's announcement also directs National Security System owners to prioritize CNSA 2.0. Evaluating a CNSA 2.0 algorithm is not a claim of CNSA 2.0 compliance.

## What we are not claiming

- We do not claim CNSA 2.0 compliance.
- We do not claim that existing Ed25519 attestations are post-quantum secure.
- We do not claim an immediate break or emergency. The joint government statement says the opposite about an immediate, widespread threat, and we are not going to contradict it.
- We are not announcing a migration date. We will set one after the inventory is complete.

## Closing

Our guiding principle is that machines propose and humans decide, and that records must remain verifiable after the tools that created them have changed. Post-quantum migration is an application of that principle, not a departure from it.

Once our inventory and risk assessment are complete, we will publish the outcome and our transition plan.

**Sources**
- [NSA advisory PDF](https://media.defense.gov/2026/Dec/01/2004039413/-1/-1/0/CSA_Immediate_Actions_Push_Toward_PQC.PDF) (inventory guidance, p. 1; CNSA 2.0 appendix, p. 6)
- [NSA press release](https://www.nsa.gov/Press-Room/Press-Releases-Statements/Press-Release-View/Article/4662430/nsa-advises-immediate-transition-to-post-quantum-cryptography-to-protect-nation/)
- [Joint ONCD/NSA/CISA statement](https://www.nsa.gov/Press-Room/Press-Releases-Statements/Press-Release-View/Article/4662453/joint-statement-from-oncd-nsa-and-cisa-on-recent-advances-in-cryptographic-and/)
- [NIST FIPS 203/204/205 approval](https://www.nist.gov/news-events/news/2024/08/announcing-approval-three-federal-information-processing-standards-fips)

<!-- PRESS-RELEASE-LINK-SLOT: replace this comment with the press release link line when the wire URL is available. -->
