<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function getPrenoms() {
        return ["Sylvain", "Zak", "Oliv", "Mamad"];
    }

    public function index()
    {
        $prenoms = $this->getPrenoms();
        return view('home', [
            'prenoms' => $prenoms
        ]);
    }

    public function show(string $id)
    {
        $prenoms = $this->getPrenoms();

        if (!isset($prenoms[$id])) {
            abort(404);
        }

        $prenomSelect = $prenoms[$id];

        $text = "ALLLO Vous avez cliqué sur l'élément avec l'ID : " . $id . " (Prénom : " . $prenomSelect . ")";

        return view('show', [
            'Detail' => $text
        ]);
    }
}
