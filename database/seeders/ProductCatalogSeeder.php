<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categoryImages = [
                'ai/t-shirts.png',
                'ai/hoodies.png',
                'ai/jackets.png',
                'ai/pants.png',
                'ai/shorts.png',
                'ai/caps.png',
                'ai/bags.png',
                'ai/accessories.png',
            ];

            $categories = [
                'T-Shirts' => [
                    'image' => $categoryImages[0],
                    'products' => [
                        ['Essential Box Logo Tee', 189000, 159000, 'Cotton jersey tee with clean STRGHTAHEAD box logo.', 'Daily cotton tee with a regular fit, ribbed neckline, and streetwear-ready graphic placement.', true],
                        ['Forward Motion Graphic Tee', 229000, 199000, 'Graphic tee with bold forward motion artwork.', 'Midweight cotton tee designed for daily rotation with printed front and back artwork.', true],
                        ['Core Oversized Tee Black', 249000, null, 'Oversized black tee with subtle chest mark.', 'Heavy cotton oversized tee with dropped shoulders and minimal STRGHTAHEAD identity.', false],
                        ['Core Oversized Tee White', 249000, null, 'Oversized white tee for a clean layered outfit.', 'Heavy cotton oversized tee made for loose styling, layering, and everyday wear.', false],
                        ['After Hours Washed Tee', 279000, 239000, 'Garment-washed tee with vintage finish.', 'Soft washed cotton tee with a faded tone, relaxed shape, and durable screen print.', true],
                        ['Straight Path Pocket Tee', 219000, null, 'Pocket tee with woven label detail.', 'Everyday pocket tee featuring a clean silhouette and small woven STRGHTAHEAD label.', false],
                    ],
                ],
                'Hoodies' => [
                    'image' => $categoryImages[1],
                    'products' => [
                        ['Heavyweight Pullover Hoodie', 499000, 429000, 'Fleece pullover hoodie with roomy front pocket.', 'Thick fleece hoodie with relaxed fit, rib cuffs, and tonal STRGHTAHEAD embroidery.', true],
                        ['Zip Through Street Hoodie', 529000, null, 'Full-zip hoodie built for easy layering.', 'Soft fleece zip hoodie with metal zipper, kangaroo pockets, and everyday streetwear fit.', false],
                        ['Washed Logo Hoodie', 559000, 489000, 'Washed hoodie with lived-in color texture.', 'Premium fleece hoodie with garment wash, oversized hood, and printed logo artwork.', true],
                        ['Minimal Script Hoodie', 469000, null, 'Clean hoodie with small script embroidery.', 'A quiet staple hoodie for cooler days, built with brushed inner fleece and clean finishing.', false],
                        ['Night Run Reflective Hoodie', 599000, 529000, 'Hoodie with reflective detail for low-light wear.', 'Comfort hoodie with reflective STRGHTAHEAD hit, drawcord hood, and relaxed street fit.', true],
                        ['Panel Fleece Hoodie', 549000, null, 'Paneled fleece hoodie with utility-inspired lines.', 'Structured hoodie with contrast paneling, ribbed hem, and a warm brushed interior.', false],
                    ],
                ],
                'Jackets' => [
                    'image' => $categoryImages[2],
                    'products' => [
                        ['Coach Jacket Black', 649000, 579000, 'Lightweight coach jacket with snap buttons.', 'Water-resistant coach jacket with clean branding, soft lining, and easy outerwear fit.', true],
                        ['Nylon Track Jacket', 699000, null, 'Nylon jacket with sporty street silhouette.', 'Lightweight track jacket with stand collar, contrast piping, and secure side pockets.', false],
                        ['Utility Field Jacket', 849000, 749000, 'Field jacket with multi-pocket storage.', 'Durable cotton blend field jacket built with practical pockets and relaxed layering room.', true],
                        ['Denim Work Jacket', 799000, null, 'Workwear-inspired denim jacket.', 'Medium-weight denim jacket with structured shape, metal buttons, and STRGHTAHEAD patch.', false],
                        ['Bomber Jacket Olive', 899000, 799000, 'Olive bomber jacket with ribbed trims.', 'Street-ready bomber with padded lining, sleeve pocket, and clean logo embroidery.', true],
                        ['Rain Shell Jacket', 759000, null, 'Packable rain shell for unpredictable weather.', 'Light rain shell with adjustable hood, elastic cuffs, and breathable mesh lining.', false],
                    ],
                ],
                'Pants' => [
                    'image' => $categoryImages[3],
                    'products' => [
                        ['Cargo Pants Black', 549000, 479000, 'Relaxed cargo pants with utility pockets.', 'Cotton twill cargo pants with adjustable waist tabs, roomy pockets, and tapered leg.', true],
                        ['Cargo Pants Olive', 549000, null, 'Olive cargo pants with outdoor utility feel.', 'Durable cargo pants with relaxed thigh, tapered opening, and reinforced pocket details.', false],
                        ['Straight Denim Pants', 599000, 529000, 'Straight fit denim for everyday wear.', 'Classic straight denim with medium wash, five-pocket layout, and durable stitching.', true],
                        ['Nylon Parachute Pants', 579000, null, 'Lightweight nylon pants with adjustable hem.', 'Roomy nylon pants with drawcord waist and hem, built for active street styling.', false],
                        ['Relaxed Chino Pants', 499000, 449000, 'Clean chino pants with relaxed fit.', 'Cotton chino pants made for polished casual outfits with a comfortable straight cut.', false],
                        ['Tech Tapered Pants', 629000, null, 'Tapered tech pants with stretch comfort.', 'Technical fabric pants with zip pockets, articulated knee, and easy movement.', true],
                    ],
                ],
                'Shorts' => [
                    'image' => $categoryImages[4],
                    'products' => [
                        ['Everyday Sweat Shorts', 299000, 249000, 'Fleece sweat shorts for relaxed daily wear.', 'Soft fleece shorts with elastic waist, drawcord, and small embroidered logo.', true],
                        ['Nylon Trail Shorts', 329000, null, 'Quick-dry nylon shorts with casual utility.', 'Lightweight nylon shorts with mesh lining, secure pocket, and easy summer fit.', false],
                        ['Cargo Utility Shorts', 379000, 329000, 'Cargo shorts with practical side pockets.', 'Cotton twill shorts with utility pockets and a relaxed above-knee silhouette.', true],
                        ['Basketball Mesh Shorts', 349000, null, 'Breathable mesh shorts with sporty energy.', 'Double-layer mesh shorts with elastic waistband and bold STRGHTAHEAD side hit.', false],
                        ['Washed Denim Shorts', 399000, null, 'Denim shorts with washed finish.', 'Relaxed denim shorts with vintage wash, five-pocket build, and clean hem finish.', false],
                        ['Core Training Shorts', 319000, 279000, 'Stretch shorts for light training and travel.', 'Flexible shorts with simple branding, zip pocket, and breathable performance fabric.', true],
                    ],
                ],
                'Caps' => [
                    'image' => $categoryImages[5],
                    'products' => [
                        ['Classic Logo Cap', 179000, 149000, 'Six-panel cap with embroidered logo.', 'Adjustable cotton twill cap with curved brim and front STRGHTAHEAD embroidery.', true],
                        ['Washed Dad Cap', 189000, null, 'Soft washed dad cap with vintage look.', 'Low-profile dad cap with faded finish, metal buckle, and tonal embroidery.', false],
                        ['Nylon Camp Cap', 219000, 189000, 'Lightweight camp cap for daily movement.', 'Five-panel nylon cap with adjustable strap and small woven front label.', true],
                        ['Corduroy Script Cap', 229000, null, 'Corduroy cap with script branding.', 'Textured corduroy cap with curved brim and embroidered STRGHTAHEAD script.', false],
                        ['Trucker Cap Black', 199000, null, 'Mesh-back trucker cap with bold patch.', 'Structured trucker cap with breathable mesh back and front logo patch.', false],
                        ['Runner Panel Cap', 239000, 209000, 'Panel cap with lightweight runner shape.', 'Breathable panel cap with quick-dry fabric, reflective tab, and secure fit.', true],
                    ],
                ],
                'Bags' => [
                    'image' => $categoryImages[6],
                    'products' => [
                        ['Utility Crossbody Bag', 349000, 299000, 'Compact crossbody bag with organized pockets.', 'Daily crossbody with adjustable strap, zip compartments, and durable nylon shell.', true],
                        ['Everyday Tote Bag', 249000, null, 'Canvas tote with sturdy shoulder straps.', 'Heavy canvas tote bag with roomy interior and printed STRGHTAHEAD artwork.', false],
                        ['Mini Sling Bag', 279000, 239000, 'Small sling bag for essentials.', 'Compact sling with front zip pocket, adjustable strap, and easy access compartments.', true],
                        ['Rolltop Backpack', 599000, null, 'Rolltop backpack with weather-ready storage.', 'Structured backpack with laptop sleeve, rolltop closure, and side bottle pocket.', false],
                        ['Travel Duffle Bag', 699000, 629000, 'Duffle bag for weekend trips and gym days.', 'Roomy duffle with shoulder strap, shoe compartment, and reinforced handles.', true],
                        ['Packable Shopper Bag', 199000, null, 'Light shopper bag that folds small.', 'Reusable shopper with lightweight ripstop fabric and compact packable pouch.', false],
                    ],
                ],
                'Accessories' => [
                    'image' => $categoryImages[7],
                    'products' => [
                        ['Logo Socks 2 Pack', 129000, 99000, 'Two-pack crew socks with logo jacquard.', 'Comfort crew socks with ribbed cuff, cushioned footbed, and woven logo detail.', true],
                        ['Webbing Belt Black', 159000, null, 'Adjustable webbing belt with metal buckle.', 'Durable belt with woven strap, metal buckle, and clean STRGHTAHEAD label.', false],
                        ['Keychain Strap', 89000, null, 'Short keychain strap with woven branding.', 'Easy everyday key strap with metal ring and durable woven logo construction.', false],
                        ['Beanie Knit Hat', 199000, 169000, 'Warm knit beanie with folded cuff.', 'Soft rib knit beanie with woven front label and comfortable stretch fit.', true],
                        ['Bandana Graphic Scarf', 149000, null, 'Graphic bandana scarf for styling accents.', 'Cotton bandana with printed artwork, clean edges, and multiple styling options.', false],
                        ['Wallet Card Holder', 219000, 189000, 'Slim card holder with compact storage.', 'Minimal card holder with several slots, durable finish, and debossed logo.', true],
                    ],
                ],
            ];

            foreach ($categories as $categoryName => $categoryData) {
                $category = $this->saveCategory($categoryName, $categoryData['image']);

                foreach ($categoryData['products'] as $index => $productData) {
                    [$name, $regularPrice, $salePrice, $shortDescription, $description, $featured] = $productData;
                    $fullName = 'STRGHTAHEAD '.$name;
                    $image = 'ai/'.Str::slug($fullName).'.png';
                    $skuPrefix = Str::upper(Str::substr(Str::slug($categoryName, ''), 0, 3));

                    $this->saveProduct([
                        'name' => $fullName,
                        'category_id' => $category->id,
                        'short_description' => $shortDescription,
                        'description' => $description,
                        'regular_price' => $regularPrice,
                        'sale_price' => $salePrice,
                        'SKU' => sprintf('SA-%s-%03d', $skuPrefix, $index + 1),
                        'stock_status' => 'instock',
                        'featured' => $featured,
                        'quantity' => 18 + ($index % 28),
                        'image' => $image,
                        'images' => $image,
                    ]);
                }
            }
        });
    }

    private function saveCategory(string $name, ?string $image): Category
    {
        $category = Category::firstOrNew(['slug' => Str::slug($name)]);
        $category->name = $name;
        $category->image = $image ?: $category->image;
        $category->save();

        return $category;
    }

    private function saveProduct(array $data): Product
    {
        $product = Product::firstOrNew(['slug' => Str::slug($data['name'])]);
        $product->name = $data['name'];
        $product->category_id = $data['category_id'];
        $product->short_description = $data['short_description'];
        $product->description = $data['description'];
        $product->regular_price = $data['regular_price'];
        $product->sale_price = $data['sale_price'];
        $product->SKU = $data['SKU'];
        $product->stock_status = $data['stock_status'];
        $product->featured = $data['featured'];
        $product->quantity = $data['quantity'];
        $product->image = $data['image'];
        $product->images = $data['images'];
        $product->save();

        return $product;
    }
}
