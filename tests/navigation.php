<?php
// Run with wp eval-file tests/navigation.php on a local WordPress test site.
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() ) {
	exit;
}

$posts = array();
$check = static function ( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
};
$fixture = static function ( $roots ) use ( &$posts, $check ) {
	$id = wp_insert_post( array(
		'post_title'     => 'Riot navigation test',
		'post_status'    => 'publish',
		'comment_status' => 'open',
	) );
	$check( $id, 'Could not create test post.' );
	$posts[] = $id;
	for ( $i = 0; $i < $roots; ++$i ) {
		$check( wp_insert_comment( array(
			'comment_post_ID'  => $id,
			'comment_content'  => "Thread $i",
			'comment_approved' => 1,
		) ), 'Could not create test thread.' );
	}
	return $id;
};

$original = $_GET;
try {
	$_GET = array( 'riot_order' => 'oldest', 'riot_cursor' => '' );
	$id = $fixture( 0 );
	$queries = 0;
	$watch = static function () use ( &$queries ) {
		++$queries;
	};
	add_action( 'pre_get_comments', $watch );
	try {
		$html = riot_comments_discussion( $id );
	} finally {
		remove_action( 'pre_get_comments', $watch );
	}
	$check( 0 === $queries, 'Empty discussion ran a comment query.' );
	$check( false !== strpos( $html, 'id="riot-form"' ), 'Empty discussion lost its form.' );
	$check( ! preg_match( '/href="[^"]*riot_/', $html ), 'Empty discussion exposed a query link.' );

	$_GET = array();
	$id = $fixture( 1 );
	$parent = get_comments( array( 'post_id' => $id, 'number' => 1 ) )[0];
	wp_insert_comment( array(
		'comment_post_ID'  => $id,
		'comment_parent'   => $parent->comment_ID,
		'comment_content'  => 'Nested reply',
		'comment_approved' => 1,
	) );
	$html = riot_comments_discussion( $id );
	$check( false === strpos( $html, 'data-sort=' ), 'A reply made one thread sortable.' );
	$check( 2 === substr_count( $html, 'data-reply=' ), 'Reply links missing.' );
	$check( 4 === substr_count( $html, 'rel="nofollow"' ), 'Check permalink and reply attributes.' );

	$html = riot_comments_discussion( $fixture( 10 ) );
	$check( 2 === substr_count( $html, 'data-sort=' ), 'Missing sort controls.' );
	$check( false === strpos( $html, 'riot_cursor' ), 'Ten threads exposed an empty cursor.' );
	$check( false === strpos( $html, 'riot_order=newest' ), 'Newest should use the article URL.' );

	$id = $fixture( 11 );
	$page = riot_comments_page( $id, 'oldest' );
	$check( ! empty( $page['cursor'] ), 'Missing next page.' );
	$_GET = array( 'riot_order' => 'oldest', 'riot_cursor' => $page['cursor'] );
	$html = riot_comments_discussion( $id );
	$check( 1 === substr_count( $html, 'data-comment-id=' ), 'Expected one last thread.' );
	$check( false !== strpos( $html, 'class="riot-all"' ), 'Missing return to all comments.' );
	$check( false === strpos( $html, 'class="riot-more"' ), 'Last page exposed another page.' );
} finally {
	$_GET = $original;
	foreach ( $posts as $id ) {
		wp_delete_post( $id, true );
	}
}
WP_CLI::success( 'Verified Riot comment navigation.' );
