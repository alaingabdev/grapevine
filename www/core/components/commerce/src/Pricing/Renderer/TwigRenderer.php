<?php

namespace modmore\Commerce\Pricing\Renderer;

use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Pricing\Interfaces\PriceInterface;
use modmore\Commerce\View\ViewInterface;
use Twig\Environment;
use Twig\Error\Error;

final class TwigRenderer implements RendererInterface
{
    private $template;

    /**
     * @var Environment|ViewInterface
     */
    private $twig;

    public function __construct($twig, $template = 'frontend/price.twig')
    {
        if ($twig instanceof ViewInterface) {
            $this->twig = $twig;
        } elseif ($twig instanceof Environment) {
            $this->twig = $twig;
        } else {
            throw new \RuntimeException('Invalid $twig provided: provide either a ViewInterface or \Twig\Environment instance');
        }
        $this->template = $template;
    }

    /**
     * Renders a price to HTML using the template provided in the constructor.
     *
     * @param PriceInterface $price
     * @return string
     */
    public function format(PriceInterface $price)
    {
        $phs = [
            'integer' => $price->getInteger(),
            'formatted' => $price->format(),
            'currency' => $price->getCurrency()->toArray(),
        ];

        if ($until = $price->getValidUntil()) {
            $phs['valid_until'] = $until->getTimestamp();
        }


        $regularPrice = $price->getPreviousPrice();
        if ($regularPrice) {
            $phs['regular'] = [
                'integer' => $regularPrice->getInteger(),
                'formatted' => $regularPrice->format(),
                'currency' => $regularPrice->getCurrency()->toArray(),
            ];
        }

        try {
            return $this->twig->render($this->template, $phs);
        } catch (Error $e) {
            return "<!-- Error rendering price: {$e->getMessage()} -->" . $price->format();
        } catch (ViewException $e) {
            return "<!-- Error rendering price: {$e->getMessage()} -->" . $price->format();
        }
    }
}
