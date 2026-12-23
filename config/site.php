<?php
/**
 * Ambika Industries - Static Site Configuration
 * Exact verified details from the official Ambika Industries visiting card.
 * Frontend-only configuration (no database, API, or auth).
 */

define('SITE_NAME', 'Ambika Industries');
define('SITE_TAGLINE', 'Quality And Perfection');
define('SITE_SUBTITLE', 'Manufacturer of SS Pipe');
define('SITE_GSTIN', '24ABUFA2769F1Z6');
define('BASE_URL', '/ambika-industries');

// Brand assets extracted from the original visiting card
define('SITE_LOGO_ICON', 'assets/images/branding/logo-icon.png');
define('SITE_LOGO_FULL', 'assets/images/branding/ambika-logo.png');
define('SITE_FAVICON', 'assets/images/branding/favicon.png');

// Exact Ambika Industries contact details from visiting card
$siteContact = [
    'contacts' => [
        [
            'name'       => 'Dineshbhai Vora',
            'phone'      => '+91 85019 82460',
            'phone_href' => 'tel:+918501982460',
            'whatsapp'   => '918501982460',
        ],
        [
            'name'       => 'Bhavin Vora',
            'phone'      => '+91 70325 55528',
            'phone_href' => 'tel:+917032555528',
            'whatsapp'   => '917032555528',
        ],
    ],
    // Primary shorthand fields kept for backwards compatibility across partials
    'phone'          => '+91 85019 82460',
    'phone_href'     => 'tel:+918501982460',
    'phone_2'        => '+91 70325 55528',
    'phone_2_href'   => 'tel:+917032555528',
    'whatsapp'       => '917032555528',
    'whatsapp_text'  => 'Hello Ambika Industries, I would like to enquire about stainless steel pipes.',
    'email'          => 'ambikaindustries2021@gmail.com',
    'gstin'          => '24ABUFA2769F1Z6',
    'address'        => 'Survey No. 130/3-4, Plot No. 9, Near Adhir Technocast, Opp. 133 KV Substation, Padavla-Veraval Road, Padavla G.I.D.C., Rajkot, Gujarat – 360024.',
    'address_short'  => 'Padavla G.I.D.C., Rajkot, Gujarat – 360024',
    'maps_url'       => 'https://maps.app.goo.gl/LectWC8jS1wkTWEr8',
    'maps_embed'     => 'https://www.google.com/maps?q=22.1529125,70.8223771&z=18&output=embed',
    'hours'          => 'Mon - Sat: 9:00 AM - 7:00 PM',
];

// Primary public navigation (based on Om Shiv Steel reference + Blog)
$publicNav = [
    ['label' => 'Home',     'url' => 'index.php',    'key' => 'home'],
    ['label' => 'About Us', 'url' => 'about.php',    'key' => 'about'],
    ['label' => 'Products', 'url' => 'products.php', 'key' => 'products'],
    ['label' => 'Gallery',  'url' => 'gallery.php',  'key' => 'gallery'],
    ['label' => 'Blog',     'url' => 'blog.php',     'key' => 'blog'],
    ['label' => 'Contact',  'url' => 'contact.php',  'key' => 'contact'],
];

// Reference stainless steel product categories (9 core lines)
$productCategories = [
    [
        'slug' => 'ss-square-pipe',
        'name' => 'Stainless Steel Square Pipe',
        'desc' => 'Precision-welded SS square pipes in 202 & 304 grades for fabrication, railings, and architectural structures.',
        'icon' => 'bi-square',
        'tag'  => 'Structural',
    ],
    [
        'slug' => 'ss-round-pipe',
        'name' => 'Stainless Steel Round Pipe',
        'desc' => 'High-finish SS round pipes for furniture, curtain rods, handrails, and industrial fluid applications.',
        'icon' => 'bi-circle',
        'tag'  => 'Best Seller',
    ],
    [
        'slug' => 'mirror-finish-sheet',
        'name' => 'No. 8 Mirror Finish Sheet',
        'desc' => 'Reflective polished stainless steel sheets suited for interiors, elevators, cladding, and decorative work.',
        'icon' => 'bi-layers',
        'tag'  => 'Decorative',
    ],
    [
        'slug' => 'ss-round-slotted',
        'name' => 'S.S. Round Slotted Pipe',
        'desc' => 'Durable round slotted tubing engineered for glass railing systems, balconies, and modern staircases.',
        'icon' => 'bi-disc',
        'tag'  => 'Railing',
    ],
    [
        'slug' => 'ss-square-slotted',
        'name' => 'S.S. Square Slotted Pipe',
        'desc' => 'Clean-edged square slotted pipes providing rigid glass mounting for commercial and residential railings.',
        'icon' => 'bi-bounding-box',
        'tag'  => 'Railing',
    ],
    [
        'slug' => 'ss-round-square-bar',
        'name' => 'Stainless Round & Square Bar',
        'desc' => 'Solid SS round and square bars offering superior strength, machinability, and corrosion resistance.',
        'icon' => 'bi-dash-lg',
        'tag'  => 'Industrial',
    ],
    [
        'slug' => 'ss-angle',
        'name' => 'Stainless Steel Angle',
        'desc' => 'Equal and unequal stainless steel L-angles ideal for frames, supports, brackets, and structural fabrication.',
        'icon' => 'bi-arrows-angle-expand',
        'tag'  => 'Fabrication',
    ],
    [
        'slug' => 'ss-flat-bar-patti',
        'name' => 'Stainless Steel Flat Bar & Patti',
        'desc' => 'Consistent-thickness SS flat bars and patti strips for grills, gates, brackets, and trim assemblies.',
        'icon' => 'bi-distribute-horizontal',
        'tag'  => 'General Use',
    ],
    [
        'slug' => 'pvd-slotted-pipe',
        'name' => 'PVD (Gold & Rose Gold) Slotted Pipe',
        'desc' => 'Premium PVD-coated gold and rose gold slotted pipes delivering luxury aesthetics with lasting durability.',
        'icon' => 'bi-stars',
        'tag'  => 'Premium',
    ],
];

