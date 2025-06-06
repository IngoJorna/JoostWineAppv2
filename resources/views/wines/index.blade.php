<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="space-y-6">
                @foreach($wines as $wine)
                    <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 transform transition-all duration-300 hover:scale-[1.02] hover:shadow-xl">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-2xl font-semibold text-white">{{ $wine->Name }}</h2>
                                <p class="text-gray-300 mt-1">{{ $wine->Year }} • {{ $wine->Quantity }} bottles</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    @if($wine->Kind === 'Red') bg-red-900/50 text-red-200
                                    @elseif($wine->Kind === 'White') bg-yellow-900/50 text-yellow-200
                                    @else bg-pink-900/50 text-pink-200
                                    @endif">
                                    {{ $wine->Kind }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout> 