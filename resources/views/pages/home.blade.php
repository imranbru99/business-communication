@extends('layouts.app')
@section('title', 'Hearthpoint')
@section('meta_description', 'Dublin is where Hearthpoint put Business Communication. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Local business</p>
<h1>Business Communication</h1>
<p>Dublin is where Hearthpoint put Business Communication. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Communication. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Communication</h3><p>Job title, Booked for, Charge, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Communication</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthpoint</h3><p>Money record, Payer, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Role title, Shift, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Communication</h3><p>Supplier, Item, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthpoint</h3><p>Entry, Happened, Owner, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-communication.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-communication.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
