<?php

namespace modmore\Commerce\Twig;

use HTMLPurifier;
use HTMLPurifier_Config;
use modmore\Commerce\Adapter\AdapterInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class Extension extends AbstractExtension
{
    /**
     * @var AdapterInterface
     */
    protected $adapter;
    /** @var \Commerce  */
    protected $commerce;
    /** @var HTMLPurifier */
    protected $purifier;

    /**
     * Returns the name of the extension.
     *
     * @return string The extension name
     */
    public function getName()
    {
        return 'commerce_twig_extension';
    }

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->purifier = new HTMLPurifier(HTMLPurifier_Config::createDefault());
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('lex', [$this->adapter, 'lexicon'], ['is_safe' => ['html']]),
            new TwigFunction('admin_url', [$this->adapter, 'makeAdminUrl'], ['is_safe' => ['html']]),
            new TwigFunction('country_code_to_name', [$this, 'getCountryName']),
        ];
    }

    public function getFilters()
    {
        return [
            new TwigFilter('country_code_to_name', [$this->commerce, 'getCountryName']),
            new TwigFilter('format_address', [$this, 'formatAddress'], ['is_safe' => ['html']]),
            new TwigFilter('format_currency', [$this, 'formatCurrency'], ['is_safe' => ['html']]),
            new TwigFilter('strftime', [$this, 'strftime'], ['is_safe' => ['html']]),
            new TwigFilter('smart_date', [$this->commerce, 'smartDateFormat'], ['is_safe' => ['html']]),
            new TwigFilter('str_pad_left', [$this, 'str_pad_left']),
            new TwigFilter('str_pad_right', [$this, 'str_pad_right']),
            new TwigFilter('thumbnail', [$this, 'thumbnail']),
            new TwigFilter('purify', [$this, 'purify'], ['is_safe' => ['html']]),

            new TwigFilter('matrix', [$this, 'matrix']),
            new TwigFilter('matrix_row', [$this, 'matrixRow']),
            new TwigFilter('matrix_column', [$this, 'matrixColumn']),
        ];
    }

    public function formatAddress($value)
    {
        if (is_array($value)) {
            return $this->commerce->formatAddress($value);
        }
        return '';
    }

    public function formatCurrency($value, $currencyCode = null)
    {
        /** @var \comCurrency $currency */
        $currency = $currencyCode ? $this->commerce->getCurrency($currencyCode) : $this->commerce->currency;
        if ($currency instanceof \comCurrency) {
            return $currency->format($value);
        }
        return number_format($value / 100, 2);
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps
    public function str_pad_left($value, $length, $padding)
    {
        return str_pad($value, $length, $padding, STR_PAD_LEFT);
    }

    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps
    public function str_pad_right($value, $length, $padding)
    {
        return str_pad($value, $length, $padding, STR_PAD_RIGHT);
    }

    public function thumbnail($url, array $options = array())
    {
        return $this->adapter->getThumbnailUrl($url, $options);
    }

    public function strftime($input, $format)
    {
        if (!is_numeric($input)) {
            $input = strtotime($input);
        }
        return strftime($format, $input);
    }

    public function purify($input): string
    {
        return $this->purifier->purify($input);
    }

    public function matrix($input, $field = 'description'): string
    {
        $obj = $this->adapter->getObject(\comProductMatrix::class, [
            'id' => $input,
            'removed' => false,
        ]);
        if ($obj) {
            $data = $obj->toArray();
            return ((string)$data[$field]) ?: '';
        }
        return (string)$input;
    }

    public function matrixRow($input, $field = 'name'): string
    {
        $obj = $this->adapter->getObject(\comProductMatrixRow::class, [
            'id' => (int)$input,
        ]);
        if ($obj) {
            $data = $obj->toArray();
            return ((string)$data[$field]) ?: '';
        }
        return (string)$input;
    }

    public function matrixColumn($input, $field = 'name'): string
    {
        $obj = $this->adapter->getObject(\comProductMatrixColumn::class, [
            'id' => (int)$input,
        ]);
        if ($obj) {
            $data = $obj->toArray();
            return ((string)$data[$field]) ?: '';
        }
        return (string)$input;
    }
}
