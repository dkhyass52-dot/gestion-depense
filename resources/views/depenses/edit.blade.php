@extends('layouts.app')

@section('content')

<div style="max-width:600px;margin:0 auto">

    <div style="margin-bottom:20px">
        <a href="{{ route('depenses.index') }}"
           style="font-size:12px;color:#4b5563;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
            <svg style="width:14px;height:14px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6 -6"/>
            </svg>
            Retour à la liste
        </a>
        <h1 style="font-size:20px;font-weight:700;color:#f1f5f9;letter-spacing:-.4px;margin:8px 0 0">
            Modifier la dépense
        </h1>
    </div>

    <div style="background:#1a1d21;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:24px">

        @if($errors->any())
            <div style="background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);color:#f87171;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13px">
                <ul style="margin:0;padding-left:16px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('depenses.update', $depense->id) }}">
            @csrf
            @method('PUT')

            @php
                $inputStyle = "width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:9px;padding:10px 13px;font-size:13px;color:#e5e7eb;outline:none;box-sizing:border-box";
                $labelStyle = "font-size:11px;font-weight:600;color:#4b5563;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:.06em";
            @endphp

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px">

                <div style="grid-column:1/-1">
                    <label style="{{ $labelStyle }}">Libellé</label>
                    <input type="text" name="libelle"
                           value="{{ old('libelle', $depense->libelle) }}"
                           style="{{ $inputStyle }}">
                </div>

                <div>
                    <label style="{{ $labelStyle }}">Montant (F)</label>
                    <input type="number" name="montant"
                           value="{{ old('montant', $depense->montant) }}"
                           step="0.01" min="0"
                           style="{{ $inputStyle }}">
                </div>

                <div>
                    <label style="{{ $labelStyle }}">Date</label>
                    <input type="date" name="date"
                           value="{{ old('date', $depense->date->format('Y-m-d')) }}"
                           style="{{ $inputStyle }}">
                </div>

                <div style="grid-column:1/-1">
                    <label style="{{ $labelStyle }}">Catégorie</label>
                    <select name="categorie" style="{{ $inputStyle }};appearance:none">
                        <option value="" style="background:#1a1d21">-- Choisir une catégorie --</option>
                        @foreach(['Alimentation','Transport','Logement','Santé','Éducation','Loisirs','Vêtements','Technologie','Autre'] as $cat)
                            <option value="{{ $cat }}" style="background:#1a1d21"
                                {{ old('categorie', $depense->categorie) === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="grid-column:1/-1">
                    <label style="{{ $labelStyle }}">Note <span style="color:#374151;font-weight:400;text-transform:none">(optionnel)</span></label>
                    <textarea name="note" rows="3"
                              style="{{ $inputStyle }};resize:vertical">{{ old('note', $depense->note) }}</textarea>
                </div>

            </div>

            <div style="display:flex;align-items:center;gap:10px;padding-top:4px">
                <button type="submit"
                        style="background:#A3E635;color:#0f1012;border:none;padding:11px 24px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;letter-spacing:.01em">
                    Mettre à jour
                </button>
                <a href="{{ route('depenses.index') }}"
                   style="font-size:13px;color:#4b5563;text-decoration:none">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>

@endsection