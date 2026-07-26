<?php

namespace App\Http\Controllers;

use App\Models\Depense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepenseController extends Controller
{
    private function regles(): array
    {
        return [
            'libelle'   => 'required|string|max:255',
            'montant'   => 'required|numeric|min:0',
            'date'      => 'required|date',
            'categorie' => 'required|string|max:100',
            'note'      => 'nullable|string|max:500',
        ];
    }

    public function dashboard()
    {
        $userId = Auth::id();

        // Total général
        $total = Depense::where('user_id', $userId)->sum('montant');

        // Total du mois en cours
        $totalMois = Depense::where('user_id', $userId)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('montant');

        // Total de la semaine en cours
        $totalSemaine = Depense::where('user_id', $userId)
            ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('montant');

        // Dépenses par mois (12 derniers mois) pour le graphique
        $parMois = Depense::where('user_id', $userId)
            ->selectRaw('MONTH(date) as mois, YEAR(date) as annee, SUM(montant) as total')
            ->whereYear('date', now()->year)
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('YEAR(date), MONTH(date)')
            ->get();

        // Dernières dépenses
        $dernieres = Depense::where('user_id', $userId)
            ->latest('date')
            ->take(5)
            ->get();

        // Dépenses par catégorie
        $parCategorie = Depense::where('user_id', $userId)
            ->selectRaw('categorie, SUM(montant) as total')
            ->groupBy('categorie')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', compact(
            'total', 'totalMois', 'totalSemaine',
            'parMois', 'dernieres', 'parCategorie'
        ));
    }

    public function index()
    {
        $depenses = Depense::where('user_id', Auth::id())
            ->latest('date')
            ->paginate(10);

        return view('depenses.index', compact('depenses'));
    }

    public function create()
    {
        return view('depenses.create');
    }

    public function store(Request $request)
    {
        $d = $request->validate($this->regles());
        $d['user_id'] = Auth::id();

        Depense::create($d);

        return redirect()
            ->route('depenses.index')
            ->with('succes', 'Dépense ajoutée !');
    }

    public function edit(Depense $depense)
    {
        abort_if($depense->user_id !== Auth::id(), 403);
        return view('depenses.edit', compact('depense'));
    }

    public function update(Request $request, Depense $depense)
    {
        abort_if($depense->user_id !== Auth::id(), 403);

        $d = $request->validate($this->regles());
        $depense->update($d);

        return redirect()
            ->route('depenses.index')
            ->with('succes', 'Dépense modifiée !');
    }

    public function destroy(Depense $depense)
    {
        abort_if($depense->user_id !== Auth::id(), 403);

        $depense->delete();

        return back()->with('succes', 'Dépense supprimée.');
    }
}