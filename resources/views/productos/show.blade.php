@extends('layouts.master')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <div class="mb-6">
            <a
                href="{{ route('productos.web.index') }}"
                class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-medium transition duration-200"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Volver a Productos
            </a>
        </div>

        <!-- Product Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                <!-- Product Image Section -->
                <div class="flex items-center justify-center bg-gray-100 rounded-lg p-6">
                    @if(isset($producto->imagen) && $producto->imagen)
                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            alt="{{ $producto->nombre }}"
                            class="w-full h-auto object-cover rounded-lg"
                        />
                    @else
                        <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Details Section -->
                <div class="flex flex-col justify-between">
                    <div class="space-y-6">
                        <!-- Product Name -->
                        <div>
                            <h1 class="text-4xl font-bold text-gray-900">{{ $producto->nombre }}</h1>
                        </div>

                        <!-- Price -->
                        <div class="border-t border-b border-gray-200 py-4">
                            <p class="text-gray-600 text-sm mb-2">Precio</p>
                            <p class="text-4xl font-bold text-indigo-600">${{ number_format($producto->precio, 2) }}</p>
                        </div>

                        <!-- Stock -->
                        <div>
                            <p class="text-gray-600 text-sm mb-2">Stock Disponible</p>
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-semibold {{ $producto->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $producto->stock }}
                                    @if($producto->stock == 0)
                                        <span class="ml-2">Agotado</span>
                                    @else
                                        <span class="ml-2">{{ $producto->stock == 1 ? 'Unidad' : 'Unidades' }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <p class="text-gray-600 text-sm mb-2">Descripción</p>
                            <p class="text-gray-700 leading-relaxed">{{ $producto->descripcion }}</p>
                        </div>

                        <!-- Additional Info -->
                        @if(isset($producto->categoria))
                            <div>
                                <p class="text-gray-600 text-sm mb-2">Categoría</p>
                                <p class="text-gray-900 font-medium">{{ $producto->categoria }}</p>
                            </div>
                        @endif

                        @if(isset($producto->created_at))
                            <div class="text-gray-500 text-sm">
                                <p>Creado: {{ $producto->created_at->format('d/m/Y') }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 space-y-3">
                        <!-- Edit Button -->
                        <a
                            href="{{ route('productos.web.edit', $producto->id) }}"
                            class="w-full inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Editar Producto
                        </a>

                        <!-- Delete Button -->
                        <form method="POST" action="{{ route('productos.web.destroy', $producto->id) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 cursor-pointer"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Eliminar Producto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section (Optional) -->
        @if(isset($productosRelacionados) && count($productosRelacionados) > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Productos Relacionados</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($productosRelacionados as $relacionado)
                        <a
                            href="{{ route('productos.web.show', $relacionado->id) }}"
                            class="bg-white rounded-lg shadow hover:shadow-lg transition duration-200 overflow-hidden"
                        >
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $relacionado->nombre }}</h3>
                                <p class="text-indigo-600 font-bold">${{ number_format($relacionado->precio, 2) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
