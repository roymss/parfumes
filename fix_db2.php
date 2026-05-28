<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Journal;

$journals = Journal::orderBy("id")->get();

$texts = [
    "This profound exploration enters the sacred groves of old world perfumery, where the delicate, night-blooming jasmine flowers are picked at dawn when their nectar is at its absolute sweetest. We then trace how this sweet botanical nectar meets aged Cambodian Oud oil, steam-distilled and matured in dark glass casks for over seven years. The result is a scent profile of absolute, high-fidelity luxury - a majestic composition that blends floral royalty with raw primeval power.",
    "Steam distillation is the heart of luxury perfumery. In this editorial, we investigate the precise physics and ancient alchemy of wood extraction. By channeling high-pressure water vapor through copper coils, the essential resin within precious bark is separated, cooling into pure liquid gold. It is a slow, meditative process requiring up to seventy-two hours of constant, highly-focused temperature management to avoid scorching the pure organic botanical elements.",
    "Identifying your signature note is an intimate masterclass in self-reflection. Fragrances react uniquely with your skin pH, temperature, and natural lipid layers. We walk you through the four core families - Fresh, Floral, Woody, and Oriental - helping you decode the dry-down qualities and sillage intensity that align perfectly with your personal identity.",
    "Journey with us deep into the sacred, mist-veiled forests of Mysore, India, home to the absolute finest Santalum album in existence. We profile the local families who have sustainably protected these groves for generations. The wood can only be harvested once the tree reaches at least thirty years of maturity, allowing the heartwood to accumulate its dense, signature milky-cream fragrance oils that wrap around you like a cocoon.",
    "True fragrance appreciation requires mastering the elite terminology. We define sillage (the trailing scent path left behind by a wearer), dry-down (the final phase of fragrance maturation as it reacts with the skin hours after application), and accords (a unique blend of multiple distinct notes that forms a unified scent profile). Master this nomenclature to elevate your olfactory identity."
];

foreach ($journals as $index => $journal) {
    if (isset($texts[$index])) {
        $journal->content = $texts[$index];
        $journal->save();
    }
}
echo "Database updated successfully.\n";
