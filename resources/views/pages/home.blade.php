@extends('layouts.app')
@section('title', 'Anchorlane')
@section('meta_description', 'Anchorlane keeps Retail Forecasting on one screen so a retail team in Doha can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Retail</p>
<h1>Retail Forecasting</h1>
<p>Anchorlane keeps Retail Forecasting on one screen so a retail team in Doha can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Forecasting</h3><p>Counter, SKU, Aisle, Shelf price</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Forecasting</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorlane</h3><p>Money record, Payer, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Person, Role title, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Forecasting</h3><p>Supplier, Item, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorlane</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
