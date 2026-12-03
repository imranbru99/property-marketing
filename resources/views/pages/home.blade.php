@extends('layouts.app')
@section('title', 'Orchardtable')
@section('meta_description', 'Property Marketing is the operating desk Orchardtable uses in Doha for real estate work: customers, stock, money, and the people on the portfolio.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Real estate</p>
<h1>Property Marketing</h1>
<p>Property Marketing is the operating desk Orchardtable uses in Doha for real estate work: customers, stock, money, and the people on the portfolio.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardtable keeps</h2>
<p class="lede">These six books are the operating record for Property Marketing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Marketing</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Marketing</h3><p>Account, Contact, Customer since, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardtable</h3><p>Reference, Chase on, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Station, Skill, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Marketing</h3><p>Tax number, Currency, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardtable</h3><p>Entry, Happened, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-marketing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-marketing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
