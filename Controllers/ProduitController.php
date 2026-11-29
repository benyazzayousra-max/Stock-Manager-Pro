<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $produits = Produit::when($search, function ($query) use ($search) {
            $query->where('nom_produit', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%");
        })->latest()->get();

        return view('produits.index', compact('produits', 'search'));
    }

    public function create()
    {
        return view('produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_produit' => 'required',
            'reference' => 'required|unique:produits,reference',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'quantite' => 'required|integer',
            'seuil_alerte' => 'required|integer',
        ], [
            'nom_produit.required' => 'Le nom du produit est obligatoire.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà.',
            'prix_achat.required' => 'Le prix achat est obligatoire.',
            'prix_vente.required' => 'Le prix vente est obligatoire.',
            'quantite.required' => 'La quantité est obligatoire.',
            'seuil_alerte.required' => 'Le seuil d’alerte est obligatoire.',
        ]);

        Produit::create($request->all());

        return redirect('/produits')->with('success', 'Produit ajouté avec succès.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, string $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'nom_produit' => 'required',
            'reference' => 'required|unique:produits,reference,' . $produit->id,
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'quantite' => 'required|integer',
            'seuil_alerte' => 'required|integer',
        ], [
            'nom_produit.required' => 'Le nom du produit est obligatoire.',
            'reference.required' => 'La référence est obligatoire.',
            'reference.unique' => 'Cette référence existe déjà.',
            'prix_achat.required' => 'Le prix achat est obligatoire.',
            'prix_vente.required' => 'Le prix vente est obligatoire.',
            'quantite.required' => 'La quantité est obligatoire.',
            'seuil_alerte.required' => 'Le seuil d’alerte est obligatoire.',
        ]);

        $produit->update($request->all());

        return redirect('/produits')->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(string $id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect('/produits')->with('success', 'Produit supprimé avec succès.');
    }
}