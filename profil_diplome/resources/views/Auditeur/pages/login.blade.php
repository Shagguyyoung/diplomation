@extends('Auditeur.layouts.app')

@section('title', 'connexion')

@section('content')
    <main class=" min-h-13.5 w-17.5 bg-gray-100 py-10 max-w-4xl mx-auto my-10  p-8 rounded-lg shadow-md">
    <form action="" class=" items-center justify-center">
        <div>
            <label for="" class="block text-sm font-medium text-gray-700">IDENTIFIANT</label>
            <input type="text" placeholder="identifiant" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" >
        </div>
        <div>
            <label for="" class="block text-sm font-medium text-gray-700">MOT DE PASSE</label>
            <input type="text" placeholder="mot de passe" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" >
        </div>
        <div class="flex justify-center pt-4">
        <a href="index" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-200">
             Se connecter
        </a>
    </div>
</form>
</main>
@endsection