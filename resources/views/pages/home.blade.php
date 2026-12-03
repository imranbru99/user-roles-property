@extends('layouts.app')
@section('title', 'Keeltable')
@section('meta_description', 'Open Keeltable when the portfolio in Warsaw needs User Roles Property handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Real estate</p>
<h1>User Roles Property</h1>
<p>Open Keeltable when the portfolio in Warsaw needs User Roles Property handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keeltable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keeltable keeps</h2>
<p class="lede">These six books are the operating record for User Roles Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Property</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Property</h3><p>Account, Contact, Customer since, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keeltable</h3><p>Reference, Chase on, Late fee, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Station, Skill, Overtime ok, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Property</h3><p>Supplier contact, Minimum order, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keeltable</h3><p>Entry, Happened, Time, Owner</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keeltable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
