1. Ano yung build App.
   (Ecommerce)

2. Requirements / Features / Menus / Process Flow
   Checkout/ Add To Cart/ No User
   Process
   Customer Visit the site
   Get All Products where status is 'Active'
   Customer Clicks add To Cart
   Save products to Cart Table
   Customer Clicks Checkout
   Create recordin Orders table
   Copy Cart Table to Order_items table
   Clear cart
   Deduct product stock

3. Database Tables
   Products -> Data storage for products
   id
   name
   description
   price
   image
   stock
   status
   created_at
   updated_at

    Carts -> Temporay Storage na Add to Cart
    id
    session_id
    product_id
    quantity
    price
    created_at
    updated_at

    Orders -> Na Checkout
    id
    order_number
    customer_name
    customer_phone
    customer_address
    total_amount
    created_at
    updated_at

    Order_Items -> Cart na table
    id
    order_id
    product_id
    quantity
    price
    total_amount
    created_at
    updated_at

4. Create Laravel Project

    compose create-project laravel/laravel jerum_ecommerce_app

//for naming convention use Singular
// to run the app php artisan serve

5.  Model / Migration / Controller / Factory / Seeder
    php artisan make:model Product -mcfs

6.  Migration file
    xxxx_create_products_table.php
    update the file, put the table fields

7.  Model / Migration / Controller
    php artisan make:model Cart -mc

8.  Migration file
    xxxx_create_carts_table.php
    update the file, put the table fields

9.  php artisan make:model Order -mc

10. Migration file
    xxxx_create_order_table.php
    update the file, put the table fields

11. php artisan make:model OrderItem -m

12. Migration file
    xxxx_create_order_items_table.php
    update the file, put the table fields

13. Go To Product Factory
    Update the file, put the fake/details for the Product

14. Go To Product Seeder
    //ilan ma generate na dummy data
    Product::factory(50)->create();

15. Go to each Model (Product, Cart, Order, OrderItem)
    put fillable details based on the table fields

16. Go to Database Seeder
    Inlcude the seeder file

17. Run the xampp panel to connect and create database
    CREATE DATABASE jerum_ecommerce_app

18. Go to .env file
    Change the settings of the database connection
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=jerum_ecommerce_app
    DB_USERNAME=root
    DB_PASSWORD=

19. Run migration & Seeder
    php artisan migrate:fresh --seed
    Check if there is no error

20. Routing
    www.jerum_ecommerce_app.com -> Landing Page
    Go to routes folder/ update the web.php

    Route::get("/", [ProductController::class,"index"])->name("product.index");
    controller = Product Controller
    index = method Name
    product.index = alias

21. Go to Product Controller
    create index function/method
    get all products then return to view

22. Create Folder for View in resources/views folder
    return view("products.index", compact("products"));

           products = folder
           index = filename (index.blade.php)

23. Generic Template Blade File for UI
    create layouts/app.blade.php

24. Go to products/ index.blade.php
    @extends('layouts.app')

        @section('content')

        	//DITO MO NA LAGAY UNG BUONG UI MO FOR PRODUCTS

        @endsection
