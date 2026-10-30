# Project-1 | CyberStore

This project is a simple digital store demo built with PHP, HTML, CSS, and JavaScript. It is designed to showcase a basic e-commerce flow where users can browse products, add items to a cart, and complete a purchase through a simple order form.

## Features
- Product listing page
- Product details page
- Shopping cart using PHP sessions
- Checkout page
- Order confirmation page
- Simple admin panel for demo product management
- Orders saved as JSON files in the `data` folder

## Tech Stack
- PHP
- HTML
- CSS
- JavaScript
- JSON for storing demo order data

## Project Structure
```bash
project-1/
├── cyberstore/
│   ├── api/
│   ├── assets/
│   ├── data/
│   ├── includes/
│   ├── about.php
│   ├── admin.php
│   ├── articles.php
│   ├── cart.php
│   ├── checkout.php
│   ├── index.php
│   ├── product.php
│   ├── products.php
│   ├── thankyou.php
│   └── README.md
├── .gitignore
├── hello.php
├── index.html
├── test2.html
├── tost.html
└── README.md
```

## Run Locally
1. Make sure PHP is installed on your machine.
2. Open a terminal in the project folder.
3. Run:
```bash
php -S 0.0.0.0:8000 -t cyberstore
```
4. Open your browser and visit:
```bash
http://localhost:8000
```

## Notes
- The shopping cart is stored in the user's session.
- Orders are saved as JSON files inside `cyberstore/data`.
- The admin page is meant for demonstration and uses a demo key for access.
- This project is educational and can be expanded into a larger e-commerce application.

## Purpose
The goal of this project is to demonstrate how a simple online store can be built with PHP without a database, focusing on browser-based product interaction and order flow.

## License
This project is for educational purposes and is not currently licensed for commercial use unless otherwise stated.
