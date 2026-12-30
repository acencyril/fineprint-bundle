<?php

declare(strict_types=1);

namespace Acencyril\FineprintBundle\Pack\Be;

use Acencyril\FineprintBundle\Pack\AbstractPack;
use Acencyril\FineprintBundle\Pack\GdprChecks;

/**
 * Belgium: legal notice under Book XII of the Code de droit économique (art. XII.6),
 * consumer terms under Book VI of the same Code (pre-contractual information art. VI.45,
 * withdrawal art. VI.47 to VI.53), late payment under the law of 2 August 2002, privacy
 * under the GDPR and the law of 30 July 2018 (Autorité de protection des données), and
 * cookies under article 10/2 of that law. Where a Belgian text transposes an EU directive
 * without a rule of its own in these clauses (legal guarantees, marketplace ranking,
 * consumer jurisdiction), the directive or regulation is cited as in the "eu" pack.
 *
 * Not covered: the company-law mentions of the Code des sociétés et des associations
 * (art. 2:20: legal form, registered office, RPM and the enterprise court) beyond what
 * the publisher declares in its legal form and registration, regulated professions and
 * authorisation regimes (art. XII.6, §1, 5° and 6°), and sector ombudsmen. Add them as
 * sections. A consumer mediator is shown only when one is declared: Book XVI names the
 * qualified body a trader is committed or obliged to use, it does not impose one here.
 *
 * Texts: translations/fineprint_be.{fr,en}.yaml. Shared templates: templates/clauses/.
 */
final class BePack extends AbstractPack
{
    use GdprChecks;

    public function name(): string
    {
        return 'be';
    }

