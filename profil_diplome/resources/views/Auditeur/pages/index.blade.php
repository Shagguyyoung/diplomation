@extends('Auditeur.layouts.app')

@section('title', 'Accueil')

@section('content')

    
<main class="bg-gray-100 py-10">

<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <div class="border-b pb-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Compléter mon Profil d'Auditeur</h2>
        <p class="text-gray-600 text-sm">Veuillez remplir toutes les informations.</p>
    </div>

    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-blue-50 p-4 rounded-md border-l-4 border-blue-500">
            <h3 class="text-lg font-semibold text-blue-700 mb-4 italic">1. Informations Personnelles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" required>
                    @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Genre</label>
                    <select name="genre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" required>
                        <option value="">Choisir...</option>
                        <option value="Masculin" {{ old('genre') == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                        <option value="Féminin" {{ old('genre') == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="+225..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" required>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">2. Origine et Naissance</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date de naissance</label>
                    <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lieu de naissance</label>
                    <input type="text" name="lieu_naissance" value="{{ old('lieu_naissance') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">3. Résidence Actuelle</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pays de résidence</label>
                    <input type="text" name="pays_residence" value="{{ old('pays_residence') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Ville de résidence</label>
                    <input type="text" name="ville_residence" value="{{ old('ville_residence') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-4 rounded-md border">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">4. Situation Professionnelle</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Poste occupé</label>
                    <input type="text" name="poste_occupe" value="{{ old('poste_occupe') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Employeur actuel</label>
                    <input type="text" name="employeur" value="{{ old('employeur') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Identifiant</label>
                    <input type="text" name="identifiant" value="{{ old('identifiant') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Filière</label>
                    <input type="text" name="filière" value="{{ old('filière') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 border" required>
                </div>
            </div>
        </div>

        <div class="p-4 border-2 border-dashed border-gray-300 rounded-md bg-white text-center">
            <h3 class="text-md font-semibold text-gray-700 mb-2">5. Photo de profil</h3>
            <input type="file" name="photo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="text-xs text-gray-400 mt-2 italic">Format JPG, PNG accepté (Max 2 Mo)</p>
            @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-200">
                Enregistrer mon Profil
            </button>
        </div>
    </form>
</div>

</main>
@endsection