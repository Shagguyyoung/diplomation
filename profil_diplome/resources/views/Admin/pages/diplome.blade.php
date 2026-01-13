@extends('Admin.layouts.app2')

@section('title', 'acceuil_diplome')

@section('content')

<main class=" bg-linear-to-br from-indigo-600 to-purple-700 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md px-8 py-4 flex justify-between items-center  w-full">
        <h1 class="text-2xl font-bold text-indigo-700">🎓 Administration Diplômes</h1>
         
        <span class="text-gray-600">Connecté en tant qu’Admin</span>
        <button onclick="openModal()"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg shadow font-semibold">
           📊 Données
      </button>

    </nav>

    <!-- Modal -->
<div id="dataModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50
            transition-opacity duration-300">

    <div id="modalBox"
         class="bg-white rounded-2xl shadow-2xl w-96 p-6
                transform scale-95 opacity-0
                transition-all duration-300 ease-out">

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-emerald-600">Gestion des données</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 text-2xl">&times;</button>
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            <a href="export"
               class="block w-full text-center bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-lg shadow font-semibold">
                📤 Exporter les étudiants
            </a>

            <a href="import"
               class="block w-full text-center bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg shadow font-semibold">
                📥 Importer les étudiants
            </a>
        </div>

    </div>
</div>



    <!-- Contenu -->
    <div class="max-w-7xl mx-auto mt-10 bg-white rounded-2xl shadow-2xl p-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-4">
    📁 Promotions
</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    <!-- Promotion DATA -->
    <div onclick="showPromotion('data')"
         class="cursor-pointer bg-indigo-100 hover:bg-indigo-200 transition p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-indigo-700">📊 Data</h3>
        <p class="text-gray-600 mt-2">Promotion Data Analyst</p>
    </div>

    <!-- Promotion FINANCE -->
    <div onclick="showPromotion('finance')"
         class="cursor-pointer bg-emerald-100 hover:bg-emerald-200 transition p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-emerald-700">💰 Finance</h3>
        <p class="text-gray-600 mt-2">Promotion Finance</p>
    </div>

    <!-- Promotion LOGISTIQUE -->
    <div onclick="showPromotion('logistique')"
         class="cursor-pointer bg-orange-100 hover:bg-orange-200 transition p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-orange-700">🚚 Logistique</h3>
        <p class="text-gray-600 mt-2">Promotion Logistique</p>
    </div>

</div>

        <h2 class="text-3xl font-extrabold text-gray-800 mb-6">
            📄 Liste des étudiants
        </h2>
<div class="flex gap-4 mb-6">
    <a href="{{ route('admin.diplome') }}"
       class="px-4 py-2 rounded-lg bg-gray-500 text-white">
        Tous
    </a>

    <a href="{{ route('admin.diplome', 'data') }}"
       class="px-4 py-2 rounded-lg bg-indigo-600 text-white">
        Data
    </a>

    <a href="{{ route('admin.diplome', 'finance') }}"
       class="px-4 py-2 rounded-lg bg-emerald-600 text-white">
        Finance
    </a>

    <a href="{{ route('admin.diplome', 'logistique') }}"
       class="px-4 py-2 rounded-lg bg-purple-600 text-white">
        Logistique
    </a>
</div>

        <div id="studentsSection" class="overflow-x-auto hidden">
            <table class="w-full border-collapse rounded-xl overflow-hidden">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="py-4 px-3 text-left">Nom</th>
                        <th class="py-4 px-3 text-left">Prénom</th>
                        <th class="py-4 px-3 text-left">Identifiant</th>
                        <th class="py-4 px-3 text-left">Email</th>
                        <th class="py-4 px-3 text-left">Filière</th>
                        <th class="py-4 px-3 text-center">Statut</th>
                        <th class="py-4 px-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <!-- Exemple ligne -->
                    <tr class="hover:bg-gray-100 transition student-row" data-promo="data">
    <td class="py-3 px-3">KOUAME</td>
    <td class="py-3 px-3">Jean</td>
    <td class="py-3 px-3">ISMLOG11CI002</td>
    <td class="py-3 px-3 text-indigo-600">jean@email.com</td>
    <td class="py-3 px-3">Data</td>
    <td class="py-3 px-3 text-center">
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
            En attente
        </span>
    </td>
    <td class="py-3 px-3 text-center space-x-2">
        <a href="etudiants_show"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            Voir
        </a>
    </td>
</tr>

<tr class="hover:bg-gray-100 transition student-row" data-promo="data"></tr>
    <td class="py-3 px-3">KOUAME</td>
    <td class="py-3 px-3">Jean</td>
    <td class="py-3 px-3">ISMLOG11CI002</td>
    <td class="py-3 px-3 text-indigo-600">jean@email.com</td>
    <td class="py-3 px-3">Data</td>
    <td class="py-3 px-3 text-center">
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
            En attente
        </span>
    </td>
    <td class="py-3 px-3 text-center space-x-2">
        <a href="etudiants_show"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            Voir
        </a>
    </td>
