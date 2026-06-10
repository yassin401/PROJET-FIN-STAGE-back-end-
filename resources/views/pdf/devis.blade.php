<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
    color: #1a1a2e;
    background: #ffffff;
  }

  .page {
    padding: 40px;
    min-height: 100%;
  }

  /* ── HEADER ── */
  .header {
    display: table;
    width: 100%;
    margin-bottom: 40px;
    padding-bottom: 24px;
    border-bottom: 3px solid #10B981;
  }
  .header-left  { display: table-cell; width: 50%; vertical-align: top; }
  .header-right { display: table-cell; width: 50%; vertical-align: top; text-align: right; }

  .app_logo {
    width: 50%;
  }

  .company-logo {
    width: 60px; height: 60px;
    border-radius: 12px;
    margin-bottom: 10px;
  }
  .company-name {
    font-size: 22px;
    font-weight: bold;
    color: #10B981;
    letter-spacing: -0.5px;
  }
  .company-info {
    font-size: 11px;
    color: #6b7280;
    margin-top: 6px;
    line-height: 1.6;
  }

  .doc-title {
    font-size: 38px;
    font-weight: bold;
    color: #10B981;
    letter-spacing: 4px;
    text-transform: uppercase;
  }
  .doc-number {
    font-size: 14px;
    color: #374151;
    font-weight: bold;
    margin-top: 6px;
    font-family: monospace;
    background: #f3f4f6;
    padding: 4px 12px;
    border-radius: 6px;
    display: inline-block;
  }
  .doc-date {
    font-size: 11px;
    color: #6b7280;
    margin-top: 8px;
  }
  .badge {
    display: inline-block;
    margin-top: 10px;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .badge-brouillon { background: #f3f4f6; color: #6b7280; }
  .badge-envoye    { background: #d1fae5; color: #065f46; }
  .badge-accepte   { background: #d1fae5; color: #065f46; }
  .badge-refuse    { background: #fee2e2; color: #991b1b; }

  /* ── INFO BOXES ── */
  .info-section {
    display: table;
    width: 100%;
    margin-bottom: 32px;
    border-spacing: 16px 0;
  }
  .info-box {
    display: table-cell;
    width: 50%;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 18px 20px;
    vertical-align: top;
  }
  .info-box-title {
    font-size: 9px;
    font-weight: bold;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e5e7eb;
  }
  .info-box-name {
    font-size: 14px;
    font-weight: bold;
    color: #111827;
    margin-bottom: 6px;
  }
  .info-box-detail {
    font-size: 11px;
    color: #6b7280;
    line-height: 1.7;
  }
  .client-logo {
    width: 40px; height: 40px;
    border-radius: 8px;
    margin-bottom: 8px;
  }

  /* ── TABLE ── */
  .table-container { margin-bottom: 24px; }

  table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
  }
  thead tr {
    background: #111827;
    color: white;
  }
  thead th {
    padding: 13px 16px;
    text-align: left;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  thead th.right { text-align: right; }

  tbody tr { border-bottom: 1px solid #f3f4f6; }
  tbody tr:nth-child(even) { background: #f9fafb; }
  tbody tr:last-child { border-bottom: none; }

  tbody td {
    padding: 13px 16px;
    font-size: 12px;
    color: #374151;
    vertical-align: middle;
  }
  tbody td.right {
    text-align: right;
    font-weight: 600;
  }
  tbody td.total-cell {
    text-align: right;
    font-weight: bold;
    color: #10B981;
    font-size: 13px;
  }

  .row-num {
    font-size: 11px;
    color: #9ca3af;
    font-family: monospace;
  }

  /* ── TOTAL BOX ── */
  .total-section {
    display: table;
    width: 100%;
    margin-bottom: 32px;
  }
  .total-spacer { display: table-cell; width: 55%; }
  .total-box {
    display: table-cell;
    width: 45%;
    vertical-align: top;
  }
  .total-row {
    display: table;
    width: 100%;
    padding: 8px 0;
    border-bottom: 1px solid #f3f4f6;
  }
  .total-row:last-child { border-bottom: none; }
  .total-label { display: table-cell; font-size: 12px; color: #6b7280; }
  .total-value { display: table-cell; text-align: right; font-size: 12px; font-weight: 600; color: #374151; }

  .grand-total {
    background: linear-gradient(135deg, #10B981, #059669);
    border-radius: 10px;
    padding: 16px 20px;
    margin-top: 12px;
    display: table;
    width: 100%;
  }
  .grand-total-label {
    display: table-cell;
    font-size: 13px;
    font-weight: bold;
    color: white;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .grand-total-value {
    display: table-cell;
    text-align: right;
    font-size: 20px;
    font-weight: bold;
    color: white;
  }

  /* ── NOTES ── */
  .notes-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #10B981;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 32px;
  }
  .notes-title {
    font-size: 10px;
    font-weight: bold;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
  }
  .notes-text { font-size: 12px; color: #374151; line-height: 1.6; }

  /* ── FOOTER ── */
  .footer {
    border-top: 1px solid #e5e7eb;
    padding-top: 20px;
    display: table;
    width: 100%;
  }
  .footer-left  { display: table-cell; font-size: 10px; color: #9ca3af; }
  .footer-right { display: table-cell; text-align: right; font-size: 10px; color: #9ca3af; }
  .footer-brand { color: #10B981; font-weight: bold; }
</style>
</head>
<body>
<div class="page">

  <!-- HEADER -->
  <div class="header">
    <div class="header-left">
        <div>
            <img src="{{ public_path('app_logo.png') }}" class="app_logo" alt="logo">
        </div>
      <div class="company-info">
        {{ $entreprise->adresse ?? '' }}<br>
        {{ $entreprise->email ?? '' }}<br>
        {{ $entreprise->telephone ?? '' }}
      </div>
    </div>
    <div class="header-right">
      <div class="doc-title">DEVIS</div>
      <div class="doc-number">{{ $devis->numero }}</div>
      <div class="doc-date">Date : {{ \Carbon\Carbon::parse($devis->date)->format('d/m/Y') }}</div>
      <div>
        <span class="badge badge-{{ $devis->statut }}">{{ strtoupper($devis->statut) }}</span>
      </div>
    </div>
  </div>

  <!-- CLIENT + PROJET -->
  <div class="info-section">
    <div class="info-box">
      <div class="info-box-title">Client</div>
      @if($devis->client && $devis->client->logo)
        <img src="{{ storage_path('app/public/' . $devis->client->logo) }}" class="client-logo" alt="logo client">
      @endif
      <div class="info-box-name">{{ $devis->client->nom ?? '—' }}</div>
      <div class="info-box-detail">
        {{ $devis->client->email ?? '' }}<br>
        {{ $devis->client->telephone ?? '' }}<br>
        {{ $devis->client->adresse ?? '' }}
      </div>
    </div>
    <div class="info-box">
      <div class="info-box-title">Projet</div>
      <div class="info-box-name">{{ $devis->projet->titre ?? '—' }}</div>
      <div class="info-box-detail">{{ $devis->projet->description ?? '' }}</div>
      @if($devis->projet)
      <div style="margin-top:12px;">
        <span style="font-size:10px;color:#9ca3af;">Budget projet :</span>
        <span style="font-size:11px;font-weight:bold;color:#10B981;">
          {{ number_format($devis->projet->budget, 2, ',', ' ') }} DH
        </span>
      </div>
      @endif
    </div>
  </div>

  <!-- TABLEAU LIGNES -->
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th style="width:40px">#</th>
          <th>Description</th>
          <th class="right" style="width:90px">Qte</th>
          <th class="right" style="width:130px">Prix unitaire</th>
          <th class="right" style="width:130px">Total HT</th>
        </tr>
      </thead>
      <tbody>
        @foreach($devis->lignes as $i => $ligne)
        <tr>
          <td class="row-num">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
          <td>{{ $ligne->description }}</td>
          <td class="right">{{ number_format($ligne->quantite, 2) }}</td>
          <td class="right">{{ number_format($ligne->prix_unitaire, 2, ',', ' ') }} DH</td>
          <td class="total-cell">{{ number_format($ligne->total, 2, ',', ' ') }} DH</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- TOTAL -->
  <div class="total-section">
    <div class="total-spacer"></div>
    <div class="total-box">
      <div class="grand-total">
        <div class="grand-total-label">Total HT</div>
        <div class="grand-total-value">{{ number_format($devis->montant_total, 2, ',', ' ') }} DH</div>
      </div>
    </div>
  </div>

  <!-- NOTES -->
  @if($devis->notes)
  <div class="notes-box">
    <div class="notes-title">Notes</div>
    <div class="notes-text">{{ $devis->notes }}</div>
  </div>
  @endif

  <!-- FOOTER -->
  <div class="footer">
    <div class="footer-left">
      <span class="footer-brand">{{ $entreprise->nom ?? 'Projetly' }}</span> —
      {{ $entreprise->email ?? '' }} — {{ $entreprise->telephone ?? '' }}
    </div>
    <div class="footer-right">
      Devis {{ $devis->numero }} — Genere le {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>
  </div>

</div>
</body>
</html>