<?php

namespace Database\Seeders;

/**
 * Answer keys for the non-geography questions. Each answer maps to [Wikipedia article or null
 * to use the label, aliases], or just to its aliases where the label is always the article.
 */
final class TriviaData
{
    /**
     * Answer => [Wikipedia article (null to use the label), aliases].
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array ELEMENTS = [
        'Hydrogen' => [null, []], 'Helium' => [null, []], 'Lithium' => [null, []], 'Beryllium' => [null, []],
        'Boron' => [null, []], 'Carbon' => [null, []], 'Nitrogen' => [null, []], 'Oxygen' => [null, []],
        'Fluorine' => [null, []], 'Neon' => [null, []], 'Sodium' => [null, []], 'Magnesium' => [null, []],
        'Aluminium' => [null, ['aluminum']], 'Silicon' => [null, []], 'Phosphorus' => [null, []],
        'Sulfur' => [null, ['sulphur']], 'Chlorine' => [null, []], 'Argon' => [null, []], 'Potassium' => [null, []],
        'Calcium' => [null, []], 'Scandium' => [null, []], 'Titanium' => [null, []], 'Vanadium' => [null, []],
        'Chromium' => [null, []], 'Manganese' => [null, []], 'Iron' => [null, []], 'Cobalt' => [null, []],
        'Nickel' => [null, []], 'Copper' => [null, []], 'Zinc' => [null, []], 'Gallium' => [null, []],
        'Germanium' => [null, []], 'Arsenic' => [null, []], 'Selenium' => [null, []], 'Bromine' => [null, []],
        'Krypton' => [null, []], 'Rubidium' => [null, []], 'Strontium' => [null, []], 'Yttrium' => [null, []],
        'Zirconium' => [null, []], 'Niobium' => [null, []], 'Molybdenum' => [null, []], 'Technetium' => [null, []],
        'Ruthenium' => [null, []], 'Rhodium' => [null, []], 'Palladium' => [null, []], 'Silver' => [null, []],
        'Cadmium' => [null, []], 'Indium' => [null, []], 'Tin' => [null, []], 'Antimony' => [null, []],
        'Tellurium' => [null, []], 'Iodine' => [null, []], 'Xenon' => [null, []], 'Caesium' => [null, ['cesium']],
        'Barium' => [null, []], 'Lanthanum' => [null, []], 'Cerium' => [null, []], 'Praseodymium' => [null, []],
        'Neodymium' => [null, []], 'Promethium' => [null, []], 'Samarium' => [null, []], 'Europium' => [null, []],
        'Gadolinium' => [null, []], 'Terbium' => [null, []], 'Dysprosium' => [null, []], 'Holmium' => [null, []],
        'Erbium' => [null, []], 'Thulium' => [null, []], 'Ytterbium' => [null, []], 'Lutetium' => [null, []],
        'Hafnium' => [null, []], 'Tantalum' => [null, []], 'Tungsten' => [null, ['wolfram']], 'Rhenium' => [null, []],
        'Osmium' => [null, []], 'Iridium' => [null, []], 'Platinum' => [null, []], 'Gold' => [null, []],
        'Mercury' => ['Mercury (element)', []], 'Thallium' => [null, []], 'Lead' => [null, []], 'Bismuth' => [null, []],
        'Polonium' => [null, []], 'Astatine' => [null, []], 'Radon' => [null, []], 'Francium' => [null, []],
        'Radium' => [null, []], 'Actinium' => [null, []], 'Thorium' => [null, []], 'Protactinium' => [null, []],
        'Uranium' => [null, []], 'Neptunium' => [null, []], 'Plutonium' => [null, []], 'Americium' => [null, []],
        'Curium' => [null, []], 'Berkelium' => [null, []], 'Californium' => [null, []], 'Einsteinium' => [null, []],
        'Fermium' => [null, []], 'Mendelevium' => [null, []], 'Nobelium' => [null, []], 'Lawrencium' => [null, []],
        'Rutherfordium' => [null, []], 'Dubnium' => [null, []], 'Seaborgium' => [null, []], 'Bohrium' => [null, []],
        'Hassium' => [null, []], 'Meitnerium' => [null, []], 'Darmstadtium' => [null, []], 'Roentgenium' => [null, []],
        'Copernicium' => [null, []], 'Nihonium' => [null, []], 'Flerovium' => [null, []], 'Moscovium' => [null, []],
        'Livermorium' => [null, []], 'Tennessine' => [null, []], 'Oganesson' => [null, []],
    ];

    /**
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array BONES = [
        'Femur' => [null, ['thigh bone', 'thighbone']], 'Tibia' => [null, ['shin bone', 'shinbone']],
        'Fibula' => [null, ['calf bone']], 'Patella' => [null, ['kneecap', 'knee cap']], 'Humerus' => [null, []],
        'Radius' => ['Radius (bone)', []], 'Ulna' => [null, []], 'Clavicle' => [null, ['collarbone', 'collar bone']],
        'Scapula' => [null, ['shoulder blade']], 'Sternum' => [null, ['breastbone', 'breast bone']],
        'Rib' => [null, ['ribs', 'rib cage']], 'Skull' => [null, ['cranium']],
        'Mandible' => [null, ['jawbone', 'jaw bone', 'jaw', 'lower jaw']], 'Maxilla' => [null, ['upper jaw']],
        'Pelvis' => [null, ['pelvic bone']], 'Hip bone' => [null, ['innominate bone', 'coxal bone', 'os coxae']],
        'Sacrum' => [null, []], 'Coccyx' => [null, ['tailbone', 'tail bone']],
        'Vertebra' => [null, ['vertebrae', 'backbone', 'spine', 'cervical vertebra', 'thoracic vertebra', 'lumbar vertebra']],
        'Atlas' => ['Atlas (anatomy)', []], 'Axis' => ['Axis (anatomy)', []], 'Hyoid' => ['Hyoid bone', ['hyoid bone']],
        'Stapes' => [null, ['stirrup']], 'Incus' => [null, ['anvil']], 'Malleus' => [null, ['hammer']],
        'Talus' => ['Talus bone', ['talus bone', 'ankle bone', 'astragalus']],
        'Calcaneus' => [null, ['heel bone', 'heel', 'calcaneum']], 'Navicular' => ['Navicular bone', ['navicular bone']],
        'Cuboid' => ['Cuboid bone', ['cuboid bone']], 'Cuneiform' => ['Cuneiform bones', ['cuneiforms', 'cuneiform bone']],
        'Scaphoid' => ['Scaphoid bone', ['scaphoid bone']], 'Lunate' => ['Lunate bone', ['lunate bone']],
        'Triquetrum' => ['Triquetral bone', ['triquetral', 'triquetral bone']], 'Pisiform' => ['Pisiform bone', ['pisiform bone']],
        'Trapezium' => ['Trapezium (bone)', []], 'Trapezoid' => ['Trapezoid bone', ['trapezoid bone']],
        'Capitate' => ['Capitate bone', ['capitate bone']], 'Hamate' => ['Hamate bone', ['hamate bone']],
        'Carpal' => ['Carpal bones', ['carpals', 'carpal bone', 'wrist bone']],
        'Tarsal' => ['Tarsus (skeleton)', ['tarsals', 'tarsal bone']],
        'Metacarpal' => ['Metacarpal bones', ['metacarpals']], 'Metatarsal' => ['Metatarsal bones', ['metatarsals']],
        'Phalanx' => ['Phalanx bone', ['phalanges', 'finger bone', 'toe bone']],
        'Frontal bone' => [null, ['frontal']], 'Parietal bone' => [null, ['parietal']],
        'Temporal bone' => [null, ['temporal']], 'Occipital bone' => [null, ['occipital']],
        'Sphenoid' => ['Sphenoid bone', ['sphenoid bone']], 'Ethmoid' => ['Ethmoid bone', ['ethmoid bone']],
        'Nasal bone' => [null, ['nasal']], 'Lacrimal bone' => [null, ['lacrimal']],
        'Zygomatic bone' => [null, ['cheekbone', 'cheek bone', 'zygomatic']], 'Palatine bone' => [null, ['palatine']],
        'Vomer' => [null, []], 'Inferior nasal concha' => [null, ['nasal concha', 'turbinate']],
        'Ilium' => ['Ilium (bone)', []], 'Ischium' => [null, []], 'Pubis' => ['Pubis (bone)', ['pubic bone']],
        'Sesamoid' => ['Sesamoid bone', ['sesamoid bone']],
    ];

    /**
     * The 88 constellations recognised by the International Astronomical Union.
     *
     * @var array<string, list<string>>
     */
    public const array CONSTELLATIONS = [
        'Andromeda' => [], 'Antlia' => [], 'Apus' => [], 'Aquarius' => [], 'Aquila' => [], 'Ara' => [], 'Aries' => [],
        'Auriga' => [], 'Boötes' => [], 'Caelum' => [], 'Camelopardalis' => [], 'Cancer' => [], 'Canes Venatici' => [],
        'Canis Major' => ['great dog'], 'Canis Minor' => ['little dog'], 'Capricornus' => ['capricorn'], 'Carina' => [],
        'Cassiopeia' => [], 'Centaurus' => [], 'Cepheus' => [], 'Cetus' => [], 'Chamaeleon' => ['chameleon'],
        'Circinus' => [], 'Columba' => [], 'Coma Berenices' => [], 'Corona Australis' => [], 'Corona Borealis' => [],
        'Corvus' => [], 'Crater' => [], 'Crux' => ['southern cross'], 'Cygnus' => [], 'Delphinus' => [], 'Dorado' => [],
        'Draco' => [], 'Equuleus' => [], 'Eridanus' => [], 'Fornax' => [], 'Gemini' => [], 'Grus' => [],
        'Hercules' => [], 'Horologium' => [], 'Hydra' => [], 'Hydrus' => [], 'Indus' => [], 'Lacerta' => [],
        'Leo' => [], 'Leo Minor' => [], 'Lepus' => [], 'Libra' => [], 'Lupus' => [], 'Lynx' => [], 'Lyra' => [],
        'Mensa' => [], 'Microscopium' => [], 'Monoceros' => [], 'Musca' => [], 'Norma' => [], 'Octans' => [],
        'Ophiuchus' => [], 'Orion' => [], 'Pavo' => [], 'Pegasus' => [], 'Perseus' => [], 'Phoenix' => [],
        'Pictor' => [], 'Pisces' => [], 'Piscis Austrinus' => [], 'Puppis' => [], 'Pyxis' => [], 'Reticulum' => [],
        'Sagitta' => [], 'Sagittarius' => [], 'Scorpius' => ['scorpio'], 'Sculptor' => [], 'Scutum' => [],
        'Serpens' => [], 'Sextans' => [], 'Taurus' => [], 'Telescopium' => [], 'Triangulum' => [],
        'Triangulum Australe' => [], 'Tucana' => [], 'Ursa Major' => ['great bear', 'big dipper'],
        'Ursa Minor' => ['little bear', 'little dipper'], 'Vela' => [], 'Virgo' => [], 'Volans' => [], 'Vulpecula' => [],
    ];

