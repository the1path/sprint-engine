<?php
/**
 * Owner-authored, bundled Gutenberg tutorial.
 *
 * @package SprintEngine
 */

namespace ThePath\SprintEngine\Tutorial;

defined( 'ABSPATH' ) || exit;

/** Supplies the initial copy only; installed posts remain independently editable. */
final class Content {

	/**
	 * Sprint title.
	 *
	 * @return string
	 */
	public static function title() {
		return __( 'Build your first Sprint - Tutorial', 'sprint-engine' );
	}

	/**
	 * Sprint introduction.
	 *
	 * @return string
	 */
	public static function overview() {
		return implode(
			"\n\n",
			array(
				self::paragraph( __( 'Welcome! In this tutorial you\'ll turn one simple idea into a working Sprint. You\'ll plan an outcome, create your Sprint, add three Steps, publish it and experience it yourself.', 'sprint-engine' ) ),
				self::paragraph( __( 'Keep this tutorial open in one browser tab as you work in the WordPress admin in another. Take your time, your place is saved when you complete each tutorial Step, so you can return later.', 'sprint-engine' ) ),
				self::paragraph( __( '<strong>This tutorial is available only to WordPress administrators.</strong> The Sprint you build is your own and uses the usual access settings for your site.', 'sprint-engine' ) ),
			)
		);
	}

	/**
	 * Tutorial-only plain text for Core completion.
	 *
	 * @return string
	 */
	public static function completion() {
		return implode(
			"\n\n",
			array(
				__( 'You\'ve built your first Sprint — congratulations!', 'sprint-engine' ),
				__( 'You started with a goal, turned it into three practical Steps, published your Sprint and experienced the finished journey. Your Sprint is ready for you to keep developing and share with the people it\'s intended for.', 'sprint-engine' ),
				__( 'Keep this tutorial as a reference for as long as it helps, or remove it when you\'re ready.', 'sprint-engine' ),
				__( 'Coming soon: Sprint Engine Pro will add more ways to capture participants\' responses, build Workbooks and create richer journeys.', 'sprint-engine' ),
			)
		);
	}

