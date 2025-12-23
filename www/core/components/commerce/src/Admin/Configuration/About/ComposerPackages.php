<?php

namespace modmore\Commerce\Admin\Configuration\About;

use modmore\Commerce\Admin\Widgets\Widget;

class ComposerPackages extends Widget
{
    public function generate(array $options = [])
    {
        $composerLockFile = $this->getOption('lockFile', $this->commerce->config['core_path'] . 'composer.lock');
        if (!file_exists($composerLockFile) || !is_readable($composerLockFile)) {
            return 'Could not open lock file';
        }

        $data = file_get_contents($composerLockFile);
        $data = json_decode($data, true);
        if (!is_array($data) || !array_key_exists('packages', $data)) {
            return 'Lock file invalid.';
        }

        $packages = [];
        foreach ($data['packages'] as $package) {
            if (!array_key_exists('license', $package)) {
                $package['license'] = ['No license set'];
            }
            $package['license'] = implode(', ', $package['license']);
            $package['link'] = isset($package['homepage']) ? $package['homepage'] : '';

            $packages[] = $package;
        }

        return $this->commerce->view()->render('admin/configuration/packages.twig', [
            'packages' => $packages,
            'heading' => $this->getOption('heading', $this->adapter->lexicon('commerce.about.open_source_libraries')),
            'introduction' => $this->getOption('introduction', $this->adapter->lexicon('commerce.about.open_source_libraries.intro')),
        ]);
    }
}
