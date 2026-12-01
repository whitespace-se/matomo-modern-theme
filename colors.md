# Colors

As of v5.1.0 Modern is a thin layer over Matomo's native design. Its colours are
set in PHP (`Modern.php#configureThemeVariables`) on top of Matomo's `ThemeStyles`
variables; the stylesheets only use the resulting `--theme-color-*` variables,
plus the tints listed last.

| What | Light | Dark |
|---|---|---|
| Brand, link, focus ring, active menu item, brand text | `rgb(12, 81, 175)` | `rgb(88, 166, 255)` (brand fill stays `rgb(12, 81, 175)`) |
| Page background behind the cards | `rgb(245, 247, 249)` | Matomo's `#151819` |
| Brand-tinted surfaces (Matomo 5.14) | `rgb(244, 247, 253)`, `rgb(230, 238, 251)` | `rgb(21, 30, 48)`, `rgb(24, 36, 58)` |
| Brand-tinted border (Matomo 5.14) | `rgb(181, 203, 238)` | `rgb(47, 73, 118)` |

Everything else (text, surfaces, borders, the auto-inverted logo) is Matomo's own
in both modes. Two literals live in the stylesheets because Matomo has no variable
for them: the table header tint `rgb(241, 244, 248)` (`_tables.less`, light only)
and the card shadow `rgba(65, 69, 73, 0.053)` (`_cards.less`, `_widgets.less`).