    public function clauses(): array
    {
        $t = static fn (string $page, string $id, ?string $title = null, mixed ...$o) => [$page, $id, $title, $o];
        $list = [
            // Legal notice (Code de droit économique, art. XII.6)
            $t('legal_notice', 'intro', null, body: 'legal_notice.intro'),
            $t('legal_notice', 'publisher', 'legal_notice.publisher.title', template: '@Fineprint/clauses/publisher.html.twig'),
            $t('legal_notice', 'host', 'legal_notice.host.title', template: '@Fineprint/clauses/host.html.twig', when: ['host.name']),
            $t('legal_notice', 'intellectual_property', 'legal_notice.intellectual_property.title', body: 'legal_notice.intellectual_property.body'),
            $t('legal_notice', 'personal_data', 'legal_notice.personal_data.title', body: 'legal_notice.personal_data.body', when: ['page:privacy'], link: 'privacy'),
            $t('legal_notice', 'contact', 'legal_notice.contact.title', template: '@Fineprint/clauses/contact.html.twig'),

            // Terms of sale
            $t('terms', 'scope', 'terms.scope.title', body: 'terms.scope.body'),
            $t('terms', 'audience_b2b', null, body: 'terms.audience.b2b', activities: ['b2b'], excludes: ['b2c']),
            $t('terms', 'audience_b2c', null, body: 'terms.audience.b2c', activities: ['b2c'], excludes: ['b2b']),
            $t('terms', 'audience_both', null, body: 'terms.audience.both', activities: ['b2b', 'b2c']),
            $t('terms', 'seller', null, body: 'terms.seller.body', link: 'legal_notice'),
            $t('terms', 'marketplace', 'terms.marketplace.title', body: 'terms.marketplace.body', activities: ['marketplace']),
            $t('terms', 'order', 'terms.order.title', body: 'terms.order.body'),
            $t('terms', 'price_b2b', 'terms.price.title', body: 'terms.price.b2b', activities: ['b2b'], excludes: ['b2c']),
            $t('terms', 'price_b2c', 'terms.price.title', body: 'terms.price.b2c', activities: ['b2c'], excludes: ['b2b']),
            $t('terms', 'price_both', 'terms.price.title', body: 'terms.price.both', activities: ['b2b', 'b2c']),
            $t('terms', 'payment', null, body: 'terms.payment.body'),
            $t('terms', 'payment_provider', null, body: 'terms.payment.provider', when: ['terms.payment_provider']),
            $t('terms', 'late_payment', null, body: 'terms.payment.late', activities: ['b2b']),
            $t('terms', 'digital', 'terms.digital.title', body: 'terms.digital.body', activities: ['digital']),
            $t('terms', 'digital_client', null, body: 'terms.digital.client', activities: ['digital']),
            $t('terms', 'services', 'terms.services.title', body: 'terms.services.body', activities: ['services']),
            $t('terms', 'means', null, body: 'terms.services.means', activities: ['b2b'], anyOf: ['digital', 'services']),
            $t('terms', 'delivery', 'terms.delivery.title', body: 'terms.delivery.body', activities: ['physical_goods']),
            $t('terms', 'delivery_consumers', null, body: 'terms.delivery.consumers', activities: ['physical_goods', 'b2c']),
            $t('terms', 'subscription', 'terms.subscription.title', body: 'terms.subscription.body', activities: ['subscription']),
            $t('terms', 'subscription_cancellation', null, body: 'terms.subscription.how', activities: ['subscription'], when: ['terms.subscription_cancellation']),
            $t('terms', 'withdrawal', 'terms.withdrawal.title', body: 'terms.withdrawal.body', activities: ['b2c']),
            $t('terms', 'withdrawal_goods', null, body: 'terms.withdrawal.goods', activities: ['b2c', 'physical_goods']),
            $t('terms', 'withdrawal_partial', null, body: 'terms.withdrawal.partial', activities: ['b2c', 'services']),
            $t('terms', 'withdrawal_waiver', null, body: 'terms.withdrawal.waiver', activities: ['b2c'], when: ['terms.withdrawal_waiver']),
            $t('terms', 'no_withdrawal', 'terms.withdrawal.title', body: 'terms.withdrawal.businesses_only', activities: ['b2b'], excludes: ['b2c']),
            $t('terms', 'no_withdrawal_businesses', null, body: 'terms.withdrawal.businesses_also', activities: ['b2b', 'b2c']),
            $t('terms', 'withdrawal_form', 'terms.withdrawal_form.title', template: '@Fineprint/clauses/withdrawal_form.html.twig', activities: ['b2c']),
            $t('terms', 'guarantees', 'terms.guarantees.title', template: '@Fineprint/clauses/guarantees.html.twig', activities: ['b2c'], anyOf: ['physical_goods', 'digital']),
            $t('terms', 'liability', 'terms.liability.title', body: 'terms.liability.body', activities: ['b2b'], when: ['terms.liability_limits']),
            $t('terms', 'personal_data', 'terms.personal_data.title', body: 'terms.personal_data.body', when: ['page:privacy'], link: 'privacy'),
            $t('terms', 'mediation', 'terms.mediation.title', template: '@Fineprint/clauses/mediator.html.twig', activities: ['b2c'], when: ['mediator.enabled']),
            $t('terms', 'law', 'terms.law.title', body: 'terms.law.body'),
            $t('terms', 'law_court', null, body: 'terms.law.court', activities: ['b2b'], when: ['terms.court']),
            $t('terms', 'law_consumers', null, body: 'terms.law.consumers', activities: ['b2c']),

            // Privacy policy (GDPR)
            $t('privacy', 'intro', null, body: 'privacy.intro'),
            $t('privacy', 'controller', 'privacy.controller.title', template: '@Fineprint/clauses/controller.html.twig'),
            $t('privacy', 'processing', 'privacy.processing.title', template: '@Fineprint/clauses/processing.html.twig'),
            $t('privacy', 'processors', 'privacy.processors.title', template: '@Fineprint/clauses/processors.html.twig', when: ['privacy.processor_list']),
            $t('privacy', 'rights', 'privacy.rights.title', body: 'privacy.rights.body'),
            $t('privacy', 'complaint', 'privacy.complaint.title', body: 'privacy.complaint.body'),
            $t('privacy', 'cookies', 'privacy.cookies.title', body: 'privacy.cookies.body', when: ['page:cookies'], link: 'cookies'),

            // Cookies (law of 30 July 2018, art. 10/2)
            $t('cookies', 'intro', null, body: 'cookies.intro'),
            $t('cookies', 'list', 'cookies.list.title', template: '@Fineprint/clauses/cookie_list.html.twig'),
            $t('cookies', 'browser', 'cookies.browser.title', body: 'cookies.browser.body'),
        ];

        return array_map(fn (array $c) => $this->clause($c[1], $c[0], ...['title' => $c[2], ...$c[3]]), $list);
    }

    public function requiredFields(array $config): array
    {
        // Art. XII.6, §1: the geographic address (hence the country) and, where the
        // provider has one, its enterprise number (BCE/KBO).
        return ['publisher.company_id', 'publisher.country'];
    }

    public function validate(array $c): array
    {
        $errors = [...$this->gdprErrors($c), ...$this->activityErrors($c)];

        $number = $c['publisher']['company_id'];
        if (self::filled($number) && !self::dynamic($number) && !preg_match('/^[01]\\d{9}$/', preg_replace('/[^\\d]/', '', (string) $number))) {
            $errors[] = \sprintf('fineprint.publisher.company_id is the enterprise number (BCE/KBO) in the "be" pack and must have 10 digits, got "%s".', $number);
        }
        $law = $c['governing_law'];
        if (!self::dynamic($law) && !\in_array(mb_strtolower(trim((string) $law)), ['belgium', 'belgique', 'belgië', 'belgie'], true)) {
            $errors[] = \sprintf('fineprint.governing_law is "%s", but the "be" pack cites Belgian law throughout: set it to "Belgium", or use the "eu" pack.', $law);
        }
        if ($c['terms']['vat_exempt']) {
            $errors[] = 'fineprint.terms.vat_exempt prints a French tax mention and only exists in the "fr" pack: state your VAT exemption in a section instead.';
        }

        return $errors;
    }
}
