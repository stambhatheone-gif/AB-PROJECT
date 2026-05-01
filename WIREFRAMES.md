# Website Wireframes & Site Architecture

## Project: TechGear Store - E-Commerce Website

---

## 1. Navigation Structure

```
┌─────────────────────────────────────────────────────────────┐
│                        TechGear Store                        │
├─────────────────────────────────────────────────────────────┤
│  Home  │  Products  │  About  │  Contact  │  🛒 Cart       │
└─────────────────────────────────────────────────────────────┘

Navigation Hierarchy:
- Fixed sticky navbar
- Logo on the left
- Menu items in center
- Shopping cart icon on right
- Mobile hamburger menu below 768px
```

---

## 2. Homepage Wireframe (index.php)

```
┌─────────────────────────────────────────────────────────────┐
│                      NAVIGATION BAR                         │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│                    HERO SECTION                             │
│                Welcome to TechGear Store                    │
│           Discover premium tech products                    │
│                  [SHOP NOW BUTTON]                         │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                   FEATURED PRODUCTS                         │
│   [Product 1]  [Product 2]  [Product 3]  [Product 4]       │
│   ┌──────┐    ┌──────┐     ┌──────┐     ┌──────┐          │
│   │      │    │      │     │      │     │      │          │
│   │Image │    │Image │     │Image │     │Image │          │
│   │      │    │      │     │      │     │      │          │
│   │------│    │------│     │------│     │------│          │
│   │Title │    │Title │     │Title │     │Title │          │
│   │Price │    │Price │     │Price │     │Price │          │
│   │[Add] │    │[Add] │     │[Add] │     │[Add] │          │
│   └──────┘    └──────┘     └──────┘     └──────┘          │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                  WHY CHOOSE US (3 Columns)                 │
│  [Free Shipping]  [Secure Payment]  [Easy Returns]         │
├─────────────────────────────────────────────────────────────┤
│                NEWSLETTER SECTION                           │
│    Subscribe to our newsletter for exclusive offers        │
│         [Email Input]  [Subscribe Button]                  │
├─────────────────────────────────────────────────────────────┤
│                 LATEST ADDITIONS (3 Products)              │
│   [Product]    [Product]    [Product]                      │
├─────────────────────────────────────────────────────────────┤
│                        FOOTER                              │
│  About  │  Quick Links  │  Support  │  Follow Us          │
└─────────────────────────────────────────────────────────────┘
```

### Homepage Specifications
- **Hero Section:** Full-width with gradient background
- **Product Cards:** 4 columns on desktop, responsive
- **Features:** 3 feature boxes with icons
- **Newsletter:** Email subscription with CTA
- **Latest Products:** 3-column grid
- **Footer:** 4-section footer with links

---

## 3. Products Page Wireframe (pages/products.php)

```
┌─────────────────────────────────────────────────────────────┐
│                      NAVIGATION BAR                         │
├─────────────────────────────────────────────────────────────┤
│  Home / Products  (Breadcrumb)                             │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│                   OUR PRODUCTS                              │
│              Browse our full collection                    │
│                                                              │
│  FILTERS:                                                   │
│  [All] [Audio] [Accessories] [Camera] [Storage] [Peripheral]
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                    PRODUCT GRID (4 Columns)                │
│  ┌──────┐  ┌──────┐  ┌──────┐  ┌──────┐                   │
│  │ Prod │  │ Prod │  │ Prod │  │ Prod │                   │
│  │  1   │  │  2   │  │  3   │  │  4   │                   │
│  └──────┘  └──────┘  └──────┘  └──────┘                   │
│                                                              │
│  ┌──────┐  ┌──────┐  ┌──────┐  ┌──────┐                   │
│  │ Prod │  │ Prod │  │ Prod │  │ Prod │                   │
│  │  5   │  │  6   │  │  7   │  │  8   │                   │
│  └──────┘  └──────┘  └──────┘  └──────┘                   │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                        FOOTER                              │
└─────────────────────────────────────────────────────────────┘
```

### Product Page Specifications
- **Breadcrumb:** Navigation path (Home / Products)
- **Filters:** 6 category filter buttons
- **Product Grid:** 4-column layout on desktop
- **Product Cards:** Image, title, description, price, rating, add button
- **Responsive:** 2 columns on tablet, 1 on mobile
- **Total Products:** 8 products with mock data

---

## 4. Shopping Cart Wireframe (pages/cart.php)

