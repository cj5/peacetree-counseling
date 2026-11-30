<?php
/**
 * One-time seed: loads the current Peace Tree Counseling content and images
 * into a fresh WordPress install. Safe to run repeatedly — it does nothing once
 * the `peacetree_seeded` option is set.
 *
 * Run inside WordPress, e.g.  wp eval-file wordpress/seed/seed.php
 * (the Playground blueprint runs it automatically). Images are read from
 * PEACETREE_SEED_DIR (defaults to this file's folder).
 */

defined( 'ABSPATH' ) || exit( "Run this inside WordPress (wp eval-file).\n" );

if ( get_option( 'peacetree_seeded' ) ) {
	echo "Peace Tree content already seeded; skipping.\n";
	return;
}

if ( ! function_exists( 'update_field' ) || ! post_type_exists( 'team_member' ) ) {
	echo "Activate Advanced Custom Fields and Peace Tree Headless before seeding.\n";
	return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

wp_set_current_user( 1 );

$seed_dir = defined( 'PEACETREE_SEED_DIR' ) ? PEACETREE_SEED_DIR : __DIR__;

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

$img = static function ( string $rel, string $alt = '' ) use ( $seed_dir ): int {
	$src = $seed_dir . '/images/' . $rel;
	if ( ! file_exists( $src ) ) {
		echo "  ! missing image {$rel}\n";
		return 0;
	}
	$tmp = wp_tempnam( basename( $src ) );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		echo '  ! ' . $id->get_error_message() . "\n";
		return 0;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
};

$set = static function ( int $post_id, array $fields ): void {
	foreach ( $fields as $key => $value ) {
		update_field( $key, $value, $post_id );
	}
};

$p  = static fn( string $html ): string => "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->\n\n";
$h  = static fn( string $text, int $level = 3 ): string => "<!-- wp:heading {\"level\":{$level}} -->\n<h{$level} class=\"wp-block-heading\">{$text}</h{$level}>\n<!-- /wp:heading -->\n\n";
$page = static function ( string $slug, string $title, string $template, string $content, int $order ): int {
	return (int) wp_insert_post(
		array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_name'     => $slug,
			'post_title'    => $title,
			'post_content'  => $content,
			'menu_order'    => $order,
			'page_template' => $template,
		)
	);
};

// ---------------------------------------------------------------------------
// Clean out default sample content
// ---------------------------------------------------------------------------

foreach ( array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ), array( 'privacy-policy', 'page' ) ) as [ $slug, $type ] ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );
	if ( $existing ) {
		wp_delete_post( $existing->ID, true );
	}
}

// ---------------------------------------------------------------------------
// Site settings
// ---------------------------------------------------------------------------

echo "Seeding settings…\n";
update_option( 'blogname', 'Peace Tree Counseling, LLC' );
update_option( 'blogdescription', 'Helping you find your way in a complicated world' );
update_option( 'permalink_structure', '/%postname%/' );
update_option(
	'peacetree_settings',
	array(
		'phone'             => '715-417-3241',
		'fax'               => '715-417-3243',
		'email'             => 'main@peacetreecounseling.com',
		'city'              => 'Osceola, WI',
		'mailing_address'   => "Peace Tree Counseling\nPO Box 817\nOsceola, WI 54020",
		'client_portal_url' => '',
		'frontend_url'      => 'http://localhost:3000',
	)
);

// ---------------------------------------------------------------------------
// Pages
// ---------------------------------------------------------------------------

echo "Seeding pages…\n";

$home = $page(
	'home',
	'Home',
	'peacetree-home',
	$p( 'Peace Tree Counseling provides a safe, supportive, and confidential environment where individuals, couples and families can learn to engage in life more fully. We are dedicated to helping you identify and develop your own personal strengths, increase self-confidence, improve communication skills, and bring resolution to issues which hinder wholeness and well-being.' )
	. $p( 'We are proud that Peace Tree Counseling is handicap accessible and LGBTQIA+ friendly.' ),
	0
);
$set(
	$home,
	array(
		'field_pt_hero_image'     => $img( 'hero-home.jpg', 'Two people talking on a couch in a counseling office' ),
		'field_pt_hero_text'      => "Helping you find your way\nin a complicated world",
		'field_pt_hero_style'     => 'tagline',
		'field_pt_office_heading' => 'Office located in Osceola, WI',
		'field_pt_office_image'   => $img( 'office-building.jpg', 'Exterior of the Peace Tree Counseling office building' ),
		'field_pt_map_query'      => 'Peace Tree Counseling LLC, Osceola, WI',
	)
);
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

