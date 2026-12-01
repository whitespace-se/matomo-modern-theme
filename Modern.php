<?php
/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 *
 */

namespace Piwik\Plugins\Modern;

use Piwik\Container\StaticContainer;
use Piwik\Piwik;
use Piwik\Plugin;
use Piwik\Plugin\ThemeStyles;
use Piwik\Settings\Storage\UserScopedSettingsAccessManager;

/**
 * Modern is a thin layer over Matomo 5.11+'s design, on the same baseline as
 * Whitespace's ModernEssential theme. Matomo natively provides the white
 * header, flat bordered widgets, bordered controls and a per-user dark mode
 * (with the default logo auto-inverted in dark). Modern re-derives its own
 * identity on top of that: a calm blue brand instead of Matomo green, a
 * blue-grey page background and a system font stack. The design details in
 * stylesheets/ (card shadow, title rules, table headers, flat left menu,
 * login card) are shared with ModernEssential.
 */
class Modern extends Plugin
{
    public function registerEvents()
    {
        return [
            'AssetManager.addStylesheets'      => 'addStylesheets',
            'AssetManager.getJavaScriptFiles'  => 'getJavaScriptFiles',
            'Template.jsGlobalVariables'       => 'addDefaultThemeModeScript',
            'Theme.configureThemeVariables' => 'configureThemeVariables',
        ];
    }

    /**
     * topbar.js makes the top bar's "Menu" dropdown (templates/.../_topBar.twig)
     * an accessible disclosure widget: click or keyboard, aria-expanded, Escape.
     */
    public function getJavaScriptFiles(&$files)
    {
        $files[] = 'plugins/Modern/javascripts/topbar.js';
    }

    public function configureThemeVariables(ThemeStyles $vars)
    {
        // Modern's system font stack (applies to both modes).
        $vars->fontFamilyBase = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Cantarell, "Helvetica Neue", sans-serif';

        // Modern's single brand blue. $blue is the saturated fill (used behind
        // white/contrast text); $blueOnDark is the readable variant for text and
        // outlines on Matomo's dark surfaces.
        $blue = 'rgb(12, 81, 175)';
        $blueOnDark = 'rgb(88, 166, 255)';

        // The page behind the cards: Modern's blue-grey instead of Matomo's plain
        // grey. Dark mode keeps Matomo's native surface.
        $vars->colorBackgroundBase = ['rgb(245, 247, 249)', '#151819'];

        // Every Matomo 5.14 variable seeded with a brand-family accent (green,
        // periwinkle, teal, Matomo's blues) gets Modern blue instead. Semantic
        // colours (success, warning, danger) keep their meaning and are not touched.
        $vars->colorBrand = [$blue, $blue]; // a fill behind white text -> stays saturated in dark too
        $vars->colorLink = [$blue, $blueOnDark];
        $vars->colorFocusRing = [$blue, $blueOnDark];
        $vars->colorFocusRingAlternative = [$blue, $blueOnDark]; // top-menu hover label + focus outline
        $vars->colorMenuContrastTextActive = [$blue, 'rgb(255, 255, 255)'];
        // The top bar's links take the header text colour, which Matomo derives
        // from its lighter text; Modern's bar reads in the primary text colour.
        $vars->colorHeaderText = $vars->colorText;

        // Matomo 5.14 added brand-tinted surfaces, border and text (Marketplace
        // cards, category tabs, selected controls), teal by default: the same
        // tints of Modern blue here. Light: faint blue washes with the brand
        // itself readable on them. Dark: the readable brand on deep blue-grey
        // surfaces. colorNewBrand is the 5.x teal accent, gone in Matomo 6.
        // Guarded so that Matomo versions without a property do not get it
        // created dynamically.
        $tinted = [
            'colorNewBrand'                    => [$blue, $blueOnDark],
            'colorBackgroundBrandTinyContrast' => ['rgb(244, 247, 253)', 'rgb(21, 30, 48)'],
            'colorBackgroundBrandLowContrast'  => ['rgb(230, 238, 251)', 'rgb(24, 36, 58)'],
            'colorBorderBrand'                 => ['rgb(181, 203, 238)', 'rgb(47, 73, 118)'],
            'colorTextBrand'                   => [$blue, $blueOnDark],
        ];
        foreach ($tinted as $name => $value) {
            if (property_exists($vars, $name)) {
                $vars->$name = $value;
            }
        }
    }

    /**
     * Emits a tiny inline script (inside the <head> jsGlobalVariables <script>,
     * before the body paints) that applies the configured global default theme
     * mode ONLY for users who have NOT chosen their own Theme preference. A
     * native per-user choice always wins, because for those users the stored
     * per-user preference is a real value (not false) and we leave the
     * server-rendered data-theme-mode untouched. We never persist anything.
     */
    public function addDefaultThemeModeScript(&$out)
    {
        $login = Piwik::getCurrentUserLogin();
        if (empty($login)) {
            return;
        }

        // Matomo 5.x stores the per-user theme preference in the plugin_setting
        // table (UsersManager scope, key "themeMode") via the user-scoped
        // settings access manager — NOT in the legacy Option table. Reading the
        // backend directly with a `false` default lets us distinguish "never
        // chosen" (false) from an explicit choice, including an explicit "auto".
        try {
            $userChoice = StaticContainer::get(UserScopedSettingsAccessManager::class)
                ->get('UsersManager', $login, 'themeMode', false);
        } catch (\Throwable $e) {
            return; // Never break page rendering over a default-theme hint.
        }
        if ($userChoice !== false) {
            return; // Respect the native per-user preference.
        }

        $settings = new SystemSettings();
        $default = $settings->modernDefaultThemeMode->getValue();
        if (!in_array($default, [ThemeStyles::AUTO_MODE, ThemeStyles::LIGHT_MODE, ThemeStyles::DARK_MODE], true)) {
            return;
        }

        $out .= "document.documentElement.setAttribute('data-theme-mode', " . json_encode($default) . ");\n";
    }

