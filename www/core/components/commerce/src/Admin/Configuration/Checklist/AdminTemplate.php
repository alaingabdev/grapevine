<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class AdminTemplate extends Check
{
    protected $title = 'commerce.checklist.admin_template';

    public function isRequiredForLive(): bool
    {
        return false;
    }

    public function run()
    {
        $theme = $this->adapter->getOption('commerce.theme');

        if (empty($theme)) {
            return;
        }

        $paths = [];
        $themes = $this->adapter->getOption('commerce.theme', null, 'default');
        $themes = array_map('trim', explode(',', $themes));
        $themesPaths = $this->adapter->getOption('commerce.themes_path');
        $themesPaths = array_map('trim', explode(',', $themesPaths));
        $themesPaths[] = $this->commerce->config['templates_path'];

        foreach ($themes as $theme) {
            foreach ($themesPaths as $themesPath) {
                if ($theme === 'default' && $themesPath === $this->commerce->config['templates_path']) {
                    continue;
                }

                if (!empty($themesPath) && file_exists($themesPath . $theme . '/admin/')) {
                    $paths[] = $themesPath . $theme . '/';
                }
            }
        }

        if (count($paths) > 0) {
            $this->status = 'warning';

            $list = '<ul class="c ui bulleted list">';
            foreach ($paths as $path) {
                $path = str_replace([
                    MODX_CORE_PATH,
                    MODX_BASE_PATH
                ], [
                    basename(MODX_CORE_PATH) . '/',
                ], $path);
                $list .= '<li><code>' . $path . '</code></li>';
            }
            $list .= '</ul>';

            $this->message = $this->adapter->lexicon('commerce.checklist.admin_template.warning_msg', ['paths' => $list]);
        }
    }
}
