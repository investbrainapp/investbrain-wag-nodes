<?php

namespace Investbrain\WagNodes;

use App\Engine\NodePackage;

/**
 * Adds the Investbrain nodes and the Investbrain API token to wag.run.
 */
class InvestbrainServiceProvider extends NodePackage
{
    public function name(): string
    {
        return 'investbrainapp/investbrain-wag-nodes';
    }

    public function label(): string
    {
        return 'Investbrain';
    }

    public function description(): string
    {
        return __('investbrain::nodes.package_description');
    }

    public function nodes(): array
    {
        return [
            NewTransaction::class,
            ListPortfolios::class,
            ListHoldings::class,
            GetHolding::class,
            ListTransactions::class,
            AddTransaction::class,
            GetQuote::class,
            ExportBackup::class,
        ];
    }

    public function credentialTypes(): array
    {
        return [new InvestbrainApi];
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'investbrain');

        parent::boot();
    }
}
