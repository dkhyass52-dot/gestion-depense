@extends('layouts.app')

@section('content')

@php
    $couleurs = ['#A3E635','#65a30d','#4d7c0f','#365314','#84cc16','#a3e635','#86efac','#bbf7d0'];
@endphp

<!-- Cartes statistiques -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px">

    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:16px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
            <span style="font-size:11px;color:#6b7280;font-weight:500;letter-spacing:.02em">Total général</span>
            <div style="width:32px;height:32px;border-radius:9px;background:rgba(163,230,53,.1);color:#A3E635;display:flex;align-items:center;justify-content:center">
                <svg style="width:15px;height:15px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                    <path d="M14.8 9a2 2 0 0 0 -1.8 -1h-2a2 2 0 1 0 0 4h2a2 2 0 1 0 0 4h-2a2 2 0 0 1 -1.8 -1"/>
                    <path d="M12 6v2m0 8v2"/>
                </svg>
            </div>
        </div>
        <div style="font-size:26px;font-weight:800;color:#f1f5f9;letter-spacing:-.6px;line-height:1">
            {{ number_format($total, 0, ',', ' ') }} F
        </div>
        <div style="font-size:11px;color:#4b5563;margin-top:5px">
            Toutes périodes confondues
        </div>
    </div>

    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:16px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
            <span style="font-size:11px;color:#6b7280;font-weight:500;letter-spacing:.02em">Ce mois</span>
            <div style="width:32px;height:32px;border-radius:9px;background:rgba(163,230,53,.07);color:#84cc16;display:flex;align-items:center;justify-content:center">
                <svg style="width:15px;height:15px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                    <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                </svg>
            </div>
        </div>
        <div style="font-size:26px;font-weight:800;color:#f1f5f9;letter-spacing:-.6px;line-height:1">
            {{ number_format($totalMois, 0, ',', ' ') }} F
        </div>
        <div style="font-size:11px;color:#4b5563;margin-top:5px">
            {{ now()->translatedFormat('F Y') }}
        </div>
    </div>

    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:16px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
            <span style="font-size:11px;color:#6b7280;font-weight:500;letter-spacing:.02em">Cette semaine</span>
            <div style="width:32px;height:32px;border-radius:9px;background:rgba(163,230,53,.05);color:#65a30d;display:flex;align-items:center;justify-content:center">
                <svg style="width:15px;height:15px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M13 10h7l-9 13v-7h-7l9 -13z"/>
                </svg>
            </div>
        </div>
        <div style="font-size:26px;font-weight:800;color:#f1f5f9;letter-spacing:-.6px;line-height:1">
            {{ number_format($totalSemaine, 0, ',', ' ') }} F
        </div>
        <div style="font-size:11px;color:#4b5563;margin-top:5px">
            {{ now()->startOfWeek()->format('d/m') }} — {{ now()->endOfWeek()->format('d/m/Y') }}
        </div>
    </div>

</div>

<!-- Camembert + Formulaire -->
<div style="display:grid;grid-template-columns:1fr 260px;gap:10px;margin-bottom:14px">

    <!-- Camembert -->
    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:16px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <span style="font-size:13px;font-weight:600;color:#e5e7eb">Répartition par catégorie</span>
        </div>

        @if($parCategorie->count())
            <div style="display:flex;align-items:center;gap:20px">
                <div style="width:130px;height:130px;flex-shrink:0">
                    <canvas id="camembert"></canvas>
                </div>
                <div style="flex:1;display:flex;flex-direction:column;gap:9px">
                    @foreach($parCategorie as $cat)
                        @php $pct = $total > 0 ? round(($cat->total / $total) * 100) : 0; @endphp
                        <div style="display:flex;align-items:center;justify-content:space-between">
                            <div style="display:flex;align-items:center;gap:7px">
                                <span style="width:8px;height:8px;border-radius:50%;flex-shrink:0;background:{{ $couleurs[$loop->index % count($couleurs)] }}"></span>
                                <span style="font-size:12px;color:#9ca3af">{{ $cat->categorie }}</span>
                            </div>
                            <div style="display:flex;align-items:center">
                                <span style="font-size:12px;font-weight:600;color:#e5e7eb">{{ number_format($cat->total, 0, ',', ' ') }} F</span>
                                <span style="font-size:10px;color:#4b5563;margin-left:6px;min-width:28px;text-align:right">{{ $pct }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('camembert').getContext('2d');
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: {!! json_encode($parCategorie->pluck('categorie')) !!},
                            datasets: [{
                                data: {!! json_encode($parCategorie->pluck('total')) !!},
                                backgroundColor: {!! json_encode(array_slice($couleurs, 0, $parCategorie->count())) !!},
                                borderWidth: 0,
                                hoverOffset: 6
                            }]
                        },
                        options: {
                            cutout: '70%',
                            plugins: { legend: { display: false } },
                            responsive: true,
                            maintainAspectRatio: true
                        }
                    });
                });
            </script>
        @else
            <div style="text-align:center;padding:40px 0;color:#374151;font-size:13px">
                Aucune dépense enregistrée.
            </div>
        @endif
    </div>

    <!-- Formulaire ajout rapide -->
    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:16px">
        <div style="font-size:13px;font-weight:600;color:#e5e7eb;margin-bottom:14px">Ajouter une dépense</div>

        <form method="POST" action="{{ route('depenses.store') }}">
            @csrf

            <div style="margin-bottom:10px">
                <label style="font-size:10px;font-weight:600;color:#4b5563;display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em">Libellé</label>
                <input type="text" name="libelle" placeholder="Ex : Courses supermarché"
                    style="width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 11px;font-size:12px;color:#e5e7eb;outline:none">
            </div>

            <div style="margin-bottom:10px">
                <label style="font-size:10px;font-weight:600;color:#4b5563;display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em">Montant (F)</label>
                <input type="number" name="montant" placeholder="Ex : 5000" step="0.01" min="0"
                    style="width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 11px;font-size:12px;color:#e5e7eb;outline:none">
            </div>

            <div style="margin-bottom:10px">
                <label style="font-size:10px;font-weight:600;color:#4b5563;display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em">Date</label>
                <input type="date" name="date" value="{{ now()->format('Y-m-d') }}"
                    style="width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 11px;font-size:12px;color:#e5e7eb;outline:none">
            </div>

            <div style="margin-bottom:10px">
                <label style="font-size:10px;font-weight:600;color:#4b5563;display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em">Catégorie</label>
                <select name="categorie"
                    style="width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 11px;font-size:12px;color:#e5e7eb;outline:none;appearance:none">
                    <option value="" style="background:#1a1d21">-- Catégorie --</option>
                    @foreach(['Alimentation','Transport','Logement','Santé','Éducation','Loisirs','Vêtements','Technologie','Autre'] as $cat)
                        <option value="{{ $cat }}" style="background:#1a1d21">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                style="width:100%;background:#A3E635;color:#0f1012;border:none;padding:10px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;margin-top:6px;letter-spacing:.01em">
                Ajouter la dépense
            </button>

        </form>
    </div>

