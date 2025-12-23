<?php
/* Require our Commerce class */
require_once __DIR__ . '/model/commerce/commerce.class.php';
/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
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

/**
 * The main Commerce Manager Controller.
 * In this class, we define stuff we want on all of our controllers.
 */
abstract class CommerceManagerController extends modExtraManagerController
{
    /** @var Commerce $commerce */
    public $commerce = null;
    public $currentAction = 'dashboard';
    public $isTest = false;

    /**
     * Initializes the main manager controller. In this case we set up the
     * Commerce class and add the shared javascript on all controllers.
     */
    public function initialize()
    {
        // Instantiate the Commerce class in the controller
        $path = $this->modx->getOption('commerce.core_path', null, MODX_CORE_PATH . 'components/commerce/') . 'model/commerce/';
        $params = ['mode' => $this->modx->getOption('commerce.mode')];

        /** @var Commerce|null $commerce */
        $this->commerce = $this->modx->getService('commerce', 'Commerce', $path, $params);

        /*if (isset($_GET['_run_tests'])) {
            $this->loadFooter = false;
            $this->isTest = true;
            $this->addCss($this->commerce->config['assets_url'] . 'bower_components/qunit/qunit/qunit.css');
            $this->addJavascript($this->commerce->config['assets_url'] . 'bower_components/qunit/qunit/qunit.js');
            //$this->addJavascript($this->commerce->config['assets_url'].'tests/module_base.js');
        }*/

        $this->loadRichTextEditor();
    }

    /**
     * Defines the lexicon topics to load in our controller.
     * @return array
     */
    public function getLanguageTopics()
    {
        return array('commerce:default');
    }

    /**
     * We can use this to check if the user has permission to see this
     * controller. We'll apply this in the admin section.
     * @return bool
     */
    public function checkPermissions()
    {
        return $this->modx->context->checkPolicy('commerce');
    }

    /**
     * The name for the template file to load.
     * @return string
     */
    public function getTemplateFile()
    {
        if ($this->isTest) {
            return $this->commerce->config['templates_path'] . 'manager_testing.tpl';
        }
        return $this->commerce->config['templates_path'] . 'manager.tpl';
    }

    public function loadRichTextEditor()
    {
        $useEditor = $this->modx->getOption('use_editor');
        $whichEditor = $this->modx->getOption('which_editor');
        if ($useEditor && !empty($whichEditor)) {
            /* invoke OnRichTextEditorInit event */
            $onRichTextEditorInit = $this->modx->invokeEvent('OnRichTextEditorInit', array(
                'editor' => $whichEditor,
                'elements' => array(),
            ));
            if (is_array($onRichTextEditorInit)) {
                $onRichTextEditorInit = implode('', $onRichTextEditorInit);
            }
            $this->addHtml($onRichTextEditorInit);
        }
    }
}

/**
 * The Index Manager Controller is the default one that gets called when no
 * action is present. It's most commonly used to define the default controller
 * which then hands over processing to the other controller ("home").
 */
class IndexManagerController extends CommerceManagerController
{
    /**
     * Defines the name or path to the default controller to load.
     * @return string
     */
    public static function getDefaultController()
    {
        return 'index';
    }
}
