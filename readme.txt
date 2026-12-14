=== PS Boost Elements for UX Builder ===
Contributors: psuxbuilderaddons
Author URI: https://profiles.wordpress.org/psuxbuilderaddons/
Tags: flatsome, ux builder, page builder, elements, animation
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.8.72
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

16 free, responsive elements for Flatsome UX Builder — countdowns, tickers, marquees, info boxes and more, no code needed.

== Description ==

PS Boost Elements for UX Builder adds 16 free, responsive elements to UX Builder in the Flatsome theme. Build content, blog, WooCommerce, and animation sections without custom code.

Included free elements:

* Sale Countdown Badge
* Post Ticker
* News Widget
* Progress Bar
* Circle Counter
* Advanced Heading
* Dual Color Heading
* Marquee Animation (text ticker, image gallery, and vertical mode)
* Info Box
* Highlight Box
* Dual Button
* Ribbon
* Expandable Section
* Creative Link
* Row Separator
* Image Separator

= Premium version =

Need more? [PS UX Builder Addons Premium](https://uxbuilderaddons.com/) expands this plugin to 41 elements with 25 additional Premium elements, including:

* WooCommerce: Product Slider, Product Category Slider, Product Ajax Tabs, Flash Sale Deal, Coupon Showcase, Brand Showcase
* Content: Post Carousel, Post Grid Masonry, Post Magazine, Trending Posts, Post List, Post Tabs, Advanced Carousel, Advanced Tabs
* Design: Pricing Table, Flip Box, Interactive Banner, Before/After Image, Info Circle, Stat Counter, Chart, Timeline, Table
* Layout: Fullpage Sections, Modal Popup

Premium is a one-time payment with lifetime updates — no subscription. See live demos of every element at https://uxbuilderaddons.com/elements/

This plugin is an independent add-on for UX Builder in the Flatsome theme. It is not affiliated with, endorsed by, or sponsored by Flatsome or UX-themes.

== Frequently Asked Questions ==

= Does this plugin include Flatsome? =

No. Flatsome and UX Builder must already be installed and active.

= Is WooCommerce required? =

Only the Sale Countdown Badge uses WooCommerce. The other free elements do not require WooCommerce.

= Where can I get support? =

Visit https://uxbuilderaddons.com/ for documentation and support.

= Does the plugin send telemetry or contact an external license server? =

The WordPress.org version does not include telemetry, license validation, or a remote update client. Updates are delivered through WordPress.org.

= What is the difference between the free and Premium versions? =

This free version includes 16 fully functional elements. The Premium version at https://uxbuilderaddons.com/ includes all 41 elements (the 16 free ones plus 25 Premium elements) with a lifetime license and lifetime updates.

== Screenshots ==

1. Free elements managed from the PS Boost Elements for UX Builder settings screen.
2. Free elements available in the Flatsome UX Builder panel.
3. Responsive content built with PS Boost Elements for UX Builder elements.

== Changelog ==

= 1.8.72 =

* Added intrinsic width and height metadata to every UX Builder SVG icon so Info Box previews render at their intended size.
* Kept Newsletter notes inside the card body and normalized vertical spacing between heading, description, form, and consent note.
* Reserved a dedicated top row for Carousel top-corner arrows so long text cannot run underneath them; circular arrows remain round and disabled controls remain visible.

= 1.8.71 =

* Renamed the WordPress.org plugin to PS Boost Elements for UX Builder and prepared an independent, fully functional package without license or upgrade gates.
* Removed gated advanced animation presets, advanced hover controls, and Section Effects from the WordPress.org package; basic animation remains fully usable, and Marquee image/vertical modes remain available.
* Kept Product Ajax Tabs navigation horizontal-only on mobile.
* Sanitized literal HTML inside frontend container content while preserving nested shortcode output, and bounded the WooCommerce sale fallback scan to 500 products.

= 1.8.69 =

* Corrected the visual baseline of title-row multislider headings with a shared `-0.25em` glyph offset.
* Changed both inactive and active bar pagination indicators to square-cornered rectangles while preserving their dimensions and active colour.

= 1.8.68 =

* Fixed title-row multislider arrows so the arrow group is vertically centered with the heading in every slider element.
* Fixed bottom-position chevron arrows so hover scaling never applies the side-arrow vertical translation.
* Restored the accent colour for the active pagination bar while preserving the existing bar dimensions.

= 1.8.67 =

* Made active multislider pagination dots circular and equal in size to inactive dots.
* Vertically centered title-row multislider arrow groups against their headings.

= 1.8.66 =

* Fixed Coupon Showcase slider height measurement and removed the oversized blank area before pagination dots.
* Normalized Google Sheet edit/share links and Sheet IDs to CSV export URLs, rejected HTML responses, and showed a clear loading error instead of HTML rows.

= 1.8.65 =

* Fixed Marquee Animation image mode regression so saved image IDs render on the frontend while the native UX Builder gallery remains editable.
* Kept previous/next arrows visible but muted when disabled at slider boundaries.
* Fixed Coupon Showcase slider height to follow the tallest current slide without excess blank space or layout jumps.
* Equalized News Widget newsletter input and Follow button heights.
* Fixed initially open Expandable Section blocks so Hide collapses them correctly.
* Fixed Coupon Showcase slider height measurement and removed the oversized blank track area.
* Normalized Google Sheet edit/share links to CSV export URLs and showed a clear loading error instead of HTML rows.

= 1.8.64 =

* Made Marquee Animation fully free, including the native multi-select image gallery, vertical mode, and image controls.
* Added resilient On sale product querying, circular ‹/› table pagination, hardened round/square arrows, and mobile-only Coupon Showcase peek with equal-height cards.

= 1.8.63 =

* Fixed Marquee Animation image selection persistence with the native attachment selector and `images` shortcode attribute.
* Removed unconditional Marquee edge overlays and preserved directional masks only when edge fading is enabled.
* Added a scoped bottom-up scrim gradient for Product Slider Multi-row cards using the overlay style.

= 1.8.62 =

* Added responsive Brand Showcase columns for desktop, tablet, and mobile.
* Added DataTables-style sorting, compact pagination, entry information, and page-length controls to Table Addon.
* Fixed Marquee gallery persistence and vertical fade-edge masking.
* Compactened Coupon Showcase ticket cards while preserving per-coupon colours and expired states.

= 1.8.61 =

* Added native multi-select category picking to Product Ajax Tabs while preserving the legacy behavior when no categories are selected.
* Added configurable sides/title/bottom arrows to the shared multislider shell.
* Redesigned Coupon Showcase tickets with per-coupon accent colours and optional peek mode.
* Fixed Table default cell spacing and circular pagination buttons.

= 1.8.60 =

* Fixed the first card of the shared multi-row slider being clipped on the left when the element is nested inside a Flatsome section, row, or column.
* Redesigned the Brand Showcase UX Builder SVG thumbnail with a brand-tag mark and monogram treatment.

= 1.8.59 =

* Merged Content Ticker into the Free text mode of Marquee Animation while keeping `ps_uxb_ticker` and `ps_uxb_content_ticker` as backwards-compatible frontend aliases.
* Added Premium-only Coupon Showcase and Brand Showcase.
* Added Table Style controls and Flatsome-aligned Product Ajax Tabs styling.

= 1.8.58 =

* Fixed the first native product card's text being clipped by a few pixels inside multi-row sliders.

= 1.8.57 =

* Fixed the first product card's text being clipped at the left edge inside multi-row product and category sliders.
* Isolated native Flatsome product rows from slider spacing and navigation classes when rendered inside the add-on multi-row track.

= 1.8.56 =

* Fixed Product Ajax Tabs special tab IDs being converted into category IDs by the AJAX request parser.
* Fixed native product/category sliders nesting a second Flickity slider inside the multi-row slider.
* Fixed literal `<br />` values leaking into Table CSV cells and Marquee text items after textarea formatting.

= 1.8.55 =

* Added five dedicated, style-matched SVG thumbnails for the new Product Ajax Tabs, Product Category Slider, Product Slider Rows, Marquee, and Table elements.

= 1.8.54 =

* Before After Slider hides the label for the fully covered image when the handle reaches either edge.

= 1.8.53 =

* Fullpage Sections slides now use Flatsome's native Section builder canvas, allowing rows, columns, and other UX Builder elements inside each slide.

= 1.8.52 =

* Added five new Flatsome-based UX Builder elements: Product Ajax Tabs, multi-row Product Category Slider, multi-row Product Slider, Marquee Animation, and Table Addon.

* Refined Post Category Tabs alignment so the heading and tab labels share one baseline with a cleaner active underline.

= 1.8.50 =

* Moved Flash Sale Deal's Product source and Layout controls above Number of products for a clearer Builder workflow.

= 1.8.49 =

* Preserved native UX Builder postSelect product fields through the plugin compatibility layer instead of downgrading them to text fields.
* Added regression coverage for single-product and multi-product postSelect configuration.

= 1.8.48 =

* Replaced the custom Product Picker with Flatsome UX Builder's native postSelect product field for single and multi-product selection.
* Removed the custom picker assets, class, AJAX actions, and manual-ID fallback UI.

= 1.8.47 =

* Hardened the UX Builder Product Picker against Angular input replacement, script reloads, and orphaned wrapper duplication.
* Split Sale Countdown Badge into a single-product element and kept multi-product grid/slider/featured layouts in Flash Sale Deal.

= 1.8.46 =

* Fixed Advanced Heading highlight and underline-draw effects so each marker and underline follows the inline text line, including wrapped headings.
* Cleaned Product Picker prices so chips and search results show readable currency text without HTML entities or screen-reader markup.

= 1.8.45 =

* Fixed UX Builder Product Picker initialization so Angular-bound inputs stay in place and the manual ID fallback remains available.
* Fixed Advanced Heading highlight and underline-draw effects so the marker and underline follow the real title width without competing CSS rules.
* Preserved nested fancy/gradient markup during text effects and kept the empty Advanced Heading fancy-text default.

= 1.8.44 =

* Refined Advanced Heading highlight and underline-draw effects with a clearer marker stroke and tighter underline animation.

= 1.8.43 =

* Aligned UX Builder animation and Section Effects group headings to the left, matching the native builder panel.

= 1.8.42 =

* Replaced localized Vietnam/VND demo defaults with neutral Lorem Ipsum and generic currency examples.

= 1.8.41 =

* Kept the animation controls and Section Effects available in the independent WordPress.org package.

= 1.8.39 =

* Kept native UX Builder background effects outside the plugin's Free feature set.

= 1.8.38 =

* Improved the core animation engine and scroll-trigger reliability.

= 1.8.37 =

* Prepared a WordPress.org build with 16 fully functional free elements, no license client, no alternate updater, no Premium placeholder shells, and no Chart.js CDN dependency.
* Fixed the extended icon library CSS specificity so locally bundled icons render on the front end alongside Flatsome.
