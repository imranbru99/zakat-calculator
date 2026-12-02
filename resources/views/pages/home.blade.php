@extends('layouts.app')

@section('title', 'Nisabcalc')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Nisabcalc</h1>
        <p>Nisabcalc totals zakatable wealth for one hawl, the nisab you used, and the amount due at the customary two and a half percent.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Zakat</a></div>
        <ul><li><strong>Hawl</strong> — recorded on each zakat row.</li><li><strong>Due</strong> — recorded on each zakat row.</li><li><strong>Zakatable wealth</strong> — recorded on each zakat row.</li><li><strong>Nisab used</strong> — recorded on each zakat row.</li><li><strong>Zakat due</strong> — recorded on each zakat row.</li><li><strong>Paid</strong> — recorded on each zakat row.</li><li><strong>Madhhab</strong> — recorded on each zakat row.</li><li><strong>Working notes</strong> — recorded on each zakat row.</li></ul>
    </div>
</section>
@endsection
