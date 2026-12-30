# Changelog

All notable changes to Fineprint.
Format based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
versioning follows [SemVer](https://semver.org/).

## [Unreleased]

### Added
- The `be` jurisdiction pack (Belgium): legal notice under article XII.6 of the Code de
  droit économique, consumer terms under its Book VI (withdrawal articles VI.47 to VI.53),
  late payment under the law of 2 August 2002, privacy under the GDPR and the law of
  30 July 2018 (Autorité de protection des données), cookies under article 10/2 of that
  law. It requires the enterprise number (BCE/KBO, `company_id`), the publisher's country
  and `governing_law: Belgium`. Texts in French and English.

### Changed
- CI also runs the test suite on PHP 8.3 with Symfony 7.4.
- `SECURITY.md`: vulnerabilities are reported privately through GitHub (Security → Report
  a vulnerability), with the answer and fix times, what is in scope, the PHP and Symfony
  lines and the versioning policy.
- CI tests the oldest and newest PHP and Symfony lines `composer.json` accepts (PHP 8.1 with
  Symfony 6.4 up to PHP 8.5 with Symfony 8) and runs `composer audit` on the dependencies.
- README: the supported PHP and Symfony lines, and how to configure Fineprint when Flex does
  not apply the contrib recipe.

## [0.2.1] — 2026-10-26

### Fixed
- Symfony 8: required texts (a section's `title`, a processing's `purpose` and `retention`,
  a cookie's `purpose` and `duration`) no longer also carry a default value, which Symfony 8
  refuses ("cannot be required and have a default value").

## [0.2.0] — 2026-10-25

Fineprint becomes a clause assembler. The 0.1 configuration is replaced: see
"Upgrading from 0.1" in the README.

### Added
- **Jurisdiction packs** (`jurisdiction`): the clauses, texts, required fields and checks
  of a law, discovered through `PackInterface` (autoconfigured, tag `fineprint.pack`) so
  any bundle can add one. Two packs ship:
  - `fr`: the 0.1 content (LCEN, Code de la consommation, Code de commerce, CNIL);
  - `eu`: any EU member state, citing EU law only (e-Commerce, Consumer Rights, sale of
    goods and digital content, ADR and Late Payment Directives, GDPR, ePrivacy, Rome I,
    Brussels I bis). No ODR platform link: the platform closed in July 2025.
- **Activities** (`activities`: b2b, b2c, digital, subscription, physical_goods,
  marketplace, services): every clause declares the activities it applies to and only
  the relevant ones are assembled. New clauses for delivery of goods, services and
  marketplaces.
- **Sections** per page: `remove`, `override` (translation key or template) and `add`
  (with a position). Unknown or taken ids are refused at build time.
- `governing_law` (required), shown in the terms.
- Pack checks that follow the activities: mediator only with b2c (`fr`), withdrawal
  waiver only with b2c and digital or services, ranking parameters with marketplace.
- All configuration errors reported together when the container is built.
- "Write a jurisdiction pack" in CONTRIBUTING.

### Changed
- `publisher.siret` → `publisher.company_id`; `privacy.activities` →
  `privacy.processing`; `terms.immediate_digital_content` → `terms.withdrawal_waiver`;
  `terms.subscriptions.cancellation` → `terms.subscription_cancellation`.
- `terms.audience`, `terms.digital_services` and `terms.subscriptions` are replaced by
  `activities`.
- Texts live in one translation domain per pack (`fineprint_fr`, `fineprint_eu`).
- Pages render through `page.html.twig` and `_section.html.twig`; structured clauses are
  templates in `clauses/`.
- `host` is optional in the core, required by the `fr` pack.

## [0.1.0] — 2026-10-25

### Added
- Four pages under `/{locale}/`, in French and English: legal notice, terms of sale,
  privacy policy, cookies. Each one can be switched off (no route, 404) and its path
  set per locale.
- One configuration for the publisher, the host, the mediator and the site.
- Privacy policy built from declared processing activities and processors; data subject
  rights and the CNIL contact always included.
- Terms of sale for businesses, consumers or both, with optional sections: digital
  services, subscriptions, withdrawal waiver for content delivered at once, liability
  limits.
- Build-time checks for mandatory mentions (consumer mediator, legitimate interest,
  transfer safeguards, undeclared processors, cookie consent withdrawal).
- `fineprint_links()`, `fineprint_url()`, `@Fineprint/footer_links.html.twig`.
- `FineprintUrls`: the enabled pages' URLs, for a sitemap.
- Flex recipe in `recipe/`.
- Tests (PHPUnit) and CI.

[Unreleased]: https://github.com/acencyril/fineprint-bundle/compare/v0.2.1...HEAD
[0.2.1]: https://github.com/acencyril/fineprint-bundle/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/acencyril/fineprint-bundle/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/acencyril/fineprint-bundle/releases/tag/v0.1.0
