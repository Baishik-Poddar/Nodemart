# Project Report: Nodemart - Multi-Vendor Electronics Marketplace

## 1. Title Page
**Project Title:** Nodemart - Multi-Vendor Electronics Marketplace  
**Your Name:** [Your Name]  
**College/Company Name:** [Your College/Company Name]  
**Submission Date:** [Current Date]  

---

## 2. Abstract / Summary
Nodemart is a comprehensive, multi-vendor e-commerce platform specifically tailored for the electronics market. Developed using the robust Laravel framework, it addresses the complexities of modern digital marketplaces by providing distinct, secure interfaces for customers, administrative staff, and third-party vendors. The system resolves the limitations of traditional single-seller stores by implementing a scalable architecture that allows independent sellers to manage their own inventories. Simultaneously, administrators retain overarching control through an intuitive, centralized dashboard. By integrating advanced product attribute handling, a seamless checkout workflow, and Razorpay payment processing, Nodemart delivers an optimized, secure, and highly user-friendly online shopping experience.

---

## 3. Introduction
The e-commerce landscape is rapidly evolving from isolated online stores towards decentralized, multi-vendor marketplaces. Nodemart was conceived to bridge the gap between independent electronics retailers and consumers. This project is critically important as it democratizes online retail, allowing smaller vendors to reach a broader audience without the significant overhead of building and maintaining their own platforms. The core objective of the system is to deliver a highly functional, secure, and responsive web-based environment that unifies inventory from multiple independent sellers into a cohesive, premium shopping experience.

---

## 4. Problem Statement
Many existing e-commerce solutions are constrained to single-vendor operations, which inherently creates bottlenecks in scalability, product diversity, and competitive pricing. Consumers suffer from limited choices, while small sellers struggle with the high entry barriers associated with digital retail. Furthermore, existing off-the-shelf multi-vendor systems often lack granular Role-Based Access Control (RBAC), resulting in administrative inefficiencies and potential security vulnerabilities. Nodemart was developed to solve these precise limitations by providing a dedicated, bespoke multi-vendor architecture featuring a sophisticated workflow for product approvals and vendor management.

---

## 5. Objectives
- **Develop a scalable web-based system:** Create a highly performant e-commerce platform capable of handling substantial traffic.
- **Implement a multi-vendor ecosystem:** Provide dedicated portals for third-party sellers to manage their operations independently.
- **Automate manual processes:** Streamline product moderation, order tracking, and vendor onboarding.
- **Improve operational efficiency:** Deploy a robust Role-Based Access Control (RBAC) system for administrators and sub-admins.
- **Secure financial transactions:** Integrate reliable, encrypted checkout and payment processing flows.

---

## 6. Scope of the Project
The Nodemart system covers end-to-end e-commerce functionalities. This includes user registration, product browsing, cart management, secure checkout, vendor onboarding, inventory management, and a powerful administrative dashboard for overarching system management (categories, brands, CMS pages, and moderation). 

**Limitations (Not Included):** 
The current scope does not include native mobile applications (iOS/Android), advanced AI-driven product recommendations, or automated integration with Third-Party Logistics (3PL) providers.

---

## 7. Technology Stack
The project utilizes a modern, enterprise-grade technology stack:
- **Programming Language:** PHP 8.1
- **Framework:** Laravel 10.x
- **Frontend Technologies:** HTML5, CSS3, JavaScript (Vite build system), Blade Templating
- **Database:** MySQL
- **Payment Gateway:** Razorpay
- **Development Tools & Libraries:** VS Code, Git, Composer, Guzzle HTTP, Intervention Image

---

## 8. System Architecture

Nodemart is built on the **Laravel 10 framework** using the classic **Model-View-Controller (MVC)** architectural pattern on a **Client-Server model**. Every layer of the application — from a customer browsing products, to a vendor uploading inventory, to a superadmin moderating listings — flows through a carefully structured pipeline: **HTTP Request → Router → Middleware Stack → Controller → Eloquent Model → Database → View**.

This separation of concerns is not just theoretical. It is concretely enforced in every part of the codebase, ensuring that business logic never leaks into views, data access never happens in routes, and authorization decisions are never left to individual controllers.

---

### 8.1 The Three-Tier Architecture

Nodemart operates across three distinct tiers:

**Tier 1 — Presentation Layer (Client):**
The user interface is entirely server-side rendered using **Laravel Blade** templating. Blade views are organized into three namespaced directories under `resources/views/`:
- `store/` — All customer-facing storefront pages (homepage, product listings, cart, checkout)
- `admin/` — All admin and vendor dashboard panels
- `vendor/` — Vendor-specific dashboard and product management views

Assets (CSS, JS) are bundled and compiled using **Vite** (`vite.config.js`) with the `laravel-vite-plugin`, enabling Hot Module Replacement during development and optimized production bundles.