$about = $page(
	'about',
	'About',
	'peacetree-about',
	$h( 'Financial Information:' )
	. $p( 'The cost of therapy can be covered by insurance, reimbursed through HRA / HSA plans, and private pay options.' )
	. $h( 'Private Pay:' )
	. $p( 'There are many benefits to private pay including increased privacy, more predictable costs and more flexibility. Insurance companies require a diagnosis, which become part of your medical record, using private pay allows for increased flexibility with treatment options.' )
	. $h( 'Insurance:' )
	. $p( 'We are in-network with many third-party insurances including:<br>Anthem BCBS, Group Health Cooperative of Eau Claire, Health Partners, MHS Health, Optum, UnitedHealthCare, UMR, Aetna, Tricare, Wisconsin Medical Assistance and several EAP programs.' )
	. $p( 'Insurance co-payments are due at the time of your appointment.' )
	. $p( 'As a courtesy to you, we will bill your insurance company and do all we can to receive payment for claims. However, you are ultimately responsible for any outstanding charges not covered by insurance.' )
	. $h( 'Sliding Fee Scale and Payment Plans:' )
	. $p( 'A sliding fee scale is available based on financial need, call our office for more information. We want therapy to remain accessible thus payment plans can also be tailored to accommodate financial situations.' )
	. $p( 'Payments are due at the time of your appointment unless prior arrangements have been made.' )
	. $h( 'Cancellation Policy:' )
	. $p( 'Because the time of your appointment is reserved just for you, we ask that you call our office 24 hours prior to your appointment if you need to cancel for any reason. For any late cancellations or missed appointments there is a $50 fee that will be charged to you, not your insurance provider.' ),
	1
);
$set(
	$about,
	array(
		'field_pt_hero_image'          => $img( 'hero-about.jpg', 'Two armchairs beside a fireplace in a counseling office' ),
		'field_pt_hero_text'           => "If you are worried about yourself or someone you care about, please contact us.\nWe have flexible day and evening appointments available.\nCall to schedule an appointment.\n(715) 417-3241",
		'field_pt_hero_style'          => 'callout',
		'field_pt_services_heading'    => 'We offer services both in person and virtually',
		'field_pt_services_subheading' => 'What kinds of things can we help with?',
		'field_pt_services'            => implode(
			"\n",
			array(
				'# Individual Therapy',
				'Depression',
				'Anxiety',
				'Trauma',
				'Adjustment Disorders',
				'Obsessive Compulsive Behaviors',
				'Perinatal Mood and Anxiety Disorders',
				'Gender and Sexual Identity',
				'Separation / Divorce',
				'Addiction',
				'Grief and Loss',
				'Bipolar Disorder',
				'Attention Deficit Hyperactive Disorder',
				'Personality Disorders',
				'Parenting Support',
				'Relational Concerns',
				'Healthy Communication',
				'Healthy Boundaries',
				'# Youth Therapy',
				'Emotional Regulation',
				'Attachment',
				'Academic Performance',
				'Self Esteem',
				'Parent-Child Relationships',
				'Online Safety',
				'Healthy Peer Relationships',
				'# Family Therapy',
				'Communication',
				'Conflict Resolution',
				'Stage of Life Adjustments',
				'Blended Family Adjustments',
				'Family Roles',
				'Major Life Changes',
				'Chronic Illness',
				'# Relationship Therapy',
				'Communication',
				'Sex Therapy',
				'Division of Labor',
				'Co-Parenting',
				'Infidelity',
				'Conflict Resolution',
			)
		),
		'field_pt_expect_image'        => $img( 'waiting-room.jpg', 'The Peace Tree Counseling waiting room' ),
		'field_pt_expect_content'      => '<h3>What to Expect...</h3>'
			. '<p>When you call our office to schedule an appointment, we will gather some initial information including your email address. We send you an invitation to join our client portal where you will be able to complete electronic forms prior to your first appointment.</p>'
			. '<p>If you schedule in office, we have a comfortable waiting room with reading material, puzzles, and toys. Your therapist will come and get you at the start of your appointment.</p>'
			. '<p>If you schedule a virtual appointment, you will receive a link by email to join your session.</p>'
			. '<p>Once you are in your session, your therapist will review our confidentiality policies and check to see if you have any questions about the paperwork or process.</p>',
	)
);

$team_page = $page( 'our-team', 'Our Team', 'peacetree-team', '', 2 );
$set(
	$team_page,
	array(
		'field_pt_hero_image' => $img( 'team-group.jpg', 'The Peace Tree Counseling team talking around an outdoor table' ),
	)
);

