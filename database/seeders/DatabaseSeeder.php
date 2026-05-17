<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Journal;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Products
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

        foreach ($products as $prod) {
            Product::firstOrCreate(['slug' => $prod['slug']], $prod);
        }

        // 2. Seed Journals
        $journals = [
            [
                'title' => 'Jasmine and Oud: A Symphony of Contrasts',
                'slug' => 'jasmine-and-oud-symphony',
                'category' => 'BEHIND THE SCENT',
                'read_time' => '5 MIN READ',
                'image' => 'images/jasmine-and-oud-hd.png',
                'excerpt' => 'Discover how our master perfumers balance the delicate fragility of night-blooming jasmine with the dark, resinous depth of aged agarwood.',
                'content' => 'This profound exploration enters the sacred groves of old world perfumery, where the delicate, night-blooming jasmine flowers are picked at dawn when their nectar is at its absolute sweetest. We then trace how this sweet botanical nectar meets aged Cambodian Oud oil, steam-distilled and matured in dark glass casks for over seven years. The result is a scent profile of absolute, high-fidelity luxury - a majestic composition that blends floral royalty with raw primeval power.'
            ],
            [
                'title' => 'The Alchemy of Distillation',
                'slug' => 'the-alchemy-of-distillation',
                'category' => 'CRAFTSMANSHIP',
                'read_time' => '8 MIN READ',
                'image' => 'images/alchemy-distillation-hd.png',
                'excerpt' => 'A rare look into our extraction facilities in Grasse, where ancient copper stills meet modern precision engineering.',
                'content' => 'Steam distillation is the heart of luxury perfumery. In this editorial, we investigate the precise physics and ancient alchemy of wood extraction. By channeling high-pressure water vapor through copper coils, the essential resin within precious bark is separated, cooling into pure liquid gold. It is a slow, meditative process requiring up to seventy-two hours of constant, highly-focused temperature management to avoid scorching the pure organic botanical elements.'
            ],
            [
                'title' => 'Finding Your Signature Note',
                'slug' => 'finding-your-signature-note',
                'category' => 'GUIDE',
                'read_time' => '4 MIN READ',
                'image' => 'images/signature-note-hd.png',
                'excerpt' => 'An expert guide to navigating olfactory families and discovering the fragrance that perfectly amplifies your personal aura.',
                'content' => 'Identifying your signature note is an intimate masterclass in self-reflection. Fragrances react uniquely with your skin pH, temperature, and natural lipid layers. We walk you through the four core families - Fresh, Floral, Woody, and Oriental - helping you decode the dry-down qualities and sillage intensity that align perfectly with your personal identity.'
            ],
            [
                'title' => 'Sandalwood Origins',
                'slug' => 'sandalwood-origins',
                'category' => 'SOURCING',
                'read_time' => '6 MIN READ',
                'image' => 'images/sandalwood-origins-hd.png',
                'excerpt' => 'Journey with us to Mysore, India, as we explore the sustainable harvesting practices behind our signature creamy base notes.',
                'content' => 'Journey with us deep into the sacred, mist-veiled forests of Mysore, India, home to the absolute finest Santalum album in existence. We profile the local families who have sustainably protected these groves for generations. The wood can only be harvested once the tree reaches at least thirty years of maturity, allowing the heartwood to accumulate its dense, signature milky-cream fragrance oils that wrap around you like a cocoon.'
            ],
        ];

        foreach ($journals as $journal) {
            Journal::firstOrCreate(['slug' => $journal['slug']], $journal);
        }
    }
}
