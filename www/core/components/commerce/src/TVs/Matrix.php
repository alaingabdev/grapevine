<?php

namespace modmore\Commerce\TVs;

use Commerce;
use comProductMatrix;
use comProductMatrixColumn;
use comProductMatrixProduct;
use comProductMatrixRow;
use comSimpleObject;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\ProductPricing;
use modmore\Commerce\View\ViewInterface;
use modResource;

final class Matrix
{
    private comProductMatrix $matrix;
    private array $params;
    private Commerce $commerce;
    private AdapterInterface $adapter;

    /** @var comProductMatrixColumn[] */
    private array $columns;

    /** @var comProductMatrixRow[] */
    private array $rows;
    private $productIDs;

    private ViewInterface $view;
    private array $products = [];
    private array $map = [];
    private array $sharedContext = [];
    private array $resource = [];

    public function __construct(Commerce $commerce, comProductMatrix $matrix, array $params = array())
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->view = $commerce->view();
        $this->matrix = $matrix;
        $this->params = $params;

        $colQuery = $this->adapter->newQuery('comProductMatrixColumn');
        $colQuery->where(['matrix' => $matrix->get('id')]);
        $colQuery->sortby('sortorder', 'ASC');
        $this->columns = $this->adapter->getCollection('comProductMatrixColumn', $colQuery);

        $rowQuery = $this->adapter->newQuery('comProductMatrixRow');
        $rowQuery->where(['matrix' => $matrix->get('id')]);
        $rowQuery->sortby('sortorder', 'ASC');
        $this->rows = $this->adapter->getCollection('comProductMatrixRow', $rowQuery);

