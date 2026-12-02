@extends('layouts.app')
@section('title', 'Discount Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Lisbon, Civiclane runs Discount Tracker as the daily book of the shop, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Discount Tracker</h3><p>Counter, SKU, Aisle, Shelf price</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Discount Tracker</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civiclane</h3><p>Money record, Payer, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Role title, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Discount Tracker</h3><p>Supplier, Item, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civiclane</h3><p>Entry, Happened, Severity, Witness</p></div></a></div>
</div></section>
@endsection
