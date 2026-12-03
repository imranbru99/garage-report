@extends('layouts.app')
@section('title', 'Garage Report')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Garage Report is the operating desk Sableloft uses in Sao Paulo for automotive work: customers, stock, money, and the people on the garage.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Report</h3><p>Job card, Plate, Due, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Report</h3><p>Account, Contact, Due, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableloft</h3><p>Payer, Method, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Phone, Hired, Skill, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Report</h3><p>Supplier SKU, Pack quantity, Last cost, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableloft</h3><p>Owner, Closed, What happened, Severity</p></div></a></div>
</div></section>
@endsection