    /**
     * The 24 letters of the Greek alphabet => [Wikipedia article or null, aliases].
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array GREEK_LETTERS = [
        'Alpha' => [null, []], 'Beta' => [null, []], 'Gamma' => [null, []], 'Delta' => [null, []],
        'Epsilon' => [null, []], 'Zeta' => [null, []], 'Eta' => [null, []], 'Theta' => [null, []],
        'Iota' => [null, []], 'Kappa' => [null, []], 'Lambda' => [null, []], 'Mu' => [null, []],
        'Nu' => ['Nu (Greek)', []], 'Xi' => [null, []], 'Omicron' => [null, []], 'Pi' => [null, []],
        'Rho' => [null, []], 'Sigma' => [null, []], 'Tau' => [null, []], 'Upsilon' => [null, []],
        'Phi' => [null, []], 'Chi' => [null, []], 'Psi' => [null, []], 'Omega' => [null, []],
    ];

    /**
     * Birds that can't fly, living or extinct.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array FLIGHTLESS_BIRDS = [
        'Ostrich' => [null, []], 'Emu' => [null, []], 'Cassowary' => [null, []], 'Rhea' => ['Rhea (bird)', []],
        'Kiwi' => ['Kiwi (bird)', []],
        'Penguin' => [null, ['emperor penguin', 'king penguin', 'adelie penguin', 'gentoo penguin', 'chinstrap penguin', 'rockhopper penguin', 'macaroni penguin', 'little penguin', 'african penguin', 'galapagos penguin', 'magellanic penguin', 'humboldt penguin']],
        'Kākāpō' => [null, ['kakapo']], 'Takahē' => [null, ['takahe']], 'Weka' => [null, []],
        'Flightless cormorant' => [null, ['galapagos cormorant']], 'Steamer duck' => [null, []],
        'Inaccessible Island rail' => [null, ['inaccessible rail']], 'Dodo' => [null, []], 'Moa' => [null, []],
        'Great auk' => [null, []], 'Elephant bird' => [null, []],
    ];

    /**
     * The planets and the five recognised dwarf planets of our solar system.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array PLANETS = [
        'Mercury' => ['Mercury (planet)', []], 'Venus' => [null, []], 'Earth' => [null, []], 'Mars' => [null, []],
        'Jupiter' => [null, []], 'Saturn' => [null, []], 'Uranus' => [null, []], 'Neptune' => [null, []],
        'Pluto' => [null, []], 'Ceres' => ['Ceres (dwarf planet)', []], 'Eris' => ['Eris (dwarf planet)', []],
        'Haumea' => [null, []], 'Makemake' => [null, []],
    ];

    /**
     * The Olympian gods of Greek mythology (Hestia and Dionysus both count), plus Hades.
     *
     * @var array<string, list<string>>
     */
    public const array GREEK_GODS = [
        'Zeus' => [], 'Hera' => [], 'Poseidon' => [], 'Demeter' => [], 'Athena' => ['athene'], 'Apollo' => [],
        'Artemis' => [], 'Ares' => [], 'Aphrodite' => [], 'Hephaestus' => ['hephaistos'], 'Hermes' => [],
        'Hestia' => [], 'Dionysus' => ['dionysos'], 'Hades' => [],
    ];

