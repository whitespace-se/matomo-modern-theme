<?php
/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\Modern;

use Piwik\AssetManager;
use Piwik\Container\StaticContainer;
use Piwik\Plugin\ThemeStyles;
use Piwik\Settings\FieldConfig;
use Piwik\Settings\Setting;

/**
 * Defines Settings for Modern.
 */
class SystemSettings extends \Piwik\Settings\Plugin\SystemSettings
{
    /** @var Setting */
    public $modernDefaultThemeMode;

    /** @var Setting */
    public $modernHeaderBackgroundColor;

    protected function init()
    {
        $this->modernDefaultThemeMode = $this->createModernDefaultThemeModeSetting();
        $this->modernHeaderBackgroundColor = $this->createModernHeaderBackgroundColorSetting();
    }

    private function createModernDefaultThemeModeSetting()
    {
        return $this->makeSetting(
            'modernDefaultThemeMode',
            ThemeStyles::AUTO_MODE,
            FieldConfig::TYPE_STRING,
            function (FieldConfig $field) {
                $field->title = 'Default appearance';
                $field->uiControl = FieldConfig::UI_CONTROL_RADIO;
                $field->description = 'Sets the default appearance only for users who have not yet chosen '
                    . 'their own Theme under Personal Settings → General Settings. Each user\'s own choice '
                    . 'always takes precedence. "Automatic" follows the operating system\'s light/dark preference.';
                $field->availableValues = array(
                    ThemeStyles::AUTO_MODE  => 'Automatic',
                    ThemeStyles::LIGHT_MODE => 'Light',
                    ThemeStyles::DARK_MODE  => 'Dark',
                );
            }
        );
    }

    private function createModernHeaderBackgroundColorSetting()
    {
        return $this->makeSetting('modernHeaderBackgroundColor', '', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
            $field->title = 'Header background color';
            $field->uiControl = FieldConfig::UI_CONTROL_TEXT;
            $field->description = 'Define custom header background color. HEX, rgb, rgba, hsl and hsla colors are allowed.';
            $field->validate = function ($value, $setting) {
                if ($value !== "") {
                    preg_match('/^(#(?:[0-9a-f]{2}){2,4}|#[0-9a-f]{3}|(?:rgba?|hsla?)\((?:\d+%?(?:deg|rad|grad|turn)?(?:,|\s)+){2,3}[\s\/]*[\d\.]+%?\))$/', $value, $match);
                    if (empty($match)) {
                        throw new \Exception("Value $value is invalid");
                    }
                }
            };
        });
    }

    /**
     * The header colour is written into the merged stylesheet (Modern.php
     * addStylesheets), which Matomo does not rebuild on a settings save.
     */
    public function save()
    {
        parent::save();
        StaticContainer::get('Matomo\Cache\Transient')->delete('cssCacheBusterId');
        AssetManager::getInstance()->removeMergedAssets('Modern');
    }
}
