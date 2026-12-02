# Investbrain nodes for wag.run

Nodes, a trigger, and a credential type that let [wag.run](https://github.com/wag-run/wag-run) workflows work with your portfolios in [Investbrain](https://investbra.in).

| Kind | Node |
|---|---|
| Trigger | New transaction |
| Action | List portfolios, List holdings, Get holding, List transactions, Add transaction, Get quote, Export backup |
| Credential type | Investbrain API token |

## Installing

On a self-hosted wag.run install, add the package to `WAG_CUSTOM_NODES` in `.env` and restart:

```bash
WAG_CUSTOM_NODES="https://github.com/investbrainapp/investbrain-wag-nodes"
```

```bash
docker compose up -d
```

See [Installing node packages](https://github.com/wag-run/wag-run/blob/main/docs/self-hosting.md#installing-node-packages) for versions and troubleshooting. The nodes then appear in the editor's palette under **Investbrain**.

## Connecting to Investbrain

In a workspace, open **Credentials** and add an **Investbrain API token**:

| Field | What to enter |
|---|---|
| **Address** | Leave empty for Investbrain Cloud, or give the address of a self-hosted Investbrain |
| **Token** | An API token from **API Tokens** in Investbrain's user menu |

The nodes act as the person who made the token, so they see every portfolio that person can, and change the ones they have full access to.

## Actions

A **Portfolio** is the portfolio's ID, or its address in Investbrain, such as `https://investbra.in/portfolio/9b1f6c2e-…`. A **Symbol** is a ticker symbol, such as `AAPL`.

If Investbrain refuses the request, the step fails with its message. Only server errors, rate limits, and request timeouts are retried. Investbrain allows 60 requests a minute for each person, and a list of more than 100 items takes a request for each 100.

### List portfolios

Lists your portfolios, each with its holdings. Use [List transactions](#list-transactions) for their transactions.

Outputs: `portfolios`, each with its `id`, `title`, `notes`, `wishlist`, `owner`, and `holdings`, and `count`.

### List holdings

Lists the holdings in every portfolio, or in **Portfolio**, optionally of one **Symbol**. Investbrain keeps a holding after its last share is sold; turn on **Include sold holdings** to list those too.

Outputs: `holdings` and `count`. Each holding has its `symbol`, `portfolio_id`, `quantity`, `currency`, `average_cost_basis`, `total_cost_basis`, `total_market_value`, `market_gain_dollars`, `market_gain_percent`, `realized_gain_dollars`, and `dividends_earned`.

### Get holding

Gets the holding of **Symbol** in **Portfolio**, with the same fields as each holding that [List holdings](#list-holdings) gives, as its outputs.

### List transactions

Lists transactions, newest first, in every portfolio or in **Portfolio**, optionally of one **Symbol** or only **Buys** or **Sales**. **At most** sets how many, 100 by default and up to 1,000.

Outputs: `transactions` and `count`. Each transaction has its `id`, `symbol`, `portfolio_id`, `transaction_type` (`BUY` or `SELL`), `quantity`, `currency`, `cost_basis`, `sale_price`, `date`, and whether Investbrain added it for a stock `split` or a `reinvested_dividend`.

### Add transaction

Records a **Buy** or a **Sale** of **Shares** of **Symbol** in **Portfolio**. **Price per share** is what each share cost for a buy, or fetched for a sale, in **Currency** (`USD` by default). **Date** is today if you leave it empty. Investbrain checks the transaction, for example that a sale doesn't sell more shares than the portfolio held on its date.

Outputs: the new transaction's `id`, `symbol`, `transaction_type`, `quantity`, `cost_basis`, `sale_price`, `currency`, `date`, and `portfolio_id`.

### Get quote

Gets **Symbol**'s price and fundamentals from the market data Investbrain keeps. The symbol doesn't need to be in a portfolio.

Outputs: `symbol`, `name`, `market_value` (the price), `fifty_two_week_low`, `fifty_two_week_high`, `dividend_yield`, `last_dividend_amount`, `last_dividend_date`, `market_cap`, `trailing_pe`, `forward_pe`, `book_value`, and `updated_at`.

### Export backup

Exports the backup workbook that Investbrain's **Import / Export** page makes, with everything the token's person can see, as a file. Investbrain builds the workbook in the background, so the step starts the export, then checks on it every 5 seconds, up to 12 times. Once the workbook is ready, the step downloads it. To keep a copy somewhere else, pass `{{ nodes.<id>.output.file }}` to [Upload to S3](#upload-to-s3) or attach it to a [Send email](#send-email).

If the workbook isn't ready after a minute, or Investbrain couldn't build it, the step fails. Give the step [retries](https://github.com/wag-run/wag-run/blob/main/docs/runs.md#retries-and-error-outputs) for a large backup: a retry picks up the export that's still being built instead of starting another. Investbrain keeps only your latest export, allows 3 exports a minute, and deletes an export after 24 hours.

Outputs: `file`, the `.xlsx` workbook; `export_id`; `created_at`; and `expires_at`, when Investbrain deletes the export.

## Trigger

### New transaction

Fires when a buy or a sale is added to a portfolio in [Investbrain](https://investbra.in). It's under **Triggers › Other apps › Investbrain** in the palette, and needs an **API token**: an **Investbrain API token** setting from the workspace's [credentials](https://github.com/wag-run/wag-run/blob/main/docs/workspaces.md#credentials).

Leave **Portfolio** and **Symbol** empty to hear about every transaction you can see, or set them to only hear about one portfolio (its ID or its address in Investbrain) or one ticker symbol. **Type** narrows it to **Buys** or **Sales**. Investbrain adds transactions of its own for stock splits and reinvested dividends; turn on **Include splits and reinvested dividends** to start runs for those too.

Investbrain doesn't send webhooks, so wag.run checks for new transactions every **Check every (minutes)**, 5 by default. Each check reads the 100 transactions added most recently. The first check after publishing only notes what already exists, so publishing doesn't start runs for old transactions. Importing transactions into Investbrain starts a run for each one, up to 100 a check. Select the trigger to see in the [settings panel](https://github.com/wag-run/wag-run/blob/main/docs/editor.md#configuring-a-node) when it last checked, and what's wrong if it isn't working.

| Placeholder | What it holds |
|---|---|
| `trigger.id` | The transaction's ID |
| `trigger.portfolio_id` | The portfolio it's in |
| `trigger.symbol` | The ticker symbol, such as `AAPL` |
| `trigger.transaction_type` | `BUY` or `SELL` |
| `trigger.quantity` | How many shares |
| `trigger.cost_basis`, `trigger.sale_price` | What each share cost, and for a sale what each fetched |
| `trigger.currency` | The currency of those prices |
| `trigger.date` | The transaction's date, such as `2026-11-25` |
| `trigger.split`, `trigger.reinvested_dividend` | Whether Investbrain added it for a stock split or to reinvest a dividend |
| `trigger.created_at` | When it was added |

## Developing

The nodes are written against wag.run's own classes, so the package is developed and tested inside a wag.run checkout. Clone it into the checkout's `packages/` folder and install it from there, as in [Developing a package locally](https://github.com/wag-run/wag-run/blob/main/docs/development.md#developing-a-package-locally). Then run its tests from the checkout's root:

```bash
php artisan test --compact packages/investbrain-wag-nodes/tests
```

## License

AGPL-3.0-only, the same as wag.run, where these nodes were first written.
