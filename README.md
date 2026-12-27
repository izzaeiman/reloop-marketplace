# RELOOP – Buy Less. Experience More.

**RELOOP is an online marketplace for university students in Islamabad and Rawalpindi where you can buy, borrow or exchange the things you only need for a while** – a DSLR for one event, an Arduino kit for one semester, a kettle and desk lamp for a year in the hostel – instead of buying everything new.

This repository holds the custom WordPress theme I built for the RELOOP store, **RELOOP Futuristic**, plus screenshots of the live site. It was built as the lab terminal project for **CSC417 E-Commerce & Digital Marketing** at COMSATS University Islamabad.

🔗 **Live store:** https://reloopstore.wpcomstaging.com

![RELOOP homepage](screenshots/home-hero.jpg)

---

## What RELOOP is

Students often pay full price for items they use once. Renting today means cash deposits at shops across town, classifieds with no quality checks, and no delivery. RELOOP puts three options on every product page:

| Option | How it works |
|---|---|
| **Buy** | Pay the listed price and keep it. |
| **Borrow** | Pay a daily rate (from Rs 99/day) plus a refundable deposit that comes back when the item is returned in the same condition. |
| **Exchange** | Offer something you own in trade. |

Orders are delivered in Islamabad and Rawalpindi (Rs 250, free over Rs 15,000) or picked up on campus, and paid by cash on delivery or bank transfer.

### Business model

- **Domain:** B2C today (RELOOP sells and rents its own checked catalogue), moving to **C2C** (students list their own items for others to borrow or buy). Part of the sharing / circular economy.
- **Target market:** students aged 18–25 in Islamabad and Rawalpindi.
- **Strategy:** cost focus on one niche – the lowest cost of access for students, with trust built in through deposits, item checks and a returns policy.
- **Competitors:** OLX (classifieds, no renting or delivery), Daraz (new goods only), local rental shops (offline, large cash deposits) and Facebook/campus groups (no guarantees).

---

## The store

- **54 products** across 7 categories (Cameras & Media, Events, Hostel, Lifestyle, Professional, Project Equipment, Technology) and 32 sub-categories
- Every product has a **SKU** (category prefix + number, e.g. `CAM-001`, `PRJ-004`), **5 photos**, stock status and a **Specifications** tab with buy price, borrow rate, deposit, condition and pickup location
- Homepage with category cards and item counts, featured listings, a sale banner and product search
- Shop page with breadcrumb, sorting and sidebar filters (access type, price, condition)
- Cart with coupon support (`WELCOME10` – 10% off the first order) and Islamabad/Rawalpindi delivery
- Contact page with a form, store information, map and an on-site chatbot

| Homepage categories | Sale banner |
|---|---|
| ![Categories](screenshots/home-categories.jpg) | ![Sale](screenshots/home-sale.jpg) |

| Shop page | Product page |
|---|---|
| ![Shop](screenshots/shop.jpg) | ![Product](screenshots/product.jpg) |

| Specifications tab | Cart with coupon |
|---|---|
| ![Specs](screenshots/product-specs.jpg) | ![Cart](screenshots/cart.jpg) |

---

## The theme: RELOOP Futuristic

A classic PHP WordPress theme (no build step) with WooCommerce support, in RELOOP's sage, teal and charcoal palette.

```
theme/reloop-futuristic-theme/
├── style.css              Theme header
├── functions.php          Setup, assets, includes
├── front-page.php         Homepage: hero, categories with counts, featured, sale banner, how it works
├── header.php / footer.php
├── page.php, single.php, archive.php, index.php, 404.php, searchform.php, comments.php
├── woocommerce.php        Wrapper for WooCommerce shop, category, search and product pages
├── woocommerce/
│   └── content-product.php  Product cards with Buy / Borrow / Exchange badges
├── inc/
│   ├── marketplace.php    Borrow rate, deposit, exchange, condition and location fields
│   ├── customizer.php     Hero, featured listings, footer contact and marketplace options
│   ├── forms.php          Exchange-offer and contact forms (emails via wp_mail)
│   ├── template-tags.php  Helpers and icons
│   └── admin-tools.php    Appearance › RELOOP Setup: creates missing pages and the menu
└── assets/
    ├── css/main.css
    ├── js/main.js
    └── img/logo.png
```

### Install

1. Install and activate **WooCommerce**.
2. Zip the `reloop-futuristic-theme` folder.
3. In WordPress go to **Appearance › Themes › Add New › Upload Theme**, upload the zip and activate it.
4. Set your contact details and homepage text under **Appearance › Customize**.

Requires WordPress 6.0+, PHP 7.4+ and WooCommerce 7.0+.

### Plugins used on the live store

WooCommerce, Yoast SEO, Site Kit by Google, Jetpack, MailPoet, Contact Form 7, YITH Wishlist / Quick View / Compare, Product Filter for WooCommerce, FiboSearch, Customer Reviews for WooCommerce, Custom Product Tabs, WPBot, Smush, UpdraftPlus and others. These are not included in this repository.

---

## What is not in this repository

To keep the site secure and private, this repository contains **only the theme code and screenshots**. It does not include `wp-config.php`, database exports, site backups, uploaded media or any customer and order data.

## Author

**Izza Eiman** (FA23-BCS-147), BS Computer Science, COMSATS University Islamabad

## License

The theme is released under the GNU General Public License v2 or later, like WordPress itself.
