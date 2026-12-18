<?php
// One time setup: fills an empty database with the starting pages, services, FAQs, menus, gallery and media.
// All text may use {city} {state} {brand} {phone}, which are filled in when the page is shown.
require_once __DIR__ . '/sections.php';
require_once __DIR__ . '/content.php';

function seed_all(PDO $p): void {
    if ($p->query("SELECT COUNT(*) FROM pages")->fetchColumn() > 0) return;
    $now = date('Y-m-d H:i:s');
    $ins = $p->prepare("INSERT INTO pages(type,template,system,slug,path,title,h1,status,seo_title,seo_desc,robots_index,in_sitemap,summary,image,sections,sort,listed,placeholder,parent_id,created_at,updated_at,published_at) VALUES(:type,:template,:system,:slug,:path,:title,:h1,:status,:seo_title,:seo_desc,:ri,:sm,:summary,:image,:sections,:sort,:listed,:ph,:parent,:now,:now,:now)");
    $add = function (array $a) use ($ins, $now) {
        $ins->execute($a + [':type' => 'page', ':system' => 0, ':summary' => '', ':image' => '', ':sections' => '[]', ':sort' => 0, ':listed' => 1, ':ph' => 0, ':parent' => null, ':ri' => 1, ':sm' => 1, ':status' => 'published', ':now' => $now]);
    };
    $sec = fn(array $over) => json_encode($over, JSON_UNESCAPED_UNICODE);
    $add([':template' => 'home', ':system' => 1, ':slug' => '', ':path' => 'index.php', ':title' => 'Home',
        ':h1' => 'AC and heating in {city}, *done properly*.',
        ':seo_title' => 'AC Repair and Heating in {city}, {state} | {brand}',
        ':seo_desc' => 'Need AC repair or heating help in {city}, {state}? Installs, repairs, tune ups, thermostats, ducts and mini splits. Request a quote and tell us what your home is doing.',
        ':sections' => $sec([['type' => 'hero_home', 'visible' => true, 'data' => ['sub' => 'Air conditioning, heating and the ducts that move the air between them. Tell us what your home is doing and a local technician gets back to you.']]])]);
    $add([':template' => 'services', ':system' => 1, ':slug' => 'services', ':path' => 'services.php', ':title' => 'Services', ':h1' => 'Heating and cooling services in {city} and nearby.',
        ':seo_title' => 'HVAC Services in {city}, {state} | {brand}',
        ':seo_desc' => 'AC repair and installation, furnace repair, heat pumps, tune ups, thermostats, ducts and mini splits across {city}, {state} and nearby areas.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Services', 'sub' => 'Everyday heating and cooling jobs, bundled into one visit whenever you like.', 'image' => 'img/tech-kneeling-outdoors.jpg']]])]);
    $add([':template' => 'about', ':system' => 1, ':slug' => 'about', ':path' => 'about.php', ':title' => 'About', ':h1' => 'Local technicians who explain the problem before they fix it.',
        ':seo_title' => 'About | {brand}, HVAC Contractor in {city}, {state}',
        ':seo_desc' => 'Meet the local heating and cooling team behind {brand}. Plain explanations, tidy work and straight answers for {city} homes.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'About us', 'sub' => '', 'image' => 'img/tech-indoor-maintenance.jpg']], ['type' => 'cta', 'visible' => true, 'data' => ['title' => 'Got a heating or cooling job on your list?']]])]);
    $add([':template' => 'contact', ':system' => 1, ':slug' => 'contact', ':path' => 'contact.php', ':title' => 'Contact', ':h1' => 'Tell us what your home is doing.',
        ':seo_title' => 'Contact | {brand}, AC Repair and Heating in {city}, {state}',
        ':seo_desc' => 'Request an AC or heating quote in {city}, {state} and nearby. Call or send a few details and we will get back to you.',
        ':sections' => $sec([['type' => 'hero', 'visible' => true, 'data' => ['kicker' => 'Contact', 'sub' => 'Call, or fill in the form and we will come back to you.', 'image' => 'img/suburb-twilight.jpg']]])]);
    $add([':template' => 'thanks', ':system' => 1, ':slug' => 'thanks', ':path' => 'thanks.php', ':title' => 'Thank you', ':h1' => 'Got it. We are on it.', ':seo_title' => 'Thank you | {brand}', ':seo_desc' => 'We got your request.', ':ri' => 0, ':sm' => 0]);
    $add([':template' => 'hub', ':slug' => 'areas', ':path' => '/areas/', ':title' => 'Areas we cover', ':h1' => 'Areas we cover', ':status' => 'draft', ':ph' => 1, ':ri' => 0, ':seo_title' => '', ':seo_desc' => '']);
    // services as pages (hidden placeholders until the owner writes real content)
    $svc = $p->prepare("INSERT INTO pages(type,template,slug,path,title,h1,status,placeholder,robots_index,in_sitemap,summary,image,sort,listed,parent_id,seo_title,seo_desc,created_at,updated_at) VALUES('service','service',?,?,?,?, 'draft',1,0,1,?,?,?,1,2,?,?,?,?)");
    foreach (services_default() as $i => $s) {
        $slug = slugify($s[0]);
        $svc->execute([$slug, "/services/$slug/", $s[0], $s[0] . ' in {city}, {state}', $s[1], 'img/' . $s[2] . '.jpg', $i + 1,
            $s[0] . ' in {city}, {state} | {brand}', $s[0] . ' in {city}, {state}. ' . $s[1] . ' Tell us what is going on and we will get back to you.', $now, $now]);
    }
    // FAQs
    $faq = [
        ['What should I do if I smell gas or my carbon monoxide alarm sounds?', 'Leave the home straight away with everyone inside, then call your gas company or 911 from outside. Do not switch anything on or off and do not go back in until you are told it is safe. Please do not try to find the cause yourself.'],
        ['My AC is running but the house is not cooling. Why?', 'There are many possible causes, from airflow and the thermostat to something more involved with the system. Some of them need properly certified trades, so we recommend having the cause found and explained before anything is changed. Tell us what you noticed on the quote form.'],
        ['How do you price heating and cooling work?', 'When the job is clear we agree the price before we start. If we need to find the cause first, we explain what we found and your options before anything else happens. If the job changes once work begins, you hear about it first.'],
        ['Does a new system or furnace need a permit?', 'That depends on the work and on the rules in {city}. Replacements and new installs can need one. We tell you at the start what we expect and what happens next. It is also worth checking with your local building office.'],
        ['How often should my system be serviced?', 'Many technicians suggest a check at least once a year, ahead of the busiest season. Ask us what suits your system and your home.'],
        ['Do you work on both cooling and heating?', 'Yes. AC, furnaces, heat pumps, thermostats, ducts and ductless mini splits are all on our list of jobs. Add what you need on the quote form.'],
        ['Which areas do you cover?', 'We cover {city} and the nearby areas listed on this page. If your area is not listed, send a message and ask.'],
        ['Can I ask for more than one job at once?', 'Yes. Add every job you need on the quote form and we will look at them together. Several jobs can share one visit.'],
    ];
    $fi = $p->prepare("INSERT INTO faqs(q,a,sort,owner_page_id) VALUES(?,?,?,1)"); $fp = $p->prepare("INSERT OR IGNORE INTO faq_pages(faq_id,page_id) VALUES(?,?)");
    foreach ($faq as $i => $f) { $fi->execute([$f[0], $f[1], $i]); $id = $p->lastInsertId(); foreach ([1, 2, 4] as $pg) $fp->execute([$id, $pg]); }
    // menus
    $mi = $p->prepare("INSERT INTO menus(location,label,page_id,url,sort,col) VALUES(?,?,?,?,?,?)");
    foreach ([['header', 'Services', null, 'index.php#services'], ['header', 'About', 3, ''], ['header', 'FAQ', null, 'index.php#faq'], ['header', 'Contact', 4, ''], ['footer', 'Home', 1, ''], ['footer', 'Services', 2, ''], ['footer', 'About', 3, ''], ['footer', 'Contact', 4, '']] as $i => $m)
        $mi->execute([$m[0], $m[1], $m[2], $m[3], $i, $m[0] === 'footer' ? 'Explore' : '']);
    // projects (gallery). Last number is the tile shape: 0 standard, 1 tall, 2 wide.
    $pj = $p->prepare("INSERT INTO projects(title,image,sort,col) VALUES(?,?,?,?)");
    foreach ([['Checking a system with a multimeter', 'img/tech-multimeter.jpg', 0, 1], ['Reading gauges on a service call', 'img/tech-indoor-maintenance.jpg', 1, 2], ['Rooftop unit service', 'img/rooftop-repair.jpg', 2, 0], ['A thermostat set with one touch', 'img/hand-modern-thermostat.jpg', 3, 1], ['Outdoor unit on a home wall', 'img/residential-wall-units.jpg', 4, 2], ['A wall mounted indoor unit', 'img/wall-mounted-ac-indoor.jpg', 5, 1], ['Furnace and water heater in a basement', 'img/basement-furnace-system.jpg', 6, 2], ['A supply vent on a painted wall', 'img/mint-wall-vent.jpg', 7, 0], ['Tiled roofs under a clear sky', 'img/suburb-tiled-roofs.jpg', 8, 1]] as $r) $pj->execute($r);
    // blocks
    $b = $p->prepare("INSERT INTO blocks(k,label,data) VALUES(?,?,?)");
    $b->execute(['cta', 'Call to action band (before the footer)', json_encode(['kicker' => 'Start here', 'title' => 'Hot house or cold rooms? *Let us take a look.*', 'btn' => 'Request a quote'])]);
    $b->execute(['footer', 'Footer heading and blurb', json_encode(['title' => 'Comfort, *properly done*.', 'blurb' => 'Heating and cooling for {city} homes. Plain explanations, tidy work and straight answers about licences, permits and pricing.'])]);
    // media: register the pictures already on the site (alt text written for each)
    $alts = [
        'rooftop-bucket-hat' => 'Technician in a bucket hat bending over an open rooftop air conditioning unit with a tool in hand',
        'rooftop-repair' => 'Technician in a cap and grey shirt checking the open panel of a rooftop air conditioning unit',
        'tech-kneeling-outdoors' => 'Technician in a face mask kneeling beside an outdoor unit and reading refrigerant gauges',
        'manifold-gauge-hands' => 'Close view of hands holding a refrigerant manifold gauge set with a yellow hose at an outdoor unit',
        'tech-multimeter' => 'Technician sitting on a rooftop checking an air conditioner coil with a yellow meter',
        'tech-indoor-maintenance' => 'Technician in a blue shirt and dark overalls reading gauges on an air conditioning system indoors',
        'residential-unit-wall' => 'White ductless outdoor unit mounted on a metal bracket against light siding',
        'residential-wall-units' => 'Outdoor units on a bracket beside a house wall with trees blurred in the background',
        'wall-mounted-ac-indoor' => 'White wall mounted indoor air conditioner high on a white wall',
        'basement-furnace-system' => 'Open basement with a furnace, ductwork and a water heater against a white block wall',
        'fireplace-warm-glow' => 'Orange flames glowing in a dark hearth',
        'smart-thermostat-hand' => 'Hand pressing the dial of a black wall thermostat that shows the temperature',
        'hand-modern-thermostat' => 'Arm reaching to touch a black wall thermostat beside a small digital room sensor',
        'man-adjusting-thermostat' => 'Man in a dark polo shirt adjusting a thermostat on a white wall beside a staircase',
        'woman-thermostat-bright-room' => 'Woman touching a wall thermostat in a bright room with large windows and a leafy plant',
        'inspecting-floor-vent' => 'Worker in a yellow hard hat and hi vis vest kneeling to inspect a floor vent with a clipboard',
        'round-vent-top' => 'Top view of a white round ceiling air vent with concentric rings',
        'mint-wall-vent' => 'Narrow white louvered vent on a mint green wall',
        'family-living-room' => 'Family of three relaxing in a bright living room with a blue sofa and plants',
        'suburb-tiled-roofs' => 'Tiled suburban roofs under a clear blue sky',
        'suburb-twilight' => 'Suburban rooftops with an orange glow at twilight',
    ];
    $mm = $p->prepare("INSERT OR IGNORE INTO media(path,orig_name,alt,w,h,bytes,mime,created_at) VALUES(?,?,?,?,?,?,?,?)");
    foreach (glob(__DIR__ . '/../public/img/*.jpg') as $f) {
        $n = basename($f, '.jpg'); if (preg_match('/-(480|960)$/', $n)) continue; $sz = @getimagesize($f);
        $mm->execute(["img/$n.jpg", "$n.jpg", $alts[$n] ?? '', $sz[0] ?? 0, $sz[1] ?? 0, filesize($f), 'image/jpeg', $now]);
        if (function_exists('imagewebp') && !is_file(preg_replace('/\.jpg$/', '.webp', $f))) media_make_variants("img/$n.jpg");
    }
    $cl = $p->prepare("INSERT OR IGNORE INTO checklist(k,done) VALUES(?,0)");
    foreach (['robots', 'sitemap', 'canonical', 'analytics', 'search_console', 'redirects_old', 'real_phone', 'real_content', 'licence', 'gbp', 'noindex_off'] as $k) $cl->execute([$k]);
}
