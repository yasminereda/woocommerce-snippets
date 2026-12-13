# WooCommerce Snippets

Small PHP snippets for WooCommerce stores, based on custom rules I've built for client stores where a plugin couldn't do the job.

| Snippet | What it does |
| --- | --- |
| [shipping-by-governorate.php](shipping-by-governorate.php) | Sets the Flat rate price from the customer's Egyptian governorate, with a default price for the rest. |
| [free-shipping-over-amount.php](free-shipping-over-amount.php) | Makes shipping free once the cart subtotal reaches a set amount (e.g. 1000 EGP). |
| [egypt-mobile-validation.php](egypt-mobile-validation.php) | Checks the billing phone at checkout and accepts only valid Egyptian mobile numbers (010, 011, 012, 015). |

## How to use

1. Copy the snippet into your child theme's `functions.php`, or into a code snippets plugin.
2. Change the values at the top of the function (prices, governorate codes, threshold, message).
3. Test the checkout on a staging copy before going live.

Governorates use WooCommerce state codes, for example `EGC` Cairo, `EGGZ` Giza, `EGALX` Alexandria.

## About me

I'm Yasmine Reda, a WordPress developer building corporate and e-commerce websites with WordPress, Elementor Pro and WooCommerce.
Case studies: [yasminereda.com/projects](https://yasminereda.com/projects/)
