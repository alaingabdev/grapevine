<?php

/**
 * Commerce
 *
 * Copyright 2014-2016 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce-component
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */

require_once dirname(dirname(__FILE__)) . '/index.class.php';

/**
 * The name of the controller is based on the path (home) and the
 * namespace (commerce). This home controller is the main client view.
 */
class CommerceIndexManagerController extends CommerceManagerController
{
    protected $_title = false;
    /** @var  \modmore\Commerce\Admin\GeneratorInterface */
    protected $generator;

    /**
     * Defines the lexicon topics to load in our controller.
     * @return array
     */
    public function getLanguageTopics()
    {
        return array('commerce:default', 'commerce:frontend', 'commerce:messages', 'commerce:modules');
    }
    /**
     * Any specific processing we need on the Home controller.
     * In this case, we get all groups and all settings in the group.
     * @param array $scriptProperties
     */
    public function process(array $scriptProperties = array())
    {
        $this->generator = new \modmore\Commerce\Admin\Generator($this->commerce);
        $this->generator->collectPages();

        $action = array_key_exists('ca', $scriptProperties) ? $scriptProperties['ca'] : 'dashboard';
        $this->setPlaceholder('commerce_output', $this->generator->generate($action, $scriptProperties));

        if ($this->generator->generatedPage instanceof \modmore\Commerce\Admin\Page) {
            $this->title = $this->generator->generatedPage->getTitle();
        }
    }

    /**
     * The pagetitle to put in the <title> attribute.
     * @return null|string
     */
    public function getPageTitle()
    {
        return !empty($this->title) ? $this->modx->lexicon('commerce') . ' &raquo; ' . $this->title : $this->modx->lexicon('commerce');
    }

    /**
     * Register all the needed javascript files. Using this method, it will automagically
     * combine and compress them if enabled in system settings.
     */
    public function loadCustomCssJs()
    {
        $versionString = '?v=' . (string)$this->commerce->version;

        $html = $this->generator->collectHTMLFragments();
        foreach ($html as $fragment) {
            $this->addHtml($fragment);
        }

        $css = $this->generator->collectCSS();
        foreach ($css as $url) {
            $this->addCss($url . $versionString);
        }

        $js = $this->generator->collectJavaScript();
        foreach ($js as $url) {
            $this->addJavascript($url . $versionString);
        }
    }
}
