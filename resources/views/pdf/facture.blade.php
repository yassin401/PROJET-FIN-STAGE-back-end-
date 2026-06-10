<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1a1a2e; }
  .page { padding: 40px; }

  .header { display: table; width: 100%; margin-bottom: 40px; padding-bottom: 24px; border-bottom: 3px solid #10B981; }
  .header-left  { display: table-cell; width: 50%; vertical-align: top; }
  .header-right { display: table-cell; width: 50%; vertical-align: top; text-align: right; }
  .app_logo { width: 50%; }

  .company-logo { width: 60px; height: 60px; border-radius: 12px; margin-bottom: 10px; }
  .company-name { font-size: 22px; font-weight: bold; color: #10B981; }
  .company-info { font-size: 11px; color: #6b7280; margin-top: 6px; line-height: 1.6; }

  .doc-title  { font-size: 38px; font-weight: bold; color: #111827; letter-spacing: 4px; text-transform: uppercase; }
  .doc-number { font-size: 14px; color: #374151; font-weight: bold; margin-top: 6px; font-family: monospace; background: #f3f4f6; padding: 4px 12px; border-radius: 6px; display: inline-block; }
  .doc-date   { font-size: 11px; color: #6b7280; margin-top: 8px; }

  .badge { display: inline-block; margin-top: 10px; padding: 4px 14px; border-radius: 20px; font-size: 10px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
  .badge-non_payee           { background: #fee2e2; color: #991b1b; }
  .badge-partiellement_payee { background: #fef3c7; color: #92400e; }
  .badge-payee               { background: #d1fae5; color: #065f46; }

  .info-section { display: table; width: 100%; margin-bottom: 32px; border-spacing: 16px 0; }
  .info-box { display: table-cell; width: 50%; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px 20px; vertical-align: top; }
  .info-box-title  { font-size: 9px; font-weight: bold; color: #9ca3af; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e5e7eb; }
  .info-box-name   { font-size: 14px; font-weight: bold; color: #111827; margin-bottom: 6px; }
  .info-box-detail { font-size: 11px; color: #6b7280; line-height: 1.7; }
  .client-logo { width: 40px; height: 40px; border-radius: 8px; margin-bottom: 8px; }

  table { width: 100%; border-collapse: collapse; overflow: hidden; }
  thead tr { background: #111827; color: white; }
  thead th { padding: 13px 16px; text-align: left; font-size: 10px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
  thead th.right { text-align: right; }
  tbody tr { border-bottom: 1px solid #f3f4f6; }
  tbody tr:nth-child(even) { background: #f9fafb; }
  tbody td { padding: 13px 16px; font-size: 12px; color: #374151; }
  tbody td.right { text-align: right; font-weight: 600; }
  tbody td.total-cell { text-align: right; font-weight: bold; color: #10B981; font-size: 13px; }
  .row-num { font-size: 11px; color: #9ca3af; font-family: monospace; }

  .total-section { display: table; width: 100%; margin: 24px 0 32px; }
  .total-spacer  { display: table-cell; width: 50%; }
  .total-box     { display: table-cell; width: 50%; vertical-align: top; }

  .totaux-table { width: 100%; border-collapse: collapse; }
  .totaux-table td { padding: 9px 16px; font-size: 12px; border-bottom: 1px solid #f3f4f6; }
  .totaux-table td:last-child { text-align: right; font-weight: 600; }

  .grand-total { background: linear-gradient(135deg, #111827, #1f2937); border-radius: 10px; padding: 16px 20px; margin-top: 12px; display: table; width: 100%; }
  .grand-total-label { display: table-cell; font-size: 13px; font-weight: bold; color: white; letter-spacing: 1px; text-transform: uppercase; }
  .grand-total-value { display: table-cell; text-align: right; font-size: 20px; font-weight: bold; color: #10B981; }

  .paiement-section { display: table; width: 100%; margin-bottom: 32px; border-spacing: 16px 0; }
  .paiement-box { display: table-cell; width: 33.33%; border-radius: 10px; padding: 16px 20px; text-align: center; }
  .paiement-label { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
  .paiement-value { font-size: 18px; font-weight: bold; }
  .box-total   { background: #f9fafb; border: 1px solid #e5e7eb; }
  .box-paye    { background: #d1fae5; border: 1px solid #6ee7b7; }
  .box-reste   { background: #fee2e2; border: 1px solid #fca5a5; }
  .color-total { color: #111827; }
  .color-paye  { color: #065f46; }
  .color-reste { color: #991b1b; }

  .notes-box { background: #f9fafb; border: 1px solid #e5e7eb; border-left: 4px solid #10B981; border-radius: 8px; padding: 16px 20px; margin-bottom: 32px; }
  .notes-title { font-size: 10px; font-weight: bold; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
  .notes-text { font-size: 12px; color: #374151; line-height: 1.6; }

  .footer { border-top: 1px solid #e5e7eb; padding-top: 20px; display: table; width: 100%; }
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
      <div class="doc-title">FACTURE</div>
      <div class="doc-number">{{ $facture->numero }}</div>
      <div class="doc-date">Date : {{ \Carbon\Carbon::parse($facture->date)->format('d/m/Y') }}</div>
      <div>
        <span class="badge badge-{{ $facture->statut }}">
          {{ strtoupper(str_replace('_', ' ', $facture->statut)) }}
        </span>
      </div>
    </div>
  </div>

  <!-- CLIENT + PROJET -->
  <div class="info-section">
    <div class="info-box">
      <div class="info-box-title">Facture a</div>
      @if($facture->client && $facture->client->logo)
        <img src="{{ storage_path('app/public/' . $facture->client->logo) }}" class="client-logo" alt="logo">
      @endif
      <div class="info-box-name">{{ $facture->client->nom ?? '—' }}</div>
      <div class="info-box-detail">
        {{ $facture->client->email ?? '' }}<br>
        {{ $facture->client->telephone ?? '' }}<br>
        {{ $facture->client->adresse ?? '' }}
      </div>
    </div>
    <div class="info-box">
      <div class="info-box-title">Projet</div>
      <div class="info-box-name">{{ $facture->projet->titre ?? '—' }}</div>
      <div class="info-box-detail">{{ $facture->projet->description ?? '' }}</div>
    </div>
  </div>

  <!-- TABLEAU LIGNES -->
  <table style="margin-bottom:24px;">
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
      @foreach($facture->lignes as $i => $ligne)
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

  <!-- TOTAL -->
  <div class="total-section">
    <div class="total-spacer"></div>
    <div class="total-box">
      <table class="totaux-table">
        <tr>
          <td style="color:#6b7280;">Sous-total HT</td>
          <td style="color:#374151;">{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</td>
        </tr>
        <tr>
          <td style="color:#065f46;">Montant paye</td>
          <td style="color:#065f46;">{{ number_format($facture->montant_paye, 2, ',', ' ') }} DH</td>
        </tr>
        <tr>
          <td style="color:#991b1b; font-weight:bold;">Reste a payer</td>
          <td style="color:#991b1b; font-weight:bold;">{{ number_format($facture->montant_total - $facture->montant_paye, 2, ',', ' ') }} DH</td>
        </tr>
      </table>
      <div class="grand-total">
        <div class="grand-total-label">Total</div>
        <div class="grand-total-value">{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</div>
      </div>
    </div>
  </div>

  <!-- PAIEMENT RESUME -->
  <div class="paiement-section">
    <div class="paiement-box box-total">
      <div class="paiement-label">Total facture</div>
      <div class="paiement-value color-total">{{ number_format($facture->montant_total, 2, ',', ' ') }} DH</div>
    </div>
    <div class="paiement-box box-paye">
      <div class="paiement-label">Montant paye</div>
      <div class="paiement-value color-paye">{{ number_format($facture->montant_paye, 2, ',', ' ') }} DH</div>
    </div>
    <div class="paiement-box box-reste">
      <div class="paiement-label">Reste a payer</div>
      <div class="paiement-value color-reste">{{ number_format($facture->montant_total - $facture->montant_paye, 2, ',', ' ') }} DH</div>
    </div>
  </div>

  <!-- NOTES -->
  @if($facture->notes)
  <div class="notes-box">
    <div class="notes-title">Notes</div>
    <div class="notes-text">{{ $facture->notes }}</div>
  </div>
  @endif

  <!-- FOOTER -->
  <div class="footer">
    <div class="footer-left">
      <span class="footer-brand">{{ $entreprise->nom ?? 'Projetly' }}</span> —
      {{ $entreprise->email ?? '' }} — {{ $entreprise->telephone ?? '' }}
    </div>
    <div class="footer-right">
      Facture {{ $facture->numero }} — Generee le {{ \Carbon\Carbon::now()->format('d/m/Y') }}
    </div>
  </div>

</div>
</body>
</html>