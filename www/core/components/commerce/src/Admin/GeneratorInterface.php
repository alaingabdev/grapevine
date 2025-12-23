<?php

namespace modmore\Commerce\Admin;

interface GeneratorInterface
{
    public function __construct(\Commerce $commerce);

    /**
     * @param string $key
     * @return false|Page
     */
    public function findPage($key);

    /**
     * @param string $key The key for the page, which is used when generate() is called.
     * @param string $class The class to use for the page, which must extend the base Page class
     * @return GeneratorInterface
     */
    public function addPage($key, $class);

    /**
     * @param string $pageKey
     * @param array $options
     * @return string
     */
    public function generate($pageKey, array $options = array());


    /**
     * Register a JavaScript file to be loaded in the dashboard.
     *
     * @param string $url
     * @return void
     */
    public function addJavaScript($url);

    /**
     * Register a CSS file to be loaded in the dashboard.
     *
     * @param string $url
     * @return void
     */
    public function addCSS($url);

    /**
     * Register a HTML fragment to be inserted into the head of the dashboard.
     *
     * @param string $fragment
     * @return void
     */
    public function addHTMLFragment($fragment);

    /**
     * @return array
     */
    public function collectJavaScript();

    /**
     * @return array
     */
    public function collectCSS();

    /**
     * @return array
     */
    public function collectHTMLFragments();
}
