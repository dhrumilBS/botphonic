<?php
/**
 * Template Name: Ecommerce Landing Page
 * Template Post Type: page
 *
 * The page text is in this file. Its styles and script are loaded from
 * inc/function-enqueue.php, only on this template.
 * The page title and meta description are set in Yoast, not here.
 *
 * @package botphonic-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Links used on the page. Change them here once.
$bpe_trial_url   = 'https://app.botphonic.ai/register/';
$bpe_demo_url    = 'https://calendly.com/contact-botphonic/product-discovery';
$bpe_live_url    = 'https://app.botphonic.ai/voice-assistant';
$bpe_reviews_url = 'https://www.g2.com/products/botphonic-ai-call-assistant/reviews';

get_header();
?>

<main id="main">
<div id="bpe-page">
<div class="bpe-bp">

<div class="bpe-night bpe-ink">
<!-- Hero -->
<section class="bpe-wrap bpe-hero">
<div class="bpe-h-copy"><h1>The AI voice agent for ecommerce stores</h1>
<p class="bpe-lede">It answers your customers’ calls and makes the follow-up calls your team never gets to.</p></div>
<div class="bpe-h-cta"><a class="bpe-btn bpe-coral" href="<?php echo esc_url( $bpe_trial_url ); ?>">Start 14-day free trial</a></div>
<div class="bpe-jobs" role="group" aria-label="Choose an example call"><button type="button" aria-pressed="true" aria-controls="call-example-1"><b>Order status</b><i>It answers “Where’s my order?” from your store.</i></button><button type="button" aria-pressed="false" aria-controls="call-example-2"><b>Abandoned carts</b><i>It calls shoppers who left and answers their question.</i></button><button type="button" aria-pressed="false" aria-controls="call-example-3"><b>Feedback</b><i>It calls buyers after delivery and saves every answer.</i></button></div>
<div class="bpe-show" id="call-example-1">
<div class="bpe-phone"><div class="bpe-screen">
<p class="bpe-ph-dir">Incoming call</p>
<div class="bpe-ph-face" aria-hidden="true">N</div>
<p class="bpe-ph-name">Nora</p>
<p class="bpe-ph-time">0:41</p>
<div class="bpe-ph-wave" aria-hidden="true"><em style="height:18%;animation-delay:0s"></em><em style="height:34%;animation-delay:-0.7s"></em><em style="height:52%;animation-delay:-0.3s"></em><em style="height:30%;animation-delay:-1s"></em><em style="height:66%;animation-delay:-0.6s"></em><em style="height:44%;animation-delay:-0.2s"></em><em style="height:84%;animation-delay:-0.9s"></em><em style="height:58%;animation-delay:-0.5s"></em><em style="height:100%;animation-delay:-0.1s"></em><em style="height:70%;animation-delay:-0.8s"></em><em style="height:46%;animation-delay:-0.4s"></em><em style="height:88%;animation-delay:0s"></em><em style="height:60%;animation-delay:-0.7s"></em><em style="height:96%;animation-delay:-0.3s"></em><em style="height:50%;animation-delay:-1s"></em><em style="height:74%;animation-delay:-0.6s"></em><em style="height:38%;animation-delay:-0.2s"></em><em style="height:62%;animation-delay:-0.9s"></em><em style="height:28%;animation-delay:-0.5s"></em><em style="height:44%;animation-delay:-0.1s"></em><em style="height:20%;animation-delay:-0.8s"></em></div>
<p class="bpe-ph-who">AI voice agent speaking</p>
<p class="bpe-ph-say">“It’s on its way and due Thursday. I’ll text you the tracking link.”</p>
<div class="bpe-ph-keys" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M24 13a4 4 0 0 1 4 4v7a4 4 0 0 1-8 0v-7a4 4 0 0 1 4-4zM16.5 23a7.5 7.5 0 0 0 15 0M24 31v4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#ff845e"></circle><path d="M12.5 26.5c6.5-6 16.5-6 23 0l-2.5 3.700-5-1.700v-3.300c-2.600-.8-5.4-.8-8 0v3.300l-5 1.700z" fill="#072032"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M15 21v6h4l5 4V17l-5 4zM28.5 20.5a5 5 0 0 1 0 7M31.5 17.5a9 9 0 0 1 0 13" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
</div></div>
<div class="bpe-story"><ol><li><b>Nora calls your store</b><p>“Where’s my order?”</p></li><li><b>Botphonic picks up</b><p>It asks for the order number and ZIP code, then checks your store.</p></li><li><b>Nora gets an answer</b><p>Due Thursday. The tracking link arrives by text after the call.</p></li></ol><p class="bpe-ex">Example call for a made-up shoe shop.</p></div>
</div>
<div class="bpe-show" id="call-example-2" hidden>
<div class="bpe-phone"><div class="bpe-screen">
<p class="bpe-ph-dir">Outgoing call</p>
<div class="bpe-ph-face" aria-hidden="true">M</div>
<p class="bpe-ph-name">Maya</p>
<p class="bpe-ph-time">0:28</p>
<div class="bpe-ph-wave" aria-hidden="true"><em style="height:18%;animation-delay:0s"></em><em style="height:34%;animation-delay:-0.7s"></em><em style="height:52%;animation-delay:-0.3s"></em><em style="height:30%;animation-delay:-1s"></em><em style="height:66%;animation-delay:-0.6s"></em><em style="height:44%;animation-delay:-0.2s"></em><em style="height:84%;animation-delay:-0.9s"></em><em style="height:58%;animation-delay:-0.5s"></em><em style="height:100%;animation-delay:-0.1s"></em><em style="height:70%;animation-delay:-0.8s"></em><em style="height:46%;animation-delay:-0.4s"></em><em style="height:88%;animation-delay:0s"></em><em style="height:60%;animation-delay:-0.7s"></em><em style="height:96%;animation-delay:-0.3s"></em><em style="height:50%;animation-delay:-1s"></em><em style="height:74%;animation-delay:-0.6s"></em><em style="height:38%;animation-delay:-0.2s"></em><em style="height:62%;animation-delay:-0.9s"></em><em style="height:28%;animation-delay:-0.5s"></em><em style="height:44%;animation-delay:-0.1s"></em><em style="height:20%;animation-delay:-0.8s"></em></div>
<p class="bpe-ph-who">AI voice agent speaking</p>
<p class="bpe-ph-say">“They take three to five business days. Would it help to send them to your new place?”</p>
<div class="bpe-ph-keys" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M24 13a4 4 0 0 1 4 4v7a4 4 0 0 1-8 0v-7a4 4 0 0 1 4-4zM16.5 23a7.5 7.5 0 0 0 15 0M24 31v4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#ff845e"></circle><path d="M12.5 26.5c6.5-6 16.5-6 23 0l-2.5 3.700-5-1.700v-3.300c-2.600-.8-5.4-.8-8 0v3.300l-5 1.700z" fill="#072032"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M15 21v6h4l5 4V17l-5 4zM28.5 20.5a5 5 0 0 1 0 7M31.5 17.5a9 9 0 0 1 0 13" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
</div></div>
<div class="bpe-story"><ol><li><b>Maya leaves shoes in her cart</b><p>Your store lets Botphonic know. Maya had agreed to a call.</p></li><li><b>Botphonic calls Maya</b><p>It asks what stopped the order. Maya’s moving and wasn’t sure they’d come in time.</p></li><li><b>Maya gets a link</b><p>It arrives by text, and you can see what held her up.</p></li></ol><p class="bpe-ex">Example call for a made-up shoe shop.</p></div>
</div>
<div class="bpe-show" id="call-example-3" hidden>
<div class="bpe-phone"><div class="bpe-screen">
<p class="bpe-ph-dir">Outgoing call</p>
<div class="bpe-ph-face" aria-hidden="true">S</div>
<p class="bpe-ph-name">Sam</p>
<p class="bpe-ph-time">0:19</p>
<div class="bpe-ph-wave" aria-hidden="true"><em style="height:18%;animation-delay:0s"></em><em style="height:34%;animation-delay:-0.7s"></em><em style="height:52%;animation-delay:-0.3s"></em><em style="height:30%;animation-delay:-1s"></em><em style="height:66%;animation-delay:-0.6s"></em><em style="height:44%;animation-delay:-0.2s"></em><em style="height:84%;animation-delay:-0.9s"></em><em style="height:58%;animation-delay:-0.5s"></em><em style="height:100%;animation-delay:-0.1s"></em><em style="height:70%;animation-delay:-0.8s"></em><em style="height:46%;animation-delay:-0.4s"></em><em style="height:88%;animation-delay:0s"></em><em style="height:60%;animation-delay:-0.7s"></em><em style="height:96%;animation-delay:-0.3s"></em><em style="height:50%;animation-delay:-1s"></em><em style="height:74%;animation-delay:-0.6s"></em><em style="height:38%;animation-delay:-0.2s"></em><em style="height:62%;animation-delay:-0.9s"></em><em style="height:28%;animation-delay:-0.5s"></em><em style="height:44%;animation-delay:-0.1s"></em><em style="height:20%;animation-delay:-0.8s"></em></div>
<p class="bpe-ph-who">AI voice agent speaking</p>
<p class="bpe-ph-say">“Glad you like the shoes. How was the packaging when it arrived?”</p>
<div class="bpe-ph-keys" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M24 13a4 4 0 0 1 4 4v7a4 4 0 0 1-8 0v-7a4 4 0 0 1 4-4zM16.5 23a7.5 7.5 0 0 0 15 0M24 31v4" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#ff845e"></circle><path d="M12.5 26.5c6.5-6 16.5-6 23 0l-2.5 3.700-5-1.700v-3.300c-2.600-.8-5.4-.8-8 0v3.300l-5 1.700z" fill="#072032"></path></svg><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#fff" opacity=".2"></circle><path d="M15 21v6h4l5 4V17l-5 4zM28.5 20.5a5 5 0 0 1 0 7M31.5 17.5a9 9 0 0 1 0 13" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
</div></div>
<div class="bpe-story"><ol><li><b>Sam’s shoes are delivered</b><p>A few days go by.</p></li><li><b>Botphonic calls Sam</b><p>It asks the questions you chose.</p></li><li><b>You see the answer</b><p>“Love it. The box was half open, though.” It’s saved in your feedback sheet.</p></li></ol><p class="bpe-ex">Example call for a made-up shoe shop.</p></div>
</div>
</section>
</div>

<div>
<!-- Live demo and reviews -->
<section aria-label="Live demo and reviews" class="bpe-ink bpe-strip"><div class="bpe-wrap bpe-proof2">
<div class="bpe-try"><h2>Talk to it before you sign up</h2><p>Interrupt it, mumble or change your mind, and see how the AI voice agent responds. The demos are a restaurant, a real estate office and a clinic.</p>
<a class="bpe-btn bpe-line" href="<?php echo esc_url( $bpe_live_url ); ?>"><svg aria-hidden="true" width="14" height="16" viewBox="0 0 14 16" fill="#ff845e" style="margin-right:10px"><path d="M0 0l14 8-14 8z"></path></svg>Talk to the AI agent</a></div>
<div class="bpe-rev">
<a class="bpe-score" href="<?php echo esc_url( $bpe_reviews_url ); ?>"><strong>4.8</strong><svg role="img" aria-label="4.8 out of 5 stars" width="108" height="20" viewBox="0 0 108 20"><g fill="#ff845e"><g transform="translate(0 0)"><path d="M10 1l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L10 15.3l-5.6 2.9 1.1-6.2L1 7.6l6.2-.9z"></path></g><g transform="translate(22 0)"><path d="M10 1l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L10 15.3l-5.6 2.9 1.1-6.2L1 7.6l6.2-.9z"></path></g><g transform="translate(44 0)"><path d="M10 1l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L10 15.3l-5.6 2.9 1.1-6.2L1 7.6l6.2-.9z"></path></g><g transform="translate(66 0)"><path d="M10 1l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L10 15.3l-5.6 2.9 1.1-6.2L1 7.6l6.2-.9z"></path></g><g transform="translate(88 0)"><path d="M10 1l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L10 15.3l-5.6 2.9 1.1-6.2L1 7.6l6.2-.9z"></path></g></g></svg><span>out of 5 on G2</span><em>Read the reviews</em></a>
<figure><blockquote>“Botphonic helps us handle calls instantly and never miss a customer opportunity.”</blockquote><figcaption><i aria-hidden="true">AV</i><span><b>Alpesh Vaghasiya</b>CEO, Superworks</span></figcaption></figure>
</div>
</div></section>

<!-- Order status -->
<section class="bpe-sec bpe-wrap bpe-job" id="order-status">
<div class="bpe-side"><p class="bpe-tag">Order status</p><h2>“Where’s my order?”<br>It looks it up.</h2>
<p class="bpe-lede">Customers call and get the latest from your store, so your team only handles the orders that need a person.</p>
<ul class="bpe-pts"><li><b>It makes sure it’s their order</b><p>The order number and ZIP code both have to match.</p></li><li><b>It texts the tracking link</b><p>The customer gets it right after the call.</p></li><li><b>You choose what it can share</b><p>Connect stock, returns and refunds, and it can answer those too.</p></li></ul></div>
<div class="bpe-ck" data-go="false">
<div class="bpe-ck-tabs" role="group" aria-label="Choose what the check finds"><button type="button" data-pick="yes" aria-pressed="true">Order found</button><button type="button" data-pick="no" aria-pressed="false">No match</button></div>
<div class="bpe-ck-p" data-on="true" data-k="yes">
<div class="bpe-ck-said"><span class="bpe-ck-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.5 4-2 1.6a12 12 0 0 0 6.200 6.200l1.600-2 4 1.500v2.600a2 2 0 0 1-2.200 2A17 17 0 0 1 4.600 5.700a2 2 0 0 1 2-2.200z"></path></svg></span><div><span class="bpe-ck-l">Ben, on the phone</span><p>“Where’s my order? It’s 31406, ZIP 97205.”</p></div></div>
<div class="bpe-ck-look">
<div class="bpe-ck-h"><h3>Checking your store’s orders</h3><span class="bpe-ck-b"><i aria-hidden="true">Checking…</i><b>1 match</b></span></div>
<div class="bpe-ck-f"><div><span class="bpe-ck-l">Order number</span><p><b>31406</b></p></div><div><span class="bpe-ck-l">ZIP code</span><p><b>97205</b></p></div></div>
<div class="bpe-ck-t" role="table" aria-label="Orders in your store"><div class="bpe-ck-r bpe-th" role="row"><span role="columnheader">Order</span><span role="columnheader">ZIP</span><span role="columnheader">Status</span><span role="columnheader">Due</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="0"><span class="bpe-m" role="cell">31404</span><span class="bpe-m" role="cell">97214</span><span role="cell">Delivered</span><span role="cell">Tuesday</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="1"><span class="bpe-m" role="cell">31405</span><span class="bpe-m" role="cell">97035</span><span role="cell">Packed</span><span role="cell">Monday</span></div><div class="bpe-ck-r" role="row" data-hit="true" data-i="2"><span class="bpe-m" role="cell">31406</span><span class="bpe-m" role="cell">97205</span><span role="cell">On its way</span><span role="cell">Friday</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="3"><span class="bpe-m" role="cell">31407</span><span class="bpe-m" role="cell">98101</span><span role="cell">On its way</span><span role="cell">Thursday</span></div></div>
</div>
<div class="bpe-ck-a"><span class="bpe-ck-w" aria-hidden="true"><em style="height:9px"></em><em style="height:18px"></em><em style="height:24px"></em><em style="height:14px"></em><em style="height:20px"></em><em style="height:8px"></em></span><div><span class="bpe-ck-l">Botphonic’s AI voice agent</span><em class="bpe-ck-wait" aria-hidden="true">“Let me look that up.”</em><p>“It’s <u>on its way</u> and due <u>Friday</u>.”</p><span class="bpe-ck-ok">Read from order 31406</span></div></div>
</div><div class="bpe-ck-p" data-on="false" data-k="no">
<div class="bpe-ck-said"><span class="bpe-ck-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.5 4-2 1.6a12 12 0 0 0 6.200 6.200l1.600-2 4 1.500v2.600a2 2 0 0 1-2.200 2A17 17 0 0 1 4.600 5.700a2 2 0 0 1 2-2.200z"></path></svg></span><div><span class="bpe-ck-l">Ben, on the phone</span><p>“Where’s my order? It’s 31460, ZIP 97205.”</p></div></div>
<div class="bpe-ck-look">
<div class="bpe-ck-h"><h3>Checking your store’s orders</h3><span class="bpe-ck-b"><i aria-hidden="true">Checking…</i><b>No match</b></span></div>
<div class="bpe-ck-f"><div><span class="bpe-ck-l">Order number</span><p><b>31460</b></p></div><div><span class="bpe-ck-l">ZIP code</span><p><b>97205</b></p></div></div>
<div class="bpe-ck-t" role="table" aria-label="Orders in your store"><div class="bpe-ck-r bpe-th" role="row"><span role="columnheader">Order</span><span role="columnheader">ZIP</span><span role="columnheader">Status</span><span role="columnheader">Due</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="0"><span class="bpe-m" role="cell">31404</span><span class="bpe-m" role="cell">97214</span><span role="cell">Delivered</span><span role="cell">Tuesday</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="1"><span class="bpe-m" role="cell">31405</span><span class="bpe-m" role="cell">97035</span><span role="cell">Packed</span><span role="cell">Monday</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="2"><span class="bpe-m" role="cell">31406</span><span class="bpe-m" role="cell">97205</span><span role="cell">On its way</span><span role="cell">Friday</span></div><div class="bpe-ck-r" role="row" data-hit="false" data-i="3"><span class="bpe-m" role="cell">31407</span><span class="bpe-m" role="cell">98101</span><span role="cell">On its way</span><span role="cell">Thursday</span></div></div>
</div>
<div class="bpe-ck-a"><span class="bpe-ck-w" aria-hidden="true"><em style="height:9px"></em><em style="height:18px"></em><em style="height:24px"></em><em style="height:14px"></em><em style="height:20px"></em><em style="height:8px"></em></span><div><span class="bpe-ck-l">Botphonic’s AI voice agent</span><em class="bpe-ck-wait" aria-hidden="true">“Let me look that up.”</em><p>“I can’t find that order. Let me get someone to help.”<u></u><u></u></p><span class="bpe-ck-ok">Call passed to your team</span></div></div>
</div>
</div>
</section>

<!-- Abandoned carts -->
<section class="bpe-sec bpe-ink bpe-ca" id="abandoned-carts"><div class="bpe-wrap">
<div class="bpe-ca-top"><p class="bpe-ca-label">Abandoned carts</p><h2>Win back the sale with a phone call</h2>
<p class="bpe-lede">Sometimes one small question is all that stops an order. The agent calls, answers it from your store’s pages and texts a link back to your store.</p></div>
<div class="bpe-cj">
<div class="bpe-cj-s bpe-left"><span class="bpe-cj-n" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4h2.500l2.200 11h10.300l2-8H6.300"></path><circle cx="9" cy="19.500" r="1.200"></circle><circle cx="16.500" cy="19.500" r="1.200"></circle></svg></span>
<p class="bpe-cj-t">Monday, 9:42 pm</p><h3>Ruth leaves at checkout</h3>
<dl><div><dt>Running shoes<i>Size 9</i></dt><dd>$84</dd></div><div><dt>Shipping</dt><dd>$6</dd></div><div class="bpe-tot"><dt>Not paid</dt><dd>$90</dd></div></dl></div>
<div class="bpe-cj-s bpe-call"><span class="bpe-cj-n" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.5 4-2 1.6a12 12 0 0 0 6.200 6.200l1.600-2 4 1.500v2.600a2 2 0 0 1-2.200 2A17 17 0 0 1 4.600 5.700a2 2 0 0 1 2-2.200z"></path></svg></span>
<p class="bpe-cj-t">Tuesday, 10:02 am</p><h3>The agent calls Ruth</h3>
<div class="bpe-cj-q"><p><b>AI voice agent</b>“Hi Ruth, I’m the shop’s AI assistant. You left something at checkout. Did you have a question about it?”</p>
<p><b>Ruth</b>“Yes, the running shoes. Do they run small? I’m usually a 9.”</p>
<p><b>AI voice agent</b>“They do, so I’d go for a <mark>9½</mark>. I’ll text you the link.”</p></div></div>
<div class="bpe-cj-s bpe-paid"><span class="bpe-cj-n" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.500l4.500 4.500L19 7.500"></path></svg></span>
<p class="bpe-cj-t">Tuesday, 10:06 am</p><h3>Ruth places the order</h3>
<dl><div><dt>Running shoes<i><mark>Size 9½</mark></i></dt><dd>$84</dd></div><div><dt>Shipping</dt><dd>$6</dd></div><div class="bpe-tot"><dt>Paid</dt><dd>$90</dd></div></dl></div>
</div>
<div class="bpe-ca-go"><a class="bpe-btn bpe-coral" href="<?php echo esc_url( $bpe_trial_url ); ?>">Start 14-day free trial</a></div>
</div></section>

<!-- Feedback -->
<section class="bpe-sec bpe-fb" id="feedback"><div class="bpe-wrap bpe-fb-w">
<div class="bpe-fb-t"><p class="bpe-tag">Feedback</p><h2>Find out how the order went</h2>
<p class="bpe-lede">The agent calls after delivery, asks your questions and saves the answers, so you can fix what went wrong.</p></div>
<div class="bpe-fb-p">
<div class="bpe-fb-ask"><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.5 4-2 1.6a12 12 0 0 0 6.200 6.200l1.600-2 4 1.500v2.600a2 2 0 0 1-2.200 2A17 17 0 0 1 4.600 5.700a2 2 0 0 1 2-2.200z"></path></svg></span><p><b>The agent calls Chris</b><i>Three days after delivery</i></p></div>
<dl><div><dt>How would you rate your order out of five?</dt><dd class="bpe-fb-s"><span class="bpe-fb-r" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2.600l2.900 6 6.500.900-4.700 4.600 1.100 6.500L12 17.500l-5.800 3.100 1.100-6.500L2.600 9.500l6.500-.900z"></path></svg><svg viewBox="0 0 24 24"><path d="M12 2.600l2.900 6 6.500.900-4.700 4.600 1.100 6.500L12 17.500l-5.800 3.100 1.100-6.500L2.600 9.500l6.500-.900z"></path></svg><svg viewBox="0 0 24 24"><path d="M12 2.600l2.900 6 6.500.900-4.700 4.600 1.100 6.500L12 17.500l-5.800 3.100 1.100-6.500L2.600 9.500l6.500-.900z"></path></svg><svg viewBox="0 0 24 24"><path d="M12 2.600l2.900 6 6.500.900-4.700 4.600 1.100 6.500L12 17.500l-5.800 3.100 1.100-6.500L2.600 9.500l6.500-.900z"></path></svg><em><svg viewBox="0 0 24 24"><path d="M12 2.600l2.900 6 6.500.900-4.700 4.600 1.100 6.500L12 17.500l-5.800 3.100 1.100-6.500L2.600 9.500l6.500-.900z"></path></svg></em></span>“Four.”</dd></div>
<div><dt>What stopped it being a five?</dt><dd>“The box was half open.”</dd></div>
<div><dt>Would you buy from us again?</dt><dd>“Yes, definitely.”</dd></div></dl>
<p class="bpe-fb-ok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"></path></svg>Saved to your Google Sheet</p>
</div></div></section>

<!-- Other calls -->
<section class="bpe-sec bpe-cl" id="calls"><div class="bpe-wrap">
<div class="bpe-cl-t"><h2>It answers your other calls too</h2>
<p class="bpe-lede">It knows what’s on your store’s pages, so callers get an answer at any hour.</p></div>
<ol class="bpe-cl-l">
<li><time>8:15 am</time><p class="bpe-cl-q">“Do these come in black?”</p><p class="bpe-cl-a"><span class="bpe-cl-i"><svg viewBox="0 0 24 24" role="img" aria-label="AI voice agent"><path d="M4 10.500v3M8 7.500v9M12 4.500v15M16 7.500v9M20 10.500v3"></path></svg></span>“Yes, in black and gray.”</p></li>
<li><time>1:30 pm</time><p class="bpe-cl-q">“How long do I have to return them?”</p><p class="bpe-cl-a"><span class="bpe-cl-i"><svg viewBox="0 0 24 24" role="img" aria-label="AI voice agent"><path d="M4 10.500v3M8 7.500v9M12 4.500v15M16 7.500v9M20 10.500v3"></path></svg></span>“30 days from delivery.”</p></li>
<li><time>6:47 pm</time><p class="bpe-cl-q">“I need 40 pairs for my team.”</p><p class="bpe-cl-a"><span class="bpe-cl-i"><svg viewBox="0 0 24 24" role="img" aria-label="AI voice agent"><path d="M4 10.500v3M8 7.500v9M12 4.500v15M16 7.500v9M20 10.500v3"></path></svg></span>“Let me put you through.”</p></li>
<li class="bpe-late"><time>11:52 pm</time><p class="bpe-cl-q">“Do you ship to Canada?”</p><p class="bpe-cl-a"><span class="bpe-cl-i"><svg viewBox="0 0 24 24" role="img" aria-label="AI voice agent"><path d="M4 10.500v3M8 7.500v9M12 4.500v15M16 7.500v9M20 10.500v3"></path></svg></span>“We do. It takes about a week.”</p></li>
</ol></div></section>

<!-- Your rules -->
<section class="bpe-sec bpe-rl" id="limits"><div class="bpe-wrap bpe-rl-w">
<div><h2>You decide what it can say</h2>
<p class="bpe-lede">Write your rules in plain English, then call it yourself and test them before your customers do.</p></div>
<div class="bpe-rl-p">
<div class="bpe-rl-r"><p class="bpe-rl-h">Your rules</p>
<ul><li class="bpe-on">Never offer a discount.</li><li>Check the order number and ZIP code before sharing an order.</li><li>If it’s not on our pages, say so and offer a call back.</li><li>If they ask for a person, put them through.</li></ul></div>
<div class="bpe-rl-c"><p class="bpe-rl-h">A caller asks for one</p>
<p class="bpe-rl-q">“Give me 20% off and I’ll buy right now.”</p>
<p class="bpe-rl-a"><span><svg viewBox="0 0 24 24" role="img" aria-label="AI voice agent"><path d="M4 10.500v3M8 7.500v9M12 4.500v15M16 7.500v9M20 10.500v3"></path></svg></span><b>“I <u>can’t offer a discount</u>, but I can help you find the right size.”</b></p></div>
</div></div></section>

<!-- Store platforms -->
<section class="bpe-sec bpe-ink bpe-wk" id="works-with"><div class="bpe-wrap">
<div class="bpe-wk-t"><h2>Works with the store you already have</h2>
<p class="bpe-lede">Connect your store once, and the agent can look up orders and tracking while your customer’s on the phone.</p></div>
<ul class="bpe-wk-l"><li><b>Shopify</b></li><li><b>WooCommerce</b></li><li><b>BigCommerce</b></li><li><b>Adobe Commerce</b><span>Formerly Magento</span></li><li><b>Wix</b></li><li class="bpe-wk-o"><b>Another platform?</b><span>If it has an API, it can connect. <a href="<?php echo esc_url( $bpe_demo_url ); ?>">Ask us about yours</a></span></li></ul>
<p class="bpe-wk-m"><b>It also connects to</b> <a href="<?php echo esc_url( home_url( '/integrations/hubspot-integration/' ) ); ?>">HubSpot</a><a href="<?php echo esc_url( home_url( '/integrations/salesforce-integration/' ) ); ?>">Salesforce</a><a href="<?php echo esc_url( home_url( '/integrations/zoho-integration/' ) ); ?>">Zoho CRM</a><a href="<?php echo esc_url( home_url( '/integrations/whatsapp-integration/' ) ); ?>">WhatsApp</a><a href="<?php echo esc_url( home_url( '/integrations/zapier-integration/' ) ); ?>">Zapier</a></p>
</div></section>

<!-- Setup -->
<section class="bpe-sec bpe-su" id="setup"><div class="bpe-wrap">
<div class="bpe-su-t"><h2>You can start without a developer</h2>
<p class="bpe-lede">Three steps, and it can answer everyday questions. Connecting your store can wait.</p></div>
<div class="bpe-su-p">
<div class="bpe-su-a"><h3>On your own</h3>
<ol><li><b>Paste links to your store’s pages</b><span class="bpe-su-f">yourstore.com/shipping</span></li>
<li><b>Pick a voice</b><span class="bpe-su-v" aria-hidden="true"><svg class="bpe-w" viewBox="0 0 132 28"><path d="M3 11v6M12 7v14M21 3v22M30 9v10M39 5v18M48 11v6M57 8v12M66 2v24M75 6v16M84 10v8M93 4v20M102 8v12M111 11v6M120 7v14M129 11v6"></path></svg></span></li>
<li><b>Call it and test it</b><span class="bpe-su-s">“Do you ship to Canada?”</span></li></ol><p class="bpe-su-m"><b>Want it to call people too?</b> Upload a list of recent buyers and it can ask how their order went.</p>
<a class="bpe-btn bpe-coral" href="<?php echo esc_url( $bpe_trial_url ); ?>">Start 14-day free trial</a></div>
<div class="bpe-su-b"><h3>With a developer, when you’re ready</h3><p>They connect your store once. After that, it automatically:</p>
<ul><li>Looks up orders</li><li>Calls about abandoned carts</li><li>Calls for feedback</li></ul>
<p class="bpe-su-n">Automatic calls come with Pro and Enterprise.</p></div>
</div></div></section>

<!-- Common questions -->
<section class="bpe-sec" id="questions" style="background:var(--bpe-tint)"><div class="bpe-wrap bpe-faq">
<div class="bpe-side"><h2>Common questions</h2>
<p class="bpe-lede">Got a different one? <a href="<?php echo esc_url( $bpe_demo_url ); ?>">Ask us on a demo</a></p></div>
<div>
<?php
$bpe_faq_first = true;
foreach ( botphonic_ecommerce_faq_items() as $bpe_group ) :
	?>
<div class="bpe-fq-g"><h3><?php echo esc_html( $bpe_group['title'] ); ?></h3>
	<?php foreach ( $bpe_group['items'] as $bpe_item ) : ?>
<details<?php echo $bpe_faq_first ? ' open' : ''; ?>><summary><?php echo esc_html( $bpe_item['q'] ); ?><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#072032" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex:none"><path d="m7 10 5 5 5-5"></path></svg></summary><p><?php echo esc_html( $bpe_item['a'] ); ?></p></details>
		<?php
		$bpe_faq_first = false;
	endforeach;
	?>
</div>
<?php endforeach; ?>
</div>
</div></section>
<div class="bpe-sticky"><a class="bpe-btn bpe-coral" href="<?php echo esc_url( $bpe_trial_url ); ?>">Start 14-day free trial</a></div>
</div>

<!-- Closing -->
<section class="bpe-night bpe-ink bpe-end-cta"><div class="bpe-wrap bpe-en">
<h2>Try it on your own store</h2>
<div><p class="bpe-lede">Paste your store’s links, call the agent and ask it what your customers ask you.</p>
<a class="bpe-btn bpe-coral" href="<?php echo esc_url( $bpe_trial_url ); ?>">Start 14-day free trial</a>
<p class="bpe-small">20 free minutes. $1 card check, refunded within 48 hours.</p></div>
</div></section>
</div>
</div><!-- #bpe-page -->
</main>

<?php
get_footer();
