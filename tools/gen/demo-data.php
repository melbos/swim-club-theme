<?php
/**
 * Invented demo data for the Local site (no real people or clubs): post categories,
 * and Swim Club Manager groups, competitions and equipment. Safe to run again.
 * Names follow the site language (Croatian or English); run again after switching.
 * Run: tools/bin/wp eval-file tools/gen/demo-data.php
 */
$hr = 'hr' === ( $GLOBALS['swim_club_demo_lang'] ?? ( 0 === strpos( get_locale(), 'hr' ) ? 'hr' : 'en' ) );
$t  = fn( string $croatian, string $english ): string => $hr ? $croatian : $english;
$cats = array( $t( 'Rezultati', 'Results' ) => 'results', $t( 'Obavijesti', 'Notices' ) => 'notices', $t( 'Najplivač mjeseca', 'Swimmer of the month' ) => 'swimmer-of-the-month', $t( 'Događanja', 'Events' ) => 'events-news', $t( 'Iz povijesti kluba', 'Club history' ) => 'history' );
foreach ( $cats as $name => $slug ) {
	$term = term_exists( $slug, 'category' );
	if ( $term ) {
		wp_update_term( (int) $term['term_id'], 'category', array( 'name' => $name ) );
	} else {
		wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
	}
}
$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
if ( $uncat && 0 === (int) get_term( $uncat->term_id )->count ) {
	update_option( 'default_category', get_term_by( 'slug', 'notices', 'category' )->term_id );
}

// A record is found again by its Croatian name (kept in _demo_key), whatever its title is now.
$add = function ( string $type, string $key, array $meta, string $title = '' ) {
	$title = $title ?: $key;
	$found = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_demo_key', 'meta_value' => $key ) )
		?: get_posts( array( 'post_type' => $type, 'title' => $key, 'post_status' => 'any', 'numberposts' => 1 ) );
	$id    = $found ? $found[0]->ID : wp_insert_post( array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish' ) );
	if ( $found ) {
		wp_update_post( array( 'ID' => $id, 'post_title' => $title ) );
	}
	update_post_meta( $id, '_demo_key', $key );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, '_swimclma_' . $k, $v );
	}
	return $id;
};

$groups = array(
	array( 'ŠP 1', 'mon,wed,fri', '17:00', '17:45', 'small', 12, 'SS 1' ),
	array( 'ŠP 2', 'tue,thu', '17:45', '18:30', 'small', 12, 'SS 2' ),
	array( 'ŠP 3', 'mon,wed', '18:00', '18:45', 'small', 12, 'SS 3' ),
	array( 'Usavršavanje A', 'mon,wed', '18:30', '19:30', 'big', 16, 'Advanced A' ),
	array( 'Kadeti', 'mon,tue,wed,thu,fri', '06:30', '08:00', 'big', 20, 'Cadets' ),
	array( 'Odrasli', 'tue,thu', '20:00', '21:00', 'big', 14, 'Adults' ),
);
$pools = array( 'small' => $t( 'Mali bazen', 'Small pool' ), 'big' => $t( 'Bazen 50 m', '50 m pool' ) );
foreach ( $groups as $g ) {
	$add( 'swimclma_group', $g[0], array( 'trainer' => $t( 'Ime Prezime', 'Name Surname' ), 'days' => $g[1], 'time_start' => $g[2], 'time_end' => $g[3], 'location' => $pools[ $g[4] ], 'capacity' => $g[5] ), $t( $g[0], $g[6] ) );
}

