<?php

namespace Database\Seeders;

/**
 * Answer keys for the animal questions. Each answer maps to [Wikipedia article or null to use the label, aliases].
 * Explicit articles avoid ambiguous titles, e.g. "Turkey" (the country) or "Seal" (a disambiguation page).
 */
final class AnimalData
{
    /**
     * Animals kept on farms, including the young and sexes people often name instead.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array FARM_ANIMALS = [
        'Cow' => ['Cattle', ['cattle', 'bull', 'calf', 'ox', 'oxen', 'heifer', 'steer', 'dairy cow']],
        'Pig' => ['Domestic pig', ['hog', 'boar', 'sow', 'piglet', 'swine']],
        'Sheep' => [null, ['lamb', 'ram', 'ewe']], 'Goat' => [null, ['billy goat', 'nanny goat']],
        'Horse' => [null, ['pony', 'foal', 'mare', 'stallion', 'colt']], 'Donkey' => [null, ['ass', 'burro']], 'Mule' => [null, []],
        'Chicken' => [null, ['hen', 'rooster', 'chick', 'cockerel', 'chickens']], 'Duck' => [null, ['duckling']],
        'Goose' => [null, ['geese', 'gosling']], 'Turkey' => ['Domestic turkey', []], 'Rabbit' => [null, ['bunny']],
        'Llama' => [null, []], 'Alpaca' => [null, []], 'Water buffalo' => [null, ['buffalo']], 'Yak' => ['Domestic yak', []],
        'Camel' => [null, []], 'Guinea fowl' => ['Guineafowl', ['guineafowl']], 'Quail' => [null, []], 'Pheasant' => [null, []],
        'Ostrich' => [null, []], 'Emu' => [null, []], 'Peacock' => ['Peafowl', ['peafowl', 'peahen']],
        'Pigeon' => ['Rock dove', ['dove']], 'Dog' => [null, ['sheepdog', 'farm dog', 'collie']], 'Cat' => [null, ['barn cat']],
        'Honey bee' => [null, ['bee', 'bees', 'honeybee']], 'Barn owl' => [null, ['owl']], 'Reindeer' => [null, []],
        'Bison' => [null, []], 'Deer' => [null, []], 'Guinea pig' => [null, []], 'Mouse' => [null, ['mice']], 'Rat' => [null, []],
        'Zebu' => [null, []], 'Silkworm' => ['Bombyx mori', []],
    ];

    /**
     * Animals commonly kept at zoos (and the aquariums many zoos include), by common name.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array ZOO_ANIMALS = [
        // Big cats and other carnivores
        'Lion' => [null, ['lioness']], 'Tiger' => [null, []], 'Leopard' => [null, []], 'Snow leopard' => [null, []],
        'Cheetah' => [null, []], 'Jaguar' => [null, []], 'Cougar' => [null, ['puma', 'mountain lion']], 'Lynx' => [null, []],
        'Serval' => [null, []], 'Caracal' => [null, []], 'Ocelot' => [null, []], 'Wolf' => [null, ['grey wolf', 'gray wolf']],
        'Fox' => [null, ['red fox']], 'Arctic fox' => [null, []], 'Fennec fox' => [null, ['fennec']], 'Hyena' => [null, []],
        'Meerkat' => [null, []], 'Otter' => [null, []], 'Badger' => [null, []], 'Skunk' => [null, []], 'Raccoon' => [null, []],
        'Red panda' => [null, []], 'Giant panda' => [null, ['panda']], 'Bear' => [null, []], 'Polar bear' => [null, []],
        'Brown bear' => [null, ['grizzly', 'grizzly bear']], 'Sun bear' => [null, []], 'Binturong' => [null, ['bearcat']],
        'Coati' => [null, []], 'Kinkajou' => [null, []], 'Fossa' => ['Fossa (animal)', []], 'Wolverine' => [null, []],
        // Primates
        'Monkey' => [null, []], 'Gorilla' => [null, []], 'Chimpanzee' => [null, ['chimp']], 'Bonobo' => [null, []],
        'Orangutan' => [null, []], 'Gibbon' => [null, []], 'Baboon' => [null, []], 'Mandrill' => [null, []],
        'Capuchin' => ['Capuchin monkey', ['capuchin monkey']], 'Tamarin' => [null, []], 'Marmoset' => [null, []],
        'Lemur' => [null, ['ring-tailed lemur']], 'Aye-aye' => [null, []], 'Spider monkey' => [null, []], 'Howler monkey' => [null, []],
        'Macaque' => [null, ['snow monkey']],
        // Large herbivores
        'Elephant' => [null, []], 'Giraffe' => [null, []], 'Zebra' => [null, []], 'Hippopotamus' => [null, ['hippo']],
        'Rhinoceros' => [null, ['rhino']], 'Tapir' => [null, []], 'Okapi' => [null, []], 'Camel' => [null, []],
        'Llama' => [null, []], 'Alpaca' => [null, []], 'Bison' => [null, ['american buffalo']], 'Buffalo' => ['African buffalo', ['african buffalo', 'cape buffalo']],
        'Yak' => [null, []], 'Antelope' => [null, []], 'Gazelle' => [null, []], 'Impala' => [null, []],
        'Wildebeest' => [null, ['gnu']], 'Oryx' => [null, []], 'Kudu' => [null, []], 'Bongo' => ['Bongo (antelope)', []],
        'Nyala' => [null, []], 'Dik-dik' => [null, []], 'Moose' => [null, []], 'Elk' => [null, ['wapiti']], 'Reindeer' => [null, ['caribou']],
        'Deer' => [null, []], 'Warthog' => ['Common warthog', []], 'Muskox' => [null, ['musk ox']], 'Ibex' => [null, []],
        'Mountain goat' => [null, []], 'Takin' => [null, []], 'Capybara' => [null, []],
        // Small mammals and oddities
        'Sloth' => [null, []], 'Armadillo' => [null, []], 'Anteater' => [null, ['giant anteater']], 'Aardvark' => [null, []],
        'Pangolin' => [null, []], 'Hedgehog' => [null, []], 'Porcupine' => [null, []], 'Beaver' => [null, []],
        'Hyrax' => [null, []], 'Bat' => [null, ['fruit bat']], 'Prairie dog' => [null, []],
        // Australian animals
        'Kangaroo' => [null, []], 'Wallaby' => [null, []], 'Koala' => [null, []], 'Wombat' => [null, []],
        'Tasmanian devil' => [null, []], 'Quokka' => [null, []], 'Platypus' => [null, []], 'Echidna' => [null, []],
        // Marine mammals and fish
        'Sea lion' => [null, []], 'Seal' => ['Pinniped', []], 'Walrus' => [null, []], 'Dolphin' => [null, []],
        'Manatee' => [null, []], 'Shark' => [null, []], 'Stingray' => [null, []], 'Penguin' => [null, []],
        // Birds
        'Flamingo' => [null, []], 'Ostrich' => [null, []], 'Emu' => [null, []], 'Cassowary' => [null, []],
        'Parrot' => [null, []], 'Macaw' => [null, []], 'Cockatoo' => [null, []], 'Toucan' => [null, []],
        'Peacock' => ['Peafowl', ['peafowl']], 'Owl' => [null, []], 'Eagle' => [null, ['bald eagle']], 'Vulture' => [null, []],
        'Hawk' => [null, []], 'Falcon' => [null, []], 'Condor' => [null, []], 'Pelican' => [null, []], 'Stork' => [null, []],
        'Crane' => ['Crane (bird)', []], 'Ibis' => [null, []], 'Hornbill' => [null, []], 'Kiwi' => ['Kiwi (bird)', []],
        'Secretary bird' => ['Secretarybird', ['secretarybird']], 'Shoebill' => [null, []], 'Kookaburra' => [null, []],
        // Reptiles, amphibians and invertebrates
        'Crocodile' => [null, []], 'Alligator' => [null, []], 'Gharial' => [null, []], 'Snake' => [null, []],
        'Python' => ['Pythonidae', []], 'Cobra' => [null, ['king cobra']], 'Boa constrictor' => [null, ['boa']], 'Anaconda' => ['Green anaconda', []],
        'Tortoise' => [null, ['giant tortoise', 'galapagos tortoise']], 'Turtle' => [null, []], 'Lizard' => [null, []],
        'Komodo dragon' => [null, []], 'Iguana' => [null, []], 'Chameleon' => [null, []], 'Gecko' => [null, []],
        'Tuatara' => [null, []], 'Frog' => [null, ['poison dart frog']], 'Toad' => [null, []], 'Salamander' => [null, []],
        'Axolotl' => [null, []], 'Tarantula' => [null, []], 'Scorpion' => [null, []], 'Butterfly' => [null, []],
    ];

    /**
     * Every species in the cat family (Felidae), plus the domestic cat.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array CAT_FAMILY = [
        'Lion' => [null, []], 'Tiger' => [null, []], 'Leopard' => [null, ['panther', 'black panther']], 'Jaguar' => [null, []],
        'Cheetah' => [null, []], 'Snow leopard' => [null, []], 'Clouded leopard' => [null, []], 'Sunda clouded leopard' => [null, []],
        'Cougar' => [null, ['puma', 'mountain lion', 'panther cat']], 'Eurasian lynx' => [null, ['lynx']], 'Canada lynx' => [null, []],
        'Iberian lynx' => [null, []], 'Bobcat' => [null, []], 'Caracal' => [null, []], 'Serval' => [null, []], 'Ocelot' => [null, []],
        'Margay' => [null, []], 'Oncilla' => [null, []], 'Jaguarundi' => [null, []], 'Geoffroy\'s cat' => [null, []],
        'Kodkod' => [null, ['guina']], 'Andean mountain cat' => [null, ['andean cat']], 'Pampas cat' => [null, []],
        'Sand cat' => [null, []], 'Black-footed cat' => [null, []], 'African wildcat' => [null, []],
        'European wildcat' => [null, ['wildcat', 'scottish wildcat']], 'Jungle cat' => [null, []], 'Fishing cat' => [null, []],
        'Flat-headed cat' => [null, []], 'Rusty-spotted cat' => [null, []], 'Leopard cat' => [null, []], 'Iriomote cat' => [null, []],
        'Pallas\'s cat' => [null, ['manul', 'pallas cat']], 'Marbled cat' => [null, []], 'Asian golden cat' => [null, []],
        'African golden cat' => [null, []], 'Bay cat' => [null, ['bornean bay cat']], 'Chinese mountain cat' => [null, []],
        'Domestic cat' => ['Cat', ['cat', 'house cat', 'housecat', 'kitten']],
    ];

    /**
     * Marsupials of Australasia and the Americas.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array MARSUPIALS = [
        'Kangaroo' => [null, ['red kangaroo', 'grey kangaroo', 'gray kangaroo', 'roo']], 'Koala' => [null, ['koala bear']],
        'Wombat' => [null, []], 'Wallaby' => [null, []], 'Wallaroo' => [null, []], 'Tree-kangaroo' => [null, ['tree kangaroo']],
        'Quokka' => [null, []], 'Pademelon' => [null, []], 'Potoroo' => [null, []], 'Bettong' => [null, []],
        'Opossum' => [null, ['virginia opossum']], 'Possum' => ['Phalangeriformes', ['brushtail possum', 'ringtail possum']],
        'Tasmanian devil' => [null, []], 'Thylacine' => [null, ['tasmanian tiger', 'tasmanian wolf']], 'Quoll' => [null, []],
        'Numbat' => [null, []], 'Bilby' => [null, []], 'Bandicoot' => [null, []], 'Sugar glider' => [null, []],
        'Greater glider' => [null, []], 'Feathertail glider' => [null, []], 'Cuscus' => ['Phalanger', []], 'Dunnart' => [null, []],
        'Antechinus' => [null, []], 'Phascogale' => [null, []], 'Marsupial mole' => [null, []], 'Monito del monte' => [null, []],
        'Shrew opossum' => [null, []], 'Honey possum' => [null, []], 'Kowari' => [null, []], 'Planigale' => [null, []],
        'Ningaui' => [null, []], 'Mulgara' => [null, []],
    ];

    /**
     * Dog breeds recognised by the major kennel clubs, plus a few popular crossbreeds.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array DOG_BREEDS = [
        'Labrador Retriever' => [null, ['labrador', 'lab']], 'Golden Retriever' => [null, ['golden']],
        'German Shepherd' => [null, ['alsatian', 'german shepherd dog']], 'Bulldog' => [null, ['english bulldog', 'british bulldog']],
        'French Bulldog' => [null, ['frenchie']], 'Poodle' => [null, ['toy poodle', 'standard poodle']], 'Beagle' => [null, []],
        'Rottweiler' => [null, []], 'Dachshund' => [null, ['sausage dog', 'wiener dog', 'doxie']], 'Yorkshire Terrier' => [null, ['yorkie']],
        'Boxer' => ['Boxer (dog)', []], 'Siberian Husky' => [null, ['husky']], 'Great Dane' => [null, []],
        'Dobermann' => [null, ['doberman', 'doberman pinscher']], 'Chihuahua' => ['Chihuahua (dog)', []], 'Pug' => [null, []],
        'Shih Tzu' => [null, []], 'Border Collie' => [null, []], 'Cocker Spaniel' => [null, ['english cocker spaniel']],
        'Pomeranian' => ['Pomeranian dog', []], 'Corgi' => ['Welsh Corgi', ['pembroke welsh corgi', 'cardigan welsh corgi', 'welsh corgi']],
        'Maltese' => ['Maltese dog', []], 'Shiba Inu' => [null, ['shiba']], 'Akita' => ['Akita (dog)', ['akita inu']],
        'Chow Chow' => [null, ['chow']], 'Dalmatian' => ['Dalmatian (dog)', []], 'Saint Bernard' => ['St. Bernard (dog)', ['st bernard']],
        'Bernese Mountain Dog' => [null, []], 'Newfoundland' => ['Newfoundland dog', []], 'Greyhound' => [null, []], 'Whippet' => [null, []],
        'Basset Hound' => [null, ['basset']], 'Bloodhound' => [null, []], 'Bull Terrier' => [null, []],
        'Pit Bull' => ['American Pit Bull Terrier', ['pitbull', 'american pit bull terrier']],
        'Staffordshire Bull Terrier' => [null, ['staffie', 'staffy']], 'Jack Russell Terrier' => [null, ['jack russell']],
        'West Highland White Terrier' => [null, ['westie']], 'Scottish Terrier' => [null, ['scottie']],
        'Schnauzer' => [null, ['miniature schnauzer', 'giant schnauzer']], 'Bichon Frisé' => [null, ['bichon', 'bichon frise']],
        'Cavalier King Charles Spaniel' => [null, ['cavalier', 'king charles spaniel']], 'Australian Shepherd' => [null, ['aussie']],
        'Shetland Sheepdog' => [null, ['sheltie']], 'Old English Sheepdog' => [null, []], 'Rough Collie' => [null, ['collie', 'lassie']],
        'Samoyed' => ['Samoyed dog', []], 'Alaskan Malamute' => [null, ['malamute']], 'Weimaraner' => [null, []], 'Vizsla' => [null, []],
        'Rhodesian Ridgeback' => [null, []], 'Afghan Hound' => [null, []], 'Saluki' => [null, []], 'Borzoi' => [null, []],
        'Irish Wolfhound' => [null, []], 'Great Pyrenees' => [null, ['pyrenean mountain dog']], 'Mastiff' => ['English Mastiff', ['english mastiff']],
        'Bullmastiff' => [null, []], 'Cane Corso' => [null, []], 'Shar Pei' => [null, ['shar-pei']], 'Lhasa Apso' => [null, []],
        'Pekingese' => [null, []], 'Papillon' => ['Papillon dog', []], 'Basenji' => [null, []], 'Boston Terrier' => [null, []],
        'Airedale Terrier' => [null, ['airedale']], 'English Springer Spaniel' => [null, ['springer spaniel', 'springer']],
        'Brittany' => ['Brittany dog', ['brittany spaniel']], 'Pointer' => ['Pointer (dog breed)', ['english pointer']],
        'Irish Setter' => [null, ['red setter']], 'English Setter' => [null, []], 'Labradoodle' => [null, []], 'Cockapoo' => [null, []],
        'Goldendoodle' => [null, []], 'Xoloitzcuintle' => [null, ['xolo', 'mexican hairless']], 'Leonberger' => [null, []],
        'Keeshond' => [null, []], 'Chinese Crested' => ['Chinese Crested Dog', ['chinese crested dog']], 'Italian Greyhound' => [null, []],
        'Dogo Argentino' => [null, []], 'Belgian Malinois' => ['Malinois dog', ['malinois']], 'Komondor' => [null, []],
        'Puli' => ['Puli dog', []], 'Bedlington Terrier' => [null, []], 'Kooikerhondje' => [null, []], 'Cairn Terrier' => [null, []],
        'Border Terrier' => [null, []], 'Australian Cattle Dog' => [null, ['blue heeler', 'heeler']],
        'Kelpie' => ['Australian Kelpie', ['australian kelpie']], 'Tibetan Mastiff' => [null, []], 'Kangal' => ['Kangal Shepherd Dog', []],
        'Anatolian Shepherd' => [null, []], 'Jindo' => ['Korean Jindo', ['korean jindo']], 'Thai Ridgeback' => [null, []],
        'Azawakh' => [null, []], 'Pharaoh Hound' => [null, []], 'Bracco Italiano' => [null, []], 'Lagotto Romagnolo' => [null, []],
        'Havanese' => ['Havanese dog', []], 'Coton de Tuléar' => [null, ['coton de tulear']], 'Affenpinscher' => [null, []],
        'Miniature Pinscher' => [null, ['min pin']], 'Norwich Terrier' => [null, []], 'Dandie Dinmont Terrier' => [null, []],
        'Otterhound' => [null, []], 'Clumber Spaniel' => [null, []], 'Sloughi' => [null, []], 'Tosa' => ['Tosa (dog)', ['tosa inu']],
        'Hovawart' => [null, []], 'Cão de Água' => ['Portuguese Water Dog', ['portuguese water dog']],
    ];

    /**
     * Living and recently extinct sharks.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array SHARKS = [
        'Great white shark' => [null, ['great white', 'white shark']],
        'Hammerhead shark' => [null, ['hammerhead', 'great hammerhead', 'scalloped hammerhead']], 'Tiger shark' => [null, []],
        'Bull shark' => [null, []], 'Whale shark' => [null, []], 'Basking shark' => [null, []],
        'Shortfin mako shark' => [null, ['mako', 'mako shark', 'shortfin mako']], 'Longfin mako shark' => [null, ['longfin mako']],
        'Blue shark' => [null, []], 'Nurse shark' => [null, []], 'Lemon shark' => [null, []], 'Thresher shark' => [null, ['thresher']],
        'Megamouth shark' => [null, ['megamouth']], 'Goblin shark' => [null, []], 'Greenland shark' => [null, []],
        'Frilled shark' => [null, []], 'Cookiecutter shark' => [null, ['cookie cutter shark']], 'Wobbegong' => [null, ['carpet shark']],
        'Angelshark' => [null, ['angel shark']], 'Blacktip reef shark' => [null, []], 'Blacktip shark' => [null, []],
        'Whitetip reef shark' => [null, []], 'Oceanic whitetip shark' => [null, ['oceanic whitetip']], 'Sandbar shark' => [null, []],
        'Porbeagle' => [null, []], 'Salmon shark' => [null, []], 'Spiny dogfish' => [null, ['dogfish', 'spurdog']],
        'Catshark' => ['Scyliorhinidae', ['cat shark']], 'Bluntnose sixgill shark' => [null, ['sixgill', 'sixgill shark']],
        'Broadnose sevengill shark' => [null, ['sevengill', 'sevengill shark']], 'Horn shark' => [null, []], 'Zebra shark' => [null, []],
        'Leopard shark' => [null, []], 'Bamboo shark' => [null, []], 'Epaulette shark' => [null, []], 'Port Jackson shark' => [null, []],
        'Silky shark' => [null, []], 'Galápagos shark' => [null, ['galapagos shark']], 'Dusky shark' => [null, []],
        'Sand tiger shark' => [null, ['sand tiger', 'grey nurse shark', 'ragged-tooth shark']],
        'Lanternshark' => ['Etmopteridae', ['lantern shark']], 'Pacific sleeper shark' => [null, ['sleeper shark']],
        'Swell shark' => [null, []], 'Grey reef shark' => [null, ['gray reef shark']], 'Caribbean reef shark' => [null, []],
        'Bonnethead' => [null, ['bonnethead shark']], 'Pygmy shark' => [null, []], 'Megalodon' => [null, []],
        'Spinner shark' => [null, []], 'Copper shark' => [null, ['bronze whaler']], 'Tawny nurse shark' => [null, []],
        'Speartooth shark' => [null, []], 'Ganges shark' => [null, []],
    ];

    /**
     * Mammals that live in the sea: whales, dolphins, seals, sea cows and their relatives.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array MARINE_MAMMALS = [
        'Whale' => [null, []], 'Dolphin' => [null, []], 'Blue whale' => [null, []], 'Humpback whale' => [null, ['humpback']],
        'Sperm whale' => [null, ['cachalot']], 'Orca' => [null, ['killer whale']], 'Bottlenose dolphin' => [null, []],
        'Porpoise' => [null, ['harbour porpoise', 'harbor porpoise']], 'Narwhal' => [null, []], 'Beluga whale' => [null, ['beluga', 'white whale']],
        'Fin whale' => [null, []], 'Minke whale' => [null, ['minke']], 'Gray whale' => [null, ['grey whale']],
        'Bowhead whale' => [null, ['bowhead']], 'Right whale' => [null, ['north atlantic right whale', 'southern right whale']],
        'Sei whale' => [null, []], 'Bryde\'s whale' => [null, []], 'Pilot whale' => [null, []],
        'Cuvier\'s beaked whale' => [null, ['beaked whale']], 'Pygmy sperm whale' => [null, []], 'False killer whale' => [null, []],
        'Risso\'s dolphin' => [null, []], 'Spinner dolphin' => [null, []], 'Common dolphin' => [null, []], 'Dusky dolphin' => [null, []],
        'Hector\'s dolphin' => [null, []], 'Commerson\'s dolphin' => [null, []], 'Irrawaddy dolphin' => [null, []],
        'Atlantic white-sided dolphin' => [null, []], 'Vaquita' => [null, []], 'Dall\'s porpoise' => [null, []],
        'Seal' => ['Earless seal', ['true seal']], 'Harbor seal' => [null, ['harbour seal', 'common seal']], 'Grey seal' => [null, ['gray seal']],
        'Harp seal' => [null, []], 'Elephant seal' => [null, []], 'Leopard seal' => [null, []], 'Weddell seal' => [null, []],
        'Ringed seal' => [null, []], 'Hooded seal' => [null, []], 'Bearded seal' => [null, []], 'Crabeater seal' => [null, []],
        'Monk seal' => [null, ['hawaiian monk seal', 'mediterranean monk seal']], 'Fur seal' => [null, ['northern fur seal', 'antarctic fur seal']],
        'Sea lion' => [null, ['california sea lion']], 'Steller sea lion' => [null, []], 'Walrus' => [null, []],
        'Manatee' => [null, ['sea cow']], 'Dugong' => [null, []], 'Steller\'s sea cow' => [null, []], 'Sea otter' => [null, []],
        'Marine otter' => [null, []], 'Polar bear' => [null, []],
    ];

    /**
     * Sea creatures without a backbone: molluscs, crustaceans, cnidarians, echinoderms, sponges and more.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array SEA_INVERTEBRATES = [
        'Octopus' => [null, []], 'Squid' => [null, []], 'Jellyfish' => [null, ['jelly']], 'Crab' => [null, []], 'Lobster' => [null, []],
        'Shrimp' => [null, ['prawn']], 'Starfish' => [null, ['sea star']], 'Sea urchin' => [null, ['urchin']], 'Sea cucumber' => [null, []],
        'Coral' => [null, []], 'Sea anemone' => [null, ['anemone']], 'Clam' => [null, []], 'Oyster' => [null, []], 'Mussel' => [null, []],
        'Scallop' => [null, []], 'Sea sponge' => ['Sponge', ['sponge']], 'Nudibranch' => [null, []], 'Cuttlefish' => [null, []],
        'Nautilus' => [null, []], 'Krill' => [null, []], 'Barnacle' => [null, []], 'Sea slug' => [null, []], 'Conch' => [null, []],
        'Abalone' => [null, ['paua']], 'Whelk' => [null, []], 'Hermit crab' => [null, []], 'Mantis shrimp' => [null, []],
        'Horseshoe crab' => [null, []], 'Brittle star' => [null, []], 'Comb jelly' => ['Ctenophora', ['ctenophore']],
        'Portuguese man o\' war' => [null, ['man o war', 'man of war', 'bluebottle']], 'Box jellyfish' => [null, ['sea wasp']],
        'Sea pen' => [null, []], 'Crinoid' => [null, ['feather star', 'sea lily']], 'Limpet' => [null, []], 'Cowrie' => [null, ['cowry']],
        'Sea snail' => [null, []], 'Giant squid' => [null, []], 'Colossal squid' => [null, []], 'Vampire squid' => [null, []],
        'Sea butterfly' => [null, []], 'Salp' => [null, []], 'Copepod' => [null, []], 'Giant isopod' => [null, ['isopod']],
        'Christmas tree worm' => [null, []], 'Bobbit worm' => [null, []], 'Sea spider' => [null, []], 'King crab' => [null, ['red king crab']],
        'Spider crab' => ['Japanese spider crab', ['japanese spider crab']], 'Langoustine' => ['Nephrops norvegicus', ['scampi', 'norway lobster']],
        'Spiny lobster' => [null, ['rock lobster']], 'Blue-ringed octopus' => [null, []], 'Dumbo octopus' => [null, []],
        'Moon jellyfish' => [null, []], 'Lion\'s mane jellyfish' => [null, []], 'Sand dollar' => [null, []], 'Sea angel' => [null, []],
        'Amphipod' => [null, []], 'Giant tube worm' => ['Riftia pachyptila', ['tube worm', 'tubeworm']], 'Yeti crab' => [null, []],
        'Sea squirt' => [null, ['tunicate']], 'Cockle' => ['Cockle (bivalve)', []], 'Periwinkle' => ['Common periwinkle', ['winkle']],
        'Razor clam' => [null, []], 'Geoduck' => [null, []], 'Argonaut' => ['Argonaut (animal)', ['paper nautilus']],
    ];

    /**
     * Non-avian dinosaurs, plus Archaeopteryx. Pterosaurs and marine reptiles aren't dinosaurs.
     *
     * @var array<string, array{0: string|null, 1: list<string>}>
     */
    public const array DINOSAURS = [
        'Tyrannosaurus' => [null, ['t rex', 'trex', 't-rex', 'tyrannosaurus rex']], 'Triceratops' => [null, []],
        'Velociraptor' => [null, ['raptor']], 'Stegosaurus' => [null, []], 'Brachiosaurus' => [null, []], 'Diplodocus' => [null, []],
        'Spinosaurus' => [null, []], 'Ankylosaurus' => [null, []], 'Allosaurus' => [null, []], 'Iguanodon' => [null, []],
        'Parasaurolophus' => [null, []], 'Pachycephalosaurus' => [null, []], 'Apatosaurus' => [null, []], 'Brontosaurus' => [null, []],
        'Carnotaurus' => [null, []], 'Giganotosaurus' => [null, []], 'Gallimimus' => [null, []], 'Deinonychus' => [null, []],
        'Dilophosaurus' => [null, []], 'Compsognathus' => [null, []], 'Argentinosaurus' => [null, []], 'Therizinosaurus' => [null, []],
        'Oviraptor' => [null, []], 'Protoceratops' => [null, []], 'Maiasaura' => [null, []], 'Edmontosaurus' => [null, []],
        'Corythosaurus' => [null, []], 'Microraptor' => [null, []], 'Utahraptor' => [null, []], 'Baryonyx' => [null, []],
        'Suchomimus' => [null, []], 'Styracosaurus' => [null, []], 'Mamenchisaurus' => [null, []], 'Ceratosaurus' => [null, []],
        'Megalosaurus' => [null, []], 'Kentrosaurus' => [null, []], 'Plateosaurus' => [null, []], 'Coelophysis' => [null, []],
        'Herrerasaurus' => [null, []], 'Eoraptor' => [null, []], 'Troodon' => [null, []], 'Albertosaurus' => [null, []],
        'Gorgosaurus' => [null, []], 'Tarbosaurus' => [null, []], 'Yutyrannus' => [null, []], 'Nodosaurus' => [null, []],
        'Euoplocephalus' => [null, []], 'Dreadnoughtus' => [null, []], 'Patagotitan' => [null, []], 'Amargasaurus' => [null, []],
        'Psittacosaurus' => [null, []], 'Hadrosaurus' => [null, []], 'Lambeosaurus' => [null, []], 'Carcharodontosaurus' => [null, []],
        'Acrocanthosaurus' => [null, []], 'Majungasaurus' => [null, []], 'Sinosauropteryx' => [null, []], 'Archaeopteryx' => [null, []],
        'Pentaceratops' => [null, []], 'Centrosaurus' => [null, []], 'Chasmosaurus' => [null, []], 'Torosaurus' => [null, []],
        'Saltasaurus' => [null, []], 'Camarasaurus' => [null, []], 'Supersaurus' => [null, []], 'Ouranosaurus' => [null, []],
        'Shantungosaurus' => [null, []], 'Minmi' => ['Minmi (dinosaur)', []], 'Leaellynasaura' => [null, []],
        'Muttaburrasaurus' => [null, []], 'Stygimoloch' => [null, []], 'Dracorex' => [null, []], 'Sauropelta' => [null, []],
    ];
}
