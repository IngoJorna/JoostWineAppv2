<x-app-layout>
    <div class="min-h-screen bg-[#1A1A1A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-[#2D2D2D] rounded-lg shadow-lg p-6 relative">
                <!-- Close Button -->
                <div class="absolute top-4 right-4 flex space-x-4">
                    <a href="{{ route('wines.edit', $wine) }}" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <a href="{{ route('wines.index') }}" class="text-gray-400 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                </div>

                <h2 class="text-2xl font-semibold text-white mb-6">Wine Details</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Required Fields -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Name</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Name }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Year</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Year }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Quantity</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Quantity }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Kind</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Kind }}
                        </div>
                    </div>

                    <!-- Optional Fields -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Winery</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Winery ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Grape</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Grape ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Price</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Price ? '€' . number_format($wine->Price, 2) : 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Shop</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Shop ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Qualification</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Qualification ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Type</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Type ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Size</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Size ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Shelf Life Start</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->ShelfLifeStart ? $wine->ShelfLifeStart->format('Y-m-d') : 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Shelf Life End</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->ShelfLifeEnd ? $wine->ShelfLifeEnd->format('Y-m-d') : 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Region</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Region ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Country</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Country ?? 'Not specified' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300">Storage</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2">
                            {{ $wine->Storage ?? 'Not specified' }}
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Comment</label>
                        <div class="mt-1 block w-full bg-[#3D3D3D] text-white rounded-md p-2 min-h-[80px]">
                            {{ $wine->Comment ?? 'No comments' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 