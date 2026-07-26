@extends('layouts.app')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#f1f5f9;letter-spacing:-.4px;margin:0">Mes dépenses</h1>
        <p style="font-size:12px;color:#4b5563;margin:3px 0 0">{{ $depenses->total() }} dépense(s) au total</p>
    </div>
    <a href="{{ route('depenses.create') }}"
       style="display:flex;align-items:center;gap:6px;background:#A3E635;color:#0f1012;text-decoration:none;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:700">
        <svg style="width:14px;height:14px;stroke:#0f1012;stroke-width:2.5" viewBox="0 0 24 24" fill="none">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
        </svg>
        Ajouter
    </a>
</div>

<div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;overflow:hidden">

    @if($depenses->count())

        <!-- En-tête -->
        <div style="display:grid;grid-template-columns:1fr 130px 130px 110px 80px;padding:10px 18px;background:#161a1e;border-bottom:1px solid rgba(255,255,255,.06)">
            @foreach(['Libellé','Catégorie','Montant','Date','Actions'] as $h)
                <span style="font-size:10px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.07em;{{ $loop->last ? 'text-align:right' : '' }}">
                    {{ $h }}
                </span>
            @endforeach
        </div>

        @foreach($depenses as $depense)
            @php
                $catCouleurs = [
                    'Alimentation' => ['bg' => 'rgba(163,230,53,.1)',  'txt' => '#A3E635'],
                    'Transport'    => ['bg' => 'rgba(101,163,13,.1)',   'txt' => '#84cc16'],
                    'Logement'     => ['bg' => 'rgba(77,124,15,.1)',    'txt' => '#65a30d'],
                    'Santé'        => ['bg' => 'rgba(248,113,113,.1)',  'txt' => '#f87171'],
                    'Loisirs'      => ['bg' => 'rgba(251,191,36,.1)',   'txt' => '#fbbf24'],
                    'Vêtements'    => ['bg' => 'rgba(163,230,53,.15)',  'txt' => '#A3E635'],
                    'Éducation'    => ['bg' => 'rgba(96,165,250,.1)',   'txt' => '#60a5fa'],
                    'Technologie'  => ['bg' => 'rgba(167,139,250,.1)', 'txt' => '#a78bfa'],
                    'Autre'        => ['bg' => 'rgba(255,255,255,.05)', 'txt' => '#6b7280'],
                ];
                $style = $catCouleurs[$depense->categorie] ?? ['bg' => 'rgba(255,255,255,.05)', 'txt' => '#6b7280'];
            @endphp

            <div style="display:grid;grid-template-columns:1fr 130px 130px 110px 80px;align-items:center;padding:12px 18px;border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s"
                 onmouseover="this.style.background='rgba(163,230,53,.02)'"
                 onmouseout="this.style.background='transparent'">

                <div>
                    <div style="font-size:13px;font-weight:500;color:#e5e7eb">{{ $depense->libelle }}</div>
                    @if($depense->note)
                        <div style="font-size:11px;color:#4b5563;margin-top:2px">{{ Str::limit($depense->note, 50) }}</div>
                    @endif
                </div>

                <div>
                    <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:500;background:{{ $style['bg'] }};color:{{ $style['txt'] }}">
                        {{ $depense->categorie }}
                    </span>
                </div>

                <div style="font-size:13px;font-weight:700;color:#f87171">
                    − {{ number_format($depense->montant, 0, ',', ' ') }} F
                </div>

                <div style="font-size:12px;color:#4b5563">
                    {{ $depense->date->format('d/m/Y') }}
                </div>

                <div style="display:flex;gap:4px;justify-content:flex-end">
                    <a href="{{ route('depenses.edit', $depense->id) }}"
                       style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);background:transparent;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#4b5563;text-decoration:none"
                       onmouseover="this.style.background='rgba(163,230,53,.1)';this.style.color='#A3E635';this.style.borderColor='rgba(163,230,53,.2)'"
                       onmouseout="this.style.background='transparent';this.style.color='#4b5563';this.style.borderColor='rgba(255,255,255,.07)'">
                        <svg style="width:13px;height:13px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                        </svg>
                    </a>

                    <form action="{{ route('depenses.destroy', $depense->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer cette dépense ?')"
                                style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);background:transparent;border-radius:7px;display:flex;align-items:center;justify-content:center;color:#4b5563;cursor:pointer"
                                onmouseover="this.style.background='rgba(248,113,113,.1)';this.style.color='#f87171';this.style.borderColor='rgba(248,113,113,.2)'"
                                onmouseout="this.style.background='transparent';this.style.color='#4b5563';this.style.borderColor='rgba(255,255,255,.07)'">
                            <svg style="width:13px;height:13px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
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

        @if($depenses->hasPages())
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 18px;border-top:1px solid rgba(255,255,255,.06);background:#161a1e">
                <span style="font-size:11px;color:#374151">
                    Affichage de {{ $depenses->firstItem() }} à {{ $depenses->lastItem() }} sur {{ $depenses->total() }} résultats
                </span>
                <div style="display:flex;gap:4px">
                    @if($depenses->onFirstPage())
                        <span style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;color:#374151">‹</span>
                    @else
                        <a href="{{ $depenses->previousPageUrl() }}"
                           style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;color:#6b7280;text-decoration:none">‹</a>
                    @endif

                    @foreach($depenses->getUrlRange(1, $depenses->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           style="width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;text-decoration:none;font-weight:600;
                           {{ $page == $depenses->currentPage() ? 'background:#A3E635;color:#0f1012;border:1px solid #A3E635' : 'border:1px solid rgba(255,255,255,.07);color:#6b7280' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($depenses->hasMorePages())
                        <a href="{{ $depenses->nextPageUrl() }}"
                           style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;color:#6b7280;text-decoration:none">›</a>
                    @else
                        <span style="width:28px;height:28px;border:1px solid rgba(255,255,255,.07);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;color:#374151">›</span>
                    @endif
                </div>
            </div>
        @endif

    @else
        <div style="padding:60px;text-align:center">
            <div style="width:48px;height:48px;background:rgba(163,230,53,.08);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#A3E635">
                <svg style="width:22px;height:22px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>
                </svg>
            </div>
            <p style="color:#4b5563;font-size:13px;margin:0">Aucune dépense enregistrée.</p>
            <a href="{{ route('depenses.create') }}"
               style="color:#A3E635;text-decoration:none;font-size:13px;font-weight:600;margin-top:6px;display:inline-block">
                Ajouter votre première dépense →
            </a>
        </div>
    @endif

</div>

@endsection