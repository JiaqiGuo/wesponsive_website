<?php
/**
 * Simple Mail — our free WordPress plugin, and the help we sell with it.
 * Styles: assets/css/parts/mail.css.
 *
 * @package Wesponsive
 */

get_header();

get_template_part( 'template-parts/pagehead', null, array(
	'title'  => 'Fix WordPress email, step by step',
	'lead'   => 'Wesponsive Simple Mail SMTP sends your site’s email through a real mail server or email service, shows what happened to each one, and tells you in plain words what to do when something fails.',
	'crumbs' => array( array( 'Simple Mail', '' ) ),
) );

$ws_images = get_template_directory_uri() . '/assets/images/';
?>

<section class="ws-mail-top">
	<div class="ws-wrap">
		<div class="ws-actions">
			<a class="ws-btn ws-btn--primary" href="#setup-help">Let us set it up, $99</a>
			<a class="ws-link" href="#plugin">See what it does <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
		<p class="ws-mail-note">The plugin is free. It is waiting for review at WordPress.org, and the download link will appear here once it is approved.</p>
		<img class="ws-mail-shot" src="<?php echo esc_url( $ws_images . 'simple-mail-overview.webp' ); ?>" width="1280" height="900" fetchpriority="high" alt="The overview screen of the plugin. It says: Email is flowing. Below are a chart of the last 30 days and a list of what went wrong.">
	</div>
</section>

<section class="ws-section" id="plugin">
	<div class="ws-wrap">
		<h2 class="ws-h2">What the plugin does for you</h2>
		<dl class="ws-mail-list">
			<div><dt>Sets itself up with you</dt><dd>Type your email address and it looks up the mail server. Every service comes with numbered steps and a rough idea of the cost.</dd></div>
			<div><dt>Explains errors</dt><dd>No codes to look up. You read what went wrong and what to do next.</dd></div>
			<div><dt>Keeps email going</dt><dd>Failed emails are tried again, and a backup connection takes over when the first one is down.</dd></div>
			<div><dt>Keeps a log</dt><dd>Look up any email, see where it got to, and send it again.</dd></div>
			<div><dt>Warns you first</dt><dd>It checks your connection every day and can alert you by email, Slack, SMS and more.</dd></div>
			<div><dt>Works with WooCommerce</dt><dd>Staff see the emails of an order on the order itself, and can send one again.</dd></div>
		</dl>
		<p class="ws-lead">It works with any SMTP server and with 17 services, including Gmail, Outlook, Amazon SES, Brevo, Mailgun, Postmark and SendGrid.</p>
		<figure class="ws-mail-figure">
			<img class="ws-mail-shot" src="<?php echo esc_url( $ws_images . 'simple-mail-email.webp' ); ?>" width="1280" height="900" loading="lazy" alt="One email in the log, with its journey from created to sent and delivered.">
			<figcaption class="ws-meta">One email in the log and the way it took.</figcaption>
		</figure>
	</div>
</section>

<section class="ws-section ws-night" id="setup-help">
	<div class="ws-wrap ws-mail-split">
		<div>
			<h2 class="ws-h2">Rather have someone do it?</h2>
			<p class="ws-lead">We set up email on your WordPress site, test it, and leave you with a short summary of what we did.</p>
			<p class="ws-mail-price"><strong>$99</strong> per site, once</p>
			<p>US dollars, plus tax where it applies. Your email service may charge its own fees.</p>
			<a class="ws-btn ws-btn--primary" href="mailto:info@wesponsive.com?subject=Simple%20Mail%20setup%20help&amp;body=Hello%2C%0A%0AI%20would%20like%20help%20setting%20up%20email%20on%20my%20WordPress%20site.%0A%0AAddress%20of%20my%20site%3A%0AEmail%20address%20my%20site%20should%20send%20from%3A%0AMailbox%20or%20email%20service%20I%20use%20now%20%28if%20any%29%3A%0AWhere%20my%20domain%20is%20managed%20%28for%20example%20GoDaddy%20or%20Cloudflare%29%3A%0AWhat%20goes%20wrong%20today%3A%0A%0A%28Please%20do%20not%20write%20any%20passwords%20in%20this%20email.%29%0A">Ask for setup help</a>
			<p>This opens an email with the questions we need answered. Nothing opens? Write to <a href="mailto:info@wesponsive.com">info@wesponsive.com</a> or call <a href="tel:+14168288060">(416) 828-8060</a>.</p>
		</div>
		<div>
			<h3 class="ws-h3">What you get</h3>
			<ul class="ws-mail-ticks">
				<li>Help choosing the service that fits your site and budget</li>
				<li>The plugin installed and connected</li>
				<li>The SPF, DKIM and DMARC records of your domain, so mailboxes can see that the email is really yours</li>
				<li>Test emails to Gmail and Outlook</li>
				<li>A one-page summary: what was set up, and where</li>
			</ul>
			<h3 class="ws-h3">What is not included</h3>
			<p>Newsletters, moving mailboxes, cleaning a hacked site, and networks of sites. Ask us, we will quote those separately.</p>
		</div>
	</div>
</section>

<section class="ws-section">
	<div class="ws-wrap">
		<h2 class="ws-h2">How setup help works</h2>
		<ol class="ws-mail-steps">
			<li><h3>You write to us</h3><p>Tell us your site, the address it should send from, and what goes wrong today.</p></li>
			<li><h3>We confirm</h3><p>You get an answer with what we will do, the price, and when. Nothing starts before you agree.</p></li>
			<li><h3>You let us in, safely</h3><p>You create a temporary administrator for us and delete it afterwards. Please never send passwords by email.</p></li>
			<li><h3>We set up and test</h3><p>You see the test emails arrive in your own inbox before we call it done.</p></li>
		</ol>
	</div>
</section>

<section class="ws-section">
	<div class="ws-wrap ws-mail-split">
		<h2 class="ws-h2">Questions</h2>
		<div class="ws-mail-faq">
			<details><summary>Is the plugin really free?</summary>
			<p>Yes. Nothing in it is locked or limited. We earn from setup help.</p></details>
			<details><summary>Do I need a paid email service?</summary>
			<p>Often not. A mailbox at your web host can be enough for a small site. Several services have a free plan. A busy shop is usually better off with an email service.</p></details>
			<details><summary>Can you promise that email never lands in spam?</summary>
			<p>No, and nobody can. The receiving mailbox decides that. A correct setup removes the most common reasons.</p></details>
			<details><summary>I already use another SMTP plugin. Can I switch?</summary>
			<p>Yes. The plugin can import the settings of several others and tells you what it could not take over.</p></details>
			<details><summary>Do you see the emails of my site?</summary>
			<p>No. The plugin has no server of its own. While we set up your site we can open its log, like any administrator. See our <a href="/simple-mail/privacy/">privacy page</a>.</p></details>
		</div>
	</div>
</section>

<?php
get_footer();