    /**
     * Gods and goddesses of Norse mythology => [Wikipedia article or null, aliases].
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array NORSE_GODS = [
        'Odin' => [null, ['woden', 'wotan', 'odinn']], 'Thor' => [null, []], 'Loki' => [null, []],
        'Frigg' => [null, ['frigga']], 'Freyja' => [null, ['freya']], 'Freyr' => [null, ['frey']],
        'Baldr' => [null, ['baldur', 'balder']], 'Týr' => [null, ['tiw']], 'Heimdall' => [null, ['heimdallr']],
        'Hel' => ['Hel (mythological being)', []], 'Njörðr' => [null, ['njord', 'njordr', 'njoror']], 'Bragi' => [null, []],
        'Iðunn' => [null, ['idun', 'idunn', 'iduna']], 'Víðarr' => [null, ['vidar', 'vidarr']], 'Váli' => [null, ['vali']],
        'Höðr' => [null, ['hodr', 'hod', 'hoder']], 'Ullr' => [null, ['ull']], 'Forseti' => [null, []], 'Sif' => [null, []],
        'Skaði' => [null, ['skadi']],
    ];

    /**
     * Sports and disciplines on the programme of the Paris 2024 Summer Olympics.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array PARIS_2024_SPORTS = [
        'Archery' => [null, []], 'Artistic gymnastics' => [null, ['gymnastics']], 'Rhythmic gymnastics' => [null, []],
        'Trampoline' => ['Trampolining', ['trampolining']], 'Artistic swimming' => [null, ['synchronised swimming', 'synchronized swimming']],
        'Athletics' => ['Athletics (sport)', ['track and field', 'track', 'running']], 'Badminton' => [null, []],
        'Basketball' => [null, []], '3x3 basketball' => [null, ['3x3']], 'Beach volleyball' => [null, []],
        'Volleyball' => [null, []], 'Boxing' => [null, []], 'Breaking' => ['Breakdancing', ['breakdancing', 'breakdance']],
        'Canoeing' => [null, ['canoe', 'kayaking', 'kayak', 'canoe sprint', 'canoe slalom']],
        'Cycling' => [null, ['road cycling', 'track cycling']], 'BMX' => [null, ['bmx racing', 'bmx freestyle']],
        'Mountain biking' => [null, ['mountain bike']], 'Diving' => ['Diving (sport)', []],
        'Equestrian' => ['Equestrianism', ['horse riding', 'dressage', 'show jumping', 'eventing']], 'Fencing' => [null, []],
        'Football' => ['Association football', ['soccer']], 'Golf' => [null, []], 'Handball' => [null, []],
        'Field hockey' => [null, ['hockey']], 'Judo' => [null, []], 'Marathon swimming' => [null, ['open water swimming']],
        'Modern pentathlon' => [null, ['pentathlon']], 'Rowing' => ['Rowing (sport)', []], 'Rugby sevens' => [null, ['rugby']],
        'Sailing' => [null, []], 'Shooting' => ['Shooting sports', []], 'Skateboarding' => [null, []],
        'Sport climbing' => [null, ['climbing', 'rock climbing']], 'Surfing' => [null, []],
        'Swimming' => ['Swimming (sport)', []], 'Table tennis' => [null, ['ping pong']], 'Taekwondo' => [null, []],
        'Tennis' => [null, []], 'Triathlon' => [null, []], 'Water polo' => [null, []],
        'Weightlifting' => ['Olympic weightlifting', []], 'Wrestling' => [null, []],
    ];

    /**
     * Cloud types: the ten genera plus well-known special clouds.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array CLOUDS = [
        'Cirrus' => [null, []], 'Cirrocumulus' => [null, []], 'Cirrostratus' => [null, []], 'Altocumulus' => [null, []],
        'Altostratus' => [null, []], 'Nimbostratus' => [null, []], 'Stratocumulus' => [null, []], 'Stratus' => [null, []],
        'Cumulus' => [null, []], 'Cumulonimbus' => [null, ['thundercloud', 'thunderhead', 'storm cloud']],
        'Lenticular' => [null, []], 'Mammatus' => [null, []], 'Noctilucent' => [null, []],
        'Nacreous' => ['Polar stratospheric cloud', ['polar stratospheric', 'mother of pearl']], 'Arcus' => [null, ['shelf cloud', 'roll cloud']],
        'Wall cloud' => [null, []], 'Funnel cloud' => [null, []], 'Pileus' => ['Pileus (meteorology)', ['cap cloud']],
        'Contrail' => [null, ['vapour trail', 'vapor trail']], 'Fog' => [null, ['mist']], 'Pyrocumulus' => [null, ['flammagenitus', 'fire cloud']],
        'Fluctus' => ['Kelvin–Helmholtz instability', ['kelvin helmholtz']],
    ];

    /**
     * The seven SI base units and the 22 named derived units.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array SI_UNITS = [
        'Metre' => [null, ['meter']], 'Kilogram' => [null, ['kilo']], 'Second' => [null, []], 'Ampere' => [null, ['amp']],
        'Kelvin' => [null, []], 'Mole' => ['Mole (unit)', []], 'Candela' => [null, []], 'Radian' => [null, []],
        'Steradian' => [null, []], 'Hertz' => [null, []], 'Newton' => ['Newton (unit)', []], 'Pascal' => ['Pascal (unit)', []],
        'Joule' => [null, []], 'Watt' => [null, []], 'Coulomb' => [null, []], 'Volt' => [null, []], 'Farad' => [null, []],
        'Ohm' => [null, []], 'Siemens' => ['Siemens (unit)', []], 'Weber' => ['Weber (unit)', []], 'Tesla' => ['Tesla (unit)', []],
        'Henry' => ['Henry (unit)', []], 'Degree Celsius' => ['Celsius', ['celsius', 'degrees celsius']], 'Lumen' => ['Lumen (unit)', []],
        'Lux' => [null, []], 'Becquerel' => [null, []], 'Gray' => ['Gray (unit)', []], 'Sievert' => [null, []], 'Katal' => [null, []],
    ];

    /**
     * The 24 official languages of the European Union.
     *
     * @var array<string, list<string>>
     */
    public const array EU_LANGUAGES = [
        'Bulgarian' => [], 'Croatian' => [], 'Czech' => [], 'Danish' => [], 'Dutch' => ['flemish'], 'English' => [],
        'Estonian' => [], 'Finnish' => [], 'French' => [], 'German' => [], 'Greek' => [], 'Hungarian' => [],
        'Irish' => ['gaelic', 'irish gaelic'], 'Italian' => [], 'Latvian' => [], 'Lithuanian' => [], 'Maltese' => [],
        'Polish' => [], 'Portuguese' => [], 'Romanian' => [], 'Slovak' => [], 'Slovene' => ['slovenian'], 'Spanish' => [],
        'Swedish' => [],
    ];