```
┌─────────────────────────────────────────────────────────────┐
│                      NAVIGATION BAR                         │
├─────────────────────────────────────────────────────────────┤
│  Home / Shopping Cart  (Breadcrumb)                        │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│                  YOUR SHOPPING CART                         │
│                                                              │
│  Product Name    │  Quantity  │  Price  │  Subtotal  │Remove
│  ─────────────────────────────────────────────────────     │
│  Product 1       │  [  1  ]   │  $99.99 │  $99.99   │ [X]  │
│  Product 2       │  [  2  ]   │  $49.99 │  $99.98   │ [X]  │
│  Product 3       │  [  1  ]   │  $29.99 │  $29.99   │ [X]  │
│                                                              │
│                              Total: $229.96                 │
│                      [PROCEED TO CHECKOUT]                 │
│                                                              │
│              [CONTINUE SHOPPING]                            │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                        FOOTER                              │
└─────────────────────────────────────────────────────────────┘
```

### Cart Page Specifications
- **Breadcrumb:** Navigation path
- **Empty State:** Message when cart is empty
- **Cart Items:** Table/grid view with product details
- **Quantity Control:** Input field for quantity adjustment
- **Price Display:** Individual and total prices
- **Actions:** Remove button for each item
- **Checkout:** Button to proceed to checkout
- **Continue Shopping:** Link back to products

---

## 5. Contact Page Wireframe (pages/contact.php)

```
┌─────────────────────────────────────────────────────────────┐
│                      NAVIGATION BAR                         │
├─────────────────────────────────────────────────────────────┤
│  Home / Contact  (Breadcrumb)                              │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│                   GET IN TOUCH                              │
│           Send us a message and we'll respond              │
│                                                              │
│  ┌─────────────┐  ┌─────────────┐  ┌──────────────┐       │
│  │ 📍 Address  │  │ 📧 Email    │  │ ☎ Phone     │       │
│  │ Details...  │  │ Addresses.. │  │ Numbers...  │       │
│  └─────────────┘  └─────────────┘  └──────────────┘       │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                    CONTACT FORM                             │
│                                                              │
│   Full Name: [____________________]                        │
│   Email:     [____________________]                        │
│   Phone:     [____________________]                        │
│   Subject:   [Dropdown Menu    ▼]                         │
│   Message:   [________________]                            │
│              [________________]                            │
│              [________________]                            │
│                                                              │
│              [SEND MESSAGE BUTTON]                         │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                        FOOTER                              │
└─────────────────────────────────────────────────────────────┘
```

### Contact Page Specifications
- **Contact Info:** 3-card layout with address, email, phone
- **Contact Form:** 5 fields (name, email, phone, subject, message)
- **Subject Dropdown:** 5 predefined categories
- **Validation:** Required field indicators (*)
- **Submit Button:** Prominent call-to-action
- **Responsive:** Single column on mobile, flexible on desktop

---

## 6. About Page Wireframe (pages/about.php)

```
┌─────────────────────────────────────────────────────────────┐
│                      NAVIGATION BAR                         │
├─────────────────────────────────────────────────────────────┤
│  Home / About  (Breadcrumb)                                │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│            [Icon]    ABOUT TECHGEAR STORE                   │
│  Description text about the company...                      │
│  More information and company background...                 │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                  MISSION  │  VISION                         │
│  ┌────────────────────┐  ┌────────────────────┐           │
│  │ 🎯 Our Mission    │  │ 👁 Our Vision      │           │
│  │ Mission text...   │  │ Vision text...     │           │
│  └────────────────────┘  └────────────────────┘           │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                 WHY CHOOSE TECHGEAR (3 Columns)            │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌─────────┐      │
│  │✓Quality │  │✓Support │  │✓Pricing │  │✓Shipping│      │
│  │Products │  │Expert   │  │Competitive│  Fast   │      │
│  └─────────┘  └─────────┘  └─────────┘  └─────────┘      │
│                                                              │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐                    │
│  │✓Returns │  │✓Secure  │  │ [More]  │                    │
│  │Easy     │  │Shopping │  │         │                    │
│  └─────────┘  └─────────┘  └─────────┘                    │
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                   OUR TEAM (4 Columns)                     │
│  ┌───────────┐  ┌───────────┐  ┌───────────┐  ┌─────────┐│
│  │   👨‍💼   │  │   👩‍💼   │  │  👨‍💻    │  │  👩‍🎓  ││
│  │   John    │  │  Sarah    │  │   Mike    │  │  Emma   ││
│  │   Smith   │  │  Johnson  │  │   Chen    │  │  Davis  ││
│  │ Founder   │  │ Operations│  │ Technical │  │Customer ││
│  └───────────┘  └───────────┘  └───────────┘  └─────────┘│
│                                                              │
├─────────────────────────────────────────────────────────────┤
│                   COMPANY STATISTICS                        │
│  50K+ Happy Customers │ 10+ Years │ 1000+ Products │ 24/7 │
├─────────────────────────────────────────────────────────────┤
│                        FOOTER                              │
└─────────────────────────────────────────────────────────────┘
```

