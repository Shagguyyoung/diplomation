<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    /* ================= AUDITEUR ================= */

    public function login()
    {
        return view('Auditeur.pages.login');
    }

    public function index()
    {
        $user = Auth::user();

        // relation user -> etudiant (profil auditeur)
        $profil = $user->etudiant ?? null;

        return view('Auditeur.pages.index', compact('user', 'profil'));
    }

    /* ================= ADMIN ================= */

    // Page principale diplômes (liste des auditeurs)
    public function diplome($promotion = null)
    {
        if ($promotion) {
            $auditeurs = Etudiant::where('promotion', $promotion)->get();
        } else {
            $auditeurs = Etudiant::all();
        }

        return view('Admin.pages.diplome', compact('auditeurs', 'promotion'));
    }

    // Page export
    public function export()
    {
        $auditeurs = Etudiant::all();

        return view('Admin.pages.export', compact('auditeurs'));
    }

    // Page import
    public function import()
    {
        return view('Admin.pages.import');
    }

    // Voir un auditeur précis
    public function etudiants_show($id)
    {
        $auditeur = Etudiant::findOrFail($id);

        return view('Admin.pages.etudiants_show', compact('auditeur'));
    }
}
