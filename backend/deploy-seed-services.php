<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Starting deploy-seed-services.php\n\n";
flush();

set_time_limit(180);

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo "bootstrap OK\n\n";
flush();

use Illuminate\Support\Facades\DB;

$now = now();

$services = [

    // ── CREATIVE ────────────────────────────────────────────────────────────

    [
        'division'          => 'creative',
        'name'              => 'Advertising & Communication',
        'slug'              => 'advertising',
        'icon'              => 'Megaphone',
        'short_description' => 'Campaign strategy, advertising campaigns and communication planning built around a clear business objective — not content for its own sake.',
        'meta_title'        => 'Advertising Agency UAE | Campaign Strategy',
        'meta_description'  => 'Advertising campaigns, communication strategy and campaign execution for UAE businesses. Objective-first, not content for its own sake.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Campaign strategy</strong> — defining objective, audience and positioning before any creative work begins.</li><li><strong>Advertising campaigns</strong> — concept development and execution across selected channels.</li><li><strong>Communication strategy</strong> — messaging frameworks that stay consistent across every touchpoint.</li><li><strong>Creative campaign development</strong> — turning strategy into concrete campaign assets.</li><li><strong>Campaign execution</strong> — managing launch and delivery across chosen channels.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>Businesses that need advertising and communication support but don\'t have (or don\'t want to build) an internal agency function — from product launches to ongoing brand communication.</p>',
        'block_3_heading'   => 'Regulatory Note',
        'block_3_content'   => '<p>Mangroves Global provides advertising and communication services within the scope of the company\'s licensed business activity, subject to applicable UAE regulatory approvals.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 1,
        'is_active'         => 1,
    ],

    [
        'division'          => 'creative',
        'name'              => 'Branding & Creative',
        'slug'              => 'branding',
        'icon'              => 'Palette',
        'short_description' => 'Brand strategy, naming, visual identity and packaging design — building a brand that holds together across every touchpoint, not just a logo.',
        'meta_title'        => 'Brand Identity Agency UAE | Branding & Creative',
        'meta_description'  => 'Brand strategy, naming, visual identity and packaging design for UAE businesses. Building brands that hold together across every touchpoint.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Brand strategy</strong> — positioning, tone of voice and brand foundations before any design work starts.</li><li><strong>Naming</strong> — naming projects for new businesses, products or sub-brands.</li><li><strong>Brand identity &amp; visual identity</strong> — logo, colour system, typography and visual language.</li><li><strong>Packaging design</strong> — packaging that reflects brand identity and works commercially on shelf or online.</li><li><strong>Creative direction</strong> — ongoing creative oversight to keep a brand consistent as it grows.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>New businesses building a brand from scratch, and established businesses whose visual identity no longer matches where the business actually is.</p>',
        'block_3_heading'   => null,
        'block_3_content'   => null,
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 2,
        'is_active'         => 1,
    ],

    [
        'division'          => 'creative',
        'name'              => 'Digital Marketing',
        'slug'              => 'digital-marketing',
        'icon'              => 'TrendingUp',
        'short_description' => 'SEO, social media, paid digital advertising and analytics — digital marketing built around measurable business objectives, not vanity metrics.',
        'meta_title'        => 'Digital Marketing Agency UAE | SEO & Paid Media',
        'meta_description'  => 'SEO, social media marketing, paid digital advertising and analytics for UAE businesses. Digital marketing built around measurable objectives.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Digital strategy</strong> — channel selection and planning matched to your audience and objective.</li><li><strong>SEO</strong> — technical and content optimization to improve organic visibility.</li><li><strong>Social media marketing</strong> — platform strategy, content and community management.</li><li><strong>Paid digital advertising</strong> — campaign setup and management across paid channels.</li><li><strong>Content marketing</strong> — content built to support search visibility and audience engagement.</li><li><strong>Online reputation</strong> — monitoring and management of your digital presence.</li><li><strong>Lead generation</strong> — digital campaigns designed around actual conversion, not just traffic.</li><li><strong>Analytics &amp; reporting</strong> — clear reporting tied back to your original objective.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>UAE businesses that need a digital marketing function without building one internally — from SMEs running their first paid campaign to established businesses looking to improve digital performance.</p>',
        'block_3_heading'   => null,
        'block_3_content'   => null,
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 3,
        'is_active'         => 1,
    ],

    [
        'division'          => 'creative',
        'name'              => 'Content & Production',
        'slug'              => 'content-production',
        'icon'              => 'Video',
        'short_description' => 'Copywriting, photography, video and motion graphics — the content that actually fills your campaigns, website and social channels.',
        'meta_title'        => 'Content & Production Services UAE',
        'meta_description'  => 'Copywriting, photography, video and motion graphics for UAE businesses — content for campaigns, websites and social channels.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Copywriting</strong> — website copy, campaign copy and brand messaging.</li><li><strong>Creative content</strong> — content concepts built for specific channels and audiences.</li><li><strong>Product &amp; corporate photography</strong> — photography for e-commerce, marketing and corporate use.</li><li><strong>Video content</strong> — video production for campaigns, social and corporate communication.</li><li><strong>Motion graphics</strong> — animated content for digital and social channels.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>Businesses that need a steady supply of on-brand content — whether for an ongoing campaign, a website relaunch, or a social media presence that needs to look consistently professional.</p>',
        'block_3_heading'   => null,
        'block_3_content'   => null,
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 4,
        'is_active'         => 1,
    ],

    [
        'division'          => 'creative',
        'name'              => 'Web & Digital Experiences',
        'slug'              => 'web-development',
        'icon'              => 'Code',
        'short_description' => 'Corporate websites, landing pages and conversion-focused digital experiences — built to look professional and actually generate enquiries, not just exist.',
        'meta_title'        => 'Web Development UAE | Corporate Websites',
        'meta_description'  => 'Corporate websites, landing pages, UI/UX and CMS development for UAE businesses. Conversion-focused, SEO-structured, mobile-first builds.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Corporate websites</strong> — full business websites built around clear information architecture and SEO.</li><li><strong>Landing pages</strong> — focused pages built for a specific campaign or offer.</li><li><strong>UI/UX</strong> — interface and experience design that keeps visitors moving toward a conversion.</li><li><strong>Frontend development</strong> — modern, fast, mobile-responsive builds.</li><li><strong>CMS development</strong> — content management systems so you can update your own site without a developer.</li><li><strong>Conversion-focused websites</strong> — built with a clear goal (leads, enquiries, bookings) in mind from the start.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>Businesses that need a website that actually performs — fast, mobile-friendly, SEO-structured, and built around getting visitors to take action, not just look good.</p>',
        'block_3_heading'   => null,
        'block_3_content'   => null,
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 5,
        'is_active'         => 1,
    ],

    // ── LOGISTICS ───────────────────────────────────────────────────────────

    [
        'division'          => 'logistics',
        'name'              => 'Sea Freight',
        'slug'              => 'sea-freight',
        'icon'              => 'Ship',
        'short_description' => 'We coordinate FCL and LCL sea freight movements between India and the UAE, and onward across the GCC, through established ocean freight providers — covering port-to-port, door-to-port, port-to-door and full door-to-door shipments.',
        'meta_title'        => 'Sea Freight UAE | FCL & LCL Coordination',
        'meta_description'  => 'FCL and LCL sea freight coordination between India, the UAE and the GCC — port-to-port through door-to-door. Request a sea freight quote.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<ul><li><strong>FCL (Full Container Load)</strong> — 20ft, 40ft and 40HC container coordination for larger volume shipments.</li><li><strong>LCL (Less than Container Load)</strong> — consolidated shipments for smaller volumes, sharing container space with other cargo.</li><li><strong>Port-to-port, door-to-port, port-to-door and door-to-door</strong> — coordination matched to your operational setup at both ends.</li><li><strong>Import, export and re-export</strong> — coordination for all three movement types between India, the UAE and the GCC.</li></ul>',
        'block_2_heading'   => 'Cargo We Regularly Coordinate',
        'block_2_content'   => '<p>Sea freight coordination covers general cargo, food products and spices, agricultural commodities, machinery, furniture, garments and commercial goods. Dangerous goods (DG) capability is not assumed — this is confirmed on a per-shipment basis with the relevant licensed partner.</p>',
        'block_3_heading'   => 'How It Works',
        'block_3_content'   => '<p>Tell us your origin, destination, cargo type, volume and required shipping date. We identify suitable carriers and routing, coordinate quotations, and present a clear plan before anything moves — execution is then coordinated through to delivery with status updates along the way.</p>',
        'block_4_heading'   => 'Important Note on Execution',
        'block_4_content'   => '<p>Mangroves Global coordinates sea freight movements through established logistics providers. Where a regulated service requires a specific licence or authorization, execution is arranged through appropriately licensed service providers.</p>',
        'sort_order'        => 1,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Air Freight',
        'slug'              => 'air-freight',
        'icon'              => 'Plane',
        'short_description' => 'We coordinate air freight movements for urgent cargo, samples, small commercial shipments and high-value or time-sensitive goods, between India, the UAE and the wider GCC.',
        'meta_title'        => 'Air Freight UAE | India–UAE Cargo Coordination',
        'meta_description'  => 'Time-sensitive air freight coordination between India, the UAE and the GCC — urgent cargo, samples and high-value shipments. Request an air freight quote.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<ul><li><strong>Urgent &amp; time-sensitive cargo</strong> — coordination prioritising speed for deadline-driven shipments.</li><li><strong>Samples &amp; small commercial shipments</strong> — suited to buyers and traders moving smaller volumes quickly.</li><li><strong>High-value cargo</strong> — coordination with appropriate handling and documentation for higher-value goods.</li><li><strong>Export/import coordination</strong> — origin airport to UAE customs coordination through to delivery.</li></ul>',
        'block_2_heading'   => 'How It Works',
        'block_2_content'   => '<p>Origin → Airport → Air Freight → UAE Customs Coordination → Delivery. Tell us your cargo, origin, destination and required timeline, and we identify the fastest suitable routing through our air freight partner network, coordinating quotations and keeping you updated through to delivery.</p>',
        'block_3_heading'   => 'Important Note on Execution',
        'block_3_content'   => '<p>Mangroves Global coordinates air freight movements through established logistics providers. Where a regulated service requires a specific licence or authorization, execution is arranged through appropriately licensed service providers.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 2,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Road Transport',
        'slug'              => 'road-transport',
        'icon'              => 'Truck',
        'short_description' => 'We coordinate road transportation across the UAE and into the wider GCC through qualified transport providers, matched to cargo, vehicle and route requirements.',
        'meta_title'        => 'Road Transport UAE | GCC Road Logistics',
        'meta_description'  => 'Road transportation coordination across the UAE and into the GCC through qualified transport partners — container, FTL and inter-emirate delivery. Request a quote.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<ul><li><strong>Container transportation</strong> — port pickup and delivery coordination for FCL containers.</li><li><strong>FTL (Full Truck Load)</strong> — dedicated vehicle coordination for larger shipments.</li><li><strong>Local UAE transportation</strong> — inter-emirate movement between Dubai, Sharjah, Ajman, Ras Al Khaimah and Abu Dhabi.</li><li><strong>GCC road transportation</strong> — coordination for UAE-to-GCC movement, subject to route and regulatory requirements.</li></ul>',
        'block_2_heading'   => 'Important Note on Execution',
        'block_2_content'   => '<p>Transportation is arranged through qualified transport providers according to cargo, vehicle and route requirements. Mangroves Global does not claim ownership of a transport fleet — road transportation execution is coordinated through our qualified transport network.</p>',
        'block_3_heading'   => 'How It Works',
        'block_3_content'   => '<p>Tell us your cargo, origin, destination and required delivery date. We match your shipment to a suitable transport provider and vehicle type, coordinate the plan, and keep you updated through to delivery.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 3,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Customs Clearance',
        'slug'              => 'customs-clearance',
        'icon'              => 'ShieldCheck',
        'short_description' => 'We help coordinate the documentation and communication side of customs clearance for shipments moving through UAE and GCC ports, working alongside appropriately licensed customs brokers.',
        'meta_title'        => 'Customs Clearance Coordination UAE',
        'meta_description'  => 'Customs documentation and clearance coordination for UAE and GCC shipments, working alongside appropriately licensed customs brokers.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<ul><li><strong>Documentation coordination</strong> — organising shipment paperwork ahead of clearance.</li><li><strong>Customs broker communication</strong> — acting as your point of contact with the licensed broker handling clearance.</li><li><strong>Import/export documentation</strong> — coordinating the paperwork required for both directions of trade.</li><li><strong>Duty/VAT information coordination</strong> — helping you understand applicable charges ahead of shipment.</li><li><strong>Inspection coordination &amp; clearance status updates</strong> — keeping you informed as your shipment moves through the process.</li></ul>',
        'block_2_heading'   => 'Important Note on Execution',
        'block_2_content'   => '<p>Customs clearance is performed by appropriately licensed customs brokers where required. Mangroves Global coordinates customs clearance through licensed customs partners — we do not directly clear customs ourselves.</p>',
        'block_3_heading'   => 'How It Works',
        'block_3_content'   => '<p>As part of your broader shipment coordination, we manage documentation and communication with the customs broker on your behalf, so you have one point of contact rather than needing to manage the broker relationship directly.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 4,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Warehousing & 3PL',
        'slug'              => 'warehousing-3pl',
        'icon'              => 'Warehouse',
        'short_description' => 'We connect customers with suitable warehouse and 3PL capacity through our logistics network — short- and long-term storage, inventory handling, fulfilment and distribution.',
        'meta_title'        => 'Warehousing & 3PL Solutions UAE',
        'meta_description'  => 'Warehouse and 3PL capacity coordination in the UAE — storage, inventory handling, pick & pack and distribution through our logistics network.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<ul><li><strong>Short- and long-term storage</strong> — flexible warehousing matched to your holding period.</li><li><strong>Pallet &amp; bulk storage</strong> — coordination for palletized and bulk cargo storage needs.</li><li><strong>Inventory handling</strong> — stock management coordination through our warehouse partners.</li><li><strong>Pick &amp; pack, labelling and repacking</strong> — fulfilment-related handling coordination.</li><li><strong>Distribution &amp; cross-docking</strong> — coordination where cross-docking capacity is available.</li></ul>',
        'block_2_heading'   => 'Important Note on Execution',
        'block_2_content'   => '<p>Mangroves Global does not claim ownership of warehouse facilities. We connect customers with suitable warehouse and 3PL capacity through our logistics network — access is coordinated according to your cargo, volume and location requirements.</p>',
        'block_3_heading'   => 'How It Works',
        'block_3_content'   => '<p>Tell us your cargo type, expected volume, holding duration and any fulfilment requirements (pick &amp; pack, labelling, etc.). We identify suitable warehouse and 3PL capacity from our network and coordinate access and terms on your behalf.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 5,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Freight Coordination',
        'slug'              => 'freight-coordination',
        'icon'              => 'Route',
        'short_description' => 'Not sure whether your shipment needs sea or air freight? We help you weigh cost, transit time and cargo type, then coordinate the right mode through our sea and air freight partner networks.',
        'meta_title'        => 'Freight Coordination UAE | Sea or Air Freight Guidance',
        'meta_description'  => 'Not sure whether to ship by sea or air? We help UAE and GCC businesses compare cost, speed and cargo type, then coordinate the right freight mode.',
        'block_1_heading'   => 'Sea or Air — How to Decide',
        'block_1_content'   => '<p>The right choice usually comes down to three factors: how quickly the cargo needs to arrive, how much it weighs or how much space it takes up, and your budget per shipment. Air freight suits urgent, smaller or higher-value shipments; sea freight suits larger volumes where transit time is more flexible.</p>',
        'block_2_heading'   => 'Sea Freight',
        'block_2_content'   => '<p>Best for larger volumes, FCL and LCL shipments, and cargo where a longer transit time is acceptable. <a href="/logistics/sea-freight">See Sea Freight coordination →</a></p>',
        'block_3_heading'   => 'Air Freight',
        'block_3_content'   => '<p>Best for urgent, time-sensitive or smaller high-value shipments where speed matters more than cost per kilogram. <a href="/logistics/air-freight">See Air Freight coordination →</a></p>',
        'block_4_heading'   => 'How It Works',
        'block_4_content'   => '<p>Tell us your cargo, origin, destination, volume and required timeline. We help you compare sea and air options, then coordinate the shipment through the appropriate partner network — sea or air — through to delivery.</p>',
        'sort_order'        => 6,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Supply Chain Consulting',
        'slug'              => 'supply-chain-consulting',
        'icon'              => 'Globe',
        'short_description' => 'Beyond individual shipment coordination, we work with UAE and GCC businesses on the bigger picture — evaluating routes, suppliers, warehousing and workflows to identify real operational improvements.',
        'meta_title'        => 'Supply Chain Consulting UAE | Logistics Consulting Services',
        'meta_description'  => 'Logistics cost audits, route optimization and distribution planning for UAE and GCC businesses. Request a supply chain consultation.',
        'block_1_heading'   => 'What We Offer',
        'block_1_content'   => '<ul><li><strong>Logistics cost audit</strong> — identifying unnecessary logistics costs in your current setup.</li><li><strong>Route optimization</strong> — evaluating alternative transportation routes for cost or time efficiency.</li><li><strong>Supplier network review</strong> — evaluating your existing logistics suppliers against alternatives.</li><li><strong>Distribution &amp; warehouse planning</strong> — designing practical distribution structures and storage requirements.</li><li><strong>Shipment consolidation</strong> — identifying opportunities to consolidate shipments for cost savings.</li><li><strong>Import/export workflow review</strong> — reviewing documentation and operational bottlenecks in your process.</li></ul>',
        'block_2_heading'   => 'Who This Is For',
        'block_2_content'   => '<p>This service is designed for businesses that may not have an internal logistics department, but are managing enough shipment volume that a structured review could reveal meaningful cost or efficiency improvements — without needing to build out an in-house logistics function.</p>',
        'block_3_heading'   => 'How It Works',
        'block_3_content'   => '<p>We start by understanding your current logistics setup — routes, suppliers, volumes and pain points — then identify specific, practical recommendations rather than generic advice. Engagements can be project-based or ongoing, depending on what you need.</p>',
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 7,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Last-Mile Distribution',
        'slug'              => 'last-mile-distribution',
        'icon'              => 'MapPin',
        'short_description' => 'Coordination of last-mile delivery and multi-point distribution across the UAE, from a single arrival point out to your final destinations.',
        'meta_title'        => 'Last-Mile & Distribution Coordination UAE | Mangroves Global',
        'meta_description'  => 'UAE-wide last-mile delivery and distribution coordination — multiple drop points, delivery scheduling and proof of delivery, coordinated through qualified transport partners.',
        'block_1_heading'   => 'What We Coordinate',
        'block_1_content'   => '<p>Once cargo has cleared customs or arrived at a UAE hub, we coordinate its onward delivery to one or multiple final destinations — retail outlets, distributors, warehouses or end customers — across the Emirates.</p>',
        'block_2_heading'   => 'How It Works',
        'block_2_content'   => '<p>Mangroves Global does not operate its own delivery fleet. We coordinate final-mile delivery through qualified UAE transport partners, matching vehicle type and schedule to your delivery points and timeline.</p>',
        'block_3_heading'   => 'Multi-Point Distribution',
        'block_3_content'   => '<p>For shipments that need to reach several locations — multiple stores, warehouses or customers — we help plan and coordinate the distribution run so each drop point is scheduled efficiently.</p>',
        'block_4_heading'   => 'Proof of Delivery',
        'block_4_content'   => '<p>We coordinate delivery confirmation and proof of delivery documentation for each drop point, so you have visibility on completed deliveries.</p>',
        'sort_order'        => 8,
        'is_active'         => 1,
    ],

    [
        'division'          => 'logistics',
        'name'              => 'Import & Export',
        'slug'              => 'import-export',
        'icon'              => 'Globe',
        'short_description' => 'Import and export coordination for UAE and GCC businesses — freight, customs and documentation through one point of contact, across spices, agriculture, textiles and more.',
        'meta_title'        => 'Import & Export Coordination UAE | Mangroves Global',
        'meta_description'  => 'Import and export coordination for UAE and GCC businesses — freight, customs and documentation through one point of contact, across spices, agriculture, textiles and more.',
        'block_1_heading'   => null,
        'block_1_content'   => null,
        'block_2_heading'   => null,
        'block_2_content'   => null,
        'block_3_heading'   => null,
        'block_3_content'   => null,
        'block_4_heading'   => null,
        'block_4_content'   => null,
        'sort_order'        => 9,
        'is_active'         => 1,
    ],

];

$inserted = 0;
$skipped  = 0;

foreach ($services as $data) {
    $exists = DB::table('services')->where('slug', $data['slug'])->exists();
    if ($exists) {
        echo "SKIP (already exists) " . $data['slug'] . "\n";
        $skipped++;
        continue;
    }

    $data['created_at'] = $now;
    $data['updated_at'] = $now;

    // fill nullable fields not in the array
    foreach (['faq_1_question','faq_1_answer','faq_2_question','faq_2_answer','faq_3_question','faq_3_answer',
              'featured_image','meta_keywords','focus_keyword','tags',
              'og_title','og_description','og_image','twitter_card','twitter_title','twitter_description','twitter_image',
              'schema_type','custom_schema_json','canonical_url'] as $col) {
        if (!array_key_exists($col, $data)) $data[$col] = null;
    }

    DB::table('services')->insert($data);
    echo "OK  " . $data['division'] . " / " . $data['slug'] . "\n";
    $inserted++;
    flush();
}

echo "\n$inserted inserted, $skipped skipped.\n";

@unlink(__FILE__);
echo "deploy script deleted\n";
echo "\nDone at " . date('Y-m-d H:i:s') . " UTC.\n";
echo '</pre>';
