![DesignOrbital Size Guide](.github/assets/banner-1544x500.png)

# DesignOrbital Size Guide

Size charts for WooCommerce, made in the block editor and shown on each product, on the page or in a popup, in centimeters and inches.

**[Download the plugin](https://github.com/designorbital/designorbital-size-guide/releases/latest/download/designorbital-size-guide.zip)**, then upload the zip under **Plugins → Add New Plugin → Upload Plugin**. Please use this link and not "Code → Download ZIP": only this zip has the right folder name.

DesignOrbital Size Guide helps customers pick the right size. Make a size chart in the block editor, choose the categories or products it is for, and add one **Size Guide** block to your product template. Every product then shows its own chart.

[Live Preview](https://demo.designorbital.com/woo-plugins/size-guide/) | [Documentation](https://designorbital.com/wordpress-doc/how-to-use-designorbital-size-guide/) | [Free Themes](https://designorbital.com/theme-price/free/) | [More Free Blocks](https://wordpress.org/plugins/designorbital-starter-blocks/) | [GitHub](https://github.com/designorbital/designorbital-size-guide)

* Size charts are made in the block editor: a size table, plus text, images or any other block.
* Four ready charts to start from: women, men, kids and shoes.
* Visitors switch between centimeters and inches. You type one unit, the other is worked out.
* A chart for whole categories, their subcategories, or single products.
* In a popup, on the page, or in a part that opens and closes.
* Four ready-made designs, or start blank and build your own.
* The popup works with the keyboard, screen readers and phones; wide tables scroll inside it.
* Uses your theme's fonts and colors.
* Scripts and styles load only on pages that use the blocks. No jQuery.

This plugin does not collect any data, set cookies, or connect to external services. A visitor's choice of centimeters or inches is kept in their own browser.

### Which chart shows

1. The chart chosen for the product itself.
2. Otherwise the chart of its category. The most specific category wins, and a subcategory without a chart uses the one of its parent.
3. Without a chart, nothing shows.

### The blocks

* **Size Guide** – Holds the design on your product page. **Choose** a ready-made one (text link, button, card or open and close), or **Start blank**. Use **Change design** in the toolbar to switch later.
* **Size Chart** – The place of the chart on the page, inside a Size Guide.
* **Size Table** – The table inside a chart, with rows, columns and the unit switch.

### About the ready sizes

The ready charts are a starting point. Women's and men's sizes follow the body measurements of the European standard EN 13402, kids' sizes go by height, and shoe sizes are worked out from the foot length. Every brand is cut differently, so please check them against your own products.

### More from DesignOrbital

[DesignOrbital](https://designorbital.com/) makes block themes, blocks and patterns for WordPress. See our [free block themes](https://designorbital.com/theme-price/free/) and [free blocks](https://wordpress.org/plugins/designorbital-starter-blocks/).

## Installation

1. Install and activate WooCommerce, then this plugin.
2. Go to **Products → Size charts**, add a chart, choose where it shows, and publish it.
3. In the Site Editor, open the **Single Product** template, add the **Size Guide** block and choose a design.

## Frequently Asked Questions

### I see no size guide on my product. Why?

The product has no chart. Open the chart under **Products → Size charts**, and choose the product or its category under "Where it shows". The chart must be published.

### Can I use it outside a product?

Yes. Add the Size Guide block to any page and choose the chart in its settings.

### How do I open the popup from my own button?

Any Button inside the Size Guide block opens the popup as long as it has no link.

### Can I type inches?

Yes. Choose the unit you type in the settings of the Size Table. Fractions such as 34 1/2 work too.

### Does it work with classic themes?

You can use the blocks wherever the block editor is available, such as pages. Product templates with blocks need a block theme.

## Screenshots

**The size chart of a product, in a popup.**

![The size chart of a product, in a popup.](.github/assets/screenshot-1.png)

**The four ready-made designs.**

![The four ready-made designs.](.github/assets/screenshot-2.png)

**A size chart in the block editor.**

![A size chart in the block editor.](.github/assets/screenshot-3.png)

**Choose the categories and products a chart is for.**

![Choose the categories and products a chart is for.](.github/assets/screenshot-4.png)

**Centimeters or inches, also on phones.**

![Centimeters or inches, also on phones.](.github/assets/screenshot-5.png)

## Source code

The full source code of this plugin is public: see [DesignOrbital Size Guide on GitHub](https://github.com/designorbital/designorbital-size-guide). The scripts and styles in the plugin's `build` folder are the minified version of it.

To build the plugin yourself:

1. Install [Node.js](https://nodejs.org/) 20 or later.
2. Download the source code from [GitHub](https://github.com/designorbital/designorbital-size-guide).
3. In its folder, run `npm install`, then `npm run build`.

The built files are written to the `build` folder.

### Help us improve it

Are you a developer? We would love your help to make this plugin better for everyone.

* Found a bug or have an idea? [Open an issue on GitHub](https://github.com/designorbital/designorbital-size-guide/issues).
* Want to fix or improve something? [Send a pull request](https://github.com/designorbital/designorbital-size-guide/pulls). For a bigger change, please open an issue first, so we can talk about it.

We read every issue and pull request, and the changes we accept go into the next version.

## Changelog

### 1.0.0
* First release.

## License

GPL-2.0-or-later
