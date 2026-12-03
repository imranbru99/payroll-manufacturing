@extends('layouts.app')
@section('title', 'Anchorhouse')
@section('meta_description', 'Payroll Manufacturing is the operating desk Anchorhouse uses in Singapore for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Manufacturing</p>
<h1>Payroll Manufacturing</h1>
<p>Payroll Manufacturing is the operating desk Anchorhouse uses in Singapore for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorhouse keeps</h2>
<p class="lede">These six books are the operating record for Payroll Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payroll Manufacturing</h3><p>Pay period, Worker, Hours, Machine</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payroll Manufacturing</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorhouse</h3><p>Payer, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Role title, Shift, Phone, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payroll Manufacturing</h3><p>Item, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorhouse</h3><p>Next step, Extra note, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payroll-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payroll-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