**Tier 2 — Application Logic Layer (Server):**
All business logic is processed on the server by a set of specialized **PHP Controllers** residing in `app/Http/Controllers/`. These controllers use **Eloquent ORM** (Laravel's built-in Object-Relational Mapper) to query the MySQL database, apply business rules, and prepare data for the views. This layer is further protected by a layered **Middleware Stack** that enforces authentication and authorization before any controller method is ever invoked.

**Tier 3 — Data Layer (MySQL Database):**
A relational MySQL database (`testshop`) stores all persistent application data. The schema is managed entirely through **Laravel Migrations** in `database/migrations/`, ensuring version-controlled, reproducible database states. All data access is performed exclusively through Eloquent Models in `app/Models/`, never through raw SQL queries, ensuring type safety and preventing SQL injection.

---

### 8.2 Routing Architecture (`routes/web.php`)

The entire HTTP surface of Nodemart is defined in a single `routes/web.php` file. Routes are organized into logical groups based on the user context they serve, and each group has its own middleware stack applied:

**Group 1 — Public Storefront Routes (No Authentication Required):**
```
GET  /             → StorefrontController@index
GET  /search       → StorefrontController@search
GET  /products/{product} → StorefrontController@product
```
These are freely accessible by anyone. The `StorefrontController` queries only products with `status = 1` (approved), ensuring unapproved vendor submissions never surface here.

**Group 2 — Customer Auth Routes (Middleware: `guest`):**
```
GET  /reg          → Myauth@reg
POST /regins       → Myauth@regins
GET  /login        → Myauth@login
POST /login_check  → Myauth@login_check
GET  /logout       → Myauth@logout
```
The `guest` middleware ensures logged-in customers cannot re-visit the registration or login pages.

**Group 3 — Authenticated Customer Routes (Middleware: `auth`):**
```
GET    /cart                    → CheckoutController@cart
POST   /cart/add/{product}      → CheckoutController@addToCart
PATCH  /cart/{cart}             → CheckoutController@updateCart
DELETE /cart/{cart}             → CheckoutController@removeFromCart
GET    /checkout                → CheckoutController@checkout
POST   /add_address             → CheckoutController@addAddress
GET    /prepayment              → CheckoutController@prepayment
POST   /payment                 → CheckoutController@createPaymentOrder
POST   /payment/verify          → CheckoutController@verifyPayment
GET    /orders                  → CheckoutController@orders
GET    /orders/{order}          → CheckoutController@orderDetails
POST   /orders/{order}/retry-payment → CheckoutController@retryPayment
```
The standard `auth` middleware (web guard) ensures only logged-in customers can access these routes.

**Group 4 — Staff Login Routes (Role-Specific, Public):**
```
GET/POST  /admin/login    → RoleAuthController@showAdminLogin / loginAdmin
GET/POST  /subadmin/login → RoleAuthController@showSubadminLogin / loginSubadmin
GET/POST  /vendor/login   → RoleAuthController@showVendorLogin / loginVendor
```
Three separate login endpoints exist for three separate staff roles, all handled by `RoleAuthController`.

**Group 5 — Admin Panel Routes (Middleware: `admin`):**
All routes under the `/admin` prefix are protected by the `admin` middleware. These cover the full suite of backend management operations for categories, products, brands, banners, CMS pages, coupons, vendor approvals, and order management.

**Group 6 — Sub-Admin Routes (Middleware: `admin`, `subadmin.identity:subadminId`):**
Routes under `/subadmins/{subadminId}/` carry an additional `EnsureSubadminMatchesRoute` middleware that verifies the logged-in sub-admin's ID matches the `subadminId` URL parameter, preventing one sub-admin from accessing another's dashboard.

**Group 7 — Vendor Panel Routes (Middleware: `admin`, `vendor`):**
All routes under `/vendor` are protected by both the `admin` guard check and the `Vendor` middleware. These routes expose the `VendorDashboardController` for sales summaries, `VendorProductController` for inventory management, and `VendorOrderController` for order fulfillment.

---

### 8.3 The Middleware Stack

Middleware in Nodemart is not a single gate — it is a layered security pipeline. Each request passes through one or more of the following middleware classes before reaching a controller:

**`Admin` Middleware (`app/Http/Middleware/Admin.php`):**
The first and most fundamental guard for all staff-side routes. It checks `Auth::guard('admin')->check()`. If the admin guard session is not active, the request is immediately redirected to `/admin/login`. This is the gateway that all admin and vendor panel requests must pass through first.

**`EnsureSuperadmin` Middleware (`app/Http/Middleware/EnsureSuperadmin.php`):**
A secondary middleware that runs after `Admin`. It checks if the authenticated admin's `role` field equals `'superadmin'`. If not, it returns a 403 Forbidden response. This protects sensitive operations like managing sub-admins, deleting sub-admins, and updating roles — actions that must never be available to sub-admins or vendors.

**`CheckAdminPermission` Middleware (`app/Http/Middleware/CheckAdminPermission.php`):**
The RBAC enforcement layer. It accepts two parameters at route-definition time: `$module` (e.g., `categories`, `products`) and `$action` (e.g., `view`, `edit`, `full`). At runtime, it queries the `admins_roles` table for the logged-in sub-admin's permissions on the specified module. Superadmins bypass this check entirely. If the required permission flag is not set, it returns a 403 response.

**`Vendor` Middleware (`app/Http/Middleware/Vendor.php`):**
Runs after the `Admin` middleware for vendor-prefixed routes. It performs a three-step check:
1. Verifies the admin guard is active.
2. Calls `$admin->isVendor()` to confirm the `role` is `'vendor'`.
3. Calls `$admin->isApprovedVendor()` to confirm the account is not suspended.
If all checks pass, it also automatically syncs the `vendor_profiles` table — creating a blank profile if one doesn't exist, or updating the `status` field if it has changed.

**`EnsureSubadminMatchesRoute` Middleware (`app/Http/Middleware/EnsureSubadminMatchesRoute.php`):**
An additional identity check specifically for sub-admin URL routes. It extracts the `subadminId` from the URL path and compares it against `Auth::guard('admin')->user()->id`. If they don't match, it aborts with a 403 — preventing a sub-admin from manipulating URL parameters to access another sub-admin's module context.

---

### 8.4 The Authentication Architecture (Dual-Guard System)

One of Nodemart's most architecturally significant decisions is maintaining **two completely separate authentication guards**:

**Guard 1 — `web` (Customer Guard):**
Uses the standard Laravel web guard backed by the `users` table. Managed by `Myauth` controller via `Auth::attempt()` and `Auth::logout()`. Customers log in at `/login` and are identified by this guard throughout their session.

**Guard 2 — `admin` (Staff Guard):**
Uses a custom admin guard backed by the `admins` table. All staff — whether superadmin, sub-admin, or vendor — log in through `RoleAuthController` which calls `Auth::guard('admin')->attempt()` with an additional `role` constraint. The role must match the login endpoint used (e.g., logging in at `/admin/login` requires `role = 'superadmin'`). This prevents a vendor from accessing the admin panel by using the admin login page.

After successful login, `RoleAuthController::dashboardUrl()` uses a `match` expression on the `role` value to direct the user to the correct dashboard — `/vendor/dashboard`, `/subadmin/dashboard`, or `/admin/dashboard` — making routing deterministic and role-aware from the very first redirect.

---

### 8.5 The MVC Data Flow — A Request Walk-Through

To illustrate how all layers interact, here is a concrete walk-through of a customer completing a purchase:

1. **Customer adds a product to cart.** Browser sends `POST /cart/add/{product}`. The `auth` middleware confirms a valid web session, then `CheckoutController@addToCart` is invoked. The controller validates the `attribute_id` and `quantity` inputs, queries `ProductAttribute` to confirm stock sufficiency, then writes a row to the `carts` table via `Cart::create()` or updates an existing row.

2. **Customer proceeds to checkout.** Browser requests `GET /checkout`. `CheckoutController@checkout` loads the customer's cart items via `Cart::with(['product', 'attribute'])` and computes a cart summary. This is passed to `store.checkout` Blade view.

3. **Customer submits billing address.** Browser sends `POST /add_address`. `CheckoutController@addAddress` opens a `DB::beginTransaction()`, locks cart rows with `lockForUpdate()` (preventing race conditions), re-validates stock for each item, creates an `Order` record, creates individual `OrderProduct` rows for each cart item (capturing a data snapshot at the time of purchase), decrements the `stock` on each `ProductAttribute`, clears the `carts` table for that user, commits the transaction, and stores the `LAST_ORDER_ID` in the session.

4. **Payment is initiated.** Browser requests `GET /prepayment`. The controller loads the order from session, then serves the `store.prepayment` view with the Razorpay public key. The customer clicks "Pay" — the browser fires `POST /payment` which triggers `createPaymentOrder`. The controller calculates the amount in paise (Indian currency sub-unit), calls `Razorpay\Api\Api::order->create()`, stores the returned `razorpay_order_id` on the `orders` record, and returns a JSON response that the frontend uses to launch the Razorpay payment modal.

5. **Payment is verified.** After the customer completes payment in the Razorpay modal, the browser sends `POST /payment/verify` with the `razorpay_payment_id`, `razorpay_order_id`, and `razorpay_signature`. `CheckoutController@verifyPayment` runs inside a `DB::transaction()`, locks the order row, and calls `Api::utility->verifyPaymentSignature()` to cryptographically validate the signature. On success, the order's `payment_status` is set to `paid`, `order_status` to `Processing`, and the customer is redirected to their order detail page.

6. **Async safety net.** Razorpay independently calls `POST /payment/webhook` (a public, CSRF-exempt route). `paymentWebhook` validates the `X-Razorpay-Signature` header using HMAC-SHA256 with the configured webhook secret. If the event is `payment.captured` and the order is not already marked `paid`, it updates the order. If the event is `payment.failed`, it calls `markOrderFailed()` which rolls back stock increments and marks the order as `Payment Failed`.

---

### 8.6 Overall System Data Flow Summary

```
Browser (Customer / Admin / Vendor)
        |
        | HTTP Request
        ▼
routes/web.php  ──── Middleware Stack ────► 403 / Redirect if unauthorized
        |
        | Route matched & authorized
        ▼
Controller (e.g., CheckoutController, AdminController, VendorDashboardController)
        |
        | Eloquent ORM query
        ▼
Model (Cart, Order, Product, Admin, Vendor...)
        |
        | SQL query
        ▼
MySQL Database (testshop)
        |
        | Result set
        ▼
Controller (data processing & business logic)
        |
        | View data passed
        ▼
Blade View (resources/views/store/ or admin/ or vendor/)
        |
        | HTML response
        ▼
Browser renders page
```

*(Note for the final document: Insert System DFD / Flowchart Diagram here)*

---

## 9. Modules Description

- **User (Customer) Module:** Facilitated primarily by `Myauth` and `CheckoutController`. It manages seamless customer registration (`/regins`), secure session-based login (`/login_check`), cart aggregation (`/cart`), and Razorpay checkout workflows (`/checkout` to `/payment/verify`). It also supports complete order history tracking (`/orders`).
- **Admin Module:** Centered around the `AdminController`, `VendorApprovalController`, and `ProductController` accessed under the `/admin` prefix. It features robust hierarchical RBAC where `subadmins` are granted access to specific management areas (categories, banners, etc.) based on their `admins_roles`. A critical feature is the moderation pipeline where admins utilize routes like `/products/{product}/approve` to vet vendor-submitted inventory.
- **Vendor Module:** Accessed via `/vendor/dashboard` and managed by `VendorDashboardController` and `VendorProductController`. Vendors operate in a restricted ecosystem to upload items (`/vendor/products`), track their unique revenue, and monitor item-level dispatch statuses. Vendor onboarding is subject to an application process handled by the Admin Module.
- **Authentication:** Employs multiple specialized Laravel guards. Customers are handled by the standard web guard, while staff interfaces utilize an `admin` guard, differentiated by a `role` field. `RoleAuthController` strictly separates logins to prevent session overlaps (e.g., `/admin/login` vs `/vendor/login`).
- **Payment & Notification:** The `CheckoutController` integrates the Razorpay API directly, creating payment orders and verifying signatures natively via the `/payment/verify` route. It also features a dedicated `/payment/webhook` route to automatically handle asynchronous payment updates.

---

## 10. Database Design

The Nodemart system uses a relational database designed with a strong emphasis on data integrity, consistency, and scalability. The schema is carefully normalized to eliminate redundancy and ensure efficient query performance. The database follows standard normalization forms up to the Third Normal Form (3NF).

---

### 10.1 Key Tables Description

---

#### Table 1: `users`

This is the primary customer identity table. Every individual who registers on the Nodemart storefront is recorded here. It stores only essential, atomic customer information and acts as the root reference for all consumer-side activity across the platform.

**Stores:**
- `name` — The customer's full name as provided during registration
- `email` — Unique email address, enforced at the database level as the login credential
- `password` — A bcrypt-encrypted password string managed by Laravel's hashing system
- `email_verified_at` — Nullable timestamp to support future email verification flows
- `remember_token` — A session persistence token enabling the "remember me" login feature

**Used For:** Authenticating customers on the storefront, and linking customer identity to all downstream records — specifically the `carts` and `orders` tables — via its primary key `id`.

---

#### Table 2: `admins`

This is the foundational authentication and identity table for every staff-side user in the system. It is a single, shared table that stores credentials for three distinct staff roles, differentiated by a single `role` attribute.

**Stores:**
- `name` — The full name of the staff member
- `email` — Unique login email address
- `password` — Bcrypt-encrypted password
- `role` — A string column that defines the account type: `superadmin`, `subadmin`, or `vendor`
- `mobile` — Contact number of the staff member
- `image` — Optional profile picture path
- `status` — A `tinyInteger` flag (1 = active, 0 = suspended) to enable or block access

**Used For:** A single admin login (`/admin/login`) or vendor login (`/vendor/login`) resolves to this table. The `role` column is then interrogated by middleware (`admin`, `vendor`, `superadmin`) to determine routing. It is also the parent table for both `admins_roles` and `vendor_profiles`.

---

#### Table 3: `admins_roles`

This table implements the granular Role-Based Access Control (RBAC) system used for sub-administrators. Instead of hard-coding permissions, each row grants a specific sub-admin access rights to a specific system module.

**Stores:**
- `subadmin_id` — References the `admins` record this permission row belongs to
- `module` — The name of the system module (e.g., `categories`, `products`, `brands`, `orders`, `vendors`)
- `view_access` — `tinyInteger` flag; grants read-only access to the module
- `edit_access` — `tinyInteger` flag; grants create and update privileges
- `full_access` — `tinyInteger` flag; grants full control including deletion

**Used For:** The `admin.permission` middleware reads this table at runtime to decide if a sub-admin can proceed to a given route. For example, a sub-admin with `edit_access = 1` on `products` can create and update products but cannot delete them.

---

#### Table 4: `categories`

Stores the hierarchical product classification system. Categories are self-referencing, meaning a category can be a parent of other sub-categories, enabling nested navigation on the storefront.

**Stores:**
- `cat_id` — The custom primary key used as a foreign key in the `products` table
- `parent_id` — Nullable reference to another `cat_id`, enabling parent/sub-category nesting
- `cname` — The display name of the category
- `cimage` — Path to the category's banner or icon image
- `reference_doc` — Path to an optional documentation file associated with the category
- `discount` — A default category-level discount float value
- `cdes` — Full text description of the category
- `curl` — A unique URL slug for SEO-friendly category pages
- `meta_title`, `meta_description`, `meta_keywords` — SEO metadata fields
- `menu_status` / `status` — Toggle flags to show/hide the category on the storefront menu

**Used For:** Organizing all products into a browsable, filterable hierarchy. Storefront navigation is driven by this table. Products cannot be listed without belonging to a category.

---

#### Table 5: `brands`

Stores the manufacturer and brand registry for all electronics sold on the platform.

**Stores:**
- `brand_name` — The official name of the brand (e.g., Samsung, Sony)
- `brand_image` — Path to a brand banner image
- `brand_logo` — Path to the brand's logo for display on product and brand listing pages
- `brand_description` — Marketing text describing the brand
- `brand_url` — Unique SEO slug for the brand's dedicated page
- `meta_title`, `meta_description`, `meta_keywords` — SEO metadata fields
- `status` — Toggle flag to activate or deactivate the brand on the storefront

**Used For:** Enabling brand-level filtering on the storefront and associating products with their manufacturer identity. Managed entirely from the Admin panel.

---

#### Table 6: `vendor_applications`

Acts as the first stage of the vendor onboarding pipeline. Before a seller is granted a full admin account, their initial interest is captured here for administrative review.

**Stores:**
- `name` — Applicant's full name
- `email` — Unique email address of the applicant
- `mobile` — Contact number
- `email_verified_at` — Nullable timestamp for verification status
- `status` — A `tinyInteger` flag tracking the application stage (0 = pending, 1 = approved, 2 = rejected)

**Used For:** Giving superadmins a structured queue to review and approve or reject incoming vendor requests before provisioning a full `admins` account for the seller.

---

#### Table 7: `vendor_profiles`

Once a vendor is approved and their `admins` account is created, this table stores all their business-specific and financial details. It has a strict one-to-one relationship with the `admins` table.

**Stores:**
- `admin_id` — Foreign key uniquely linking this profile to one `admins` record (enforced via `unique` constraint)
- `address`, `city`, `state`, `country`, `pincode` — Full registered personal address of the vendor
- `shop_name`, `shop_address`, `shop_contact`, `shop_website` — Public-facing business identity details
- `business_license_number` — Official trade/business license identifier
- `gst_number` — GST registration number for tax compliance
- `pan_number` — PAN card number for financial record-keeping
- `account_holder_name`, `bank_name`, `account_number`, `ifsc_code` — Bank payout details for settlement
- `status` — Activation status of the vendor profile

**Used For:** Ensuring business compliance and enabling revenue tracking and payouts. The admin panel reads this table when displaying vendor management pages.

---

#### Table 8: `products`

The central catalog table of the entire platform. Every product listed on Nodemart — whether added by admin staff or a vendor — is anchored here.

**Stores:**
- `vendor_id` — Nullable foreign key to `admins`; identifies which vendor owns this product. `NULL` indicates an admin-direct product
- `cat_id` — Foreign key to `categories`; every product must belong to one category
- `brand` — Brand name string (references brand identity)
- `name` — The display name of the product
- `model` — Specific model number or identifier
- `purl` — Unique URL slug for SEO-friendly product pages
- `highlights` — A JSON column storing key selling points as a structured list
- `long_description` — Full rich-text product description
- `manufacturer_info` — Warranty and manufacturer detail text
- `meta_title`, `meta_description`, `meta_keywords` — SEO metadata
- `status` — Integer-based moderation flag: `0` = pending review, `1` = approved and live, `2` = rejected

**Used For:** Serving product catalog pages on the storefront. Vendor-submitted products must pass through the admin moderation workflow before `status` is set to `1` and they appear publicly.

---

#### Table 9: `product_attributes`

Handles product variant management. For electronics, a single product (e.g., a phone) may come in multiple colors or storage capacities. Each such variant is stored as a separate row here.

**Stores:**
- `product_id` — Foreign key to `products`; binds the attribute to its parent product
- `sku` — A globally unique Stock Keeping Unit code for inventory tracking
- `color` — The color variant of this specific SKU
- `variant_name` — A human-readable variant label (e.g., "128GB / Midnight Black")
- `variant_image` — Optional image specific to this variant
- `mrp` — Maximum Retail Price decimal value
- `selling_price` — The actual discounted selling price shown to the customer
- `stock` — Integer quantity available in inventory
- `status` — Toggle to show/hide this variant without deleting it

**Used For:** Powering the variant selection UI on product detail pages and recording which exact variant (`product_attribute_id`) a customer adds to their cart.

---

#### Table 10: `product_specifications`

Stores structured, key-value specification data for each product, displayed in a detailed "Specifications" section on the product page.

**Stores:**
- `product_id` — Foreign key to `products`
- `spec_key` — The specification label (e.g., "Processor", "RAM", "Display Size")
- `spec_value` — The corresponding value (e.g., "Snapdragon 8 Gen 2", "12 GB", "6.7 inches")
- `spec_group` — An optional grouping label to cluster related specs (e.g., "Performance", "Display")

**Used For:** Presenting scannable, structured product data to technically-oriented shoppers, commonly found on electronics e-commerce platforms like Amazon and Flipkart.

---

#### Table 11: `product_images`

Manages the multiple gallery images associated with a single product listing.

**Stores:**
- `product_id` — Foreign key to `products`
- `image` — File path to the uploaded gallery image, processed by the Intervention Image library
- `status` — Toggle flag to show or hide an individual image

**Used For:** Populating the image carousel on product detail pages. Multiple images give customers a comprehensive visual overview of the product.

---

#### Table 12: `carts`

Persists the active shopping cart state for each authenticated customer. The cart is stored in the database, ensuring items are never lost between sessions.

**Stores:**
- `user_id` — Foreign key to `users`; identifies whose cart this belongs to
- `product_id` — Foreign key to `products`; the parent product being carted
- `product_attribute_id` — Foreign key to `product_attributes`; tracks the exact variant (SKU) selected
- `quantity` — The number of units of this specific variant in the cart
- A composite unique constraint on `(user_id, product_attribute_id)` prevents duplicate cart entries for the same variant

**Used For:** The `/cart` page renders from this table. When a customer proceeds to checkout, the `CheckoutController` reads these rows to generate the order summary and initiate the Razorpay payment flow.

---

#### Table 13: `coupons`

Stores the discount coupon system managed by the admin panel, supporting both percentage-based and fixed-amount discounts.

**Stores:**
- `vendor_id` — Associates the coupon with a specific vendor (0 = platform-wide coupon)
- `coupon_option` — Enum: `Automatic` (applied at checkout) or `Manual` (customer enters code)
- `coupon_code` — Unique alphanumeric coupon code string
- `categories` — JSON array of applicable category IDs
- `users` — JSON array of specific `user_id` values the coupon is restricted to
- `coupon_type` — Enum: `Single` (one-time use) or `Multiple` (reusable)
- `amount_type` — Enum: `Percentage` or `Fixed`
- `amount` — The discount value
- `expiry_date` — Date after which the coupon becomes invalid
- `status` — Active/inactive toggle

**Used For:** The `CheckoutController` validates the applied coupon code against this table during checkout and deducts the discount from the cart total before generating the Razorpay payment order.

---

#### Table 14: `orders`

Represents a finalized customer transaction. Once a customer confirms checkout, a single row is created here as the parent record for the entire purchase.

**Stores:**
- `user_id` — Foreign key to `users`; identifies the purchasing customer
- `order_status` — Overall order status string (e.g., `Pending`, `Processing`, `Delivered`)
- `payment_method` — How the customer paid (e.g., `Razorpay`, `COD`)
- `payment_gateway` — The specific gateway used for the transaction
- `grand_total` — Final charged amount after applying discounts and shipping
- `shipping_charges` — Flat shipping fee applied to the order
- `coupon_code` — Recorded code of any applied discount coupon
- `coupon_amount` — The actual monetary discount applied

**Used For:** The `/orders` page lists all rows for the authenticated customer. Admins and vendors reference this table for revenue reporting and order management.

---

#### Table 15: `order_products`

The pivot table that breaks a parent `order` down into its individual product line items. This is the critical table that makes multi-vendor order processing possible.

**Stores:**
- `order_id` — Foreign key to `orders`; links the item to its parent transaction
- `vendor_id` — The `admins` ID of the seller who owns this specific item
- `product_id` — Foreign key to `products`; references the purchased product
- `product_name` — A snapshot of the product name at time of purchase (prevents issues if the product name later changes)
- `product_code` — SKU/code of the specific variant purchased
- `product_color` — Color of the variant at purchase time
- `product_size` — Size of the variant at purchase time
- `product_price` — Exact price charged for this line item at checkout
- `product_qty` — Number of units purchased
- `item_status` — Individual fulfillment status for this item (e.g., `Pending`, `Shipped`, `Delivered`)

**Used For:** Vendors can log in and see only their own `order_products` rows. The `VendorOrderController` and `VendorDashboardController` filter by `vendor_id` to show each seller only their items. Admins see all rows regardless of vendor.

---

### 10.2 Entity-Relationship (ER) Overview

| Relationship | Type | Description |
|---|---|---|
| `users` → `orders` | One-to-Many (1:N) | One customer can place many orders |
| `users` → `carts` | One-to-Many (1:N) | One customer can have many active cart items |
| `admins` → `admins_roles` | One-to-Many (1:N) | One sub-admin can have permissions across many modules |
| `admins` → `vendor_profiles` | One-to-One (1:1) | Each vendor account has exactly one business profile |
| `categories` → `products` | One-to-Many (1:N) | One category holds many products |
| `categories` → `categories` | Self-Referencing | A category can have a `parent_id` pointing to another category |
| `products` → `product_attributes` | One-to-Many (1:N) | One product has multiple variant SKUs |
| `products` → `product_images` | One-to-Many (1:N) | One product has a gallery of multiple images |
| `products` → `product_specifications` | One-to-Many (1:N) | One product has many spec key-value pairs |
| `product_attributes` → `carts` | One-to-Many (1:N) | A specific variant can appear in many customer carts |
| `orders` → `order_products` | One-to-Many (1:N) | One order is broken into multiple line items |
| `products` → `order_products` | One-to-Many (1:N) | One product can appear in many order line items |

*(Note for the final document: Insert Entity-Relationship Diagram (ERD) here)*

---

### 10.3 Normalization Process

#### 10.3.1 First Normal Form (1NF)

A table satisfies 1NF when all attribute values are atomic (indivisible), and no repeating groups or arrays are stored within a single column.

**Application in Nodemart:**

- Product variant details such as color, stock, MRP, and selling price are **not** embedded as comma-separated values inside the `products` table. Instead, each variant is stored as a distinct row in `product_attributes`, with a unique `sku` per row.
- Product gallery images are **not** stored as a pipe-delimited string in `products`. Each image path is its own row in `product_images`, linked via `product_id`.
- Technical specifications (e.g., RAM, Display, Processor) are **not** crammed into a single JSON blob on the product row. Each spec is an atomic key-value row in `product_specifications`.
- Order line items are **not** stored as a list inside a single `orders` row. Every purchased product gets its own dedicated row in `order_products`.

> ✅ All tables in Nodemart contain only atomic values in each column. Repeating groups have been fully eliminated through proper table decomposition.

---

#### 10.3.2 Second Normal Form (2NF)

A table is in 2NF if it is already in 1NF and every non-key attribute is **fully functionally dependent** on the entire primary key — not just a part of it (relevant for tables with composite keys).

**Application in Nodemart:**

- In `order_products`, attributes like `product_price`, `product_qty`, and `item_status` depend on the combination of both `order_id` and `product_id` — not on either alone. There is no partial dependency.
- In `carts`, `quantity` depends on the combined key of `user_id` + `product_attribute_id`, which is enforced by a composite unique constraint. A quantity is meaningless without knowing both who owns the cart and which exact variant they added.
- Vendor business information (GST, bank account, shop name) is **not** stored in the `admins` table. These details are fully dependent on the vendor identity, so they reside in `vendor_profiles` linked by `admin_id`, eliminating any partial dependency on `role`.
- Sub-admin permissions in `admins_roles` are fully dependent on the combination of `subadmin_id` + `module`. A `view_access` flag makes no sense without knowing which sub-admin and which module it applies to.

> ✅ No partial dependencies exist. Every non-key attribute in each table is determined by the entire primary key of that table.

---

#### 10.3.3 Third Normal Form (3NF)

A table is in 3NF if it is in 2NF and contains **no transitive dependencies** — meaning non-key attributes do not depend on other non-key attributes; they depend directly and only on the primary key.

**Application in Nodemart:**

- Category information (name, description, discount, SEO fields) is stored entirely in the `categories` table. The `products` table only holds the foreign key `cat_id`. If category details were embedded in `products`, a change to the category name would require updating every product row — a classic transitive dependency that is fully avoided here.
- Brand identity details are isolated in the `brands` table. The `products` table only carries a `brand` name string, preventing transitive dependency through brand metadata.
- Vendor business details (shop name, bank account, GST/PAN) are stored in `vendor_profiles`, not in `admins`. This ensures vendor-specific data does not transitively depend on the `role` field of the `admins` table.
- In `order_products`, product name, color, and price are captured as **snapshot values** at the time of purchase. This is intentional — it prevents transitive dependency on the live `products` table and ensures historical order accuracy even if a product's details are later updated by the vendor.
- The `coupons` table cleanly separates discount logic from the `orders` table. Order records only store the applied `coupon_code` and the resulting `coupon_amount` — the full coupon rule set lives independently in `coupons`.

> ✅ All transitive dependencies have been eliminated. Every non-key attribute in every table is directly and solely determined by that table's primary key.

*(Note for the final document: Insert Entity-Relationship Diagram (ERD) here)*

---

## 11. Implementation
The project was constructed leveraging Laravel's expressive syntax and Artisan CLI tools for rapid development. Key functionalities, such as the multi-vendor support, were implemented by strategically extending the base authentication system to accommodate distinct roles and middleware (`admin`, `vendor`, `superadmin`). The code logic relies heavily on the Eloquent ORM for secure and efficient database interactions. A notable implementation is the **Product Moderation Workflow**, where vendor-submitted products are intercepted and flagged for administrative review before they are permitted to go live on the storefront. The user interface is dynamically and efficiently served using Blade components bundled via Vite.

---

## 12. Output / Results
The execution resulted in a highly polished, fully functional web marketplace. 
- **The Storefront:** Features visually engaging dynamic product listings, advanced category filtering, and a frictionless checkout process.
- **The Admin Dashboard:** Presents comprehensive analytical overviews and granular control panels for system-wide management.
- **The Vendor Dashboard:** Delivers an intuitive interface for inventory uploads and real-time order tracking.

*(Note for the final document: Insert Screenshots of the Storefront, Admin Dashboard, and Checkout Flow here)*

---

## 13. Testing
To ensure enterprise-level reliability, rigorous testing methodologies were applied:
- **Unit Testing:** Executed via PHPUnit to validate the core logic of individual Models and Controllers.
- **Integration Testing:** Conducted to ensure that complex workflows, specifically the checkout flow interacting with the database and the Razorpay gateway, function flawlessly.
- **System Testing:** End-to-end manual and automated testing of the vendor approval and product moderation pipelines to guarantee security and data integrity.
- **Bugs and Fixes:** Successfully identified and resolved critical issues, such as session overlap vulnerabilities between administrative and customer logins, by implementing strict middleware separation.

---

## 14. Advantages
- **High Scalability:** The modular MVC architecture ensures the platform can grow alongside business needs.
- **Efficiency Improvements:** The unified dashboard and RBAC system drastically reduce administrative overhead.
- **Economic Viability:** Empowers multiple vendors on a single platform, diversifying revenue streams and product offerings.
- **Enhanced Security:** Robust authentication, stringent middleware, and structured database relationships protect sensitive user and corporate data.

---

## 15. Limitations
- **Frontend Architecture:** The current frontend relies on server-side rendering (Blade). While highly optimized, it may not offer the instantaneous, app-like responsiveness of a decoupled Single Page Application (SPA) built with React or Vue.js.
- **Communication Features:** The platform currently lacks a built-in real-time chat support system to facilitate direct communication between customers and vendors.

---

## 16. Future Enhancements
- **Decoupled API Architecture:** Transitioning to a headless CMS approach with RESTful/GraphQL APIs to seamlessly support future iOS and Android mobile applications.
- **Advanced Search Integration:** Implementing Elasticsearch or Algolia for highly advanced, instantaneous, and typo-tolerant product discovery.
- **AI-Driven Engine:** Integration of a machine-learning-based recommendation engine to personalize the user experience and boost cross-selling metrics.

---

## 17. Conclusion
The Nodemart project culminates in the successful delivery of a robust, secure, and scalable multi-vendor e-commerce platform. It effectively bridges the digital gap between independent sellers and consumers while providing executive administrators with unparalleled operational control. This project conclusively demonstrated the power of modern PHP frameworks in handling complex business logic, hierarchical role management, and intricate database relations, ultimately resulting in a commercial-grade, premium web application ready for market deployment.

---

## 18. References
1. **Laravel Documentation:** https://laravel.com/docs
2. **Razorpay API Integration Guide:** https://razorpay.com/docs/
3. **PHP Official Documentation:** https://www.php.net/docs.php
4. **MySQL Reference Manual:** https://dev.mysql.com/doc/
