<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                <div class="p-6 text-gray-900">
                    <h1 class="text-3xl font-bold text-green-600 mb-2">✅ ¡Has ingresado con éxito!</h1>
                    <p class="text-lg">Esta es tu área privada. Solo los usuarios registrados (como tú) pueden ver esta vista del Dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>