### About Page Specifications
- **Header:** Company introduction with icon
- **Mission/Vision:** 2-column card layout
- **Why Choose Us:** 6 feature boxes with checkmarks
- **Team:** 4-person team grid with roles
- **Statistics:** 4-column stats section with key metrics
- **Responsive:** Adjusts columns on smaller screens

---

## 7. Responsive Breakpoints

### Desktop (1200px+)
- 4-column product grid
- Full navigation menu
- All content visible
- Maximum width container

### Tablet (768px - 1199px)
- 2-3 column grid
- Adjusted spacing
- Touch-friendly buttons
- Optimized for tablet navigation

### Mobile (< 768px)
- 1-2 column grid
- Hamburger menu
- Stacked layout
- Touch-optimized interface
- Reduced font sizes
- Adjusted padding/margins

---

## 8. User Flow Diagram

```
                            ┌─────────────┐
                            │  Homepage   │
                            └──────┬──────┘
                                   │
                ┌──────────────────┼──────────────────┐
                │                  │                  │
        ┌───────▼──────┐  ┌────────▼───────┐  ┌─────▼──────┐
        │  Products    │  │  About Us     │  │  Contact   │
        │   Page       │  │   Page        │  │   Page     │
        └───────┬──────┘  └────────────────┘  └────────────┘
                │
                │ Add to Cart
                │
        ┌───────▼──────┐
        │  Shopping    │
        │   Cart       │
        │   Page       │
        └───────┬──────┘
                │
        ┌───────▼──────┐
        │  Checkout    │
        │ (Demo Only)  │
        └──────────────┘
```

---

## 9. Color & Typography Grid

### Color Usage
```
Primary (Dark Slate #2c3e50)
├── Navigation background
├── Footer background
├── Text color
└── Primary headings

Secondary (Red #e74c3c)
├── Call-to-action buttons
├── Alerts/Messages
└── Accent elements

Accent (Blue #3498db)
├── Links
├── Feature icons
└── Primary buttons

Background (Light Gray #ecf0f1)
├── Form backgrounds
├── Feature boxes
└── Alternate sections
```

### Typography Scale
```
H1: 2.5rem (40px)  - Hero sections
H2: 2rem (32px)    - Section titles
H3: 1.5rem (24px)  - Subsection titles
Body: 1rem (16px)  - Regular text
Small: 0.9rem (14px) - Secondary text
```

---

## 10. Interactive Elements

### Buttons
- Primary: Blue background, white text
- Secondary: Red background, white text
- Outline: Transparent, bordered
- Hover: Lift effect (translateY), shadow

### Forms
- Text inputs: Gray border, blue focus
- Textareas: 120px minimum height
- Selects: Styled dropdown
- Labels: Bold, dark text

### Navigation
- Active page: Underline indicator
- Hover: Color change to red
- Mobile: Slide-out menu

### Cards
- Product cards: Border, hover lift
- Info cards: Background color
- Team cards: Center aligned, icons

---

## 11. Responsive Grid System

```
Desktop (1200px+)
├── 4-column grid
├── 3-column grid
└── 2-column grid

Tablet (769px - 1199px)
├── 3-column grid
├── 2-column grid
└── 1-2 column grid

Mobile (< 768px)
└── 1-column grid
    └── 2 for some sections
```

---

## 12. Accessibility Features

- Semantic HTML5 markup
- Proper heading hierarchy
- Form labels for all inputs
- Color contrast compliance
- Touch-friendly button sizes
- Keyboard navigation support

---

**Wireframe Version:** 1.0  
**Created:** May 2026  
**Framework:** Responsive Grid/Flexbox  
**Browser Support:** All modern browsers
