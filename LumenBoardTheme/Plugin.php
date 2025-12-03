<?php

namespace Kanboard\Plugin\LumenBoardTheme;

use Kanboard\Core\Plugin\Base;

class Plugin extends Base
{
    public function initialize()
    {
        $this->hook->on('template:layout:css', [
            'template' => 'plugins/LumenBoardTheme/Assets/css/theme.css',
        ]);

        $this->hook->on('template:layout:js', [
            'template' => 'plugins/LumenBoardTheme/Assets/js/theme.js',
        ]);
    }

    public function getPluginName()
    {
        return 'LumenBoardTheme';
    }

    public function getPluginDescription()
    {
        return 'A clean, modern light theme for Kanboard';
    }

    public function getPluginAuthor()
    {
        return 'nclsjld';
    }

    public function getPluginVersion()
    {
        return '1.0.0';
    }

    public function getCompatibleVersion()
    {
        return '>=1.2.0';
    }
    
    public function getPluginHomepage()
    {
        return "https://github.com/nclsjld/LumenBoardTheme";
    }
}
