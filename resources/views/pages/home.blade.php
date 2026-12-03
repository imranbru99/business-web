@extends('layouts.app')
@section('title', 'Silverwest')
@section('meta_description', 'Business Web at Silverwest is how a Austin desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Local business</p>
<h1>Business Web</h1>
<p>Business Web at Silverwest is how a Austin desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverwest keeps</h2>
<p class="lede">These six books are the operating record for Business Web. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Web</h3><p>Job title, Booked for, Due, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Web</h3><p>Account, Phone, City, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverwest</h3><p>Money record, Payer, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Role title, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Web</h3><p>Supplier, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverwest</h3><p>Entry, Time, Owner, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-web.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-web.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
