@extends('emails.layouts.base')

@section('title', 'Verlustmeldung erhalten')

@section('content')
  <p class="email-text">Guten Tag</p>

  <p class="email-text">Besten Dank für Ihre Verlustmeldung. Wir haben sie erhalten und kümmern uns darum.</p>

  <p class="email-text"><strong>Ihre Angaben:</strong><br>
  {!! nl2br(e($reportData['description'])) !!}<br>
  Linie {{ $reportData['bus_line'] }}, {{ $reportData['date'] }}{{ !empty($reportData['time']) ? " um ca. {$reportData['time']} Uhr" : '' }}</p>

  <p class="email-text">Bitte haben Sie etwas Geduld: Es kann bis zu 3 Werktage dauern, bis wir Ihnen Bescheid geben können. Verlorene Gegenstände werden oft erst bei der Reinigung der Busse gefunden und brauchen danach etwas Zeit, bis sie bei unserem internen Fundbüro eintreffen.</p>

  <p class="email-text">An Wochenenden und Feiertagen ist unser Fundbüro nicht besetzt. Meldungen, die in dieser Zeit eingehen, bearbeiten wir ab dem nächsten Werktag.</p>

  <p class="email-text">Sobald wir Ihren Gegenstand gefunden haben oder feststeht, dass er nicht bei uns abgegeben wurde, melden wir uns wieder bei Ihnen.</p>

  <div class="signature">
    Freundliche Grüsse<br>
    ATE Bus AG<br>
    Fundbüro
  </div>
@endsection
