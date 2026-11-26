<?php 

/**
 * A unique identifier is defined to store the options in the database and reference them from the theme.
 * By default it uses the theme name, in lowercase and without spaces, but this can be changed if needed.
 * If the identifier changes, it'll appear as if the options have been reset.
 */ 

function optionsframework_option_name() {
	// Change this to use your theme slug
	$themename = wp_get_theme();
	$themename = preg_replace("/\W/", "_", strtolower($themename) );
	return $themename;
}

/**
 * Defines an array of options that will be used to generate the settings page and be saved in the database.
 * When creating the 'id' fields, make sure to use all lowercase and no spaces.
 *
 * If you are making your theme translatable, you should replace 'skt-church'
 * with the actual text domain for your theme.  Read more:
 * http://codex.wordpress.org/Function_Reference/load_theme_textdomain
 */

function optionsframework_options() {
	//array of all custom font types.
	$font_types = array( '' => '', 'Arial' => 'Arial',
		'Comic Sans MS' => 'Comic Sans MS',
		'FreeSans' => 'FreeSans',
		'Georgia' => 'Georgia',
		'Lucida Sans Unicode' => 'Lucida Sans Unicode',
		'Palatino Linotype' => 'Palatino Linotype',
		'Symbol' => 'Symbol',
		'Tahoma' => 'Tahoma',
		'Trebuchet MS' => 'Trebuchet MS',
		'Verdana' => 'Verdana',
		'ABeeZee' => 'ABeeZee',
		'Abel' => 'Abel',
		'Abril Fatface' => 'Abril Fatface',
		'Aclonica' => 'Aclonica',
		'Acme' => 'Acme',
		'Actor' => 'Actor',
		'Adamina' => 'Adamina',
		'Advent Pro' => 'Advent Pro',
		'Aguafina Script' => 'Aguafina Script',
		'Akronim' => 'Akronim',
		'Aladin' => 'Aladin',
		'Aldrich' => 'Aldrich',
		'Alegreya' => 'Alegreya',
		'Alegreya SC' => 'Alegreya SC',
		'Alex Brush' => 'Alex Brush',
		'Alfa Slab One' => 'Alfa Slab One',
		'Alice' => 'Alice',
		'Alike' => 'Alike',
		'Alike Angular' => 'Alike Angular',
		'Allan' => 'Allan',
		'Allerta' => 'Allerta',
		'Allerta Stencil' => 'Allerta Stencil',
		'Allura' => 'Allura',
		'Almendra' => 'Almendra',
		'Almendra Display' => 'Almendra Display',
		'Almendra SC' => 'Almendra SC',
		'Amarante' => 'Amarante',
		'Amaranth' => 'Amaranth',
		'Amatic SC' => 'Amatic SC',
		'Amethysta' => 'Amethysta',
		'Anaheim' => 'Anaheim',
		'Andada' => 'Andada',
		'Andika' => 'Andika',
		'Annie Use Your Telescope' => 'Annie Use Your Telescope',
		'Anonymous Pro' => 'Anonymous Pro',
		'Antic' => 'Antic',
		'Antic Didone' => 'Antic Didone',
		'Antic Slab' => 'Antic Slab',
		'Anton' => 'Anton',
		'Arapey' => 'Arapey',
		'Arbutus' => 'Arbutus',
		'Arbutus Slab' => 'Arbutus Slab',
		'Architects Daughter' => 'Architects Daughter',
		'Archivo White' => 'Archivo White',
		'Archivo Narrow' => 'Archivo Narrow',
		'Arimo' => 'Arimo',
		'Arizonia' => 'Arizonia',
		'Armata' => 'Armata',
		'Artifika' => 'Artifika',
		'Arvo' => 'Arvo',
		'Asap' => 'Asap',
		'Asset' => 'Asset',
		'Astloch' => 'Astloch',
		'Asul' => 'Asul',
		'Atomic Age' => 'Atomic Age',
		'Aubrey' => 'Aubrey',
		'Audiowide' => 'Audiowide',
		'Autour One' => 'Autour One',
		'Average' => 'Average',
		'Average Sans' => 'Average Sans',
		'Averia Gruesa Libre' => 'Averia Gruesa Libre',
		'Averia Libre' => 'Averia Libre',
		'Averia Sans Libre' => 'Averia Sans Libre',
		'Averia Serif Libre' => 'Averia Serif Libre',
		'Bad Script' => 'Bad Script',
		'Balthazar' => 'Balthazar',
		'Bangers' => 'Bangers',
		'Basic' => 'Basic',
		'Baumans' => 'Baumans',
		'Belgrano' => 'Belgrano',
		'Belleza' => 'Belleza',
		'BenchNine' => 'BenchNine',
		'Bentham' => 'Bentham',
		'Berkshire Swash' => 'Berkshire Swash',
		'Bevan' => 'Bevan',
		'Bigelow Rules' => 'Bigelow Rules',
		'Bigshot One' => 'Bigshot One',
		'Bilbo' => 'Bilbo',
		'Bilbo Swash Caps' => 'Bilbo Swash Caps',
		'Bitter' => 'Bitter',
		'White Ops One' => 'White Ops One',
		'Bonbon' => 'Bonbon',
		'Boogaloo' => 'Boogaloo',
		'Bowlby One' => 'Bowlby One',
		'Bowlby One SC' => 'Bowlby One SC',
		'Brawler' => 'Brawler',
		'Bree Serif' => 'Bree Serif',
		'Bubblegum Sans' => 'Bubblegum Sans',
		'Bubbler One' => 'Bubbler One',
		'Buda' => 'Buda',
		'Buenard' => 'Buenard',
		'Butcherman' => 'Butcherman',
		'Butcherman Caps' => 'Butcherman Caps',
		'Butterfly Kids' => 'Butterfly Kids',
		'Cabin' => 'Cabin',
		'Cabin Condensed' => 'Cabin Condensed',
		'Cabin Sketch' => 'Cabin Sketch',
		'Cabin' => 'Cabin',
		'Caesar Dressing' => 'Caesar Dressing',
		'Cagliostro' => 'Cagliostro',
		'Calligraffitti' => 'Calligraffitti',
		'Cambo' => 'Cambo',
		'Candal' => 'Candal',
		'Cantarell' => 'Cantarell',
		'Cantata One' => 'Cantata One',
		'Cantora One' => 'Cantora One',
		'Capriola' => 'Capriola',
		'Cardo' => 'Cardo',
		'Carme' => 'Carme',
		'Carrois Gothic' => 'Carrois Gothic',
		'Carrois Gothic SC' => 'Carrois Gothic SC',
		'Carter One' => 'Carter One',
		'Caudex' => 'Caudex',
		'Cedarville Cursive' => 'Cedarville Cursive',
		'Ceviche One' => 'Ceviche One',
		'Changa One' => 'Changa One',
		'Chango' => 'Chango',
		'Chau Philomene One' => 'Chau Philomene One',
		'Chela One' => 'Chela One',
		'Chelsea Market' => 'Chelsea Market',
		'Cherry Cream Soda' => 'Cherry Cream Soda',
		'Cherry Swash' => 'Cherry Swash',
		'Chewy' => 'Chewy',
		'Chicle' => 'Chicle',
		'Chivo' => 'Chivo',
		'Cinzel' => 'Cinzel',
		'Cinzel Decorative' => 'Cinzel Decorative',
		'Clicker Script' => 'Clicker Script',
		'Coda' => 'Coda',
		'Codystar' => 'Codystar',
		'Combo' => 'Combo',
		'Comfortaa' => 'Comfortaa',
		'Coming Soon' => 'Coming Soon',
		'Condiment' => 'Condiment',
		'Contrail One' => 'Contrail One',
		'Convergence' => 'Convergence',
		'Cookie' => 'Cookie',
		'Copse' => 'Copse',
		'Corben' => 'Corben',
		'Courgette' => 'Courgette',
		'Cousine' => 'Cousine',
		'Coustard' => 'Coustard',
		'Covered By Your Grace' => 'Covered By Your Grace',
		'Crafty Girls' => 'Crafty Girls',
		'Creepster' => 'Creepster',
		'Creepster Caps' => 'Creepster Caps',
		'Crete Round' => 'Crete Round',
		'Crimson' => 'Crimson',
		'Croissant One' => 'Croissant One',
		'Crushed' => 'Crushed',
		'Cuprum' => 'Cuprum',
		'Cutive' => 'Cutive',
		'Cutive Mono' => 'Cutive Mono',
		'Damion' => 'Damion',
		'Dancing Script' => 'Dancing Script',
		'Dawning of a New Day' => 'Dawning of a New Day',
		'Days One' => 'Days One',
		'Delius' => 'Delius',
		'Delius Swash Caps' => 'Delius Swash Caps',
		'Delius Unicase' => 'Delius Unicase',
		'Della Respira' => 'Della Respira',
		'Denk One' => 'Denk One',
		'Devonshire' => 'Devonshire',
		'Didact Gothic' => 'Didact Gothic',
		'Diplomata' => 'Diplomata',
		'Diplomata SC' => 'Diplomata SC',
		'Domine' => 'Domine',
		'Donegal One' => 'Donegal One',
		'Doppio One' => 'Doppio One',
		'Dorsa' => 'Dorsa',
		'Dosis' => 'Dosis',
		'Dr Sugiyama' => 'Dr Sugiyama',
		'Droid Sans' => 'Droid Sans',
		'Droid Sans Mono' => 'Droid Sans Mono',
		'Droid Serif' => 'Droid Serif',
		'Duru Sans' => 'Duru Sans',
		'Dynalight' => 'Dynalight',
		'EB Garamond' => 'EB Garamond',
		'Eagle Lake' => 'Eagle Lake',
		'Eater' => 'Eater',
		'Eater Caps' => 'Eater Caps',
		'Economica' => 'Economica',
		'Electrolize' => 'Electrolize',
		'Elsie' => 'Elsie',
		'Elsie Swash Caps' => 'Elsie Swash Caps',
		'Emblema One' => 'Emblema One',
		'Emilys Candy' => 'Emilys Candy',
		'Engagement' => 'Engagement',
		'Englebert' => 'Englebert',
		'Enriqueta' => 'Enriqueta',
		'Erica One' => 'Erica One',
		'Esteban' => 'Esteban',
		'Euphoria Script' => 'Euphoria Script',
		'Ewert' => 'Ewert',
		'Exo' => 'Exo',
		'Expletus Sans' => 'Expletus Sans',
		'Fanwood Text' => 'Fanwood Text',
		'Fascinate' => 'Fascinate',
		'Fascinate Inline' => 'Fascinate Inline',
		'Faster One' => 'Faster One',
		'Federant' => 'Federant',
		'Federo' => 'Federo',
		'Felipa' => 'Felipa',
		'Fenix' => 'Fenix',
		'Finger Paint' => 'Finger Paint',
		'Fjalla One' => 'Fjalla One',
		'Fjord One' => 'Fjord One',
		'Flamenco' => 'Flamenco',
		'Flavors' => 'Flavors',
		'Fondamento' => 'Fondamento',
		'Fontdiner Swanky' => 'Fontdiner Swanky',
		'Forum' => 'Forum',
		'Francois One' => 'Francois One',
		'Freckle Face' => 'Freckle Face',
		'Fredericka the Great' => 'Fredericka the Great',
		'Fredoka One' => 'Fredoka One',
		'Fresca' => 'Fresca',
		'Frijole' => 'Frijole',
		'Fruktur' => 'Fruktur',
		'Fugaz One' => 'Fugaz One',
		'Gafata' => 'Gafata',
		'Galdeano' => 'Galdeano',
		'Galindo' => 'Galindo',
		'Gentium Basic' => 'Gentium Basic',
		'Gentium Book Basic' => 'Gentium Book Basic',
		'Geo' => 'Geo',
		'Geostar' => 'Geostar',
		'Geostar Fill' => 'Geostar Fill',
		'Germania One' => 'Germania One',
		'Gilda Display' => 'Gilda Display',
		'Give You Glory' => 'Give You Glory',
		'Glass Antiqua' => 'Glass Antiqua',
		'Glegoo' => 'Glegoo',
		'Gloria Hallelujah' => 'Gloria Hallelujah',
		'Goblin One' => 'Goblin One',
		'Gochi Hand' => 'Gochi Hand',
		'Gorditas' => 'Gorditas',
		'Goudy Bookletter 1911' => 'Goudy Bookletter 1911',
		'Graduate' => 'Graduate',
		'Grand Hotel' => 'Grand Hotel',
		'Gravitas One' => 'Gravitas One',
		'Great Vibes' => 'Great Vibes',
		'Griffy' => 'Griffy',
		'Gruppo' => 'Gruppo',
		'Gudea' => 'Gudea',
		'Habibi' => 'Habibi',
		'Hammersmith One' => 'Hammersmith One',
		'Hanalei' => 'Hanalei',
		'Hanalei Fill' => 'Hanalei Fill',
		'Handlee' => 'Handlee',
		'Happy Monkey' => 'Happy Monkey',
		'Headland One' => 'Headland One',
		'Henny Penny' => 'Henny Penny',
		'Herr Von Muellerhoff' => 'Herr Von Muellerhoff',
		'Holtwood One SC' => 'Holtwood One SC',
		'Homemade Apple' => 'Homemade Apple',
		'Homenaje' => 'Homenaje',
		'IM Fell' => 'IM Fell',
		'Iceberg' => 'Iceberg',
		'Iceland' => 'Iceland',
		'Imprima' => 'Imprima',
		'Inconsolata' => 'Inconsolata',
		'Inder' => 'Inder',
		'Indie Flower' => 'Indie Flower',
		'Inika' => 'Inika',
		'Irish Growler' => 'Irish Growler',
		'Istok Web' => 'Istok Web',
		'Italiana' => 'Italiana',
		'Italianno' => 'Italianno',
		'Jacques Francois' => 'Jacques Francois',
		'Jacques Francois Shadow' => 'Jacques Francois Shadow',
		'Jim Nightshade' => 'Jim Nightshade',
		'Jockey One' => 'Jockey One',
		'Jolly Lodger' => 'Jolly Lodger',
		'Josefin Sans' => 'Josefin Sans',
		'Josefin Sans' => 'Josefin Sans',
		'Josefin Slab' => 'Josefin Slab',
		'Joti One' => 'Joti One',
		'Judson' => 'Judson',
		'Julee' => 'Julee',
		'Julius Sans One' => 'Julius Sans One',
		'Junge' => 'Junge',
		'Jura' => 'Jura',
		'Just Another Hand' => 'Just Another Hand',
		'Just Me Again Down Here' => 'Just Me Again Down Here',
		'Kameron' => 'Kameron',
		'Karla' => 'Karla',
		'Kaushan Script' => 'Kaushan Script',
		'Kavoon' => 'Kavoon',
		'Keania One' => 'Keania One',
		'Kelly Slab' => 'Kelly Slab',
		'Kenia' => 'Kenia',
		'Kite One' => 'Kite One',
		'Knewave' => 'Knewave',
		'Kotta One' => 'Kotta One',
		'Kranky' => 'Kranky',
		'Kreon' => 'Kreon',
		'Kristi' => 'Kristi',
		'Krona One' => 'Krona One',
		'La Belle Aurore' => 'La Belle Aurore',
		'Lancelot' => 'Lancelot',
		'Lato' => 'Lato',
		'League Script' => 'League Script',
		'Leckerli One' => 'Leckerli One',
		'Ledger' => 'Ledger',
		'Lekton' => 'Lekton',
		'Lemon' => 'Lemon',
		'Libre Baskerville' => 'Libre Baskerville',
		'Life Savers' => 'Life Savers',
		'Lilita One' => 'Lilita One',
		'Limelight' => 'Limelight',
		'Linden Hill' => 'Linden Hill',
		'Lobster' => 'Lobster',
		'Lobster Two' => 'Lobster Two',
		'Londrina Outline' => 'Londrina Outline',
		'Londrina Shadow' => 'Londrina Shadow',
		'Londrina Sketch' => 'Londrina Sketch',
		'Londrina Solid' => 'Londrina Solid',
		'Lora' => 'Lora',
		'Love Ya Like A Sister' => 'Love Ya Like A Sister',
		'Loved by the King' => 'Loved by the King',
		'Lovers Quarrel' => 'Lovers Quarrel',
		'Luckiest Guy' => 'Luckiest Guy',
		'Lusitana' => 'Lusitana',
		'Lustria' => 'Lustria',
		'Macondo' => 'Macondo',
		'Macondo Swash Caps' => 'Macondo Swash Caps',
		'Magra' => 'Magra',
		'Maiden Orange' => 'Maiden Orange',
		'Mako' => 'Mako',
		'Marcellus' => 'Marcellus',
		'Marcellus SC' => 'Marcellus SC',
		'Marck Script' => 'Marck Script',
		'Margarine' => 'Margarine',
		'Marko One' => 'Marko One',
		'Marmelad' => 'Marmelad',
		'Marvel' => 'Marvel',
		'Mate' => 'Mate',
		'Mate SC' => 'Mate SC',
		'Maven Pro' => 'Maven Pro',
		'McLaren' => 'McLaren',
		'Meddon' => 'Meddon',
		'MedievalSharp' => 'MedievalSharp',
		'Medula One' => 'Medula One',
		'Megrim' => 'Megrim',
		'Meie Script' => 'Meie Script',
		'Merienda' => 'Merienda',
		'Merienda One' => 'Merienda One',
		'Merriweather' => 'Merriweather',
		'Metal Mania' => 'Metal Mania',
		'Metamorphous' => 'Metamorphous',
		'Metrophobic' => 'Metrophobic',
		'Michroma' => 'Michroma',
		'Milonga' => 'Milonga',
		'Miltonian' => 'Miltonian',
		'Miltonian Tattoo' => 'Miltonian Tattoo',
		'Miniver' => 'Miniver',
		'Miss Fajardose' => 'Miss Fajardose',
		'Miss Saint Delafield' => 'Miss Saint Delafield',
		'Modern Antiqua' => 'Modern Antiqua',
		'Molengo' => 'Molengo',
		'Molle' => 'Molle',
		'Monda' => 'Monda',
		'Monofett' => 'Monofett',
		'Monoton' => 'Monoton',
		'Monsieur La Doulaise' => 'Monsieur La Doulaise',
		'Montaga' => 'Montaga',
		'Montez' => 'Montez',
		'Montserrat' => 'Montserrat',
		'Montserrat Alternates' => 'Montserrat Alternates',
		'Montserrat Subrayada' => 'Montserrat Subrayada',
		'Mountains of Christmas' => 'Mountains of Christmas',
		'Mouse Memoirs' => 'Mouse Memoirs',
		'Mr Bedford' => 'Mr Bedford',
		'Mr Bedfort' => 'Mr Bedfort',
		'Mr Dafoe' => 'Mr Dafoe',
		'Mr De Haviland' => 'Mr De Haviland',
		'Mrs Saint Delafield' => 'Mrs Saint Delafield',
		'Mrs Sheppards' => 'Mrs Sheppards',
		'Muli' => 'Muli',
		'Mystery Quest' => 'Mystery Quest',
		'Neucha' => 'Neucha',
		'Neuton' => 'Neuton',
		'New Rocker' => 'New Rocker',
		'News Cycle' => 'News Cycle',
		'Niconne' => 'Niconne',
		'Nixie One' => 'Nixie One',
		'Nobile' => 'Nobile',
		'Norican' => 'Norican',
		'Nosifer' => 'Nosifer',
		'Nosifer Caps' => 'Nosifer Caps',
		'Noticia Text' => 'Noticia Text',
		'Nova Round' => 'Nova Round',
		'Numans' => 'Numans',
		'Nunito' => 'Nunito',
		'Offside' => 'Offside',
		'Oldenburg' => 'Oldenburg',
		'Oleo Script' => 'Oleo Script',
		'Oleo Script Swash Caps' => 'Oleo Script Swash Caps',
		'Open Sans' => 'Open Sans',
		'Open Sans Condensed' => 'Open Sans Condensed',
		'Oranienbaum' => 'Oranienbaum',
		'Orbitron' => 'Orbitron',
		'Oregano' => 'Oregano',
		'Orienta' => 'Orienta',
		'Original Surfer' => 'Original Surfer',
		'Oswald' => 'Oswald',
		'Over the Rainbow' => 'Over the Rainbow',
		'Overlock' => 'Overlock',
		'Overlock SC' => 'Overlock SC',
		'Ovo' => 'Ovo',
		'Oxygen' => 'Oxygen',
		'Oxygen Mono' => 'Oxygen Mono',
		'PT Mono' => 'PT Mono',
		'PT Sans' => 'PT Sans',
		'PT Sans Narrow' => 'PT Sans Narrow',
		'PT Serif' => 'PT Serif',
		'PT Serif Caption' => 'PT Serif Caption',
		'Pacifico' => 'Pacifico',
		'Paprika' => 'Paprika',
		'Parisienne' => 'Parisienne',
		'Passero One' => 'Passero One',
		'Passion One' => 'Passion One',
		'Patrick Hand' => 'Patrick Hand',
		'Patua One' => 'Patua One',
		'Paytone One' => 'Paytone One',
		'Peralta' => 'Peralta',
		'Permanent Marker' => 'Permanent Marker',
		'Petit Formal Script' => 'Petit Formal Script',
		'Petrona' => 'Petrona',
		'Philosopher' => 'Philosopher',
		'Piedra' => 'Piedra',
		'Pinyon Script' => 'Pinyon Script',
		'Pirata One' => 'Pirata One',
		'Plaster' => 'Plaster',
		'Play' => 'Play',
		'Playball' => 'Playball',
		'Playfair Display' => 'Playfair Display',
		'Playfair Display SC' => 'Playfair Display SC',
		'Podkova' => 'Podkova',
		'Poiret One' => 'Poiret One',
		'Poller One' => 'Poller One',
		'Poly' => 'Poly',
		'Pompiere' => 'Pompiere',
		'Pontano Sans' => 'Pontano Sans',
		'Port Lligat Sans' => 'Port Lligat Sans',
		'Port Lligat Slab' => 'Port Lligat Slab',
		'Prata' => 'Prata',
		'Press Start 2P' => 'Press Start 2P',
		'Princess Sofia' => 'Princess Sofia',
		'Prociono' => 'Prociono',
		'Prosto One' => 'Prosto One',
		'Puritan' => 'Puritan',
		'Purple Purse' => 'Purple Purse',
		'Quando' => 'Quando',
		'Quantico' => 'Quantico',
		'Quattrocento' => 'Quattrocento',
		'Quattrocento Sans' => 'Quattrocento Sans',
		'Questrial' => 'Questrial',
		'Quicksand' => 'Quicksand',
		'Quintessential' => 'Quintessential',
		'Qwigley' => 'Qwigley',
		'Racing Sans One' => 'Racing Sans One',
		'Radley' => 'Radley',
		'Raleway Dots' => 'Raleway Dots',
		'Raleway' => 'Raleway',
		'Rambla' => 'Rambla',
		'Rammetto One' => 'Rammetto One',
		'Ranchers' => 'Ranchers',
		'Rancho' => 'Rancho',
		'Rationale' => 'Rationale',
		'Redressed' => 'Redressed',
		'Reenie Beanie' => 'Reenie Beanie',
		'Revalia' => 'Revalia',
		'Ribeye' => 'Ribeye',
		'Ribeye Marrow' => 'Ribeye Marrow',
		'Righteous' => 'Righteous',
		'Risque' => 'Risque',
		'Roboto' => 'Roboto',
		'Roboto Condensed' => 'Roboto Condensed',
		'Roboto Condensed Light' => 'Roboto Condensed Light',
		'Rochester' => 'Rochester',
		'Rock Salt' => 'Rock Salt',
		'Rokkitt' => 'Rokkitt',
		'Romanesco' => 'Romanesco',
		'Ropa Sans' => 'Ropa Sans',
		'Rosario' => 'Rosario',
		'Rosarivo' => 'Rosarivo',
		'Rouge Script' => 'Rouge Script',
		'Ruda' => 'Ruda',
		'Rufina' => 'Rufina',
		'Ruge Boogie' => 'Ruge Boogie',
		'Ruluko' => 'Ruluko',
		'Rum Raisin' => 'Rum Raisin',
		'Ruslan Display' => 'Ruslan Display',
		'Russo One' => 'Russo One',
		'Ruthie' => 'Ruthie',
		'Rye' => 'Rye',
		'Sacramento' => 'Sacramento',
		'Sail' => 'Sail',
		'Salsa' => 'Salsa',
		'Sanchez' => 'Sanchez',
		'Sancreek' => 'Sancreek',
		'Sansita One' => 'Sansita One',
		'Sarina' => 'Sarina',
		'Satisfy' => 'Satisfy',
		'Scada' => 'Scada',
		'Schoolbell' => 'Schoolbell',
		'Seaweed Script' => 'Seaweed Script',
		'Sevillana' => 'Sevillana',
		'Seymour One' => 'Seymour One',
		'Shadows Into Light' => 'Shadows Into Light',
		'Shadows Into Light Two' => 'Shadows Into Light Two',
		'Shanti' => 'Shanti',
		'Share' => 'Share',
		'Share Tech' => 'Share Tech',
		'Share Tech Mono' => 'Share Tech Mono',
		'Shojumaru' => 'Shojumaru',
		'Short Stack' => 'Short Stack',
		'Sigmar One' => 'Sigmar One',
		'Signika' => 'Signika',
		'Signika Negative' => 'Signika Negative',
		'Simonetta' => 'Simonetta',
		'Sirin Stencil' => 'Sirin Stencil',
		'Six Caps' => 'Six Caps',
		'Skranji' => 'Skranji',
		'Slackey' => 'Slackey',
		'Smokum' => 'Smokum',
		'Smythe' => 'Smythe',
		'Sniglet' => 'Sniglet',
		'Snippet' => 'Snippet',
		'Snowburst One' => 'Snowburst One',
		'Sofadi One' => 'Sofadi One',
		'Sofia' => 'Sofia',
		'Sonsie One' => 'Sonsie One',
		'Sorts Mill Goudy' => 'Sorts Mill Goudy',
		'Sorts Mill Goudy' => 'Sorts Mill Goudy',
		'Source Code Pro' => 'Source Code Pro',
		'Source Sans Pro' => 'Source Sans Pro',
		'Special I am one' => 'Special I am one',
		'Spicy Rice' => 'Spicy Rice',
		'Spinnaker' => 'Spinnaker',
		'Spirax' => 'Spirax',
		'Squada One' => 'Squada One',
		'Stalemate' => 'Stalemate',
		'Stalinist One' => 'Stalinist One',
		'Stardos Stencil' => 'Stardos Stencil',
		'Stint Ultra Condensed' => 'Stint Ultra Condensed',
		'Stint Ultra Expanded' => 'Stint Ultra Expanded',
		'Stoke' => 'Stoke',
		'Stoke' => 'Stoke',
		'Strait' => 'Strait',
		'Sue Ellen Francisco' => 'Sue Ellen Francisco',
		'Sunshiney' => 'Sunshiney',
		'Supermercado One' => 'Supermercado One',
		'Swanky and Moo Moo' => 'Swanky and Moo Moo',
		'Syncopate' => 'Syncopate',
		'Tangerine' => 'Tangerine',
		'Telex' => 'Telex',
		'Tenor Sans' => 'Tenor Sans',
		'Terminal Dosis' => 'Terminal Dosis',
		'Terminal Dosis Light' => 'Terminal Dosis Light',
		'Text Me One' => 'Text Me One',
		'The Girl Next Door' => 'The Girl Next Door',
		'Tienne' => 'Tienne',
		'Tinos' => 'Tinos',
		'Titan One' => 'Titan One',
		'Titillium Web' => 'Titillium Web',
		'Trade Winds' => 'Trade Winds',
		'Trocchi' => 'Trocchi',
		'Trochut' => 'Trochut',
		'Trykker' => 'Trykker',
		'Tulpen One' => 'Tulpen One',
		'Ubuntu' => 'Ubuntu',
		'Ubuntu Condensed' => 'Ubuntu Condensed',
		'Ubuntu Mono' => 'Ubuntu Mono',
		'Ultra' => 'Ultra',
		'Uncial Antiqua' => 'Uncial Antiqua',
		'Underdog' => 'Underdog',
		'Unica One' => 'Unica One',
		'UnifrakturCook' => 'UnifrakturCook',
		'UnifrakturMaguntia' => 'UnifrakturMaguntia',
		'Unkempt' => 'Unkempt',
		'Unlock' => 'Unlock',
		'Unna' => 'Unna',
		'VT323' => 'VT323',
		'Vampiro One' => 'Vampiro One',
		'Varela' => 'Varela',
		'Varela Round' => 'Varela Round',
		'Vast Shadow' => 'Vast Shadow',
		'Vibur' => 'Vibur',
		'Vidaloka' => 'Vidaloka',
		'Viga' => 'Viga',
		'Voces' => 'Voces',
		'Volkhov' => 'Volkhov',
		'Vollkorn' => 'Vollkorn',
		'Voltaire' => 'Voltaire',
		'Waiting for the Sunrise' => 'Waiting for the Sunrise',
		'Wallpoet' => 'Wallpoet',
		'Walter Turncoat' => 'Walter Turncoat',
		'Warnes' => 'Warnes',
		'Wellfleet' => 'Wellfleet',
		'Wendy One' => 'Wendy One',
		'Wire One' => 'Wire One',
		'Yanone Kaffeesatz' => 'Yanone Kaffeesatz',
		'Yellowtail' => 'Yellowtail',
		'Yeseva One' => 'Yeseva One',
		'Yesteryear' => 'Yesteryear',
		'Zeyada' => 'Zeyada'
	);

	//array of all font sizes.
	$font_sizes = array( 
		'10px' => '10px',
		'11px' => '11px',
	);
	for($n=12;$n<=100;$n+=1){
		$font_sizes[$n.'px'] = $n.'px';
	}

	// array of section content.
	$section_text = array(
		1 => array(
			'section_title'		=> '',
			'menutitle'			=> 'videopart',
			'bgcolor' 			=> '',
			'bgimage'			=> '',
			'class'				=> 'sermons-section',
			'content'			=> '[recent-sermons show="1"]',
		),
		
		2 => array(
			'section_title'	=> '',
			'menutitle'		=> 'welcome',
			'bgcolor' 		=> '#ffffff',
			'bgimage'		=> '',
			'class'			=> 'welcome-wrap',
			'content'		=> '[column_content type="colmnleft"]
			<h1>Welcome to <span>Jesus Church</span></h1>Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Quisque sodales laoreet ligula. Sed non leo congue, lacinia metus at, condimentum massa. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Donec ac erat diam. 

Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Maecenas odio est, facilisis eget tristique bibendum, viverra ut odio. Morbi a porttitor justo. Morbi nulla massa, vehicula nec ornare ut, dapibus at tortor. Integer eleifend rhoncus malesuada.

Suspendisse potenti. Integer eu gravida velit, sit amet congue metus. Donec id facilisis nisi, ac commodo nibh. Phasellus blandit, orci et bibendum pretium, est mi ultricies dui, placerat scelerisque nunc tortor ac diam. Donec ornare dolor vel nisi sollicitudin viverra. Nulla massa neque, semper sed justo et, laoreet dapibus diam. Vivamus porttitor quam odio, at aliquam orci luctus auctor. Maecenas et consequat diam. [/column_content][column_content type="colmnright"]
<h3>Latest <span>Sermons</span></h3>[latest-sermons show="3"][/column_content][clear]',
		),

		3 => array(
			'section_title'	=> '',
			'menutitle'		=> 'pastor-ministries',
			'bgcolor' 		=> '',
			'bgimage'		=> '',
			'class'			=> 'pm-wrap',
			'content'		=> '[column_content type="one_half"]
			<h3>Our <span>Pastors</span></h3>[area class="pmbox"][our-pastors show="2"][/area][/column_content]

[column_content type="one_half_last"]
<h3>Our <span>Ministries</span></h3>
[area class="pmbox"][our-ministries show="2"][/area][/column_content][clear]',
		),
		
		4 => array(
			'section_title'	=> '',
			'menutitle'		=> 'newsletter',
			'bgcolor' 		=> '#ffffff',
			'bgimage'		=> '',
			'class'			=> 'newsletter-wrap',
			'content'		=> '[newsletter title="Sign Up Our" highlight="Newsletter"]Stay updated with latest news from SKT Church[/newsletter]',
		),
		
		5 => array(
			'section_title'	=> 'Upcoming Events',
			'menutitle'		=> 'upcoming-events',
			'bgcolor' 		=> '',
			'bgimage'		=> get_template_directory_uri()."/images/event-bg.jpg",
			'class'			=> 'event-wrap',
			'content'		=> '[event_table]
[event_table_row date="08" monthyear="Jan 2014" title="Lorem Suspendi braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Dummy title braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Suspendi braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Test Data braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[/event_table]',
		),	
		
		6 => array(
			'section_title'	=> 'Latest News',
			'menutitle'		=> 'news',
			'bgcolor' 		=> '#ffffff',
			'bgimage'		=> '',
			'class'			=> 'latest-news',
			'content'		=> '[latest-news show="4"][readmore-link button="view all news" links="#"]',
		),	
		
		7 => array(
			'section_title'	=> 'Success Stories',
			'menutitle'		=> 'testimonials',
			'bgcolor' 		=> '',
			'bgimage'		=> get_template_directory_uri()."/images/testimonial_bg.jpg",
			'class'			=> 'testimonials',
			'content'		=> '[success-story]',
		
		),	
				
		8 => array(
			'section_title'	=> 'Photo Gallery',
			'menutitle'		=> 'ourgallery',
			'bgcolor' 		=> '#ffffff',
			'bgimage'		=> '',
			'class'			=> 'our-projects',
			'content'		=> '[photogallery filter="false"] [blankspace height="50"][readmore-link button="View All Gallery" links="#"]'
		),			

	);

	$options = array();

	//Basic Settings
	$options[] = array(
		'name' => __('Basic Settings', 'skt-church'),
		'type' => 'heading');

	$options[] = array(
		'name' => __('Logo', 'skt-church'),
		'desc' => __('Upload your main logo here', 'skt-church'),
		'id' => 'logo',
		'class' => '',
		'std'	=> get_template_directory_uri()."/images/logo.png",
		'type' => 'upload');

	$options[] = array(
		'name' => __('Favicon', 'skt-church'),
		'desc' => __('Upload favicon for website', 'skt-church'),
		'id' => 'favicon',
		'class' => '',
		'std'	=> get_template_directory_uri()."/images/favicon.ico",
		'type' => 'upload');

	$options[] = array(
		'name' => __('Custom CSS', 'skt-church'),
		'desc' => __('Some Custom Styling for your site. Place any css codes here instead of the style.css file.', 'skt-church'),
		'id' => 'style2',
		'std' => '',
		'type' => 'textarea');
		
	$options[] = array(
		'name' => __('Sticky Header', 'skt-church'),
		'desc' => __('Uncheck this to enable sticky header on scroll', 'skt-church'),
		'id' => 'headstick',
		'std' => 'checked',
		'type' => 'checkbox');
		
	// font family start 
		
	$options[] = array(
		'name' => __('Font Faces', 'skt-church'),
		'desc' => __('Select font for the body text', 'skt-church'),
		'id' => 'bodyfontface',
		'type' => 'select',
		'std' => 'Arimo',
		'options' => $font_types );
		
	$options[] = array(
		'desc' => __('Select font for the textual logo', 'skt-church'),
		'id' => 'logofontface',
		'type' => 'select',
		'std' => 'Roboto Condensed',
		'options' => $font_types );
		
	$options[] = array(
		'desc' => __('Select font for the navigation text', 'skt-church'),
		'id' => 'navfontface',
		'type' => 'select',
		'std' => 'Roboto Condensed',
		'options' => $font_types );
		
	$options[] = array(
		'desc' => __('Select font for heading text. eg: H1, H2, H3, H4, H5, H6', 'skt-church'),
		'id' => 'headfontface',
		'type' => 'select',
		'std' => 'Roboto Condensed',
		'options' => $font_types );
		
	// font sizes start	
	$options[] = array(
		'name' => __('Font Sizes', 'skt-church'),
		'desc' => __('Select font size for body text', 'skt-church'),
		'id' => 'bodyfontsize',
		'type' => 'select',
		'std' => '13px',
		'options' => $font_sizes );
		
	$options[] = array(
		'desc' => __('Select font size for textual logo', 'skt-church'),
		'id' => 'logofontsize',
		'type' => 'select',
		'std' => '36px',
		'options' => $font_sizes );
		
	$options[] = array(
		'desc' => __('Select font size for navigation', 'skt-church'),
		'id' => 'navfontsize',
		'type' => 'select',
		'std' => '14px',
		'options' => $font_sizes );	
		
	$options[] = array(
		'desc' => __('Select font size for section title', 'skt-church'),
		'id' => 'sectitlesize',
		'type' => 'select',
		'std' => '30px',
		'options' => $font_sizes );
	
		
	$options[] = array(
		'desc' => __('Select font size for footer title', 'skt-church'),
		'id' => 'ftfontsize',
		'type' => 'select',
		'std' => '22px',
		'options' => $font_sizes );		

	// font colors start

	$options[] = array(
		'name' => __('Font Colors', 'skt-church'),
		'desc' => __('Select font color for the body text', 'skt-church'),
		'id' => 'bodyfontcolor',
		'std' => '#5c5c5c',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select font color for textual logo', 'skt-church'),
		'id' => 'logofontcolor',
		'std' => '#ffffff',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select font color for section title', 'skt-church'),
		'id' => 'sectitlecolor',
		'std' => '#381305',
		'type' => 'color');			
	

	$options[] = array(
		'desc' => __('Select font color for navigation', 'skt-church'),
		'id' => 'navfontcolor',
		'std' => '#ffffff',
		'type' => 'color');

	$options[] = array(
		'desc' => __('Select font color for navigation hover', 'skt-church'),
		'id' => 'navhovercolor',
		'std' => '#ffffff',
		'type' => 'color');
	
		
	$options[] = array(
		'desc' => __('Select font color for widget title', 'skt-church'),
		'id' => 'wdgttitleccolor',
		'std' => '#2c2c2c',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select font color for heading title span', 'skt-church'),
		'id' => 'headingspancolor',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for footer title', 'skt-church'),
		'id' => 'foottitlecolor',
		'std' => '#fdfdf1',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select font color for footer', 'skt-church'),
		'id' => 'footdesccolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for footer menu ', 'skt-church'),
		'id' => 'footermenucolor',
		'std' => '#ffffff',
		'type' => 'color');		
		
	$options[] = array(
		'desc' => __('Select hover/active font color for footer menu ', 'skt-church'),
		'id' => 'footermenucurrent',
		'std' => '#dd5145',
		'type' => 'color');			
		
	$options[] = array(
		'desc' => __('Select font color for footer left text (copyright)', 'skt-church'),
		'id' => 'copycolor',
		'std' => '#ffffff',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select font color for footer right text (design by)', 'skt-church'),
		'id' => 'designcolor',
		'std' => '#ffffff',
		'type' => 'color');

	$options[] = array(
		'desc' => __('Select font color for links / anchor tags', 'skt-church'),
		'id' => 'linkcolor',
		'std' => '#dd5145',
		'type' => 'color');

	$options[] = array(
		'desc' => __('Select font color for links / anchor tags on hover', 'skt-church'),
		'id' => 'linkhovercolor',
		'std' => '#a2a2a2',
		'type' => 'color');		
		
	$options[] = array(
		'desc' => __('Select font color button', 'skt-church'),
		'id' => 'btntxtcolor',
		'std' => '#ffffff',
		'type' => 'color');

	$options[] = array(
		'desc' => __('Select font color button on hover', 'skt-church'),
		'id' => 'btntxthvcolor',
		'std' => '#ffffff',
		'type' => 'color');			
		
	$options[] = array(
		'desc' => __('Select font color for sidebar li a', 'skt-church'),
		'id' => 'sidebarfontcolor',
		'std' => '#3b3b3b',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font hover color for sidebar li a', 'skt-church'),
		'id' => 'sidebarfonthvcolor',
		'std' => '#d14d42',
		'type' => 'color');			
			
	$options[] = array(
		'desc' => __('Select font color for success story title', 'skt-church'),
		'id' => 'tmn_titlefontcolor',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for footer links', 'skt-church'),
		'id' => 'copylinks',
		'std' => '#000000',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for social icons', 'skt-church'),
		'id' => 'socialfontcolor',
		'std' => '#ffffff',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select border hover color for social icons', 'skt-church'),
		'id' => 'socialfonthvcolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select title color for footer posts', 'skt-church'),
		'id' => 'footerpoststitle',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select title hover color for footer posts', 'skt-church'),
		'id' => 'footerpoststitlehv',
		'std' => '#d14d42',
		'type' => 'color');			
		
	$options[] = array(
		'desc' => __('Select font color for our team title', 'skt-church'),
		'id' => 'teamtitlecolor',
		'std' => '#323232',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font hover color for our team title', 'skt-church'),
		'id' => 'teamtitlehovercolor',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select color for our team social icon', 'skt-church'),
		'id' => 'teamsicolor',
		'std' => '#cccccc',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for header info(if have info)', 'skt-church'),
		'id' => 'headinfo',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font color for gray color ( pastor position, news date, sermon date)', 'skt-church'),
		'id' => 'pastor_position',
		'std' => '#989897',
		'type' => 'color');								
	
	// Background start		
	$options[] = array(	
		'name' => __('Background Colors', 'skt-church'),	
		'desc' => __('Select background color for header', 'skt-church'),
		'id' => 'headerbg',
		'std' => '#000000',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select background color opacity for header', 'skt-church'),
		'id' => 'headerbgopacity',
		'std' => '0.3',
		'type' => 'select',
		'options'	=> array('1'=>1, '0.9'=>0.9,'0.8'=>0.8,'0.7'=>0.7,'0.6'=>0.6,'0.5'=>0.5,'0.4'=>0.4,'0.3'=>0.3,'0.2'=>0.2,));
		
		
	$options[] = array(
		'desc' => __('Select hover/ active background color for navigation', 'skt-church'),
		'id' => 'navbgcolor',
		'std' => '#dd5145',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select background color for button', 'skt-church'),
		'id' => 'btncolor',
		'std' => '#171717',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select hover background color for button', 'skt-church'),
		'id' => 'btnhvcolor',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select background color for footer', 'skt-church'),
		'id' => 'footerbgcolor',
		'std' => '#171717',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select background color for copyright section', 'skt-church'),
		'id' => 'copybgcolor',
		'std' => '#d14d42',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select background color for gallery hover', 'skt-church'),
		'id' => 'galhvcolor',
		'std' => '#dd5145',
		'type' => 'color');
		
			
	$options[] = array(					
		'desc' => __('Select background color for our pastor and our ministries', 'skt-church'),
		'id' => 'pmbgcolor',
		'std' => '#f9f9f9',
		'type' => 'color');		
		
	$options[] = array(			
		'desc' => __('Select image background color for our pastor and our ministries', 'skt-church'),
		'id' => 'pmimgbg',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select background color for latest news', 'skt-church'),
		'id' => 'newsbx_bgcolor',
		'std' => '#f9f9f9',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select background color for social icons', 'skt-church'),
		'id' => 'socialbgcolor',
		'std' => '#2f2e2e',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select border hover color for social icons', 'skt-church'),
		'id' => 'socialbghvcolor',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select background hover color for our team social icons', 'skt-church'),
		'id' => 'teamsocialbghover',
		'std' => '#f3f3f3',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select background color for sidebar widget', 'skt-church'),
		'id' => 'sidebarbgcolor',
		'std' => '#f9f9f9',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select background color for latest sermon  below the slider', 'skt-church'),
		'id' => 'lstsermonbgcolor',
		'std' => '#f8f8f8',
		'type' => 'color');						
		
		
	// First Section
	$options[] = array(	
		'name' => __('First Section Below the slider', 'skt-church'),	
		'desc' => __('Select border color for gray box', 'skt-church'),
		'id' => 'bxborder',
		'std' => '#f0f0f0',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select background color for custom  video links', 'skt-church'),
		'id' => 'linkbgcolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select font color for custom  video links', 'skt-church'),
		'id' => 'linkfontcolor',
		'std' => '#d4d4d4',
		'type' => 'color');		
		
	$options[] = array(		
		'desc' => __('Select border color for custom  video links', 'skt-church'),
		'id' => 'linkbordercolor',
		'std' => '#cfcfcf',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select background hover color for custom  video links', 'skt-church'),
		'id' => 'linkbghovercolor',
		'std' => '#dd5145',
		'type' => 'color');
		
	$options[] = array(		
		'desc' => __('Select font hover color for custom  video links', 'skt-church'),
		'id' => 'linkfonthovercolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select border hover color for custom  video links', 'skt-church'),
		'id' => 'linkborderhovercolor',
		'std' => '#dd5145',
		'type' => 'color');	
		
		
	// Border colors
	$options[] = array(	
		'name' => __('Border Colors', 'skt-church'),	
		'desc' => __('Select image border color for latest sermons', 'skt-church'),
		'id' => 'imgborder',
		'std' => '#ececec',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select image border color for our pastor and our ministries', 'skt-church'),
		'id' => 'pmimgborder',
		'std' => '#eeeded',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select image border color for success story', 'skt-church'),
		'id' => 'tmnimgborder',
		'std' => '#ffffff',
		'type' => 'color');
		
	$options[] = array(			
		'desc' => __('Select border color for footer posts', 'skt-church'),
		'id' => 'footerpostborder',
		'std' => '#2f2e2e',
		'type' => 'color');		
		
	$options[] = array(			
		'desc' => __('Select image border color for our team', 'skt-church'),
		'id' => 'teamimgborder',
		'std' => '#e1e1e1',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for our team social icon', 'skt-church'),
		'id' => 'teamsiconborder',
		'std' => '#f3f3f3',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for iframe', 'skt-church'),
		'id' => 'iframeborder',
		'std' => '#e5e5e4',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for sidebar li a', 'skt-church'),
		'id' => 'sidebarliaborder',
		'std' => '#d0cfcf',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for latest sermon image below the slider', 'skt-church'),
		'id' => 'sermonimgbdr',
		'std' => '#ecebeb',
		'type' => 'color');			
		
		
	$options[] = array(	
		'name' => __('Newsletter Sign up Form', 'skt-church'),		
		'desc' => __('Select background color for newsletter sign up form', 'skt-church'),
		'id' => 'newsl_form_bg',
		'std' => '#d14d42',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for newsletter sign up form', 'skt-church'),
		'id' => 'newsl_form_border',
		'std' => '#ae362c',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select font color for newsletter sign up form title', 'skt-church'),
		'id' => 'newsl_form_title',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select font color for newsletter sign up form paragraph', 'skt-church'),
		'id' => 'newsl_form_para',
		'std' => '#000000',
		'type' => 'color');			
		
	$options[] = array(			
		'desc' => __('Select background color for newsletter sign up form input field', 'skt-church'),
		'id' => 'newsl_form_input',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select border color for newsletter sign up form input field', 'skt-church'),
		'id' => 'newsl_form_inputborder',
		'std' => '#b95c54',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select font color for newsletter sign up form input field', 'skt-church'),
		'id' => 'newsl_form_inputfontc',
		'std' => '#a9a8a8',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select background color for newsletter sign up form submit button', 'skt-church'),
		'id' => 'newsl_form_submitbgc',
		'std' => '#171717',
		'type' => 'color');	
		
	$options[] = array(			
		'desc' => __('Select font color for newsletter sign up form submit button', 'skt-church'),
		'id' => 'newsl_form_submitfc',
		'std' => '#ffffff',
		'type' => 'color');	
		
		
	$options[] = array(	
		'name' => __('Event Time table', 'skt-church'),		
		'desc' => __('Select background color for event list', 'skt-church'),
		'id' => 'event_bgcolor',
		'std' => '#1a1a1a',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select background color opacity for event list', 'skt-church'),
		'id' => 'event_bg_opacity',
		'std' => '0.7',
		'type' => 'select',
		'options'	=> array('1'=>1, '0.9'=>0.9,'0.8'=>0.8,'0.7'=>0.7,'0.6'=>0.6,'0.5'=>0.5,'0.4'=>0.4,'0.3'=>0.3,'0.2'=>0.2,));	
		
	$options[] = array(					
		'desc' => __('Select font color for event list', 'skt-church'),
		'id' => 'event_fontcolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(					
		'desc' => __('Select background hover color for event list', 'skt-church'),
		'id' => 'event_bghover',
		'std' => '#dd5145',
		'type' => 'color');	
		
	$options[] = array(					
		'desc' => __('Select background hover color for event list read more button', 'skt-church'),
		'id' => 'event_readmore',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(					
		'desc' => __('Select font hover color for event list read more button', 'skt-church'),
		'id' => 'event_readmorehfc',
		'std' => '#dd5145',
		'type' => 'color');	
		
	$options[] = array(					
		'desc' => __('Select border color for event list', 'skt-church'),
		'id' => 'event_bc',
		'std' => '#6f6f6f',
		'type' => 'color');														
		
		
	// Slider Caption colors
	$options[] = array(	
		'name' => __('Slider Caption Colors', 'skt-church'),	
		'desc' => __('Select font color for slider title', 'skt-church'),
		'id' => 'slidetitlecolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(		
		'desc' => __('Select font color for slider description', 'skt-church'),
		'id' => 'slidedesccolor',
		'std' => '#ffffff',
		'type' => 'color');	
		
	$options[] = array(
		'desc' => __('Select font size for slider title', 'skt-church'),
		'id' => 'slidetitlefontsize',
		'type' => 'select',
		'std' => '60px',
		'options' => $font_sizes );
		
	$options[] = array(
		'desc' => __('Select font size for slider description', 'skt-church'),
		'id' => 'slidedescfontsize',
		'type' => 'select',
		'std' => '14px',
		'options' => $font_sizes );
		
	// Slider controls colors
	$options[] = array(
		'name' => __('Slider controls Colors', 'skt-church'),
		'desc' => __('Select background color for slider navigation', 'skt-church'),
		'id' => 'sldnavbg',
		'std' => '#170f09',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select background color for slider pager', 'skt-church'),
		'id' => 'sldpagebg',
		'std' => '#ffffff',
		'type' => 'color');
		
	$options[] = array(
		'desc' => __('Select background color for slider pager active', 'skt-church'),
		'id' => 'sldpagehvbg',
		'std' => '#dd5145',
		'type' => 'color');
		
	$options[] = array(
		'name' => __('Footer List Icon', 'skt-church'),
		'desc' => __('Upload list icon image for footer', 'skt-church'),
		'id' => 'flisticon',
		'class' => '',
		'std'	=> get_template_directory_uri()."/images/list-arrow.png",
		'type' => 'upload');	

	//Layout Settings
	$options[] = array(
		'name' => __('Sections', 'skt-church'),
		'type' => 'heading');

	$options[] = array(
		'name' => __('Number of Sections', 'skt-church'),
		'desc' => __('Select number of sections', 'skt-church'),
		'id' => 'numsection',
		'type' => 'select',
		'std' => '8',
		'options' => array_combine(range(1,30), range(1,30)) );

	$numsecs = of_get_option( 'numsection', 8 );

	for( $n=1; $n<=$numsecs; $n++){
		$options[] = array(
			'desc' => __("<h3>Section ".$n."</h3>", 'skt-church'),
			'class' => 'toggle_title',
			'type' => 'info');	
	
		$options[] = array(
			'name' => __('Section Title', 'skt-church'),
			'id' => 'sectiontitle'.$n,
			'std' => ( ( isset($section_text[$n]['section_title']) ) ? $section_text[$n]['section_title'] : '' ),
			'type' => 'text');

		$options[] = array(
			'name' => __('Section ID', 'skt-church'),
			'desc'	=> __('Enter your section ID here. SECTION ID MUST BE IN SMALL LETTERS ONLY AND DO NOT ADD SPACE OR SYMBOL.'),
			'id' => 'menutitle'.$n,
			'std' => ( ( isset($section_text[$n]['menutitle']) ) ? $section_text[$n]['menutitle'] : '' ),
			'type' => 'text');

		$options[] = array(
			'name' => __('Section Background Color', 'skt-church'),
			'desc' => __('Select background color for section', 'skt-church'),
			'id' => 'sectionbgcolor'.$n,
			'std' => ( ( isset($section_text[$n]['bgcolor']) ) ? $section_text[$n]['bgcolor'] : '' ),
			'type' => 'color');
			
		$options[] = array(
			'name' => __('Background Image', 'skt-church'),
			'id' => 'sectionbgimage'.$n,
			'class' => '',
			'std' => ( ( isset($section_text[$n]['bgimage']) ) ? $section_text[$n]['bgimage'] : '' ),
			'type' => 'upload');

		$options[] = array(
			'name' => __('Section CSS Class', 'skt-church'),
			'desc' => __('Set class for this section.', 'skt-church'),
			'id' => 'sectionclass'.$n,
			'std' => ( ( isset($section_text[$n]['class']) ) ? $section_text[$n]['class'] : '' ),
			'type' => 'text');
			
		$options[] = array(
			'name'	=> __('Hide Section', 'skt-church'),
			'desc'	=> __('Check to hide this section', 'skt-church'),
			'id'	=> 'hidesec'.$n,
			'type'	=> 'checkbox',
			'std'	=> '');

		$options[] = array(
			'name' => __('Section Content', 'skt-church'),
			'id' => 'sectioncontent'.$n,
			'std' => ( ( isset($section_text[$n]['content']) ) ? $section_text[$n]['content'] : '' ),
			'type' => 'editor');
	}


	//SLIDER SETTINGS
	$options[] = array(
		'name' => __('Homepage Slider', 'skt-church'),
		'type' => 'heading');
		
	$options[] = array(
		'name' => __('Inner Page Slider', 'skt-church'),
		'desc' => __('Show / Hide inner page slider', 'skt-church'),
		'id' => 'innerpageslider',
		'type' => 'select',
		'std' => 'hide',
		'options' => array('show'=>'Show', 'hide'=>'Hide') );
		
	$options[] = array(
		'name' => __('Slider Effects and Timing', 'skt-church'),
		'desc' => __('Select slider effect.','skt-church'),
		'id' => 'slideefect',
		'std' => 'fade',
		'type' => 'select',
		'options' => array('random'=>'Random', 'fade'=>'Fade', 'fold'=>'Fold', 'sliceDown'=>'Slide Down', 'sliceDownLeft'=>'Slide Down Left', 'sliceUp'=>'Slice Up', 'sliceUpLeft'=>'Slice Up Left', 'sliceUpDown'=>'Slice Up Down', 'sliceUpDownLeft'=>'Slice Up Down Left', 'slideInRight'=>'SlideIn Right', 'slideInLeft'=>'SlideIn Left', 'boxRandom'=>'Box Random', 'boxRain'=>'Box Rain', 'boxRainReverse'=>'Box Rain Reverse', 'boxRainGrow'=>'Box Rain Grow', 'boxRainGrowReverse'=>'Box Rain Grow Reverse' ));
		
	$options[] = array(
		'desc' => __('Animation speed should be multiple of 100.', 'skt-church'),
		'id' => 'slideanim',
		'std' => 500,
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Add slide pause time.', 'skt-church'),
		'id' => 'slidepause',
		'std' => 3000,
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slide Controllers', 'skt-church'),
		'desc' => __('Hide/Show Direction Naviagtion of slider.','skt-church'),
		'id' => 'slidenav',
		'std' => 'true',
		'type' => 'select',
		'options' => array('true'=>'Show', 'false'=>'Hide'));
		
	$options[] = array(
		'desc' => __('Hide/Show pager of slider.','skt-church'),
		'id' => 'slidepage',
		'std' => 'false',
		'type' => 'select',
		'options' => array('true'=>'Show', 'false'=>'Hide'));
		
	$options[] = array(
		'desc' => __('Pause Slide on Hover.','skt-church'),
		'id' => 'slidepausehover',
		'std' => 'false',
		'type' => 'select',
		'options' => array('true'=>'Yes', 'false'=>'No'));
		
	$options[] = array(
		'name' => __('Slider Image 1', 'skt-church'),
		'desc' => __('First Slide', 'skt-church'),
		'id' => 'slide1',
		'class' => '',
		'std' => get_template_directory_uri()."/images/slides/slider1.jpg",
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 1', 'skt-church'),
		'id' => 'slidetitle1',
		'std' => 'God Is Everywhere',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc1',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl1',
		'std' => '',
		'type' => 'text');		
		
	
	$options[] = array(
		'name' => __('Slider Image 2', 'skt-church'),
		'desc' => __('Second Slide', 'skt-church'),
		'class' => '',
		'id' => 'slide2',
		'std' => get_template_directory_uri()."/images/slides/slider2.jpg",
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 2', 'skt-church'),
		'id' => 'slidetitle2',
		'std' => 'God Is Everywhere',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc2',
		'std' => '',
		'type' => 'textarea');
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl2',
		'std' => '',
		'type' => 'text');	
	
		
	$options[] = array(
		'name' => __('Slider Image 3', 'skt-church'),
		'desc' => __('Third Slide', 'skt-church'),
		'id' => 'slide3',
		'class' => '',
		'std' => get_template_directory_uri()."/images/slides/slider3.jpg",
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 3', 'skt-church'),
		'id' => 'slidetitle3',
		'std' => 'God Is Everywhere',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc3',
		'std' => '',
		'type' => 'textarea');			
	
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl3',
		'std' => '',
		'type' => 'text');
			
	
	$options[] = array(
		'name' => __('Slider Image 4', 'skt-church'),
		'desc' => __('Fourth Slide', 'skt-church'),
		'id' => 'slide4',
		'class' => '',
		'std' => get_template_directory_uri()."/images/slides/slider4.jpg",
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 4', 'skt-church'),
		'id' => 'slidetitle4',
		'std' => 'God Is Everywhere',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc4',
		'std' => '',
		'type' => 'textarea');			
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl4',
		'std' => '',
		'type' => 'text');				
	
	$options[] = array(
		'name' => __('Slider Image 5', 'skt-church'),
		'desc' => __('Fifth Slide', 'skt-church'),
		'id' => 'slide5',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 5', 'skt-church'),
		'id' => 'slidetitle5',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc5',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl5',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slider Image 6', 'skt-church'),
		'desc' => __('Sixth Slide', 'skt-church'),
		'id' => 'slide6',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
		
	$options[] = array(
		'desc' => __('Title 6', 'skt-church'),
		'id' => 'slidetitle6',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc6',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl6',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slider Image 7', 'skt-church'),
		'desc' => __('Seventh Slide', 'skt-church'),
		'id' => 'slide7',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 7', 'skt-church'),
		'id' => 'slidetitle7',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc7',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl7',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slider Image 8', 'skt-church'),
		'desc' => __('Eighth Slide', 'skt-church'),
		'id' => 'slide8',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 8', 'skt-church'),
		'id' => 'slidetitle8',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc8',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl8',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slider Image 9', 'skt-church'),
		'desc' => __('Ninth Slide', 'skt-church'),
		'id' => 'slide9',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 9', 'skt-church'),
		'id' => 'slidetitle9',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc9',
		'std' => '',
		'type' => 'textarea');		
		
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl9',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'name' => __('Slider Image 10', 'skt-church'),
		'desc' => __('Tenth Slide', 'skt-church'),
		'id' => 'slide10',
		'class' => '',
		'std' => '',
		'type' => 'upload');
		
	$options[] = array(
		'desc' => __('Title 10', 'skt-church'),
		'id' => 'slidetitle10',
		'std' => '',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Description or Tagline', 'skt-church'),
		'id' => 'slidedesc10',
		'std' => '',
		'type' => 'textarea');		
	
	$options[] = array(
		'desc' => __('Slide Url', 'skt-church'),
		'id' => 'slideurl10',
		'std' => '',
		'type' => 'text');

	//Footer SETTINGS
	$options[] = array(
		'name' => __('Footer', 'skt-church'),
		'type' => 'heading');
		
	$options[] = array(
		'name' => __('Footer Address', 'skt-church'),
		'desc' => __('Add contact title here', 'skt-church'),
		'id' => 'contacttitle',
		'std' => 'SKT Church',
		'type' => 'text');	
		
	$options[] = array(	
		'desc' => __('Add company address1 here.', 'skt-church'),
		'id' => 'address',
		'std' => '100 King St, Melbourne PIC 4000,',
		'type' => 'text');
		
	$options[] = array(	
		'desc' => __('Add company address2 here.', 'skt-church'),
		'id' => 'address2',
		'std' => 'Australia',
		'type' => 'text');	
		
	$options[] = array(		
		'desc' => __('Add phone number here.', 'skt-church'),
		'id' => 'phone',
		'std' => '+1 800 234 5678',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Add email address here.', 'skt-church'),
		'id' => 'email',
		'std' => 'info@sitename.com',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('Add company url here with http://.', 'skt-church'),
		'id' => 'weblink',
		'std' => 'http://demo.com',
		'type' => 'text');
		
		$options[] = array(
		'name' => __('Google Map', 'skt-church'),
		'desc' => __('Use iframe code url here. DO NOT APPLY IFRAME TAG', 'skt-exceptiona'),
		'id' => 'googlemap',
		'std' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d336003.6066860609!2d2.349634820486094!3d48.8576730786213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b70f%3A0x040b82c3688c9460!2sParis%2C+France!5e0!3m2!1sen!2sin!4v1433482358672',
		'type' => 'textarea');
		
	$options[] = array(
		'name' => __('Quick Links', 'skt-church'),
		'desc' => __('Footer our philosophy title.', 'skt-church'),
		'id' => 'quicklinktitle',
		'std' => 'Quick Links',
		'type' => 'text');
		
		
	$options[] = array(
		'name' => __('Footer Follow Us', 'skt-bakery'),
		'desc' => __('follow us text title for footer', 'skt-bakery'),
		'id' => 'followustitle',
		'std' => 'Follow Us',
		'type' => 'text');
		
	$options[] = array(
		'desc' => __('add social icon name and link in the shortcodes.', 'skt-church'),
		'id' => 'footersocialicons',
		'std' => '[social_area]
    [social icon="facebook" link="#"]
    [social icon="twitter" link="#"]
    [social icon="linkedin" link="#"]
    [social icon="pinterest" link="#"]
    [social icon="rss" link="#"]
    [social icon="youtube" link="#"]
    [social icon="google-plus" link="#"]
    [social icon="instagram" link="#"]
    [social icon="wordpress" link="#"]	
	[social icon="skype" link="#"]
	[social icon="yahoo" link="#"]
	[social icon="flickr" link="#"]
[/social_area]',
		'type' => 'textarea');		
		
	$options[] = array(
		'name' => __('Footer Recent Posts Title', 'skt-church'),
		'desc' => __('Footer recent posts title.', 'skt-church'),
		'id' => 'frptitle',
		'std' => 'Recent Posts',
		'type' => 'text');	
	
		
	$options[] = array(
		'name' => __('Footer Copyright', 'skt-church'),
		'desc' => __('Copyright Text for your site.', 'skt-church'),
		'id' => 'copytext',
		'std' => '&copy; 2015 <a href="#">SKT Church. </a> All Rights Reserved',
		'type' => 'textarea');
		
	$options[] = array(
		'desc' => __('Footre Text Link', 'skt-church'),
		'id' => 'ftlink',
		'std' => 'Design by <a href="'.esc_url('http://sktthemes.net/').'" target="_blank">SKT Themes</a>',
		'type' => 'textarea',);

	//Short codes
	$options[] = array(
		'name' => __('Short Codes', 'skt-church'),
		'type' => 'heading');

	$options[] = array(
		'name' => __('Latest posts', 'skt-church'),
		'desc' => __('[latest-news show="4"]', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Footer posts', 'skt-church'),
		'desc' => __('[footer-posts show="2"]', 'skt-church'),
		'type' => 'info');			
		
	$options[] = array(
		'name' => __('Success Story', 'skt-church'),
		'desc' => __('[success-story]', 'skt-church'),
		'type' => 'info');
			
	$options[] = array(
		'name' => __('Photo Gallery', 'skt-church'),
		'desc' => __('[photogallery filter="false"]', 'skt-church'),
		'type' => 'info');		
		
	$options[] = array(
		'name' => __('Latest Sermons', 'skt-church'),
		'desc' => __('[latest-sermons show="3"]', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Recent Sermons for below the slider', 'skt-church'),
		'desc' => __('[recent-sermons show="1"]', 'skt-church'),
		'type' => 'info');	
		
	$options[] = array(
		'name' => __('Our Pastors', 'skt-church'),
		'desc' => __('[our-pastors show="2"]', 'skt-church'),
		'type' => 'info');			
		
	$options[] = array(
		'name' => __('Social Icons and Link', 'skt-church'),
		'desc' => __('[social_area]
    [social icon="facebook" link="#"]
    [social icon="twitter" link="#"]
    [social icon="linkedin" link="#"]
    [social icon="pinterest" link="#"]
    [social icon="rss" link="#"]
    [social icon="youtube" link="#"]
    [social icon="google-plus" link="#"]
    [social icon="instagram" link="#"]
    [social icon="wordpress" link="#"]	
	[social icon="skype" link="#"]
	[social icon="yahoo" link="#"]
	[social icon="flickr" link="#"]
[/social_area]', 'skt-church'),
		'type' => 'info');		
		
	$options[] = array(
		'name' => __('Event table', 'skt-church'),
		'desc' => __('[event_table]
[event_table_row date="08" monthyear="Jan 2014" title="Lorem Suspendi braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Dummy title braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Suspendi braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[event_table_row date="08" monthyear="Jan 2014" title="Test Data braus farus" time="07:00 pm - 08:00 am" place="Monarch Theater" link="#"]
[/event_table]', 'skt-church'),
		'type' => 'info');
				
	$options[] = array(
		'name' => __('Search Form', 'skt-church'),
		'desc' => __('[searchform] 
', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Contact Form', 'skt-church'),
		'desc' => __('[contactform to_email="test@example.com" title="Contact Form"] 
', 'skt-church'),
		'type' => 'info');	
		
	$options[] = array(
		'name' => __('Newsletter Sign Up Form', 'skt-church'),
		'desc' => __('[newsletter title="Sign Up Our" highlight="Newsletter"]Stay updated with latest news from SKT Church[/newsletter] 
', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Team Member', 'skt-church'),
		'desc' => __('[ourteam show="4"]', 'skt-church'),
		'type' => 'info');			
		
	$options[] = array(
		'name' => __('Headings', 'skt-church'),
		'desc' => __('[heading underline="yes" align="left"]Our Team[/heading]', 'skt-church'),
		'type' => 'info');					

	$options[] = array(
		'name' => __('View More Button', 'skt-church'),
		'desc' => __('[readmore-link button="view all news" links="#"]', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('2 Column Content', 'skt-church'),
		'desc' => __('<pre>
[column_content type="one_half"]
	Column 1 Content goes here...
[/column_content]

[column_content type="one_half_last"]
	Column 2 Content goes here...
[/column_content]
</pre>', 'skt-church'),
		'type' => 'info');	

	$options[] = array(
		'name' => __('3 Column Content', 'skt-church'),
		'desc' => __('<pre>
[column_content type="one_third"]
	Column 1 Content goes here...
[/column_content]

[column_content type="one_third"]
	Column 2 Content goes here...
[/column_content]

[column_content type="one_third_last"]
	Column 3 Content goes here...
[/column_content]
</pre>', 'skt-church'),
		'type' => 'info');	

	$options[] = array(
		'name' => __('4 Column Content', 'skt-church'),
		'desc' => __('<pre>
[column_content type="one_fourth"]
	Column 1 Content goes here...
[/column_content]

[column_content type="one_fourth"]
	Column 2 Content goes here...
[/column_content]

[column_content type="one_fourth"]
	Column 3 Content goes here...
[/column_content]

[column_content type="one_fourth_last"]
	Column 4 Content goes here...
[/column_content]
</pre>', 'skt-church'),
		'type' => 'info');	

	$options[] = array(
		'name' => __('5 Column Content', 'skt-church'),
		'desc' => __('<pre>
[column_content type="one_fifth"]
	Column 1 Content goes here...
[/column_content]

[column_content type="one_fifth"]
	Column 2 Content goes here...
[/column_content]

[column_content type="one_fifth"]
	Column 3 Content goes here...
[/column_content]

[column_content type="one_fifth"]
	Column 4 Content goes here...
[/column_content]

[column_content type="one_fifth_last"]
	Column 5 Content goes here...
[/column_content]
</pre>', 'skt-church'),
		'type' => 'info');	

	$options[] = array(
		'name' => __('Clear', 'skt-church'),
		'desc' => __('<pre>
[clear]
</pre>', 'skt-church'),
		'type' => 'info');	

	$options[] = array(
		'name' => __('HR / Horizontal separation line', 'skt-church'),
		'desc' => __('<pre>
[hr] or &lt;hr&gt;
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Separator / blank space', 'skt-church'),
		'desc' => __('<pre>
[separator height="20"]
</pre>', 'skt-church'),
		'type' => 'info');	
		
	$options[] = array(
		'name' => __('Blank space without image', 'skt-church'),
		'desc' => __('<pre>
[blankspace height="20"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Tabs', 'skt-church'),
		'desc' => __('<pre>
[tabs]
	[tab title="TAB TITLE 1"]
		TAB CONTENT 1
	[/tab]
	[tab title="TAB TITLE 2"]
		TAB CONTENT 2
	[/tab]
	[tab title="TAB TITLE 3"]
		TAB CONTENT 3
	[/tab]
[/tabs]
</pre>', 'skt-church'),
		'type' => 'info');


	$options[] = array(
		'name' => __('Toggle Content', 'skt-church'),
		'desc' => __('<pre>
[toggle_content title="Toggle Title 1"]
	Toggle content 1...
[/toggle_content]
[toggle_content title="Toggle Title 2"]
	Toggle content 2...
[/toggle_content]
[toggle_content title="Toggle Title 3"]
	Toggle content 3...
[/toggle_content]
</pre>', 'skt-church'),
		'type' => 'info');


	$options[] = array(
		'name' => __('Accordion Content', 'skt-church'),
		'desc' => __('<pre>
[accordion]
	[accordion_content title="ACCORDION TITLE 1"]
		ACCORDION CONTENT 1
	[/accordion_content]
	[accordion_content title="ACCORDION TITLE 2"]
		ACCORDION CONTENT 2
	[/accordion_content]
	[accordion_content title="ACCORDION TITLE 3"]
		ACCORDION CONTENT 3
	[/accordion_content]
[/accordion]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Gradient Button - Small', 'skt-church'),
		'desc' => __('<pre>
[gradient_button size="small" bg_color="#e00" color="#fff" text="Medium Gradient Button" title="Medium Gradient Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Gradient Button - Medium', 'skt-church'),
		'desc' => __('<pre>
[gradient_button size="medium" bg_color="#060" color="#fff" text="Medium Gradient Button" title="Medium Gradient Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Gradient Button - Large', 'skt-church'),
		'desc' => __('<pre>
[gradient_button size="large" bg_color="#026" color="#fff" text="Large Gradient Button" title="Large Gradient Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Gradient Button - Xtra Large', 'skt-church'),
		'desc' => __('<pre>
[gradient_button size="x-large" bg_color="#00ccff" color="#fff" text="Extra Large Simple Button" title="Extra Large Simple Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Simple Button - Small', 'skt-church'),
		'desc' => __('<pre>
[simple_button size="small" bg_color="#c00" color="#fff" text="Small Simple Button" title="Small Simple Button" url="#" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Simple Button - Medium', 'skt-church'),
		'desc' => __('<pre>
[simple_button size="medium" bg_color="#060" color="#fff" text="Medium Simple Button" title="Medium Simple Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Simple Button - Large', 'skt-church'),
		'desc' => __('<pre>
[simple_button size="large" bg_color="#026" color="#fff" text="Large Simple Button" title="Large Simple Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Simple Button - Xtra Large', 'skt-church'),
		'desc' => __('<pre>
[simple_button size="x-large" bg_color="#00ccff" color="#fff" text="Extra Large Simple Button" title="Extra Large Simple Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Round Button - Light', 'skt-church'),
		'desc' => __('<pre>
[round_button style="light" text="Round Button" title="Round Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Round Button - Dark', 'skt-church'),
		'desc' => __('<pre>
[round_button style="dark" text="Round Button" title="Round Button" url="" position="left"]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('Message Box - Success', 'skt-church'),
		'desc' => __('<pre>
[message type="success"]This is a sample of the \'success\' style message box shortcode. To use this style use the following shortcode[/message]
</pre>', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Message Box - Error', 'skt-church'),
		'desc' => __('<pre>
[message type="error"]This is a sample of the \'error\' style message box shortcode. To use this style use the following shortcode.[/message]
</pre>', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Message Box - Warning', 'skt-church'),
		'desc' => __('<pre>
[message type="warning"]This is a sample of the \'warning\' style message box shortcode. To use this style use the following shortcode.[/message]
</pre>', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Message Box - Info', 'skt-church'),
		'desc' => __('<pre>
[message type="info"]This is a sample of the \'info\' style message box shortcode. To use this style use the following shortcode.[/message]
</pre>', 'skt-church'),
		'type' => 'info');
		
	$options[] = array(
		'name' => __('Message Box - About', 'skt-church'),
		'desc' => __('<pre>
[message type="about"]This is a sample of the \'about\' style message box shortcode. To use this style use the following shortcode.[/message]
</pre>', 'skt-church'),
		'type' => 'info');

	$options[] = array(
		'name' => __('List Styles', 'skt-church'),
		'desc' => __('<pre>
[unordered_list style="list-1"]&lt;li&gt;List style 1&lt;/li&gt;[/unordered_list]
</pre>
<br />You can use above shortcode OR simply add class to ul. You can choose from list-1 to list-10 styles.<br />
<pre>
&lt;ul class="list-1"&gt;&lt;li&gt;List style 1&lt;/li&gt;&lt;/ul&gt;
</pre>
', 'skt-church'),
		'type' => 'info');
		
	
	$options[] = array(
		'name' => __('Horizontal Separator', 'skt-church'),
		'desc' => __('[hr_top] 
', 'skt-church'),
		'type' => 'info');
	
		
	$options[] = array(
		'name' => __('Pricing', 'skt-church'),
		'desc' => __('<pre>
[pricing_table columns="4"]
	[price_column highlight="no" bgcolor="#003366"]
		[price_header]Basic[/price_header]
		[price_row]&lt;strong&gt;$49.99 &lt;br /&gt;Per month&lt;/strong&gt;[/price_row]
		[price_row]5GB Bandwidth[/price_row]
		[price_row]1GB Storage[/price_row]
		[price_row]1 Domain[/price_row]
		[price_row]10 Email Accounts[/price_row]
		[price_footer link="#1"]Buy Basic[/price_footer]
	[/price_column][price_column highlight="yes" bgcolor="#990000"]
		[price_header]Premium[/price_header]
		[price_row]&lt;strong&gt;$99.99 &lt;br /&gt;Per month&lt;/strong&gt;[/price_row]
		[price_row]20GB Bandwidth[/price_row]
		[price_row]5GB Storage[/price_row]
		[price_row]5 Domains[/price_row]
		[price_row]25 Email Accounts[/price_row]
		[price_footer link="#2"]Buy Premium[/price_footer]
	[/price_column][price_column highlight="no" bgcolor="#83672b"]
		[price_header]Professional[/price_header]
		[price_row]&lt;strong&gt;$149.99 &lt;br /&gt;Per month&lt;/strong&gt;[/price_row]
		[price_row]50GB Bandwidth[/price_row]
		[price_row]10GB Storage[/price_row]
		[price_row]20 Domains[/price_row]
		[price_row]50 Email Accounts[/price_row]
		[price_footer link="#3"]Buy Professional[/price_footer]
	[/price_column][price_column highlight="no"]
		[price_header]Ultimate[/price_header]
		[price_row]&lt;strong&gt;$199.99 &lt;br /&gt;Per month&lt;/strong&gt;[/price_row]
		[price_row]Unlimited Bandwidth[/price_row]
		[price_row]Unlimited Storage[/price_row]
		[price_row]50 Domains[/price_row]
		[price_row]100 Email Accounts[/price_row]
		[price_footer link="#4"]Buy Ultimate[/price_footer]
	[/price_column]
[/pricing_table]
</pre>
', 'skt-church'),
		'type' => 'info');

	// Support					
	$options[] = array(
		'name' => __('Our Themes', 'skt-church'),
		'type' => 'heading');

	$options[] = array(
		'desc' => __('SKT Church WordPress theme has been Designed and Created by <a href="'.esc_url('http://sktthemes.net/').'" target="_blank">SKT Themes</a>', 'skt-church'),
		'type' => 'info');	

	 $options[] = array(
		'desc' => __('<a href="'.esc_url('http://sktthemes.net/').'" target="_blank"><img src="'.get_template_directory_uri().'/images/sktskill.jpg"></a>', 'skt-church'),
		'type' => 'info');	

	return $options;
}