<?php

namespace modmore\Commerce\View;

use modmore\Commerce\Exceptions\ViewException;

interface ViewInterface
{
    /**
     * @param string $fullPath
     * @return bool
     */
    public function addTemplatesPath($fullPath): bool;

    /**
     * @param string $template
     * @param array $placeholders
     * @return string
     * @throws ViewException
     */
    public function render(string $template, array $placeholders = []): string;

    /**
     * @param string $template
     * @param array $placeholders
     * @return string
     * @throws ViewException
     */
    public function renderString(string $template, array $placeholders = []): string;
}