    /**
     * The 22 cards of the tarot's major arcana.
     *
     * @var array<string, list<string>>
     */
    public const array TAROT_MAJOR_ARCANA = [
        'The Fool' => [], 'The Magician' => [], 'The High Priestess' => [], 'The Empress' => [], 'The Emperor' => [],
        'The Hierophant' => [], 'The Lovers' => [], 'The Chariot' => [], 'Strength' => [], 'The Hermit' => [],
        'Wheel of Fortune' => [], 'Justice' => [], 'The Hanged Man' => [], 'Death' => [], 'Temperance' => [],
        'The Devil' => [], 'The Tower' => [], 'The Star' => [], 'The Moon' => [], 'The Sun' => [], 'Judgement' => ['judgment'],
        'The World' => [],
    ];

    /**
     * Instruments of the symphony orchestra, including occasional and baroque ones.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array ORCHESTRA_INSTRUMENTS = [
        'Violin' => [null, ['fiddle']], 'Viola' => [null, []], 'Cello' => [null, ['violoncello']],
        'Double bass' => [null, ['contrabass', 'upright bass', 'bass']], 'Harp' => [null, []], 'Flute' => [null, []], 'Piccolo' => [null, []],
        'Oboe' => [null, []], 'Cor anglais' => [null, ['english horn']], 'Clarinet' => [null, []], 'Bass clarinet' => [null, []],
        'Bassoon' => [null, []], 'Contrabassoon' => [null, ['double bassoon']], 'French horn' => [null, ['horn']], 'Trumpet' => [null, []],
        'Trombone' => [null, []], 'Bass trombone' => [null, []], 'Tuba' => [null, []], 'Timpani' => [null, ['kettle drum', 'kettledrum']],
        'Snare drum' => [null, ['snare']], 'Bass drum' => [null, []], 'Cymbals' => ['Cymbal', ['cymbal', 'crash cymbals']],
        'Triangle' => ['Triangle (musical instrument)', []], 'Xylophone' => [null, []], 'Glockenspiel' => [null, []],
        'Celesta' => [null, []], 'Piano' => [null, []], 'Tubular bells' => [null, ['chimes']], 'Marimba' => [null, []],
        'Vibraphone' => [null, ['vibes']], 'Gong' => [null, ['tam-tam']], 'Castanets' => [null, []], 'Tambourine' => [null, []],
        'Wood block' => ['Woodblock (instrument)', ['woodblock']], 'Harpsichord' => [null, []], 'Organ' => ['Pipe organ', ['pipe organ']],
        'Saxophone' => [null, ['sax', 'alto sax', 'alto saxophone']], 'Cornet' => [null, []], 'Euphonium' => [null, []],
        'Wagner tuba' => [null, []], 'Piccolo trumpet' => [null, []], 'Alto flute' => [null, []], 'Bass flute' => [null, []],
        'Oboe d\'amore' => [null, []], 'Heckelphone' => [null, []], 'Contrabass clarinet' => [null, []], 'Basset horn' => [null, []],
        'Flugelhorn' => [null, []], 'Sleigh bells' => [null, []], 'Whip' => ['Slapstick (instrument)', ['slapstick']],
        'Ratchet' => ['Ratchet (instrument)', []], 'Wind machine' => [null, []], 'Crotales' => [null, []], 'Cowbell' => [null, []],
        'Mandolin' => [null, []], 'Guitar' => [null, ['classical guitar']], 'Ondes Martenot' => [null, []], 'Thunder sheet' => [null, []],
        'Tom-tom' => ['Tom-tom drum', ['tom tom']], 'Temple block' => [null, ['temple blocks']], 'Claves' => [null, []],
        'Maracas' => [null, []], 'Recorder' => ['Recorder (musical instrument)', []], 'Lute' => [null, []], 'Theorbo' => [null, []],
    ];

    /**
     * Gemstones, precious and semi-precious, including organic gems.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array GEMSTONES = [
        'Diamond' => [null, []], 'Ruby' => [null, []], 'Sapphire' => [null, []], 'Emerald' => [null, []], 'Amethyst' => [null, []],
        'Topaz' => [null, []], 'Opal' => [null, []], 'Garnet' => [null, []], 'Aquamarine' => ['Aquamarine (gem)', []],
        'Peridot' => [null, []], 'Tourmaline' => [null, []], 'Jade' => [null, []], 'Turquoise' => [null, []], 'Onyx' => [null, []],
        'Pearl' => [null, []], 'Citrine' => ['Citrine (quartz)', []], 'Lapis lazuli' => [null, ['lapis']], 'Moonstone' => ['Moonstone (gemstone)', []],
        'Tanzanite' => [null, []], 'Alexandrite' => [null, []], 'Spinel' => [null, []], 'Zircon' => [null, []], 'Morganite' => [null, []],
        'Jasper' => [null, []], 'Agate' => [null, []], 'Malachite' => [null, []], 'Obsidian' => [null, []], 'Amber' => [null, []],
        'Coral' => ['Precious coral', ['red coral']], 'Beryl' => [null, []], 'Chrysoberyl' => [null, ['cat\'s eye']], 'Iolite' => ['Cordierite', ['cordierite']],
        'Kunzite' => [null, []], 'Tiger\'s eye' => [null, ['tigers eye', 'tiger eye']], 'Carnelian' => [null, []],
        'Bloodstone' => ['Heliotrope (mineral)', ['heliotrope']], 'Labradorite' => [null, []], 'Sunstone' => [null, []],
        'Rhodochrosite' => [null, []], 'Sodalite' => [null, []], 'Chalcedony' => [null, []], 'Hematite' => [null, ['haematite']],
        'Quartz' => [null, []], 'Rose quartz' => [null, []], 'Smoky quartz' => [null, []], 'Titanite' => [null, ['sphene']],
        'Larimar' => [null, []], 'Fluorite' => [null, []], 'Benitoite' => [null, []], 'Painite' => [null, []],
        'Red beryl' => [null, ['bixbite']], 'Jet' => ['Jet (lignite)', []], 'Ammolite' => [null, []], 'Tsavorite' => ['Grossular', ['grossular']],
        'Demantoid' => ['Andradite', ['andradite']], 'Chrysoprase' => [null, []], 'Aventurine' => [null, []], 'Amazonite' => [null, []],
        'Charoite' => [null, []], 'Danburite' => [null, []], 'Prehnite' => [null, []], 'Apatite' => [null, []], 'Kyanite' => [null, []],
        'Andalusite' => [null, []], 'Taaffeite' => [null, []], 'Grandidierite' => [null, []], 'Moissanite' => [null, []],
        'Chrysocolla' => [null, []], 'Heliodor' => [null, ['golden beryl']],
    ];

    /**
     * Dance styles: ballroom, Latin, folk, classical and street.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array DANCES = [
        'Waltz' => [null, []], 'Tango' => [null, ['argentine tango']], 'Salsa' => [null, []], 'Flamenco' => [null, []], 'Ballet' => [null, []],
        'Hip-hop dance' => [null, ['hip hop', 'hiphop']], 'Breakdancing' => [null, ['breaking', 'b-boying', 'breakdance']],
        'Foxtrot' => [null, []], 'Quickstep' => [null, []], 'Cha-cha-cha' => [null, ['cha cha', 'cha-cha']], 'Rumba' => [null, []],
        'Samba' => [null, []], 'Paso doble' => [null, []], 'Jive' => [null, []], 'Swing' => [null, ['swing dance']],
        'Lindy Hop' => [null, []], 'Charleston' => [null, []], 'Tap dance' => [null, ['tap', 'tap dancing']],
        'Jazz dance' => [null, ['jazz']], 'Contemporary dance' => [null, ['contemporary']], 'Modern dance' => [null, []],
        'Bachata' => [null, []], 'Merengue' => [null, []], 'Polka' => [null, []], 'Mazurka' => [null, []],
        'Cancan' => ['Can-can', ['can-can', 'can can']], 'Hula' => [null, []], 'Bollywood dance' => ['Bollywood', ['bollywood']],
        'Kathak' => [null, []], 'Bharatanatyam' => [null, ['bharata natyam']], 'Belly dance' => [null, ['belly dancing', 'raqs sharqi']],
        'Irish dance' => [null, ['irish step dancing', 'step dance', 'riverdance']], 'Morris dance' => [null, ['morris dancing']],
        'Capoeira' => [null, []], 'Kizomba' => [null, []], 'Cumbia' => [null, []], 'Krumping' => [null, ['krump']],
        'Voguing' => ['Vogue (dance)', ['vogue']], 'Twerking' => [null, ['twerk']], 'Haka' => [null, []],
        'Square dance' => [null, ['square dancing']], 'Line dance' => [null, ['line dancing']], 'Ballroom dance' => [null, ['ballroom']],
        'Popping' => [null, []], 'Locking' => ['Locking (dance)', []], 'Bolero' => [null, []], 'Lambada' => [null, []],
        'Macarena' => [null, []], 'Polonaise' => [null, []], 'Minuet' => [null, []], 'Gavotte' => [null, []], 'Quadrille' => [null, []],
        'Reel' => ['Reel (dance)', []], 'Jig' => [null, []], 'Highland dance' => [null, ['highland dancing', 'highland fling']],
        'Clogging' => [null, ['clog dancing']], 'Butoh' => [null, []], 'Odissi' => [null, []], 'Kuchipudi' => [null, []],
        'Bhangra' => ['Bhangra (dance)', []], 'Garba' => ['Garba (dance)', []], 'Lion dance' => [null, []], 'Dragon dance' => [null, []],
        'Hora' => ['Hora (dance)', []], 'Sirtaki' => [null, ['zorba']], 'Hopak' => [null, ['gopak']], 'Csárdás' => [null, ['csardas']],
        'Sardana' => [null, []], 'Sevillanas' => [null, []], 'Pole dance' => [null, ['pole dancing']], 'Twist' => ['Twist (dance)', []],
        'Mambo' => ['Mambo (dance)', []], 'Tinikling' => [null, []], 'Dabke' => [null, ['dabka']], 'Shuffle' => ['Melbourne Shuffle', ['melbourne shuffle']],
    ];

    /**
     * Famous painters from around the world. Surnames and common names count.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array PAINTERS = [
        'Leonardo da Vinci' => [null, ['leonardo', 'da vinci']], 'Michelangelo' => [null, []], 'Raphael' => [null, []],
        'Vincent van Gogh' => [null, ['van gogh']], 'Pablo Picasso' => [null, ['picasso']], 'Claude Monet' => [null, ['monet']],
        'Rembrandt' => [null, ['rembrandt van rijn']], 'Johannes Vermeer' => [null, ['vermeer']], 'Salvador Dalí' => [null, ['dali']],
        'Frida Kahlo' => [null, ['kahlo', 'frida']], 'Gustav Klimt' => [null, ['klimt']], 'Edvard Munch' => [null, ['munch']],
        'Pierre-Auguste Renoir' => [null, ['renoir']], 'Edgar Degas' => [null, ['degas']], 'Paul Cézanne' => [null, ['cezanne']],
        'Henri Matisse' => [null, ['matisse']], 'Édouard Manet' => [null, ['manet']], 'Paul Gauguin' => [null, ['gauguin']],
        'Andy Warhol' => [null, ['warhol']], 'Jackson Pollock' => [null, ['pollock']], 'Sandro Botticelli' => [null, ['botticelli']],
        'Caravaggio' => [null, []], 'Titian' => [null, []], 'Francisco Goya' => [null, ['goya']], 'Diego Velázquez' => [null, ['velazquez']],
        'El Greco' => [null, []], 'J. M. W. Turner' => [null, ['turner', 'william turner', 'jmw turner']], 'John Constable' => [null, ['constable']],
        'Hokusai' => [null, ['katsushika hokusai']], 'René Magritte' => [null, ['magritte']], 'Wassily Kandinsky' => [null, ['kandinsky']],
        'Piet Mondrian' => [null, ['mondrian']], 'Joan Miró' => [null, ['miro']], 'Marc Chagall' => [null, ['chagall']],
        'Paul Klee' => [null, ['klee']], 'Mark Rothko' => [null, ['rothko']], 'Edward Hopper' => [null, ['hopper']],
        'Georgia O\'Keeffe' => [null, ['okeeffe']], 'Jean-Michel Basquiat' => [null, ['basquiat']], 'Georges Seurat' => [null, ['seurat']],
        'Henri de Toulouse-Lautrec' => [null, ['toulouse-lautrec', 'lautrec']], 'Hieronymus Bosch' => [null, ['bosch']],
        'Pieter Bruegel the Elder' => [null, ['bruegel', 'brueghel', 'pieter bruegel']], 'Albrecht Dürer' => [null, ['durer']],
        'Jan van Eyck' => [null, ['van eyck']], 'Peter Paul Rubens' => [null, ['rubens']], 'Frans Hals' => [null, ['hals']],
        'Eugène Delacroix' => [null, ['delacroix']], 'Gustave Courbet' => [null, ['courbet']],
        'Jean-Auguste-Dominique Ingres' => [null, ['ingres']], 'Jacques-Louis David' => [null, []], 'David Hockney' => [null, ['hockney']],
        'Francis Bacon' => ['Francis Bacon (artist)', []], 'Lucian Freud' => [null, []], 'Egon Schiele' => [null, ['schiele']],
        'Amedeo Modigliani' => [null, ['modigliani']], 'Camille Pissarro' => [null, ['pissarro']], 'Alfred Sisley' => [null, ['sisley']],
        'Berthe Morisot' => [null, ['morisot']], 'Mary Cassatt' => [null, ['cassatt']], 'James McNeill Whistler' => [null, ['whistler']],
        'John Singer Sargent' => [null, ['sargent']], 'Diego Rivera' => [null, []], 'Yayoi Kusama' => [null, ['kusama']],
        'Keith Haring' => [null, ['haring']], 'Roy Lichtenstein' => [null, []], 'Hiroshige' => [null, ['utagawa hiroshige']],
        'Caspar David Friedrich' => [null, []], 'Hans Holbein the Younger' => [null, ['holbein']], 'Giotto' => [null, []],
        'Fra Angelico' => [null, []], 'Tintoretto' => [null, []], 'Canaletto' => [null, []], 'Banksy' => [null, []], 'Bob Ross' => [null, []],
        'Artemisia Gentileschi' => [null, ['gentileschi', 'artemisia']], 'Kazimir Malevich' => [null, ['malevich']],
        'Gerhard Richter' => [null, []], 'Willem de Kooning' => [null, ['de kooning']], 'Thomas Gainsborough' => [null, ['gainsborough']],
        'William Blake' => [null, []], 'Joaquín Sorolla' => [null, ['sorolla']], 'Tamara de Lempicka' => [null, ['lempicka']],
        'Hilma af Klint' => [null, ['af klint']], 'Qi Baishi' => [null, []], 'Xu Beihong' => [null, []], 'Raja Ravi Varma' => [null, ['ravi varma']],
        'Amrita Sher-Gil' => [null, []], 'Ilya Repin' => [null, ['repin']], 'Ivan Aivazovsky' => [null, ['aivazovsky']],
        'Andrew Wyeth' => [null, ['wyeth']], 'Norman Rockwell' => [null, ['rockwell']],
        'Takashi Murakami' => [null, []], 'Itō Jakuchū' => [null, ['jakuchu', 'ito jakuchu']], 'Sesshū Tōyō' => [null, ['sesshu']],
        'Kitagawa Utamaro' => [null, ['utamaro']], 'Ogata Kōrin' => [null, ['korin']], 'Tsuguharu Foujita' => [null, ['foujita']],
        'Zhang Daqian' => [null, []], 'Wu Guanzhong' => [null, []], 'Zao Wou-Ki' => [null, []], 'Fan Kuan' => [null, []],
        'Gu Kaizhi' => [null, []], 'Bada Shanren' => [null, []], 'Kim Hong-do' => [null, ['danwon']], 'Jeong Seon' => [null, []],
        'Lee Ufan' => [null, []], 'M. F. Husain' => [null, ['mf husain', 'husain']], 'S. H. Raza' => [null, ['sh raza']],
        'Jamini Roy' => [null, []], 'Abanindranath Tagore' => [null, []], 'Nandalal Bose' => [null, []], 'Tyeb Mehta' => [null, []],
        'Affandi' => [null, []], 'Raden Saleh' => [null, []], 'Fernando Amorsolo' => [null, ['amorsolo']], 'Juan Luna' => [null, []],
        'Kamal-ol-molk' => [null, []], 'Reza Abbasi' => [null, []],
        'Osman Hamdi Bey' => [null, []], 'Fahrelnissa Zeid' => [null, []], 'Etel Adnan' => [null, []],
        'Ben Enwonwu' => [null, ['enwonwu']], 'Irma Stern' => [null, []], 'Gerard Sekoto' => [null, ['sekoto']],
        'William Kentridge' => [null, ['kentridge']], 'Ibrahim El-Salahi' => [null, []], 'Chéri Samba' => [null, ['cheri samba']],
        'Esther Mahlangu' => [null, []], 'Malangatana Ngwenya' => [null, ['malangatana']], 'Twins Seven Seven' => [null, []],
        'Julie Mehretu' => [null, ['mehretu']], 'José Clemente Orozco' => [null, ['orozco']], 'David Alfaro Siqueiros' => [null, ['siqueiros']],
        'Rufino Tamayo' => [null, ['tamayo']], 'Fernando Botero' => [null, ['botero']], 'Remedios Varo' => [null, []],
        'Leonora Carrington' => [null, []], 'Oswaldo Guayasamín' => [null, ['guayasamin']], 'Tarsila do Amaral' => [null, ['tarsila']],
        'Candido Portinari' => [null, ['portinari']], 'Joaquín Torres-García' => [null, ['torres garcia']], 'Roberto Matta' => [null, []],
        'Wifredo Lam' => [null, []], 'Xul Solar' => [null, []], 'Antonio Berni' => [null, []], 'Albert Namatjira' => [null, ['namatjira']],
        'Emily Kame Kngwarreye' => [null, ['kngwarreye']], 'Clifford Possum Tjapaltjarri' => [null, []], 'Rover Thomas' => [null, []],
        'Sidney Nolan' => [null, []], 'Brett Whiteley' => [null, []], 'Colin McCahon' => [null, ['mccahon']],
        'Jacob Lawrence' => [null, []], 'Kerry James Marshall' => [null, []], 'Kehinde Wiley' => [null, []],
        'Faith Ringgold' => [null, []], 'Emily Carr' => [null, []], 'Tom Thomson' => [null, []], 'Lawren Harris' => [null, []],
        'Norval Morrisseau' => [null, ['morrisseau']], 'Shen Zhou' => [null, []], 'Tang Yin' => [null, []],
        'Kanō Eitoku' => [null, ['eitoku']], 'Bhupen Khakhar' => [null, []],
    ];

    /**
     * Creatures from myth, legend and folklore around the world.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array MYTHICAL_CREATURES = [
        'Dragon' => [null, []], 'Unicorn' => [null, []], 'Phoenix' => [null, []], 'Griffin' => [null, ['gryphon', 'griffon']],
        'Centaur' => [null, []], 'Minotaur' => [null, []], 'Mermaid' => [null, ['merman', 'merfolk']], 'Kraken' => [null, []],
        'Hydra' => ['Lernaean Hydra', []], 'Pegasus' => [null, []], 'Sphinx' => [null, []], 'Chimera' => [null, []], 'Basilisk' => [null, []],
        'Cyclops' => [null, []], 'Medusa' => [null, []], 'Harpy' => [null, []], 'Siren' => [null, []], 'Kitsune' => [null, []],
        'Kappa' => ['Kappa (folklore)', []], 'Tengu' => [null, []], 'Yeti' => [null, ['abominable snowman']], 'Bigfoot' => [null, ['sasquatch']],
        'Chupacabra' => [null, []], 'Loch Ness Monster' => [null, ['nessie']], 'Banshee' => [null, []], 'Leprechaun' => [null, []],
        'Troll' => [null, []], 'Goblin' => [null, []], 'Elf' => [null, []], 'Dwarf' => ['Dwarf (folklore)', []],
        'Fairy' => [null, ['faerie', 'fae']], 'Vampire' => [null, []], 'Werewolf' => [null, ['lycanthrope']], 'Golem' => [null, []],
        'Genie' => ['Jinn', ['djinn', 'jinn']], 'Wendigo' => [null, []], 'Thunderbird' => ['Thunderbird (mythology)', []],
        'Qilin' => [null, ['kirin']], 'Naga' => ['Nāga', []], 'Garuda' => [null, []], 'Roc' => ['Roc (mythology)', []],
        'Manticore' => [null, []], 'Cerberus' => [null, []], 'Selkie' => [null, []], 'Kelpie' => [null, []], 'Leviathan' => [null, []],
        'Behemoth' => [null, []], 'Gorgon' => [null, []], 'Satyr' => [null, ['faun']], 'Nymph' => [null, []], 'Ogre' => [null, []],
        'Gnome' => [null, []], 'Hobgoblin' => [null, []], 'Bunyip' => [null, []], 'Taniwha' => [null, []], 'Valkyrie' => [null, []],
        'Pixie' => [null, []], 'Imp' => [null, []], 'Gargoyle' => [null, []], 'Wyvern' => [null, []], 'Sea serpent' => [null, []],
        'Mothman' => [null, []], 'Jackalope' => [null, []], 'Oni' => [null, []], 'Yōkai' => [null, ['yokai']], 'Zombie' => [null, []],
        'Ghoul' => [null, []], 'Succubus' => [null, []], 'Fenrir' => [null, []], 'Jörmungandr' => [null, ['jormungandr', 'midgard serpent']],
        'Sleipnir' => [null, []], 'Ammit' => [null, []], 'Bakunawa' => [null, []], 'Aswang' => [null, []], 'Rakshasa' => [null, []],
        'Simurgh' => [null, []], 'Lamassu' => [null, []], 'Tikbalang' => [null, []], 'Nian' => [null, []], 'Hippogriff' => [null, []],
        'Scylla' => [null, []], 'Charybdis' => [null, []], 'Typhon' => [null, []],
    ];

    /**
     * Trees, by their common names.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array TREES = [
        'Oak' => [null, []], 'Maple' => [null, []], 'Birch' => [null, ['silver birch']], 'Pine' => [null, []], 'Spruce' => [null, []],
        'Fir' => [null, []], 'Douglas fir' => [null, []], 'Cedar' => ['Cedrus', []], 'Willow' => [null, ['weeping willow']],
        'Ash' => ['Fraxinus', []], 'Beech' => [null, []], 'Elm' => [null, []], 'Poplar' => ['Populus', []], 'Cypress' => [null, []],
        'Redwood' => ['Sequoioideae', ['sequoia', 'coast redwood', 'giant sequoia']], 'Yew' => ['Taxus', []], 'Holly' => [null, []],
        'Hawthorn' => ['Crataegus', []], 'Hazel' => [null, []], 'Chestnut' => [null, []],
        'Horse chestnut' => ['Aesculus hippocastanum', ['conker tree']], 'Walnut' => [null, []], 'Sycamore' => ['Acer pseudoplatanus', []],
        'Plane tree' => ['Platanus', ['plane', 'london plane']], 'Lime' => ['Tilia', ['linden', 'basswood', 'lime tree']], 'Larch' => [null, []],
        'Hemlock' => ['Tsuga', []], 'Juniper' => [null, []], 'Magnolia' => [null, []], 'Cherry' => [null, ['cherry tree', 'cherry blossom', 'sakura']],
        'Apple' => [null, ['apple tree']], 'Pear' => [null, []], 'Plum' => [null, []], 'Olive' => [null, []], 'Fig' => [null, []],
        'Palm' => ['Arecaceae', ['palm tree']], 'Coconut palm' => ['Coconut', ['coconut tree']], 'Date palm' => [null, []],
        'Baobab' => ['Adansonia', []], 'Eucalyptus' => [null, ['gum tree']], 'Acacia' => [null, ['wattle']], 'Banyan' => [null, []],
        'Mahogany' => [null, []], 'Teak' => [null, []], 'Ebony' => [null, []], 'Rosewood' => [null, []], 'Sandalwood' => [null, []],
        'Ginkgo' => ['Ginkgo biloba', ['maidenhair tree', 'gingko']], 'Rowan' => ['Sorbus aucuparia', ['mountain ash']], 'Alder' => [null, []],
        'Aspen' => [null, []], 'Cottonwood' => ['Populus sect. Aigeiros', []], 'Hickory' => [null, []], 'Dogwood' => ['Cornus', []], 'Sassafras' => [null, []],
        'Tulip tree' => ['Liriodendron', ['tulip poplar']], 'Joshua tree' => [null, []], 'Dragon blood tree' => ['Dracaena cinnabari', ['dragon tree']],
        'Monkey puzzle' => ['Araucaria araucana', ['monkey puzzle tree']], 'Bristlecone pine' => [null, []], 'Cork oak' => [null, []],
        'Kapok' => ['Ceiba pentandra', ['ceiba']], 'Neem' => ['Azadirachta indica', []], 'Jacaranda' => [null, []],
        'Rubber tree' => ['Hevea brasiliensis', []], 'Mangrove' => [null, []], 'Wollemi pine' => [null, []], 'Hornbeam' => [null, []],
        'Box' => ['Buxus', ['boxwood']], 'Elder' => ['Sambucus', ['elderberry', 'elderflower']], 'Blackthorn' => ['Prunus spinosa', ['sloe']],
        'Cacao' => ['Theobroma cacao', ['cocoa tree']], 'Kauri' => ['Agathis australis', []], 'Pōhutukawa' => [null, ['pohutukawa']],
        'Cinnamon' => ['Cinnamomum verum', []],
    ];

    /**
     * Board games from around the world, ancient and modern.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array BOARD_GAMES = [
        'Chess' => [null, []], 'Go' => ['Go (game)', ['weiqi', 'baduk']], 'Checkers' => ['Draughts', ['draughts']],
        'Backgammon' => [null, []], 'Monopoly' => ['Monopoly (game)', []], 'Scrabble' => [null, []], 'Risk' => ['Risk (game)', []],
        'Catan' => [null, ['settlers of catan', 'the settlers of catan']], 'Cluedo' => [null, ['clue']], 'Mahjong' => [null, ['mah jong', 'mahjongg']],
        'Ludo' => [null, []], 'Snakes and ladders' => [null, ['chutes and ladders']], 'Chinese checkers' => [null, []],
        'Mancala' => [null, []], 'Oware' => [null, ['awale']], 'Bao' => ['Bao (game)', []], 'Shogi' => [null, ['japanese chess']],
        'Xiangqi' => [null, ['chinese chess']], 'Janggi' => [null, ['korean chess']], 'Pachisi' => [null, ['parcheesi']],
        'Battleship' => ['Battleship (game)', ['battleships']], 'Connect Four' => [null, ['connect 4']], 'Reversi' => [null, ['othello']],
        'Trivial Pursuit' => [null, []], 'Pictionary' => [null, []], 'Mastermind' => ['Mastermind (board game)', []],
        'Stratego' => [null, []], 'Diplomacy' => ['Diplomacy (game)', []], 'Carrom' => [null, []],
        'Pandemic' => ['Pandemic (board game)', []], 'Azul' => ['Azul (board game)', []], 'Dixit' => ['Dixit (board game)', []],
        'Codenames' => ['Codenames (board game)', []], 'Splendor' => ['Splendor (game)', []],
        '7 Wonders' => ['7 Wonders (board game)', ['seven wonders']], 'Agricola' => ['Agricola (board game)', []],
        'Puerto Rico' => ['Puerto Rico (board game)', []], 'Carcassonne' => ['Carcassonne (board game)', []],
        'Ticket to Ride' => ['Ticket to Ride (board game)', []], 'Twilight Struggle' => [null, []], 'Gloomhaven' => [null, []],
        'Terraforming Mars' => ['Terraforming Mars (board game)', []], 'Wingspan' => ['Wingspan (board game)', []],
        'Kingdomino' => [null, []], 'Blokus' => [null, []], 'Sorry!' => ['Sorry! (game)', ['sorry']],
        'Trouble' => ['Trouble (board game)', ['frustration', 'pop-o-matic']], 'Mouse Trap' => ['Mouse Trap (board game)', ['mousetrap']],
        'Guess Who?' => [null, ['guess who']], 'The Game of Life' => [null, ['game of life', 'life']],
        'Hnefatafl' => [null, ['tafl']], 'Nine men\'s morris' => [null, ['mill', 'morris']], 'Senet' => [null, []],
        'Royal Game of Ur' => [null, ['game of ur', 'ur']], 'Tic-tac-toe' => [null, ['noughts and crosses', 'tic tac toe']],
        'Halma' => [null, []], 'Labyrinth' => ['Labyrinth (board game)', []], 'Candy Land' => [null, ['candyland']],
        'Cranium' => ['Cranium (board game)', []], 'Scotland Yard' => ['Scotland Yard (board game)', []],
        'Axis & Allies' => [null, ['axis and allies']], 'Small World' => ['Small World (board game)', []],
        'Hex' => ['Hex (board game)', []], 'Fanorona' => [null, []], 'Yut' => ['Yunnori', ['yunnori', 'yutnori']],
        'Gomoku' => [null, ['five in a row']], 'Crokinole' => [null, []], 'Abalone' => ['Abalone (board game)', []],
        'Quoridor' => [null, []], 'Santorini' => ['Santorini (game)', []], 'Root' => ['Root (board game)', []],
        'Scythe' => ['Scythe (board game)', []], 'Cosmic Encounter' => [null, []], 'Arkham Horror' => [null, []],
        'HeroQuest' => [null, []], 'Patchwork' => ['Patchwork (board game)', []], 'Takenoko' => ['Takenoko (board game)', []],
    ];

    /**
     * Festivals and holidays celebrated around the world: religious, seasonal, national and local.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array FESTIVALS = [
        'Christmas' => [null, ['xmas', 'christmas day']], 'Easter' => [null, []], 'Diwali' => [null, ['deepavali']],
        'Eid al-Fitr' => [null, ['eid', 'hari raya', 'hari raya aidilfitri']], 'Eid al-Adha' => [null, ['bakri eid', 'kurban bayrami']],
        'Ramadan' => [null, []], 'Hanukkah' => [null, ['chanukah', 'hanukah']], 'Passover' => [null, ['pesach']],
        'Rosh Hashanah' => [null, ['jewish new year']], 'Yom Kippur' => [null, []], 'Purim' => [null, []], 'Sukkot' => [null, []],
        'Lunar New Year' => ['Chinese New Year', ['chinese new year', 'spring festival']],
        'Mid-Autumn Festival' => [null, ['moon festival', 'mooncake festival']], 'Dragon Boat Festival' => [null, ['duanwu']],
        'Lantern Festival' => [null, []], 'Qingming Festival' => [null, ['tomb sweeping day', 'qingming']], 'Holi' => [null, []],
        'Navaratri' => [null, ['navratri']], 'Durga Puja' => [null, []], 'Ganesh Chaturthi' => [null, []],
        'Raksha Bandhan' => [null, ['rakhi']], 'Janmashtami' => [null, ['krishna janmashtami']], 'Onam' => [null, []],
        'Pongal' => ['Thai Pongal', ['thai pongal']], 'Vaisakhi' => [null, ['baisakhi']], 'Lohri' => [null, []],
        'Makar Sankranti' => [null, []], 'Chhath' => [null, ['chhath puja']], 'Songkran' => ['Songkran (Thailand)', []],
        'Loy Krathong' => [null, []], 'Vesak' => [null, ['wesak', 'buddha day', 'buddha purnima']], 'Obon' => ['Bon Festival', ['bon festival', 'bon']],
        'Hanami' => [null, ['cherry blossom festival']], 'Tanabata' => [null, []], 'Chuseok' => [null, []],
        'Seollal' => [null, ['korean new year']], 'Tết' => [null, ['tet', 'tet nguyen dan']], 'Nowruz' => [null, ['persian new year', 'norooz']],
        'Day of the Dead' => [null, ['dia de los muertos', 'dia de muertos']], 'Carnival' => [null, ['carnaval']],
        'Rio Carnival' => ['Rio de Janeiro Carnival', []], 'Mardi Gras' => [null, ['fat tuesday', 'shrove tuesday', 'pancake day']],
        'Oktoberfest' => [null, []], 'Halloween' => [null, []], 'Thanksgiving' => [null, []], 'Hogmanay' => [null, []],
        'Saint Patrick\'s Day' => [null, ['st patricks day', 'paddys day']], 'Bastille Day' => [null, []],
        'Guy Fawkes Night' => [null, ['bonfire night']], 'Midsummer' => [null, ['midsommar', 'juhannus', 'saint johns eve']],
        'Walpurgis Night' => [null, []], 'La Tomatina' => [null, ['tomatina']], 'San Fermín' => ['Festival of San Fermín', ['running of the bulls', 'san fermin']],
        'Las Fallas' => ['Falles', ['falles', 'fallas']], 'King\'s Day' => ['Koningsdag', ['koningsdag']], 'Kwanzaa' => [null, []],
        'Inti Raymi' => [null, []], 'Timkat' => [null, []], 'Meskel' => [null, []], 'Up Helly Aa' => [null, []],
        'Valentine\'s Day' => [null, ['valentines']], 'New Year\'s Eve' => [null, ['new years', 'new year', 'new years day']],
        'Mawlid' => [null, []], 'Ashura' => [null, []], 'Sinterklaas' => [null, ['saint nicholas day', 'st nicholas day']],
        'Epiphany' => ['Epiphany (holiday)', ['three kings day', 'dia de reyes']], 'Pentecost' => [null, []], 'Good Friday' => [null, []],
        'Junkanoo' => [null, []], 'Crop Over' => [null, []], 'Anzac Day' => [null, []], 'Waitangi Day' => [null, []],
        'Sapporo Snow Festival' => [null, []], 'Harbin Ice Festival' => ['Harbin International Ice and Snow Sculpture Festival', []],
        'Boryeong Mud Festival' => [null, []], 'Hungry Ghost Festival' => [null, ['ghost festival']], 'Matariki' => [null, []],
        'Thaipusam' => [null, []],
    ];
}
