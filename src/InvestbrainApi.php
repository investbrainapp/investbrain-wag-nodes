<?php

namespace Investbrain\WagNodes;

use App\Credentials\CredentialField;
use App\Credentials\CredentialType;

/**
 * An Investbrain API token, for Investbrain Cloud or a self-hosted install
 * when its address is given. The Investbrain nodes act as the person who
 * made the token.
 */
class InvestbrainApi extends CredentialType
{
    public function key(): string
    {
        return 'investbrain';
    }

    public function label(): string
    {
        return __('investbrain::credentials.label');
    }

    public function description(): string
    {
        return __('investbrain::credentials.description');
    }

    public function fields(): array
    {
        return [
            CredentialField::url('url', __('investbrain::credentials.url'), help: __('investbrain::credentials.url_help')),
            CredentialField::secret('token', __('investbrain::credentials.token'), help: __('investbrain::credentials.token_help')),
        ];
    }
}