        $this->fillProducts();
    }

    public function render(array $extraValues = [])
    {
        $phs = array_merge([
            'table' => $this->renderTable(),
            'matrix' => [
                'columns' => $this->columns,
                'products' => $this->productIDs,
            ],
            'value' => $this->getMatrixID(),
//                'tv' => $this->tv->toArray(),
            'params' => $this->params,
        ], $extraValues);

        try {
            return $this->view->render('admin/tvs/matrix.twig', $phs);
        } catch (ViewException $e) {
            return $e->getMessage();
        }
    }

    public function renderTable()
    {
        $phs = $this->getValues();

        try {
            return $this->view->render('admin/tvs/matrix/table.twig', $phs);
        } catch (ViewException $e) {
            return $e->getMessage();
        }
    }

    public function getValues()
    {
        return [
            'matrix' => $this->matrix->toArray(),
            'resource' => $this->getResourceValues(),
            'rows' => $this->toNestedArray($this->rows),
            'columns' => $this->toNestedArray($this->columns),
            'products' => $this->toNestedArray($this->products),
            'map' => $this->map,
            'params' => $this->params,
        ];
    }

    public function getMatrixID()
    {
        return $this->matrix->get('id');
    }

    private function fillProducts()
    {
        /** @var \comProduct[] $allProducts */
        $allProducts = $this->adapter->getCollection('comProductMatrixProduct', [
            'class_key' => 'comProductMatrixProduct',
            'matrix' => $this->matrix->get('id'),
            'removed' => false
        ]);

        foreach ($allProducts as $product) {
            $this->products[$product->get('id')] = $product;
            $this->map($product->get('row'), $product->get('column'), $product->get('id'));
        }

        foreach ($this->rows as $row) {
            $rowId = $row->get('id');
            if (!isset($this->map[$rowId])) {
                $this->map[$rowId] = [];
            }

            foreach ($this->columns as $column) {
                $colId = $column->get('id');
                $productId = 0;
                if (isset($this->map[$rowId][$colId])) {
                    $productId = $this->map[$rowId][$colId];
                }
                if ($productId < 1 || !array_key_exists($productId, $this->products)) {
                    $newProduct = $this->adapter->newObject('comProductMatrixProduct');
                    $newProduct->fromArray([
                        'name' => $this->getProductName($column, $row),
                        'sku' => $this->getProductSku($column, $row),
                        'description' => $this->getProductDescription($column, $row),
                        'price' => $this->getProductPrice($column, $row),
                        'pricing' => $this->getProductPricing($column, $row),
                        'weight' => $this->matrix->get('base_weight'),
                        'weight_unit' => $this->matrix->get('weight_unit'),
                        'tax_group' => $this->matrix->get('tax_group'),
                        'delivery_type' => $this->matrix->get('delivery_type'),

                        'matrix' => $this->matrix->get('id'),
                        'column' => $colId,
                        'row' => $rowId,
                    ]);
                    $newProduct->save();
                    $this->setTranslations($newProduct, $column, $row, comProductMatrixProduct::$translatableFields);
                    $newId = $newProduct->get('id');
                    $this->map[$rowId][$colId] = $newId;
                    $this->products[$newId] = $newProduct;
                }
            }
        }
    }

    /**
     * @param comProductMatrixProduct $newProduct
     * @param comProductMatrixColumn $column
     * @param comProductMatrixRow $row
     * @param array $fields
     * @return void
     */
    private function setTranslations(
        comProductMatrixProduct $newProduct,
        comProductMatrixColumn $column,
        comProductMatrixRow $row,
        array $fields
    ): void {
        foreach ($this->commerce->i18n()->getTranslationLangs() as $tLang) {
            foreach ($fields as $field) {
                $value = $this->getMergedValue($field, $column, $row, $tLang);
                $newProduct->setTranslation($field, $tLang, $value);
            }
        }
    }

    /**
     * @param string $field
     * @param comProductMatrixColumn $column
     * @param comProductMatrixRow $row
     * @param ?string $lang
     * @return string
     */
    public function getMergedValue(string $field, comProductMatrixColumn $column, comProductMatrixRow $row, ?string $lang = null): string
    {
        $columnArray = $column->toArray();
        $rowArray = $row->toArray();

        // If this is a translation, set the alternative value
        if ($lang) {
            $columnArray[$field] = $columnArray["{$field}_{$lang}"] ?: $columnArray[$field];
            $rowArray[$field] = $rowArray["{$field}_{$lang}"] ?: $rowArray[$field];
        }

        try {
            $context = array_merge($this->getSharedContext(), [
                'column' => $columnArray,
                'row' => $rowArray,
            ]);
            return $this->view->renderString($this->matrix->get($field . '_template'), $context);
        } catch (ViewException $e) {
            $this->adapter->log(1, 'Exception ' . get_class($e) . ' for Twig template from ' . $field . '_template on matrix ' . $this->matrix->get('id') . ': ' . $e->getMessage());
        }

        return $row->get($field) . ' - ' . $column->get($field);
    }

    public function getProductName(comProductMatrixColumn $column, comProductMatrixRow $row)
    {
        return $this->getMergedValue('name', $column, $row);
    }

    public function getProductSku(comProductMatrixColumn $column, comProductMatrixRow $row)
    {
        return $this->getMergedValue('sku', $column, $row);
    }

    public function getProductDescription(comProductMatrixColumn $column, comProductMatrixRow $row)
    {
        return $this->getMergedValue('description', $column, $row);
    }

    /**
     * @param comProductMatrixColumn $column
     * @param comProductMatrixRow $row
     * @return int
     * @deprecated Product pricing has been replaced with currency-aware Pricing
     */
    public function getProductPrice(comProductMatrixColumn $column, comProductMatrixRow $row)
    {
        $price = $this->matrix->get('base_price');
        $price += $row->get('price_change');
        $price += $column->get('price_change');

        return $price;
    }

    public function getProductPricing(comProductMatrixColumn $column, comProductMatrixRow $row)
    {
        $output = [];
        foreach ($this->commerce->getEnabledCurrencies() as $currency) {
            $matrixPricing = $this->matrix->getPricing($currency);
            $matrixRegularPrice = $matrixPricing->getRegularPrice()->getInteger();

            $rowPricing = $row->getPricing($currency);
            $rowRegularPrice = $rowPricing->getRegularPrice()->getInteger();

            $columnPricing = $column->getPricing($currency);
            $columnRegularPrice = $columnPricing->getRegularPrice()->getInteger();

            $regularPrice = $matrixRegularPrice + $rowRegularPrice + $columnRegularPrice;
            $pricing = new ProductPricing($currency, new Price($currency, $regularPrice));

            foreach ($matrixPricing->getPriceTypes() as $priceType) {
                $pricing->addPriceType($priceType);
            }
            foreach ($rowPricing->getPriceTypes() as $priceType) {
                $pricing->addPriceType($priceType);
            }
            foreach ($columnPricing->getPriceTypes() as $priceType) {
                $pricing->addPriceType($priceType);
            }

            $output[$currency->get('alpha_code')] = $pricing->serialize();
        }

        return json_encode($output);
    }

    /**
     * @param comSimpleObject[] $objects
     * @return array
     */
    private function toNestedArray(array $objects)
    {
        $return = [];
        foreach ($objects as $object) {
            $return[$object->get('id')] = $object->toArray();
        }
        return $return;
    }

    private function map($row, $column, $product): void
    {
        if (!isset($this->map[$row])) {
            $this->map[$row] = [];
        }
        $this->map[$row][$column] = $product;
    }

    private function getSharedContext(): array
    {
        if (!empty($this->sharedContext)) {
            return $this->sharedContext;
        }
        $context = [
            'matrix' => $this->matrix->toArray(),
            'resource' => $this->getResourceValues(),
        ];

        $this->sharedContext = $context;
        return $context;
    }

    private function getTranslations(string $field): array
    {
        $translations = $this->matrix->getTranslations($field);
        return [];
    }

    private function getResourceValues(): array
    {
        if (!empty($this->resource)) {
            return $this->resource;
        }
        $return = [];
        $principal = $this->matrix->get('principal');
        if ($principal === 'modResource') {
            $resource = $this->adapter->getObject('modResource', ['id' => $this->matrix->get('principal_id')]);
            if ($resource instanceof modResource || $resource instanceof \MODX\Revolution\modResource) {
                $return = $resource->toArray();

                $tvs = $this->adapter->getOption('commerce.matrix.load_tvs');
                $tvs = array_map('trim', explode(',', $tvs));
                foreach ($tvs as $tvName) {
                    if ($tvName === '') {
                        continue;
                    }
                    $tvValue = $resource->getTVValue($tvName);
                    $return[$tvName] = $tvValue;
                }
            }
        }
        $this->resource = $return;
        return $return;
    }
}
