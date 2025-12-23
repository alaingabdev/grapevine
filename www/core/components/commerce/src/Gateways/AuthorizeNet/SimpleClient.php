<?php

namespace modmore\Commerce\Gateways\AuthorizeNet;

use Commerce;
use comPaymentMethod;
use GuzzleHttp\Psr7\Request;
use Http\Adapter\Guzzle7\Client;
use modmore\Commerce\Adapter\AdapterInterface;
use Psr\Http\Client\ClientExceptionInterface;

final class SimpleClient
{
    private comPaymentMethod $method;
    private Commerce $commerce;
    private AdapterInterface $adapter;

    private const API_SANDBOX = 'https://apitest.authorize.net/xml/v1/request.api';
    private const API_PRODUCTION = 'https://api.authorize.net/xml/v1/request.api';
    private Client $client;

    public function __construct(comPaymentMethod $method)
    {
        $this->method = $method;
        $this->commerce = $method->commerce;
        $this->adapter = $method->adapter;
        $this->client = new Client();
    }

    /**
     * @throws ClientExceptionInterface|\JsonException
     */
    public function send(array $data = []): array
    {
        $url = $this->commerce->isTestMode() ? self::API_SANDBOX : self::API_PRODUCTION;

        $request = (new Request('POST', $url))
            ->withHeader('Accept', 'application/json')
            ->withHeader('Content-Type', 'application/json');

        if (!empty($data)) {
            $request->getBody()->write(json_encode($data, JSON_THROW_ON_ERROR));
        }

        $response = $this->client->sendRequest($request);
        $result = (string)$response->getBody();

        // remove BOM cause ugh
        $result = str_replace("\xEF\xBB\xBF", '', $result);
        $result = trim($result);

        return json_decode($result, true, 512, JSON_THROW_ON_ERROR);
    }

    public function merchantAuthentication(): array
    {
        return [
            'name' => $this->method->getProperty('apiLoginId', ''),
            'transactionKey' => $this->method->getProperty('transactionKey', ''),
        ];
    }
}
