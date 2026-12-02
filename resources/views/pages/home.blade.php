@extends('layouts.app')

@section('title', 'Adhanclock')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Adhanclock</h1>
        <p>Adhanclock sets an alarm for one salah, the muadhin voice you chose, and how many minutes before the time it should speak.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Adhan</a></div>
        <ul><li><strong>Alarm</strong> — recorded on each adhan row.</li><li><strong>Salah</strong> — recorded on each adhan row.</li><li><strong>City</strong> — recorded on each adhan row.</li><li><strong>Day</strong> — recorded on each adhan row.</li><li><strong>Minutes before</strong> — recorded on each adhan row.</li><li><strong>Muadhin voice</strong> — recorded on each adhan row.</li><li><strong>Enabled</strong> — recorded on each adhan row.</li><li><strong>Note</strong> — recorded on each adhan row.</li></ul>
    </div>
</section>
@endsection
