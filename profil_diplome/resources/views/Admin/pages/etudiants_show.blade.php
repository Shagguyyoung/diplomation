@extends('Admin.layouts.app2')

@section('title', 'acceuil_list')

@section('content')

<main class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen p-8">

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl p-8">

    <h1 class="text-3xl font-bold text-indigo-700 mb-6">
        👨‍🎓 Détails de l’étudiant
    </h1>
    <div class="flex justify-center mb-8">
    <div class="relative">
        <img src="{{ asset('storage/'.$auditeur->photo_path) }}"
     class="w-32 h-32 rounded-full object-cover shadow">


        <!-- Badge statut -->
        <span class="absolute bottom-2 right-2 w-5 h-5 rounded-full
             'bg-red-500' : 'bg-yellow-400')">
        </span>
    </div>
</div>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <p class="font-semibold text-gray-600">Nom</p>
            <p class="text-lg"></p>
        </div>

        <div>
            <p class="font-semibold text-gray-600">Prénom</p>
            <p class="text-lg"></p>
        </div>

        <div>
            <p class="font-semibold text-gray-600">Email</p>
            
        </div>

        <div>
            <p class="font-semibold text-gray-600">Téléphone</p>
            
        </div>

        <div>
            <p class="font-semibold text-gray-600">Date de naissance</p>
           
        </div>

        <div>
            <p class="font-semibold text-gray-600">Lieu de naissance</p>
            
        </div>

        <div>
            <p class="font-semibold text-gray-600">Pays de résidence</p>
            
        </div>

        <div>
            <p class="font-semibold text-gray-600">Ville de résidence</p>
            
        </div>
        <div>
            <p class="font-semibold text-gray-600">Poste occupé</p>
            
        </div>
        <div>
            <p class="font-semibold text-gray-600">Employeur</p>
            
        </div>

        <div>
            <p class="font-semibold text-gray-600">Identifiant</p>
            
        </div>
        <div>
            <p class="font-semibold text-gray-600">Filière</p>
            
        </div>

    </div>

    <div class="mt-8 flex justify-between">
        <a href="{{ url()->previous() }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
            ← Retour
        </a>

        if()
            <div class="space-x-2">
                <form method="POST" action="" class="inline">
                    @csrf
                    <button class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg">
                        Valider
                    </button>
                </form>

                <form method="POST" action="" class="inline">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg">
                        Rejeter
                    </button>
                </form>
            </div>
        endif
    </div>

</div>

</main>
</html>
@endsection