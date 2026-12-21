<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoCatalogSeeder extends Seeder
{
    /** Seed the catalogue from the product and slide images already in public/uploads. */
    public function run(): void
    {
        $now = now();

        $categories = [
            ['Robes', '1744382245.png'],
            ['Vêtements homme', '1744382414.png'],
            ['Jeans & pantalons', '1744383244.png'],
            ['Ensembles sportswear', '1744384245.png'],
            ['Pulls & sweats', '1744383859.png'],
            ['Tops & t-shirts', '1744382499.png'],
        ];

        foreach ($categories as [$name, $image]) {
            DB::table('categories')->updateOrInsert(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'image' => $image, 'parent_id' => null, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $brands = [
            ['Éclat', '1743512027.jpg'],
            ['Atelier Mode', '1743559597.png'],
            ['Luna Paris', '1743559612.jpg'],
            ['Nova Collection', '1744384426.jpg'],
        ];

        foreach ($brands as [$name, $image]) {
            DB::table('brands')->updateOrInsert(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'image' => $image, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $categoryIds = DB::table('categories')->pluck('id', 'slug');
        $brandIds = DB::table('brands')->pluck('id', 'slug');

        // The first six legacy files are icons rather than product photographs.
        DB::table('products')->whereIn('image', [
            '1743626821.png', '1743626861.png', '1743628666.png',
            '1743629508.png', '1744048011.png', '1744048141.png',
        ])->delete();

        $products = [
            ['Robe imprimée azur', 'robes', 'luna-paris', '1744385411.png', 199.00, 159.00],
            ['Robe courte à volants rose', 'robes', 'nova-collection', '1744387704.png', 189.00, 149.00],
            ['Veste universitaire homme', 'vetements-homme', 'eclat', '1744388244.png', 179.00, 139.00],
            ['Jean baggy homme', 'jeans-pantalons', 'atelier-mode', '1744388573.jpg', 149.00, null],
            ['Ensemble de survêtement gris', 'ensembles-sportswear', 'luna-paris', '1744389265.png', 119.00, 89.00],
            ['Veste de survêtement zippée', 'ensembles-sportswear', 'nova-collection', '1744389274.png', 109.00, null],
            ['Jogging gris à bandes', 'ensembles-sportswear', 'eclat', '1744389315.png', 95.00, 75.00],
            ['Robe longue fleurie bleu azur', 'robes', 'atelier-mode', '1744389755.png', 199.00, 159.00],
            ['Jean large déchiré', 'jeans-pantalons', 'luna-paris', '1744390330.png', 129.00, null],
            ['Gilet maille bleu ciel', 'pulls-sweats', 'nova-collection', '1744390646.jpg', 99.00, 79.00],
            ['Sweat California vert', 'pulls-sweats', 'eclat', '1744392219.png', 79.00, 59.00],
            ['T-shirt graphique beige', 'tops-t-shirts', 'atelier-mode', '1744392709.png', 69.00, null],
            ['Sweat à capuche noir homme', 'vetements-homme', 'luna-paris', '1744393670.png', 109.00, 85.00],
            ['Robe longue fleurie bleu royal', 'robes', 'nova-collection', '1744399246.png', 199.00, 159.00],
            ['Robe courte à volants rose - édition 2', 'robes', 'eclat', '1744399475.png', 189.00, 149.00],
            ['Veste universitaire bleu marine', 'vetements-homme', 'atelier-mode', '1744399756.png', 179.00, 139.00],
            ['Jean baggy bleu homme', 'jeans-pantalons', 'luna-paris', '1744399916.jpg', 149.00, 119.00],
            ['Ensemble de survêtement gris - édition 2', 'ensembles-sportswear', 'nova-collection', '1744400118.png', 119.00, 89.00],
            ['Jean large déchiré bleu', 'jeans-pantalons', 'eclat', '1744400293.png', 129.00, 99.00],
            ['Gilet nuage bleu', 'pulls-sweats', 'atelier-mode', '1744400408.jpg', 99.00, 79.00],
            ['Sweat California kaki', 'pulls-sweats', 'luna-paris', '1744400558.png', 79.00, 59.00],
            ['T-shirt graphique oversize', 'tops-t-shirts', 'nova-collection', '1744400662.png', 69.00, null],
            ['Hoodie noir classique', 'vetements-homme', 'eclat', '1744401205.png', 109.00, 85.00],
        ];

        foreach ($products as $index => [$name, $category, $brand, $image, $regularPrice, $salePrice]) {
            $galleryImage = pathinfo($image, PATHINFO_FILENAME).'-1.'.pathinfo($image, PATHINFO_EXTENSION);
            if (! file_exists(public_path('uploads/products/'.$galleryImage))) {
                $galleryImage = $image;
            }

            DB::table('products')->updateOrInsert(
                ['image' => $image],
                [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'short_description' => 'Une pièce sélectionnée pour compléter votre garde-robe.',
                    'description' => 'Article de démonstration ajouté à partir des visuels du catalogue. Disponible en plusieurs tailles selon le stock.',
                    'regular_price' => $regularPrice,
                    'sale_price' => $salePrice,
                    'SKU' => 'DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'stock_status' => 'instock',
                    'quantity' => 12 + ($index % 9),
                    'featured' => $index < 12,
                    'image' => $image,
                    'images' => $galleryImage,
                    'category_id' => $categoryIds[$category],
                    'brand_id' => $brandIds[$brand],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        $slides = [
            ['Nouvelle collection', 'Élégance', 'au quotidien', '1744271737.png'],
            ['Tendances', 'Style', 'printemps-été', '1744379508.png'],
            ['Sélection exclusive', 'Robes', 'de cérémonie', '1744379602.png'],
            ['Collection capsule', 'Une allure', 'qui vous ressemble', '1744380256.png'],
            ['Nouveautés', 'Mode', 'féminine', '1744400905.png'],
            ['Offre du moment', 'Jusqu’à -30 %', 'sur une sélection', '1744401378.png'],
            ['À découvrir', 'Nos pièces', 'incontournables', '1744401494.png'],
        ];

        foreach ($slides as [$tagline, $title, $subtitle, $image]) {
            DB::table('slides')->updateOrInsert(
                ['image' => $image],
                ['tagline' => $tagline, 'title' => $title, 'subtitle' => $subtitle, 'link' => '/shop', 'status' => true, 'updated_at' => $now, 'created_at' => $now]
            );
        }
    }
}
