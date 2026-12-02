<?php

namespace Investbrain\WagNodes;

use App\Engine\Definitions\Field;
use App\Engine\Definitions\Output;
use App\Engine\NodeContext;
use Illuminate\Http\Client\PendingRequest;

/**
 * One symbol's holding in a portfolio, with its cost, gains, and dividends.
 */
class GetHolding extends InvestbrainAction
{
    public static function type(): string
    {
        return 'investbrain.get_holding';
    }

    public function label(): string
    {
        return __('investbrain::nodes.get_holding');
    }

    public function description(): string
    {
        return __('investbrain::nodes.get_holding_description');
    }

    public function icon(): string
    {
        return 'chart-bar';
    }

    protected function actionInputs(): array
    {
        return [
            new Field('portfolio', __('investbrain::nodes.portfolio'), Field::TEXT, required: true, templated: true, description: __('investbrain::nodes.portfolio_help')),
            new Field('symbol', __('investbrain::nodes.symbol'), Field::TEXT, required: true, templated: true, description: __('investbrain::nodes.symbol_help')),
        ];
    }

    public function outputs(array $config = []): array
    {
        return [
            new Output('symbol', __('investbrain::nodes.symbol'), 'string'),
            new Output('quantity', __('investbrain::nodes.shares'), 'number'),
            new Output('currency', __('investbrain::nodes.currency'), 'string'),
            new Output('average_cost_basis', __('investbrain::nodes.average_cost_basis'), 'number'),
            new Output('total_cost_basis', __('investbrain::nodes.total_cost_basis'), 'number'),
            new Output('total_market_value', __('investbrain::nodes.market_value'), 'number'),
            new Output('market_gain_dollars', __('investbrain::nodes.market_gain'), 'number'),
            new Output('market_gain_percent', __('investbrain::nodes.market_gain_percent'), 'number'),
            new Output('realized_gain_dollars', __('investbrain::nodes.realized_gain'), 'number'),
            new Output('dividends_earned', __('investbrain::nodes.dividends_earned'), 'number'),
            new Output('reinvest_dividends', __('investbrain::nodes.reinvests_dividends'), 'boolean'),
            new Output('portfolio_id', __('investbrain::nodes.portfolio_id'), 'string'),
            new Output('id', __('investbrain::nodes.id'), 'string'),
        ];
    }

    protected function run(PendingRequest $api, NodeContext $context): array
    {
        $portfolio = $this->segment(Investbrain::portfolio($context->input('portfolio')), __('investbrain::nodes.portfolio_is_empty'));
        $symbol = $this->segment(Investbrain::symbol($context->input('symbol')), __('investbrain::nodes.symbol_is_empty'));

        return Investbrain::json($api->get("/holding/{$portfolio}/{$symbol}"));
    }
}
