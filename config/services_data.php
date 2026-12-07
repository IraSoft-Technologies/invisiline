<?php
declare(strict_types=1);

/**
 * Complete SEO-optimized catalog for all 8 Invisible Grills & Safety Nets service verticals across India.
 * Note: Technical specifications and warranty options depend on selected material grade
 * (e.g., Garware HDPE/Nylon or SS 316/304) and site conditions, confirmed per quotation.
 */
function nivas_services(): array
{
    return [
        'safety-nets' => [
            'slug' => 'safety-nets',
            'name' => 'Safety Nets',
            'short_name' => 'Safety Nets',
            'icon' => 'shield',
            'image' => 'assets/images/service-safety-nets.jpg',
            'image_alt' => 'High-rise residential balcony protected with knotted nylon child safety net and anchored border rope',
            'seo_title' => 'Balcony & Children Safety Nets Installation Across India | Invisible Grills & Safety Nets',
            'seo_description' => 'UV HDPE & knotted nylon balcony safety nets, children safety nets, duct area safety nets, monkey nets, coconut tree safety nets & construction site safety nets across India. Get safety net price & quote.',
            'keywords' => 'safety nets, balcony safety nets, children safety nets, hdpe safety net, invisible safety net, duct area safety nets, monkey safety nets, coconut tree safety nets, construction site safety nets, safety nets price, safety net specification',
            'headline' => 'Balcony, Children, Coconut Tree & Construction Safety Nets',
            'tagline' => 'Heavy-duty knotted nylon and UV HDPE safety nets for apartment balconies, ducts, monkey deterrence, coconut trees and construction sites.',
            'summary' => 'High-rise living and open residential grounds demand reliable protection for families with young children, pets, open utility ducts and tall palms. Invisible Grills & Safety Nets supplies and installs Garware nylon and HDPE safety nets matched to exact structural specifications and site load demands.',
            'overview_paragraphs' => [
                'Standard apartment balcony railings, open staircases and internal duct areas often create gaps that raise concern for families with children and pets. Beyond residential balconies, coastal and green zones need reinforced monkey safety nets and coconut tree catch nets, while builders rely on construction site safety nets to catch falling debris.',
                'We supply clear safety net specifications across knotted nylon, braided HDPE safety nets and stainless steel invisible safety nets (invisible grills), matching twine gauge, mesh opening size and perimeter rope diameter to every site.'
            ],
            'highlights' => [
                'High-tenacity knotted nylon and braided HDPE options',
                'Heavy-duty perimeter border ropes & corrosion-resistant anchors',
                'Options tailored for children, pets, ducts and work sites',
                'Clear specification guidance — honest product grade matching',
            ],
            'sub_services' => [
                [
                    'title' => 'Children Safety Nets',
                    'desc' => 'Tightly tensioned, closely spaced balcony and corridor safety nets providing added peace of mind for families.',
                    'image' => 'assets/images/sub-safety-children.svg',
                    'image_alt' => 'Illustration of tightly tensioned fine-mesh children safety net installed on a family apartment balcony',
                ],
                [
                    'title' => 'Balcony Safety Nets',
                    'desc' => 'Full-height balcony netting shielding against accidental falls of toys, household items or pets.',
                    'image' => 'assets/images/sub-safety-balcony.svg',
                    'image_alt' => 'Illustration of full-height balcony safety net spanning from ceiling slab to glass railing',
                ],
                [
                    'title' => 'Window & Staircase Safety Nets',
                    'desc' => 'Protective infill netting for open stair railings, duplex voids and low-sill apartment windows.',
                    'image' => 'assets/images/sub-safety-window-staircase.svg',
                    'image_alt' => 'Illustration of protective infill safety netting fitted along a duplex staircase void and apartment window',
                ],
                [
                    'title' => 'Duct & Shaft Safety Nets',
                    'desc' => 'Strong horizontal and vertical shaft nets covering open internal utility wells and skylight voids.',
                    'image' => 'assets/images/sub-safety-duct-shaft.svg',
                    'image_alt' => 'Illustration of heavy-duty safety net anchored across an internal building utility duct and shaft well',
                ],
                [
                    'title' => 'Terrace & Parapet Nets',
                    'desc' => 'Extended perimeter netting raised above low terrace parapets for apartments, hostels and schools.',
                    'image' => 'assets/images/sub-safety-terrace-parapet.svg',
                    'image_alt' => 'Illustration of extended perimeter safety netting raised on posts above a rooftop terrace parapet wall',
                ],
                [
                    'title' => 'Construction & Debris Safety Nets',
                    'desc' => 'Heavy-duty perimeter containment netting to help catch tools and debris on active building sites.',
                    'image' => 'assets/images/sub-safety-construction-debris.svg',
                    'image_alt' => 'Illustration of heavy-duty green HDPE construction debris catch netting rigged on a multi-storey building',
                ],
                [
                    'title' => 'Monkey Safety Nets',
                    'desc' => 'Reinforced thicker-gauge netting engineered to deter monkeys from entering open balconies and terraces.',
                    'image' => 'assets/images/sub-safety-monkey.svg',
                    'image_alt' => 'Illustration of reinforced thick-gauge HDPE monkey safety net anchored on a balcony beside trees',
                ],
                [
                    'title' => 'Coconut Tree Safety Nets',
                    'desc' => 'High-strength overhead catch netting anchored around coconut palms to stop falling coconuts in residential compounds and resorts.',
                    'image' => 'assets/images/sub-safety-terrace-parapet.svg',
                    'image_alt' => 'Overhead catch safety net canopy installed above property zones for coconut fall protection',
                ],
            ],
            'materials' => [
                ['name' => 'Garware Twisted Nylon Safety Net', 'spec' => 'High-tenacity knotted nylon in multiple twine thicknesses (e.g. 1.5mm–2.5mm+ options)', 'best_for' => 'Balcony, children & staircase safety applications'],
                ['name' => 'Heavy-Duty Braided HDPE Net', 'spec' => 'Weather-resistant UV-treated braided cord with high abrasion resistance', 'best_for' => 'Terraces, monkey deterrence & exposed facades'],
                ['name' => 'Construction Debris / Catch Net', 'spec' => 'Layered HDPE mesh + braided safety rope border', 'best_for' => 'Building scaffolding & construction perimeters'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Site & Structural Check', 'desc' => 'We inspect wall concrete strength, railing height, anchor points and intended load exposure.'],
                ['step' => '02', 'title' => 'Grade Selection', 'desc' => 'Appropriate twine gauge, mesh opening size and border rope thickness are finalized with you.'],
                ['step' => '03', 'title' => 'Heavy Anchor Fixing', 'desc' => 'Expansion fasteners and stainless eye hooks are anchored at calculated intervals around the opening.'],
                ['step' => '04', 'title' => 'Perimeter Tensioning & Review', 'desc' => 'The net is laced cleanly onto the border rope, tensioned evenly and inspected across every tie point.'],
            ],
            'faqs' => [
                ['q' => 'What is the difference between a pigeon net and a balcony safety net?', 'a' => 'Pigeon nets use lighter, thinner twine optimized for low visibility against birds, whereas safety nets use significantly thicker knotted nylon or braided HDPE twine with heavier perimeter ropes and denser anchoring.'],
                ['q' => 'Are residential balcony safety nets the same as certified industrial fall-arrest equipment?', 'a' => 'No. Standard residential balcony and child safety nets are protective enclosures and should not automatically be treated as certified industrial OSHA/IS fall-arrest systems. If a commercial project requires certified fall-arrest testing, specify that upfront so suitable certified systems can be discussed.'],
                ['q' => 'Can safety nets also keep pigeons out at the same time?', 'a' => 'Yes, when selected with an appropriate mesh size (typically 35–40 mm or finer depending on bird species), a balcony safety net provides dual child-safety and bird-exclusion functionality.'],
                ['q' => 'What affects construction site and coconut tree safety net specifications and pricing?', 'a' => 'Construction site catch nets and coconut tree safety nets require heavy braided HDPE twine (typically 2.5mm–3.5mm+), denser border ropes and steel wire or tree-clamp anchoring, so pricing per sq. ft. differs from lightweight residential balcony nets.'],
                ['q' => 'How is warranty handled on safety nets?', 'a' => 'Warranty coverage varies by the chosen Garware or nylon/HDPE product grade, UV exposure and installation conditions. Exact applicable warranty terms are clearly stated on your quotation.'],
            ],
            'pricing_factors' => [
                'Opening height and running length (measured in square feet across each balcony or shaft span)',
                'Net twine gauge & material (knotted twisted nylon vs UV-treated braided HDPE & border rope thickness)',
                'Floor elevation, facade overhang access and concrete vs UPVC/metal mounting substrates',
                'Choice of material supply only, installation-only labour, or full material + installation execution',
            ],
            'maintenance_tips' => [
                'Wash away dust or rain residue periodically using mild soapy water and a soft hose spray — avoid bleach or harsh acidic cleaners.',
                'Inspect perimeter border ropes, knots and stainless eye-hooks every 6 months after monsoon winds or storms.',
                'Keep sharp objects, hot exhaust outlets and lit incense away from synthetic nylon or HDPE cords.',
            ],
            'related_blogs' => ['balcony-safety-net-guide', 'child-safety-net-guide', 'pet-safety-net-guide', 'hdpe-vs-nylon-safety-nets'],
            'related' => ['invisible-grills', 'pigeon-nets', 'ac-duct-protection', 'sports-nets'],
        ],
        'pigeon-nets' => [
            'slug' => 'pigeon-nets',
            'name' => 'Pigeon Nets',
            'short_name' => 'Pigeon Nets',
            'icon' => 'pigeon',
            'image' => 'assets/images/service-pigeon-nets.jpg',
            'image_alt' => 'Modern apartment balcony fitted with clean UV-stabilized pigeon protection netting',
            'seo_title' => 'Pigeon Net Installation & Supply Across India | Invisible Grills & Safety Nets',
            'seo_description' => 'UV-stabilized Garware HDPE & nylon pigeon net installation for balconies, windows, AC outdoor units & utility ducts. Residential & commercial supply across India. Request a quote.',
            'keywords' => 'pigeon nets, balcony pigeon net installation, pigeon nets near me, pigeon nets Bengaluru, pigeon nets Hyderabad, pigeon nets Chennai, pigeon nets Pune, pigeon nets Mumbai, pigeon nets Kerala, Garware pigeon net',
            'headline' => 'Pigeon Net Installation & Material Supply',
            'tagline' => 'Keep pigeons out of balconies, windows, AC units and utility ducts while preserving sunlight and airflow.',
            'summary' => 'Pigeons nesting in balconies, AC ledges and ventilation ducts create persistent hygiene, odour and maintenance issues. Invisible Grills & Safety Nets supplies and installs UV-stabilized Garware HDPE and nylon pigeon nets tailored to apartment openings without blocking natural light.',
            'overview_paragraphs' => [
                'Open residential balconies, utility spaces and outdoor AC platforms quickly become sheltered roosting spots for pigeons. Over time, droppings stain tiles, corrode metal AC brackets, clog drain outlets and trigger respiratory discomfort for residents.',
                'Our pigeon protection netting forms a clean, unobtrusive physical barrier across your opening. Depending on architectural clearance and sun exposure, we offer transparent-look monofilament HDPE or braided knotted netting options anchored neatly with stainless hooks and perimeter rope.'
            ],
            'highlights' => [
                'Maintains natural daylight and cross-ventilation',
                'Garware UV-stabilized HDPE & nylon grade options',
                'Non-harmful bird exclusion — keeps birds out safely',
                'Material supply, installation-only, or turnkey options',
            ],
            'sub_services' => [
                ['title' => 'Balcony Pigeon Nets', 'desc' => 'Custom-measured perimeter netting anchored cleanly from slab soffit to balcony parapet without drilling excess holes.'],
                ['title' => 'Window & Ventilator Nets', 'desc' => 'Fine-mesh window netting allowing windows to remain open for fresh air while keeping pigeons and crows outside.'],
                ['title' => 'AC Outdoor Unit Pigeon Nets', 'desc' => 'Removable or hinged-access netting around split-AC compressors so technicians can service units effortlessly.'],
                ['title' => 'Duct & Shaft Area Nets', 'desc' => 'Vertical and horizontal shaft sealing for apartment utility ducts, preventing nesting across multi-floor voids.'],
                ['title' => 'Terrace & Open Area Nets', 'desc' => 'Large-span overhead netting for open terraces, setbacks, pergolas and courtyard cutouts.'],
                ['title' => 'Building-Covering Pigeon Nets', 'desc' => 'Facade and elevation exclusion nets for commercial complexes, hospitals, warehouses and institutions.'],
            ],
            'materials' => [
                ['name' => 'Garware HDPE Monofilament Net', 'spec' => 'UV-stabilized virgin HDPE, lightweight & low visibility', 'best_for' => 'Sunny residential balconies & windows'],
                ['name' => 'Braided Nylon / HDPE Knotted Net', 'spec' => 'High-tenacity twisted twine options in custom mesh sizes', 'best_for' => 'Duct shafts, commercial ledges & windy terraces'],
                ['name' => 'Perimeter Anchor Hardware', 'spec' => 'Marine-grade border rope, rust-resistant screw hooks & nylon ties', 'best_for' => 'Secure tensioning across concrete & UPVC frames'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Opening Assessment', 'desc' => 'Share photos or schedule a site visit to check balcony geometry, AC access and sun exposure.'],
                ['step' => '02', 'title' => 'Mesh & Material Selection', 'desc' => 'Choose the appropriate Garware HDPE or nylon mesh thickness and colour to blend with your facade.'],
                ['step' => '03', 'title' => 'Clean Anchoring', 'desc' => 'Hooks and perimeter cord are aligned cleanly along concrete edges and secured at uniform tension.'],
                ['step' => '04', 'title' => 'Tension & Gap Check', 'desc' => 'Every corner and AC pipe pass-through is inspected to ensure zero gaps remain for bird entry.'],
            ],
            'faqs' => [
                ['q' => 'Does a pigeon net block sunlight or breeze on my balcony?', 'a' => 'No. Fine-gauge UV-stabilized pigeon nets are engineered with open mesh spacing that lets natural daylight and breeze pass freely while stopping birds.'],
                ['q' => 'Can I access my AC outdoor unit after net installation?', 'a' => 'Yes. We can configure detachable fasteners or neat access edges around outdoor AC units so routine AC servicing remains easy.'],
                ['q' => 'Do you supply pigeon net material without installation?', 'a' => 'Yes. Invisible Grills & Safety Nets offers material-only supply, installation-only labour support, and complete material-plus-installation packages across India.'],
                ['q' => 'How is pigeon net installation priced?', 'a' => 'Pricing depends on total square footage, mesh grade (such as Garware HDPE vs heavier knotted twine), site height and accessibility. Contact us for a tailored quote.'],
            ],
            'pricing_factors' => [
                'Balcony or window span area (square footage) and number of sides requiring perimeter closure',
                'Selected Garware HDPE monofilament or braided nylon thickness and colour option',
                'Whether detachable access fasteners around split-AC compressors or pipe cutouts are needed',
                'Scope selection: net rolls/cut panels only, fitting labour, or turnkey installation',
            ],
            'maintenance_tips' => [
                'Hose off bird feathers or urban dust gently once a season; detaching dry leaves keeps airflow unobstructed.',
                'Open only designated zipper/hook access clips when AC technicians service outdoor units so tension stays even.',
                'Check perimeter tie cords and corner hooks annually, especially on sun-drenched west-facing balconies.',
            ],
            'related_blogs' => ['pigeon-net-price-india', 'best-pigeon-net-for-balcony', 'pigeon-net-vs-bird-spikes', 'pigeon-net-lifespan', 'clean-pigeon-safety-nets'],
            'related' => ['ac-duct-protection', 'bird-nets', 'bird-spikes', 'safety-nets'],
        ],
        'invisible-grills' => [
            'slug' => 'invisible-grills',
            'name' => 'Invisible Grills',
            'short_name' => 'Invisible Grills',
            'icon' => 'grill',
            'image' => 'assets/images/service-invisible-grills.jpg',
            'image_alt' => 'Close-up of tensioned stainless steel invisible grill cables in dark architectural aluminium track',
            'seo_title' => 'SS 316 & SS 304 Invisible Grills for Balconies | Invisible Grills & Safety Nets',
            'seo_description' => 'SS 316 & SS 304 invisible grills for balconies, windows & staircases across India. Tensioned stainless cables in aluminium tracks — request a quote.',
            'keywords' => 'invisible grills, invisible safety net, invisible grill for balcony, SS 316 invisible grill, SS 304 invisible grill, window invisible grill, invisible grill price per sqft, balcony invisible grill installation India',
            'headline' => 'SS 316 & SS 304 Invisible Grills for Balconies & Windows',
            'tagline' => 'High-tensile stainless-steel cable invisible grills and invisible safety nets that secure high-rise balconies without blocking views or ventilation.',
            'summary' => 'Traditional iron box grills make modern balconies feel caged and trap dust. Invisible grills — often searched as invisible safety nets — use tensioned SS 316 or SS 304 stainless-steel cables locked inside heavy-duty powder-coated aluminium tracks for unobstructed views and strong child and balcony protection.',
            'overview_paragraphs' => [
                'Invisible grills use thin yet high-tensile multi-strand stainless-steel cables (commonly nylon-coated for smooth touch and corrosion resistance) spaced cleanly at 2-inch or 3-inch intervals inside heavy-duty aluminium profiles.',
                'Ideal for upscale apartments, villas and commercial facades where HOA/society elevation rules restrict bulky MS grills, invisible grills offer open sightlines, easy cleaning and quick emergency release options where required.'
            ],
            'highlights' => [
                'Unobstructed skyline & garden views with modern aesthetics',
                'SS 316 marine-grade & SS 304 stainless cable options',
                'Powder-coated aluminium tracks in white, black or bronze',
                'Vertical or horizontal cable layouts with optional stiffener wire',
            ],
            'sub_services' => [
                ['title' => 'Balcony Invisible Grills', 'desc' => 'Floor-to-ceiling or parapet-to-ceiling vertical cable grills preserving panoramic apartment views.'],
                ['title' => 'Window Invisible Grills', 'desc' => 'Slim window frames with horizontal or vertical SS cables keeping rooms bright and airy without iron bars.'],
                ['title' => 'Staircase & Mezzanine Grills', 'desc' => 'Clean linear cable balustrades for duplex indoor staircases and double-height gallery spaces.'],
                ['title' => 'Open-Area & French Door Grills', 'desc' => 'Custom-fitted tracks for wide sliding glass openings, sit-outs and terrace openings.'],
                ['title' => 'Commercial & Hotel Facade Grills', 'desc' => 'Consistent architectural safety railings across offices, serviced apartments and commercial corridors.'],
            ],
            'materials' => [
                ['name' => 'SS 316 Marine-Grade Cable', 'spec' => '7x7 or 7x19 strand stainless core with clear/black nylon protective jacket (2.0mm–2.5mm+ options)', 'best_for' => 'Coastal & monsoon cities (Mumbai, Chennai, Kerala, Visakhapatnam) & high-humidity zones'],
                ['name' => 'SS 304 Grade Cable', 'spec' => 'High-tensile stainless steel cable with protective outer coating', 'best_for' => 'Inland residential apartments & dry indoor staircases'],
                ['name' => 'Heavy-Duty Aluminium Track', 'spec' => 'Extruded anodized/powder-coated aluminium channel with concealed fasteners & end caps', 'best_for' => 'Clean architectural finish matching UPVC/aluminium frames'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Laser Measurement', 'desc' => 'Exact height, width, parapet slope and ceiling slab alignment are measured on-site.'],
                ['step' => '02', 'title' => 'Track & Cable Spec', 'desc' => 'Confirm SS 316 vs 304 cable thickness, 2" or 3" spacing, and vertical/horizontal orientation.'],
                ['step' => '03', 'title' => 'Channel Anchoring', 'desc' => 'Aluminium tracks are anchored securely with stainless fasteners into concrete/masonry substrate.'],
                ['step' => '04', 'title' => 'Uniform Tensioning & Capping', 'desc' => 'Cables are tensioned evenly, fitted with cross-stiffeners if tall spans require, and sealed with neat cover strips.'],
            ],
            'faqs' => [
                ['q' => 'Can invisible grills also stop pigeons?', 'a' => 'Standard 2-inch cable spacing blocks large pigeons from squeezing through most spans, though very small gaps near corners or sides may still allow small birds. Where total bird exclusion is priority, combining or choosing fine pigeon netting may be recommended.'],
                ['q' => 'Should I choose SS 316 or SS 304 cables?', 'a' => 'For coastal and heavy-monsoon regions like Mumbai, Chennai, Kerala or Visakhapatnam — or exposed balconies facing rain — SS 316 offers superior rust resistance. For sheltered inland balconies in Bengaluru, Hyderabad or Pune, SS 304 is a cost-effective option.'],
                ['q' => 'Do tall balconies shake or bend when pushed?', 'a' => 'For spans taller than 7–8 feet, we incorporate subtle horizontal cross-stiffener wires to minimize cable deflection and maintain firm tension.'],
                ['q' => 'Will apartment associations allow invisible grills?', 'a' => 'Most modern gated communities prefer invisible grills over bulky MS grills because they maintain uniform exterior facade appearance from street level.'],
            ],
            'pricing_factors' => [
                'Total opening area in square feet and vertical vs horizontal cable orientation',
                'Cable steel grade (coastal/monsoon SS 316 vs inland SS 304) and outer nylon jacket thickness',
                'Cable gap spacing (standard 2-inch vs 3-inch) and requirement for intermediate horizontal stiffener cables on tall spans',
                'Powder-coated aluminium profile colour matching and parapet/ceiling mounting complexity',
            ],
            'maintenance_tips' => [
                'Wipe cables and extruded aluminium tracks periodically with a damp microfiber cloth and plain water — skip abrasive scouring pads.',
                'Avoid hanging wet rugs, potted planters or laundry hangers directly on tensioned stainless cables.',
                'In coastal cities, rinse exterior tracks occasionally with fresh water to wash away salt spray deposits.',
            ],
            'related_blogs' => ['ss304-vs-ss316-invisible-grills', 'invisible-grill-price-bangalore', 'invisible-grill-vs-traditional-grill', 'invisible-grill-safety', 'invisible-grill-maintenance'],
            'related' => ['safety-nets', 'pigeon-nets', 'cloth-hangers', 'shade-nets'],
        ],
        'cloth-hangers' => [
            'slug' => 'cloth-hangers',
            'name' => 'Cloth Hangers',
            'short_name' => 'Cloth Hangers',
            'icon' => 'hanger',
            'image' => 'assets/images/service-cloth-hangers.jpg',
            'image_alt' => 'Modern apartment utility area with ceiling-mounted stainless steel pulley cloth drying hanger',
            'seo_title' => 'Ceiling Pulley & Balcony Cloth Hangers | Invisible Grills & Safety Nets',
            'seo_description' => 'Space-saving stainless steel ceiling pulley cloth hangers, overhead balcony dryers and folding wall racks for apartments across India. Supply & neat installation. Request a quote.',
            'keywords' => 'ceiling cloth hangers, balcony cloth hanger, pulley cloth dryer, cloth hangers Bengaluru, cloth hangers Hyderabad, cloth hangers Chennai, cloth hangers Pune, cloth hangers Mumbai, stainless steel cloth drying rack',
            'headline' => 'Space-Saving Ceiling & Balcony Cloth Hangers',
            'tagline' => 'Reclaim balcony floor space with smooth-gliding ceiling pulley drying rods, wall-mounted racks and custom utility hangers.',
            'summary' => 'Floor drying stands clutter compact apartment balconies and trip walkways. Invisible Grills & Safety Nets supplies and installs rust-resistant ceiling pulley cloth hangers and wall-mounted drying systems that lift laundry neatly up out of the way.',
            'overview_paragraphs' => [
                'Our ceiling-mounted pulley systems allow you to lower each stainless-steel drying pipe individually to waist height, hang wet laundry effortlessly, and raise it cleanly toward the ceiling where warm air circulates fastest.',
                'Available in multiple pipe lengths (4 ft to 8 ft+) and configurations (3-pipe, 6-pipe or custom spans), we install neatly onto concrete ceilings, utility passages or side walls without damaging false ceilings.'
            ],
            'highlights' => [
                'Frees up 100% of balcony & utility floor area',
                'Independent pulley-operated stainless steel / aluminium rods',
                'Individual lowering & locking cleat for effortless lifting',
                'Smooth nylon/braided cords & corrosion-resistant brackets',
            ],
            'sub_services' => [
                ['title' => 'Ceiling Pulley Cloth Hangers', 'desc' => '6-pipe or custom ceiling-hung rods with individual rope controls and neat wall-mounted locking cleats.'],
                ['title' => 'Balcony Overhead Dryers', 'desc' => 'Tailored overhead racks mounted securely along narrow residential balconies above eye level.'],
                ['title' => 'Wall-Mounted Folding Racks', 'desc' => 'Compact accordion or drop-down wall racks ideal where overhead ceiling mounting isn’t feasible.'],
                ['title' => 'Utility Area Clothes Dryers', 'desc' => 'Heavy-duty multi-rod drying stations installed right above washing machines in utility corridors.'],
                ['title' => 'Motorised / Smart Dryers (On Request)', 'desc' => 'Remote-operated ceiling drying units subject to electrical provision and product availability.'],
            ],
            'materials' => [
                ['name' => 'Stainless Steel (202 / 304) Pipes', 'spec' => 'Rust-resistant hollow rods engineered to hold heavy wet laundry without sagging', 'best_for' => 'Long-term utility balconies & humid coastal homes'],
                ['name' => 'Anodised Aluminium Alloy Channels', 'spec' => 'Lightweight powder-coated brackets & smooth pulley wheels', 'best_for' => 'Corrosion-free overhead tracks & sleek interior look'],
                ['name' => 'High-Strength Braided Pulley Cord', 'spec' => 'UV & friction-resistant rope routed via dual wall cleats', 'best_for' => 'Smooth daily raising & lowering of heavy loads'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ceiling & Clearance Check', 'desc' => 'Measure utility width, wall depth, door swing clearance and check for false ceilings.'],
                ['step' => '02', 'title' => 'Pipe Length & Count Selection', 'desc' => 'Pick 4 ft, 5 ft, 6 ft, 7 ft or 8 ft rods and 3-pipe or 6-pipe spacing based on family laundry volume.'],
                ['step' => '03', 'title' => 'Bracket & Pulley Fixing', 'desc' => 'Overhead pulley brackets and the side-wall locking cleat are drilled and anchored cleanly.'],
                ['step' => '04', 'title' => 'Load & Balance Test', 'desc' => 'Each rod is tested for smooth level travel, cleat locking security and tangle-free operation.'],
            ],
            'faqs' => [
                ['q' => 'Can ceiling cloth hangers be installed if I have a POP or gypsum false ceiling?', 'a' => 'Yes, provided anchor rods can reach the structural RCC slab above, or by opting for a wall-mounted folding dryer attached directly to load-bearing masonry walls.'],
                ['q' => 'How much weight can each rod carry?', 'a' => 'Standard stainless steel pulley rods are designed for typical daily wet family laundry distributed evenly across the pipe. Exact pipe gauge and capacity specs are provided with your selected model.'],
                ['q' => 'What sizes are available for small utility balconies?', 'a' => 'We offer compact 4-foot and 5-foot lengths as well as larger 6-foot to 8-foot installations, or staggered layouts around beams and doors.'],
            ],
            'pricing_factors' => [
                'Pipe length (4 ft, 5 ft, 6 ft, 7 ft or 8 ft) and rod count (typically 3-pipe or 6-pipe assemblies)',
                'Rod & bracket metallurgy (SS 202 vs corrosion-resistant SS 304 / anodised alloy channels)',
                'Concrete slab mounting height and any extension rods needed around false ceilings or beams',
                'Supply-only kit order vs technician ceiling fitting across balconies or utility corridors',
            ],
            'maintenance_tips' => [
                'Distribute heavy wet garments evenly across the full rod rather than clustering weight at one end.',
                'Lower and raise pipes smoothly via the cleat cords instead of pulling rods downward abruptly.',
                'Check nylon pulley ropes annually for fraying near ceiling wheels and lubricate axle pins lightly if noisy.',
            ],
            'related_blogs' => ['ceiling-cloth-hanger-guide', 'balcony-safety-net-guide', 'best-pigeon-net-for-balcony'],
            'related' => ['pigeon-nets', 'invisible-grills', 'shade-nets', 'safety-nets'],
        ],
        'sports-nets' => [
            'slug' => 'sports-nets',
            'name' => 'Sports Nets',
            'short_name' => 'Sports Nets',
            'icon' => 'sports',
            'image' => 'assets/images/service-sports-nets.jpg',
            'image_alt' => 'Outdoor box cricket practice net enclosure with green turf and taut high-density netting',
            'seo_title' => 'Cricket, Football & Sports Net Installation | Invisible Grills & Safety Nets',
            'seo_description' => 'Garware knotted HDPE & nylon cricket practice nets, box cricket turf enclosures, football boundary & terrace nets for academies, schools & rooftops across India. Request a quote.',
            'keywords' => 'cricket practice nets, box cricket nets, box cricket setup, sports nets Bengaluru, sports nets Hyderabad, sports nets Chennai, sports nets Pune, sports nets Mumbai, Garware cricket net',
            'headline' => 'Cricket Practice, Box Cricket & Sports Netting',
            'tagline' => 'High-impact sports enclosures, practice lanes and perimeter ball-stop netting for academies, schools, turfs and private grounds.',
            'summary' => 'Whether building a commercial box-cricket turf, school practice lane or residential terrace sports corner, Invisible Grills & Safety Nets supplies and installs UV-stabilized Garware sports netting engineered to absorb repeated high-velocity ball impact.',
            'overview_paragraphs' => [
                'Sports netting faces constant kinetic shock from leather cricket balls, tennis balls, footballs and outdoor sun exposure. Choosing the wrong mesh size or low-grade twine leads to rapid tearing, sagging roofs and runaway balls.',
                'We supply both raw net material and complete turnkey pole-and-cable installations with high-tensile wire ropes, turnbuckles and reinforced corner gussets.'
            ],
            'highlights' => [
                'High-impact Garware HDPE & knotted nylon sports grades',
                'Custom dimensions for box cricket, academies & rooftops',
                'Heavy galvanized tension wires & perimeter borders',
                'Supplied as net rolls/panels or full turnkey installation',
            ],
            'sub_services' => [
                ['title' => 'Cricket Practice Nets', 'desc' => 'Dedicated single-lane or multi-lane batting and bowling practice cages with overhead roof coverage.'],
                ['title' => 'Box Cricket Turf Enclosures', 'desc' => 'Full commercial roof-and-wall box cricket netting designed for high-traffic rooftop and ground turfs.'],
                ['title' => 'Perimeter Ball-Stop Nets', 'desc' => 'High-elevation boundary netting behind goalposts and pitches to protect neighboring windows and roads.'],
                ['title' => 'Football & Futsal Nets', 'desc' => 'Heavy-cord boundary and goal nets resisting high-energy football strikes outdoors.'],
                ['title' => 'Volleyball & Badminton Nets', 'desc' => 'Regulation court nets and surrounding practice enclosure barriers for schools and residential clubs.'],
            ],
            'materials' => [
                ['name' => 'Garware Twisted HDPE Cricket Net', 'spec' => 'UV-treated knotted HDPE (2.0mm–3.0mm+ twine options, 40–48mm mesh)', 'best_for' => 'Cricket practice cages & box cricket roofs/walls'],
                ['name' => 'Heavy Nylon Impact Net', 'spec' => 'High elasticity knot-locked nylon absorbing hard leather-ball impact', 'best_for' => 'Professional cricket academies & indoor bowling bays'],
                ['name' => 'Galvanized Tension Cable & Turnbuckles', 'spec' => 'GI wire ropes with eye bolts, pulleys & steel pole clamps', 'best_for' => 'Keeping large commercial turf spans taut without mid-span sag'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ground & Pole Layout', 'desc' => 'Measure pitch length, bay width, pole height and sun/wind direction across the turf or terrace.'],
                ['step' => '02', 'title' => 'Mesh Impact Specification', 'desc' => 'Select appropriate twine thickness and mesh aperture for leather balls, tennis balls or footballs.'],
                ['step' => '03', 'title' => 'GI Cable Rigging', 'desc' => 'Steel perimeter wire ropes are stretched between poles with turnbuckles to prevent sagging.'],
                ['step' => '04', 'title' => 'Net Hanging & Bottom Skirt', 'desc' => 'Side walls and roof panels are clipped cleanly along cables with weighted bottom skirts to prevent ball bounce-outs.'],
            ],
            'faqs' => [
                ['q' => 'What mesh size works best for cricket practice nets?', 'a' => 'A 40 mm to 45 mm square/diamond mesh reliably stops standard cricket and tennis balls while keeping airflow unobstructed across the enclosure.'],
                ['q' => 'Can you install box cricket nets on a commercial building rooftop?', 'a' => 'Yes. Rooftop box cricket setups use custom steel columns anchored safely without compromising waterproofing, paired with tall overhead roof netting.'],
                ['q' => 'Do you sell cricket net material directly to schools or contractors?', 'a' => 'Yes, we supply custom-cut and finished sports net panels across India, or provide complete on-site installation.'],
            ],
            'pricing_factors' => [
                'Court or cage perimeter & overhead roof surface area (height × running wall + ceiling span)',
                'Impact twine thickness & material (2.0mm–3.0mm+ Garware HDPE vs knotted nylon for hard-ball academies)',
                'Requirement for steel support poles, GI tension wires, turnbuckles & bottom weight skirts',
                'Panel-only material supply (confirmed on enquiry) vs full rooftop or turf frame installation',
            ],
            'maintenance_tips' => [
                'Inspect lower impact zones behind batsman/keeper stalls and corner turnbuckles before heavy tournament seasons.',
                'Re-tension overhead GI wire cables annually to minimize roof net sag under wind or bird perching.',
                'Patch stray torn diamond meshes promptly with nylon mending twine before openings widen.',
            ],
            'related_blogs' => ['terrace-cricket-practice-net', 'hdpe-vs-nylon-safety-nets', 'terrace-shade-nets-guide'],
            'related' => ['shade-nets', 'safety-nets', 'bird-nets', 'pigeon-nets'],
        ],
        'bird-nets' => [
            'slug' => 'bird-nets',
            'name' => 'Bird Nets',
            'short_name' => 'Bird Nets',
            'icon' => 'bird',
            'image' => 'assets/images/service-bird-nets.jpg',
            'image_alt' => 'Apartment ventilation shaft cleanly sealed with black UV-treated HDPE bird exclusion netting',
            'seo_title' => 'Bird Protection Nets for Ducts, Roofs & Buildings | Invisible Grills & Safety Nets',
            'seo_description' => 'Humane UV-stabilized HDPE anti-bird nets for sparrows, pigeons & crows across ducts, warehouses, solar panels & apartments. Supply & installation across India. Get a free quote.',
            'keywords' => 'bird nets, anti bird net, bird netting service, duct bird net, warehouse bird net, sparrow net, solar panel bird netting, bird net installation AP',
            'headline' => 'All-Species Bird Exclusion Netting',
            'tagline' => 'Tailored mesh apertures to block pigeons, sparrows, crows and mynas across residential ducts, roofs, warehouses and commercial spaces.',
            'summary' => 'While standard pigeon netting uses ~38–50 mm mesh, smaller birds like sparrows or bats require tighter 19–25 mm apertures. Invisible Grills & Safety Nets selects exact bird-net grades matched to the nuisance species and opening size.',
            'overview_paragraphs' => [
                'Commercial warehouses, food processing bays, hospital courtyards, apartment pipe shafts and attic eaves often face nesting by diverse bird species beyond pigeons alone.',
                'Selecting the right mesh aperture, colour (black for minimum visual glare against dark shafts, white/stone for light ceilings) and UV treatment ensures clean, humane exclusion over years of outdoor weather.'
            ],
            'highlights' => [
                'Species-matched mesh sizes (from fine sparrow mesh to crow/pigeon mesh)',
                'UV-stabilized HDPE & nylon options for harsh Indian summers',
                'Ideal for factories, godowns, solar panels & deep shafts',
                'Available in black, translucent, green or stone-grey hues',
            ],
            'sub_services' => [
                ['title' => 'Ventilation Duct & Shaft Bird Nets', 'desc' => 'Full multi-storey vertical or top-cap shaft sealing protecting plumbing and exhaust risers.'],
                ['title' => 'Warehouse & Factory Shed Bird Nets', 'desc' => 'Under-truss and skylight bird exclusion keeping industrial inventory and cleanrooms hygienic.'],
                ['title' => 'Solar Panel Perimeter Bird Screening', 'desc' => 'Restricting birds from nesting underneath rooftop solar arrays without shading photovoltaic cells.'],
                ['title' => 'Sparrow & Small-Bird Fine Nets', 'desc' => 'Tighter 19–25 mm aperture netting tailored where sparrows or smaller birds enter balconies and eaves.'],
                ['title' => 'Balcony, Terrace & Courtyard Bird Nets', 'desc' => 'Clean everyday architectural protection for apartments, villas and commercial atriums.'],
            ],
            'materials' => [
                ['name' => 'Fine-Aperture HDPE Bird Net', 'spec' => 'Smaller mesh geometry (e.g. 20mm–25mm) for sparrows & small birds', 'best_for' => 'Food facilities, utility ducts & eaves'],
                ['name' => 'Standard Garware Bird Control Net', 'spec' => '38mm–50mm knotted/monofilament UV-treated HDPE', 'best_for' => 'Crows, pigeons & large architectural voids'],
                ['name' => 'Stainless Cable & Hog-Ring Rigging', 'spec' => 'Perimeter steel support wire for wide commercial spans', 'best_for' => 'Factories, godowns & long building setbacks'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Species & Entry Mapping', 'desc' => 'Identify whether sparrows, pigeons or crows are nesting and locate every roosting gap.'],
                ['step' => '02', 'title' => 'Aperture & Color Matching', 'desc' => 'Match mesh aperture to the smallest target bird and choose low-glare black or neutral twine.'],
                ['step' => '03', 'title' => 'Perimeter Wire Framing', 'desc' => 'Wide spans receive tensioned stainless/GI support lines along perimeter beams.'],
                ['step' => '04', 'title' => 'Zipper Access & Sealing', 'desc' => 'Optional maintenance zippers or access clips are added near pipes, valves or HVAC units.'],
            ],
            'faqs' => [
                ['q' => 'How is a Bird Net different from a Pigeon Net?', 'a' => 'Pigeon nets specifically target pigeons (typically ~40–50 mm mesh), whereas Bird Nets cover broader species such as sparrows, mynas or crows using tighter or specialized mesh sizes and heavier commercial rigging where needed.'],
                ['q' => 'Will birds get trapped inside the net?', 'a' => 'No. Proper taut installation with zero slack pockets ensures birds bounce away safely and cannot roost or become entangled.'],
                ['q' => 'Can bird nets be installed in industrial sheds and warehouses?', 'a' => 'Yes. We supply and install overhead under-truss bird exclusion systems for commercial godowns, parking bays and institutional buildings.'],
            ],
            'pricing_factors' => [
                'Target bird species mesh size (tight 20–25 mm sparrow mesh vs 38–50 mm pigeon/crow mesh)',
                'Span width, multi-floor vertical shaft drop height and commercial steel truss rigging complexity',
                'Peripheral stainless wire cable framing, zipper access ports and boom/scaffolding requirements',
                'Custom net fabrication supply vs turnkey industrial & residential fitting',
            ],
            'maintenance_tips' => [
                'Keep warehouse skylight & utility shaft zipper access ports closed after MEP or AC plumbing inspections.',
                'Check perimeter hog-rings and cable clamps annually for vibration loosening on commercial sheds.',
                'Rinse exterior balcony or louver bird nets gently with water to remove airborne dust.',
            ],
            'related_blogs' => ['duct-pigeon-protection', 'ac-outdoor-unit-pigeon-protection', 'stop-pigeons-entering-balcony', 'pigeon-net-vs-bird-spikes'],
            'related' => ['ac-duct-protection', 'pigeon-nets', 'bird-spikes', 'safety-nets'],
        ],
        'bird-spikes' => [
            'slug' => 'bird-spikes',
            'name' => 'Bird Spikes',
            'short_name' => 'Bird Spikes',
            'icon' => 'spike',
            'image' => 'assets/images/service-bird-spikes.jpg',
            'image_alt' => 'Clean stainless steel and polycarbonate bird deterrent spikes neatly installed on building ledge',
            'seo_title' => 'Anti-Bird Spikes for Buildings & Balconies | Invisible Grills & Safety Nets',
            'seo_description' => 'Humane UV-resistant polycarbonate & SS 304 pin anti-bird spikes for ledges, parapets, AC tops and commercial signboards across India. Material supply & fitting. Request a quote.',
            'keywords' => 'bird spikes, pigeon spikes, polycarbonate bird spikes, stainless steel bird spikes, ledge bird deterrent, AC unit bird spikes, bird spikes India',
            'headline' => 'Polycarbonate & Stainless-Steel Bird Spikes',
            'tagline' => 'Prevent pigeons and crows from perching on parapet walls, window sills, signage boards and AC compressors.',
            'summary' => 'Where netting isn’t practical — such as narrow compound walls, exterior AC ledges, roof ridges or shop signboards — bird spikes make landing uncomfortable without injuring birds, keeping ledges spotless.',
            'overview_paragraphs' => [
                'Birds naturally seek flat elevated ledges where they can perch and scout below. Installing clean rows of blunt-tipped polycarbonate or stainless-steel spikes removes their foothold immediately.',
                'Important honest guidance: bird spikes are targeted surface deterrents for ledges and projections. For enclosed areas like deep balconies or AC recesses where complete exclusion is needed, netting remains the recommended solution.'
            ],
            'highlights' => [
                'Blunt-tipped humane deterrent — prevents landing without injury',
                'UV-stabilized polycarbonate base & stainless steel pin options',
                'Adhesive or screw mounting for stone, metal, UPVC & concrete',
                'Available for DIY material supply or scheduled technician installation',
            ],
            'sub_services' => [
                ['title' => 'Balcony Parapet & Ledge Spikes', 'desc' => 'Keeps exterior parapet tops clean where you want an open sky view without netting.'],
                ['title' => 'Window Sill & Sunshade Chajja Spikes', 'desc' => 'Prevents noisy early-morning perching and staining right outside bedroom windows.'],
                ['title' => 'AC Unit & Pipe Rack Spikes', 'desc' => 'Protects flat outdoor compressor tops and exposed conduit shelves from bird droppings.'],
                ['title' => 'Signage, Beam & Roof Ridge Spikes', 'desc' => 'Keeps commercial shop boards, CCTV brackets, solar edges and beams spotless.'],
            ],
            'materials' => [
                ['name' => 'Full Polycarbonate Bird Spikes', 'spec' => 'Transparent UV-resistant virgin polycarbonate strip with multi-angle pins', 'best_for' => 'Residential ledges, window sills & subtle low-visibility installation'],
                ['name' => 'SS Pin on Polycarbonate Base', 'spec' => '304 stainless steel flexible wires anchored into weatherproof polycarbonate track', 'best_for' => 'Long-term commercial ledges, signage & high sun exposure'],
                ['name' => 'Weatherproof Mounting Adhesive / Screws', 'spec' => 'Exterior polyurethane/silicone adhesive or corrosion-resistant anchors', 'best_for' => 'Zero-drill tile/granite surfaces or textured concrete'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ledge Width Measurement', 'desc' => 'Measure ledge depth (wide ledges may need two parallel rows to avoid rear landing gaps).'],
                ['step' => '02', 'title' => 'Surface Cleaning', 'desc' => 'Clean dust and old droppings thoroughly so adhesives or fasteners bond cleanly.'],
                ['step' => '03', 'title' => 'Strip Alignment', 'desc' => 'Snap or bond polycarbonate/SS spike strips edge-to-edge along the outer landing line.'],
                ['step' => '04', 'title' => 'Adhesion & Gap Check', 'desc' => 'Verify firm bonding on corners and brackets so birds cannot perch between strips.'],
            ],
            'faqs' => [
                ['q' => 'Do bird spikes harm pigeons or other birds?', 'a' => 'No. Quality bird spikes have blunt-ended tips designed solely to remove flat landing space, encouraging birds to fly to natural trees instead.'],
                ['q' => 'Should I choose bird spikes or pigeon netting for my balcony?', 'a' => 'If birds are entering inside your balcony to nest on the floor or AC unit, netting provides full exclusion. Bird spikes work best on narrow outer parapets, roof cornices and shop boards where netting cannot be enclosed.'],
                ['q' => 'Can spikes be installed on granite or painted ledges without drilling?', 'a' => 'Yes, clean stone, metal and smooth painted surfaces can be fitted using exterior-grade structural silicone/polyurethane adhesive or cable ties on pipes.'],
            ],
            'pricing_factors' => [
                'Total running feet of parapet wall, window sill, beam or signboard edge requiring coverage',
                'Base and pin grade (all-polycarbonate transparent strips vs stainless steel 304 pins on UV polycarbonate base)',
                'Ledge width (wide beams/parapets over 6 inches often need dual parallel rows for full coverage)',
                'DIY carton material supply vs height-access technician mounting with industrial adhesive/screws',
            ],
            'maintenance_tips' => [
                'Brush away dry leaves or twigs caught between pins periodically so birds cannot build nests atop spike strips.',
                'After cleaning surfaces, inspect exterior adhesive joints on painted walls or metal flashing.',
            ],
            'related_blogs' => ['pigeon-net-vs-bird-spikes', 'stop-pigeons-entering-balcony', 'ac-outdoor-unit-pigeon-protection'],
            'related' => ['pigeon-nets', 'ac-duct-protection', 'bird-nets', 'invisible-grills'],
        ],
        'shade-nets' => [
            'slug' => 'shade-nets',
            'name' => 'Shade Nets',
            'short_name' => 'Shade Nets',
            'icon' => 'shade',
            'image' => 'assets/images/service-shade-nets.jpg',
            'image_alt' => 'Rooftop terrace canopy fitted with taut UV-resistant green HDPE shade netting on steel framing',
            'seo_title' => 'HDPE Terrace, Parking & Garden Shade Nets | Invisible Grills & Safety Nets',
            'seo_description' => 'Breathable UV-stabilized 50%–90% HDPE shade nets for terraces, car parking bays, gardens & commercial yards. Material supply & installation enquiries.',
            'keywords' => 'shade nets, terrace shade net, car parking shade net, green shade net India, UV shade net Hyderabad, Chennai shade nets, Bengaluru shade net, garden shade net',
            'headline' => 'UV-Resistant Terrace, Parking & Garden Shade Nets',
            'tagline' => 'Cool down sunlit terraces, protect parked vehicles and shield rooftop gardens with breathable UV-stabilized HDPE shade netting.',
            'summary' => 'Harsh summer sun across India quickly turns open terraces, car porches and terrace gardens unusable by midday. Invisible Grills & Safety Nets supplies and installs breathable UV-treated HDPE shade nets across custom residential and commercial spans.',
            'overview_paragraphs' => [
                'Unlike solid metal or plastic sheets that trap stagnant heat underneath, woven HDPE shade netting blocks intense solar glare while letting hot air rise and escape upward — creating noticeably cooler shaded zones below.',
                'Depending on your sunlight goal (terrace seating and car parking vs kitchen gardens that need filtered light), we supply multiple shade percentages (typically 50%, 75%, and 90% options) in green, black or beige finishes.'
            ],
            'highlights' => [
                'Breathable UV-stabilized HDPE — reduces glare without trapping heat',
                'Available in 50%, 75% & 90% shade density options',
                'Green, black, beige & dual-tone colour choices',
                'Supplied as custom-stitched sheets or rigged with steel/rope frames',
            ],
            'sub_services' => [
                ['title' => 'Terrace & Sit-Out Shade Nets', 'desc' => 'Turn hot concrete roofs into pleasant evening lounging or laundry drying areas while lowering top-floor heat gain.'],
                ['title' => 'Car & Two-Wheeler Parking Shade Nets', 'desc' => 'Protect vehicle paint, dashboards and seats from harsh UV radiation across apartment & commercial bays.'],
                ['title' => 'Terrace Garden & Nursery Nets', 'desc' => 'Filtered 50%–75% sunlight protection shielding potted plants, vegetables and saplings from leaf scorch.'],
                ['title' => 'Commercial & Outdoor Workspace Shading', 'desc' => 'Durable overhead canopies for outdoor workshops, storage yards, school assembly grounds and play areas.'],
            ],
            'materials' => [
                ['name' => '75% & 90% HDPE Terrace / Parking Shade Net', 'spec' => 'High-density UV-stabilized polyethylene fabric with reinforced grommet edges', 'best_for' => 'Car parks, hot roof decks & outdoor work bays'],
                ['name' => '50% Garden / Agro Shade Net', 'spec' => 'Balanced diffused-light HDPE mesh preserving photosynthesis airflow', 'best_for' => 'Terrace vegetable gardens, nurseries & patios'],
                ['name' => 'GI Wire / Steel Frame & Nylon Tension Cord', 'spec' => 'Galvanized perimeter lines, eye bolts & stitched webbing loops', 'best_for' => 'Neat wind-resistant overhead tensioning'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Sun Path & Frame Check', 'desc' => 'Evaluate span dimensions, existing parapet heights or pipe posts, and local wind exposure.'],
                ['step' => '02', 'title' => 'Shade Percentage Choice', 'desc' => 'Select 50% (garden), 75% (balanced patio) or 90% (maximum cooling/parking) HDPE fabric.'],
                ['step' => '03', 'title' => 'Edge Reinforcement & Rigging', 'desc' => 'Perimeter support cables are stretched across anchor columns to prevent billowing.'],
                ['step' => '04', 'title' => 'Tension Clip Installation', 'desc' => 'Shade cloth is clipped or laced neatly with slight slope/crown for wind stability and rain run-off.'],
            ],
            'faqs' => [
                ['q' => 'Which shade percentage should I pick for a terrace vs terrace garden?', 'a' => 'For car parking and cooling a living terrace, 75% to 90% shade density offers stronger heat relief. For terrace plants and vegetables that still need daylight, 50% to 75% is usually preferred.'],
                ['q' => 'Does rain collect on top of a shade net?', 'a' => 'No. Shade netting is porous, allowing rainwater to pass through rather than pooling dangerously, while still breaking heavy glare and light wind.'],
                ['q' => 'Can you supply custom-stitched shade net panels only?', 'a' => 'Yes. We provide material-only supply cut to size as well as complete tensioned rigging and installation.'],
            ],
            'pricing_factors' => [
                'Total canopy square footage and required shade factor (50%, 75% or 90% HDPE fabric density)',
                'Reinforced webbing edges with brass/aluminium grommets and GI perimeter cable tensioning',
                'Need for fabricated mild-steel support poles where existing parapet walls are unavailable',
                'Ready-stitched panel material supply (subject to logistics) vs complete on-site canopy framing and installation',
            ],
            'maintenance_tips' => [
                'Tighten perimeter turnbuckles or tension cords slightly before monsoon winds to prevent flapping.',
                'Wash terrace dirt/pollen buildup lightly with a garden hose to keep knitted pores breathable.',
                'Trim overhanging tree branches that could rub against UV webbing during storms.',
            ],
            'related_blogs' => ['terrace-shade-nets-guide', 'terrace-cricket-practice-net', 'hdpe-vs-nylon-safety-nets'],
            'related' => ['sports-nets', 'pigeon-nets', 'cloth-hangers', 'bird-nets'],
        ],
    ];
}

/**
 * Specialty SEO solution pages complementing the 8 core service verticals (not duplicated in homepage 8-card grid).
 */
function nivas_specialty_services(): array
{
    return [
        'ac-duct-protection' => [
            'slug' => 'ac-duct-protection',
            'name' => 'AC & Duct Protection Nets',
            'short_name' => 'AC & Duct Protection',
            'icon' => 'bird',
            'image' => 'assets/images/service-bird-nets.jpg',
            'image_alt' => 'Apartment utility duct and outdoor AC recess enclosed cleanly with black UV-stabilized anti-bird netting',
            'seo_title' => 'AC Outdoor Unit & Duct Pigeon Protection Nets | Invisible Grills & Safety Nets',
            'seo_description' => 'Pigeon & bird protection nets for AC outdoor units, utility ducts and ventilation shafts with easy technician access. Request a quote from Invisible Grills & Safety Nets.',
            'keywords' => 'AC outdoor unit pigeon net, duct area pigeon net, AC compressor bird net, ventilation duct bird net, apartment shaft pigeon protection, AC pigeon net Bangalore',
            'headline' => 'AC Outdoor Unit & Utility Duct Pigeon Protection Nets',
            'tagline' => 'Dedicated bird-exclusion barriers for AC compressor alcoves, open service shafts, plumbing ducts and kitchen ventilation cutouts.',
            'summary' => 'Split AC outdoor ledges and vertical utility ducts are the number-one pigeon nesting zones in Indian apartment buildings — often causing rusted brackets, foul odours entering bathroom/kitchen vents, and blocked drainage. Invisible Grills & Safety Nets engineers dedicated AC & duct protection netting that excludes birds while keeping unit airflow and technician service access intact.',
            'overview_paragraphs' => [
                'Unlike flat balcony railings, AC pockets and multi-floor OTS (Open-To-Sky) service ducts combine awkward concrete recesses, piping conduits and periodic plumbing/HVAC maintenance access requirements.',
                'We install tailored Garware UV-stabilized HDPE and knotted nylon nets fitted cleanly around copper refrigerant lines and utility shafts — using detachable clip corners or zipper access panels so AC servicing remains hassle-free.'
            ],
            'highlights' => [
                'Unobstructed split-AC condenser airflow with zero heat trap',
                'Detachable hook/zipper access options for routine AC & pipe servicing',
                'Weatherproof UV-treated black or natural HDPE for dark vertical ducts',
                'Closes multi-floor nesting gaps across kitchen, bathroom & plumbing shafts',
            ],
            'sub_services' => [
                ['title' => 'AC Outdoor Unit Pigeon Nets', 'desc' => 'Dedicated enclosure around external AC ledges and balconies preventing nesting behind copper pipes and compressor fans without restricting condenser airflow.'],
                ['title' => 'Utility & Building Service Duct Nets', 'desc' => 'Full vertical or top-roof sealing for deep OTS apartment plumbing and electrical shafts, preventing birds from entering lower floors or dropping waste down the well.'],
                ['title' => 'Ventilation & Kitchen Exhaust Shaft Nets', 'desc' => 'Fine-aperture netting over exhaust louvres, utility ventilator windows and staircase skylights keeping pigeons, sparrows and crows completely outside.'],
                ['title' => 'Multi-Floor Society Shaft Coverage', 'desc' => 'Coordinated shaft closure solutions for apartment RWAs and builders seeking consistent drainage hygiene across entire residential towers.'],
            ],
            'materials' => [
                ['name' => 'Black UV-Stabilized HDPE Shaft Net', 'spec' => 'Dark UV-stabilized polyethylene twine (~20mm–40mm aperture options) blending cleanly inside dim service shafts', 'best_for' => 'Vertical utility ducts, bathroom exhaust shafts & shaded AC wells'],
                ['name' => 'Garware HDPE / Braided Nylon Netting', 'spec' => 'Heat-resilient, low-stretch monofilament or knotted cord around warm condenser exhaust zones', 'best_for' => 'Sunny exterior AC compressor alcoves & open ledge enclosures'],
                ['name' => 'Stainless Fasteners & Service Clips', 'spec' => 'Rust-proof SS hooks, expansion plugs, zipper tracks & UV cable ties for removable corner maintenance panels', 'best_for' => 'Outdoor AC servicing access & humid shaft piping zones'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'AC & Shaft Mapping', 'desc' => 'Assess compressor clearance, refrigerant line entry points, and vertical shaft depth or louver frames.'],
                ['step' => '02', 'title' => 'Aperture & Access Selection', 'desc' => 'Pick bird-species mesh size and confirm detachable service clips or zipper openings around AC controls.'],
                ['step' => '03', 'title' => 'Perimeter Wire & Anchor Fixing', 'desc' => 'Install corrosion-resistant fasteners around concrete duct borders with safe condenser fan standoff.'],
                ['step' => '04', 'title' => 'Sealing & Airflow Verification', 'desc' => 'Secure pipe cutouts cleanly with UV cable ties and verify smooth AC exhaust clearance and service panel operation.'],
            ],
            'pricing_factors' => [
                'AC pocket recess depth, square footage, or vertical shaft drop height and top-slab access',
                'Selected Garware HDPE or knotted nylon mesh gauge (20–25 mm for sparrows vs 38–40 mm for pigeons)',
                'Additional zippered maintenance ports, GI wire shaft framing, and multi-floor harness/scaffolding requirements',
                'Pre-cut AC/duct kit supply vs complete technician rigging and waste-gap sealing',
            ],
            'maintenance_tips' => [
                'Before seasonal AC gas checks, remind your HVAC technician to unclip the designated access edge rather than cutting the net.',
                'Inspect copper pipe insulation and UV tie wraps around duct cutouts annually.',
                'Hose away external condenser dust carefully without snagged high-pressure nozzle tips touching twine knots.',
            ],
            'related_blogs' => ['ac-outdoor-unit-pigeon-protection', 'duct-pigeon-protection', 'pigeon-net-vs-bird-spikes', 'pigeon-net-price-india'],
            'faqs' => [
                ['q' => 'Can an AC technician still service my outdoor unit after netting is installed?', 'a' => 'Yes. We align net clearance away from access panels or fit removable corner clips / zipper openings so technicians can service compressors cleanly without cutting the net.'],
                ['q' => 'Does netting around an AC outdoor unit overheat the compressor?', 'a' => 'No, when installed with proper condenser standoff using open 38–40 mm mesh HDPE netting, hot condenser air passes straight through freely without restricting ventilation.'],
                ['q' => 'Should a multi-floor building duct be closed at the top or every window?', 'a' => 'Closing both the top roof opening and high-entry ledges often protects all floors cleanly, though individual flat window/utility pockets can also be sealed standalone where association-wide shaft roofing isn’t arranged yet.'],
            ],
            'related' => ['pigeon-nets', 'bird-nets', 'bird-spikes', 'safety-nets'],
        ],
    ];
}

function nivas_all_services(): array
{
    return array_merge(nivas_services(), nivas_specialty_services());
}

function nivas_get_service(string $slug): ?array
{
    $services = nivas_all_services();
    return $services[$slug] ?? null;
}