    public function addStylesheets(&$mergedContent)
    {
        $settings = new SystemSettings();

        // Header background colour (system setting). The bar's own colours are
        // theme variables tuned for the default surface, so a custom colour also
        // sets the text, the active underline and the logo to whichever of dark
        // or white reads on it (by the colour's relative luminance). The dropdown
        // panel keeps its own surface and is left alone.
        $headerBackgroundColor = $settings->modernHeaderBackgroundColor->getValue();
        if ($headerBackgroundColor !== '') {
            $onDark = self::isDarkColor($headerBackgroundColor);
            $text = $onDark ? 'rgb(255, 255, 255)' : 'rgb(33, 33, 33)';
            $hover = $onDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(0, 0, 0, 0.07)';
            // Core inverts the logo in dark mode; force the one that reads here.
            $logo = $onDark ? 'brightness(0) invert(1)' : 'none';
            $mergedContent .= "
            body:not(#loginPage) nav {
                background-color: $headerBackgroundColor !important;
                box-shadow: none;
            }
            body:not(#loginPage) nav .brand-logo img {
                filter: $logo !important;
            }
            #root nav .modern-main-menu > li > a,
            #root nav .modern-secondary-menu > li > a,
            #root nav .modern-dropdown-trigger,
            #root nav .sidenav-trigger {
                color: $text !important;
            }
            #root nav .modern-main-menu > li.active > a {
                box-shadow: inset 0 -2px 0 $text;
            }
            #root nav .modern-main-menu > li > a:hover,
            #root nav .modern-dropdown-trigger:hover {
                background: $hover;
            }
            ";
        }
    }

    /**
     * Whether white text reads better than dark text on the colour (WCAG
     * relative luminance below 0.4). Accepts the setting's own formats: hex,
     * rgb()/rgba(), hsl()/hsla(). Anything unparsable counts as dark, since a
     * custom header colour is usually a saturated brand colour.
     */
    public static function isDarkColor(string $color): bool
    {
        $rgb = self::parseColor($color);
        if ($rgb === null) {
            return true;
        }
        $lin = array_map(static function ($c) {
            $c /= 255;
            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, $rgb);
        $luminance = 0.2126 * $lin[0] + 0.7152 * $lin[1] + 0.0722 * $lin[2];
        return $luminance < 0.4;
    }

    /** @return int[]|null [r, g, b] in 0–255 */
    private static function parseColor(string $color): ?array
    {
        $color = strtolower(trim($color));
        if (preg_match('/^#([0-9a-f]{3,8})$/', $color, $m)) {
            $hex = $m[1];
            if (strlen($hex) === 3 || strlen($hex) === 4) {
                $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
            }
            if (strlen($hex) !== 6 && strlen($hex) !== 8) {
                return null;
            }
            return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
        }
        if (preg_match('/^(rgba?|hsla?)\((.+)\)$/', $color, $m)) {
            $parts = preg_split('/[\s,\/]+/', trim($m[2]));
            if (count($parts) < 3) {
                return null;
            }
            $num = static function ($v) {
                return (float) rtrim($v, '%degradturn');
            };
            if ($m[1][0] === 'r') {
                return array_map(static function ($v) use ($num) {
                    return (int) round(substr($v, -1) === '%' ? $num($v) * 2.55 : $num($v));
                }, array_slice($parts, 0, 3));
            }
            $h = $num($parts[0]);
            $unit = preg_replace('/^[\d.\-]+/', '', $parts[0]);
            if ($unit === 'turn') {
                $h *= 360;
            } elseif ($unit === 'rad') {
                $h *= 180 / M_PI;
            } elseif ($unit === 'grad') {
                $h *= 0.9;
            }
            $h = fmod(fmod($h, 360) + 360, 360) / 360;
            $sat = min(1, $num($parts[1]) / 100);
            $l = min(1, $num($parts[2]) / 100);
            $q = $l < 0.5 ? $l * (1 + $sat) : $l + $sat - $l * $sat;
            $p = 2 * $l - $q;
            $channel = static function ($t) use ($p, $q) {
                $t = fmod($t + 1, 1);
                if ($t < 1 / 6) {
                    return $p + ($q - $p) * 6 * $t;
                }
                if ($t < 1 / 2) {
                    return $q;
                }
                if ($t < 2 / 3) {
                    return $p + ($q - $p) * (2 / 3 - $t) * 6;
                }
                return $p;
            };
            return [(int) round($channel($h + 1 / 3) * 255), (int) round($channel($h) * 255), (int) round($channel($h - 1 / 3) * 255)];
        }
        return null;
    }
}
