<?php
/**
 * Imports the projects (content/projects/*.json), the articles
 * (content/insights/*.json), their images (content/media/) and the legal and
 * Simple Mail pages (content/pages/) into WordPress.
 *
 * On the computer the site is exported from (see static-export.py), from the WordPress folder:
 *
 *   wp eval-file wp-content/themes/Wesponsive-2026/content/import.php
 *
 * It is safe to run again. Entries are matched by slug and images by the file
 * they came from, so nothing is created twice. An entry whose JSON and images
 * have not changed since the last run is left alone, which keeps edits made in
 * the WordPress editor. To overwrite those edits with the files, add "force":
 *
 *   wp eval-file wp-content/themes/Wesponsive-2026/content/import.php force
 *
 * Images are stored as WebP where the server can write it. Images from an earlier
 * run that are still JPEG are converted once; the original files stay.
 *
 * It also moves the old entries whose title starts with "Sample: " to the trash.
 *
 * @package Wesponsive
 */

if ( 'cli' !== PHP_SAPI || ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

if ( ! class_exists( 'Wesponsive_Import' ) ) :

	class Wesponsive_Import {

		/** Raise when the generated blocks change, so unchanged JSON is imported again. */
		const VERSION = 1;

		/** Display order of the projects. Others follow, by slug. */
		const ORDER = array( 'burpi', 'hourly', 'ecg-insight', 'prestroll', 'magzera', 'mutoumise', 'super-nails', 'hey-noodles', 'poetry-out-loud' );

		private $dir;
		private $force;
		private $errors = 0;

		public function __construct( $dir, $force ) {
			$this->dir   = untrailingslashit( $dir );
			$this->force = $force;
		}

		public function run() {
			// WP-CLI runs without a user, and WordPress would then filter the content. Act as an administrator.
			$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
			if ( ! $admins ) {
				$this->fail( 'No administrator account found.' );
				return false;
			}
			$previous_user = get_current_user_id();
			wp_set_current_user( (int) $admins[0] );
			// Still filtered where DISALLOW_UNFILTERED_HTML is set. Everything below is escaped as it is built.
			kses_remove_filters();

			$projects = $this->read( 'projects' );
			uksort( $projects, static function ( $a, $b ) {
				$ia = array_search( $a, self::ORDER, true );
				$ib = array_search( $b, self::ORDER, true );
				return array( false === $ia ? 99 : $ia, $a ) <=> array( false === $ib ? 99 : $ib, $b );
			} );
			$n = 0;
			foreach ( $projects as $slug => $data ) {
				$this->project( $slug, $data, ++$n );
			}
			// After the projects, so that links to them resolve.
			foreach ( $this->read( 'insights' ) as $slug => $data ) {
				$this->insight( $slug, $data );
			}
			$this->pages();
			$this->convert_images();
			$this->trash_samples();

			wp_set_current_user( $previous_user );
			kses_init();
			$this->say( $this->errors ? sprintf( 'Finished with %d problem(s), see above.', $this->errors ) : 'Done.' );
			return ! $this->errors;
		}

		private function say( $line ) {
			echo $line . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- terminal output.
		}

		private function fail( $line ) {
			$this->errors++;
			$this->say( '  ! ' . $line );
		}

		/** JSON files of one folder: slug => data. */
		private function read( $folder ) {
			$out = array();
			foreach ( (array) glob( $this->dir . '/' . $folder . '/*.json' ) as $file ) {
				$data = json_decode( file_get_contents( $file ), true );
				if ( ! is_array( $data ) || empty( $data['title'] ) ) {
					$this->fail( basename( $file ) . ' is not valid JSON or has no title; skipped.' );
					continue;
				}
				$slug         = sanitize_title( empty( $data['slug'] ) ? basename( $file, '.json' ) : $data['slug'] );
				$out[ $slug ] = $data;
			}
			return $out;
		}

		/* ---------- Entries ---------- */

		private function project( $slug, $data, $order ) {
			$media = array( $slug . '/cover.jpg' );
			foreach ( $data['body'] as $block ) {
				foreach ( 'pair' === $block['type'] ? $block['files'] : array( $block ) as $image ) {
					if ( ! empty( $image['file'] ) ) {
						$media[] = $slug . '/' . $image['file'];
					}
				}
			}
			$this->save( 'ws_case', $slug, $data, $media, array(
				'menu_order' => $order,
				// One minute apart, newest first: the same order wherever posts sort by date.
				'post_date'  => sprintf( '2026-12-01 09:%02d:00', max( 0, 59 - $order ) ),
			), array(
				'ws_case_client'    => $data['client'] ?? '',
				'ws_case_year'      => $data['year'] ?? '',
				'ws_case_url'       => $data['url'] ?? '',
				'ws_case_app_store' => $data['app_store'] ?? '',
				'ws_case_kind'      => $data['kind'] ?? '',
				'ws_case_platform'  => implode( "\n", $data['platform'] ?? array() ),
				'ws_case_credits'   => implode( "\n", $data['credits'] ?? array() ),
				'ws_case_color'     => $data['color'] ?? '',
			), function ( $id ) use ( $data ) {
				$terms = array();
				foreach ( $data['services'] ?? array() as $service ) {
					$term = get_term_by( 'slug', $service, 'ws_service' );
					if ( $term ) {
						$terms[] = $term->term_id;
					} else {
						$this->fail( 'Unknown service: ' . $service );
					}
				}
				wp_set_object_terms( $id, $terms, 'ws_service' );
			} );
		}

		private function insight( $slug, $data ) {
			$media = array();
			if ( ! empty( $data['cover'] ) ) {
				$media[] = $data['cover'];
			}
			foreach ( $data['body'] as $block ) {
				foreach ( 'pair' === $block['type'] ? $block['files'] : array( $block ) as $image ) {
					if ( ! empty( $image['file'] ) ) {
						$media[] = $this->insight_file( $slug, $image['file'] );
					}
				}
			}
			$fields = array();
			if ( ! empty( $data['date'] ) && strtotime( $data['date'] ) ) {
				$fields['post_date'] = gmdate( 'Y-m-d H:i:s', strtotime( $data['date'] . ( strlen( $data['date'] ) > 10 ? '' : ' 09:00:00' ) . ' UTC' ) );
			}
			$this->save( 'post', $slug, $data, $media, $fields, array(), function ( $id ) use ( $data ) {
				if ( empty( $data['category'] ) ) {
					return;
				}
				$term = get_term_by( 'name', $data['category'], 'category' );
				$term = $term ? $term->term_id : wp_create_category( $data['category'] );
				if ( $term && ! is_wp_error( $term ) ) {
					wp_set_post_categories( $id, array( (int) $term ) );
				}
			} );
		}

		/** Article images name their folder ("burpi/01-x.jpg"); without one it is the article's own. */
		private function insight_file( $slug, $file ) {
			return false === strpos( $file, '/' ) ? $slug . '/' . $file : $file;
		}

		/** Create or update one entry. $media: files under content/media it uses, its cover first if it has one. */
		private function save( $type, $slug, $data, $media, $fields, $meta, $terms ) {
			$found = get_posts( array( 'post_type' => $type, 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => 1 ) );
			$id    = $found ? $found[0]->ID : 0;

			$hash = md5( self::VERSION . wp_json_encode( array( $data, $fields, $meta ) ) );
			foreach ( $media as $file ) {
				$path = $this->dir . '/media/' . $file;
				$hash = md5( $hash . $file . ( is_file( $path ) ? md5_file( $path ) : '' ) );
			}
			if ( $id && ! $this->force && get_post_meta( $id, '_ws_import_hash', true ) === $hash ) {
				$this->say( sprintf( '= %s: unchanged', $data['title'] ) );
				return;
			}
			$errors = $this->errors;
			$this->say( sprintf( '%s %s', $id ? '~' : '+', $data['title'] ) );

			$post = array_merge( array(
				'post_type'    => $type,
				'post_name'    => $slug,
				'post_title'   => $data['title'],
				'post_excerpt' => $data['excerpt'] ?? '',
				'post_content' => '',
			), $fields );
			if ( isset( $post['post_date'] ) ) {
				$post['post_date_gmt'] = get_gmt_from_date( $post['post_date'] );
				$post['edit_date']     = true;
			}
			if ( ! $id ) {
				// The images attach to it, so it has to exist first. A draft until its content is in.
				$id = wp_insert_post( wp_slash( array( 'post_status' => 'draft' ) + $post ), true );
				if ( is_wp_error( $id ) ) {
					$this->fail( $id->get_error_message() );
					return;
				}
				$post['post_status'] = 'publish';
			}

			$post['ID']           = $id;
			$post['post_content'] = $this->blocks( $data, 'post' === $type ? '' : $slug, $slug, $id );
			$saved                = wp_update_post( wp_slash( $post ), true );
			if ( is_wp_error( $saved ) ) {
				$this->fail( $saved->get_error_message() );
				return;
			}
			clean_post_cache( $id );
			if ( get_post_field( 'post_content', $id, 'raw' ) !== $post['post_content'] ) {
				$this->fail( 'A filter on this site changed the content while saving. Check it in the editor.' );
			}

			foreach ( $meta as $key => $value ) {
				if ( '' === $value ) {
					delete_post_meta( $id, $key );
				} else {
					update_post_meta( $id, $key, wp_slash( $value ) );
				}
			}
			$terms( $id );

			$cover = 'post' === $type ? ( $data['cover'] ?? '' ) : $slug . '/cover.jpg';
			if ( $cover ) {
				$image = $this->media( $cover, $data['cover_alt'] ?? $data['title'], $id );
				if ( $image ) {
					set_post_thumbnail( $id, $image );
				}
			}
			// With a problem the hash stays old, so the next run tries again.
			if ( $errors === $this->errors ) {
				update_post_meta( $id, '_ws_import_hash', $hash );
			}
		}

		/** content/pages/a.html is /a/ and content/pages/a/b.html is /a/b/. The first line holds title, excerpt and date. */
		private function pages() {
			global $wpdb;
			$files = array_merge( glob( $this->dir . '/pages/*.html' ), glob( $this->dir . '/pages/*/*.html' ) ); // Parents first.
			foreach ( $files as $file ) {
				$path = substr( $file, strlen( $this->dir . '/pages/' ), -5 );
				$text = file_get_contents( $file );
				if ( ! preg_match( '/^<!-- (\{.*\}) -->\n(.*)$/s', $text, $m ) || ! ( $data = json_decode( $m[1], true ) ) ) {
					$this->fail( $path . '.html has no valid first line; skipped.' );
					continue;
				}
				$page   = get_page_by_path( $path );
				$parent = strpos( $path, '/' ) ? get_page_by_path( dirname( $path ) ) : null;
				$id     = wp_insert_post( wp_slash( array(
					'ID'             => $page ? $page->ID : 0,
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_name'      => basename( $path ),
					'post_parent'    => $parent ? $parent->ID : 0,
					'post_title'     => $data['title'],
					'post_excerpt'   => $data['excerpt'],
					'post_content'   => trim( $m[2] ) ? "<!-- wp:html -->\n" . trim( $m[2] ) . "\n<!-- /wp:html -->" : '',
					'comment_status' => 'closed',
				) ), true );
				if ( is_wp_error( $id ) ) {
					$this->fail( $path . ': ' . $id->get_error_message() );
					continue;
				}
				// The page prints this date. WordPress would set it to now.
				$date = $data['updated'] . ' 12:00:00';
				$wpdb->update( $wpdb->posts, array( 'post_modified' => $date, 'post_modified_gmt' => $date ), array( 'ID' => $id ) );
				clean_post_cache( $id );
				if ( 'privacy-policy' === $path ) {
					update_option( 'wp_page_for_privacy_policy', $id );
				}
				$this->say( 'page: /' . $path . '/' );
			}
		}

		private function trash_samples() {
			foreach ( get_posts( array( 'post_type' => array( 'ws_case', 'post' ), 'post_status' => 'any', 'numberposts' => -1, 's' => 'Sample:' ) ) as $post ) {
				if ( 0 === strpos( $post->post_title, 'Sample: ' ) && wp_trash_post( $post->ID ) ) {
					$this->say( '- ' . $post->post_title . ': moved to the trash' );
				}
			}
		}

		/* ---------- Images ---------- */

		/**
		 * The media library ID of a file under content/media. Copied in once; when the
		 * file changes, the same library item gets the new image.
		 */
		private function media( $file, $alt, $parent ) {
			$path = $this->dir . '/media/' . $file;
			if ( ! is_file( $path ) ) {
				$this->fail( 'Missing image: ' . $file );
				return 0;
			}
			$hash  = md5_file( $path );
			$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_ws_import_source', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$id    = $found ? (int) $found[0] : 0;

			if ( ! $id || get_post_meta( $id, '_ws_import_hash', true ) !== $hash || ! is_file( (string) get_attached_file( $id ) ) ) {
				$upload = wp_upload_bits( str_replace( '/', '-', $file ), null, file_get_contents( $path ) );
				if ( ! empty( $upload['error'] ) ) {
					$this->fail( $file . ': ' . $upload['error'] );
					return 0;
				}
				$type = wp_check_filetype( $upload['file'] );
				if ( $id ) {
					$old = get_attached_file( $id );
					wp_delete_attachment_files( $id, wp_get_attachment_metadata( $id ), get_post_meta( $id, '_wp_attachment_backup_sizes', true ), $old );
					update_attached_file( $id, $upload['file'] );
					$this->say( '    image replaced: ' . $file );
				} else {
					$id = wp_insert_attachment( wp_slash( array(
						'post_title'     => ucfirst( str_replace( array( '/', '-' ), ' ', preg_replace( '/\.\w+$/', '', $file ) ) ),
						'post_mime_type' => $type['type'],
					) ), $upload['file'], $parent, true );
					if ( is_wp_error( $id ) ) {
						$this->fail( $file . ': ' . $id->get_error_message() );
						return 0;
					}
					update_post_meta( $id, '_ws_import_source', $file );
					$this->say( '    image added: ' . $file );
				}
				wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
				update_post_meta( $id, '_ws_import_hash', $hash );
			}
			update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( sanitize_text_field( $alt ) ) );
			return $id;
		}

		/**
		 * Images of an earlier run that are still JPEG, while the site now stores WebP: convert
		 * them, point the entries at the new file and delete the old sizes. The original stays.
		 */
		private function convert_images() {
			$formats = wp_get_image_editor_output_format( '', 'image/jpeg' );
			if ( 'image/webp' !== ( $formats['image/jpeg'] ?? '' ) ) {
				return;
			}
			global $wpdb;
			foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_ws_import_source' ) ) as $id ) { // phpcs:ignore WordPress.DB.SlowDBQuery
				$file = (string) get_attached_file( $id );
				if ( ! preg_match( '/\.jpe?g$/i', $file ) || ! is_file( $file ) ) {
					continue;
				}
				$old_url  = wp_get_attachment_url( $id );
				$old_meta = wp_get_attachment_metadata( $id );
				wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
				if ( ! preg_match( '/\.webp$/', (string) get_attached_file( $id ) ) ) {
					$this->fail( 'Could not convert ' . basename( $file ) );
					continue;
				}
				foreach ( $old_meta['sizes'] ?? array() as $size ) {
					wp_delete_file( dirname( $file ) . '/' . $size['file'] );
				}
				// Straight in the table: an edit made in the editor keeps its date and gets no revision.
				$like = '%' . $wpdb->esc_like( $old_url ) . '%';
				foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_type <> 'revision' AND post_content LIKE %s", $like ) ) as $post_id ) {
					$wpdb->query( $wpdb->prepare( "UPDATE $wpdb->posts SET post_content = REPLACE( post_content, %s, %s ) WHERE ID = %d", $old_url, wp_get_attachment_url( $id ), $post_id ) );
					clean_post_cache( (int) $post_id );
				}
				$this->say( '    converted to WebP: ' . basename( $file ) );
			}
		}

		/* ---------- Blocks ---------- */

		/** $folder: media folder of a project; empty for an article, whose files may name their own. */
		private function blocks( $data, $folder, $slug, $id ) {
			$out = array();
			foreach ( $data['body'] as $block ) {
				switch ( $block['type'] ) {
					case 'p':
						$out[] = "<!-- wp:paragraph -->\n<p>" . $this->text( $block ) . "</p>\n<!-- /wp:paragraph -->";
						break;
					case 'h':
						$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $this->text( $block ) . "</h2>\n<!-- /wp:heading -->";
						break;
					case 'list':
						$items = '';
						foreach ( $block['items'] as $item ) {
							$items .= "<!-- wp:list-item -->\n<li>" . $this->text( is_array( $item ) ? $item : array( 'text' => $item ) ) . "</li>\n<!-- /wp:list-item -->";
						}
						$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $items . "</ul>\n<!-- /wp:list -->";
						break;
					case 'image':
						$out[] = $this->image( $block, $folder, $slug, $id );
						break;
					case 'pair':
						$columns = '';
						foreach ( $block['files'] as $image ) {
							$columns .= "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $this->image( $image, $folder, $slug, $id ) . "</div>\n<!-- /wp:column -->";
						}
						$out[] = "<!-- wp:columns -->\n<div class=\"wp-block-columns\">" . $columns . "</div>\n<!-- /wp:columns -->";
						break;
					default:
						$this->fail( 'Unknown block type: ' . $block['type'] );
				}
			}
			return implode( "\n\n", array_filter( $out ) );
		}

		private function image( $image, $folder, $slug, $id ) {
			$alt = $image['alt'] ?? '';
			$aid = $this->media( $folder ? $folder . '/' . $image['file'] : $this->insight_file( $slug, $image['file'] ), $alt, $id );
			if ( ! $aid ) {
				return '';
			}
			$caption = empty( $image['caption'] ) ? '' : '<figcaption class="wp-element-caption">' . $this->text( array( 'text' => $image['caption'] ) ) . '</figcaption>';
			return sprintf(
				"<!-- wp:image {\"id\":%1\$d,\"sizeSlug\":\"full\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-full\"><img src=\"%2\$s\" alt=\"%3\$s\" class=\"wp-image-%1\$d\"/>%4\$s</figure>\n<!-- /wp:image -->",
				$aid,
				esc_url( wp_get_attachment_url( $aid ) ),
				esc_attr( $alt ),
				$caption
			);
		}

		/** Escaped text. With "project" set, that project's name links to its case (or a link follows the text). */
		private function text( $block ) {
			$text = esc_html( $block['text'] );
			if ( empty( $block['project'] ) ) {
				return $text;
			}
			$case = get_page_by_path( $block['project'], OBJECT, 'ws_case' );
			if ( ! $case ) {
				$this->fail( 'Unknown project: ' . $block['project'] );
				return $text;
			}
			$name = esc_html( $case->post_title );
			$link = '<a href="' . esc_url( get_permalink( $case ) ) . '">' . $name . '</a>';
			$at   = strpos( $text, $name );
			return false === $at ? $text . ' ' . $link : substr_replace( $text, $link, $at, strlen( $name ) );
		}
	}

endif;

$wesponsive_import = new Wesponsive_Import(
	defined( 'WESPONSIVE_IMPORT_DIR' ) ? WESPONSIVE_IMPORT_DIR : __DIR__,
	in_array( 'force', isset( $args ) ? (array) $args : array(), true )
);
if ( ! $wesponsive_import->run() && defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::halt( 1 );
}