	/**
	 * Ordered Step definitions.
	 *
	 * @return array
	 */
	public static function steps() {
		return array(
			array(
				'title' => __( 'Decide what your Sprint will achieve', 'sprint-engine' ),
				'stage' => __( 'Plan', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'Every good Sprint leads to a clear outcome. Start by choosing what a participant should be able to achieve or create by completing your Sprint.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								self::item( __( 'Write down the words “By the end of this Sprint, my participant will have…” and finish the sentence. For example, if you\'re creating an onboarding Sprint for a new member, client or employee: “Everything they need to get started, understand what\'s expected of them and take their first meaningful action.”<br>', 'sprint-engine' ) ),
								self::item(
									__( 'Break that outcome down into three small, achievable actions. Each action will become a Step in your Sprint. For our onboarding example, these could be: <br>', 'sprint-engine' ),
									self::list_block(
										false,
										array(
											self::item( __( '<strong>Get to know us</strong> - Discover who we are, what we do and what you can expect.', 'sprint-engine' ) ),
											self::item( __( '<strong>Get set up</strong> - Access the tools, information and resources you need.', 'sprint-engine' ) ),
											self::item( __( '<strong>Take your first action</strong> - Complete a simple task that gets you started.<br><br>Write down a short title for each of your three Steps. Don\'t worry about creating the content just yet, we\'ll do that shortly.<br>', 'sprint-engine' ) ),
										),
										true
									)
								),
								/* translators: %s: Site-relative WordPress administration URL. */
								self::item( sprintf( __( 'Keep this tutorial open. Select <a href="%s" target="_blank" rel="noopener noreferrer">Open WordPress admin (opens in a new tab)</a> to open your site\'s administration area.', 'sprint-engine' ), esc_url( wp_make_link_relative( admin_url() ) ) ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'You have one clear outcome and three Step titles, with WordPress admin open in another tab.', 'sprint-engine' ) ),
						self::paragraph( '' ),
					)
				),
			),
			array(
				'title' => __( 'Create your Sprint and its Start screen', 'sprint-engine' ),
				'stage' => __( 'Build', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'Your Start screen introduces your Sprint before someone selects Start Sprint. Let\'s create it now.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								/* translators: %s: Site-relative Add New Sprint URL. */
								self::item( sprintf( __( 'In your admin tab, go to Sprints → Add New Sprint, or select <a href="%s" target="_blank" rel="noopener noreferrer">Create a new Sprint (opens in a new tab)</a> here.<br>', 'sprint-engine' ), esc_url( wp_make_link_relative( admin_url( 'post-new.php?post_type=sprint_engine_sprint' ) ) ) ) ),
								self::item( __( 'Close WordPress\'s welcome guide if it appears, then give your new Sprint a title. In the main block editor directly beneath the title, write a short introduction: who it\'s for, what they\'ll achieve and anything they need to get started. You can add other useful blocks here, such as a video or audio, if they help.<br>', 'sprint-engine' ) ),
								self::item( __( 'Find the <strong>Meta Boxes</strong> panel below the editor. If it\'s closed, expand it first. Within the Meta Boxes panel you will see <em>Sprint Setup</em>, <em>Sprint Structure</em> and <em>Runner URL</em>. If you have Sprint Engine Pro installed, you will also see <em>Recommended next Sprint</em>. Look at <em>Sprint Setup</em> to see the Start screen guidance. Then look at <em>Sprint Structure</em>, this is where you\'ll add a duration (optional), Steps and there is Completion screen area where you\'ll choose what to show participants at the end of your Sprint. We\'ll return to those as we build. If a widget is collapsed, expand its heading.<br>', 'sprint-engine' ) ),
								self::item( __( '<strong>Optional</strong>: in the editor’s Sprint settings sidebar, select the Set featured image button. A wide image around 1600 × 700px (16:7) is a useful starting point. Keep the important part centred because the image is cropped differently on smaller screens.<br>', 'sprint-engine' ) ),
								self::item( __( '<strong>Click on Save draft</strong>. This will enable the Sprint structure area to allow you to add Steps, which we will tackle in the next Step.', 'sprint-engine' ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'Your new Sprint is saved as a draft with a title and Start screen introduction.', 'sprint-engine' ) ),
					)
				),
			),
			array(
				'title' => __( 'Add and arrange your three Steps', 'sprint-engine' ),
				'stage' => __( 'Build', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'Your Sprint needs a clear path. The order you choose here is the order participants will follow.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								self::item( __( 'Your <em>Sprint Structure</em> builder should now be available, if not then remember to save your Sprint as a draft to unlock this area.<br>', 'sprint-engine' ) ),
								self::item( __( 'Next to <em>New Step title</em>, enter the first title you planned and select <em>Add Step</em>. Repeat for the other two titles. You now have three draft Steps attached to your Sprint.<br>', 'sprint-engine' ) ),
								self::item( __( 'If needed, drag the Steps into the order you want.<br>', 'sprint-engine' ) ),
								self::item( __( 'Click on <strong>Save order</strong>.<br>', 'sprint-engine' ) ),
								self::item( __( 'Select Edit beside your first Step. You\'ll need this screen for the next Step.', 'sprint-engine' ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'Your three draft Steps appear in the right order, you\'ve saved the order and you\'re looking at the editor for Step 1.', 'sprint-engine' ) ),
					)
				),
			),
			array(
				'title' => __( 'Write and publish your Steps', 'sprint-engine' ),
				'stage' => __( 'Author', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'You\'re now editing the first Step. Each Step should be a logical progression that contributes to the overall completion of the Sprint\'s outcome.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								self::item( __( 'Under your Step title, write a short explanation of what to do. Use headings, lists, video, audio etc if helpful, and finish with a clear description of what “done” looks like. Use the three actions you planned in Step 1.<br>', 'sprint-engine' ) ),
								self::item( __( 'Below the editor, in Meta Boxes, find <em>Step mode</em>. Choose Task when the Step asks someone to take action, or Content when it\'s mainly something to read. Stage label and Estimated minutes are optional.<br>', 'sprint-engine' ) ),
								self::item( __( 'When the first Step is ready, <strong>click on Publish</strong> and confirm if prompted. Then select ← Back to Sprint to return to your main Sprint editor.<br>', 'sprint-engine' ) ),
								self::item( __( 'Open the next Step from Sprint structure. Write and publish it too, then repeat for the final Step.', 'sprint-engine' ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'All three Steps contain useful instructions and have been published.', 'sprint-engine' ) ),
					)
				),
			),
			array(
				'title' => __( 'Finish the setup and launch your Sprint', 'sprint-engine' ),
				'stage' => __( 'Prepare', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'Your Steps are ready. Now choose what participants see at the end and make your Sprint available to run.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								self::item( __( 'Return to your Sprint editor. In <em>Sprint Structure</em>, check that all three Steps show as published and appear in the order you want.<br>', 'sprint-engine' ) ),
								self::item( __( 'Find <em>Completion screen</em> within <em>Sprint structure</em>. Write a short Completion message that recognises what someone has achieved - for example: “You now have everything you need to get started and take <em>XYZ </em>action!”<br>', 'sprint-engine' ) ),
								self::item( __( 'If you\'d like to offer a next action, add both a <em>CTA button</em> label and a <em>CTA URL</em>. For example, link to a next step on your website or another helpful page. This button is optional; leave both fields blank if you don\'t need it.<br>', 'sprint-engine' ) ),
								self::item( __( 'Check/Select <em>Launchable</em> in the <em>Sprint structure</em> widget. Then <strong>Publish </strong>your Sprint, confirming if prompted. If WordPress shows a warning, follow the message and save again once it\'s resolved.<br>', 'sprint-engine' ) ),
								self::item( __( 'After publishing, reload/refresh the editor. In <em>Runner URL</em>, review the automatically generated link. You can change the slug if you\'d like a different address - save and reload to update the link. When everything is ready, the <em>View Runner</em> button will be available.', 'sprint-engine' ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'Your Sprint is Published and Launchable, and you can select View Runner.', 'sprint-engine' ) ),
					)
				),
			),
			array(
				'title' => __( 'Experience the Sprint you\'ve built', 'sprint-engine' ),
				'stage' => __( 'Experience', 'sprint-engine' ),
				'body'  => implode(
					"\n\n",
					array(
						self::paragraph( __( 'You\'ve built your first Sprint, woohoo! Now go through it yourself and see how your content guides someone from beginning to end.', 'sprint-engine' ) ),
						self::heading( __( 'Your task', 'sprint-engine' ) ),
						self::list_block(
							true,
							array(
								self::item( __( 'From your Sprint editor, select <em>View Runner</em>. The Runner is the focused, step-by-step experience people use to follow your Sprint. Read the Start screen you created and select <strong>Start Sprint</strong>.<br>', 'sprint-engine' ) ),
								self::item( __( 'Follow the instructions in your first Step. When you\'re done, select Complete &amp; Continue. Continue through the other Steps in the same way.<br>', 'sprint-engine' ) ),
								/* translators: %s: Site-relative My Sprints URL. */
								self::item( sprintf( __( 'If you need to stop partway through, select <strong>Save &amp; Exit</strong> at the top of the Runner. You can return through the same Runner URL or <a href="%s" target="_blank" rel="noopener noreferrer">My Sprints (opens in a new tab)</a> and carry on where you stopped.<br>', 'sprint-engine' ), esc_url( wp_make_link_relative( \ThePath\SprintEngine\Dashboard\Routes::url() ) ) ) ),
								self::item( __( 'Complete your last Step and read the Completion screen you created. If there\'s anything you\'d like to improve, you can edit your Sprint and add your improvements.', 'sprint-engine' ) ),
							)
						),
						self::heading( __( 'You’re ready to continue when…', 'sprint-engine' ) ),
						self::paragraph( __( 'You\'ve run all the way through the Sprint you created and reached its completion screen. Select Complete Sprint on this tutorial Step to finish the tutorial too.', 'sprint-engine' ) ),
					)
				),
			),
		);
	}

	/**
	 * Allow the inline formatting present in the authored text.
	 *
	 * @param string $text Translatable inline HTML.
	 * @return string
	 */
	private static function inline( $text ) {
		return wp_kses(
			$text,
			array(
				'strong' => array(),
				'em'     => array(),
				'br'     => array(),
				'a'      => array(
					'href'   => true,
					'target' => true,
					'rel'    => true,
				),
			)
		);
	}

	/**
	 * Serialize a native paragraph.
	 *
	 * @param string $text Paragraph text.
	 * @return string
	 */
	private static function paragraph( $text ) {
		return "<!-- wp:paragraph -->\n<p>" . self::inline( $text ) . "</p>\n<!-- /wp:paragraph -->";
	}

	/**
	 * Serialize a heading below the Runner Step title.
	 *
	 * @param string $text Heading text.
	 * @return string
	 */
	private static function heading( $text ) {
		$class = self::block_class( 'heading' );
		return '<!-- wp:heading {"level":3} -->' . "\n<h3" . $class . '>' . esc_html( $text ) . "</h3>\n<!-- /wp:heading -->";
	}

	/**
	 * Serialize a native list, including inside a list item.
	 *
	 * @param bool     $ordered Whether the list is numbered.
	 * @param string[] $items   Serialized items.
	 * @param bool     $nested  Whether the list is inside another list item.
	 * @return string
	 */
	private static function list_block( $ordered, $items, $nested = false ) {
		$tag   = $ordered ? 'ol' : 'ul';
		$attrs = $ordered ? ' {"ordered":true}' : '';
		$gap   = self::has_list_item_blocks() ? "\n\n" : '';
		$html  = '<' . $tag . self::block_class( 'list' ) . '>' . implode( $gap, $items ) . '</' . $tag . '>';
		// WordPress 6.0 stores nested lists inline inside the parent List block.
		return $nested && ! self::has_list_item_blocks() ? $html : '<!-- wp:list' . $attrs . " -->\n" . $html . "\n<!-- /wp:list -->";
	}

	/**
	 * Serialize a list item and its optional nested list.
	 *
	 * @param string $text   Item text.
	 * @param string $nested Serialized child list.
	 * @return string
	 */
	private static function item( $text, $nested = '' ) {
		$html = '<li>' . self::inline( $text ) . $nested . '</li>';
		return self::has_list_item_blocks() ? "<!-- wp:list-item -->\n" . $html . "\n<!-- /wp:list-item -->" : $html;
	}

	/**
	 * Whether native lists use List Item child blocks.
	 *
	 * @return bool
	 */
	private static function has_list_item_blocks() {
		return \WP_Block_Type_Registry::get_instance()->is_registered( 'core/list-item' );
	}

	/**
	 * Add the native class only on versions whose editor saves it.
	 *
	 * @param string $name Core block name without its namespace.
	 * @return string
	 */
	private static function block_class( $name ) {
		$type = \WP_Block_Type_Registry::get_instance()->get_registered( 'core/' . $name );
		return block_has_support( $type, array( 'className' ), true ) ? ' class="wp-block-' . $name . '"' : '';
	}
}
