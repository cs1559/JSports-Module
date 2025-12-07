<?php
defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerAdapter;

/**
 * Installation script for mod_helloworld
 */
class Mod_HelloworldInstallerScript
{
    /**
     * Called on installation
     *
     * @param  InstallerAdapter  $adapter
     * @return void
     */
    public function install(InstallerAdapter $adapter)
    {
        echo '<p>mod_helloworld installed successfully.</p>';
    }

    /**
     * Called on uninstallation
     *
     * @param  InstallerAdapter  $adapter
     * @return void
     */
    public function uninstall(InstallerAdapter $adapter)
    {
        echo '<p>mod_helloworld removed.</p>';
    }

    /**
     * Called on update
     *
     * @param  InstallerAdapter  $adapter
     * @return void
     */
    public function update(InstallerAdapter $adapter)
    {
        echo '<p>mod_helloworld updated.</p>';
    }

    /**
     * Called before any install/update/uninstall method
     *
     * @param  string            $type     install | update | discover_install
     * @param  InstallerAdapter  $adapter
     * @return void
     */
    public function preflight($type, InstallerAdapter $adapter)
    {
        // Example: version checks, environment validation, etc.
        // echo '<p>Preflight: ' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . '</p>';
    }

    /**
     * Called after any install/update/uninstall method
     *
     * @param  string            $type
     * @param  InstallerAdapter  $adapter
     * @return void
     */
    public function postflight($type, InstallerAdapter $adapter)
    {
        // echo '<p>Postflight: ' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
