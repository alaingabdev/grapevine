<?php

namespace modmore\Commerce\Admin\Widgets;

use modmore\Commerce\Admin\Util\Column;

abstract class GridWidget extends Widget
{
    protected $totalResults = 0;
    public $defaultSort = 'name';
    public $defaultSortDir = 'ASC';

    /**
     * Process the options and return an array of items.
     *
     * @param array $options
     * @return array
     */
    abstract public function getItems(array $options = array());

    /**
     * Define an array of columns. Use the Column utility, or the legacy array format.
     *
     * @param array $options
     * @return Column[]|array[]
     */
    abstract public function getColumns(array $options = array());

    /**
     * @param array $options
     * @return array
     */
    abstract public function getTopToolbar(array $options = array());

    public function generate(array $options = [])
    {
        $inputOptions = ['limit' => 10, 'start' => 0];
        if (array_key_exists($this->key, $options) && is_array($options[$this->key])) {
            $csrfToken = array_key_exists('csrf_grid_token', $options) ? (string)$options['csrf_grid_token'] : false;
            $this->commerce->csrf->check('grid', $csrfToken);
            $inputOptions = array_merge($inputOptions, $options[$this->key]);
        }

        if (empty($inputOptions['limit']) || $inputOptions['limit'] < 1) {
            $inputOptions['limit'] = 10;
        }
        if (array_key_exists('page', $inputOptions) && (int)$inputOptions['page'] > 1 && $inputOptions['start'] < 1) {
            $inputOptions['start'] = (int)$inputOptions['limit'] * ( (int)$inputOptions['page'] - 1);
        }

        $phs = array_merge($this->getMeta(), [
            'items' => $this->getItems($inputOptions),
            'columns' => $this->getColumns($inputOptions),
            'top_toolbar' => $this->getTopToolbar($inputOptions),
            'footer_rows' => $this->getFooterRows($inputOptions),
            'no_results' => $this->getNoResults(),
            'pages' => $this->getPagination($inputOptions),
            'toolbar_action' => $this->getTopToolbarAction(),
            'has_actions' => $this->hasActions(),
            'csrf_grid_token' => $this->commerce->csrf->get('grid'),
            'default_sort' => $this->defaultSort,
            'default_sort_dir' => $this->defaultSortDir,
            'modx_v3' => $this->modxV3
        ]);

        $generated = $this->render($phs);

        if (
            array_key_exists('_widget', $options) && $options['_widget'] === $this->key
            && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            echo $generated;
            @session_write_close();
            exit();
        }

        return $generated;
    }

    public function setTotalCount($total = 0)
    {
        $this->totalResults = $total;
    }

    public function getPagination(array $inputOptions)
    {
        $pages = [];

        $perPage = array_key_exists('limit', $inputOptions) ? (int)$inputOptions['limit'] : 10;
        $start = array_key_exists('start', $inputOptions) ? (int)$inputOptions['start'] : 0;
        $total = $this->totalResults;
        $currentPage = floor($start / $perPage) + 1;
        $totalPages = ceil($total / $perPage);

        $urlOptions = [];

        foreach ($inputOptions as $key => $value) {
            $urlOptions[$this->key . '[' . $key . ']'] = $value;
        }

        if (array_key_exists($this->key . '[start]', $urlOptions)) {
            unset($urlOptions[$this->key . '[start]']);
        }

        // Add the current page number at all times
        $urlOptions[$this->key . '[page]'] = $currentPage;
        $currentUrl = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage
        $pages['current'] = [
            'url' => $currentUrl,
            'number' => $currentPage,
        ];

        // Add a previous button if we're on at least page 2
        if ($currentPage >= 2) {
            $urlOptions[$this->key . '[page]'] = $currentPage - 1;
            $previousUrl = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage
            $pages['previous'] = [
                'url' => $previousUrl,
                'number' => $currentPage - 1,
            ];

            // If we're on page 3 or up, the previous is page 2, so we can add a link to page 1 first
            if ($currentPage >= 3) {
                $urlOptions[$this->key . '[page]'] = 1;
                $firstUrl = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage
                $pages['first'] = [
                    'url' => $firstUrl,
                    'number' => 1,
                ];
            }
        }

        // Add a next button if we're not on the last page yet
        if ($totalPages > $currentPage) {
            $urlOptions[$this->key . '[page]'] = $currentPage + 1;
            $nextUrl = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage
            $pages['next'] = [
                'url' => $nextUrl,
                'number' => $currentPage + 1,
            ];

            // If we're at least two pages (current and next) away from the last page, add a last page button
            if ($currentPage <= ($totalPages - 2)) {
                $urlOptions[$this->key . '[page]'] = $totalPages;
                $firstUrl = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage
                $pages['last'] = [
                    'url' => $firstUrl,
                    'number' => $totalPages,
                ];
            }
        }

        // For "all" pages, we show 2 pages in each direction, plus the current, so 5 in total
        $pages['show'] = [];
        $page = $currentPage - 3; // start at -3 because we +1 as soon as the loop starts
        $endPage = $currentPage + 2;
        while ($page <= $endPage) {
            $page++;
            if ($page < 1) {
                continue;
            }

            if ($page > $totalPages) {
                break;
            }

            $urlOptions[$this->key . '[page]'] = $page;
            $url = $this->adapter->makeAdminUrl($_GET['ca'], $urlOptions); // @todo fix $_GET usage

            $pages['show'][] = [
                'url' => $url,
                'number' => $page,
            ];
        }

        if (count($pages['show']) === 0) {
            $pages['show'][] = $pages['current'];
        }

        return $pages;
    }

    public function getTopToolbarAction()
    {
        $opts = $this->getOptions();
        $options = [];

        foreach ($opts as $k => $v) {
            if (is_scalar($v)) {
                $options[$k] = $v;
            }
        }
        return $this->adapter->makeAdminUrl($_GET['ca'], $options);
    }

    public function hasActions()
    {
        return true;
    }

    public function getNoResults()
    {
        return $this->adapter->lexicon('commerce.grid.no_results');
    }

    public function getFooterRows(array $inputOptions)
    {
        return [];
    }

    public function render(array $phs)
    {
        return $this->commerce->view()->render('admin/widgets/grid.twig', $phs);
    }

    /**
     * Quickly encode a value with htmlentities
     *
     * @param string $value
     * @return string
     */
    protected function encode($value)
    {
        return htmlentities($value, ENT_QUOTES, 'UTF-8');
    }
}
