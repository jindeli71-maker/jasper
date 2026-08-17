# ECMC (EC Store)

Campus event and membership shop. Browse products, add them to the cart, register, and check out.

- **Live:** [https://leekimteck.kolejsynergy.com/ECMC/public/index.php](https://leekimteck.kolejsynergy.com/ECMC/public/index.php)
- **GitHub:** [https://github.com/jindeli71-maker/ECMC](https://github.com/jindeli71-maker/ECMC)
- **Portfolio:** [https://leekimteck.kolejsynergy.com/](https://leekimteck.kolejsynergy.com/)
- **Profile:** [https://github.com/jindeli71-maker](https://github.com/jindeli71-maker)

## Screenshots

Captured from the live site on 17 August 2026.

### Storefront

#### Home

Landing page with hero banner and featured products.

![Home](docs/screenshots/01-home.png)

#### Shop

Product catalogue with categories, search, and pagination.

![Shop](docs/screenshots/02-shop.png)

#### Product detail

Single product view with stock, quantity, and Add to Cart.

![Product detail](docs/screenshots/07-product.png)

#### Attachment

PDF attachment viewer (shows a setup message if `assets/docs/attachment.pdf` is missing).

![Attachment](docs/screenshots/03-attachment.png)

#### Cart

Shopping cart with quantity, remove, and checkout.

![Cart](docs/screenshots/04-cart.png)

#### Checkout

Shipping details and place-order form (requires login and at least one cart item).

![Checkout](docs/screenshots/10-checkout.png)

#### Login

Sign-in form. Test accounts are listed on this page.

![Login](docs/screenshots/05-login.png)

#### Register

New customer account form.

![Register](docs/screenshots/06-register.png)

#### Home (logged in)

Same home page after login. Nav switches to Orders, Profile, and Logout.

![Home logged in](docs/screenshots/08-home-logged-in.png)

#### Profile and orders

Account details and order history. Order detail (`public/order_detail.php`) opens from an order in this list.

![Profile](docs/screenshots/09-profile.png)

### Admin panel

Admin pages require an administrator account.

#### Dashboard

![Admin dashboard](docs/screenshots/12-admin-dashboard.png)

#### Users

![Admin users](docs/screenshots/13-admin-users.png)

#### User detail

![Admin user view](docs/screenshots/20-admin-user-view.png)

#### Products

![Admin products](docs/screenshots/14-admin-products.png)

#### Add product

![Admin add product](docs/screenshots/15-admin-product-add.png)

#### Edit product

![Admin edit product](docs/screenshots/18-admin-product-edit.png)

#### Categories

![Admin categories](docs/screenshots/16-admin-categories.png)

#### Orders

![Admin orders](docs/screenshots/17-admin-orders.png)

Order detail (`admin/order_view.php`) opens from a row in this list when orders exist.

## What it does

- Guest browsing: Home, Shop, product pages, Attachment, Cart
- Accounts: Register, Login, Profile, order history
- Checkout after login
- Admin: dashboard, users, products, categories, orders

## Shop as a guest

1. Open the live URL.
2. Use **Home**, **Shop**, **Attachment**, and **Cart**.
3. Open a product and add it to the cart.
4. Register or log in before checkout.

## Create an account

1. Click **Register** and submit the form.
2. Click **Login** and sign in.
3. Complete checkout from **Cart**.

The login page lists demo accounts for testing.

## Local setup

See [QUICK_START.md](QUICK_START.md) and [INSTALL.md](INSTALL.md).

- Front: `http://localhost/ECMC/public/index.php`
- Admin: `http://localhost/ECMC/admin/dashboard.php`

## More docs

- [FEATURES.md](FEATURES.md) — feature checklist
- [PROJECT_STRUCTURE.md](PROJECT_STRUCTURE.md) — folders and files
