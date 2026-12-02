@extends('layouts.app')

@section('title', 'Almsledger')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Almsledger</h1>
        <p>Almsledger records a gift, the fund it entered, the Sunday it was given, and whether a receipt has gone out.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Gifts</a></div>
        <ul><li><strong>Giver</strong> — recorded on each gifts row.</li><li><strong>Sunday</strong> — recorded on each gifts row.</li><li><strong>Fund</strong> — recorded on each gifts row.</li><li><strong>Amount</strong> — recorded on each gifts row.</li><li><strong>Receipt sent</strong> — recorded on each gifts row.</li><li><strong>Method</strong> — recorded on each gifts row.</li><li><strong>Memo</strong> — recorded on each gifts row.</li></ul>
    </div>
</section>
@endsection
