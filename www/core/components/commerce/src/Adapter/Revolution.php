<?php

namespace modmore\Commerce\Adapter;

class Revolution implements AdapterInterface
{
    /** @var \modX $modx */
    protected $modx;
    /** @var \Commerce $commerce */
    protected $commerce;

    /**
     * @var \Psr\Cache\CacheItemPoolInterface[]
     */
    protected $cachePools = array();

    /**
     * Creates a new MODX Revolution adapter instance. Needs to be passed a modX object.
     *
     * @param \modX $modx
     * @param \Commerce $commerce
     */
    public function __construct(\modX $modx, \Commerce $commerce)
    {
        $this->commerce =& $commerce;
        $this->modx =& $modx;
        // The model classes require $modx->commerce to be set in order to properly get the service class available
        // so we apply it here; the actual getService() call is too late with that, in particular for comModule
        // instantiation that happens during the constructor.
        $this->modx->commerce =& $commerce;
        $this->modx->lexicon->load('commerce:default');
    }

    /**
     * {@inheritdoc}
     */
    public function getOption($key, $options = null, $default = null, $skipEmpty = false)
    {
        return $this->commerce->getOption($key, $options, $default, $skipEmpty);
    }

    /**
     * {@inheritdoc}
     */
    public function getObject($className, $criteria = null, $cacheFlag = true)
    {
        return $this->modx->getObject($className, $criteria, $cacheFlag);
    }

    /**
     * {@inheritdoc}
     */
    public function getIterator($className, $criteria = null, $cacheFlag = true)
    {
        return $this->modx->getIterator($className, $criteria, $cacheFlag);
    }

    /**
     * {@inheritdoc}
     */
    public function getCollection($className, $criteria = null, $cacheFlag = true)
    {
        return $this->modx->getCollection($className, $criteria, $cacheFlag);
    }

    /**
     * {@inheritdoc}
     */
    public function getDescendants($className)
    {
        return $this->modx->getDescendants($className);
    }

    /**
     * {@inheritdoc}
     */
    public function getCount($className, $criteria = null)
    {
        return $this->modx->getCount($className, $criteria);
    }

    /**
     * {@inheritdoc}
     */
    public function loadPackage($pkg = '', $path = '', $prefix = null)
    {
        return $this->modx->addPackage($pkg, $path, $prefix);
    }

    public function getService($name, $class = '', $path = '', array $params = array())
    {
        return $this->modx->getService($name, $class, $path, $params);
    }

    /**
     * {@inheritdoc}
     */
    public function loadClass($fqn, $path = '', $ignorePkg = false, $transient = false)
    {
        return $this->modx->loadClass($fqn, $path, $ignorePkg, $transient);
    }

    /**
     * {@inheritdoc}
     */
    public function getUser()
    {
        $user = false;
        if ($this->modx->user instanceof \modUser || $this->modx->user instanceof \MODX\Revolution\modUser) {
            $user =& $this->modx->user;
        }

        return $user;
    }

    /**
     * {@inheritdoc}
     */
    public function log($level, $msg, $target = '', $def = '', $file = '', $line = '')
    {
        if (empty($file)) {
            $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
            if ($backtrace && isset($backtrace[0])) {
                $file = $backtrace[0]['file'];
                $line = $backtrace[0]['line'];
            }
        }
        $this->modx->log($level, $msg, $target, $def, $file, $line);
    }

    /**
     * {@inheritdoc}
     */
    public function newObject($className, $fields = array())
    {
        return $this->modx->newObject($className, $fields);
    }

    /**
     * {@inheritdoc}
     */
    public function newQuery($className)
    {
        return $this->modx->newQuery($className);
    }

