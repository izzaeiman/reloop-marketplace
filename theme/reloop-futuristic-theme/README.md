# RELOOP Futuristic (WordPress + WooCommerce theme)

Buy Less. Experience More. A classic PHP theme in the RELOOP sage / teal / charcoal palette. No build step, no external fonts or scripts.

## Install
1. Install and activate **WooCommerce** (Plugins > Add New).
2. Appearance > Themes > Add New Theme > **Upload Theme** > choose `reloop-futuristic-theme.zip` > Install > **Activate**.
3. Appearance > **RELOOP Setup**:
   - "Create pages and menu" makes Home, How It Works, About, Contact and a main menu (only what is missing), and sets Home as the front page.
   - "Add demo products" (optional) adds 5 categories and 8 sample listings. "Remove demo products" deletes exactly those and nothing else.
4. Your existing products, orders and WooCommerce settings are not changed.

If you prefer to do it by hand: Settings > Reading > "A static page" > choose a page for the homepage. The theme's `front-page.php` is used automatically.

## Editing content (no code)
- Hero text, buttons, hero image, section headings, featured-listing count/source, footer email/phone/address: **Appearance > Customize > RELOOP theme**.
- Products, prices, photos, descriptions: **Products** as normal. Tick the star (Featured) on products you want shown first on the homepage.
- Category tile images: **Products > Categories > edit > Thumbnail**. Categories without an image get a neutral placeholder.
- Menus: Appearance > Menus (locations: Primary, Footer). Logo: Customize > Site Identity (the RELOOP logo is the default).
- Borrow, deposit, exchange, condition and location: in each product's **Product data > General** tab (section "RELOOP listing options").

## What is real, and what is not
- Cards, prices, sale prices, stock status, add-to-cart, cart and checkout all use WooCommerce.
- **Buy / Borrow / Exchange labels appear only when the product has that data** (a buy price, a borrow rate, the Exchange box ticked).
- **Borrow** is a simple, honest implementation: the customer picks dates, the cart line is priced rate x days, a "Refundable deposit" fee is added, and the dates are saved on the order. There is no availability calendar, no double-booking protection, no return tracking and no automatic deposit refund. Manage those manually or with a booking plugin.
- **Exchange** sends an email offer to the product's author (or the site admin). No negotiation system.
- Header search, menu, cart and account links work only as far as WordPress/WooCommerce provide them. There is no newsletter form (it would need an email service to work).
- For customers to list their own items, add a multi-vendor plugin such as Dokan or WCFM. Email delivery is more reliable with WP Mail SMTP. Pakistani wallets (JazzCash, Easypaisa) need a gateway plugin.
- Turn off borrow/exchange fields entirely: Customize > RELOOP theme > Marketplace features.

## Design notes
- Featured and shop grids use CSS Grid `repeat(auto-fill, minmax(min(100%,240px),1fr))`, so columns adapt to the space available (about 4 / 3 / 2 / 1). The theme dequeues WooCommerce's float-based layout stylesheets, which are what squeeze cards into narrow columns.
- Primary buttons use #3F6B61 (a darker shade of the brand teal #4F8075) so white text meets contrast guidelines; #4F8075 is used for accents.
- Respects `prefers-reduced-motion`; visible keyboard focus; skip link; semantic landmarks.

## Troubleshooting
- Cards look unstyled or narrow: clear any caching/minify plugin, and check no other plugin loads WooCommerce layout CSS.
- Menu empty: run RELOOP Setup, or assign a menu under Appearance > Menus > Manage Locations.
- Exchange/contact emails not arriving: install WP Mail SMTP and set Customize > RELOOP theme > Footer > contact email.
- Permalinks 404: Settings > Permalinks > Save.

## Tested / not tested
PHP syntax and JavaScript syntax checked on every file; layout checked in Chromium at 1440, 1024, 768 and 390 px using static markup. **Not run inside a live WordPress/WooCommerce install** (none was available), so test the cart, borrow flow and checkout on a staging site before launch.
