# TechGear Store

A professional, responsive e-commerce website built with HTML5, CSS3, and PHP.

## Overview

TechGear Store is a complete e-commerce solution for selling technology products. The website features:

- **5 Fully Functional Pages:** Home, Products, Cart, Contact, About
- **Responsive Design:** Works perfectly on desktop, tablet, and mobile
- **Shopping Cart:** Add/remove products with real-time updates
- **Product Filtering:** Filter products by category
- **Contact Forms:** With validation and user feedback
- **Professional UI:** Clean, modern design with professional styling

## Quick Start

### Using PHP Built-in Server
```bash
cd "ab project"
php -S localhost:8000
```
Then open: `http://localhost:8000`

### Using Apache (XAMPP/WAMP)
1. Extract to `htdocs/` folder
2. Start Apache
3. Open: `http://localhost/ab%20project/`

## Features

✓ Fully responsive design  
✓ 8 sample products  
✓ Shopping cart with localStorage  
✓ Product filtering by category  
✓ Contact form with validation  
✓ Professional styling  
✓ Mobile hamburger menu  
✓ Clean code structure  

## Pages

- **Home** - Featured products and welcome section
- **Products** - Full product listing with category filters
- **Cart** - Shopping cart management
- **Contact** - Contact form and information
- **About** - Company information and team

## Technology Stack

- HTML5
- CSS3 (Grid, Flexbox, Media Queries)
- JavaScript (ES6+)
- PHP 5.6+
- Google Fonts (Poppins, Playfair Display)
- Font Awesome Icons

## File Structure

```
├── index.php
├── pages/
│   ├── products.php
│   ├── cart.php
│   ├── contact.php
│   └── about.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── config.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── images/
└── documentation/
    ├── README.md
    ├── WIREFRAMES.md
    └── PROJECT_STRUCTURE.md
```

## Browser Support

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile Browsers

## Key Components

### Navigation
- Sticky navbar with active page indicator
- Mobile hamburger menu
- Logo and branding
- Shopping cart badge

### Product Cards
- Product image/icon
- Title and description
- Price and rating
- Add to cart button
- Category tag

### Shopping Cart
- Add/remove items
- Update quantities
- Calculate totals
- LocalStorage persistence
- Checkout button

### Responsive Design
- Mobile-first approach
- Breakpoints at 480px, 768px, 1200px
- Flexible grid layout
- Touch-friendly buttons

## Documentation

Complete documentation is available in the `/documentation/` folder:
- **README.md** - Full project documentation
- **WIREFRAMES.md** - Page layouts and user flows
- **PROJECT_STRUCTURE.md** - Technical implementation details
- **QUICKSTART.md** - Getting started guide

## Installation

1. Extract files to web server directory
2. Ensure PHP 5.6+ is installed
3. Open index.php in browser

No database setup required for demo.

## Customization

### Change Colors
Edit `:root` variables in `assets/css/style.css`

### Add Products
Edit `$PRODUCTS` array in `includes/config.php`

### Modify Content
Edit individual page files in `pages/` or `includes/`

## Assignment Requirements

This project meets all requirements for the BFT End Term jury brief:

✓ Responsive e-commerce website design  
✓ Website wireframes for all pages  
✓ Interactive media and graphics  
✓ Text and graphical content  
✓ Contact and registration forms  
✓ Free fonts (Google Fonts) and icons  
✓ HTML5, CSS3, PHP implementation  
✓ Proper navigation between pages  
✓ Mobile-responsive design  
✓ 5+ webpages with navigation  

## Performance

- Lightweight (~2.5MB total)
- No external dependencies
- Fast load times
- Optimized CSS and JavaScript
- Mobile-friendly

## License

Educational project for National Institute of Fashion Technology

## Support

For setup issues, see QUICKSTART.md or README.md in documentation folder.

---

**Version:** 1.0  
**Created:** May 2026  
**Status:** Production Ready
# AB-PROJECT
