<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display all available products (Catalog page)
     */
    public function index()
    {
        $products = [
            [
                'name' => 'Amber Nuit',
                'slug' => 'amber-nuit',
                'family' => 'ORIENTAL',
                'note' => 'WOODY • ORIENTAL',
                'price' => 240.00,
                'image' => 'images/amber-nuit-featured.png',
                'description' => 'A sophisticated blend of warm amber, bergamot, and Turkish rose absolute.'
            ],
            [
                'name' => 'Gold Rose',
                'slug' => 'gold-rose',
                'family' => 'FLORAL',
                'note' => 'FLORAL • RADIANT',
                'price' => 285.00,
                'image' => 'images/gold-rose-featured.png',
                'description' => 'Infused with 24k gold leaf particles and Damask rose absolute.'
            ],
            [
                'name' => 'Sandalwood Silk',
                'slug' => 'sandalwood-silk',
                'family' => 'WOODY',
                'note' => 'WOODY • POWDERY',
                'price' => 195.00,
                'image' => 'images/sandalwood-silk-featured.png',
                'description' => 'Indian sandalwood meets soft white musk and a hint of vanilla bean.'
            ],
            [
                'name' => 'Rose Royale',
                'slug' => 'rose-royale',
                'family' => 'FLORAL',
                'note' => 'FLORAL • MAJESTIC',
                'price' => 210.00,
                'image' => 'images/rose-royale.png',
                'description' => 'A velvety bouquet of tea roses, light musk, and warm amber accents.'
            ],
            [
                'name' => 'Noir Patchouli',
                'slug' => 'noir-patchouli',
                'family' => 'WOODY',
                'note' => 'WOODY • MYSTERIOUS',
                'price' => 265.00,
                'image' => 'images/noir-patchouli.png',
                'description' => 'Intense dark patchouli layered with cocoa beans and deep incense roots.'
            ],
            [
                'name' => 'Bergamot Bloom',
                'slug' => 'bergamot-bloom',
                'family' => 'FRESH',
                'note' => 'FRESH • CITRUS',
                'price' => 195.00,
                'image' => 'images/bergamot-bloom.png',
                'description' => 'Crisp Italian bergamot infused with orange blossoms and vetiver.'
            ]
        ];

        return view('products', compact('products'));
    }

    /**
     * Display interactive product detail page (Figma node 1:512)
     */
    public function show($slug)
    {
        // Simple mock repository lookup
        $products = [
            'amber-nuit' => [
                'name' => 'Amber Nuit',
                'collection' => 'LES EXCLUSIFS',
                'base_price' => 240.00,
                'description' => 'A sophisticated blend of warm amber, crisp Italian bergamot, and delicate Turkish rose. Amber Nuit captures the mysterious allure of the twilight hour, balancing solar radiance with the deep, velvety shadows of the Orient.',
                'images' => [
                    'hero' => 'images/thumb-1.png',
                    'thumbnails' => [
                        'images/thumb-1.png',
                        'images/thumb-2.png',
                        'images/thumb-3.png',
                        'images/thumb-4.png',
                    ]
                ],
                'olfactory_pyramid' => [
                    'top' => [
                        'label' => 'TOP NOTES',
                        'items' => ['Bergamot', 'Pink Pepper'],
                        'color' => '#D4AF37'
                    ],
                    'heart' => [
                        'label' => 'HEART NOTES',
                        'items' => ['Turkish Rose', 'Amber'],
                        'color' => '#735C00'
                    ],
                    'base' => [
                        'label' => 'BASE NOTES',
                        'items' => ['Patchouli', 'Cedarwood'],
                        'color' => '#1B1C18'
                    ]
                ],
                'sizes' => [
                    ['volume' => '30ML', 'price' => 160.00, 'active' => false],
                    ['volume' => '50ML', 'price' => 240.00, 'active' => true],
                    ['volume' => '100ML', 'price' => 320.00, 'active' => false]
                ],
                'details' => [
                    'ingredients' => 'Alcohol Denat., Parfum (Fragrance), Aqua (Water), Limonene, Linalool, Coumarin, Citronellol, Geraniol, Ethylhexyl Methoxycinnamate, Butyl Methoxydibenzoylmethane, Ethylhexyl Salicylate, Citral, Benzyl Benzoate, Eugenol, Farnesol, BHT, Tocopherol, CI 19140 (Yellow 5), CI 14700 (Red 4), CI 42090 (Blue 1).',
                    'shipping_returns' => 'Enjoy complimentary standard shipping and returns on all orders. Standard delivery arrives within 3-5 business days. Express shipping options are available at checkout for an additional fee. Unopened items in their original packaging can be returned within 30 days of purchase for a full refund.'
                ]
            ],
            'gold-rose' => [
                'name' => 'Gold Rose',
                'collection' => 'LES EXCLUSIFS',
                'base_price' => 285.00,
                'description' => 'The ultimate tribute to the queen of flowers. Infused with 24k gold leaf particles and Damask rose absolute for unparalleled radiance and an absolute majestic feel.',
                'images' => [
                    'hero' => 'images/gold-rose-featured.png',
                    'thumbnails' => [
                        'images/gold-rose-featured.png',
                        'images/rose-royale.png',
                    ]
                ],
                'olfactory_pyramid' => [
                    'top' => [
                        'label' => 'TOP NOTES',
                        'items' => ['Damask Rose', 'Saffron'],
                        'color' => '#D4AF37'
                    ],
                    'heart' => [
                        'label' => 'HEART NOTES',
                        'items' => ['24K Gold Dust', 'Ambergris'],
                        'color' => '#735C00'
                    ],
                    'base' => [
                        'label' => 'BASE NOTES',
                        'items' => ['Patchouli', 'Oud'],
                        'color' => '#1B1C18'
                    ]
                ],
                'sizes' => [
                    ['volume' => '30ML', 'price' => 190.00, 'active' => false],
                    ['volume' => '50ML', 'price' => 285.00, 'active' => true],
                    ['volume' => '100ML', 'price' => 380.00, 'active' => false]
                ],
                'details' => [
                    'ingredients' => 'Alcohol Denat., Damask Rose Extract, Parfum, 24K Gold Leaf Particles, Linalool, Saffron resin extract, Aqua (Water), Limonene, Evernia Prunastri (Oakmoss) Extract.',
                    'shipping_returns' => 'Exclusive shipping and returns. Delivered signature required in an elegant hand-made wood chest.'
                ]
            ],
            'sandalwood-silk' => [
                'name' => 'Sandalwood Silk',
                'collection' => 'LES EXCLUSIFS',
                'base_price' => 195.00,
                'description' => 'A creamy, comforting scent that wraps around you like fine silk. Indian sandalwood meets white musk and a hint of vanilla bean.',
                'images' => [
                    'hero' => 'images/sandalwood-silk-featured.png',
                    'thumbnails' => [
                        'images/sandalwood-silk-featured.png',
                        'images/bergamot-bloom.png',
                    ]
                ],
                'olfactory_pyramid' => [
                    'top' => [
                        'label' => 'TOP NOTES',
                        'items' => ['Cardamom', 'Violet Leaf'],
                        'color' => '#D4AF37'
                    ],
                    'heart' => [
                        'label' => 'HEART NOTES',
                        'items' => ['Sandalwood', 'Cypress'],
                        'color' => '#735C00'
                    ],
                    'base' => [
                        'label' => 'BASE NOTES',
                        'items' => ['White Musk', 'Vanilla'],
                        'color' => '#1B1C18'
                    ]
                ],
                'sizes' => [
                    ['volume' => '30ML', 'price' => 130.00, 'active' => false],
                    ['volume' => '50ML', 'price' => 195.00, 'active' => true],
                    ['volume' => '100ML', 'price' => 260.00, 'active' => false]
                ],
                'details' => [
                    'ingredients' => 'Alcohol Denat., Indian Sandalwood Resin, Parfum, Cardamom Oil, Vetiverol, White Musk, Vanilla Absolute, Citronellol, Coumarin.',
                    'shipping_returns' => 'Free standard delivery across the globe. Standard delivery timelines apply.'
                ]
            ]
        ];

        // Default fallback to amber-nuit if slug doesn't exist
        $product = $products[$slug] ?? $products['amber-nuit'];

        $recommendations = [
            [
                'name' => 'ROSE ROYALE',
                'price' => 210.00,
                'image' => 'images/rose-royale.png',
                'collection' => 'LES EXCLUSIFS'
            ],
            [
                'name' => 'NOIR PATCHOULI',
                'price' => 265.00,
                'image' => 'images/noir-patchouli.png',
                'collection' => 'LES EXCLUSIFS'
            ],
            [
                'name' => 'BERGAMOT BLOOM',
                'price' => 195.00,
                'image' => 'images/bergamot-bloom.png',
                'collection' => 'LES EXCLUSIFS'
            ]
        ];

        return view('product', compact('product', 'recommendations'));
    }
}
