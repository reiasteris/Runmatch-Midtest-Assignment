<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Shoe;
use Illuminate\Database\Seeder;

/**
 * Imports database/data/RunningShoesDataset.csv (49 shoes) along with product images,
 * store/official links, and Indonesian descriptions from shoes.sql.
 * Safe to run again: rows are matched on brand + model.
 */
class ShoeSeeder extends Seeder
{
    private const MEDIA = [
        'Nike|Alphafly 4' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41531/nike-alphafly-4-25929108-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/alphafly-4-racing-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Racing dari Nike (Alphafly 4) dilengkapi pelat karbon, bobot 188 g, heel drop 8 mm, dan stack 39 mm. Menggunakan midsole ZoomX LT / ZoomX / Air Zoom dengan outsole FastShot (RunRepeat Lab Score: 92/100).',
        ],
        'Nike|Alphafly 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40255/nike-alphafly-3-2-21208136-main.jpg',
            'product_url' => 'https://www.nike.com/id/t/alphafly-3-racing-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Racing dari Nike (Alphafly 3) dilengkapi pelat karbon, bobot 218 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole ZoomX / Air Zoom dengan outsole Fast Shot (RunRepeat Lab Score: 93/100).',
        ],
        'Nike|Vaporfly 4' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40754/nike-vaporfly-4-22860848-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/vaporfly-4-racing-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Racing dari Nike (Vaporfly 4) dilengkapi pelat karbon, bobot 190 g, heel drop 6 mm, dan stack 35 mm. Menggunakan midsole ZoomX dengan outsole blown rubber (RunRepeat Lab Score: 93/100).',
        ],
        'Nike|Zoom Fly 6' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40613/nike-zoom-fly-6-22464236-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/zoom-fly-6-speed-trainer-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Speed Trainer dari Nike (Zoom Fly 6) dilengkapi pelat karbon, bobot 265 g, heel drop 8 mm, dan stack 42 mm. Menggunakan midsole ZoomX / SR-02 dengan outsole thin rubber (RunRepeat Lab Score: 88/100).',
        ],
        'Nike|Pegasus 42' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40858/nike-pegasus-42-24827697-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/pegasus-42-daily-trainer-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Daily Trainer dari Nike (Pegasus 42) tanpa pelat karbon, bobot 300 g, heel drop 10 mm, dan stack 37 mm. Menggunakan midsole ReactX / Air Zoom dengan outsole Waffle outsole / high-abrasion rubber (RunRepeat Lab Score: 80/100).',
        ],
        'Nike|Pegasus 41' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40390/nike-pegasus-41-21635997-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/pegasus-41-daily-trainer-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Daily Trainer dari Nike (Pegasus 41) tanpa pelat karbon, bobot 297 g, heel drop 10 mm, dan stack 37 mm. Menggunakan midsole ReactX / Air Zoom dengan outsole Waffle-inspired rubber (RunRepeat Lab Score: 85/100).',
        ],
        'Nike|Vomero 18' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40615/nike-vomero-18-23005571-1080.jpg',
            'product_url' => 'https://www.nike.com/id/t/vomero-18-max-cushion-shoes',
            'official_url' => 'https://www.nike.com/id/w/running-shoes-37v7jzy7ok',
            'description' => 'Sepatu lari kategori Max Cushion dari Nike (Vomero 18) tanpa pelat karbon, bobot 325 g, heel drop 10 mm, dan stack 46 mm. Menggunakan midsole ZoomX / ReactX dengan outsole Rubber (RunRepeat Lab Score: 90/100).',
        ],
        'adidas|ADIZERO ADIOS PRO 5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41086/adidas-adizero-adios-pro-5-25714379-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/adizero-adios-pro-5.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Racing dari adidas (ADIZERO ADIOS PRO 5) dilengkapi pelat karbon, bobot 177 g, heel drop 4 mm, dan stack 39 mm. Menggunakan midsole LIGHTSTRIKE PRO dengan outsole LIGHTTRAXION / Continental (RunRepeat Lab Score: 91/100).',
        ],
        'adidas|Adizero Adios Pro 4' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40584/adidas-adizero-adios-pro-4-22483965-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/adizero-adios-pro-4.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Racing dari adidas (Adizero Adios Pro 4) dilengkapi pelat karbon, bobot 200 g, heel drop 6 mm, dan stack 39 mm. Menggunakan midsole LIGHTSTRIKE PRO dengan outsole LIGHTTRAXION / Continental (RunRepeat Lab Score: 93/100).',
        ],
        'adidas|Adizero EVO SL 2' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41450/adidas-adizero-evo-sl-2-26108368-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/adizero-evo-sl-2.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Speed Trainer dari adidas (Adizero EVO SL 2) tanpa pelat karbon, bobot 220 g, heel drop 6 mm, dan stack 39 mm. Menggunakan midsole LIGHTSTRIKE PRO dengan outsole Continental / LIGHTTRAXION (RunRepeat Lab Score: 91/100).',
        ],
        'adidas|Adizero EVO SL' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40586/adidas-adizero-evo-sl-22256345-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/adizero-evo-sl.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Speed Trainer dari adidas (Adizero EVO SL) tanpa pelat karbon, bobot 224 g, heel drop 6.5 mm, dan stack 38.5 mm. Menggunakan midsole LIGHTSTRIKE PRO dengan outsole Continental / clear rubber (RunRepeat Lab Score: 94/100).',
        ],
        'adidas|Adizero Boston 13' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40797/adidas-adizero-boston-13-23048569-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/adizero-boston-13.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Speed Trainer dari adidas (Adizero Boston 13) tanpa pelat karbon, bobot 255 g, heel drop 6 mm, dan stack 36 mm. Menggunakan midsole LIGHTSTRIKE PRO / LIGHTSTRIKE dengan outsole LIGHTTRAXION / Continental (RunRepeat Lab Score: 88/100).',
        ],
        'adidas|Terrex Agravic Speed Ultra' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40181/adidas-terrex-agravic-speed-ultra-22624886-1080.jpg',
            'product_url' => 'https://www.adidas.co.id/terrex-agravic-speed-ultra.html',
            'official_url' => 'https://www.adidas.co.id/pria/sepatu/lari.html',
            'description' => 'Sepatu lari kategori Trail dari adidas (Terrex Agravic Speed Ultra) dilengkapi pelat karbon, bobot 270 g, heel drop 8 mm, dan stack 42 mm. Menggunakan midsole LIGHTSTRIKE PRO dengan outsole Continental Rubber (RunRepeat Lab Score: 87/100).',
        ],
        'New Balance|SuperComp Elite v6' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41418/new-balance-super-comp-elite-v-6-25398423-1080.jpg',
            'product_url' => 'https://www.newbalance.co.id/supercomp-elite-v6.html',
            'official_url' => 'https://www.newbalance.co.id/men/shoes/running.html',
            'description' => 'Sepatu lari kategori Racing dari New Balance (SuperComp Elite v6) dilengkapi pelat karbon, bobot 198 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole Infinion Foam dengan outsole Ultrathin grippy outsole (RunRepeat Lab Score: 87/100).',
        ],
        'New Balance|FuelCell SuperComp Elite v5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40806/new-balance-fuel-cell-super-comp-elite-v-5-23658945-1080.jpg',
            'product_url' => 'https://www.newbalance.co.id/fuelcell-supercomp-elite-v5.html',
            'official_url' => 'https://www.newbalance.co.id/men/shoes/running.html',
            'description' => 'Sepatu lari kategori Racing dari New Balance (FuelCell SuperComp Elite v5) dilengkapi pelat karbon, bobot 214.9 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole FuelCell PEBA dengan outsole Lightweight outsole material (1.7 mm) (RunRepeat Lab Score: 85/100).',
        ],
        'New Balance|FuelCell Rebel v5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40829/new-balance-fuel-cell-rebel-v-5-23235196-1080.jpg',
            'product_url' => 'https://www.newbalance.co.id/fuelcell-rebel-v5.html',
            'official_url' => 'https://www.newbalance.co.id/men/shoes/running.html',
            'description' => 'Sepatu lari kategori Speed Trainer dari New Balance (FuelCell Rebel v5) tanpa pelat karbon, bobot 223 g, heel drop 6 mm, dan stack 35 mm. Menggunakan midsole FuelCell PEBA / EVA dengan outsole rubber (RunRepeat Lab Score: 86/100).',
        ],
        'New Balance|Fresh Foam X 1080v14' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40532/new-balance-fresh-foam-x-1080-v-14-22470928-1080.jpg',
            'product_url' => 'https://www.newbalance.co.id/fresh-foam-x-1080v14.html',
            'official_url' => 'https://www.newbalance.co.id/men/shoes/running.html',
            'description' => 'Sepatu lari kategori Max Cushion dari New Balance (Fresh Foam X 1080v14) tanpa pelat karbon, bobot 298 g, heel drop 6 mm, dan stack 38 mm. Menggunakan midsole Fresh Foam X dengan outsole Ndurance / rubber (RunRepeat Lab Score: 83/100).',
        ],
        'New Balance|Fresh Foam X 880v15' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40700/new-balance-fresh-foam-x-880-v-15-22694419-1080.jpg',
            'product_url' => 'https://www.newbalance.co.id/fresh-foam-x-880v15.html',
            'official_url' => 'https://www.newbalance.co.id/men/shoes/running.html',
            'description' => 'Sepatu lari kategori Daily Trainer dari New Balance (Fresh Foam X 880v15) tanpa pelat karbon, bobot 304 g, heel drop 6 mm, dan stack 40 mm. Menggunakan midsole Fresh Foam X dengan outsole NDurance rubber (RunRepeat Lab Score: 82/100).',
        ],
        'Puma|FAST-R NITRO Elite 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40788/puma-fast-r-nitro-elite-3-23761980-1080.jpg',
            'product_url' => 'https://id.puma.com/in/en/pd/fast-r-nitro-elite-3',
            'official_url' => 'https://id.puma.com/in/en/mens/shoes/running',
            'description' => 'Sepatu lari kategori Racing dari Puma (FAST-R NITRO Elite 3) dilengkapi pelat karbon, bobot 170 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole NITROFOAM ELITE dengan outsole PUMAGRIP (RunRepeat Lab Score: 92/100).',
        ],
        'Puma|Deviate NITRO Elite 4' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41113/puma-deviate-nitro-elite-4-25009503-1080.jpg',
            'product_url' => 'https://id.puma.com/in/en/pd/deviate-nitro-elite-4',
            'official_url' => 'https://id.puma.com/in/en/mens/shoes/running',
            'description' => 'Sepatu lari kategori Racing dari Puma (Deviate NITRO Elite 4) dilengkapi pelat karbon, bobot 170 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole NITROFOAM ELITE dengan outsole PUMAGRIP (RunRepeat Lab Score: 89/100).',
        ],
        'Puma|Deviate NITRO Elite 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40422/puma-deviate-nitro-elite-3-22069868-1080.jpg',
            'product_url' => 'https://id.puma.com/in/en/pd/deviate-nitro-elite-3',
            'official_url' => 'https://id.puma.com/in/en/mens/shoes/running',
            'description' => 'Sepatu lari kategori Racing dari Puma (Deviate NITRO Elite 3) dilengkapi pelat karbon, bobot 194 g, heel drop 8 mm, dan stack 40 mm. Menggunakan midsole NITROFOAM ELITE dengan outsole PUMAGRIP (RunRepeat Lab Score: 84/100).',
        ],
        'Puma|Deviate NITRO 4' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41114/puma-deviate-nitro-4-25024941-1080.jpg',
            'product_url' => 'https://id.puma.com/in/en/pd/deviate-nitro-4',
            'official_url' => 'https://id.puma.com/in/en/mens/shoes/running',
            'description' => 'Sepatu lari kategori Speed Trainer dari Puma (Deviate NITRO 4) dilengkapi pelat karbon, bobot 250 g, heel drop 8 mm, dan stack 38 mm. Menggunakan midsole NITROFOAM dengan outsole PUMAGRIP (RunRepeat Lab Score: 85/100).',
        ],
        'Puma|MagMax NITRO 2' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41080/puma-mag-max-nitro-2-24589595-1080.jpg',
            'product_url' => 'https://id.puma.com/in/en/pd/magmax-nitro-2',
            'official_url' => 'https://id.puma.com/in/en/mens/shoes/running',
            'description' => 'Sepatu lari kategori Max Cushion dari Puma (MagMax NITRO 2) tanpa pelat karbon, bobot 275 g, heel drop 8 mm, dan stack 46 mm. Menggunakan midsole NITROFOAM dengan outsole PUMAGRIP (RunRepeat Lab Score: 83/100).',
        ],
        'ASICS|METASPEED SKY TOKYO' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40812/asics-metaspeed-sky-tokyo-23429911-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/metaspeed-sky-tokyo/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Racing dari ASICS (METASPEED SKY TOKYO) dilengkapi pelat karbon, bobot 170 g, heel drop 5 mm, dan stack 39.5 mm. Menggunakan midsole FF LEAP / FF TURBO PLUS dengan outsole ASICSGRIP (RunRepeat Lab Score: 92/100).',
        ],
        'ASICS|METASPEED EDGE TOKYO' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40811/asics-metaspeed-edge-tokyo-23438085-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/metaspeed-edge-tokyo/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Racing dari ASICS (METASPEED EDGE TOKYO) dilengkapi pelat karbon, bobot 170 g, heel drop 5 mm, dan stack 39.5 mm. Menggunakan midsole FF LEAP / FF TURBO PLUS dengan outsole ASICSGRIP (RunRepeat Lab Score: 92/100).',
        ],
        'ASICS|NOVABLAST 6' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41349/asics-novablast-6-25265280-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/novablast-6/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Daily Trainer dari ASICS (NOVABLAST 6) tanpa pelat karbon, bobot 253 g, heel drop 8 mm, dan stack 41.5 mm. Menggunakan midsole FF TURBO SQUARED / FF BLAST MAX dengan outsole ASICSGRIP / AHAR LO (RunRepeat Lab Score: 93/100).',
        ],
        'ASICS|GEL-NIMBUS 28' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41074/asics-gel-nimbus-28-24039655-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/gel-nimbus-28/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Max Cushion dari ASICS (GEL-NIMBUS 28) tanpa pelat karbon, bobot 281 g, heel drop 8 mm, dan stack 43.5 mm. Menggunakan midsole FF BLAST PLUS / PureGEL dengan outsole HYBRID ASICSGRIP (RunRepeat Lab Score: 86/100).',
        ],
        'ASICS|GEL-KAYANO 33' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41347/asics-gel-kayano-33-25206153-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/gel-kayano-33/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Stability dari ASICS (GEL-KAYANO 33) tanpa pelat karbon, bobot 298 g, heel drop 8 mm, dan stack 43.5 mm. Menggunakan midsole FF BLAST MAX / FF BLAST PLUS dengan outsole HYBRID ASICSGRIP (RunRepeat Lab Score: 86/100).',
        ],
        'ASICS|MAGIC SPEED 5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41099/asics-magic-speed-5-24415656-1080.jpg',
            'product_url' => 'https://www.asics.com/id/en-id/magic-speed-5/p/',
            'official_url' => 'https://www.asics.com/id/en-id/running/c/id102000000/',
            'description' => 'Sepatu lari kategori Speed Trainer dari ASICS (MAGIC SPEED 5) dilengkapi pelat karbon, bobot 196 g, heel drop 7 mm, dan stack 37.5 mm. Menggunakan midsole FF LEAP / FF BLAST PLUS dengan outsole ASICSGRIP (RunRepeat Lab Score: 86/100).',
        ],
        'HOKA|Rocket X 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40907/hoka-rocket-x-3-23536754-1080.jpg',
            'product_url' => 'https://www.hoka.com/en/us/mens-road/rocket-x-3/',
            'official_url' => 'https://www.hoka.com/en/us/mens-road/',
            'description' => 'Sepatu lari kategori Racing dari HOKA (Rocket X 3) dilengkapi pelat karbon, bobot 226 g, heel drop 7 mm, dan stack 41 mm. Menggunakan midsole dual-density PEBA dengan outsole high-grip rubber (RunRepeat Lab Score: 88/100).',
        ],
        'HOKA|Mach 7' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41083/hoka-mach-7-24969866-1080.jpg',
            'product_url' => 'https://www.hoka.com/en/us/mens-road/mach-7/',
            'official_url' => 'https://www.hoka.com/en/us/mens-road/',
            'description' => 'Sepatu lari kategori Speed Trainer dari HOKA (Mach 7) tanpa pelat karbon, bobot 237 g, heel drop 5 mm, dan stack 37 mm. Menggunakan midsole super-critically foamed EVA dengan outsole sticky rubber / Durabrasion rubber (RunRepeat Lab Score: 90/100).',
        ],
        'HOKA|Clifton 11' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41105/hoka-clifton-11-25398510-1080.jpg',
            'product_url' => 'https://www.hoka.com/en/us/mens-road/clifton-11/',
            'official_url' => 'https://www.hoka.com/en/us/mens-road/',
            'description' => 'Sepatu lari kategori Daily Trainer dari HOKA (Clifton 11) tanpa pelat karbon, bobot 283 g, heel drop 8 mm, dan stack 42 mm. Menggunakan midsole compression molded EVA dengan outsole abrasion rubber (RunRepeat Lab Score: 85/100).',
        ],
        'Brooks|Ghost 18' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41345/brooks-ghost-18-25103441-1080.jpg',
            'product_url' => 'https://www.brooksrunning.com/en_us/mens-ghost-18/',
            'official_url' => 'https://www.brooksrunning.com/en_us/mens-running-shoes/',
            'description' => 'Sepatu lari kategori Daily Trainer dari Brooks (Ghost 18) tanpa pelat karbon, bobot 289.2 g, heel drop 10 mm, dan stack 36 mm. Menggunakan midsole DNA LOFT v3 dengan outsole RoadTack rubber (RunRepeat Lab Score: 86/100).',
        ],
        'Brooks|Glycerin 23' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41070/brooks-glycerin-23-24884506-1080.jpg',
            'product_url' => 'https://www.brooksrunning.com/en_us/mens-glycerin-23/',
            'official_url' => 'https://www.brooksrunning.com/en_us/mens-running-shoes/',
            'description' => 'Sepatu lari kategori Max Cushion dari Brooks (Glycerin 23) tanpa pelat karbon, bobot 300 g, heel drop 8 mm, dan stack 38 mm. Menggunakan midsole DNA TUNED dengan outsole RoadTack rubber (RunRepeat Lab Score: 85/100).',
        ],
        'Brooks|Glycerin Max 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41587/brooks-glycerin-max-3-26108704-1080.jpg',
            'product_url' => 'https://www.brooksrunning.com/en_us/mens-glycerin-max-3/',
            'official_url' => 'https://www.brooksrunning.com/en_us/mens-running-shoes/',
            'description' => 'Sepatu lari kategori Max Cushion dari Brooks (Glycerin Max 3) tanpa pelat karbon, bobot 303.3 g, heel drop 6 mm, dan stack 45 mm. Menggunakan midsole DNA RISE TUNED dengan outsole Rubber (RunRepeat Lab Score: 84/100).',
        ],
        'Saucony|Endorphin Elite 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41075/saucony-endorphin-elite-3-25268274-1080.jpg',
            'product_url' => 'https://www.saucony.com/en/endorphin-elite-3/',
            'official_url' => 'https://www.saucony.com/en/mens-running/',
            'description' => 'Sepatu lari kategori Racing dari Saucony (Endorphin Elite 3) dilengkapi pelat karbon, bobot 204 g, heel drop 8 mm, dan stack 39.5 mm. Menggunakan midsole IncrediRUN dengan outsole PWRTRAC (RunRepeat Lab Score: 92/100).',
        ],
        'Saucony|Endorphin Pro 5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41067/saucony-endorphin-pro-5-24665925-1080.jpg',
            'product_url' => 'https://www.saucony.com/en/endorphin-pro-5/',
            'official_url' => 'https://www.saucony.com/en/mens-running/',
            'description' => 'Sepatu lari kategori Racing dari Saucony (Endorphin Pro 5) dilengkapi pelat karbon, bobot 206 g, heel drop 8 mm, dan stack 39.5 mm. Menggunakan midsole PWRRUN PB / PWRRUN HG dengan outsole PWRTRAC (RunRepeat Lab Score: 91/100).',
        ],
        'Saucony|Endorphin Speed 6' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41459/saucony-endorphin-speed-6-26048154-1080.jpg',
            'product_url' => 'https://www.saucony.com/en/endorphin-speed-6/',
            'official_url' => 'https://www.saucony.com/en/mens-running/',
            'description' => 'Sepatu lari kategori Speed Trainer dari Saucony (Endorphin Speed 6) tanpa pelat karbon, bobot 233 g, heel drop 8 mm, dan stack 38 mm. Menggunakan midsole PWRRUN PBX dengan outsole XT-900 (RunRepeat Lab Score: 91/100).',
        ],
        'Saucony|Triumph 24' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41337/saucony-triumph-24-25595220-1080.jpg',
            'product_url' => 'https://www.saucony.com/en/triumph-24/',
            'official_url' => 'https://www.saucony.com/en/mens-running/',
            'description' => 'Sepatu lari kategori Max Cushion dari Saucony (Triumph 24) tanpa pelat karbon, bobot 250 g, heel drop 10 mm, dan stack 43 mm. Menggunakan midsole incrediLUX dengan outsole XT-900 (RunRepeat Lab Score: 92/100).',
        ],
        'Saucony|Ride 19' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41120/saucony-ride-19-hero-24327574-1080.jpg',
            'product_url' => 'https://www.saucony.com/en/ride-19/',
            'official_url' => 'https://www.saucony.com/en/mens-running/',
            'description' => 'Sepatu lari kategori Daily Trainer dari Saucony (Ride 19) tanpa pelat karbon, bobot 255 g, heel drop 8 mm, dan stack 36 mm. Menggunakan midsole PWRRUN+ dengan outsole XT-900 (RunRepeat Lab Score: 88/100).',
        ],
        'On|Cloudboom Strike 2' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41472/on-light-spray-cloudboom-strike-2-25532676-1080.jpg',
            'product_url' => 'https://www.on.com/en-id/products/cloudboom-strike-2',
            'official_url' => 'https://www.on.com/en-id/shop/shoes/running',
            'description' => 'Sepatu lari kategori Racing dari On (Cloudboom Strike 2) dilengkapi pelat karbon, bobot 191 g, heel drop 5 mm, dan stack 39 mm. Menggunakan midsole CloudTec Sphere / Helion HF dengan outsole carbon nanotube rubber (RunRepeat Lab Score: 88/100).',
        ],
        'On|Cloudmonster 3 Hyper' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41223/on-cloudmonster-3-hyper-24679415-1080.jpg',
            'product_url' => 'https://www.on.com/en-id/products/cloudmonster-3-hyper',
            'official_url' => 'https://www.on.com/en-id/shop/shoes/running',
            'description' => 'Sepatu lari kategori Speed Trainer dari On (Cloudmonster 3 Hyper) tanpa pelat karbon, bobot 274 g, heel drop 6 mm, dan stack 39.5 mm. Menggunakan midsole CloudTec / Helion HF / Helion dengan outsole rubber (RunRepeat Lab Score: 90/100).',
        ],
        'On|Cloudmonster 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41233/on-cloudmonster-3-24670501-1080.jpg',
            'product_url' => 'https://www.on.com/en-id/products/cloudmonster-3',
            'official_url' => 'https://www.on.com/en-id/shop/shoes/running',
            'description' => 'Sepatu lari kategori Max Cushion dari On (Cloudmonster 3) tanpa pelat karbon, bobot 295 g, heel drop 6 mm, dan stack 35 mm. Menggunakan midsole CloudTec / Dual-density Helion dengan outsole Compressed rubber (RunRepeat Lab Score: 82/100).',
        ],
        'On|Cloudflow 5' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/40971/on-cloudflow-5-24428010-1080.jpg',
            'product_url' => 'https://www.on.com/en-id/products/cloudflow-5',
            'official_url' => 'https://www.on.com/en-id/shop/shoes/running',
            'description' => 'Sepatu lari kategori Speed Trainer dari On (Cloudflow 5) tanpa pelat karbon, bobot 278 g, heel drop 8 mm, dan stack 36 mm. Menggunakan midsole CloudTec / Helion HF dengan outsole grip rubber (RunRepeat Lab Score: 74/100).',
        ],
        'On|Cloudultra 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41048/on-cloudultra-3-25361368-1080.jpg',
            'product_url' => 'https://www.on.com/en-id/products/cloudultra-3',
            'official_url' => 'https://www.on.com/en-id/shop/shoes/running',
            'description' => 'Sepatu lari kategori Trail dari On (Cloudultra 3) tanpa pelat karbon, bobot 295 g, heel drop 6 mm, dan stack 32 mm. Menggunakan midsole CloudTec / Helion HF dengan outsole Missiongrip (RunRepeat Lab Score: 81/100).',
        ],
        'Mizuno|MIZUNO NEO VISTA 3' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41360/mizuno-neo-vista-3-25277941-1080.jpg',
            'product_url' => 'https://www.mizuno.co.id/products/mizuno-neo-vista-3',
            'official_url' => 'https://www.mizuno.co.id/running',
            'description' => 'Sepatu lari kategori Speed Trainer dari Mizuno (MIZUNO NEO VISTA 3) tanpa pelat karbon, bobot 265 g, heel drop 8 mm, dan stack 44.5 mm. Menggunakan midsole MIZUNO ENERZY NXT dengan outsole X10 (RunRepeat Lab Score: 83/100).',
        ],
        'Mizuno|MIZUNO NEO ZEN 2' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41085/mizuno-neo-zen-2-24549244-1080.jpg',
            'product_url' => 'https://www.mizuno.co.id/products/mizuno-neo-zen-2',
            'official_url' => 'https://www.mizuno.co.id/running',
            'description' => 'Sepatu lari kategori Daily Trainer dari Mizuno (MIZUNO NEO ZEN 2) tanpa pelat karbon, bobot 245 g, heel drop 6 mm, dan stack 40.5 mm. Menggunakan midsole MIZUNO ENERZY NXT dengan outsole X10 (RunRepeat Lab Score: 79/100).',
        ],
        'Mizuno|Wave Rider 30' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41365/mizuno-wave-rider-30-25655674-1080.jpg',
            'product_url' => 'https://www.mizuno.co.id/products/wave-rider-30',
            'official_url' => 'https://www.mizuno.co.id/running',
            'description' => 'Sepatu lari kategori Daily Trainer dari Mizuno (Wave Rider 30) tanpa pelat karbon, bobot 265 g, heel drop 8 mm, dan stack 42.5 mm. Menggunakan midsole MIZUNO ENERZY NXT dengan outsole X10 (RunRepeat Lab Score: 83/100).',
        ],
        'Mizuno|Wave Inspire 22' => [
            'image_url' => 'https://cdn.runrepeat.com/storage/gallery/product_primary/41155/mizuno-wave-inspire-22-24703337-1080.jpg',
            'product_url' => 'https://www.mizuno.co.id/products/wave-inspire-22',
            'official_url' => 'https://www.mizuno.co.id/running',
            'description' => 'Sepatu lari kategori Stability dari Mizuno (Wave Inspire 22) tanpa pelat karbon, bobot 293 g, heel drop 10 mm, dan stack 38.5 mm. Menggunakan midsole MIZUNO ENERZY NXT dengan outsole X10 (RunRepeat Lab Score: 83/100).',
        ],
    ];

    public function run(): void
    {
        $path = database_path('data/RunningShoesDataset.csv');
        $handle = fopen($path, 'r');

        if ($handle === false) {
            $this->command->error("Cannot open {$path}");

            return;
        }

        $header = fgetcsv($handle, 0, ',', '"', '\\');
        $count = 0;

        while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            if (count($row) !== count($header)) {
                continue;   // skip blank or malformed lines
            }
            $data = array_combine($header, array_map('trim', $row));

            $brand = Brand::firstOrCreate(['name' => $data['Brand']]);
            [$date, $region] = $this->parseRelease($data['Release']);
            $media = self::MEDIA[$data['Brand'] . '|' . $data['Model']] ?? [];

            Shoe::updateOrCreate(
                ['brand_id' => $brand->id, 'model' => $data['Model']],
                [
                    'release_date' => $date,
                    'release_region' => $region,
                    'category' => $data['Category'],
                    'weight_g' => $this->number($data['Weight']),
                    'heel_drop_mm' => $this->number($data['Drop']),
                    'stack_height_mm' => $this->number($data['Stack']),
                    'has_carbon_plate' => strtolower($data['Carbon']) === 'yes',
                    'midsole' => $data['Midsole'] ?: null,
                    'outsole' => $data['Outsole'] ?: null,
                    'score' => $data['Score'] !== '' ? (int) $data['Score'] : null,
                    'msrp_idr' => $this->digits($data['MSRP (IDR)']),
                    'image_url' => $media['image_url'] ?? null,
                    'product_url' => $media['product_url'] ?? null,
                    'official_url' => $media['official_url'] ?? null,
                    'description' => $media['description'] ?? null,
                ]
            );
            $count++;
        }

        fclose($handle);
        $this->command->info("Imported {$count} shoes with images, links, and descriptions.");
    }

    private function number(string $value): ?float
    {
        $clean = preg_replace('/[^0-9.]/', '', $value);

        return $clean === '' ? null : (float) $clean;
    }

    private function digits(string $value): ?int
    {
        $clean = preg_replace('/\D/', '', $value);

        return $clean === '' ? null : (int) $clean;
    }

    /** "2026-09-17 Global" -> [2026-09-17, Global]; "2025-01 Global" -> [2025-01-01, Global]; no region -> null. */
    private function parseRelease(string $value): array
    {
        if (! preg_match('/^(\d{4}-\d{2})(-\d{2})?\s*(.*)$/', $value, $m)) {
            return [null, null];
        }

        $date = $m[1] . ($m[2] !== '' ? $m[2] : '-01');
        $region = $m[3] !== '' ? $m[3] : null;

        return [$date, $region];
    }
}