$year = (int) gmdate( 'Y' );
$comps = array(
	array( 'Miting rekorda', "$year-12-14", $t( 'Gradski bazen', 'City pool' ), 'regional', '25', 'Records gala' ),
	array( 'Prvenstvo regije za dobne kategorije', "$year-12-21", $t( 'Regionalni bazen', 'Regional pool' ), 'regional', '50', 'Regional age group championships' ),
	array( 'Zimsko državno prvenstvo', ( $year + 1 ) . '-01-11', $t( 'Državni bazen', 'National pool' ), 'national', '25', 'National winter championships' ),
	array( 'Miting kluba', ( $year + 1 ) . '-01-25', $t( 'Domaći bazen', 'Home pool' ), 'local', '25', 'Club gala' ),
	array( 'Zimski kup', ( $year + 1 ) . '-02-08', $t( 'Gradski bazen', 'City pool' ), 'regional', '25', 'Winter cup' ),
);
foreach ( $comps as $c ) {
	$add( 'swimclma_competition', $c[0], array( 'date_start' => $c[1], 'date_end' => $c[1], 'location' => $c[2], 'city' => $t( 'Grad', 'Town' ), 'type' => $c[3], 'pool_length' => $c[4], 'obligation' => 'national' === $c[3] ? 'club_funded' : 'none', 'organizer' => $t( 'Plivački savez regije', 'Regional swimming federation' ), 'fee_full' => '15.00', 'notes' => $t( 'Upute za put i satnica stižu roditeljima e-poštom tjedan dana prije natjecanja.', 'Travel details and the timetable reach parents by email a week before the meet.' ) ), $t( $c[0], $c[5] ) );
}

$photos = array();
foreach ( get_posts( array( 'post_type' => 'attachment', 'numberposts' => -1 ) ) as $a ) {
	$photos[ basename( get_attached_file( $a->ID ) ) ] = $a->ID;
}
$pick = function ( $name ) use ( $photos ) {
	foreach ( $photos as $file => $id ) {
		if ( false !== strpos( $file, $name ) ) {
			return $id;
		}
	}
	return 0;
};

