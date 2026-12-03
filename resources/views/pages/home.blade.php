@extends('layouts.app')
@section('title', 'Sableloft')
@section('meta_description', 'Garage Report is the operating desk Sableloft uses in Sao Paulo for automotive work: customers, stock, money, and the people on the garage.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Automotive</p>
<h1>Garage Report</h1>
<p>Garage Report is the operating desk Sableloft uses in Sao Paulo for automotive work: customers, stock, money, and the people on the garage.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableloft keeps</h2>
<p class="lede">These six books are the operating record for Garage Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Report</h3><p>Job card, Plate, Due, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Report</h3><p>Account, Contact, Due, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableloft</h3><p>Payer, Method, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Phone, Hired, Skill, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Report</h3><p>Supplier SKU, Pack quantity, Last cost, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableloft</h3><p>Owner, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
