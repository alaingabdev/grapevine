<?php

namespace modmore\Commerce\Adapter;

use comSimpleObject;

interface AdapterInterface
{
    /**
     * Returns a configuration option / system setting. If $options is defined, it will look through that array
     * first before looking up system configuration.
     *
     * @param $key
     * @param null|array $options
     * @param mixed $default
     * @param bool $skipEmpty
     * @return mixed
     */
    public function getOption($key, $options = null, $default = null, $skipEmpty = false);

    /**
     * Attempts to load an object from the database according to the criteria specified.
     *
     * @template T of comSimpleObject
     * @param class-string<T> $className Name of the class to get an instance of.
     * @param mixed $criteria Primary key of the record or a xPDOCriteria object.
     * @param mixed $cacheFlag If an integer value is provided, this specifies
     * the time to live in the object cache; if cacheFlag === false, caching is
     * ignored for the object and if cacheFlag === true, the object will live in
     * cache indefinitely.
     * @return T|null An instance of the class, or null if it could not be
     * instantiated.
     */
    public function getObject($className, $criteria = null, $cacheFlag = true);

    /**
     * Returns an xPDOIterator object with the available objects matching criteria.
     *
     * @param $className
     * @param null $criteria
     * @param bool $cacheFlag
     * @return \xPDOIterator
     */
    public function getIterator($className, $criteria = null, $cacheFlag = true);

    /**
     * Returns an array of available objects matching the criteria.
     *
     * @template T of comSimpleObject
     * @param class-string<T> $className Name of the class to search for instances of.
     * @param object|array|string $criteria An xPDOCriteria object or an array
     * search expression.
     * @param mixed $cacheFlag If an integer value is provided, this specifies
     * the time to live in the result set cache; if cacheFlag === false, caching
     * is ignored for the collection and if cacheFlag === true, the objects will
     * live in cache until flushed by another process.
     * @return array<int, T> An array of class instances retrieved.
     */
    public function getCollection($className, $criteria = null, $cacheFlag = true);

    /**
     * Returns the number of objects (optionally matching a certain criteria) that currently exist.
     *
     * @param string $className
     * @param mixed $criteria
     * @return int
     */
    public function getCount($className, $criteria = null);

    /**
     * Returns an array with descendant class names of the provided class.
     *
     * @param string $className
     * @return array
     */
    public function getDescendants($className);

    /**
     * Manually loads a class with the name $fqn in the specified path.
     *
     * @param $fqn
     * @param string $path
     * @param bool $ignorePkg
     * @param bool $transient
     * @return mixed
     */
    public function loadClass($fqn, $path = '', $ignorePkg = false, $transient = false);

    /**
     * Load an xPDO Package. This is necessary to call if you're providing an extended model class, as without
     * this call it will not be available in the descendents tree.
     *
     * @param string $pkg
     * @param string $path
     * @param null $prefix
     * @return mixed
     */
    public function loadPackage($pkg = '', $path = '', $prefix = null);

    /**
     * Loads a MODX service.
     *
     *
     * @param string $name
     * @param string $class
     * @param string $path
     * @param array $params
     * @return mixed
     */
    public function getService($name, $class = '', $path = '', array $params = array());

    /**
     * Returns a modUser object or false if there is no current user record.
     *
     * @return false|\modUser
     */
    public function getUser();

    /**
     * Logs an entry to the error log.
     *
     * @param $level
     * @param $msg
     * @param string $target
     * @param string $def
     * @param string $file
     * @param string $line
     * @return mixed
     */
    public function log($level, $msg, $target = '', $def = '', $file = '', $line = '');

    /**
     * Creates a new object of the class specified.
     *
     * @template T of comSimpleObject
     * @param class-string<T> $className Name of the class to get a new instance of.
     * @param array $fields An associated array of field names/values to
     * populate the object with.
     * @return T|null A new instance of the specified class, or null if a
     * new object could not be instantiated.
     */
    public function newObject($className, $fields = array());

    /**
     * Return a new xPDOQuery object for the requested class type.
     *
     * @param string $className
     * @return \xPDOQuery
     */
    public function newQuery($className);

    /**
     * Returns the translated value for a lexicon key.
     *
     * @param $key
     * @param array $params
     * @param string $language
     * @return mixed
     */
    public function lexicon($key, $params = array(), $language = '');

    /**
     * Loads a lexicon topic
     *
     * @param string $args,...
     * @return mixed
     */
    public function loadLexicon();

    /**
     * Loads a PSR-6 compatible caching pool.
     *
     * @param string $provider The name of a caching provider/partition to use
     * @param array $options Optional options to provide to a caching implementation
     * @return \Psr\Cache\CacheItemPoolInterface
     */
    public function getCacheService($provider, array $options = array());

    /**
     * Calls a (static) method on a xPDO Package class.
     *
     * @param $class
     * @param $method
     * @param array $args
     * @param bool $transient
     * @return mixed
     */
    public function call($class, $method, array $args = array(), $transient = false);

    /**
     * Creates a link to a MODX resource by its ID. This is primarily used by the
     * comResourceProduct class, for the view url.
     *
     * @param $id
     * @param string $context
     * @param string $args
     * @param int $scheme
     * @param array $options
     * @return string
     */
    public function makeResourceUrl($id, $context = '', $args = '', $scheme = -1, array $options = array());

    /**
     * Creates a link to a page in the Commerce admin area.
     *
     * @param string $action The action to load, e.g. dashboard, products or orders
     * @param array $parameters An optional array of additional parameters to pass along
     *
     * @return string
     */
    public function makeAdminUrl($action, $parameters = array());

    /**
     * Prepares the select array for xPDOQuery->select calls including the table alias and the likes.
     *
     * @param string $className
     * @param string $tableAlias
     * @param string $columnPrefix
     * @param array $columns
     * @param bool|false $exclude
     * @return array
     */
    public function getSelectColumns($className, $tableAlias = '', $columnPrefix = '', $columns = array(), $exclude = false);

    /**
     * Escapes a user-specific string so it is safe to provide to xPDO in unescaped variables (e.g. sortby)
     *
     * @param string $string
     * @return string
     */
    public function escape($string);

    /**
     * Processes the $content to process the standard MODX (or adapter-specific) parsing in twig-parsed templates.
     *
     * @param string $content
     * @return string
     */
    public function parseMODXTags($content);

    /**
     * Checks if the currently logged in user has the right permissions.
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission($permission);

    /**
     * @param string $query
     * @return false|\PDOStatement
     */
    public function query($query);

    public function getThumbnailUrl($url, array $options = array());
}