$resources = $page(
	'resources',
	'Resources',
	'peacetree-standard',
	$h( 'Coming soon...', 2 ) . $h( 'Audio Meditations', 2 ) . $h( 'Blog', 2 ),
	3
);
$set(
	$resources,
	array(
		'field_pt_hero_image' => $img( 'hero-resources.jpg', 'A couch and coffee table in a counseling office' ),
		'field_pt_hero_text'  => 'Resources',
		'field_pt_hero_style' => 'title',
	)
);

$employment = $page(
	'employment',
	'Employment',
	'peacetree-standard',
	$h( 'Master’s Level Clinicians' )
	. $p( 'If you have your master’s degree in and are licensed in the State of Wisconsin as a Licensed Marriage Family Therapist, Licensed Professional Counselor, or Licensed Clinical Social Worker, we would love to talk with you more. We offer flexible W-2 employment and prioritize a collaborative work environment.' )
	. $h( 'Practicum Students' )
	. $p( 'We offer nine and twelve month practicums, where you will gain experience in providing therapy both in co-therapy and independent settings. In addition to one-on-one supervision you will get to participate in group clinical collaboration.' )
	. $h( 'Interested in joining our team?' )
	. $p( 'Send your resume and cover letter to:<br>Peace Tree Counseling<br>PO Box 817<br>Osceola, WI 54020<br>or to: <a href="mailto:main@peacetreecounseling.com">main@peacetreecounseling.com</a>' ),
	4
);
$set(
	$employment,
	array(
		'field_pt_hero_image' => $img( 'hero-employment.jpg', 'The Peace Tree Counseling waiting room' ),
		'field_pt_hero_text'  => 'Join Our Team',
		'field_pt_hero_style' => 'pill',
	)
);

// ---------------------------------------------------------------------------
// Team members
// ---------------------------------------------------------------------------

echo "Seeding team members…\n";

$hero_resources = (int) get_post_meta( $resources, 'hero_image', true );
$hero_home      = (int) get_post_meta( $home, 'hero_image', true );
$hero_amanda    = $img( 'hero-amanda.jpg', 'A couch with pillows and a knit blanket in a counseling office' );

