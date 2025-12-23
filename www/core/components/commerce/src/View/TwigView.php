<?php

namespace modmore\Commerce\View;

use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Twig\Extension;
use Twig\Environment;
use Twig\Error\Error;
use Twig\Extension\DebugExtension;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;

final class TwigView implements ViewInterface
{
    /**
     * @var AdapterInterface
     */
    private $adapter;

    /**
     * @var \Commerce
     */
    private $commerce;

    /**
     * @var Environment
     */
    private $twig;

    /**
     * @var string
     */
    private $defaultPath;

    /**
     * @var string[]
     */
    private $paths = [];

    public function __construct(\Commerce $commerce, string $defaultPath)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->defaultPath = $defaultPath;
    }

    private function initTwig(): void
    {
        $loaders = [];

        // Load the provided paths
        foreach ($this->paths as $path) {
            $normalised = rtrim($path, '/') . '/';
            if (file_exists($normalised) && is_dir($normalised)) {
                $loaders[] = new FilesystemLoader($normalised);
            }
        }

        // Add the default fall-back and create the chain
        $loaders[] = new FilesystemLoader($this->defaultPath);
        $loader = new ChainLoader($loaders);

        // Create the Twig Environment
        $this->twig = new Environment($loader, array(
            'cache' => $this->adapter->getOption('core_path') . 'cache/commerce/twig/',
            'auto_reload' => true,
            'debug' => $this->commerce->debug,
        ));
        $this->twig->addExtension(new Extension($this->commerce));
        $this->twig->addExtension(new DebugExtension());
    }

    /**
     * @param string $fullPath
     * @return bool
     */
    public function addTemplatesPath($fullPath): bool
    {
        if (file_exists($fullPath) && is_dir($fullPath)) {
            $this->paths[] = $fullPath;
            $this->initTwig();
            return true;
        }
        return false;
    }

    /**
     * @param string $template
     * @param array $placeholders
     * @return string
     * @throws ViewException
     */
    public function render(string $template, array $placeholders = []): string
    {
        if (!$this->twig) {
            $this->initTwig();
        }
        try {
            return $this->twig->render($template, $placeholders);
        } catch (Error $e) {
            throw new ViewException(get_class($e) . ': ' . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @param string $template
     * @param array $placeholders
     * @return string
     * @throws ViewException
     */
    public function renderString(string $template, array $placeholders = []): string
    {
        if (!$this->twig) {
            $this->initTwig();
        }
        try {
            $tpl = $this->twig->createTemplate($template);
            return $tpl->render($placeholders);
        } catch (Error $e) {
            throw new ViewException(get_class($e) . ': ' . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @deprecated Only exposed to help migrate/backwards compatibility against old direct twig calls
     * @return Environment
     */
    public function twig(): Environment
    {
        if (!$this->twig) {
            $this->initTwig();
        }
        return $this->twig;
    }

    public function __debugInfo(): array
    {
        if (!$this->twig) {
            $this->initTwig();
        }

        $loaders = [];
        /** @var ChainLoader $loader */
        if ($this->twig && $loader = $this->twig->getLoader()) {
            $loaders = $loader->getLoaders();
        }
        return [
            '$defaultPath' => $this->defaultPath,
            '$paths' => $this->paths,
            '$twig->loader->loaders' => $loaders,
        ];
    }
}