// News posts, in the site language, each with a featured photo from the theme.
$news = array(
	array( 'upisi', 0, 'notices', 'pool-indoor', array( 'Upisi za novu sezonu su otvoreni', 'Registration for the new season is open' ), array( 'Upisi u školu plivanja i naprednu školu su otvoreni. Ispunite online obrazac i trener će vas pozvati na besplatan prvi trening.', 'Registration for the swimming school and the advanced school is open. Fill in the online form and a coach will invite you to a free first session.' ) ),
	array( 'medalje', 4, 'results', 'start', array( 'Šest medalja na prvenstvu regije', 'Six medals at the regional championships' ), array( 'Naši plivači osvojili su šest medalja i postavili jedanaest osobnih rekorda na prvenstvu regije prošlog vikenda.', 'Our swimmers won six medals and set eleven personal bests at the regional championships last weekend.' ) ),
	array( 'ljetna-skola', 8, 'events-news', 'pool-outdoor', array( 'Ljetna škola plivanja na otvorenom bazenu', 'Summer swimming school at the outdoor pool' ), array( 'Dva tjedna jutarnjih treninga za djecu od pete godine, u grupama prema znanju.', 'Two weeks of morning sessions for children from five, in groups by ability.' ) ),
	array( 'maraton', 12, 'events-news', 'open-water', array( 'Plivački maraton: prijave su otvorene', 'Swimming marathon: entries are open' ), array( 'Plivački maraton na gradskoj plaži otvoren je plivačima svih uzrasta. Dobrodošli su i volonteri.', 'The swimming marathon at the town beach is open to swimmers of all ages. Volunteers are welcome too.' ) ),
	array( 'rekord', 16, 'results', 'backstroke', array( 'Novi klupski rekord na 100 m leđno', 'New club record in the 100 m backstroke' ), array( 'Novi klupski rekord i norma za državno prvenstvo.', 'A new club record and a qualifying time for the national championships.' ) ),
	array( 'praznici', 20, 'notices', 'pool-indoor', array( 'Raspored treninga za vrijeme praznika', 'Training schedule during the holidays' ), array( 'Za školskih praznika sve grupe treniraju prijepodne. Termine i bazene pogledajte u rasporedu.', 'During the school holidays all groups train in the morning. See the schedule for times and pools.' ) ),
);
$old_slugs = array( 'upisi' => 'upisi-za-novu-sezonu-su-otvoreni', 'medalje' => 'sest-medalja-na-prvenstvu-regije', 'ljetna-skola' => 'ljetna-skola-plivanja-na-otvorenom-bazenu', 'maraton' => 'plivacki-maraton-prijave-su-otvorene', 'rekord' => 'novi-klupski-rekord-na-100-m-ledno', 'praznici' => 'raspored-treninga-za-vrijeme-praznika' );
foreach ( $news as $n ) {
	list( $key, $days_ago, $cat, $photo, $title, $lead ) = $n;
	$found = get_posts( array( 'post_type' => 'post', 'numberposts' => 1, 'meta_key' => '_demo_key', 'meta_value' => $key ) )
		?: get_posts( array( 'post_type' => 'post', 'numberposts' => 1, 'name' => $old_slugs[ $key ] ) );
	$rest  = $t( 'Ovdje napišite ostatak priče: tko je sudjelovao, što se dogodilo i što slijedi.', 'Write the rest of the story here: who took part, what happened and what comes next.' );
	$post  = array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => $t( $title[0], $title[1] ),
		'post_name'    => sanitize_title( $t( $title[0], $title[1] ) ),
		'post_excerpt' => $t( $lead[0], $lead[1] ),
		'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html( $t( $lead[0], $lead[1] ) ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>" . esc_html( $rest ) . "</p>\n<!-- /wp:paragraph -->",
		'post_date'    => wp_date( 'Y-m-d 10:00:00', strtotime( "-$days_ago days" ) ),
	);
	if ( $found ) {
		$post['ID'] = $found[0]->ID;
	}
	$id = wp_insert_post( wp_slash( $post ) );
	update_post_meta( $id, '_demo_key', $key );
	$term = get_term_by( 'slug', $cat, 'category' );
	if ( $term ) {
		wp_set_post_terms( $id, array( $term->term_id ), 'category' );
	}
	$thumb = $pick( $photo );
	if ( $thumb ) {
		set_post_thumbnail( $id, $thumb );
	}
}

