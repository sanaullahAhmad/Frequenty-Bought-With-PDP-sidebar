# Frequently Bought Together Module

**Vendor**: Sanaullah
**Module**: FrequentlyBought

## Overview
The `Sanaullah_FrequentlyBought` module enhances the product detail page by adding a "Frequently Bought Together" section. This feature encourages cross-selling by allowing customers to easily view and purchase related products in a single transaction.

## Features

### 🛍️ Smart Product Display
- **Flexible Sources**: Configure the module to display products from Cross-sell, Upsell, or Related product links.
- **Configurable Limit**: Set a maximum number of products to display to keep the page clean.

### 🛒 Enhanced Shopping Experience
- **Bulk Add to Cart**: Customers can select multiple products via checkboxes and add them all to the cart with one click.
- **AJAX Powered**: Products are added to the cart without reloading the page, providing a seamless user experience.
- **Dynamic Calculations**:
  - **Total Price**: Updates in real-time as products are selected/deselected.
  - **Savings Display**: Shows the total amount saved if special prices are available.
- **Visual Feedback**: Product images fade out when deselected, helping users focus on their active choices.

### ⚙️ Admin Configuration
Manage settings under **Stores > Configuration > Catalog > Frequently Bought With**.

- **Section Title**: Customize the heading text (e.g., "Complete the routine", "Frequently Bought Together").
- **Product Types**: Select which product links to use (Cross-sell, Upsell, Related). You can select multiple types.
- **Maximum Products**: Define the limit for how many items to show.
- **Checkboxes Checked On Page Load**: Choose whether items are pre-selected by default.

## Installation & Usage

1.  **Install**: Ensure the module files are in `app/code/Sanaullah/FrequentlyBought`.
2.  **Enable**: Run `bin/magento module:enable Sanaullah_FrequentlyBought`.
3.  **Upgrade**: Run `bin/magento setup:upgrade`.
4.  **Compile**: Run `bin/magento setup:di:compile` (if in production mode).
5.  **Deploy**: Run `bin/magento setup:static-content:deploy` (if in production mode).

## Technical Details
- **Block**: `\Sanaullah\FrequentlyBought\Block\ProductList` handles the logic for retrieving configured product collections.
- **Controller**: `\Sanaullah\FrequentlyBought\Controller\Cart\Add` handles the JSON POST request to add multiple products to the cart.
- **Frontend**: Uses vanilla JavaScript for dynamic price updates and interaction handling.
