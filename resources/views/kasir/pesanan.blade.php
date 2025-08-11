@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-pink-100">

    <!-- Sidebar (Kasir features) -->
    <div class="w-1/6 bg-pink-200 p-4 flex flex-col space-y-4">
        <h2 class="text-xl font-bold">Kasir</h2>
        <a href="#" class="bg-white rounded px-3 py-2 text-center">History</a>
        <a href="#" class="bg-white rounded px-3 py-2 text-center">Settings</a>
        <a href="#" class="bg-white rounded px-3 py-2 text-center text-red-500">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        
        <!-- Kategori Menu -->
        <div class="bg-pink-200 px-6 py-3 flex space-x-4">
            <button class="bg-white rounded px-3 py-2">Coffee</button>
            <button class="bg-white rounded px-3 py-2">Drink</button>
            <button class="bg-white rounded px-3 py-2">Snack</button>
            <button class="bg-white rounded px-3 py-2">Food</button>
        </div>

        <div class="flex flex-1 overflow-hidden">
            <!-- Menu List -->
            <div class="flex-1 bg-pink-100 p-4 overflow-y-auto">
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($drinkMenus as $drink)
                        <div class="bg-white rounded-lg shadow p-3 flex flex-col items-center">
                            <img src="{{ asset($drink->image) }}" alt="{{ $drink->name }}" class="w-24 h-24 object-cover mb-2">
                            <span class="font-semibold">{{ $drink->name }}</span>
                            <span class="text-gray-600">Rp {{ number_format($drink->price, 0, ',', '.') }}</span>
                            <button class="bg-pink-500 text-white px-3 py-1 rounded mt-2">Add</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-1/4 bg-white p-4 border-l flex flex-col">
                <h2 class="text-lg font-bold mb-4">Bill Details</h2>
                <div class="flex space-x-2 mb-4">
                    <button class="bg-pink-500 text-white px-3 py-1 rounded">Dine-In</button>
                    <button class="bg-gray-200 px-3 py-1 rounded">Takeaway</button>
                </div>

                <div class="flex-1 overflow-y-auto">
                    @forelse ($orderItems as $item)
                        <div class="flex justify-between items-center border-b py-2">
                            <div>
                                <p class="font-semibold">{{ $item->name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <span>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Belum ada pesanan</p>
                    @endforelse
                </div>

                <!-- Summary -->
                <div class="mt-4 border-t pt-2">
                    <p>Sub Total: Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                    <p>Discount: Rp {{ number_format($discount, 0, ',', '.') }}</p>
                    <p>Tax: Rp {{ number_format($tax, 0, ',', '.') }}</p>
                    <p class="font-bold text-lg">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
                </div>

                <button class="bg-pink-500 text-white w-full py-2 rounded mt-4">Pay</button>
            </div>
        </div>
    </div>
</div>
@endsection