$team = array(
	array(
		'slug'     => 'julie-berosik',
		'name'     => 'Julie Berosik, MS, LMFT',
		'roles'    => 'Mental Health Counselor',
		'headshot' => 'team/julie-berosik.jpg',
		'photo'    => 'team/julie-berosik-profile.jpg',
		'hero'     => $hero_resources,
		'pronouns' => 'She, Her, Hers',
		'interests'   => "Couples\nAddiction\nTrauma\nSevere and Persistent Mental Illness and Co-occurring Disorders",
		'populations' => "Adolescents\nAdults\nCouples\nFamilies",
		'bio'      => array(
			'My career has always focused on helping others celebrate their strengths as they reach for their goals. I utilize a strengths perspective as I assist clients in seeing their true potential while finding and learning to utilize the tools necessary to overcome their adversities. The populations I serve include individuals and couples as well as addiction, trauma, severe and persistent mental illness and co-occurring disorders. Additionally, I provide Substance Use Assessments for individuals. Prior to moving to Wisconsin, I specialized in addiction recovery and severe and persistent mental illness.',
		),
	),
	array(
		'slug'     => 'cody-dexter',
		'name'     => 'Cody Dexter, MS, LMFT',
		'roles'    => 'Mental Health Counselor',
		'headshot' => 'team/cody-dexter.jpg',
		'photo'    => 'team/cody-dexter-profile.jpg',
		'hero'     => $hero_home,
		'pronouns' => 'He, Him, His',
		'interests'   => "Couples and Marriage Counseling\nFamily Dynamics and Issues\nSexual Orientation and Gender Identity\nGrief\nDepression",
		'populations' => "Children\nAdolescents\nAdults\nElders\nFamilies\nCouples",
		'bio'      => array(
			'The way I see it, therapy is a collaborative process, through which individuals, couples, and families can find healing and peace of mind. Therapy is a journey of self-discovery and my job as a therapist is to help facilitate that process. My approach to therapy is an integrative one, focusing on processing one’s thoughts and emotions, learning to access one’s strengths, and developing new skills to assist one on their journey.',
		),
	),
	array(
		'slug'     => 'amanda-downing',
		'name'     => 'Amanda Downing, MA, LMFT',
		'roles'    => "Mental Health Counselor\nClinic Director\nSupervisor",
		'headshot' => 'team/amanda-downing.jpg',
		'photo'    => 'amanda-downing-office.jpg',
		'hero'     => $hero_amanda,
		'pronouns' => 'She, Her, Hers',
		'interests'   => "Relationships, Pre-Marital and Marital Counseling,\nPostpartum Depression and Anxiety,\nPerinatal Mental Health\nAnxiety\nTrauma\nStress Management\nEffective Communication\nChild and Adolescent Behaviors and Parental Support.",
		'populations' => "Children\nAdolescents\nIndividuals\nCouples and Families",
		'modalities'  => "Cognitive Behavioral Therapy (CBT)\nTrauma Focused Cognitive Behavioral Therapy (TF-CBT)\nNarrative Therapy",
		'bio'      => array(
			'I treat anxiety, depression and trauma using a collaborative, strengths-based approach. My clients describe me as compassionate, affirming, and supportive. I am trained in Trauma Focused Cognitive Behavioral Therapy, an approach that addresses trauma symptoms in children. I also have specific training in perinatal mental health, helping pregnant, postpartum individuals and families. I work with couples to improve communication and am trained in the Prepare-Enrich couples inventory. Together we will work to better understand you, your mental health symptoms, and your relationships.',
			'I specialize in working with people who are pregnant or new parents experiencing anxious, overwhelmed or low moods. I can help people adjust to these significant life changes, improve mental health and develop necessary tools and supports. I work with children to process trauma and develop healthy coping tools for anxiety. I work with couples to improve communication, perspective taking and reach compromise.',
			"I became a therapist because I discovered the power of holding space for people when I was a teenager. I am able to see situations from many perspectives and meet people where they are at to help make more holistic changes. Client's can expect a calm, respectful environment as we work toward improved mental health.",
		),
	),
	array(
		'slug'     => 'fran-fehlen',
		'name'     => 'Fran Fehlen',
		'roles'    => 'Office Assistant',
		'headshot' => 'team/fran-fehlen.jpg',
	),
	array(
		'slug'     => 'leann-kuhlmann',
		'name'     => 'LeAnn Kuhlmann',
		'roles'    => 'Office Assistant',
		'headshot' => 'team/leann-kuhlmann.jpg',
	),
	array(
		'slug'     => 'lauren-zakowitz',
		'name'     => 'Lauren Zakowitz, MS, LPC-IT',
		'roles'    => "Mental Health Counselor\nSupervised by Amanda Downing",
		'headshot' => 'team/lauren-zakowitz.jpg',
		'photo'    => 'team/lauren-zakowitz-profile.jpg',
		'hero'     => $hero_amanda,
		'pronouns' => 'She, Her, Hers',
		'interests'   => "Trauma\nIdentity Exploration",
		'populations' => "Adolescents\nAdults\nFamilies\nCouples",
		'note'     => 'Supervised by Amanda Downing, MA, LMFT',
		'bio'      => array(
			'I began my journey in becoming a therapist to give people tools and support, helping them to succeed in creating their ideal life. Therapy is a place where I fully believe people should be able to bring anything they are struggling with, without fear of being judged or devalued in any way, and find support in gaining desired achievements. I enjoy working with a variety of clients including adults, adolescents, couples, families, and LGBTQI+ people. In sessions, I utilize evidence based therapeutic methods including person-centered, cognitive-behavioral therapy, and others. The feedback I have received from previous clients is that they have felt heard, understood, and valued.',
		),
	),
);

foreach ( $team as $order => $m ) {
	$name_only = strtok( $m['name'], ',' );
	$post_id   = (int) wp_insert_post(
		array(
			'post_type'    => 'team_member',
			'post_status'  => 'publish',
			'post_name'    => $m['slug'],
			'post_title'   => $m['name'],
			'post_content' => implode( '', array_map( $p, $m['bio'] ?? array() ) ),
			'menu_order'   => $order,
		)
	);
	$headshot = $img( $m['headshot'], "Portrait of {$name_only}" );
	if ( $headshot ) {
		set_post_thumbnail( $post_id, $headshot );
	}
	$set(
		$post_id,
		array_filter(
			array(
				'field_pt_roles'             => $m['roles'],
				'field_pt_pronouns'          => $m['pronouns'] ?? '',
				'field_pt_profile_photo'     => isset( $m['photo'] ) ? $img( $m['photo'], "Photo of {$name_only}" ) : 0,
				'field_pt_tm_hero_image'     => $m['hero'] ?? 0,
				'field_pt_special_interests' => $m['interests'] ?? '',
				'field_pt_populations'       => $m['populations'] ?? '',
				'field_pt_modalities'        => $m['modalities'] ?? '',
				'field_pt_tm_extra'          => $m['note'] ?? '',
			)
		)
	);
	echo "  + {$m['name']}\n";
}

flush_rewrite_rules();
update_option( 'peacetree_seeded', gmdate( 'c' ) );
echo "Done.\n";