</div>

<!-- Tableau dépenses récentes -->
<div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;overflow:hidden">

    <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid rgba(255,255,255,.06);background:#161a1e">
        <span style="font-size:13px;font-weight:600;color:#e5e7eb">Dépenses récentes</span>
        <a href="{{ route('depenses.index') }}"
           style="font-size:12px;color:#A3E635;text-decoration:none;font-weight:500">
            Voir tout →
        </a>
    </div>

    @if($dernieres->count())

        <!-- En-tête -->
        <div style="display:grid;grid-template-columns:1fr 120px 120px 100px 80px;padding:10px 18px;border-bottom:1px solid rgba(255,255,255,.06);background:#161a1e">
            @foreach(['Libellé','Catégorie','Montant','Date','Actions'] as $h)
                <span style="font-size:10px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.07em;{{ $loop->last ? 'text-align:right' : '' }}">
                    {{ $h }}
                </span>
            @endforeach
        </div>

        @foreach($dernieres as $depense)
            @php
                $catCouleurs = [
                    'Alimentation' => ['bg' => 'rgba(163,230,53,.1)', 'txt' => '#A3E635'],
                    'Transport'    => ['bg' => 'rgba(101,163,13,.1)',  'txt' => '#84cc16'],
                    'Logement'     => ['bg' => 'rgba(77,124,15,.1)',   'txt' => '#65a30d'],
                    'Santé'        => ['bg' => 'rgba(248,113,113,.1)', 'txt' => '#f87171'],
                    'Loisirs'      => ['bg' => 'rgba(251,191,36,.1)',  'txt' => '#fbbf24'],
                    'Vêtements'    => ['bg' => 'rgba(163,230,53,.15)', 'txt' => '#A3E635'],
                    'Éducation'    => ['bg' => 'rgba(96,165,250,.1)',  'txt' => '#60a5fa'],
                    'Technologie'  => ['bg' => 'rgba(167,139,250,.1)', 'txt' => '#a78bfa'],
                ];
                $style = $catCouleurs[$depense->categorie] ?? ['bg' => 'rgba(255,255,255,.05)', 'txt' => '#6b7280'];
            @endphp
            <div style="display:grid;grid-template-columns:1fr 120px 120px 100px 80px;align-items:center;padding:11px 18px;border-bottom:1px solid rgba(255,255,255,.04)">

                <div>
                    <div style="font-size:13px;font-weight:500;color:#e5e7eb">{{ $depense->libelle }}</div>
                    @if($depense->note)
                        <div style="font-size:11px;color:#4b5563;margin-top:1px">{{ Str::limit($depense->note, 40) }}</div>
                    @endif
                </div>

                <div>
                    <span style="display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:500;background:{{ $style['bg'] }};color:{{ $style['txt'] }}">
                        {{ $depense->categorie }}
                    </span>
                </div>

                <div style="font-size:13px;font-weight:700;color:#f87171">
                    − {{ number_format($depense->montant, 0, ',', ' ') }} F
                </div>

                <div style="font-size:11px;color:#4b5563">
                    {{ $depense->date->format('d/m/Y') }}
                </div>

                <div style="display:flex;gap:4px;justify-content:flex-end">
                    <a href="{{ route('depenses.edit', $depense->id) }}"
                       style="width:26px;height:26px;border:1px solid rgba(255,255,255,.07);background:transparent;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#4b5563;text-decoration:none">
                        <svg style="width:12px;height:12px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                        </svg>
                    </a>
                    <form action="{{ route('depenses.destroy', $depense->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer ?')"
                                style="width:26px;height:26px;border:1px solid rgba(255,255,255,.07);background:transparent;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#4b5563;cursor:pointer">
                            <svg style="width:12px;height:12px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7l16 0"/>
                                <path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                            </svg>
                        </button>
                    </form>
                </div>

            </div>
        @endforeach

    @else
        <div style="padding:50px;text-align:center;color:#374151;font-size:13px">
            Aucune dépense enregistrée.
            <a href="{{ route('depenses.create') }}" style="color:#A3E635;text-decoration:none;display:block;margin-top:6px;font-weight:600">
                Ajouter votre première dépense →
            </a>
        </div>
    @endif

</div>

@endsection