$items = array(
	array( 'Klupska kapica', $t( 'Kapice', 'Caps' ), '6.00', 40, 32, 'backstroke', 'Club cap' ),
	array( 'Majica kluba', $t( 'Odjeća', 'Clothing' ), '15.00', 30, 18, 'start', 'Club T-shirt' ),
	array( 'Trenirka', $t( 'Odjeća', 'Clothing' ), '45.00', 10, 4, 'pool-outdoor', 'Tracksuit' ),
	array( 'Ruksak', $t( 'Torbe', 'Bags' ), '25.00', 20, 9, 'pool-indoor', 'Backpack' ),
	array( 'Natjecateljski kupaći', $t( 'Kupaći', 'Swimwear' ), '60.00', 8, 3, 'open-water', 'Racing swimsuit' ),
	array( 'Ručnik od mikrovlakana', $t( 'Ručnici', 'Towels' ), '18.00', 15, 0, 'backstroke', 'Microfibre towel' ),
);
foreach ( $items as $e ) {
	$add( 'swimclma_equipment', $e[0], array( 'category' => $e[1], 'price' => $e[2], 'quantity' => $e[3], 'available' => $e[4], 'condition' => 'good', 'status' => 'active', 'photo_id' => $pick( $e[5] ) ), $t( $e[0], $e[6] ) );
}
// Groups and competitions belong to the active season, as the plugin's shortcodes expect.
$season = \SwimClub\Season::active();
if ( ! term_exists( $season, 'swimclma_season' ) ) {
	wp_insert_term( $season, 'swimclma_season', array( 'slug' => $season ) );
}
foreach ( get_posts( array( 'post_type' => array( 'swimclma_group', 'swimclma_competition' ), 'numberposts' => -1 ) ) as $post ) {
	wp_set_object_terms( $post->ID, $season, 'swimclma_season' );
}
// Programmes (offered in the registration form) and which groups belong to them.
$by_key = fn( string $type, string $key ) => get_posts( array( 'post_type' => $type, 'numberposts' => 1, 'meta_key' => '_demo_key', 'meta_value' => $key ) );
$programs = array( 'Obuka neplivača' => array( array(), 'Learn to swim' ), 'Škola plivanja' => array( array( 'ŠP 1', 'ŠP 2', 'ŠP 3' ), 'Swimming school' ), 'Usavršavanje' => array( array( 'Usavršavanje A' ), 'Advanced school' ), 'Natjecatelji' => array( array( 'Kadeti' ), 'Competitive squads' ), 'Odrasli' => array( array( 'Odrasli' ), 'Adults' ) );
foreach ( $programs as $name => list( $group_keys, $english ) ) {
	$slug = sanitize_title( $name );
	$term = term_exists( $slug, 'swimclma_program' ) ?: term_exists( $name, 'swimclma_program' );
	if ( $term ) {
		wp_update_term( (int) $term['term_id'], 'swimclma_program', array( 'name' => $t( $name, $english ), 'slug' => $slug ) );
	} else {
		$term = wp_insert_term( $t( $name, $english ), 'swimclma_program', array( 'slug' => $slug ) );
	}
	foreach ( $group_keys as $key ) {
		$g = $by_key( 'swimclma_group', $key );
		if ( $g ) {
			wp_set_object_terms( $g[0]->ID, array( (int) $term['term_id'] ), 'swimclma_program' );
		}
	}
}

// Club details for payment slips: an invented account with a valid check number.
if ( ! \SwimClub\PaymentSlip::is_ready() ) {
	$bban = '12345670000000001';
	$num  = $bban . '172700';
	$rest = 0;
	foreach ( str_split( $num ) as $digit ) {
		$rest = ( $rest * 10 + (int) $digit ) % 97;
	}
	update_option( 'swimclma_club_iban', sprintf( 'HR%02d%s', 98 - $rest, $bban ) );
	update_option( 'swimclma_club_name', 'PK Bonaca' );
	update_option( 'swimclma_club_street', 'Adresa bazena, ulica i broj' );
	update_option( 'swimclma_club_city', '00000 Grad' );
}

// A parent account (no password is set; it is only for the demo) with two children.
$parent = get_user_by( 'login', 'demo-roditelj' );
if ( ! $parent ) {
	$parent_id = wp_insert_user( array( 'user_login' => 'demo-roditelj', 'user_email' => 'roditelj@example.com', 'user_pass' => wp_generate_password( 32 ), 'first_name' => $t( 'Ime', 'Name' ), 'display_name' => $t( 'Ime Prezime', 'Name Surname' ), 'role' => \SwimClub\Capabilities::ROLE_PARENT ) );
	$parent    = get_user_by( 'id', $parent_id );
}
wp_update_user( array( 'ID' => $parent->ID, 'first_name' => $t( 'Ime', 'Name' ), 'display_name' => $t( 'Ime Prezime', 'Name Surname' ) ) );
$children = array( array( $t( 'Ime', 'Name' ), $t( 'Prezime', 'Surname' ), 'ŠP 2', '2016-05-04', 'Ime Prezime' ), array( $t( 'Ime', 'Name' ), $t( 'Prezime', 'Surname' ), 'Kadeti', '2012-02-10', 'Ime Prezime 2' ) );
$kids     = array();
foreach ( $children as $i => $c ) {
	$g      = $by_key( 'swimclma_group', $c[2] );
	$title  = $c[0] . ' ' . $c[1] . ( $i ? ' ' . ( $i + 1 ) : '' );
	$kids[] = $add( 'swimclma_member', $c[4], array( 'first_name' => $c[0] . ( $i ? ' ' . ( $i + 1 ) : '' ), 'last_name' => $c[1], 'date_of_birth' => $c[3], 'email' => 'roditelj@example.com', 'guardian_name' => $t( 'Ime Prezime', 'Name Surname' ), 'phone' => '+385 00 000 0000', 'street' => $t( 'Ulica i broj', 'Street and number' ), 'city' => $t( '00000 Grad', '00000 Town' ), 'group_id' => $g ? $g[0]->ID : 0, 'status' => 'active', 'linked_user_id' => $parent->ID, 'is_contestant' => $i ? 1 : 0 ), $title );
}

