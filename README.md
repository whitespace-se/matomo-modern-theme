# Modern

## Description

Modern is a refined, minimal layer over modern Matomo, built on the same baseline as the
[ModernEssential](https://github.com/whitespace-se/matomo-modernv2-theme) theme Whitespace uses
in its own Matomo product. Matomo 5.11+ already provides the white header, flat widgets, bordered
controls and per-user dark mode; Modern adds the details that make the interface calmer:

- A calm **blue** brand colour (`rgb(12, 81, 175)`) in place of Matomo's green, everywhere an
  accent appears: links, the active menu item, buttons, focus rings, the tinted surfaces.
- A calmer **top bar**: the logo on the left, **All websites** and **Analytics** in the middle,
  and everything else (Tag Manager, Administration, Help, Sign out, other plugins) under a
  keyboard-friendly **Menu** dropdown on the right.
- A **blue-grey page** behind white cards with a **soft shadow** instead of a border.
- **Ruled report titles**, **tinted uppercase table headers**, and a **flat left menu** without
  the chip behind the active item.
- The **login** on a card, centred under the logo, on the same page background.
- An inset **keyboard focus ring** in Modern blue on the focused element itself.
- A **system font stack** (`-apple-system`, Segoe UI, Roboto, …) for native-feeling typography.

It also provides a global default for Matomo's native per-user dark mode, and an option to change
the background of the page header.

Modern is maintained by usability and accessibility specialists at the [Whitespace agency](https://whitespace.se).

## Dark mode

![Dark mode](https://github.com/whitespace-se/matomo-modern-theme/blob/main/screenshots/2_dark_mode.png?raw=true)

From version 5.1.0 Modern uses **Matomo's native per-user dark-mode toggle** (requires Matomo 5.11+;
verified on Matomo 5.14.1).
Each user picks their own appearance under **Personal Settings → General Settings → Theme**
(_Light_, _Dark_ or _Automatic_, where _Automatic_ follows the operating system preference). Modern
keeps its blue brand identity in both light and dark; all other dark-mode surfaces, borders and the
auto-inverted logo are provided by Matomo natively.

### Default appearance for new users

The **Default appearance** setting (Administration → System → General Settings) controls the
appearance only for users who have **not yet chosen** their own Theme preference. As soon as a user
sets their own Theme, that choice always wins. The default value is _Automatic_.

## Custom header background colour

![Custom background colour](https://github.com/whitespace-se/matomo-modern-theme/blob/main/screenshots/3_custom_background_color.png?raw=true)

We added this configuraton as an option from version 1.1.0.

Fill in a colour code. HEX, rgb, rgba, hsl and hsla colours are allowed. The bar's text,
active underline and logo switch to white on a dark colour and to dark on a light one.

This can be particularly useful for dev/staging environments where you want to clearly signal that it's not the production environment.

## Options

![Modern options](https://github.com/whitespace-se/matomo-modern-theme/blob/main/screenshots/4_options.png?raw=true)

Edit the options from Administration > System > General Settings

## Config

Configuration can be overriden in `config.ini.php`

```php
[Modern]
modernDefaultThemeMode = "auto"
modernHeaderBackgroundColor = "#ff5100"
```

### Default appearance

`modernDefaultThemeMode` sets the appearance only for users who have not chosen their own Theme
preference (their own choice always wins):

- `modernDefaultThemeMode = "auto"` - Follow the operating system's light/dark preference (default)
- `modernDefaultThemeMode = "light"` - Default to **Light**
- `modernDefaultThemeMode = "dark"` - Default to **Dark**

### Header background color

Fill in a colour code as a string. HEX, rgb, rgba, hsl and hsla colours are allowed.

```php
modernHeaderBackgroundColor = "#ff5100"
```

## Whitespace & Matomo

We provide support for configuration, operation, and web analytics using Matomo. Our customer portfolio includes over 30 public sector organizations, such as the [Swedish Tax Agency](https://skatteverket.se/), [Swedish National Archives](https://riksarkivet.se/), [Uppsala Municipality](https://www.uppsala.se/), [Trelleborg Municipality](https://www.trelleborg.se/), [Eslöv Municipality](https://eslov.se/), [Swedish Social Insurance Agency](https://www.forsakringskassan.se/), [Statistics Sweden](https://scb.se/), and [Umeå University](https://www.umu.se).

Learn more about [Whitespace & Matomo](https://whitespace.se/matomo/).
