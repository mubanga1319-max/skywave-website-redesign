<?php
/**
 * Skywave Technologies Malawi — Fish Africa page.
 */
// Hidden temporarily: visitors are sent to Solutions. Delete these two lines to bring it back.
header('Location: solutions', true, 302);
exit;
$page = 'fishafrica';
require __DIR__ . '/app/partials/header.php';
?>

        <section class="page-hero">
            <div class="page-hero-inner">
                <span class="section-label">Fish Africa</span>
                <h1>Every customer conversation, in one place.</h1>
                <p>
                    Built for meaningful customer connections with Text Messaging (SMS) and Voice
                    Messaging across supported mobile networks.
                </p>
                <div class="hero-actions">
                    <a class="btn primary" href="https://skywave.letsfish.africa/register" target="_blank" rel="noopener">Start for free</a>
                    <a class="btn ghost" href="https://skywave.letsfish.africa/login" target="_blank" rel="noopener">Sign in</a>
                </div>
            </div>
        </section>

        <section class="section bg-white">
            <div class="section-head center">
                <span class="section-label">Our Communication Solutions</span>
                <h2>Two ways to connect, one platform.</h2>
            </div>

            <p class="page-intro">
                Fish Africa gives your business two powerful ways to connect with your audience:
                Text Messaging (SMS) and Voice Messaging, all managed from one easy-to-use
                platform. Create and manage messaging campaigns, organise your contacts and keep
                your customer lists up to date, all in one place. Track message delivery, monitor
                campaign performance and access clear reports to understand how your campaigns are
                performing and make informed decisions. With API integration, you can also connect
                Fish Africa to your existing business systems, allowing you to automate messages
                and make customer communication part of your everyday operations. One platform.
                Two powerful ways to connect. More opportunities to reach your customers.
            </p>

            <div class="fish-grid">
                <article class="fish-product">
                    <h3>Text Messaging (SMS)</h3>
                    <p>Reach thousands of customers in seconds — from marketing campaigns to reminders and important announcements.</p>
                    <ul>
                        <li>Text Messaging (SMS) across supported networks</li>
                        <li>Marketing &amp; promotional campaigns</li>
                        <li>Appointment reminders &amp; notifications</li>
                        <li>Business updates &amp; announcements</li>
                        <li>Contact &amp; campaign management</li>
                        <li>Delivery &amp; performance monitoring</li>
                    </ul>
                </article>

                <article class="fish-product">
                    <h3>Voice Messaging</h3>
                    <p>Let your message be heard — pre-recorded voice messages delivered directly to mobile phones.</p>
                    <ul>
                        <li>Recorded voice broadcasts</li>
                        <li>Announcements &amp; important alerts</li>
                        <li>Promotional voice messages</li>
                        <li>Local languages: Chichewa, Tumbuka, Yao &amp; English</li>
                        <li>Reach across supported networks</li>
                        <li>Campaign performance monitoring</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="section bg-light">
            <div class="section-head center">
                <span class="section-label">Why Fish Africa</span>
                <h2>Built for everyday customer communication.</h2>
            </div>

            <div class="fish-features">
                <div class="fish-feature">
                    <h3>Simple to use</h3>
                    <p>Manage your messaging campaigns from one platform.</p>
                </div>
                <div class="fish-feature">
                    <h3>Wider reach</h3>
                    <p>Connect with audiences across supported mobile networks.</p>
                </div>
                <div class="fish-feature">
                    <h3>Local languages</h3>
                    <p>Communicate through voice messaging in familiar local languages.</p>
                </div>
                <div class="fish-feature">
                    <h3>Time saving</h3>
                    <p>Reach large audiences without contacting people individually.</p>
                </div>
                <div class="fish-feature">
                    <h3>Campaign insights</h3>
                    <p>Monitor delivery and measure campaign performance.</p>
                </div>
                <div class="fish-feature">
                    <h3>Business integration</h3>
                    <p>Connect messaging to your existing systems through APIs.</p>
                </div>
            </div>
        </section>

        <section class="section bg-white">
            <div class="fish-audience">
                <h3>Who can benefit?</h3>
                <ul>
                    <li>Banks and financial institutions</li>
                    <li>Betting and gaming companies</li>
                    <li>Schools and educational institutions</li>
                    <li>NGOs and development organisations</li>
                    <li>Healthcare providers</li>
                    <li>Retailers and businesses</li>
                    <li>Government institutions</li>
                    <li>Agriculture and farming organisations</li>
                </ul>
            </div>

            <div class="section-cta">
                <p class="section-cta-text">Ready to reach your customers?</p>
                <a class="btn primary" href="https://skywave.letsfish.africa/register" target="_blank" rel="noopener">Start for free</a>
                <a class="btn alt" href="<?= $b ?>/#contact">Talk to our team</a>
            </div>
        </section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