// Competitors with results from several seasons, for the competitors list and
// the swimmer pages: invented names, times typical for their age.
$y        = (int) substr( $season, 0, 4 );
$squad    = array(
	// key, gender, born, group, events with a starting time in seconds (25 m pool)
	array( 'Ime Prezime 2', 'f', '2012-02-10', 'Kadeti', array( '100m_back' => 82.4, '50m_free' => 33.9, '200m_medley' => 186.0 ) ),
	array( 'Ime Prezime 3', 'm', '2011-06-21', 'Kadeti', array( '100m_free' => 66.8, '200m_free' => 145.2, '100m_fly' => 78.0 ) ),
	array( 'Ime Prezime 4', 'f', '2011-09-02', 'Kadeti', array( '100m_breast' => 92.5, '50m_breast' => 42.0, '200m_breast' => 199.0 ) ),
	array( 'Ime Prezime 5', 'm', '2013-03-14', 'Kadeti', array( '50m_free' => 33.0, '100m_back' => 84.0, '50m_fly' => 38.5 ) ),
	array( 'Ime Prezime 6', 'f', '2009-11-30', 'Usavršavanje A', array( '100m_free' => 64.2, '400m_free' => 296.0, '200m_back' => 160.0 ) ),
	array( 'Ime Prezime 7', 'm', '2008-04-18', 'Usavršavanje A', array( '100m_breast' => 72.4, '200m_medley' => 146.5, '50m_free' => 26.9 ) ),
);
$meets_by_season = array( array( '-11-16', $t( 'Zimski kup', 'Winter cup' ) ), array( '-03-08', $t( 'Prvenstvo regije', 'Regional championships' ) ), array( '-05-24', $t( 'Miting rekorda', 'Records gala' ) ) );
foreach ( $squad as $n => $c ) {
	$g  = $by_key( 'swimclma_group', $c[3] );
	$id = 0 === $n ? $kids[1] : $add( 'swimclma_member', $c[0], array( 'first_name' => $t( 'Ime', 'Name' ) . ' ' . ( $n + 2 ), 'last_name' => $t( 'Prezime', 'Surname' ), 'date_of_birth' => $c[2], 'group_id' => $g ? $g[0]->ID : 0, 'status' => 'active', 'is_contestant' => 1 ), $t( 'Ime', 'Name' ) . ' ' . ( $n + 2 ) . ' ' . $t( 'Prezime', 'Surname' ) );
	update_post_meta( $id, '_swimclma_gender', $c[1] );
	update_post_meta( $id, '_swimclma_hide_public', 0 );
	delete_post_meta( $id, \SwimClub\ResultsFile::META_RESULTS );
	// Three seasons back to this one, each a little faster.
	for ( $back = 3; $back >= 0; $back-- ) {
		foreach ( $meets_by_season as $k => $meet ) {
			$date = ( '-11-16' === $meet[0] ? $y - $back : $y - $back + 1 ) . $meet[0];
			if ( $date > gmdate( 'Y-m-d' ) ) {
				continue;
			}
			$times = array();
			foreach ( $c[4] as $event => $start ) {
				$sec     = $start * ( 1 - 0.035 * ( 3 - $back ) - 0.008 * $k ) * ( 1 + 0.004 * ( ( $n + $k ) % 3 ) );
				$times[] = array( 'discipline' => '25|' . $event, 'time' => sprintf( '%d:%05.2f', floor( $sec / 60 ), fmod( $sec, 60 ) ), 'date' => '' );
			}
			\SwimClub\ResultsFile::store( $id, array( 'name' => $meet[1] . ' ' . substr( $date, 0, 4 ), 'date' => $date ), $times );
		}
	}
}
// Norms: a points standard for the national cadet championships, and one time.
update_option(
	\SwimClub\Norms::OPTION,
	\SwimClub\Norms::parse( $t( "DP kadeti; Ž; 2011; 2012; 25; sve; 420 bodova\nDP kadeti; M; 2010; 2011; 25; sve; 420 bodova\nPrvenstvo regije; -; 2008; 2014; 25; sve; 300 bodova", "National cadets; F; 2011; 2012; 25; all; 420 points\nNational cadets; M; 2010; 2011; 25; all; 420 points\nRegional championships; -; 2008; 2014; 25; all; 300 points" ) )['norms'],
	false
);

