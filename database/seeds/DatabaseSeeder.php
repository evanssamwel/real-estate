<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ROLES
        DB::table('roles')->insert([
            [
                'id'         => 1,
                'name'       => 'Admin',
                'slug'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'name'       => 'Agent',
                'slug'       => 'agent',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'name'       => 'User',
                'slug'       => 'user',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // USERS (keeps original default credentials + adds extra luxury advisor)
        DB::table('users')->insert([
            [
                'id'         => 1,
                'role_id'    => 1,
                'name'       => 'Alex Morgan',
                'username'   => 'admin',
                'email'      => 'admin@admin.com',
                'image'      => 'agent-david.jpg',
                'about'      => 'Managing Director at EstateVista with 15 years of architectural brokerage experience.',
                'password'   => bcrypt('123456'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'role_id'    => 2,
                'name'       => 'Sarah Mitchell',
                'username'   => 'agent',
                'email'      => 'agent@agent.com',
                'image'      => 'agent-sarah.jpg',
                'about'      => 'Senior Luxury Property Advisor specializing in waterfront villas, architectural estates, and urban penthouses.',
                'password'   => bcrypt('123456'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'role_id'    => 3,
                'name'       => 'Emily Carter',
                'username'   => 'user',
                'email'      => 'user@user.com',
                'image'      => 'user-emily.jpg',
                'about'      => 'Homebuyer and interior architecture enthusiast.',
                'password'   => bcrypt('123456'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 4,
                'role_id'    => 2,
                'name'       => 'David Vance',
                'username'   => 'davidvance',
                'email'      => 'david@estatevista.com',
                'image'      => 'agent-david.jpg',
                'about'      => 'Residential Investment Broker helping families and investors acquire high-growth homes across major metro markets.',
                'password'   => bcrypt('123456'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // SITE SETTINGS
        DB::table('settings')->insert([
            [
                'name'       => 'EstateVista',
                'email'      => 'concierge@estatevista.com',
                'phone'      => '+1 (305) 555-0194',
                'address'    => '450 Brickell Key Drive, Suite 1200, Miami, FL 33131',
                'footer'     => '© ' . date('Y') . ' EstateVista Realty. Curated architectural residences.',
                'aboutus'    => 'EstateVista connects discerning buyers and renters with architectural residences, waterfront villas, and modern city apartments—backed by transparent market insight and dedicated advisors.',
                'facebook'   => 'https://facebook.com',
                'twitter'    => 'https://twitter.com',
                'linkedin'   => 'https://linkedin.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // HERO SLIDERS
        DB::table('sliders')->insert([
            [
                'title'       => 'Architectural Living, Elevated',
                'description' => 'Discover curated modern villas, private waterfront estates, and skyline residences tailored to the way you live.',
                'image'       => 'hero-villa.jpg',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Panoramic City Penthouses',
                'description' => 'Floor-to-ceiling skyline views, refined interior finishes, and walkable access to the heart of the city.',
                'image'       => 'hero-penthouse.jpg',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Timeless Coastal Retreats',
                'description' => 'Sun-drenched Mediterranean terraces, lush private gardens, and effortless indoor-outdoor living.',
                'image'       => 'hero-estate.jpg',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        // SERVICES
        DB::table('services')->insert([
            [
                'title'         => 'Bespoke Property Search',
                'description'   => 'Personalized matching with verified homes, off-market listings, and neighborhood insights tailored to your lifestyle.',
                'icon'          => 'home',
                'service_order' => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'title'         => 'Private Guided Tours',
                'description'   => 'Schedule seamless in-person or virtual walkthroughs with senior advisors who know every architectural detail.',
                'icon'          => 'vpn_key',
                'service_order' => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'title'         => 'Valuation & Advisory',
                'description'   => 'Data-backed pricing strategy, rental yield projections, and end-to-end closing support for buyers and sellers.',
                'icon'          => 'trending_up',
                'service_order' => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ]);

        // FEATURES
        $features = [
            ['id' => 1, 'name' => 'Infinity Swimming Pool',   'slug' => 'infinity-swimming-pool'],
            ['id' => 2, 'name' => 'Smart Home Automation',    'slug' => 'smart-home-automation'],
            ['id' => 3, 'name' => 'Chef\'s Marble Kitchen',   'slug' => 'chefs-marble-kitchen'],
            ['id' => 4, 'name' => 'Private Landscaped Garden','slug' => 'private-landscaped-garden'],
            ['id' => 5, 'name' => 'Panoramic City Terrace',   'slug' => 'panoramic-city-terrace'],
            ['id' => 6, 'name' => '24/7 Concierge & Security','slug' => 'concierge-security'],
            ['id' => 7, 'name' => 'Private Two-Car Garage',   'slug' => 'private-two-car-garage'],
            ['id' => 8, 'name' => 'EV Charging Station',      'slug' => 'ev-charging-station'],
        ];
        foreach ($features as $feature) {
            DB::table('features')->insert(array_merge($feature, ['created_at' => $now, 'updated_at' => $now]));
        }

        // PROPERTIES
        $properties = [
            [
                'id'                 => 1,
                'title'              => 'Glass Pavilion Villa with Infinity Pool',
                'slug'               => 'glass-pavilion-villa-infinity-pool',
                'price'              => 945000,
                'featured'           => 1,
                'purpose'            => 'sale',
                'type'               => 'house',
                'image'              => 'prop-villa.jpg',
                'bedroom'            => 4,
                'bathroom'           => 4,
                'city'               => 'Miami',
                'city_slug'          => 'miami',
                'address'            => '1420 Bayshore Drive, Coconut Grove',
                'area'               => 3850,
                'agent_id'           => 2,
                'description'        => '<p>Designed for seamless indoor-outdoor living, this striking contemporary residence pairs cantilevered architectural concrete with floor-to-ceiling glass walls overlooking a heated infinity pool and palm-lined courtyard.</p><p>Inside, discover a double-height great room, a Calacatta marble chef\'s kitchen with integrated Gaggenau appliances, a primary suite with private balcony, and full smart-home climate and lighting control.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '25.7271',
                'location_longitude' => '-80.2412',
                'nearby'             => '<ul><li><strong>Marina & Waterfront Park:</strong> 4 min walk</li><li><strong>CocoWalk Dining & Boutiques:</strong> 6 min drive</li><li><strong>Brickell Financial District:</strong> 12 min drive</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => 2,
                'title'              => 'Skyline Sunset Penthouse Residence',
                'slug'               => 'skyline-sunset-penthouse-residence',
                'price'              => 5400,
                'featured'           => 1,
                'purpose'            => 'rent',
                'type'               => 'apartment',
                'image'              => 'prop-penthouse.jpg',
                'bedroom'            => 3,
                'bathroom'           => 3,
                'city'               => 'New York',
                'city_slug'          => 'new-york',
                'address'            => '215 Hudson Square, Floor 38',
                'area'               => 2450,
                'agent_id'           => 2,
                'description'        => '<p>Positioned high above Manhattan with unobstructed western skyline exposures, this corner penthouse showcases wide-plank European oak flooring, bespoke architectural lighting, and wraparound floor-to-ceiling glazing.</p><p>Residents enjoy white-glove 24/7 concierge service, private elevator access, a residents\' lounge, and a state-of-the-art wellness studio.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '40.7259',
                'location_longitude' => '-74.0079',
                'nearby'             => '<ul><li><strong>Hudson River Greenway:</strong> 3 min walk</li><li><strong>SoHo Galleries & Cafés:</strong> 5 min walk</li><li><strong>Subway Express Lines:</strong> 2 min walk</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => 3,
                'title'              => 'Mediterranean Limestone Coastal Estate',
                'slug'               => 'mediterranean-limestone-coastal-estate',
                'price'              => 890000,
                'featured'           => 1,
                'purpose'            => 'sale',
                'type'               => 'house',
                'image'              => 'prop-estate.jpg',
                'bedroom'            => 5,
                'bathroom'           => 4,
                'city'               => 'Malibu',
                'city_slug'          => 'malibu',
                'address'            => '7820 Pacific View Terrace',
                'area'               => 4400,
                'agent_id'           => 4,
                'description'        => '<p>Framed by mature Italian cypress and olive trees, this sunlit Mediterranean estate commands sweeping coastal views from its travertine terrace and infinity-edge pool.</p><p>Featuring arched limestone colonnades, a sunlit entertaining kitchen, wine cellar, and detached guest pavilion, this residence brings timeless resort serenity to everyday life.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '34.0259',
                'location_longitude' => '-118.7798',
                'nearby'             => '<ul><li><strong>Private Cove Beach Access:</strong> 5 min walk</li><li><strong>Malibu Country Mart:</strong> 9 min drive</li><li><strong>Coastal Hiking Trails:</strong> 6 min drive</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => 4,
                'title'              => 'Contemporary Parkside Townhouse',
                'slug'               => 'contemporary-parkside-townhouse',
                'price'              => 685000,
                'featured'           => 1,
                'purpose'            => 'sale',
                'type'               => 'house',
                'image'              => 'prop-townhouse.jpg',
                'bedroom'            => 3,
                'bathroom'           => 3,
                'city'               => 'Austin',
                'city_slug'          => 'austin',
                'address'            => '904 Zilker Park Lane',
                'area'               => 2680,
                'agent_id'           => 4,
                'description'        => '<p>Clean architectural lines, bronze-framed windows, and private glass-railed balconies define this light-filled modern townhouse steps from Austin\'s premier greenbelt.</p><p>Enjoy an open main-level entertaining floor, landscaped courtyard garden, attached two-car garage with EV charger, and a quiet third-floor home office suite.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '30.2669',
                'location_longitude' => '-97.7729',
                'nearby'             => '<ul><li><strong>Zilker Botanical Park:</strong> 4 min walk</li><li><strong>Downtown Austin Tech Hub:</strong> 8 min drive</li><li><strong>Artisan Coffee & Dining Row:</strong> 3 min walk</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => 5,
                'title'              => 'Nordic Sunlit Loft Apartment',
                'slug'               => 'nordic-sunlit-loft-apartment',
                'price'              => 3650,
                'featured'           => 1,
                'purpose'            => 'rent',
                'type'               => 'apartment',
                'image'              => 'prop-apartment.jpg',
                'bedroom'            => 2,
                'bathroom'           => 2,
                'city'               => 'San Francisco',
                'city_slug'          => 'san-francisco',
                'address'            => '1640 Valencia Loft Residences',
                'area'               => 1580,
                'agent_id'           => 2,
                'description'        => '<p>Bathed in warm southern sunlight, this Scandinavian-inspired residence blends calm natural oak textures with a sculptural waterfall marble island and expansive industrial-chic windows.</p><p>Thoughtfully laid out with two quiet en-suite bedrooms, abundant built-in storage, in-unit laundry, and a shared landscaped rooftop deck.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '37.7565',
                'location_longitude' => '-122.4212',
                'nearby'             => '<ul><li><strong>Dolores Park:</strong> 5 min walk</li><li><strong>BART Transit Station:</strong> 6 min walk</li><li><strong>Michelin & Neighborhood Dining:</strong> 2 min walk</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => 6,
                'title'              => 'Oakridge Craftsman Family Residence',
                'slug'               => 'oakridge-craftsman-family-residence',
                'price'              => 765000,
                'featured'           => 1,
                'purpose'            => 'sale',
                'type'               => 'house',
                'image'              => 'prop-familyhome.jpg',
                'bedroom'            => 4,
                'bathroom'           => 3,
                'city'               => 'Austin',
                'city_slug'          => 'austin',
                'address'            => '318 Barton Creek Boulevard',
                'area'               => 3240,
                'agent_id'           => 4,
                'description'        => '<p>Set behind a manicured lawn and curved stone walkway, this timeless Craftsman home blends warm architectural character with modern luxury upgrades throughout.</p><p>Highlights include a welcoming wraparound porch, vaulted family room with fireplace, bespoke chef\'s kitchen, sunlit breakfast nook, and a private fenced backyard ideal for gatherings.</p>',
                'video'              => null,
                'floor_plan'         => 'floorplan-modern.jpg',
                'location_latitude'  => '30.2896',
                'location_longitude' => '-97.8132',
                'nearby'             => '<ul><li><strong>Top-Rated Elementary School:</strong> 5 min drive</li><li><strong>Barton Creek Country Club:</strong> 7 min drive</li><li><strong>Whole Foods & Retail Plaza:</strong> 6 min drive</li></ul>',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
        ];
        DB::table('properties')->insert($properties);

        // PROPERTY FEATURES
        $featureLinks = [
            [1, 1], [1, 2], [1, 3], [1, 4], [1, 7],
            [2, 2], [2, 3], [2, 5], [2, 6],
            [3, 1], [3, 3], [3, 4], [3, 5], [3, 7],
            [4, 2], [4, 4], [4, 7], [4, 8],
            [5, 2], [5, 3], [5, 6],
            [6, 3], [6, 4], [6, 7], [6, 8],
        ];
        foreach ($featureLinks as $link) {
            DB::table('feature_property')->insert([
                'property_id' => $link[0],
                'feature_id'  => $link[1],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // PROPERTY IMAGE GALLERIES
        $propGalleries = [
            [1, 'gallery-villa-1.jpg'], [1, 'gallery-kitchen-1.jpg'], [1, 'gallery-bedroom-1.jpg'],
            [2, 'gallery-penthouse-1.jpg'], [2, 'gallery-kitchen-1.jpg'], [2, 'gallery-bedroom-1.jpg'],
            [3, 'gallery-estate-1.jpg'], [3, 'gallery-kitchen-1.jpg'], [3, 'gallery-bedroom-1.jpg'],
            [4, 'gallery-townhouse-1.jpg'], [4, 'gallery-apartment-1.jpg'], [4, 'gallery-bedroom-1.jpg'],
            [5, 'gallery-apartment-1.jpg'], [5, 'gallery-kitchen-1.jpg'], [5, 'gallery-bedroom-1.jpg'],
            [6, 'gallery-familyhome-1.jpg'], [6, 'gallery-kitchen-1.jpg'], [6, 'gallery-bedroom-1.jpg'],
        ];
        foreach ($propGalleries as $pg) {
            DB::table('property_image_galleries')->insert([
                'property_id' => $pg[0],
                'name'        => $pg[1],
                'size'        => '750KB',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // PROPERTY RATINGS
        $ratings = [
            [3, 1, 5.0], [3, 2, 4.8], [3, 3, 4.9], [3, 4, 4.7], [3, 5, 4.8], [3, 6, 4.9],
        ];
        foreach ($ratings as $r) {
            DB::table('ratings')->insert([
                'user_id'     => $r[0],
                'property_id' => $r[1],
                'rating'      => $r[2],
                'type'        => 'property',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // PROPERTY COMMENTS
        DB::table('comments')->insert([
            [
                'body'             => 'Toured this residence last weekend—the natural light around the pool courtyard is even more impressive in person.',
                'commentable_id'   => 1,
                'commentable_type' => 'App\Property',
                'user_id'          => 3,
                'parent'           => 0,
                'parent_id'        => null,
                'approved'         => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'body'             => 'Incredible sunset views from the living room! Is parking included in the monthly lease?',
                'commentable_id'   => 2,
                'commentable_type' => 'App\Property',
                'user_id'          => 3,
                'parent'           => 0,
                'parent_id'        => null,
                'approved'         => 1,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ]);

        // TESTIMONIALS
        DB::table('testimonials')->insert([
            [
                'name'        => 'Emily Carter',
                'image'       => 'client-emily.jpg',
                'testimonial' => 'EstateVista made purchasing our first architectural home effortless. Every showing was thoughtfully curated, and Sarah negotiated terms far better than we expected.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Marcus Holloway',
                'image'       => 'client-david.jpg',
                'testimonial' => 'From accurate neighborhood valuations to a smooth digital closing, the team delivered unmatched professionalism and genuine care at every step.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Claire Bennett',
                'image'       => 'client-sarah.jpg',
                'testimonial' => 'We relocated across the country and found our dream sunlit loft in under two weeks. Their virtual walkthroughs and honest advice saved us months of searching.',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        // BLOG CATEGORIES & TAGS
        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'Interior Design', 'slug' => 'interior-design', 'image' => 'cat-design.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Market Insights', 'slug' => 'market-insights', 'image' => 'cat-market.jpg', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Architecture',    'slug' => 'architecture',    'image' => 'cat-luxury.jpg', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('tags')->insert([
            ['id' => 1, 'name' => 'Luxury Homes', 'slug' => 'luxury-homes', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Kitchens',     'slug' => 'kitchens',     'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Buying Guide', 'slug' => 'buying-guide', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Modern Living','slug' => 'modern-living','created_at' => $now, 'updated_at' => $now],
        ]);

        // BLOG POSTS
        DB::table('posts')->insert([
            [
                'id'          => 1,
                'user_id'     => 2,
                'title'       => 'Timeless Kitchen Materials That Elevate Home Value',
                'slug'        => 'timeless-kitchen-materials-elevate-home-value',
                'image'       => 'post-kitchen.jpg',
                'body'        => '<p>A thoughtfully crafted kitchen remains the single highest-impact space for both daily enjoyment and long-term property value. Honed marble islands, warm walnut millwork, and understated brushed brass lighting age gracefully and outlast short-lived trends.</p><p>When evaluating or renovating a residence, prioritize natural daylight, generous circulation around the island, and integrated storage that keeps countertops calm and uncluttered.</p>',
                'view_count'  => 248,
                'status'      => 1,
                'is_approved' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 2,
                'user_id'     => 4,
                'title'       => 'Designing a Restful Primary Suite with Natural Light',
                'slug'        => 'designing-restful-primary-suite-natural-light',
                'image'       => 'post-bedroom.jpg',
                'body'        => '<p>Today\'s buyers increasingly look for serene bedroom retreats that feel like boutique hospitality suites. Floor-to-ceiling openings, acoustic oak wall paneling, and layered warm lighting create instant calm.</p><p>Pair tactile linen textiles with concealed motorized shades so you can wake up to gentle morning sunlight while maintaining complete privacy at night.</p>',
                'view_count'  => 184,
                'status'      => 1,
                'is_approved' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'id'          => 3,
                'user_id'     => 1,
                'title'       => 'Indoor-Outdoor Architecture: What Buyers Want Most',
                'slug'        => 'indoor-outdoor-architecture-what-buyers-want',
                'image'       => 'post-villa.jpg',
                'body'        => '<p>Seamless transitions between interior living rooms and private terraces have shifted from a luxury bonus to a top priority across coastal and urban markets alike.</p><p>Wide sliding glass walls, covered outdoor dining lounges, and architectural landscape lighting effectively expand usable square footage all year round.</p>',
                'view_count'  => 312,
                'status'      => 1,
                'is_approved' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        DB::table('category_post')->insert([
            ['category_id' => 1, 'post_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 1, 'post_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 3, 'post_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 2, 'post_id' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('post_tag')->insert([
            ['post_id' => 1, 'tag_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['post_id' => 1, 'tag_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['post_id' => 2, 'tag_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['post_id' => 3, 'tag_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['post_id' => 3, 'tag_id' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // GALLERY ALBUMS & PHOTOS
        DB::table('albums')->insert([
            ['id' => 1, 'name' => 'Architectural Exteriors', 'user_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Curated Interiors',       'user_id' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $galleryPhotos = [
            [1, 'photo-1.jpg', '802KB', 'image/jpeg'],
            [2, 'photo-2.jpg', '716KB', 'image/jpeg'],
            [1, 'photo-3.jpg', '932KB', 'image/jpeg'],
            [2, 'photo-4.jpg', '762KB', 'image/jpeg'],
            [2, 'photo-5.jpg', '703KB', 'image/jpeg'],
            [1, 'photo-6.jpg', '783KB', 'image/jpeg'],
            [2, 'photo-7.jpg', '611KB', 'image/jpeg'],
            [1, 'photo-8.jpg', '970KB', 'image/jpeg'],
        ];
        foreach ($galleryPhotos as $photo) {
            DB::table('galleries')->insert([
                'album_id'   => $photo[0],
                'image'      => $photo[1],
                'size'       => $photo[2],
                'type'       => $photo[3],
                'link'       => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
