<?php

namespace modmore\Commerce\Webhook;

final class Response
{
    /**
     * @var int
     */
    private $responseCode;
    /**
     * @var string
     */
    private $response;
    /**
     * @var string
     */
    private $internalRef;

    public function __construct(int $responseCode, string $response, string $internalRef)
    {
        $this->responseCode = $responseCode;
        $this->response = $response;
        $this->internalRef = $internalRef;
    }

    /**
     * @return int
     */
    public function getResponseCode(): int
    {
        return $this->responseCode;
    }

    /**
     * @return string
     */
    public function getResponse(): string
    {
        return $this->response;
    }

    /**
     * @return string
     */
    public function getInternalRef(): string
    {
        return $this->internalRef;
    }
}
