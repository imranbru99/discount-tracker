@extends('layouts.app')
@section('title', 'Civiclane')
@section('meta_description', 'In Lisbon, Civiclane runs Discount Tracker as the daily book of the shop, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Retail</p>
<h1>Discount Tracker</h1>
<p>In Lisbon, Civiclane runs Discount Tracker as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civiclane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civiclane keeps</h2>
<p class="lede">These six books are the operating record for Discount Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Discount Tracker</h3><p>Counter, SKU, Aisle, Shelf price</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Discount Tracker</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civiclane</h3><p>Money record, Payer, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Role title, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Discount Tracker</h3><p>Supplier, Item, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civiclane</h3><p>Entry, Happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civiclane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@discount-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@discount-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