</tr>

<tr class="hover:bg-gray-100 transition student-row" data-promo="data"></tr>
    <td class="py-3 px-3">KOUAME</td>
    <td class="py-3 px-3">Jean</td>
    <td class="py-3 px-3">ISMLOG11CI002</td>
    <td class="py-3 px-3 text-indigo-600">jean@email.com</td>
    <td class="py-3 px-3">Data</td>
    <td class="py-3 px-3 text-center">
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
            En attente
        </span>
    </td>
    <td class="py-3 px-3 text-center space-x-2">
        <a href="etudiants_show"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            Voir
        </a>
    </td>
</tr>

<tr class="hover:bg-gray-100 transition student-row" data-promo="data"></tr>
    <td class="py-3 px-3">KOUAME</td>
    <td class="py-3 px-3">Jean</td>
    <td class="py-3 px-3">ISMLOG11CI002</td>
    <td class="py-3 px-3 text-indigo-600">jean@email.com</td>
    <td class="py-3 px-3">Data</td>
    <td class="py-3 px-3 text-center">
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
            En attente
        </span>
    </td>
    <td class="py-3 px-3 text-center space-x-2">
        <a href="etudiants_show"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            Voir
        </a>
    </td>
</tr>

<tr class="hover:bg-gray-100 transition student-row" data-promo="data"></tr>
    <td class="py-3 px-3">KOUAME</td>
    <td class="py-3 px-3">Jean</td>
    <td class="py-3 px-3">ISMLOG11CI002</td>
    <td class="py-3 px-3 text-indigo-600">jean@email.com</td>
    <td class="py-3 px-3">Data</td>
    <td class="py-3 px-3 text-center">
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
            En attente
        </span>
    </td>
    <td class="py-3 px-3 text-center space-x-2">
        <a href="etudiants_show"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
            Voir
        </a>
    </td>
</tr>



                    <!-- Tu pourras boucler ici avec foreach -->
                     @foreach($auditeurs as $auditeur)
<tr class="hover:bg-gray-100">
    <td class="py-3 px-3">{{ $auditeur->nom }}</td>
    <td class="py-3 px-3">{{ $auditeur->prenom }}</td>
    <td class="py-3 px-3">{{ $auditeur->identifiant }}</td>
    <td class="py-3 px-3 text-indigo-600">{{ $auditeur->user->email }}</td>
    <td class="py-3 px-3">{{ $auditeur->filiere }}</td>

    <td class="py-3 px-3 text-center">
        <span class="px-3 py-1 rounded-full text-sm
            {{ $auditeur->status === 'valide' ? 'bg-green-100 text-green-700' :
               ($auditeur->status === 'rejete' ? 'bg-red-100 text-red-700' :
               'bg-yellow-100 text-yellow-700') }}">
            {{ ucfirst(str_replace('_',' ',$auditeur->status)) }}
        </span>
    </td>

    <td class="py-3 px-3 text-center">
        <a href="{{ route('admin.etudiants.show', $auditeur->id) }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
            Voir
        </a>
    </td>
</tr>
@endforeach

@forelse($auditeurs as $auditeur)
            <tr class="hover:bg-gray-100">
                <td class="py-3 px-3">{{ $auditeur->nom }}</td>
                <td class="py-3 px-3">{{ $auditeur->prenom }}</td>
                <td class="py-3 px-3">{{ $auditeur->identifiant }}</td>
                <td class="py-3 px-3">{{ $auditeur->user->email }}</td>
                <td class="py-3 px-3">{{ ucfirst($auditeur->promotion) }}</td>
                <td class="py-3 px-3 text-center">
                    <a href="{{ route('admin.etudiants.show', $auditeur->id) }}"
                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">
                        Voir
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-6 text-gray-500">
                    Aucun étudiant trouvé
                </td>
            </tr>
        @endforelse

                     
                     
                </tbody>
            </table>
        </div>

    </div>

    <!-- Footer -->
    <footer class="text-center text-black mt-10 pb-6 opacity-80">
        © {{ date('Y') }} Système de Diplômes – Admin
    </footer>

</main>





<!--//****SCRIPT******* */ -->
<script>
    function toggleModal() {
        document.getElementById('dataModal').classList.toggle('hidden');
    }
</script>
<script>
    function openModal() {
        const modal = document.getElementById('dataModal');
        const box = document.getElementById('modalBox');

        modal.classList.remove('hidden');

        setTimeout(() => {
            box.classList.remove('scale-95', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('dataModal');
        const box = document.getElementById('modalBox');

        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
<!-- AFFICHAGE DES AUDITEURS -->
 <script>
    function showPromotion(promotion) {
        const section = document.getElementById('studentsSection');
        const rows = document.querySelectorAll('.student-row');

        section.classList.remove('hidden');

        rows.forEach(row => {
            if (row.dataset.promo === promotion) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }
</script>


@endsection

