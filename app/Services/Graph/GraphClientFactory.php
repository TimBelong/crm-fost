<?php

namespace App\Services\Graph;

use Microsoft\Graph\GraphServiceClient;
use Microsoft\Kiota\Authentication\Oauth\ClientCredentialContext;

class GraphClientFactory
{
    public static function make(): GraphServiceClient
    {
        $tenant = (string) config('graph.tenant_id', '');
        $clientId = (string) config('graph.client_id', '');
        $clientSecret = (string) config('graph.client_secret', '');

        if ($tenant === '' || $clientId === '' || $clientSecret === '') {
            throw new \InvalidArgumentException('GRAPH config is missing: ensure tenant_id, client_id, client_secret are set.');
        }

        $scopes = ['https://graph.microsoft.com/.default'];
        $ctx = new ClientCredentialContext($tenant, $clientId, $clientSecret);

        return new GraphServiceClient($ctx, $scopes);
    }
}