    /**
     * {@inheritdoc}
     */
    public function lexicon($key, $params = array(), $language = '')
    {
        // Prevent running into https://github.com/modxcms/revolution/issues/15415 by removing any non-scalar values
        // from $params before passing it off to modLexicon
        $newParams = [];
        foreach ($params as $paramKey => $value) {
            if (is_scalar($value)) {
                $newParams[$paramKey] = $value;
            }
        }
        return $this->modx->lexicon($key, $newParams, $language);
    }

    /**
     * {@inheritdoc}
     */
    public function loadLexicon()
    {
        $topics = func_get_args();
        foreach ($topics as $topic) {
            $this->modx->lexicon->load($topic);
        }
    }

    /**
     * Loads a PSR-6 compatible caching pool.
     *
     * @param string $provider The name of a caching provider/partition to use
     * @param array $options Optional options to provide to a caching implementation
     * @return \Psr\Cache\CacheItemPoolInterface
     */
    public function getCacheService($provider, array $options = array())
    {
        if (!array_key_exists($provider, $this->cachePools)) {
            $this->cachePools[$provider] = new \modmore\RevolutionCache\Pool($this->modx, $provider, $options);
        }
        return $this->cachePools[$provider];
    }

    /**
     * {@inheritdoc}
     */
    public function call($class, $method, array $args = array(), $transient = false)
    {
        return $this->modx->call($class, $method, $args, $transient);
    }

    /**
     * {@inheritdoc}
     */
    public function makeResourceUrl($id, $context = '', $args = '', $scheme = -1, array $options = array())
    {
        if ($scheme === -1) {
            $scheme = $this->getOption('link_tag_scheme');
        }

        // Account for the stupid xhtml_urls setting
        if ($this->getOption('xhtml_urls')) {
            $this->modx->setOption('xhtml_urls', false);
            $url = $this->modx->makeUrl($id, $context, $args, $scheme, $options);
            $this->modx->setOption('xhtml_urls', true);
            return $url;
        }
        return $this->modx->makeUrl($id, $context, $args, $scheme, $options);
    }

    public function makeAdminUrl($action, $parameters = array())
    {
        $url = $this->modx->getOption('manager_url');
        $url .= '?namespace=commerce&a=index&ca=' . $action;
        if (count($parameters) > 0) {
            $url .= '&' . http_build_query($parameters);
        }
        return $url;
    }

    /**
     * {@inheritdoc}
     */
    public function getSelectColumns($className, $tableAlias = '', $columnPrefix = '', $columns = array(), $exclude = false)
    {
        return $this->modx->getSelectColumns($className, $tableAlias, $columnPrefix, $columns, $exclude);
    }

    /**
     * {@inheritdoc}
     */
    public function escape($string)
    {
        return $this->modx->escape($string);
    }

    /**
     * Processes the $content to process the standard MODX (or adapter-specific) parsing in twig-parsed templates.
     *
     * @param string $content
     * @return string
     */
    public function parseMODXTags($content)
    {
        $parser = $this->modx->getParser();
        $parser->processElementTags('', $content, false, false, '[[', ']]', [], 10);
        $parser->processElementTags('', $content, true, true, '[[', ']]', [], 10);

        return $content;
    }

    /**
     * {@inheritdoc}
     */
    public function hasPermission($permission)
    {
        return $this->modx->hasPermission($permission);
    }

    public function query($query)
    {
        return $this->modx->query($query);
    }

    public function getThumbnailUrl($image, array $options = array())
    {
        if (empty($image)) {
            return '';
        }

        $source = (int)$this->commerce->getOption(
            'source',
            $options,
            $this->commerce->getOption(
                'commerce.media.source',
                null,
                $this->commerce->getOption('default_media_source'),
                true
            )
        );

        $url = MODX_CONNECTORS_URL . 'system/phpthumb.php?';
        $url .= http_build_query(array_merge($options, [
            'src' => $image,
            'ctx' => 'mgr',
            'HTTP_MODAUTH' => $this->modx->user->getUserToken('mgr'),
            'f' => 'png',
            'q' => 90,
            'source' => $source
        ]));

        return $url;
    }
}