// Fees from September: paid, and the current month still open.
foreach ( $kids as $kid ) {
	$start = new DateTime( substr( $season, 0, 4 ) . '-09-01' );
	$now   = new DateTime( 'first day of this month' );
	for ( $m = clone $start; $m <= $now; $m->modify( '+1 month' ) ) {
		$open = $m->format( 'Y-m' ) === $now->format( 'Y-m' );
		\SwimClub\DB\Fees::save( array( 'member_id' => $kid, 'season' => $season, 'month' => (int) $m->format( 'n' ), 'year' => (int) $m->format( 'Y' ), 'amount' => '40.00', 'paid_date' => $open ? '' : $m->format( 'Y-m-10' ), 'status' => $open ? 'pending' : 'paid', 'reference' => '' ) );
	}
}

// Attendance: every session of the child's group since September, most of them present.
foreach ( $kids as $n => $kid ) {
	$group_id = (int) get_post_meta( $kid, '_swimclma_group_id', true );
	$sessions = \SwimClub\PostTypes\Group::sessions( $group_id );
	$day      = new DateTime( substr( $season, 0, 4 ) . '-09-01' );
	$today    = new DateTime( 'yesterday' );
	$k        = 0;
	for ( ; $day <= $today; $day->modify( '+1 day' ) ) {
		if ( empty( $sessions[ strtolower( $day->format( 'D' ) ) ] ) ) {
			continue;
		}
		++$k;
		$month_miss = array( 9 => 13, 10 => 9, 11 => 5, 12 => 3 )[ (int) $day->format( 'n' ) ] ?? 7;
		\SwimClub\DB\Attendance::save( $group_id, $day->format( 'Y-m-d' ), array( $kid => array( 'status' => 0 === ( $k + $n ) % $month_miss ? 'absent' : 'present' ) ), 1 );
	}
}

// The coach proposes the next national meet for the older child; the parent has not answered yet.
$meet = $by_key( 'swimclma_competition', 'Zimsko državno prvenstvo' );
if ( $meet ) {
	$existing = array_filter( \SwimClub\DB\CompetitionEntries::get_for_member( $kids[1] ), fn( $e ) => $e['competition_id'] === $meet[0]->ID );
	if ( ! $existing ) {
		\SwimClub\DB\CompetitionEntries::save( array( 'member_id' => $kids[1], 'competition_id' => $meet[0]->ID, 'pool_length' => '25', 'consent' => 0, 'consent_date' => '', 'disciplines' => array( '50m_back', '50m_free' ), 'results' => array(), 'fee_amount' => '15.00', 'fee_status' => 'pending', 'payment_date' => '', 'notes' => '', 'created_by' => 1 ) );
	}
}
WP_CLI::success( 'demo data ready, season ' . $season );
